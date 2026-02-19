<link href="//maxcdn.bootstrapcdn.com/bootstrap/4.1.1/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
<script src="//maxcdn.bootstrapcdn.com/bootstrap/4.1.1/js/bootstrap.min.js"></script>
<script src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"
    integrity="sha384-HJX27b82qzMjmsaXG4fz+YpXtgV9Ape3x1wjdo3MOGoQvTNSBrBUkR2ibl7A4CRL"
    crossorigin="anonymous">

<script>
    function togglePasswordVisibility() {
        var passwordInput = document.getElementById("password");
        var checkbox = document.getElementById("show-password");

        if (checkbox.checked) {
            passwordInput.type = "text";
        } else {
            passwordInput.type = "password";
        }
    }
</script>

<style>
    body, html {
        height: 100%;
        margin: 0;
    }

    .gradient-form {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color:white;
    }

    .card {
        border: none;
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        overflow: hidden;
    }

    .card-body {
        padding: 2rem;
    }

    .form-control {
        border-radius: 0;
        font-size: 0.9rem;
    }

    .gradient-custom-2 {
        background: #fccb90;
        background: -webkit-linear-gradient(to right, #6776f4, #7580dd);
        background: linear-gradient(to right, #6776f4, #7580dd);
    }
    .gradient-custom-text {
    
      background: linear-gradient(to right, #6776f4, #7580dd);
      -webkit-background-clip: text;
      color: transparent;
    }
    .gradient-custom-text:hover {
    
    background: linear-gradient(to right, #6776f4, #7580dd);
    -webkit-background-clip: text;
    color: transparent;
  }
</style>

<section class="gradient-form" style="background-color: #eee;">
    <div class="container-fluid">
        <div class="row d-flex">
            <div class="col-lg-12">
                <div class="card rounded-3 text-black">
                    <div class="row g-0">
                        <div class="col-lg-6 d-flex align-items-center gradient-custom-2">
                            <div class="text-white px-3 py-4 p-md-5 mx-md-4">
                                <h4 class="mb-4">Become a part of our community</h4>
                                <p class="small mb-0">At <a href="https://nwlogics.com" style="text-decoration:none; color:white; font-size:16px;">
                                   <b>Nwlogics</b> </a> , we're not just building products; we're fostering a vibrant community of innovators, collaborators, and change-makers. We invite you to be a part of something extraordinary!.
                                </p>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="card-body p-md-5 mx-md-4">

                                <div class="text-center">
                                    <h3 class="text-center text-black pt-1">Register Form</h3>
                                    {{-- <h4 class="mt-1 mb-2 pb-1">Join The <a href="https://nwlogics.com" class="gradient-custom-2" style=" text-decoration:none;">Nwlogics</a>  Team</h4> --}}
                                    <h4 class="mt-1 mb-2 pb-1">Join The <a href="https://nwlogics.com" class="gradient-custom-text" style="text-decoration: none;">Nwlogics</a>Team</h4>

                                </div>

                                <form id="register-form" class="form" action="{{ url('/postregister') }}" method="POST">
                                    {{ csrf_field() }}
                                    {{-- <p>Please fill in the details to create an account</p> --}}

                                    <div class="form-outline mb-2">
                                        <label class="form-label mb-0"  for="name">Name</label>
                                        <input type="text" name="name" id="name" class="form-control" placeholder="Your Name" />
                                        @if ($errors->has('name'))
                                            <div style="margin-top: 5px; color:red;" role="alert">
                                                <span>{{ $errors->first('name') }}</span>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="form-outline mb-2">
                                        <label class="form-label mb-0"  for="email">Email</label>
                                        <input type="email" name="email" id="email" class="form-control" placeholder="Email address" />
                                        @if ($errors->has('email'))
                                            <div style="margin-top: 5px; color:red;" role="alert">
                                                <span>{{ $errors->first('email') }}</span>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="form-outline mb-2" >
                                        <label class="form-label mb-0" for="password">Password</label>
                                        <input type="password" name="password" id="password" class="form-control" placeholder="Please Enter Password" />
                                       <div style="margin-top: 5px;display: flex; font-size:14px; align-items: center;"><input type="checkbox" id="show-password" onclick="togglePasswordVisibility()"><a style="margin-left: 5px;">Show Password</a></div> 
                                       
                                        @if ($errors->has('password'))
                                            <div style="margin-top: 5px; color:red;" role="alert">
                                                <span>{{ $errors->first('password') }}</span>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="form-group">
                                        <button class="btn btn-block fa-lg gradient-custom-2 mb-3" style="color: #eee;" type="submit">Register</button>
                                    </div>

                                    <div class="d-flex align-items-center justify-content-center pb-4">
                                        <p class="mb-0 me-2">Already have an account?</p>
                                        <a href="{{ url('login') }}" class="btn btn-outline-danger ml-2">Log in</a>
                                    </div>
                                </form>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


