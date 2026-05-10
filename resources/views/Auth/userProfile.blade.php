@php
    $layout = auth()->user()->type === env('SUPPORT_USER') ? 'Layouts.SupportLayout' : 'Layouts.AdminLayout';
@endphp

@extends($layout)

@section('layout')
<div class="page-breadcrumb">
    <div class="row">
        <div class="col-5 align-self-center">
            <h4 class="page-title">الملف الشخصي</h4>
        </div>
        <div class="col-7 align-self-center">
            <div class="d-flex align-items-center justify-content-end">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            @if(auth()->user()->type === env('ADMIN_USER'))
                            <a href="{{route('admin.dashboard')}}">الرئيسية</a>
                            @else
                            <a href="{{route('support.dashboard')}}">الرئيسية</a>
                            @endif
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">الملف الشخصي</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid">

    <div class="row">

        <div class="col-lg-12 col-xlg-9 col-md-7">
            <div class="card">
                <!-- Tabs -->
                <ul class="nav nav-pills custom-pills" id="pills-tab" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" id="pills-timeline-tab" data-toggle="pill" href="#current-month" role="tab" aria-controls="pills-timeline" aria-selected="true">بيانات تسجيل الدخول</a>
                    </li>
                </ul>
                <div class="tab-content" id="pills-tabContent">
                    <div class="tab-pane fade show active" id="current-month" role="tabpanel" aria-labelledby="pills-timeline-tab">
                        <div class="card-body">
                        @if(auth()->user()->type === env('ADMIN_USER'))

                            <form class="form-horizontal form-material" onsubmit="return validatePasswords(event)" method="post" action="{{route('updateProfile')}}">
                                @else
                                <form class="form-horizontal form-material" onsubmit="return validatePasswords(event)" method="post" action="{{route('support.updateProfile')}}">

                                @endif
                                @csrf

                                <input type="hidden" value="{{ auth()->user()->id }}"  required name="id">
                                <div class="form-group">
                                    <label class="col-md-12">اسم المستخدم</label>
                                    <div class="col-md-12">
                                        <input type="text" placeholder="اسم المستخدم" name="username" class="form-control form-control-line" value="{{ auth()->user()->username }}" required>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="password" class="col-md-12">كلمة مرور جديدة</label>
                                    <div class="col-md-12 position-relative">
                                        <span class="toggle-password ml-2" onclick="togglePassword('password')" style="cursor: pointer; position: absolute; top: 50%; left: 10px; transform: translateY(-50%);color:blue;">
                                            <i class="fas fa-eye"></i>
                                        </span>
                                        <input type="password" id="password" name="password" placeholder="كلمة المرور" class="form-control form-control-line" style="padding-left: 35px;" required>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="confirmPassword" class="col-md-12">تاكيد كلمة المرور</label>
                                    <div class="col-md-12 position-relative">
                                        <span class="toggle-password ml-2" onclick="togglePassword('confirmPassword')" style="cursor: pointer; position: absolute; top: 50%; left: 10px; transform: translateY(-50%);color:blue;">
                                            <i class="fas fa-eye"></i>
                                        </span>
                                        <input type="password" id="confirmPassword" placeholder="تاكيد كلمة المرور" class="form-control form-control-line" style="padding-left: 35px;" required>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <div class="col-sm-12">
                                        <button type="submit" class="btn btn-success">حفظ</button>
                                    </div>
                                </div>
                            </form>

                            <script>
                                // Toggle password visibility
                                function togglePassword(fieldId) {
                                    const inputField = document.getElementById(fieldId);
                                    const icon = inputField.previousElementSibling.querySelector('i');
                                    if (inputField.type === "password") {
                                        inputField.type = "text";
                                        icon.classList.remove('fa-eye');
                                        icon.classList.add('fa-eye-slash');
                                    } else {
                                        inputField.type = "password";
                                        icon.classList.remove('fa-eye-slash');
                                        icon.classList.add('fa-eye');
                                    }
                                }

                                // Validate that passwords match
                                function validatePasswords(event) {
                                    const password = document.getElementById('password').value;
                                    const confirmPassword = document.getElementById('confirmPassword').value;

                                    if (password !== confirmPassword) {
                                        alert('كلمات المرور غير متطابقة. يرجى التأكد منها.');
                                        return false; // Prevent form submission
                                    }
                                    return true; // Allow form submission
                                }
                            </script>

                            <!-- Add Font Awesome for icons -->
                            <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


@endsection