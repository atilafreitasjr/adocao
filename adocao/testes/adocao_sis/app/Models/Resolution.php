<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Resolution extends Model
{
    use HasFactory;

    protected $fillable = [
        'dog_id',
        'outcome',
        'description',
    ];

    public function dog(): BelongsTo
    {
        return $this->belongsTo(Dog::class);
    }
}
