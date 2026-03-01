<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Certificate extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'uuid',
        'user_id',
        'course_id',
        'certificate_number',
        'file_path',
        'issued_at',
    ];

    protected $casts = [
        'issued_at' => 'datetime',
    ];

    /**
     * Auto-generate UUID on creation.
     */
    protected static function booted()
    {
        static::creating(function ($certificate) {
            $certificate->uuid = (string) Str::uuid();
        });
    }

    /**
     * Relationship: The student who owns the certificate.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relationship: The course this certificate belongs to.
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }
}
