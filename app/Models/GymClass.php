<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class GymClass extends Model
{
    use HasFactory;

    protected $fillable = [
        'trainer_id',
        'title',
        'description',
        'starts_at',
        'capacity',
        'price',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'price' => 'decimal:2'
    ];

    protected static function booted(): void
    {
        static::saving(function (GymClass $gymClass){
            if ($gymClass->isDirty('title')) {
                $gymClass->slug = $gymClass->uniqueSlug();
            }
        });
    }

    private function uniqueSlug(): string
    {
        $base = Str::slug($this->title) ?: 'class';
        $slug = $base;
        $number = 2;

        while ($slug === 'create' || static::where('slug', $slug)->whereKeyNot($this->id)->exists()) {
            $slug = $base . '-' . $number++;
        }

        return $slug;
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function trainer()
    {
        return $this->belongsTo(Trainer::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
    
    public function spotsLeft(): int
    {
        return max(0, $this->capacity - ($this->bookings_count ?? $this->bookings()->count()));
    }
}
