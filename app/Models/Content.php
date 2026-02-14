<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Content extends Model
{
    protected $guarded = [];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function favoriteByUsers()
    {
        return $this->belongsToMany(User::class, 'favorite_contents')
            ->withTimestamps();
    }

    public function folders()
    {
        return $this->belongsToMany(PlayFolder::class, 'play_content_folders')
            ->withTimestamps();
    }
}
