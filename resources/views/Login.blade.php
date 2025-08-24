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
    <style>
      .carder{
        box-shadow: rgba(0, 0, 0, 0.25) 0px 54px 55px, rgba(0, 0, 0, 0.12) 0px -12px 30px, rgba(0, 0, 0, 0.12) 0px 4px 6px, rgba(0, 0, 0, 0.17) 0px 12px 13px, rgba(0, 0, 0, 0.09) 0px -3px 5px;
      }
    </style>
</head>
<body>

<!-- Login 10 - Bootstrap Brain Component -->
<section class="py-3 py-md-5 py-xl-8">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-12 col-sm-10 col-md-8 col-lg-6 col-xl-5 col-xxl-4">
        <div class="mb-5">
          <div class="text-center mb-4">
              <img src="{{ asset('/img/LOGO.png') }}" alt="BootstrapBrain Logo" height="97">
            <h5>Real-Time Noise Monitoring System</h5>
          </div>
          <h3 class="text-center mb-4 mt-5">Welcome back you've been missed!</h3>
          @if(session()->has("success"))
          <div class="alert alert-success text-center">
            {{session()->get("success")}}
          </div>
        @endif

        @if(session()->has("error"))
        <div class="alert alert-success text-center">
          {{session()->get("error")}}
        </div>
      @endif
        </div>
        <div class="card border border-light-subtle rounded-4 carder">
          <div class="card-body p-3 p-md-4 p-xl-5">

            <form method="POST" action="{{route("login.Post")}}">
              @csrf
              <h3 class="text-center mb-4">LOGIN</h3>
              <div class="row gy-3 overflow-hidden">
                <div class="col-12">
                  <div class="form-floating mb-3">
                    <input type="email" class="form-control" name="email" id="email" placeholder="name@example.com" required>
                    <label for="email" class="form-label">Email</label>
                      @if($errors->has('email'))
                        <span class="text-danger">{{$errors->first('email')}}</span>
                      @endif
                  </div>
                </div>
                <div class="col-12">
                  <div class="form-floating mb-3">
                    <input type="password" class="form-control" name="password" id="password" value="" placeholder="Password" required>
                    <label for="password" class="form-label">Password</label>
                    @if($errors->has('password'))
                    <span class="text-danger">{{$errors->first('password')}}</span>
                    @endif
                  </div>
                </div>
                <div class="col-12">
                  <div class="d-grid mt-3">
                    <button class="button-89" type="submit" role="submit">LOGIN</button>
                  </div>
                </div>
              </div>
            </form>

          </div>
        </div>
        <div class="d-flex gap-2 gap-md-4 flex-column flex-md-row justify-content-md-center mt-4">
          <a href="{{route('Signup')}}" class="link-secondary text-decoration-none">Create new account</a>
        </div>
      </div>
    </div>
  </div>
</section>




<script src="/bootstrap-5.3.3-dist/js/bootstrap.js"></script>
</body>
</html>