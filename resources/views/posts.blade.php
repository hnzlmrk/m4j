@extends('layouts.app')

@section('css')
<style>
    body {
        background-color: #f8f9fa;
        font-family: 'Roboto', sans-serif;
    }

    .container {
        margin: 2rem auto;
        padding: 1rem;
        background-color: #ffffff;
        border-radius: 8px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    h1 {
        color: #343a40;
        margin-bottom: 2rem;
        font-weight: 300;
    }

    .card {
        border: none;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        margin-bottom: 1.5rem;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .card-header {
        background-color: #007bff;
        color: #ffffff;
        font-weight: 500;
    }

    .card-body {
        padding: 1.5rem;
    }

    .media-placeholder {
        background-color: #e9ecef;
        height: 100px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #6c757d;
        font-weight: 500;
        border-radius: 4px;
    }

    .badge {
        font-size: 0.8rem;
        margin-right: 0.5rem;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
        }
        to {
            opacity: 1;
        }
    }

    .fade-in {
        animation: fadeIn 0.5s ease-out;
    }

    @keyframes slideIn {
        from {
            transform: translateY(-20px);
            opacity: 0;
        }
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }

    .slide-in {
        animation: slideIn 0.5s ease-out;
    }

    .modal-header {
        background-color: #007bff;
        color: #ffffff;
    }

    .modal-body {
        padding: 2rem;
    }

    label {
        color: black;
    }
</style>
@endsection

@section('content')
<div class="container fade-in">
    <h1 class="slide-in"><i class="fas fa-pen"></i> Bejegyzések</h1>
    <button class="btn btn-primary mb-3 slide-in" data-toggle="modal" data-target="#postModal"  onclick="addNewPost()">Add New Post</button>
    @if($posts->isEmpty())
        <p class="text-center text-muted">No posts found.</p>
    @else
        <div class="row">
            @foreach($posts as $post)
            <div class="col-md-6 col-lg-4">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        Post #{{ $post->id }}
                        <button class="btn btn-sm btn-light" onclick="editPost({{ $post->id }})">Edit</button>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">{{ $post->title }}</h5>
                        <p class="card-text">{{ Str::limit($post->excerpt, 100) }}</p>
                        @if($post->keywords)
                            <div class="mb-2">
                                @foreach(explode(',', $post->keywords) as $keyword)
                                    <span class="badge bg-secondary">{{ trim($keyword) }}</span>
                                @endforeach
                            </div>
                        @endif
                        @if($post->description)
                            <p class="card-text"><small class="text-muted">{{ Str::limit($post->description, 150) }}</small></p>
                        @endif
                        @if($post->image)
                            <img src="{{ $post->image }}" alt="Post Image" class="img-fluid mb-2 rounded">
                        @else
                            <div class="media-placeholder mb-2">No Image</div>
                        @endif
                        @if($post->video)
                            <video controls src="{{ $post->video }}" class="img-fluid mb-2 rounded"></video>
                        @endif
                        @if($post->audio)
                            <audio controls src="{{ $post->audio }}" class="w-100 mb-2"></audio>
                        @endif
                        @if($post->categories)
                            <div class="mt-2">
                                <strong>Categories:</strong> {{ $post->categories }}
                            </div>
                        @endif
                        <a href="#" class="btn btn-primary mt-3">Read More</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @endif
</div>

<!-- Post Modal -->
<div class="modal fade" id="postModal" tabindex="-1" role="dialog" aria-labelledby="postModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="postModalLabel">Add/Edit Post</h5>
            </div>
            <div class="modal-body">
                <form id="postForm">
                    <input type="hidden" id="postId">
                    <div class="form-group">
                        <label for="title">Title</label>
                        <input type="text" class="form-control" id="title" required>
                    </div>
                    <div class="form-group">
                        <label for="excerpt">Excerpt</label>
                        <textarea class="form-control" id="excerpt" rows="3" required></textarea>
                    </div>
                    <div class="form-group">
                        <label for="keywords">Keywords (comma-separated)</label>
                        <input type="text" class="form-control" id="keywords">
                    </div>
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea class="form-control" id="description" rows="3"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="image">Image URL</label>
                        <input type="url" class="form-control" id="image">
                    </div>
                    <div class="form-group">
                        <label for="video">Video URL</label>
                        <input type="url" class="form-control" id="video">
                    </div>
                    <div class="form-group">
                        <label for="audio">Audio URL</label>
                        <input type="url" class="form-control" id="audio">
                    </div>
                    <div class="form-group">
                        <label for="categories">Categories</label>
                        <input type="text" class="form-control" id="categories">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" onclick="savePost()">Save Post</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
    function addNewPost() {
        console.log('hi');
        document.getElementById('postForm').reset();
        document.getElementById('postId').value = '';
        document.getElementById('postModalLabel').textContent = 'Add New Post';
        var modal = new bootstrap.Modal(document.getElementById('postModal'));
        modal.show();
    }

    function editPost(postId) {
        fetch(`/api/posts/${postId}`)
            .then(response => response.json())
            .then(post => {
                document.getElementById('postId').value = post.id;
                document.getElementById('title').value = post.title;
                document.getElementById('excerpt').value = post.excerpt;
                document.getElementById('keywords').value = post.keywords;
                document.getElementById('description').value = post.description;
                document.getElementById('image').value = post.image;
                document.getElementById('video').value = post.video;
                document.getElementById('audio').value = post.audio;
                document.getElementById('categories').value = post.categories;

                document.getElementById('postModalLabel').textContent = 'Edit Post';
                var modal = new bootstrap.Modal(document.getElementById('postModal'));
                modal.show();
            })
            .catch(error => console.error('Error:', error));
    }

    function savePost() {
        const postId = document.getElementById('postId').value;
        const postData = {
            title: document.getElementById('title').value,
            excerpt: document.getElementById('excerpt').value,
            keywords: document.getElementById('keywords').value,
            description: document.getElementById('description').value,
            image: document.getElementById('image').value,
            video: document.getElementById('video').value,
            audio: document.getElementById('audio').value,
            categories: document.getElementById('categories').value
        };

        const url = postId ? `/api/posts/${postId}` : '/api/posts';
        const method = postId ? 'PUT' : 'POST';

        fetch(url, {
            method: method,
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(postData)
        })
        .then(response => response.json())
        .then(data => {
            console.log('Success:', data);

            var modal = bootstrap.Modal.getInstance(document.getElementById('postModal'));
            modal.hide();

            location.reload();
        })
        .catch((error) => {
            console.error('Error:', error);
        });
    }

    // CSRF token hozzáadása minden AJAX kéréshez
    document.addEventListener('DOMContentLoaded', function() {
        let token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        document.querySelectorAll('button[type="submit"]').forEach(function(button) {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                let form = this.closest('form');
                let formData = new FormData(form);
                formData.append('_token', token);
                fetch(form.action, {
                    method: form.method,
                    body: formData
                }).then(response => response.json())
                  .then(data => {
                      console.log(data);
                      location.reload();
                  })
                  .catch(error => console.error('Error:', error));
            });
        });
    });
</script>
@endsection
