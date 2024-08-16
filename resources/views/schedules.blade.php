@extends('layouts.app')

@section('css')
<style>
    body {
        background-color: #f8f9fa;
        font-family: 'Roboto', sans-serif;
    }
    label{
        color:black;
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
        background-color: #007bff;
        color: #ffffff;
        font-weight: 400;
        text-transform: uppercase;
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
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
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
        border-radius: 4px;
        border: 2px solid #ddd;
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

    .modal.fade .modal-dialog {
        transition: transform 0.3s ease-out;
        transform: translate(0, -50px);
    }

    .modal.show .modal-dialog {
        transform: none;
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
        <h1 class="slide-in"><i class="fas fa-terminal"></i> Parancsok</h1>
        <button class="btn btn-primary mb-3 slide-in" onclick="addNewSchedule()">Add New Schedule</button>
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Command</th>
                    <th>Schedule</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="scheduleTableBody">
                <!-- Schedules will be loaded here by AJAX -->
            </tbody>
        </table>
    </div>

    <!-- Schedule Modal -->
    <div id="scheduleModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="scheduleModalLabel">
                        <i class="fas fa-calendar-alt mr-2"></i> Add/Edit Schedule
                    </h5>
                </div>
                <div class="modal-body">
                    <form id="scheduleForm">
                        <input type="hidden" id="scheduleId">
                        <div class="form-group">
                            <label for="command">Command</label>
                            <input type="text" class="form-control" id="command" placeholder="Enter command" required>
                        </div>
                        <div class="form-group">
                            <label for="schedule">Schedule (Ms)</label>
                            <input type="text" class="form-control" id="schedule" placeholder="14400" required>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" onclick="saveSchedule()">
                        <i class="fas fa-save mr-2"></i>Save Schedule
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            loadSchedules();

            function loadSchedules() {
                fetch('/api/schedules')
                    .then(response => response.json())
                    .then(schedules => {
                        const scheduleTableBody = document.getElementById('scheduleTableBody');
                        let rows = '';
                        schedules.forEach(schedule => {
                            rows += `
                        <tr>
                            <td>${schedule.id}</td>
                            <td>${schedule.command}</td>
                            <td>${schedule.schedule}</td>
                            <td>
                                <button class="btn btn-info" onclick="editSchedule(${schedule.id})">Edit</button>
                                <button class="btn btn-danger" onclick="deleteSchedule(${schedule.id})">Delete</button>
                            </td>
                        </tr>
                    `;
                        });
                        scheduleTableBody.innerHTML = rows;
                    })
                    .catch(error => console.error('Error loading schedules:', error));
            }
        });

        function addNewSchedule() {
            document.getElementById('scheduleForm').reset();
            document.getElementById('scheduleId').value = '';
            document.getElementById('scheduleModalLabel').textContent = 'Add New Schedule';
            var modal = new bootstrap.Modal(document.getElementById('scheduleModal'));
            modal.show();
        }

        function editSchedule(scheduleId) {
            fetch(`/api/schedules/${scheduleId}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(schedule => {
                    document.getElementById('scheduleId').value = schedule.id;
                    document.getElementById('command').value = schedule.command;
                    document.getElementById('schedule').value = schedule.schedule;

                    document.getElementById('scheduleModalLabel').textContent = 'Edit Schedule';
                    var modal = new bootstrap.Modal(document.getElementById('scheduleModal'));
                    modal.show();
                })
                .catch(error => console.error('Error:', error));
        }

        function deleteSchedule(scheduleId) {
            if (confirm('Are you sure you want to delete this schedule?')) {
                fetch(`/api/schedules/${scheduleId}`, {
                        method: 'DELETE',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        }
                    })
                    .then(response => {
                        if (response.ok) {
                            console.log('Schedule deleted successfully');
                            location.reload(); // Az oldal frissítése az adatok újratöltéséhez
                        } else {
                            throw new Error('Failed to delete the schedule');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Error deleting schedule.');
                    });
            }
        }

        function saveSchedule() {
            const scheduleId = document.getElementById('scheduleId').value;
            const scheduleData = {
                command: document.getElementById('command').value,
                schedule: document.getElementById('schedule').value
            };

            const url = scheduleId ? `/api/schedules/${scheduleId}` : '/api/schedules';
            const method = scheduleId ? 'PUT' : 'POST';

            fetch(url, {
                    method: method,
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(scheduleData)
                })
                .then(response => response.json())
                .then(data => {
                    console.log('Success:', data);
                    var modal = bootstrap.Modal.getInstance(document.getElementById('scheduleModal'));
                    modal.hide();
                    location.reload();
                })
                .catch((error) => {
                    console.error('Error:', error);
                });
        }
    </script>
@endsection
