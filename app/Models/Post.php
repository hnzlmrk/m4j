<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    protected $fillable = ['author_id','is_new','rank','categories','journalist_link_id','wp_post_id', 'title', 'excerpt', 'keywords', 'description', 'content', 'image', 'video', 'audio'];
}
