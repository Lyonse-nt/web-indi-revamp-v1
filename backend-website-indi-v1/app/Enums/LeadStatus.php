<?php

namespace App\Enums;

enum LeadStatus: string
{
    case Pending = 'pending';
    case Accepted = 'accepted';
    case Rejected = 'rejected';

    /**
     * Get the label for the status.
     */
    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Pending',
            self::Accepted => 'Accepted',
            self::Rejected => 'Rejected',
        };
    }

    /**
     * Get all status values as an array.
     *
     * @return array<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Get all status options for select dropdowns.
     *
     * @return array<string, string>
     */
    public static function options(): array
    {
        $options = [];
        foreach (self::cases() as $status) {
            $options[$status->value] = $status->label();
        }
        return $options;
    }

    /**
     * Check if the status is pending.
     */
    public function isPending(): bool
    {
        return $this === self::Pending;
    }

    /**
     * Check if the status is accepted.
     */
    public function isAccepted(): bool
    {
        return $this === self::Accepted;
    }

    /**
     * Check if the status is rejected.
     */
    public function isRejected(): bool
    {
        return $this === self::Rejected;
    }

    /**
     * Get the color code for the status badge.
     */
    public function color(): string
    {
        return match ($this) {
            self::Accepted => 'green',
            self::Pending => 'yellow',
            self::Rejected => 'grey',
        };
    }
}
