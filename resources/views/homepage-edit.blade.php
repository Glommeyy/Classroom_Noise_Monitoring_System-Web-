<!DOCTYPE html>
<html lang="en">
<head>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <link href="/bootstrap-5.3.3-dist/css/bootstrap.css" rel="stylesheet">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap" rel="stylesheet">
        <script src="https://kit.fontawesome.com/21d40f78df.js" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <title>Real-Time Noise Monitoring System</title>
        <link rel="stylesheet" href="{{ asset('/css/homepage.css') }}">
    </head>
<body>

    <div class="container-fluid">
        <div class="row flex-nowrap">
            <div class="col-auto col-md-3 col-xl-2 px-sm-2 px-0 bg-dark">
                <div class="d-flex flex-column align-items-center align-items-sm-start px-3 pt-2 text-white min-vh-100">
                    <a href="/" class="d-flex flex-column align-items-center pb-3 mt-5 text-white text-decoration-none">
                        <img src="{{ asset('/img/LOGO.png') }}" alt="Logo" class="logo me-3">
                        <p class="fw-bold d-sm-inline logname">Real-Time Noise Monitoring System</p>
                    </a>
                    <ul class="nav nav-pills flex-column mb-sm-auto mb-0 align-items-center align-items-sm-start mt-5 pt-2" id="menu">
                        <li class="nav-item">
                            <a href="{{route('homepage')}}" class="nav-link align-middle px-0">
                                <i class="fa-solid fa-house"></i> <span class="ms-1 d-none d-sm-inline">Home</span>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="nav-link link-light px-0 align-middle ">
                                <i class="fa-solid fa-book"></i> <span class="ms-1 d-none d-sm-inline">Customize</span></a>
                        </li>
                    </ul>
                    <hr>
                    <div class="dropdown pb-4">
                        <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" id="dropdownUser1" data-bs-toggle="dropdown" aria-expanded="false">
                            <img src="/img/profile.png" alt="hugenerd" width="30" height="30" class="rounded-circle">
                            <span class="d-none d-sm-inline mx-1">loser</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-dark text-small shadow">
                            <li><a class="dropdown-item" href="#">Sign out</a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="container mt-5">
                <h2 class="text-center mb-5 pb-5 mt-4">Summary Report for Classroom</h2>
        
                <!-- Search Form -->
                <form method="GET" action="{{ route('homepage') }}" class="row g-3 mb-4">
                    <div class="col-2">
                        <label for="from_date" class="form-label">From Date:</label>
                        <input type="date" class="form-control" name="from_date" id="from_date" value="{{ request('from_date') }}">
                    </div>
                    <div class="col-2">
                        <label for="to_date" class="form-label">To Date:</label>
                        <input type="date" class="form-control" name="to_date" id="to_date" value="{{ request('to_date') }}">
                    </div>
                    <div class="col-1 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">Filter</button>
                    </div>
                </form>

                <form method="GET" action="{{ route('homepage') }}" class="row g-3 mb-4">
                </form>
        
                <!-- Table -->
                <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                    <table class="table table-bordered table-hover text-center w-100">
                        <thead class="table-dark">
                            <tr>
                                <th class="col-3">Date</th>
                                <th class="col-3">Subject</th>
                                <th class="col-1">Occurrence</th>
                                <th class="col-1">Percentage</th>
                                <th class="col-2">Result</th>
                                <th class="col-2">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($soundEvents as $event)
                                <tr class="{{ $event->result === 'Unproductive' ? 'table-danger' : 'table-info' }}">
                                    <td>{{ $event->timestamp }}</td>
                                    <td>{{ $event->subject }}</td>
                                    <td>{{ $event->occurrence }}</td>
                                    <td>{{ $event->percentage }}%</td>
                                    <td><strong>{{ $event->result }}</strong></td>
                                    <td class="d-flex justify-content-center">
                                            <button class="btn btn-warning btn-sm edit-subject-btn ps-4 pe-4 me-2"
                                                data-id="{{ $event->id }}"
                                                data-subject="{{ $event->subject }}">
                                                Edit
                                            </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">No results found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
        
                <div class="text-start mt-1">
                    <a href="{{ route('homepage') }}" class="btn btn-secondary col-2">Reset</a>
                </div>
            </div>
                
            </div>
        </div>
    </div>

    <!-- Edit Subject Modal -->
<div class="modal fade" id="editSubjectModal" tabindex="-1" aria-labelledby="editSubjectModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editSubjectModalLabel">Edit Subject</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="editSubjectForm" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="editSubjectInput" class="form-label">Subject</label>
                        <input type="text" class="form-control" id="editSubjectInput" name="subject" required>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>



<script>
    document.addEventListener("DOMContentLoaded", function () {
        let editButtons = document.querySelectorAll(".edit-subject-btn");

        editButtons.forEach(button => {
            button.addEventListener("click", function () {
                let eventId = this.getAttribute("data-id");
                let subject = this.getAttribute("data-subject");

                // Set the input field with the existing subject
                document.getElementById("editSubjectInput").value = subject;

                // Set the form action dynamically
                document.getElementById("editSubjectForm").action = "{{ url('/homepage-edit') }}/" + eventId;

                // Show the modal
                let editModal = new bootstrap.Modal(document.getElementById("editSubjectModal"));
                editModal.show();
            });
        });
    });
</script>


    


<script src="/bootstrap-5.3.3-dist/js/bootstrap.js"></script>

<script>
    // Refresh the page every 1 minute (60,000 milliseconds)
    setTimeout(function () {
        location.reload();
    }, 60000);
</script>
    

    
    
    
</body>
</html>
