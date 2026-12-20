<?php

namespace App\Models;

use Database\Factories\BuildingFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Building extends Model
{
    /** @use HasFactory<BuildingFactory> */
    use HasFactory;

    /** @var list<string> */
    protected $fillable = [
        'code',
        'name',
        'category',
        'wing',
        'floors_count',
        'description',
        'position_x',
        'position_y',
        'position_z',
        'size_w',
        'size_h',
        'size_d',
        'status',
        'meta',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'floors_count' => 'integer',
            'position_x' => 'float',
            'position_y' => 'float',
            'position_z' => 'float',
            'size_w' => 'float',
            'size_h' => 'float',
            'size_d' => 'float',
            'meta' => 'array',
        ];
    }

    /**
     * @return HasMany<Room, $this>
     */
    public function rooms(): HasMany
    {
        return $this->hasMany(Room::class)->orderBy('floor')->orderBy('code');
    }

    /**
     * @return HasMany<FacilityItem, $this>
     */
    public function facilityItems(): HasMany
    {
        return $this->hasMany(FacilityItem::class)->orderBy('id');
    }
}
