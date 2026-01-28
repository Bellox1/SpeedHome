<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContactRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'property_id',
        'student_name',
        'student_phone',
        'message',
        'status'
    ];

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }
}
