<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\JournalistLink;

class Journalist extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'domain', 'rss', 'is_active'];

    public function journalistLinks()
    {
        return $this->hasMany(JournalistLink::class);
    }
}
