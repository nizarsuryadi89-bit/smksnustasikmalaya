<?php

namespace App\Models;

use Database\Factories\FacilityItemFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FacilityItem extends Model
{
    /** @use HasFactory<FacilityItemFactory> */
    use HasFactory;

    /** @var list<string> */
    public const CATEGORIES = [
        'meubelair',
        'elektronik',
        'alat_praktik',
        'penunjang',
    ];

    /** @var list<string> */
    public const CONDITIONS = [
        'baik',
        'rusak_ringan',
        'rusak_berat',
    ];

    /** @var list<string> */
    public const ZONES = [
        'auto',
        'front',
        'center',
        'back',
        'left',
        'right',
    ];

    /** @var list<string> */
    public const ITEM_TYPES = [
        'student_desk',
        'teacher_desk',
        'office_desk',
        'executive_desk',
        'pc_workstation',
        'server_rack',
        'whiteboard',
        'projector_screen',
        'bookshelf',
        'filing_cabinet',
        'glass_cabinet',
        'meeting_table',
        'reading_table',
        'lab_bench',
        'moto_lift',
        'workbench',
        'tool_cabinet',
        'medical_bed',
        'sofa_set',
        'security_desk',
        'stage_podium',
        'audience_chair',
        'ac_unit',
        'toilet_stall',
        'apar',
        'water_tank',
        'custom_box',
    ];

    /** @var list<string> */
    protected $fillable = [
        'building_id',
        'room_id',
        'code',
        'name',
        'item_type',
        'category',
        'brand',
        'quantity',
        'unit',
        'condition',
        'acquisition_year',
        'render_in_3d',
        'placement',
        'notes',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'building_id' => 'integer',
            'room_id' => 'integer',
            'quantity' => 'integer',
            'acquisition_year' => 'integer',
            'render_in_3d' => 'boolean',
            'placement' => 'array',
        ];
    }

    /**
     * @return BelongsTo<Room, $this>
     */
    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    /**
     * @return BelongsTo<Building, $this>
     */
    public function building(): BelongsTo
    {
        return $this->belongsTo(Building::class);
    }

    /**
     * Generate a unique inventory code scoped to the room or building.
     */
    public static function generateCode(?Room $room, ?Building $building): string
    {
        $rawPrefix = $room?->code ?? $building?->code ?? 'SRP';
        $cleanPrefix = strtoupper((string) preg_replace('/[^A-Za-z0-9]/', '', $rawPrefix));

        if ($cleanPrefix === '') {
            $cleanPrefix = 'GEN';
        }

        $prefix = "SRP-{$cleanPrefix}-";
        $existingCodes = self::query()
            ->where('code', 'like', "{$prefix}%")
            ->pluck('code');

        $maxNumber = 0;

        foreach ($existingCodes as $existingCode) {
            $suffix = substr($existingCode, strlen($prefix));

            if (ctype_digit($suffix)) {
                $maxNumber = max($maxNumber, (int) $suffix);
            }
        }

        $next = $maxNumber + 1;
        $candidate = sprintf('%s%03d', $prefix, $next);

        while (self::query()->where('code', $candidate)->exists()) {
            $next++;
            $candidate = sprintf('%s%03d', $prefix, $next);
        }

        return $candidate;
    }
}
