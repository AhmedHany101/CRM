<!DOCTYPE html>
<html dir="ltr">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- Tell the browser to be responsive to screen width -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <!-- Favicon icon -->
    <link rel="icon" type="image/png" sizes="16x16" href="{{asset('assest')}}/logo/logo.png">
    <title>Dashbord-Login</title>
    <!-- Custom CSS -->
    <link href="{{asset('assest')}}/dist/css/style.min.css" rel="stylesheet">
    <style>
              .erroralert {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 20px;
            background-color: red;
            /* Red */
            color: white;
            margin-bottom: 15px;
            z-index: 9999999;
        }

        /* The close button */
        .closebtn {
            margin-left: 15px;
            color: white;
            font-weight: bold;
            float: right;
            font-size: 22px;
            line-height: 20px;
            cursor: pointer;
            transition: 0.3s;
        }
        .google-login-btn {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-top: 10px;
            width: 100%;
            /* Ensure the container spans the full width */
        }

        .btn-google {
            display: flex;
            align-items: center;
            justify-content: center;
            /* Center text and icon inside the button */
            background-color: #fff;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-weight: bold;
            color: black;
            padding: 10px 20px;
            text-decoration: none;
            font-size: 16px;
            color: #555;
            font-family: Arial, sans-serif;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            transition: box-shadow 0.3s ease;
            width: 100%;
            /* Button spans the full width of the container */
        }

        .btn-google:hover {
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .google-icon {
            height: 20px;
            margin-right: 10px;
        }
    </style>
</head>

<body>
    <div class="main-wrapper">
    @if(session('error'))
            <div id="errorMessage" class="alert_danger erroralert"><span class="closebtn" onclick="this.parentElement.style.display='none';">&times;</span>{{ session('error') }}</div>
            <script>
                // Show the error message
                document.getElementById('errorMessage').style.display = 'block';
                // Hide the error message after 5 seconds
                setTimeout(function() {
                    document.getElementById('errorMessage').style.display = 'none';
                }, 5000);
            </script>
            @endif
        <div class="preloader">
            <div class="lds-ripple">
                <div class="lds-pos"></div>
                <div class="lds-pos"></div>
            </div>
        </div>
        <div class="auth-wrapper d-flex no-block justify-content-center align-items-center">
            <div class="auth-box">
                <div id="loginform">
                    <div class="logo">
                        <span class="db"><img src="{{asset('assest')}}/logo/logo.png" height="auto" width="140px" alt="logo" /></span>
                        <h5 class="font-medium m-b-20"></h5>
                    </div>
                    <!-- Form -->
                    <div class="row" dir="rtl" lang="ar">
                        <div class="col-12">
                            <form class="form-horizontal m-t-20" action="{{route('signin')}}" method="post">
                                @csrf
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="basic-addon1"><i class="ti-user"></i></span>
                                    </div>
                                    <input type="text" class="form-control form-control-lg" name="username" placeholder="اسم المستخدم" aria-label="Username" aria-describedby="basic-addon1">
                                </div>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="basic-addon2"><i class="ti-pencil"></i></span>
                                    </div>
                                    <input type="password" class="form-control form-control-lg" name="password" id="password-field" placeholder="كلمة السر" aria-label="Password" aria-describedby="basic-addon1">
                                    <div class="input-group-append">
                                        <button type="button" class="btn btn-outline-secondary" id="toggle-password" onclick="togglePassword()">
                                            <i class="fas fa-eye-slash"></i>
                                        </button>
                                    </div>
                                </div>     
                                <div class="form-group text-center">
                                    <div class="col-xs-12 p-b-20">
                                        <button class="btn btn-block btn-lg btn-info" type="submit">تسجيل</button>
                                    </div>
                                </div>

                                <!-- <div class="google-login-btn col-xs-12 p-b-20">
                                    <a href="javascript:void(0)" class="btn-google">
                                        الدخول بواسطة
                                        <img src="https://image.similarpng.com/very-thumbnail/2020/06/Logo-google-icon-PNG.png" alt="Google Logo" class="google-icon">
                                    </a>
                                </div> -->
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <script>
            function togglePassword() {
                const passwordField = document.getElementById('password-field');
                const toggleButton = document.getElementById('toggle-password');
                const icon = toggleButton.querySelector('i'); // Select the icon inside the button

                if (passwordField.type === 'password') {
                    passwordField.type = 'text';
                    icon.classList.remove('fa-eye-slash');
                    icon.classList.add('fa-eye');
                } else {
                    passwordField.type = 'password';
                    icon.classList.remove('fa-eye');
                    icon.classList.add('fa-eye-slash');
                }
            }
        </script>



    </div>

    <script src="{{asset('assest')}}/assets/libs/jquery/dist/jquery.min.js"></script>
    <!-- Bootstrap tether Core JavaScript -->
    <script src="{{asset('assest')}}/assets/libs/popper.js/dist/umd/popper.min.js"></script>
    <script src="{{asset('assest')}}/assets/libs/bootstrap/dist/js/bootstrap.min.js"></script>
    <!-- ============================================================== -->
    <!-- This page plugin js -->
    <!-- ============================================================== -->
    <script>
        $('[data-toggle="tooltip"]').tooltip();
        $(".preloader").fadeOut();
        // ============================================================== 
        // Login and Recover Password 
        // ============================================================== 
        $('#to-recover').on("click", function() {
            $("#loginform").slideUp();
            $("#recoverform").fadeIn();
        });
    </script>
</body>

</html>