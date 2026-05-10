@extends('Layouts.AdminLayout')
@section('layout')
<style>
    label {
        color: black;
        font-size: large;
    }

    .page-title {
        color: black;
        font-weight: bold;
    }
</style>
<div class="page-breadcrumb">
    <div class="row">
        <div class="col-5 align-self-center">
            <h4 class="page-title">ادارة المستخدمين</h4>
        </div>
        <div class="col-7 align-self-center">
            <div class="d-flex align-items-center justify-content-end">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{route('admin.dashboard')}}">الرئيسية</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                            <a href="{{route('accounts')}}">ادارة المستخدمين</a>

                        </li>

                        <li class="breadcrumb-item active" aria-current="page">اضافة المستخدمين</li>

                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <form action="{{route('editeAccount')}}" method="post" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" hidden name="id" value="{{$user->id}}">
                    <div class="card-body">
                        @if(auth()->user()->roles && auth()->user()->roles->edite === 1)
                        <button type="button" id="editButton" class="btn btn-primary mb-3">تعديل البيانات</button>
                        @endif

                        <h3 class="card-title" style="color: black;"> بيانات المستخدم</h3>
                    </div>
                    <hr>
                    <div class="form-body">
                        <div class="card-body">
                            <div class="row p-t-20">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="control-label">الاسم</label>
                                        <input type="text" name="name" id="firstName" class="form-control" placeholder="اسم المستخدم" value="{{$user->name}}" require readonly>
                                        <small class="form-control-feedback" style="color:red ;">*مطلوب*</small>
                                    </div>
                                </div>
                                <!--/span-->
                                <div class="col-md-3">
                                    <div class="form-group has-danger">
                                        <label class="control-label">اسم المستخدم</label>
                                        <input type="text" name="username" id="lastName" class="form-control form-control-danger" placeholder="اسم المستخدم" value="{{$user->username}}" required readonly>
                                        <small class="form-control-feedback" style="color:red ;">*مطلوب*</small>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group has-danger">
                                        <label class="control-label">كلمة المرور الجديدة</label>
                                        <input type="password" name="password" id="lastName" class="form-control form-control-danger" placeholder="كلمة المرور" readonly>
                                        <small class="form-control-feedback" style="color:red ;">*مطلوب*</small>
                                    </div>
                                </div>
                                <!--/span-->
                            </div>

                            <!--/row-->
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label">نوع المستخدم</label>
                                        <select class="form-control custom-select" name="type" data-placeholder="اختار نوع المستخدم" tabindex="1" disabled>
                                            @if($user->type == env('ADMIN_USER'))
                                            <option value="admin" selected> ادمن</option>
                                            @elseif($user->type == env('SUPPORT_USER'))
                                            <option value="support" selected>دعم </option>
                                            @elseif($user->type == env('MANAGER_USER'))
                                            <option value="manager" selected>مشرف</option>
                                            @else
                                            <option value="unknown" selected>غير معرف</option>
                                            @endif
                                            <option value="manager">مشرف</option>
                                            <option value="support">دعم </option>
                                            <option value="admin"> ادمن</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card-body">
                                        <div class="form-group row p-t-20">
                                            <div class="col-sm-4">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="customCheck1" name="add" value="1"
                                                        @if(isset($user->roles->add) && $user->roles->add == 1) checked @endif disabled>
                                                    <label class="custom-control-label" for="customCheck1">اضافة</label>
                                                </div>
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="customCheck3" name="delete" value="1"
                                                        @if(isset($user->roles->delete) && $user->roles->delete == 1) checked @endif disabled>
                                                    <label class="custom-control-label" for="customCheck3"> مسح </label>
                                                </div>
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="customCheck2" name="edite" value="1"
                                                        @if(isset($user->roles->edite) && $user->roles->edite == 1) checked @endif disabled>
                                                    <label class="custom-control-label" for="customCheck2">تعديل</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                    <hr>
                    <div class="card-body">
                        <h3 class="card-title" style="color: black;"> البيانات الشخصية</h3>
                        <div class="row p-t-20">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label">رقم المحمول 1</label>
                                    <input type="text" id="firstName" name="phone1" value="{{$user->userdata->phone1 ?? ''}}" class="form-control" placeholder="رقم المحمول 1" readonly>
                                </div>
                            </div>
                            <!--/span-->
                            <div class="col-md-6">
                                <div class="form-group has-danger">
                                    <label class="control-label">رقم المحمول 2</label>
                                    <input type="text" id="lastName" name="phone2" value="{{$user->userdata->phone2 ?? ''}}" class="form-control form-control-danger" placeholder="رقم المحمول 2" readonly>
                                </div>
                            </div>
                            <!--/span-->
                        </div>
                        <!--/row-->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group has-danger">
                                    <label class="control-label">الرقم القومي</label>
                                    <input type="text" id="lastName" name="national_id" value="{{$user->userdata->national_id ?? ''}}" class="form-control form-control-danger" placeholder="الرقم القومي" readonly>
                                </div>
                            </div>
                            <!--/span-->
                            <div class="col-md-6">
                                <div class="form-group has-danger">
                                    <label class="control-label">العنوان</label>
                                    <input type="text" id="lastName" name="address" value="{{$user->userdata->address ?? ''}}" class="form-control form-control-danger" placeholder="العنوان" readonly>
                                </div>
                            </div>
                            <!--/span-->
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group has-danger">
                                    <label class="control-label">تاريخ التعين</label>
                                    <input type="date" name="date_of_work" id="lastName" value="{{$user->userdata->date_of_work ?? ''}}" class="form-control form-control-danger" placeholder="تاريخ التعين" readonly>
                                </div>
                            </div>
                            <!--/span-->
                            <div class="col-md-6">
                                <div class="form-group has-danger">
                                    <label class="control-label">الراتب</label>
                                    <input type="number" id="lastName" name="salary" value="{{$user->salary->salary ?? 0}}" class="form-control form-control-danger" placeholder="الراتب" readonly>
                                </div>
                            </div>
                            <!--/span-->
                        </div>
                        <!--/row-->

                    </div>
                    <hr>
                    <div class="card-body">
                        <h3 class="card-title" style="color: black;">الملفات</h3>
                        <div id="file-upload-container">
                            <!-- Display existing files -->
                            @if(isset($user->files) && $user->files->count() > 0)
                            @foreach($user->files as $file)
                            <div class="file-link">
                                <a href="{{ asset($file->file) }}" target="_blank">{{ $file->name }}</a>
                                <a href="{{ url('/admin/delete/file/' . $file->id) }}"

                                    class="btn btn-danger btn-sm m-1 disabled removeFile"
                                    onclick="return confirmEdit()"
                                    style="margin-left: 10px;">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                            </div>
                            @endforeach
                            @else
                            <p>لا توجد ملفات مرفوعة</p>
                            @endif


                            <!-- File upload set for new files -->
                            <div class="file-upload-set">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="control-label">اسم الملف</label>
                                            <input type="text" name="filename[]" class="form-control" placeholder="اسم الملف" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="control-label">الملف</label>
                                            <input type="file" name="files[]" class="form-control" readonly>
                                        </div>
                                    </div>
                                </div>
                                <!-- <button type="button" class="btn btn-danger remove-set m-2 ">إزالة</button> -->
                            </div>
                        </div>
                        <button type="button" class="btn btn-success add-set m-2" id="addFileButton" disabled>إضافة ملف جديد</button>
                    </div>

                    <div class="form-actions">
                        <div class="card-body">
                            <button type="submit" class="btn btn-success" id="submitButton" disabled> <i class="fa fa-check"></i> حفظ</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.querySelector('.add-set').addEventListener('click', function() {
        const container = document.getElementById('file-upload-container');

        // Create a new file set
        const newSet = document.createElement('div');
        newSet.classList.add('file-upload-set');
        newSet.innerHTML = `
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label class="control-label">اسم الملف</label>
                    <input type="text" name="filename[]" class="form-control" placeholder="اسم الملف">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label class="control-label">الملف</label>
                    <input type="file" name="files[]" class="form-control">
                </div>
            </div>
        </div>
        <button type="button" class="btn btn-danger remove-set m-2">إزالة</button>
    `;

        container.appendChild(newSet);

        // Add remove event to the new set
        newSet.querySelector('.remove-set').addEventListener('click', function() {
            newSet.remove();
        });
    });

    // Add event to remove the first set if visible
    document.querySelectorAll('.remove-set').forEach(button => {
        button.addEventListener('click', function() {
            button.parentElement.remove();
        });
    });
</script>
<script>
    document.getElementById('editButton').addEventListener('click', function() {
        // Enable all input fields, select, and checkboxes
        document.querySelectorAll('input, select').forEach(element => {
            element.removeAttribute('disabled');
            element.removeAttribute('readonly');
        });

        // Enable the submit and add file buttons
        document.getElementById('submitButton').removeAttribute('disabled');
        document.getElementById('addFileButton').removeAttribute('disabled');

        // Enable the delete file buttons
        document.querySelectorAll('.removeFile').forEach(element => {
            element.removeAttribute('disabled'); // Remove disabled attribute
            element.classList.remove('disabled'); // Remove disabled class
        });

        // Hide the Edit button after it's clicked
        document.getElementById('editButton').hidden = true;
    });
</script>
<script>
    function confirmEdit() {
        return confirm('هل أنت متأكد أنك تريد حذف الملف');
    }
</script>

@endsection