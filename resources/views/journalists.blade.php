@extends('layouts.app')

@section('css')
<style>
    body {
        background-color: #f4f7f6;
        font-family: 'Roboto', sans-serif;
    }

    label{
        color: black;
    }

    .container {
        margin: 2rem auto;
        padding: 1rem;
        background-color: #ffffff;
        border-radius: 8px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    h1 {
        color: #2c3e50;
        margin-bottom: 2rem;
        font-weight: 300;
    }

    .btn-primary {
        background-color: #3498db;
        border: none;
        transition: background-color 0.3s ease;
    }

    .btn-primary:hover {
        background-color: #2980b9;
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
    }

    .table tbody tr:hover {
        background-color: #f5f7f8;
    }

    .btn-info,
    .btn-danger {
        border: none;
        transition: all 0.3s ease;
    }

    .btn-info {
        background-color: #2ecc71;
    }

    .btn-info:hover {
        background-color: #27ae60;
    }

    .btn-danger {
        background-color: #e74c3c;
    }

    .btn-danger:hover {
        background-color: #c0392b;
    }

    .modal {
        background-color: rgba(0, 0, 0, 0.5);
        transition: opacity 0.3s ease;
    }

    .modal-content {
        border-radius: 8px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .form-control {
        border-radius: 4px;
        border: 1px solid #bdc3c7;
        transition: border-color 0.3s ease;
    }

    .form-control:focus {
        border-color: #3498db;
        box-shadow: none;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
        }

        to {
            opacity: 1;
        }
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

    .fade-in {
        animation: fadeIn 0.5s ease-out;
    }

    .slide-in {
        animation: slideIn 0.5s ease-out;
    }

    /* Új stílusok a modálhoz */
    .modal.fade .modal-dialog {
        transition: transform 0.3s ease-out;
        transform: translate(0, -50px);
    }

    .modal.show .modal-dialog {
        transform: none;
    }

    .modal-content {
        border: none;
        box-shadow: 0 5px 15px rgba(0,0,0,0.3);
    }

    .modal-header {
        border-bottom: none;
        background-color: #3498db;
        color: #ffffff;
    }

    .modal-footer {
        border-top: none;
    }

    .form-control {
        border: 2px solid #ddd;
        transition: border-color 0.3s ease;
    }

    .form-control:focus {
        border-color: #3498db;
        box-shadow: none;
    }

    .modal .slide-in {
        opacity: 0;
        transform: translateY(20px);
        transition: opacity 0.5s ease, transform 0.5s ease;
    }

    .modal.show .slide-in {
        opacity: 1;
        transform: translateY(0);
    }
</style>
@endsection

@section('content')
<div class="container fade-in">
    <h1 class="slide-in"><i class="fas fa-user-tie"></i> Journalists</h1>
    <button id="addJournalist" class="btn btn-primary mb-3 slide-in">Add Journalist</button>
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Domain</th>
                <th>RSS</th>
                <th>Active</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="journalistTableBody">
            <!-- Journalists data will be loaded here by AJAX -->
        </tbody>
    </table>
</div>

<!-- Journalist Form Modal -->
<div id="journalistFormModal" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-user-edit mr-2"></i> Journalist
                </h5>
            </div>
            <div class="modal-body">
                <form id="journalistForm">
                    <input type="hidden" id="journalistId">
                    <div class="form-group slide-in">
                        <label for="journalistName">Name</label>
                        <input type="text" class="form-control" id="journalistName" placeholder="Újságíró egyedei neve" required>
                    </div>
                    <div class="form-group slide-in" style="animation-delay: 0.1s;">
                        <label for="journalistDomain">Domain</label>
                        <input type="text" class="form-control" id="journalistDomain" placeholder="https://domain.com" required>
                    </div>
                    <div class="form-group slide-in" style="animation-delay: 0.2s;">
                        <label for="journalistRss">RSS</label>
                        <input type="url" placeholder="https://domain.com/rss.xml" class="form-control" id="journalistRss" required>
                    </div>
                    <div class="form-group slide-in" style="animation-delay: 0.3s;">
                        <label for="journalistIsActive">Is Active</label>
                        <select class="form-control" id="journalistIsActive">
                            <option value="1">Yes</option>
                            <option value="0">No</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" onclick="saveJournalist()">
                    <i class="fas fa-save mr-2"></i>Save changes
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        loadJournalists();

        function loadJournalists() {
            fetch('/api/journalists')
                .then(response => response.json())
                .then(journalists => {
                    const tbody = document.getElementById('journalistTableBody');
                    tbody.innerHTML = '';
                    journalists.forEach((journalist, index) => {
                        const tr = document.createElement('tr');
                        tr.innerHTML = `
                            <td>${journalist.id}</td>
                            <td><img width="40px" height="40px" src="https://www.google.com/s2/favicons?sz=64&domain_url=${journalist.domain}"> <a href="/${journalist.name}/links">${journalist.name}</a></td>
                            <td>${journalist.domain}</td>
                            <td>${journalist.rss}</td>
                            <td>${journalist.is_active ? 'Yes' : 'No'}</td>
                            <td>
                                <button onclick="editJournalist(${journalist.id})" class="btn btn-info">Edit</button>
                                <button onclick="deleteJournalist(${journalist.id})" class="btn btn-danger">Delete</button>
                            </td>`;
                        tbody.appendChild(tr);

                        setTimeout(() => {
                            tr.classList.add('show');
                        }, index * 100);
                    });
                })
                .catch(err => alert('Error loading data.'));
        }

        window.editJournalist = function(id) {
            fetch(`/api/journalists/${id}`)
                .then(response => response.json())
                .then(journalist => {
                    document.getElementById('journalistId').value = journalist.id;
                    document.getElementById('journalistName').value = journalist.name;
                    document.getElementById('journalistDomain').value = journalist.domain;
                    document.getElementById('journalistRss').value = journalist.rss;
                    document.getElementById('journalistIsActive').value = journalist.is_active ? '1' : '0';
                    showModal();
                })
                .catch(err => alert('Error fetching journalist.'));
        };

        window.saveJournalist = function() {
            const id = document.getElementById('journalistId').value;
            const name = document.getElementById('journalistName').value;
            const domain = document.getElementById('journalistDomain').value;
            const rss = document.getElementById('journalistRss').value;
            const isActive = document.getElementById('journalistIsActive').value;

            const journalist = {
                name,
                domain,
                rss,
                is_active: isActive
            };
            const method = id ? 'PUT' : 'POST';
            const url = id ? `/api/journalists/${id}` : '/api/journalists';

            fetch(url, {
                    method: method,
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(journalist)
                })
                .then(response => {
                    if (response.ok) {
                        loadJournalists();
                        closeModal();
                    } else {
                        alert('Error saving journalist.');
                    }
                })
                .catch(err => alert('Error saving journalist.'));
        };

        window.deleteJournalist = function(id) {
            if (confirm('Are you sure?')) {
                fetch(`/api/journalists/${id}`, {
                        method: 'DELETE'
                    })
                    .then(response => {
                        if (response.ok) {
                            loadJournalists();
                        } else {
                            alert('Error deleting journalist.');
                        }
                    })
                    .catch(err => alert('Error deleting journalist.'));
            }
        };

        function showModal() {
            const modal = document.getElementById('journalistFormModal');
            modal.classList.add('show');
            modal.style.display = 'block';
            document.body.classList.add('modal-open');
            setTimeout(() => {
                const slideIns = modal.querySelectorAll('.slide-in');
                slideIns.forEach(el => el.classList.add('show'));
            }, 100);
        }

        function closeModal() {
            const modal = document.getElementById('journalistFormModal');
            modal.classList.remove('show');
            setTimeout(() => {
                modal.style.display = 'none';
                document.body.classList.remove('modal-open');
            }, 300);
        }

        document.getElementById('addJournalist').addEventListener('click', function() {
            document.getElementById('journalistId').value = '';
            document.getElementById('journalistName').value = '';
            document.getElementById('journalistDomain').value = '';
            document.getElementById('journalistRss').value = '';
            document.getElementById('journalistIsActive').value = '1';
            showModal();
        });

        document.querySelectorAll('[data-dismiss="modal"]').forEach(button => {
            button.addEventListener('click', closeModal);
        });

        window.onclick = function(event) {
            const modal = document.getElementById('journalistFormModal');
            if (event.target == modal) {
                closeModal();
            }
        }
    });
</script>
@endsection
