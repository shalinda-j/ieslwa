<?php

namespace App\Services;

use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class FileReplacement
{
    /**
     * Store and optimize an image before persisting its path. The persistence
     * callback runs in a transaction while the previous file is quarantined.
     * Failed persistence restores the old file and removes the new upload.
     */
    public static function image(
        UploadedFile $file,
        string $directory,
        callable $persist,
        ?string $oldPath = null,
        string $disk = 'public',
        int $maxWidth = 1920,
        int $quality = 82
    ): string {
        $newPath = ImageOptimizer::storeAndOptimize($file, $directory, $disk, $maxWidth, $quality);
        $filesystem = Storage::disk($disk);
        $stagedPath = null;

        try {
            $stagedPath = self::stageOldPath($filesystem, $oldPath, $newPath);
            DB::transaction(fn () => self::persistOrFail(fn () => $persist($newPath)));
        } catch (Throwable $exception) {
            self::cleanupNewPathAfterFailure($filesystem, $newPath, $oldPath, $stagedPath);
            self::restoreStagedPath($filesystem, $stagedPath, $oldPath);

            throw $exception;
        }

        self::completeReplacement($filesystem, $newPath, $oldPath, $stagedPath);

        return $newPath;
    }

    /**
     * Store a non-image upload with the same transactional replacement safety.
     */
    public static function file(
        UploadedFile $file,
        string $directory,
        callable $persist,
        ?string $oldPath = null,
        string $disk = 'public'
    ): string {
        $newPath = $file->store($directory, $disk);

        if ($newPath === false || $newPath === '') {
            throw new RuntimeException('Unable to store uploaded file.');
        }

        $filesystem = Storage::disk($disk);
        $stagedPath = null;

        try {
            $stagedPath = self::stageOldPath($filesystem, $oldPath, $newPath);
            DB::transaction(fn () => self::persistOrFail(fn () => $persist($newPath)));
        } catch (Throwable $exception) {
            self::cleanupNewPathAfterFailure($filesystem, $newPath, $oldPath, $stagedPath);
            self::restoreStagedPath($filesystem, $stagedPath, $oldPath);

            throw $exception;
        }

        self::completeReplacement($filesystem, $newPath, $oldPath, $stagedPath);

        return $newPath;
    }

    /**
     * Quarantine a file before persistence, restore it on rollback, and remove
     * the quarantine only after the database transaction commits.
     */
    public static function deleteAfterPersistence(
        ?string $path,
        callable $persist,
        string $disk = 'public'
    ): void {
        $filesystem = Storage::disk($disk);
        $stagedPath = self::stageOldPath($filesystem, $path, null);

        try {
            DB::transaction(fn () => self::persistOrFail($persist));
        } catch (Throwable $exception) {
            self::restoreStagedPath($filesystem, $stagedPath, $path);

            throw $exception;
        }

        self::completeDeletion($filesystem, $stagedPath, $path);
    }

    private static function stageOldPath(
        FilesystemAdapter $filesystem,
        ?string $oldPath,
        ?string $newPath
    ): ?string {
        if (! $oldPath || $oldPath === $newPath || ! $filesystem->exists($oldPath)) {
            return null;
        }

        $stagedPath = $oldPath.'.pending-delete-'.Str::uuid();

        if (! $filesystem->move($oldPath, $stagedPath)) {
            throw new RuntimeException('Unable to stage the previous file for deletion.');
        }

        return $stagedPath;
    }

    private static function cleanupNewPathAfterFailure(
        FilesystemAdapter $filesystem,
        string $newPath,
        ?string $oldPath,
        ?string $stagedPath
    ): void {
        if ($newPath === $oldPath && ! $stagedPath) {
            return;
        }

        try {
            $deleted = $filesystem->delete($newPath);
        } catch (Throwable $exception) {
            self::logSafely('critical', 'Unable to remove a new upload after persistence failed.', [
                'new_path' => $newPath,
                'error' => $exception->getMessage(),
            ]);

            return;
        }

        if (! $deleted) {
            self::logSafely('critical', 'Unable to remove a new upload after persistence failed.', [
                'new_path' => $newPath,
            ]);
        }
    }

    private static function restoreStagedPath(
        FilesystemAdapter $filesystem,
        ?string $stagedPath,
        ?string $oldPath
    ): void {
        if (! $stagedPath || ! $oldPath) {
            return;
        }

        try {
            if (! $filesystem->exists($stagedPath)) {
                self::logSafely('critical', 'Unable to restore a quarantined file because it is missing.', [
                    'disk_path' => $oldPath,
                    'quarantine_path' => $stagedPath,
                ]);

                return;
            }

            if ($filesystem->move($stagedPath, $oldPath)) {
                return;
            }
        } catch (Throwable $moveException) {
            // Fall through to a copy-based recovery attempt.
        }

        try {
            $copied = $filesystem->copy($stagedPath, $oldPath);
        } catch (Throwable $copyException) {
            $copied = false;
        }

        if ($copied) {
            try {
                if (! $filesystem->delete($stagedPath)) {
                    self::logSafely('warning', 'A restored quarantine copy could not be removed.', [
                        'quarantine_path' => $stagedPath,
                    ]);
                }
            } catch (Throwable $cleanupException) {
                self::logSafely('warning', 'A restored quarantine copy could not be removed.', [
                    'quarantine_path' => $stagedPath,
                    'error' => $cleanupException->getMessage(),
                ]);
            }

            return;
        }

        self::logSafely('critical', 'Unable to restore a quarantined file after persistence failure.', [
            'disk_path' => $oldPath,
            'quarantine_path' => $stagedPath,
            'move_error' => isset($moveException) ? $moveException->getMessage() : null,
            'copy_error' => isset($copyException) ? $copyException->getMessage() : null,
        ]);
    }

    private static function cleanupStagedPath(
        FilesystemAdapter $filesystem,
        ?string $stagedPath,
        ?string $oldPath
    ): void {
        if (! $stagedPath) {
            return;
        }

        try {
            $deleted = $filesystem->delete($stagedPath);
        } catch (Throwable $exception) {
            self::logSafely('warning', 'Unable to remove a quarantined file after persistence committed.', [
                'original_path' => $oldPath,
                'quarantine_path' => $stagedPath,
                'error' => $exception->getMessage(),
            ]);

            return;
        }

        if (! $deleted) {
            self::logSafely('warning', 'Unable to remove a quarantined file after persistence committed.', [
                'original_path' => $oldPath,
                'quarantine_path' => $stagedPath,
            ]);
        }
    }

    private static function persistOrFail(callable $persist): void
    {
        if ($persist() === false) {
            throw new RuntimeException('File persistence callback reported failure.');
        }
    }

    private static function logSafely(string $level, string $message, array $context): void
    {
        try {
            Log::$level($message, $context);
        } catch (Throwable) {
            // Recovery must preserve the original persistence/filesystem result.
        }
    }

    private static function completeReplacement(
        FilesystemAdapter $filesystem,
        string $newPath,
        ?string $oldPath,
        ?string $stagedPath
    ): void {
        if (DB::transactionLevel() > 0 && config('filesystems.defer_file_replacement_to_outer_transaction', true)) {
            DB::afterCommit(fn () => self::cleanupStagedPath($filesystem, $stagedPath, $oldPath));
            DB::afterRollBack(function () use ($filesystem, $newPath, $oldPath, $stagedPath): void {
                self::cleanupNewPathAfterFailure($filesystem, $newPath, $oldPath, $stagedPath);
                self::restoreStagedPath($filesystem, $stagedPath, $oldPath);
            });

            return;
        }

        self::cleanupStagedPath($filesystem, $stagedPath, $oldPath);
    }

    private static function completeDeletion(
        FilesystemAdapter $filesystem,
        ?string $stagedPath,
        ?string $oldPath
    ): void {
        if (DB::transactionLevel() > 0 && config('filesystems.defer_file_replacement_to_outer_transaction', true)) {
            DB::afterCommit(fn () => self::cleanupStagedPath($filesystem, $stagedPath, $oldPath));
            DB::afterRollBack(fn () => self::restoreStagedPath($filesystem, $stagedPath, $oldPath));

            return;
        }

        self::cleanupStagedPath($filesystem, $stagedPath, $oldPath);
    }
}
