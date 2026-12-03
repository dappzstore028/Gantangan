<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Score extends Model
{
    use HasFactory;

    /** Bobot tiap kriteria penilaian (total = 1.0). */
    public const WEIGHTS = [
        'suara' => 0.30,
        'irama' => 0.30,
        'durasi' => 0.20,
        'gaya' => 0.20,
    ];

    protected $fillable = [
        'registration_id', 'judge_id',
        'suara', 'irama', 'durasi', 'gaya', 'total', 'notes',
    ];

    public static function computeTotal(int $suara, int $irama, int $durasi, int $gaya): float
    {
        return round(
            $suara * self::WEIGHTS['suara']
            + $irama * self::WEIGHTS['irama']
            + $durasi * self::WEIGHTS['durasi']
            + $gaya * self::WEIGHTS['gaya'],
            2
        );
    }

    public function registration(): BelongsTo
    {
        return $this->belongsTo(Registration::class);
    }

    public function judge(): BelongsTo
    {
        return $this->belongsTo(User::class, 'judge_id');
    }
}
