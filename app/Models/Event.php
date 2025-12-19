<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    /**
     * Mass assignable fields
     */
    protected $fillable = [
        'title',
        'description',
        'event_date',
        'location',
        'category_id',
    ];

    /**
     * Relationship: Event belongs to a Category
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * (Optional) Relationship: Event has many RSVPs
     * Uncomment if you already created RSVP module
     */
    // public function rsvps()
    // {
    //     return $this->hasMany(Rsvp::class);
    // }
}
