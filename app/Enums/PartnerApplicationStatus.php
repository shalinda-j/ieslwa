<?php

namespace App\Enums;

enum PartnerApplicationStatus: string
{
    case PENDING = 'PENDING';
    case REVIEWING = 'REVIEWING';
    case APPROVED = 'APPROVED';
    case REJECTED = 'REJECTED';

    /**
     * Get all status values.
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Get label for display.
     */
    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'Pending',
            self::REVIEWING => 'Reviewing',
            self::APPROVED => 'Approved',
            self::REJECTED => 'Rejected',
        };
    }

    /**
     * Get badge color for UI (maps to admin badge classes).
     */
    public function color(): string
    {
        return match ($this) {
            self::PENDING => 'info',
            self::REVIEWING => 'warning',
            self::APPROVED => 'success',
            self::REJECTED => 'danger',
        };
    }

    /**
     * Check if the application still needs action.
     */
    public function isOpen(): bool
    {
        return in_array($this, [self::PENDING, self::REVIEWING]);
    }
}
