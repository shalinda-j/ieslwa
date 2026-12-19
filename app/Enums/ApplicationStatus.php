<?php

namespace App\Enums;

enum ApplicationStatus: string
{
    case PENDING_EMAIL_VERIFICATION = 'PENDING_EMAIL_VERIFICATION';
    case PENDING_SECRETARY_APPROVAL = 'PENDING_SECRETARY_APPROVAL';
    case APPROVED = 'APPROVED';
    case REJECTED = 'REJECTED';
    case CANCELLED = 'CANCELLED';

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
            self::PENDING_EMAIL_VERIFICATION => 'Pending Email Verification',
            self::PENDING_SECRETARY_APPROVAL => 'Pending Approval',
            self::APPROVED => 'Approved',
            self::REJECTED => 'Rejected',
            self::CANCELLED => 'Cancelled',
        };
    }

    /**
     * Get badge color for UI.
     */
    public function color(): string
    {
        return match ($this) {
            self::PENDING_EMAIL_VERIFICATION => 'info',
            self::PENDING_SECRETARY_APPROVAL => 'warning',
            self::APPROVED => 'success',
            self::REJECTED => 'danger',
            self::CANCELLED => 'secondary',
        };
    }

    /**
     * Check if application is pending.
     */
    public function isPending(): bool
    {
        return in_array($this, [self::PENDING_EMAIL_VERIFICATION, self::PENDING_SECRETARY_APPROVAL]);
    }
}
