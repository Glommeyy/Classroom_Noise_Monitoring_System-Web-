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
                        <p class="fw-bold d-sm-inline logname">Summary Report for</p>
                    </a>
                    <ul class="nav nav-pills flex-column mb-sm-auto mb-0 align-items-center align-items-sm-start mt-5 pt-2" id="menu">
                        <li class="nav-item">
                            <a href="#" class="nav-link link-light align-middle px-0">
                                <i class="fa-solid fa-house"></i> <span class="ms-1 d-none d-sm-inline">Home</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{route('homepage-edit')}}" class="nav-link px-0 align-middle">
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
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button class="logbut" type="submit">Logout</button>
                                </form>  
                            </li>
                            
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
                                        <button class="btn btn-info btn-sm view-details ps-4 pe-4 me-2"
                                            data-subject="{{ $event->subject }}"
                                            data-occurrence="{{ $event->occurrence }}"
                                            data-timestamp="{{ $event->timestamp }}"
                                            data-percentage="{{ $event->percentage }}"
                                            data-result="{{ $event->result }}">
                                            View
                                        </button>
                
                                        <form action="{{ route('homepage.destroy', $event->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm ps-4 pe-4" onclick="return confirm('Are you sure you want to delete this row?');">
                                                Delete
                                            </button>
                                        </form>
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


    <div class="modal fade" id="eventDetailsModal" tabindex="-1" aria-labelledby="eventDetailsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content shadow-lg">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="eventDetailsModalLabel">
                        <i class="bi bi-info-circle-fill"></i> Sound Event Details
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-4">
                        <!-- Left Side: Event Details -->
                        <div class="col-md-6 d-flex align-items-stretch">
                            <div class="card border-0 shadow-sm w-100">
                                <div class="card-body">
                                    <h5 class="card-title text-primary"><i class="bi bi-calendar-event"></i> Event Info</h5>
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item"><strong>Subject:</strong> <span id="modalSubject"></span></li>
                                        <li class="list-group-item"><strong>Occurrence:</strong> <span id="modalOccurrence"></span></li>
                                        <li class="list-group-item"><strong>Timestamp:</strong> <span id="modalTimestamp"></span></li>
                                        <li class="list-group-item">
                                            <strong>Percentage:</strong> <span id="modalPercentage" class="badge bg-info"></span>%
                                        </li>
                                        <li class="list-group-item">
                                            <strong>Result:</strong> 
                                            <span id="modalResult" class="badge text-dark"></span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
    
                        <!-- Right Side: Chart (Fixed Height) -->
                        <div class="col-md-6 d-flex align-items-stretch">
                            <div class="card border-0 shadow-sm w-100">
                                <h5 class="card-title text-primary"><i class="fa-solid fa-chart-simple"></i></i> Statistics (occurrence vs. max occurrence)</h5>
                                <div class="card-body d-flex align-items-center justify-content-center">
                                    <canvas id="statsChart" style="width: 100%; height: 250px;"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    


    <script src="/bootstrap-5.3.3-dist/js/bootstrap.js"></script>


    <script>
        document.addEventListener("DOMContentLoaded", function () {
            let statsChart; // Global variable for Chart.js
    
            document.querySelectorAll(".view-details").forEach(button => {
                button.addEventListener("click", function () {
                    // Get row data from button attributes
                    let subject = this.getAttribute("data-subject");
                    let occurrence = parseInt(this.getAttribute("data-occurrence"));
                    let timestamp = this.getAttribute("data-timestamp");
                    let percentage = this.getAttribute("data-percentage");
                    let result = this.getAttribute("data-result");
    
                    // Set modal text
                    document.getElementById("modalSubject").textContent = subject;
                    document.getElementById("modalOccurrence").textContent = occurrence;
                    document.getElementById("modalTimestamp").textContent = timestamp;
                    document.getElementById("modalPercentage").textContent = percentage + "%";
                    document.getElementById("modalResult").textContent = result;
    
                    // Initialize or update Chart.js graph
                    let ctx = document.getElementById("statsChart").getContext("2d");
    
                    if (statsChart) {
                        statsChart.destroy(); // Destroy previous chart instance
                    }
    
                    statsChart = new Chart(ctx, {
                        type: "bar",
                        data: {
                            labels: ["Total Possible (1200)", "Actual"],
                            datasets: [{
                                label: "Occurrence Stats",
                                data: [1200, occurrence],
                                backgroundColor: ["#007bff", "#dc3545"],
                                borderColor: ["#0056b3", "#a71d2a"],
                                borderWidth: 2
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    max: 1200, // Keep graph height fixed
                                    ticks: { stepSize: 200 }
                                }
                            },
                            plugins: {
                                legend: { display: false },
                                annotation: {
                                    annotations: {
                                        criticalLine: {
                                            type: "line",
                                            yMin: 840,
                                            yMax: 840,
                                            borderColor: "red",
                                            borderWidth: 2,
                                            borderDash: [6, 6],
                                            label: {
                                                content: "Critical Level (840)",
                                                enabled: true,
                                                position: "end",
                                                backgroundColor: "red",
                                                color: "white",
                                                padding: 4
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    });
    
                    // Show the modal
                    new bootstrap.Modal(document.getElementById("eventDetailsModal")).show();
                });
            });
        });
    </script>

<script>
    // Refresh the page every 1 minute (60,000 milliseconds)
    setTimeout(function () {
        location.reload();
    }, 60000);
</script>
    

    
    
    
</body>
</html>
