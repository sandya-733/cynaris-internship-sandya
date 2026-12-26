<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    protected $fillable = [
        'name',
        'email',
        'course',
        'age',
        'mentor_id'
    ];

    public function mentor(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'mentor_id');
    }

    public function mentees(): HasMany
    {
        return $this->hasMany(Student::class, 'mentor_id');
    }
}
