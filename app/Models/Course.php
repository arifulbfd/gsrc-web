<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Course extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'slug',
        'title',
        'description',
        'thumbnail',
        'fees',
        'active',
        'enrolment_start',
        'enrolment_end',
        'duration',
        'level',
        'tags',
        'categories',
        'seats_limit',
        'seats_count',
        'status',
        'meta',
    ];

    protected $casts = [
        'active' => 'boolean',
        'enrolment_start' => 'date',
        'enrolment_end' => 'date',
        'level' => 'array',
        'tags' => 'array',
        'categories' => 'array',
        'meta' => 'array',
    ];

    protected $attributes = [
        'status' => 'draft',
        'seats_count' => 0,
    ];

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'enrollments');
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function promo_codes()
    {
        return $this->hasMany(PromoCode::class);
    }

    // Scopes
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    public function scopeAvailableForEnrollment($query)
    {
        $now = now()->format('Y-m-d');

        return $query->where('active', true)
            ->where('status', 'published')
            ->where(function ($q) use ($now) {
                $q->whereNull('enrolment_start')
                    ->orWhere('enrolment_start', '<=', $now);
            })
            ->where(function ($q) use ($now) {
                $q->whereNull('enrolment_end')
                    ->orWhere('enrolment_end', '>=', $now);
            })
            ->where(function ($q) {
                $q->whereNull('seats_limit')
                    ->orWhereRaw('seats_count < seats_limit');
            });
    }
}
