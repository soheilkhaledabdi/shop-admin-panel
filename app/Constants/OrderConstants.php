<?php

namespace App\Constants;

class OrderConstants
{
    public const ACTIVE = 'active';

    public const CREATED = 'created';

    public const SUCCESS = 'success';

    public const FAILED = 'failed';

    public const CANCELLED = 'cancelled';

    public const PENDING_PAYMENT = 'pending_payment';

    public static function all(): array
    {
        return [
            self::PENDING_PAYMENT,
            self::ACTIVE,
            self::CREATED,
            self::SUCCESS,
            self::FAILED,
            self::CANCELLED,
        ];
    }

    public static function getStatusFromId($id)
    {
        return match ((int) $id) {
            1 => self::SUCCESS,
            2 => self::FAILED,
            3 => self::PENDING_PAYMENT,
            4 => self::CANCELLED,
            default => self::ACTIVE,
        };
    }

    public static function getStatusFromString($status)
    {
        return match ($status) {
            self::SUCCESS => 1,
            self::FAILED => 2,
            self::PENDING_PAYMENT => 3,
            self::CANCELLED => 4,
            default => 0,
        };
    }
}
