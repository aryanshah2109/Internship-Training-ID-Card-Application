<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name'])]
class Branch extends Model
{
    /**
     * Get the students enrolled in this branch.
     */
    public function students(): HasMany
    {
        return $this->hasMany(Student::class);
    }
}
