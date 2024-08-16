<?php

use App\Models\Post;
use App\Models\Journalist;
use App\Models\JournalistLink;
use Illuminate\Support\Facades\Route;
use OpenAI\Laravel\Facades\OpenAI;
use App\Models\Schedule;


use App\Http\Controllers\JournalistController;
use App\Http\Controllers\JournalistLinkController;

Route::get('/', function () {
    $journalists = Journalist::all();
    return view('journalists',[
        "journalists" => $journalists
    ]);
});



Route::get('/{name}/links', function ($name) {
    $journalist = Journalist::where('name', $name)->first();
    $links = $journalist->journalistLinks;
    return view('links',[
        "journalists" => $journalist,
        "links" => $links,
    ]);
});
Route::get('/posts', function () {
    $posts = Post::all();
    return view('posts',[
        "posts" => $posts,
    ]);
});
Route::get('/schedules', function () {
    $schedules = Schedule::all();
    return view('schedules', [
        "schedules" => $schedules,
    ]);
});
