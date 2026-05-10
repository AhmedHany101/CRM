<!DOCTYPE html>
<html dir="rtl" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- Tell the browser to be responsive to screen width -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Favicon icon -->
    <link rel="icon" type="image/png" sizes="16x16" href="{{asset('assest')}}/logo/logo.png">
    <title>CRM</title>
    <!-- Custom CSS -->
    <link href="{{asset('assest')}}/assets/libs/chartist/dist/chartist.min.css" rel="stylesheet">
    <link href="{{asset('assest')}}/assets/extra-libs/c3/c3.min.css" rel="stylesheet">
    <link href="{{asset('assest')}}/assets/extra-libs/jvector/jquery-jvectormap-2.0.2.css" rel="stylesheet" />
    <!-- Custom CSS -->
    <link href="{{asset('assest')}}/dist/css/style.min.css" rel="stylesheet">
    <link href="{{asset('assest')}}/assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.css" rel="stylesheet">
    <style>
        * {
            font-family: 'Cairo', 'Noto Sans Arabic', 'Amiri', Arial, sans-serif;
        }
    </style>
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

        .successalert {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 20px;
            background-color: green;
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
    </style>
</head>

<body>
    <!-- error and success message  -->
    @if ($errors->any())
    <div id="errorMessage" class="alert_danger erroralert">
        <span class="closebtn" onclick="this.parentElement.style.display='none';">&times;</span>
        <ul style="text-decoration: none;">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    <script>
        // Show the error message
        document.getElementById('errorMessage').style.display = 'block';
        // Hide the error message after 5 seconds
        setTimeout(function() {
            document.getElementById('errorMessage').style.display = 'none';
        }, 5000);
    </script>
    @endif

    @if(session('success'))
    <div id="successalert" class="alert_danger successalert">
        <span class="closebtn" onclick="this.parentElement.style.display='none';">&times;</span>
        {{ session('success') }}
    </div>
    <script>
        // Show the success message
        document.getElementById('successalert').style.display = 'block';
        // Hide the success message after 5 seconds
        setTimeout(function() {
            document.getElementById('successalert').style.display = 'none';
        }, 5000);
    </script>
    @endif
    @if(session('error'))
    <div id="errorMessage" class="alert_danger erroralert">
        <span class="closebtn" onclick="this.parentElement.style.display='none';">&times;</span>
        {{ session('error') }}
    </div>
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
    <div id="main-wrapper">
        <header class="topbar">
            <nav class="navbar top-navbar navbar-expand-md navbar-dark">
                <div class="navbar-header">
                    <a class="nav-toggler waves-effect waves-light d-block d-md-none" href="javascript:void(0)">
                        <i class="ti-menu ti-close"></i>
                    </a>
                    <div class="navbar-brand">
                        <a href="{{url('/admin/dashboard')}}" class="logo">
                            <b class="logo-icon">
                                <img src="{{asset('assest')}}/logo/logo.png" alt="homepage" class="dark-logo" />
                                <!-- <img src="{{asset('assest')}}/logo/logo.png" alt="homepage" class="light-logo" /> -->
                            </b>
                            <span class="logo-text">
                                <img src="{{asset('assest')}}/logo/logo.png" alt="homepage" class="dark-logo" />
                                <img src="{{asset('assest')}}/logo/logo.png" width="40px" height="auto" class="light-logo" alt="homepage" />
                            </span>
                        </a>
                        <a class="sidebartoggler d-none d-md-block" href="javascript:void(0)" data-sidebartype="mini-sidebar">
                            <i class="mdi mdi-toggle-switch mdi-toggle-switch-off font-20"></i>
                        </a>
                    </div>
                    <a class="topbartoggler d-block d-md-none waves-effect waves-light" href="javascript:void(0)" data-toggle="collapse" data-target="#navbarSupportedContent"
                        aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                        <i class="ti-more"></i>
                    </a>
                </div>
                <div class="navbar-collapse collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav float-left mr-auto">
                        <li class="nav-item d-none d-md-block">
                            <a class="nav-link sidebartoggler waves-effect waves-light" href="javascript:void(0)" data-sidebartype="mini-sidebar">
                                <i class="mdi mdi-menu font-24"></i>
                            </a>
                        </li>
                    </ul>
                    <ul class="navbar-nav float-right">

                        <li class="nav-item dropdown border-right">
                            <!-- <a class="nav-link dropdown-toggle waves-effect waves-dark" href="" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="mdi mdi-bell-outline font-22"></i>
                                <span class="badge badge-pill badge-info noti">3</span>
                            </a> -->
                            <div class="dropdown-menu dropdown-menu-right mailbox animated bounceInDown">
                                <span class="with-arrow">
                                    <span class="bg-primary"></span>
                                </span>
                                <ul class="list-style-none">
                                    <li>
                                        <div class="drop-title bg-primary text-white">
                                            <h4 class="m-b-0 m-t-5">4 New</h4>
                                            <span class="font-light">Notifications</span>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="message-center notifications">
                                            <!-- Message -->
                                            <a href="javascript:void(0)" class="message-item">
                                                <span class="btn btn-danger btn-circle">
                                                    <i class="fa fa-link"></i>
                                                </span>
                                                <div class="mail-contnet">
                                                    <h5 class="message-title">Luanch Admin</h5>
                                                    <span class="mail-desc">Just see the my new admin!</span>
                                                    <span class="time">9:30 AM</span>
                                                </div>
                                            </a>
                                            <!-- Message -->
                                            <a href="javascript:void(0)" class="message-item">
                                                <span class="btn btn-success btn-circle">
                                                    <i class="ti-calendar"></i>
                                                </span>
                                                <div class="mail-contnet">
                                                    <h5 class="message-title">Event today</h5>
                                                    <span class="mail-desc">Just a reminder that you have event</span>
                                                    <span class="time">9:10 AM</span>
                                                </div>
                                            </a>
                                            <!-- Message -->
                                            <a href="javascript:void(0)" class="message-item">
                                                <span class="btn btn-info btn-circle">
                                                    <i class="ti-settings"></i>
                                                </span>
                                                <div class="mail-contnet">
                                                    <h5 class="message-title">Settings</h5>
                                                    <span class="mail-desc">You can customize this template as you want</span>
                                                    <span class="time">9:08 AM</span>
                                                </div>
                                            </a>
                                            <!-- Message -->
                                            <a href="javascript:void(0)" class="message-item">
                                                <span class="btn btn-primary btn-circle">
                                                    <i class="ti-user"></i>
                                                </span>
                                                <div class="mail-contnet">
                                                    <h5 class="message-title">Pavan kumar</h5>
                                                    <span class="mail-desc">Just see the my admin!</span>
                                                    <span class="time">9:02 AM</span>
                                                </div>
                                            </a>
                                        </div>
                                    </li>
                                    <li>
                                        <a class="nav-link text-center m-b-5 text-dark" href="javascript:void(0);">
                                            <strong>Check all notifications</strong>
                                            <i class="fa fa-angle-right"></i>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle waves-effect waves-dark pro-pic" href="" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <img src="https://cdn-icons-png.flaticon.com/512/9187/9187604.png" alt="user" class="rounded-circle" width="40">
                                <span class="m-l-5 font-medium d-none d-sm-inline-block">{{auth()->user()->name}} <i class="mdi mdi-chevron-down"></i></span>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right user-dd animated flipInY">
                                <span class="with-arrow">
                                    <span class="bg-primary"></span>
                                </span>
                                <div class="d-flex no-block align-items-center p-15 bg-primary text-white m-b-10">
                                    <div class="">
                                        <img src="https://cdn-icons-png.flaticon.com/512/9187/9187604.png" alt="user" class="rounded-circle" width="60">
                                    </div>
                                    <div class="m-l-10">
                                        <h4 class="m-b-0">{{auth()->user()->name}}</h4>
                                        <p class=" m-b-0">{{auth()->user()->username}}</p>
                                    </div>
                                </div>
                                <div class="profile-dis scrollable">
                                    <a class="dropdown-item" href="{{ url('/admin/user/profile') }}">
                                        <i class="ti-user m-r-5 m-l-5"></i> الملف الشخصي </a>
                                    <a class="dropdown-item" href="{{url('/logout')}}">
                                        <i class="fa fa-power-off m-r-5 m-l-5"></i> تسجيل الخروج</a>
                                    <div class="dropdown-divider"></div>
                                </div>
                                <div class="p-l-30 p-10">
                                    <a href="{{ url('/admin/user/profile') }}" class="btn btn-sm btn-success btn-rounded">الملف الشخصي </a>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </nav>
        </header>
        <aside class="left-sidebar">
            <div class="scroll-sidebar">
                <nav class="sidebar-nav">
                    <ul id="sidebarnav">
                        <!-- <li class="nav-small-cap">
                            <i class="mdi mdi-dots-horizontal"></i>
                            <span class="hide-menu">الصفح</span>
                        </li> -->
                        <li class="sidebar-item">
                            <a class="sidebar-link waves-effect waves-dark" href="{{url('admin/dashboard')}}" aria-expanded="false">
                                <i class="mdi mdi-av-timer"></i>
                                <span class="hide-menu">لوحة التحكم </span>
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false">
                                <i class="fas fa-users"></i>
                                <span class="hide-menu">ادارة المستخدمين</span>
                            </a>
                            <ul aria-expanded="false" class="collapse  first-level">
                                <li class="sidebar-item">
                                    <a href="{{route('accounts')}}" class="sidebar-link">
                                        <i class="fas fa-users"></i>
                                        <span class="hide-menu">عرض المستخدمين</span>
                                    </a>
                                </li>
                                <li class="sidebar-item">
                                    <a href="{{route('add-users')}}" class="sidebar-link">
                                        <i class="fa fa-user-plus"></i>
                                        <span class="hide-menu">اضافة المستخدمين</span>
                                    </a>
                                </li>


                                <li class="sidebar-item">
                                    <a href="{{route('trushUser')}}" class="sidebar-link">
                                        <i class="fa fa-trash"></i>
                                        <span class="hide-menu"> المهملات</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false">
                                <i class="fas fa-users"></i>
                                <span class="hide-menu">ادارة العملاء</span>
                            </a>
                            <ul aria-expanded="false" class="collapse  first-level">
                                <li class="sidebar-item">
                                    <a href="{{route('clients')}}" class="sidebar-link">
                                        <i class="fas fa-users"></i>
                                        <span class="hide-menu">عرض العملاء</span>
                                    </a>
                                </li>
                                <li class="sidebar-item">
                                    <a href="{{route('addClients')}}" class="sidebar-link">
                                        <i class="fa fa-user-plus"></i>
                                        <span class="hide-menu">اضافة العملاء</span>
                                    </a>
                                </li>
                                <li class="sidebar-item">
                                    <a href="{{route('trushedClient')}}" class="sidebar-link">
                                        <i class="fa fa-trash"></i>
                                        <span class="hide-menu"> المهملات</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false">
                                <i class="fas fa-question-circle"></i>
                                <span class="hide-menu">الدعم الفني</span>
                            </a>
                            <ul aria-expanded="false" class="collapse  first-level">
                                <li class="sidebar-item">
                                    <a href="{{route('activeVisits')}}" class="sidebar-link">
                                        <i class="fa fa-star"></i> <span class="hide-menu">العمليات النشطة</span>
                                    </a>
                                </li>
                                <li class="sidebar-item">
                                    <a href="{{route('addVisite')}}" class="sidebar-link">
                                        <i class="fa fa-plus"></i> <span class="hide-menu">اضافة عملية</span>
                                    </a>
                                </li>
                                <li class="sidebar-item">
                                    <a href="{{route('unActiveVisits')}}" class="sidebar-link">
                                        <i class="fa fa-eye-slash"></i>
                                        <span class="hide-menu">العمليات الغير نشطة</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                    
                        <li class="sidebar-item">
                            <a class="sidebar-link has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false">
                                <i class="fas fa-users"></i>
                                <span class="hide-menu">ادارة الموظفين</span>
                            </a>
                            <ul aria-expanded="false" class="collapse  first-level">
                                <li class="sidebar-item">
                                    <a href="{{route('employes')}}" class="sidebar-link">
                                        <i class="fas fa-users"></i>
                                        <span class="hide-menu">عرض الموظفين</span>
                                    </a>
                                </li>
                                <li class="sidebar-item">
                                    <a href="{{route('addEmployee')}}" class="sidebar-link">
                                        <i class="fa fa-user-plus"></i>
                                        <span class="hide-menu">اضافة الموظفين</span>
                                    </a>
                                </li>
                                <li class="sidebar-item">
                                    <a href="{{route('trushedClient')}}" class="sidebar-link">
                                        <i class="fa fa-trash"></i>
                                        <span class="hide-menu"> المهملات</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false">
                            <i class="fas fa-clock"></i>
                                <span class="hide-menu">ادارة الحضور و الانصراف</span>
                            </a>
                            <ul aria-expanded="false" class="collapse  first-level">
                                <li class="sidebar-item">
                                    <a href="{{route('thisMonthAtudiences')}}" class="sidebar-link">
                                    <i class="fas fa-clock"></i>
                                        <span class="hide-menu">الحضور والانصراف هذا الشهر</span>
                                    </a>
                                </li>
                                <li class="sidebar-item">
                                    <a href="{{route('atudiencesHistory')}}" class="sidebar-link">
                                    <i class="fas fa-history"></i>
                                        <span class="hide-menu"> تقارير الحضور و الانصراف</span>
                                    </a>
                                </li>
                                <li class="sidebar-item">
                                    <a href="{{route('barcodes')}}" class="sidebar-link">
                                    <i class="fas fa-barcode"></i>
                                        <span class="hide-menu">الباركود</span>
                                    </a>
                                </li>
                                <li class="sidebar-item">
                                    <a href="{{route('qrCdoe')}}" class="sidebar-link">
                                    <i class="fas fa-qrcode"></i>
                                        <span class="hide-menu">الكيواركود</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false">
                                <i class="fas fa-cogs"></i>
                                <span class="hide-menu">الاعدادات</span>
                            </a>
                            <ul aria-expanded="false" class="collapse  first-level">
                                <li class="sidebar-item">
                                    <a href="{{route('classfications')}}" class="sidebar-link">
                                        <i class="fas fa-sitemap"></i> <span class="hide-menu"> التصنيفات</span>
                                    </a>
                                </li>
                                <li class="sidebar-item">
                                    <a href="{{route('statements')}}" class="sidebar-link">
                                        <i class="fas fa-sitemap"></i>
                                        <span class="hide-menu">بنود العمليات</span>
                                    </a>
                                </li>
                                <li class="sidebar-item">
                                    <a href="{{route('atudienceSetting')}}" class="sidebar-link">
                                    <i class="fas fa-qrcode"></i>
                                        <span class="hide-menu">قارء الحضور و الانصراف</span>
                                    </a>
                                </li>
                                <li class="sidebar-item">
                                    <a href="{{route('payrollSetting')}}" class="sidebar-link">
                                    <i class="fas fa-hand-holding-usd"></i>
                                        <span class="hide-menu">اعدادات الرواتب</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false">
                            <i class="fas fa-exclamation-circle"></i>
                                <span class="hide-menu">سجلات</span>
                            </a>
                            <ul aria-expanded="false" class="collapse  first-level">
                                <li class="sidebar-item">
                                    <a href="{{route('loginHistory')}}" class="sidebar-link">
                                    <i class="fas fa-sign-out-alt"></i> <span class="hide-menu"> عمليات تسجيل الدخول</span>
                                    </a>
                                </li>
                                <li class="sidebar-item">
                                    <a href="{{route('activityLogs')}}" class="sidebar-link">
                                    <i class="fas fa-chart-bar"></i>
                                        <span class="hide-menu"> العمليات</span>
                                    </a>
                                </li>
                                <li class="sidebar-item">
                                    <a href="{{route('errorLogs')}}" class="sidebar-link">
                                    <i class="fas fa-exclamation-triangle"></i>
                                        <span class="hide-menu">الاخطاء</span>
                                    </a>
                                </li>
                               
                            </ul>
                        </li>
                    </ul>
                </nav>
            </div>
        </aside>
        <div class="page-wrapper">

            @yield('layout')
            <footer class="footer text-center">
                All Rights Reserved by CRM
            </footer>
        </div>
    </div>
    <aside class="customizer">
        <a href="javascript:void(0)" class="service-panel-toggle">
            <i class="fa fa-spin fa-cog"></i>
        </a>
        <div class="customizer-body">
            <ul class="nav customizer-tab" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" id="pills-home-tab" data-toggle="pill" href="#pills-home" role="tab" aria-controls="pills-home"
                        aria-selected="true">
                        <i class="mdi mdi-wrench font-20"></i>
                    </a>
                </li>
                <!-- <li class="nav-item">
                    <a class="nav-link" id="pills-profile-tab" data-toggle="pill" href="#chat" role="tab" aria-controls="chat" aria-selected="false">
                        <i class="mdi mdi-message-reply font-20"></i>
                    </a>
                </li> -->
                <!-- <li class="nav-item">
                    <a class="nav-link" id="pills-contact-tab" data-toggle="pill" href="#pills-contact" role="tab" aria-controls="pills-contact"
                        aria-selected="false">
                        <i class="mdi mdi-star-circle font-20"></i>
                    </a>
                </li> -->
            </ul>
            <div class="tab-content" id="pills-tabContent">
                <!-- Tab 1 -->
                <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
                    <div class="p-15 border-bottom">
                        <!-- Sidebar -->
                        <h5 class="font-medium m-b-10 m-t-10">إعدادات التصميم</h5>
                        <div class="custom-control custom-checkbox m-t-10">
                            <input type="checkbox" class="custom-control-input" name="theme-view" id="theme-view">
                            <label class="custom-control-label" for="theme-view">الوضع المظلم</label>
                        </div>
                    </div>
                    <div class="p-15 border-bottom">
                        <!-- Navbar BG -->
                        <h5 class="font-medium m-b-10 m-t-10">خلفيات شريط التنقل</h5>
                        <ul class="theme-color">
                            <li class="theme-item">
                                <a href="javascript:void(0)" class="theme-link" data-navbarbg="skin1"></a>
                            </li>
                            <li class="theme-item">
                                <a href="javascript:void(0)" class="theme-link" data-navbarbg="skin2"></a>
                            </li>
                            <li class="theme-item">
                                <a href="javascript:void(0)" class="theme-link" data-navbarbg="skin3"></a>
                            </li>
                            <li class="theme-item">
                                <a href="javascript:void(0)" class="theme-link" data-navbarbg="skin4"></a>
                            </li>
                            <li class="theme-item">
                                <a href="javascript:void(0)" class="theme-link" data-navbarbg="skin5"></a>
                            </li>
                            <li class="theme-item">
                                <a href="javascript:void(0)" class="theme-link" data-navbarbg="skin6"></a>
                            </li>
                        </ul>
                        <!-- Navbar BG -->
                    </div>
                    <div class="p-15 border-bottom">
                        <!-- Logo BG -->
                        <h5 class="font-medium m-b-10 m-t-10">خلفيات الشريط الجانبي</h5>
                        <ul class="theme-color">
                            <li class="theme-item">
                                <a href="javascript:void(0)" class="theme-link" data-sidebarbg="skin1"></a>
                            </li>
                            <li class="theme-item">
                                <a href="javascript:void(0)" class="theme-link" data-sidebarbg="skin2"></a>
                            </li>
                            <li class="theme-item">
                                <a href="javascript:void(0)" class="theme-link" data-sidebarbg="skin3"></a>
                            </li>
                            <li class="theme-item">
                                <a href="javascript:void(0)" class="theme-link" data-sidebarbg="skin4"></a>
                            </li>
                            <li class="theme-item">
                                <a href="javascript:void(0)" class="theme-link" data-sidebarbg="skin5"></a>
                            </li>
                            <li class="theme-item">
                                <a href="javascript:void(0)" class="theme-link" data-sidebarbg="skin6"></a>
                            </li>
                        </ul>
                        <!-- Logo BG -->
                    </div>
                </div>
                <!-- End Tab 1 -->

            </div>
        </div>
    </aside>
    <div class="chat-windows"></div>
    <!-- ============================================================== -->
    <!-- All Jquery -->
    <!-- ============================================================== -->
    <script src="{{asset('assest')}}/assets/libs/jquery/dist/jquery.min.js"></script>
    <!-- Bootstrap tether Core JavaScript -->
    <script src="{{asset('assest')}}/assets/libs/popper.js/dist/umd/popper.min.js"></script>
    <script src="{{asset('assest')}}/assets/libs/bootstrap/dist/js/bootstrap.min.js"></script>
    <!-- apps -->
    <script src="{{asset('assest')}}/dist/js/app.min.js"></script>
    <script src="{{asset('assest')}}/dist/js/app.init.js"></script>
    <script src="{{asset('assest')}}/dist/js/app-style-switcher.js"></script>
    <!-- slimscrollbar scrollbar JavaScript -->
    <script src="{{asset('assest')}}/assets/libs/perfect-scrollbar/dist/perfect-scrollbar.jquery.min.js"></script>
    <script src="{{asset('assest')}}/assets/extra-libs/sparkline/sparkline.js"></script>
    <!--Wave Effects -->
    <script src="{{asset('assest')}}/dist/js/waves.js"></script>
    <!--Menu sidebar -->
    <script src="{{asset('assest')}}/dist/js/sidebarmenu.js"></script>
    <!--Custom JavaScript -->
    <script src="{{asset('assest')}}/dist/js/custom.js"></script>
    <!--This page JavaScript -->
    <script src="{{asset('assest')}}/assets/extra-libs/DataTables/datatables.min.js"></script>

    <!--chartis chart-->
    <script src="{{asset('assest')}}/assets/libs/chartist/dist/chartist.min.js"></script>
    <script src="{{asset('assest')}}/assets/libs/chartist-plugin-tooltips/dist/chartist-plugin-tooltip.min.js"></script>
    <!--c3 charts -->
    <script src="{{asset('assest')}}/assets/extra-libs/c3/d3.min.js"></script>
    <script src="{{asset('assest')}}/assets/extra-libs/jvector/jquery-jvectormap-2.0.2.min.js"></script>
    <script src="{{asset('assest')}}/assets/extra-libs/jvector/jquery-jvectormap-world-mill-en.js"></script>
    <script src="{{asset('assest')}}/dist/js/pages/dashboards/dashboard1.js"></script>
    <script src="{{asset('assest')}}/assets/extra-libs/DataTables/datatables.min.js"></script>
    <script src="{{asset('assest')}}/dist/js/pages/datatable/datatable-basic.init.js"></script>
    <script src="{{asset('assest')}}/dist/js/pages/datatable/datatable-advanced.init.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
</body>


</html>