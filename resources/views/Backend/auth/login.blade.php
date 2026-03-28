<!DOCTYPE html>
<html lang="en">

<head>
     <!-- Title Meta -->
     <meta charset="utf-8" />
     <title>Sign In | Lahomes - Real Estate Management Admin Template</title>
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <meta name="description" content="A fully responsive premium admin dashboard template, Real Estate Management Admin Template" />
     <meta name="author" content="Techzaa" />
     <meta http-equiv="X-UA-Compatible" content="IE=edge" />

     <!-- App favicon -->
     <link rel="shortcut icon" href="{{ asset('backend_assets/assets/images/favicon.ico') }}">

     <!-- Vendor css (Require in all Page) -->
     <link href="{{ asset('backend_assets/assets/css/vendor.min.css') }}" rel="stylesheet" type="text/css" />

     <!-- Icons css (Require in all Page) -->
     <link href="{{ asset('backend_assets/assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />

     <!-- App css (Require in all Page) -->
     <link href="{{ asset('backend_assets/assets/css/app.min.css') }}" rel="stylesheet" type="text/css" />

     <!-- Theme Config js (Require in all Page) -->
     <script src="{{ asset('backend_assets/assets/js/config.min.js') }}"></script>
</head>

<body class="authentication-bg">

     <div class="account-pages pt-2 pt-sm-5 pb-4 pb-sm-5">
          <div class="container">
               <div class="row justify-content-center">
                    <div class="col-xl-5">
                         <div class="card auth-card">
                              <div class="card-body p-0">
                                   <div class="p-4">
                                        <div class="mx-auto mb-4 text-center auth-logo">
                                             <a href="{{ route('home.index') }}" class="logo-dark">
                                                  <img src="{{ asset('backend_assets/assets/images/logo-dark.png') }}" height="32" alt="logo dark">
                                             </a>
                                             
                                             <a href="{{ route('home.index') }}" class="logo-light">
                                                  <img src="{{ asset('backend_assets/assets/images/logo-light.png') }}" height="32" alt="logo light">
                                             </a>
                                        </div>

                                        <h4 class="fw-bold text-center fs-18">Welcome Back !</h4>
                                        <p class="text-muted text-center mb-4">Sign in to continue to SU25 Real Estate.</p>

                                        @if ($errors->any())
                                             <div class="alert alert-danger">
                                                  <ul class="mb-0">
                                                       @foreach ($errors->all() as $error)
                                                            <li>{{ $error }}</li>
                                                       @endforeach
                                                  </ul>
                                             </div>
                                        @endif

                                        @if (session('success'))
                                             <div class="alert alert-success">
                                                  {{ session('success') }}
                                             </div>
                                        @endif

                                        <form action="{{ route('login') }}" method="POST" class="auth-form">
                                             @csrf
                                             <div class="mb-3">
                                                  <label for="emailaddress" class="form-label">Email address</label>
                                                  <input class="form-control" type="email" id="emailaddress" name="email" required="" placeholder="Enter your email" value="{{ old('email') }}">
                                             </div>

                                             <div class="mb-3">
                                                  <label for="password" class="form-label">Password</label>
                                                  <input class="form-control" type="password" required="" id="password" name="password" placeholder="Enter your password">
                                             </div>

                                             <div class="mb-3">
                                                  <div class="form-check">
                                                       <input type="checkbox" class="form-check-input" id="checkbox-signin" name="remember">
                                                       <label class="form-check-label" for="checkbox-signin">Remember me</label>
                                                  </div>
                                             </div>

                                             <div class="mb-1 text-center d-grid">
                                                  <button class="btn btn-primary" type="submit">Sign In</button>
                                             </div>
                                        </form>
                                   </div> <!-- end card-body -->
                              </div> <!-- end card -->

                              <div class="row mt-3">
                                   <div class="col-12 text-center">
                                        <p class="text-muted">Need an agent account? <a href="{{ route('agent.register') }}" class="text-primary fw-bold ms-1">Agent Register</a></p>
                                   </div> <!-- end col -->
                              </div>
                              <!-- end row -->

                         </div> <!-- end col -->
                    </div>
                    <!-- end row -->
               </div>
               <!-- end container -->
          </div>
          <!-- end page -->

          <!-- Vendor Javascript (Require in all Page) -->
          <script src="{{ asset('backend_assets/assets/js/vendor.js') }}"></script>

          <!-- App Javascript (Require in all Page) -->
          <script src="{{ asset('backend_assets/assets/js/app.js') }}"></script>

</body>

</html>
