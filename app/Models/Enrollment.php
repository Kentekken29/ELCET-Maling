<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Enrollment extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'course_id',
        'enrollment_date',
        'discount_applied',
        'completion_percentage',
        'status',
    ];

    protected $casts = [
        'enrollment_date' => 'date',
        'discount_applied' => 'decimal:2',
        'completion_percentage' => 'integer',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function certificate(): HasOne
    {
        return $this->hasOne(Certificate::class);
    }

    // Computed Property: Net Amount Paid (Required by Exam)
    // We don't store this in the DB to maintain 3NF, we calculate it on the fly.
    public function getNetAmountPaidAttribute()
    {
        return (float) $this->course->fee - (float) $this->discount_applied;
    }
}
