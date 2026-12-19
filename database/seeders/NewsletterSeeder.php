<?php

namespace Database\Seeders;

use App\Models\Newsletter;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class NewsletterSeeder extends Seeder
{
    public function run(): void
    {
        $directory = public_path('IESL WA Newsletters');

        if (! File::isDirectory($directory)) {
            $this->command->error('Newsletter directory not found: '.$directory);

            return;
        }

        $files = File::files($directory);
        $pdfFiles = array_filter($files, function ($file) {
            return strtolower($file->getExtension()) === 'pdf';
        });
        $count = 0;

        foreach ($pdfFiles as $file) {
            $filename = $file->getFilename();

            // Parse filename to extract year and month
            // Format: "YYYY Mon-IESL WA Newsletter.pdf" or "YYYY Mon-IESLWA Newsletter.pdf"
            $parsed = $this->parseFilename($filename);

            if ($parsed) {
                Newsletter::updateOrCreate(
                    ['file_path' => 'IESL WA Newsletters/'.$filename],
                    [
                        'title' => "IESL WA Newsletter - {$parsed['month']} {$parsed['year']}",
                        'file_size' => $file->getSize(),
                        'year' => $parsed['year'],
                        'month' => $parsed['month'],
                        'published_date' => $parsed['published_date'],
                        'is_active' => true,
                    ]
                );
                $count++;
            }
        }

        $this->command->info("Seeded {$count} newsletters.");
    }

    private function parseFilename(string $filename): ?array
    {
        // Match patterns like "2025 Jan-IESL WA Newsletter.pdf" or "2026 Mar-IESLWA Newsletter.pdf"
        if (preg_match('/^(\d{4})\s+(\w+)-IESL/', $filename, $matches)) {
            $year = (int) $matches[1];
            $monthAbbr = $matches[2];

            // Map month abbreviations to numbers and full names
            $monthMap = [
                'Jan' => ['num' => 1, 'name' => 'January'],
                'Feb' => ['num' => 2, 'name' => 'February'],
                'Mar' => ['num' => 3, 'name' => 'March'],
                'Apr' => ['num' => 4, 'name' => 'April'],
                'May' => ['num' => 5, 'name' => 'May'],
                'Jun' => ['num' => 6, 'name' => 'June'],
                'Jul' => ['num' => 7, 'name' => 'July'],
                'Aug' => ['num' => 8, 'name' => 'August'],
                'Sep' => ['num' => 9, 'name' => 'September'],
                'Oct' => ['num' => 10, 'name' => 'October'],
                'Nov' => ['num' => 11, 'name' => 'November'],
                'Dec' => ['num' => 12, 'name' => 'December'],
            ];

            if (! isset($monthMap[$monthAbbr])) {
                return null;
            }

            $monthNum = $monthMap[$monthAbbr]['num'];
            $fullMonth = $monthMap[$monthAbbr]['name'];

            // Create published date (last day of the month)
            $publishedDate = now()->setYear($year)->setMonth($monthNum)->endOfMonth();

            return [
                'year' => $year,
                'month' => $fullMonth,
                'published_date' => $publishedDate->format('Y-m-d'),
            ];
        }

        return null;
    }
}
