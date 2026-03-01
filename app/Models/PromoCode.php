<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PromoCode extends Model
{
    use SoftDeletes;
    
    protected $fillable = [
        'code',
        'course_id',
        'discount',
        'type',
        'expires_at',
        'is_active',
        'limit',
        'limit_count',
        'meta',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'is_active' => 'boolean',
        'meta' => 'array',
    ];

    protected $attributes = [
        'type' => 'percent',
        'is_active' => false,
        'limit' => 0,
        'limit_count' => 0,
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            })
            ->where(function ($q) {
                $q->where('limit', 0)
                    ->orWhereRaw('limit_count < limit');
            });
    }

    public function scopeValidForCourse($query, $courseId)
    {
        return $query->where(function ($q) use ($courseId) {
            $q->whereNull('course_id')
                ->orWhere('course_id', $courseId);
        });
    }
}
