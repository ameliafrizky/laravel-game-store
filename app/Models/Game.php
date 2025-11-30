<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description', 
        'price',
        'developer',
        'version',
        'image',
        'is_active'
    ];

    public function getImageUrlAttribute()
    {
        // Jika ada image di database
        if ($this->image) {
            $filePath = storage_path('app/public/' . $this->image);
            
            // Cek jika file exists di storage
            if (file_exists($filePath)) {
                return asset('storage/' . $this->image);
            }
        }
        
        // Fallback ke default image dari Unsplash berdasarkan judul
        $defaultImages = [
            'hay day' => 'https://images.unsplash.com/photo-1550745165-9bc0b252726f?w=400&h=300&fit=crop',
            'cooking mama' => 'https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=400&h=300&fit=crop',
            'baby hazel' => 'https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=400&h=300&fit=crop',
            'dragon city' => 'https://images.unsplash.com/photo-1543857778-c4a1a569eafe?w=400&h=300&fit=crop',
            'plants vs zombies' => 'https://images.unsplash.com/photo-1416879595882-3373a0480b5b?w=400&h=300&fit=crop',
        ];
        
        $title = strtolower($this->title);
        
        foreach ($defaultImages as $key => $url) {
            if (str_contains($title, $key)) {
                return $url;
            }
        }
        
        // Ultimate fallback
        return 'https://images.unsplash.com/photo-1550745165-9bc0b252726f?w=400&h=300&fit=crop';
    }
}