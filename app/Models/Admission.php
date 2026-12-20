<?php

namespace App\Models;

use Database\Factories\AdmissionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'registration_number',
    'academic_year',
    'major',
    'full_name',
    'nisn',
    'gender',
    'birth_place',
    'birth_date',
    'origin_school',
    'parent_name',
    'phone',
    'address',
    'notes',
    'status',
    'admin_notes',
])]
class Admission extends Model
{
    /** @use HasFactory<AdmissionFactory> */
    use HasFactory;

    public const string DEFAULT_ACADEMIC_YEAR = '2027/2028';

    public const string OFFICIAL_WHATSAPP_NUMBER = '6282214450808';

    /**
     * Available vocational programs for SPMB registration.
     *
     * @var array<string, string>
     */
    public const array MAJORS = [
        'pplg' => 'PPLG / Rekayasa Perangkat Lunak (RPL)',
        'tbsm' => 'TO / Teknik Sepeda Motor (TBSM)',
    ];

    /**
     * Verification / acceptance statuses.
     *
     * @var array<string, string>
     */
    public const array STATUSES = [
        'menunggu' => 'Menunggu Verifikasi',
        'diverifikasi' => 'Sudah Diverifikasi',
        'diterima' => 'Diterima',
        'ditolak' => 'Tidak Diterima',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
        ];
    }

    /**
     * Human-readable major label.
     */
    public function majorLabel(): string
    {
        return self::MAJORS[$this->major] ?? strtoupper($this->major);
    }

    /**
     * Human-readable status label.
     */
    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst($this->status);
    }

    /**
     * Gender label in Indonesian.
     */
    public function genderLabel(): string
    {
        return $this->gender === 'L' ? 'Laki-laki' : 'Perempuan';
    }

    /**
     * Generate a unique sequential registration number like SPMB-2027-0001.
     */
    public static function generateRegistrationNumber(?int $year = null): string
    {
        $year = $year ?? (int) now()->format('Y');
        $prefix = "SPMB-{$year}-";

        $lastNumber = self::query()
            ->where('registration_number', 'like', "{$prefix}%")
            ->orderByDesc('registration_number')
            ->value('registration_number');

        $next = 1;
        if (is_string($lastNumber) && preg_match('/(\d+)$/', $lastNumber, $matches) === 1) {
            $next = ((int) $matches[1]) + 1;
        }

        $candidate = sprintf('%s%04d', $prefix, $next);
        while (self::query()->where('registration_number', $candidate)->exists()) {
            $next++;
            $candidate = sprintf('%s%04d', $prefix, $next);
        }

        return $candidate;
    }

    /**
     * Pre-filled official WhatsApp confirmation link (no private phone leaked).
     */
    public function whatsappConfirmationUrl(): string
    {
        $text = "Assalamualaikum Panitia SPMB SMKS NU Tasikmalaya.\nSaya telah mendaftar online dengan detail:\nNo. Pendaftaran: {$this->registration_number}\nNama: {$this->full_name}\nJurusan: {$this->majorLabel()}\nMohon konfirmasi verifikasi berkas. Terima kasih.";

        return 'https://wa.me/'.self::OFFICIAL_WHATSAPP_NUMBER.'?text='.rawurlencode($text);
    }
}
