@extends('layouts.app')

@section('css')
<style>
    body {
        background-color: #f4f7f6;
        font-family: 'Roboto', sans-serif;
    }
    .container {
        margin: 2rem auto;
        padding: 50px;;
        background-color: #ffffff;
        border-radius: 8px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }
    h1 {
        color: #2c3e50;
        margin-bottom: 2rem;
        font-weight: 300;
        animation: slideIn 0.5s ease-out;
    }
    .card {
        border: none;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease;
        animation: slideIn 0.5s ease-out;
    }
    .card:hover {
        transform: translateY(-5px);
    }
    .table {
        background-color: #ffffff;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }
    .table thead th {
        background-color: #34495e;
        color: #ffffff;
        font-weight: 400;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 1rem;
    }
    .table tbody td {
        padding: 1rem;
        vertical-align: middle;
    }
    .table tbody tr {
        transition: background-color 0.3s ease;
        animation: fadeIn 0.5s ease-out;
    }
    .table tbody tr:hover {
        background-color: #f5f7f8;
    }
    .html-content {
        max-height: 100px;
        overflow-y: auto;
        background-color: #f8f9fa;
        padding: 0.5rem;
        border-radius: 4px;
    }
    .editable {
        cursor: pointer;
        transition: background-color 0.3s ease;
    }
    .editable:hover {
        background-color: #e8f0fe;
    }
    .editable input, .editable textarea {
        width: 100%;
        padding: 0.25rem;
        border: 1px solid #ced4da;
        border-radius: 0.25rem;
    }
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    @keyframes slideIn {
        from { transform: translateY(-20px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }
</style>
@endsection

@section('content')
<div class="container">
    <h1>Links for {{ $journalists->name }}</h1>
    <div class="card mb-4">
        <div class="card-body">
            <h5 class="card-title">{{ $journalists->name }}</h5>
            <h6 class="card-subtitle mb-2 text-muted">{{ $journalists->domain }}</h6>
            <p class="card-text">{{ $journalists->rss }}</p>
            <p class="card-text">
                <span class="badge {{ $journalists->is_active ? 'bg-success' : 'bg-danger' }}">
                    {{ $journalists->is_active ? 'Active' : 'Inactive' }}
                </span>
            </p>
        </div>
    </div>

    @if($links->isEmpty())
        <p class="alert alert-info">No links found for this journalist.</p>
    @else
        <div class="table-responsive">
            <table class="table table-hover mt-4">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>URL</th>
                        <th>Is New</th>
                        <th>Post ID</th>
                        <th>Keywords</th>
                        <th>Description</th>
                        <th>HTML Content</th>
                        <th>Plain Text</th>
                        <th>Image</th>
                        <th>Audio</th>
                        <th>Video</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($links as $link)
                    <tr data-id="{{ $link->id }}">
                        <td class="editable" data-field="title">{{ $link->title }}</td>
                        <td class="editable" data-field="url">{{ $link->url }}</td>
                        <td class="editable" data-field="is_new">
                            <span class="badge {{ $link->is_new ? 'bg-success' : 'bg-secondary' }}">
                                {{ $link->is_new ? 'Yes' : 'No' }}
                            </span>
                        </td>
                        <td class="editable" data-field="post_id">{{ $link->post_id ?? '-' }}</td>
                        <td class="editable" data-field="keywords">{{ $link->keywords ?? '-' }}</td>
                        <td class="editable" data-field="description">{{ $link->description ?? '-' }}</td>
                        <td class="editable" data-field="html"><div class="html-content">{{ $link->html }}</div></td>
                        <td class="editable" data-field="plaintext">{{ $link->plaintext ?? '-' }}</td>
                        <td class="editable" data-field="image">{{ $link->image ?? '-' }}</td>
                        <td class="editable" data-field="audio">{{ $link->audio ?? '-' }}</td>
                        <td class="editable" data-field="video">{{ $link->video ?? '-' }}</td>
                        <td>
                            <button class="btn btn-sm btn-danger delete-link" data-id="{{ $link->id }}">Delete</button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection

@section('js')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const rows = document.querySelectorAll('tbody tr');
    rows.forEach((row, index) => {
        row.style.animationDelay = `${index * 0.1}s`;
    });

    // Editable fields
    document.querySelectorAll('.editable').forEach(cell => {
        cell.addEventListener('click', function() {
            const field = this.dataset.field;
            const value = this.innerText;
            const input = field === 'html' || field === 'description' ?
                document.createElement('textarea') :
                document.createElement('input');

            input.value = value;
            this.innerText = '';
            this.appendChild(input);
            input.focus();

            input.addEventListener('blur', function() {
                const newValue = this.value;
                const row = this.closest('tr');
                const id = row.dataset.id;

                // Update via AJAX
                fetch(`/api/journalist-links/${id}`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ [field]: newValue })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.error) {
                        alert(data.error);
                        this.parentNode.innerText = value;
                    } else {
                        this.parentNode.innerText = newValue;
                        if (field === 'is_new') {
                            const badge = document.createElement('span');
                            badge.className = `badge ${newValue == 1 ? 'bg-success' : 'bg-secondary'}`;
                            badge.innerText = newValue == 1 ? 'Yes' : 'No';
                            this.parentNode.innerHTML = '';
                            this.parentNode.appendChild(badge);
                        }
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    this.parentNode.innerText = value;
                });
            });
        });
    });

    // Delete link
    document.querySelectorAll('.delete-link').forEach(button => {
        button.addEventListener('click', function() {
            if (confirm('Are you sure you want to delete this link?')) {
                const id = this.dataset.id;
                fetch(`/api/journalist-links/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        this.closest('tr').remove();
                    } else {
                        alert('Error deleting link');
                    }
                })
                .catch(error => console.error('Error:', error));
            }
        });
    });
});
</script>
@endsection
