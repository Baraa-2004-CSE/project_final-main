<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Team extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'teams';

    protected $fillable = [
        'name',
        'position',
        'image',
        'bio',
        'facebook_url',
        'twitter_url',
        'linkedin_url',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean'
    ];

    protected $appends = ['image_url'];

    /**
     * Get the image URL attribute
     */
    public function getImageUrlAttribute()
    {
        // إذا كان الرابط رابط URL كامل من الإنترنت
        if ($this->image && filter_var($this->image, FILTER_VALIDATE_URL)) {
            return $this->image;
        }

        // إذا كانت الصورة مرفوعة محلياً (في storage)
        if ($this->image) {
            return asset('storage/' . $this->image);
        }

        // صورة افتراضية إذا ما في صورة (Avatar من ui-avatars)
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=0D8ABC&color=fff&size=100';
    }

    /**
     * Relationship with Bookings
     */
    public function bookings()
    {
        return $this->hasMany(Booking::class, 'doctor_id');
    }
}
