<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Property extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'city',
        'neighborhood',
        'university_proximity',
        'type',
        'rooms',
        'bedroom_count',
        'bathroom_count',
        'kitchen_count',
        'living_room_count',
        'bathroom_type',
        'has_garage',
        'has_kitchen',
        'has_terrace',
        'is_furnished',
        'monthly_rent',
        'months_advance',
        'deposit_amount',
        'public_price',
        'status',
        'user_id'
    ];

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function photos(): HasMany
    {
        return $this->hasMany(PropertyPhoto::class);
    }

    public function contactRequests(): HasMany
    {
        return $this->hasMany(ContactRequest::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'published' => 'Publié',
            'pending' => 'En attente',
            'refused' => 'Refusé',
            'rented' => 'Loué',
            'reserved' => 'Réservé',
            default => 'Inconnu',
        };
    }
}
