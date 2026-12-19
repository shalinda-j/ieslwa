<?php

namespace App\Enums;

enum MemberStatus: string
{
    case PENDING = 'pending';
    case APPROVED = 'approved';
    case REJECTED = 'rejected';
    case SUSPENDED = 'suspended';
    case CANCELLED = 'cancelled';
    case CANCEL_REQUESTED = 'cancel_requested';
    case INACTIVE = 'inactive';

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
            self::APPROVED => 'Approved',
            self::REJECTED => 'Rejected',
            self::SUSPENDED => 'Suspended',
            self::CANCELLED => 'Cancelled',
            self::CANCEL_REQUESTED => 'Cancellation Requested',
            self::INACTIVE => 'Inactive',
        };
    }

    /**
     * Get badge color for UI.
     */
    public function color(): string
    {
        return match ($this) {
            self::PENDING => 'warning',
            self::APPROVED => 'success',
            self::REJECTED => 'danger',
            self::SUSPENDED => 'secondary',
            self::CANCELLED => 'dark',
            self::CANCEL_REQUESTED => 'warning',
            self::INACTIVE => 'secondary',
        };
    }
}
