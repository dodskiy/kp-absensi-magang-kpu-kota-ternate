<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OfficeSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'work_start',
        'late_limit',
        'work_end',
        'working_days',
        'office_lat',
        'office_lng',
        'radius_meter',
        'require_location',
    ];

    protected function casts(): array
    {
        return [
            'working_days' => 'array',
            'office_lat' => 'decimal:7',
            'office_lng' => 'decimal:7',
            'radius_meter' => 'integer',
            'require_location' => 'boolean',
        ];
    }

    public static function current(): self
    {
        return self::firstOrCreate([], [
            'work_start' => '07:30:00',
            'late_limit' => '08:00:00',
            'work_end' => '16:00:00',
            'working_days' => [1, 2, 3, 4, 5],
            'office_lat' => 0.7892750,
            'office_lng' => 127.3765500,
            'radius_meter' => 100,
            'require_location' => false,
        ]);
    }
}
