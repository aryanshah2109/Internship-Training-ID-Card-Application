<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['request_id', 'document_type', 'file_name', 'file_path'])]
class Document extends Model
{
    /**
     * Get the request this document was submitted with.
     */
    public function idRequest(): BelongsTo
    {
        return $this->belongsTo(IdRequest::class, 'request_id');
    }
}
