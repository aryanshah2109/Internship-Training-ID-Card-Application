<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'card_no',
    'version',
    'student_id',
    'request_id',
    'full_name',
    'date_of_birth',
    'blood_group',
    'contact_no',
    'email',
    'address',
    'photo_document_id',
    'signature_document_id',
    'status',
    'issued_at',
])]
class IdCard extends Model
{
    /**
     * Get the student this card belongs to.
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'student_id', 'user_id');
    }

    /**
     * Get the request that issued this card.
     */
    public function idRequest(): BelongsTo
    {
        return $this->belongsTo(IdRequest::class, 'request_id');
    }

    /**
     * Get the card photograph document.
     */
    public function photoDocument(): BelongsTo
    {
        return $this->belongsTo(Document::class, 'photo_document_id');
    }

    /**
     * Get the card signature document.
     */
    public function signatureDocument(): BelongsTo
    {
        return $this->belongsTo(Document::class, 'signature_document_id');
    }

    /**
     * Cast card dates to native PHP date types.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'issued_at' => 'datetime',
        ];
    }
}
