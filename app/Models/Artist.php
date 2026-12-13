<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Artist extends Model
{
    use HasFactory;

    protected $fillable = [
        "name",
        "slug",
        "role",
        "artist_category_id",
        "bio",
        "image",
        "social_links",
    ];

    protected $casts = [
        "social_links" => "array",
    ];

    public function category()
    {
        return $this->belongsTo(ArtistCategory::class, "artist_category_id");
    }

    public function getRouteKeyName(): string
    {
        return "slug";
    }
}