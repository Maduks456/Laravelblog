<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    protected $fillable = ['author', "creation_time", "content", "post_id"];

    public function Post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }
}
