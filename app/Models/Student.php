<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable([
    'user_id',
    'enrollment_no',
    'branch_id',
    'admission_year',
    'course_end_year',
    'date_of_birth',
    'blood_group',
    'contact_no',
    'address',
])]
class Student extends Model
{
    protected $primaryKey = 'user_id';

    public $incrementing = false;

    /**
     * Cast student dates to native PHP date types.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
        ];
    }

    /**
     * Get the user account for this student.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the student's branch.
     */
    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    /**
     * Get all ID card requests for this student.
     */
    public function idRequests(): HasMany
    {
        return $this->hasMany(IdRequest::class, 'student_id', 'user_id');
    }

    /**
     * Get all cards issued to this student.
     */
    public function idCards(): HasMany
    {
        return $this->hasMany(IdCard::class, 'student_id', 'user_id');
    }

    /**
     * Get the currently active card, if one exists.
     */
    public function activeIdCard(): HasOne
    {
        return $this->hasOne(IdCard::class, 'student_id', 'user_id')
            ->where('status', 'active');
    }
}
