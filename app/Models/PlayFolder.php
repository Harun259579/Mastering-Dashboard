<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlayFolder extends Model
{
    protected $guarded = [];

    public function contents()
    {
        return $this->belongsToMany(Content::class, 'play_content_folders')
            ->withTimestamps();
    }
}
