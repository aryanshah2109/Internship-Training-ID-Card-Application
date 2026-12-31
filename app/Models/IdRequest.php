<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable([
    'student_id',
    'request_type',
    'full_name',
    'date_of_birth',
    'blood_group',
    'contact_no',
    'email',
    'address',
    'requested_fields',
    'status',
    'rejection_reason',
    'submitted_at',
    'reviewed_at',
    'reviewed_by',
])]
class IdRequest extends Model
{
    /**
     * Get the student who submitted this request.
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'student_id', 'user_id');
    }

    /**
     * Get the admin who reviewed this request.
     */
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    /**
     * Get the documents submitted with this request.
     */
    public function documents(): HasMany
    {
        return $this->hasMany(Document::class, 'request_id');
    }

    /**
     * Get the card created from this approved request.
     */
    public function idCard(): HasOne
    {
        return $this->hasOne(IdCard::class, 'request_id');
    }

    /**
     * Cast request data to native PHP types.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'requested_fields' => 'array',
            'date_of_birth' => 'date',
            'submitted_at' => 'datetime',
            'reviewed_at' => 'datetime',
        ];
    }
}
