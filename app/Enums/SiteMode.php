<?php

namespace App\Enums;

enum SiteMode: string
{
    case Chaos = 'chaos';
    case Bureaucrat = 'bureaucrat';
    case LazyHost = 'lazy_host';
    case ParkingAttendant = 'parking_attendant';
    case Normal = 'normal';

    /**
     * Human-readable name shown in the admin panel.
     */
    public function label(): string
    {
        return match ($this) {
            self::Chaos => 'Kombo Tiga Dosa',
            self::Bureaucrat => 'Birokrasi Ribet',
            self::LazyHost => 'Tuan Rumah Malas',
            self::ParkingAttendant => 'Tukang Parkir Liar',
            self::Normal => 'Mode Tobat (Normal)',
        };
    }

    /**
     * Short explanation of what visitors experience in this mode.
     */
    public function description(): string
    {
        return match ($this) {
            self::Chaos => 'Pengunjung Sedang Disiksa',
            self::Bureaucrat => 'Pengunjung Disuruh Antre',
            self::LazyHost => 'Tuan Rumah Lagi Mager',
            self::ParkingAttendant => 'Siap Malak Pengunjung',
            self::Normal => 'Website Tampil Sopan & Profesional',
        };
    }

    public function hasBureaucracy(): bool
    {
        return in_array($this, [self::Chaos, self::Bureaucrat], true);
    }

    public function hasLazyHost(): bool
    {
        return in_array($this, [self::Chaos, self::LazyHost], true);
    }

    public function hasParkingAttendant(): bool
    {
        return in_array($this, [self::Chaos, self::ParkingAttendant], true);
    }

    public function isNormal(): bool
    {
        return $this === self::Normal;
    }
}
