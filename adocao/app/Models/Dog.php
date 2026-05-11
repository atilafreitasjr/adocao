<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Dog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'type',
        'name',
        'breed',
        'color',
        'age',
        'gender',
        'description',
        'status',
        'last_seen_location',
        'last_seen_date',
        'species',
    ];

    protected function casts(): array
    {
        return [
            'type' => 'string',
            'species' => 'string',
            'last_seen_date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(DogImage::class);
    }

    public function resolution(): HasOne
    {
        return $this->hasOne(Resolution::class);
    }

    public function getFirstImageAttribute(): ?string
    {
        $image = $this->images()->first();
        return $image ? asset('storage/' . $image->path) : null;
    }

    public function getFolderNameAttribute(): string
    {
        return (string) $this->id;
    }

    public function getCanConvertToAdoptionAttribute(): bool
    {
        return $this->type === 'lost'
            && $this->status === 'active'
            && Carbon::parse($this->created_at)->diffInSeconds(now()) >= 0;
    }
}
