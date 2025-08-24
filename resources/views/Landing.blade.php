<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
            <link href="/bootstrap-5.3.3-dist/css/bootstrap.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap" rel="stylesheet">
    <title>Real-Time Noise Monitoring System</title>
    <link rel="stylesheet" href="{{ asset('/css/landing.css') }}">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light pt-3 pb-3 navs" style="position: sticky; top: 0; z-index: 1000;">
        <div class="container-fluid">
            <img src="{{ asset('/img/LOGO.png') }}" alt="Logo" class="logo"><span class="log_name">Real-Time Noise Monitoring System</span>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarTogglerDemo02" aria-controls="navbarTogglerDemo02" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse nav-button" id="navbarTogglerDemo02">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item log">
                        <a class="login" href="{{route("login")}}">Login</a>
                    </li>
                    <li class="nav-item log me-5">
                        <a class="login" href="{{route("Signup")}}">Signup</a>
                    </li>
                    <li class="nav-item">
                        <button onclick="document.location='{{route('login')}}'" class="button-89" role="button">MONITOR NOW!</button>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    

    <div class="contenter">
        <div class="left">
            <h1>Real-Time Noise Monitoring System for Classroom Disturbances</h1>
            <p>
                This system tracks classroom noise using an Arduino UNO to measure sound levels in real time. It helps
                identify noise disturbances, offering insights to improve the learning environment and enhance student focus.
            </p>

            <button onclick="document.location='{{route('login')}}'" class="button-89" id="but" role="button">START MONITORING</button>
        </div>
        
        <div class="right">
            <img src="{{ asset('/img/pic.png') }}" alt="device picture" class="dev_pic">
        </div>

    </div>




    <script src="/bootstrap-5.3.3-dist/js/bootstrap.js"></script>
</body>
</html>