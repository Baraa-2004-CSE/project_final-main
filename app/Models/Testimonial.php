<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Testimonial extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'client_name',
        'client_role',      // ← عدلنا من client_position إلى client_role
        'client_image',
        'content',
        'rating',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'rating' => 'integer'
    ];

    // إضافة دالة image_url
    protected $appends = ['image_url'];

    public function getImageUrlAttribute()
    {
        if ($this->client_image && filter_var($this->client_image, FILTER_VALIDATE_URL)) {
            return $this->client_image;
        }

        if ($this->client_image) {
            return asset('storage/' . $this->client_image);
        }

        return 'https://ui-avatars.com/api/?name=' . urlencode($this->client_name) . '&background=0D8ABC&color=fff&size=100';
    }
}
