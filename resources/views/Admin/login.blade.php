<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Login Form</title>
    <link href="//maxcdn.bootstrapcdn.com/bootstrap/4.1.1/css/bootstrap.min.css" rel="stylesheet">
    <script src="//maxcdn.bootstrapcdn.com/bootstrap/4.1.1/js/bootstrap.min.js"></script>
    <script src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"
        integrity="sha384-HJX27b82qzMjmsaXG4fz+YpXtgV9Ape3x1wjdo3MOGoQvTNSBrBUkR2ibl7A4CRL" crossorigin="anonymous">
        <style>
            body, html {
                height: 100%;
                margin: 0;
            }
            .gradient-custom-text {

            background: linear-gradient(to right, #6776f4, #7580dd);
            -webkit-background-clip: text;
            color: transparent;
            }
            .gradient-custom-text:hover{
                background: linear-gradient(to right, #6776f4, #7580dd);
            -webkit-background-clip: text;
            color: transparent;
            }
            .gradient-form {
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                background-color:#eeee;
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
                background: -webkit-linear-gradient(to right,#6776f4, #7580dd);
                background: linear-gradient(to right,#6776f4, #7580dd);
            }
        </style>
</head>

<body>

    <section class="gradient-form">
        <div class="container-fluid">
            <div class="row d-flex ">
                <div class="col-lg-12">
                    <div class="card rounded-3 text-black">
                        <div class="row g-0">
                            <div class="col-lg-6">
                                <div class="card-body p-md-5 mx-md-4">
                                    <div class="text-center">
                                        <h3 class="text-center text-black pt-1">Login Form</h3>
                                        <h4 class="mt-1 mb-2 pb-1">We are The <a href="https://nwlogics.com" class="gradient-custom-text" >Nwlogics</a> Team</h4>
                                    </div>
                                    <form id="login-form" class="form" action="{{ url('postlogin') }}" method="POST">
                                        {{ csrf_field() }}
                                        <div class="form-outline mb-2">
                                            <label class="form-label mb-0" for="form2Example11">Username</label>
                                            <input type="email" name="email" id="form2Example11"
                                                class="form-control" placeholder="Email address" />
                                        </div>
                                        <div class="form-outline mb-2">
                                            <label class="form-label mb-0" for="form2Example22">Password</label>
                                            <input type="password" name="password" id="form2Example22"
                                                class="form-control" placeholder="Enter Your Password" />
                                                <div style="margin-top: 5px;display: flex; font-size:14px; align-items: center;"><input type="checkbox" id="show-password"
                                                onclick="togglePasswordVisibility()"><a style="margin-left: 5px";>Show Password</a></div>
                                        </div>
                                        <div class="text-center pt-1 mb-0 pb-1">
                                            <button class="btn  btn-block fa-lg gradient-custom-2"
                                            style="color: #eee;"  type="submit">Log in</button>
                                            <a class="text-muted" href="#!">Forgot password?</a>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-center pb-4">
                                            <p class="mb-0 me-2">Don't have an account?</p>
                                            <a href="{{ url('register') }}"
                                                class="btn btn-outline-danger" style="margin-left: 5px;">Create new</a>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            <div class="col-lg-6 d-flex align-items-center gradient-custom-2">
                                <div class="text-white px-3 py-4 p-md-5 mx-md-4">
                                    <h4 class="mb-4">We are more than just a company</h4>
                                    <p class="medium mb-0">At the intersection of imagination and technology, we architect the future, one line of code at a time.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        function togglePasswordVisibility() {
            var passwordInput = document.getElementById("form2Example22");
            var checkbox = document.getElementById("show-password");

            if (checkbox.checked) {
                passwordInput.type = "text";
            } else {
                passwordInput.type = "password";
            }
        }
    </script>

</body>

</html>

