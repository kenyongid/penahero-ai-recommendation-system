<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    protected $fillable = [
        'category_id', 'name', 'slug', 'fragrance_family',
        'description','image', 'philosophy', 'price',
        'notes_top', 'notes_mid', 'notes_base',
        'occasions', 'status',
    ];

    protected $casts = [
        'occasions' => 'array',
        'price'     => 'integer',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function formattedPrice(): string
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    // START Sumber foto parfum
    public function publicImageUrl(): ?string
    {
        if ($this->image && Storage::disk('public')->exists($this->image)) {
            return asset('storage/' . $this->image);
        }

        $bundledImage = 'images/' . $this->slug . '.png';

        return is_file(public_path($bundledImage)) ? asset($bundledImage) : null;
    }
    // END Sumber foto parfum
    
}
