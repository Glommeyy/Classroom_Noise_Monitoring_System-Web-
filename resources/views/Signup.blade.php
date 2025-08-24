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
      .card{
        box-shadow: rgba(0, 0, 0, 0.07) 0px 1px 2px, rgba(0, 0, 0, 0.07) 0px 2px 4px, rgba(0, 0, 0, 0.07) 0px 4px 8px, rgba(0, 0, 0, 0.07) 0px 8px 16px, rgba(0, 0, 0, 0.07) 0px 16px 32px, rgba(0, 0, 0, 0.07) 0px 32px 64px;
      }
    </style>
</head>
<body>
    <section class="vh-100 bg-image">
    <div class="mask d-flex align-items-center h-100 gradient-custom-3">
      <div class="container h-100">
        <div class="row d-flex justify-content-center align-items-center h-100">
          <div class="col-12 col-md-9 col-lg-7 col-xl-6">
            <div class="card" style="border-radius: 15px;">
              <div class="text-center mt-3">
                <img src="{{ asset('/img/LOGO.png') }}" alt="BootstrapBrain Logo" height="97">
              <h5>Real-Time Noise Monitoring System</h5>
            </div>
              <div class="card-body p-5">
                <h2 class="text-uppercase text-center mb-5">Create an account</h2>
  
                <form method="POST" action="{{route("Singup.Post")}}">
                  @csrf

                  <div data-mdb-input-init class="form-outline mb-2">
                    @if($errors->has('name'))
                      <span class="text-danger">{{$errors->first('name')}}</span>
                    @endif
                    <input type="text" name="name" id="form3Example1cg" class="form-control form-control-lg" />
                    <label class="form-label" for="form3Example1cg">Your Name</label>
                  </div>
  
                  <div data-mdb-input-init class="form-outline mb-2">
                    @if($errors->has('email'))
                      <span class="text-danger">{{$errors->first('email')}}</span>
                    @endif
                    <input type="email" name="email" id="form3Example3cg" class="form-control form-control-lg" />
                    <label class="form-label" for="form3Example3cg">Your Email</label>
                  </div>
  
                  <div data-mdb-input-init class="form-outline mb-2">
                    @if($errors->has('password'))
                      <span class="text-danger">{{$errors->first('password')}}</span>
                    @endif
                    <input type="password" name="password" id="form3Example4cg" class="form-control form-control-lg" />
                    <label class="form-label" for="form3Example4cg">Password</label>
                  </div>
                  <div data-mdb-input-init class="form-outline mb-2">
                    <input type="password" name="password_confirmation" id="form3Example4cdg" class="form-control form-control-lg" />
                    <label class="form-label" for="form3Example4cdg">Repeat your password</label>
                  </div>
  
                  @if($errors->has('terms'))
                    <p class="text-danger d-flex justify-content-center">{{$errors->first('terms')}}</p>
                  @endif
                  <div class="form-check d-flex justify-content-center mb-3">
                    <input class="form-check-input me-2" type="checkbox" name="terms" id="form2Example3cg" />
                    <label class="form-check-label" for="form2Example3cg">
                      I agree to all statements in <a href="#!" class="text-body"><u>Terms of service</u></a>
                    </label>
                  </div>
  
                  <div class="d-flex justify-content-center">
                    <button type="submit" class="button-89 ps-5 pe-5 pt-3 pb-3" role="button">SIGN UP</button>
                  </div>
  
                  <p class="text-center text-muted mt-3 mb-0">Have already an account? <a href="#!"
                      class="fw-bold text-body"><u>Login here</u></a></p>
  
                </form>
  
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <script src="/bootstrap-5.3.3-dist/js/bootstrap.js"></script>
</body>
</html>