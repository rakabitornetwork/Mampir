<?php

namespace App\Models;

use App\Enums\SiteMode;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'site_name',
    'active_mode',
    'enable_sound_effects',
    'registration_enabled',
    'gate_enabled',
    'gate_title',
    'gate_message',
    'gate_queue_number',
    'gate_wait_estimate',
    'gate_bypass_text',
    'hero_title',
    'hero_subtitle',
    'cta_text',
    'cta_dodge_count',
    'cta_surrender_text',
    'server_statuses',
    'exit_trap_enabled',
    'exit_trap_every_time',
    'exit_trap_headline',
    'exit_trap_message',
    'exit_trap_button',
    'normal_hero_title',
    'normal_hero_subtitle',
])]
class SiteSetting extends Model
{
    /**
     * Default values for the single settings row.
     *
     * @return array<string, mixed>
     */
    public static function defaults(): array
    {
        return [
            'site_name' => 'mampir.my.id',
            'active_mode' => SiteMode::Chaos,
            'enable_sound_effects' => true,
            'registration_enabled' => false,
            'gate_enabled' => true,
            'gate_title' => 'Loket Antrean Numpang Lewat',
            'gate_message' => 'Selamat datang di mampir.my.id. Silakan ambil nomor antrean sebelum melihat isi halaman ini.',
            'gate_queue_number' => 'Z-999',
            'gate_wait_estimate' => 'Sedang melayani nomor A-001. Estimasi tunggu: 3 Hari Kerja (Belum termasuk cuti bersama).',
            'gate_bypass_text' => 'Klik di sini kalau kenal orang dalam',
            'hero_title' => 'Ngapain Mampir? Gak Ada Suguhan.',
            'hero_subtitle' => 'CMS seadanya buat numpang naruh tulisan. Jangan banyak nuntut, servernya aja numpang.',
            'cta_text' => 'Mulai Nulis Sekarang',
            'cta_dodge_count' => 3,
            'cta_surrender_text' => 'Iya-iya silakan klik, ngotot banget.',
            'server_statuses' => [
                'Server lagi istirahat makan siang (11.30 - 15.00 WIB)',
                'Petugas sedang ngopi di warung sebelah',
                'Sinyal lagi nyari wangsit',
                'Server lagi ngambek, coba bujuk besok',
            ],
            'exit_trap_enabled' => true,
            'exit_trap_every_time' => false,
            'exit_trap_headline' => 'PRIIITTT!! TERUS... TERUS... MUNDUR BANG!',
            'exit_trap_message' => 'Mampir doang tetep bayar parkir Rp 2.000 ya! Gak ada kembalian.',
            'exit_trap_button' => 'Bayar Rp 2.000 (Pura-pura)',
            'normal_hero_title' => 'Platform Publishing & CMS Ringan untuk Semua.',
            'normal_hero_subtitle' => 'Tulis, kelola, dan bagikan pemikiran Anda dengan cepat dan tanpa kerumitan.',
        ];
    }

    /**
     * Get the site's settings row, creating it with defaults when missing.
     */
    public static function current(): self
    {
        return static::query()->oldest('id')->first()
            ?? static::query()->create(static::defaults());
    }

    public function showsBureaucracyGate(): bool
    {
        return $this->gate_enabled && $this->active_mode->hasBureaucracy();
    }

    public function showsLazyHost(): bool
    {
        return $this->active_mode->hasLazyHost();
    }

    public function showsExitTrap(): bool
    {
        return $this->exit_trap_enabled && $this->active_mode->hasParkingAttendant();
    }

    public function isNormalMode(): bool
    {
        return $this->active_mode->isNormal();
    }

    public function playsSoundEffects(): bool
    {
        return $this->enable_sound_effects && ! $this->isNormalMode();
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'active_mode' => SiteMode::class,
            'enable_sound_effects' => 'boolean',
            'registration_enabled' => 'boolean',
            'gate_enabled' => 'boolean',
            'cta_dodge_count' => 'integer',
            'server_statuses' => 'array',
            'exit_trap_enabled' => 'boolean',
            'exit_trap_every_time' => 'boolean',
        ];
    }
}
