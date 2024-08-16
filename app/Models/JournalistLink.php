<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\Post;

class JournalistLink extends Model
{
    use HasFactory;

    protected $fillable = ['journalist_id', 'url', 'is_new', 'post_id', 'title', 'keywords', 'description', 'html', 'plaintext', 'image', 'audio', 'video'];

    public function journalist()
    {
        return $this->belongsTo(Journalist::class);
    }

    public function post()
    {
        return $this->belongsTo(Post::class);
    }
}
