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
            <h4 class="page-title">ادارة الموظفين</h4>
        </div>
        <div class="col-7 align-self-center">
            <div class="d-flex align-items-center justify-content-end">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{route('admin.dashboard')}}">الرئيسية</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                            <a href="{{url('/admin/employes')}}">ادارة الموظفين</a>

                        </li>

                        <li class="breadcrumb-item active" aria-current="page">اضافة الموظفين</li>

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
                <form action="{{route('saveEmployee')}}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="card-body">
                        <h3 class="card-title" style="color: black;">ادخل بيانات الموظف</h3>
                    </div>
                    <hr>
                    <div class="form-body">
                        <div class="card-body">
                            <div class="row p-t-20">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="control-label">الاسم</label>
                                        <input type="text" name="name" id="firstName" class="form-control" require>
                                        <small class="form-control-feedback" style="color:red ;">*مطلوب*</small>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group has-danger">
                                        <label class="control-label">رقم الهاتف 1 </label>
                                        <input type="text" name="phone1" id="lastName" class="form-control form-control-danger" required>
                                        <small class="form-control-feedback" style="color:red ;">*مطلوب*</small>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group has-danger">
                                        <label class="control-label">رقم الهاتف 2 </label>
                                        <input type="text" name="phone2" id="lastName" class="form-control form-control-danger">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group has-danger">
                                        <label class="control-label">رقم الهاتف 3 </label>
                                        <input type="text" name="phone3" id="lastName" class="form-control form-control-danger">
                                    </div>
                                </div>
                            </div>
                            <div class="row p-t-20">
                                <div class="col-md-3">
                                    <div class="form-group has-danger">
                                        <label class="control-label">البريد الاكتروني</label>
                                        <input type="text" name="email" id="lastName" class="form-control form-control-danger">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="control-label">العنوان 1</label>
                                        <input type="text" name="address1" id="firstName" class="form-control">
                                    </div>
                                </div>


                                <div class="col-md-3">
                                    <div class="form-group has-danger">
                                        <label class="control-label">العنوان 2</label>
                                        <input type="text" name="address2" id="lastName" class="form-control form-control-danger">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group has-danger">
                                        <label class="control-label">العنوان 3</label>
                                        <input type="text" name="address3" id="lastName" class="form-control form-control-danger">
                                    </div>
                                </div>

                            </div>
                            <div class="row p-t-20">
                                <div class="col-md-3">
                                    <div class="form-group has-danger">
                                        <label class="control-label">الدولة</label>
                                        <input type="text" name="country" id="lastName" class="form-control form-control-danger">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="control-label">المدينة</label>
                                        <input type="text" name="city" id="firstName" class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group has-danger">
                                        <label class="control-label">العمر</label>
                                        <input type="text" name="age" id="lastName" class="form-control form-control-danger">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group has-danger">
                                        <label class="control-label">الجنس</label>
                                        <select class="form-control form-control-danger" name="gender">
                                            <option value="">---</option>
                                            <option value="1">ذكر</option>
                                            <option value="0">انثي</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row p-t-20">
                                <div class="col-md-3">
                                    <div class="form-group has-danger">
                                        <label class="control-label">التخصص</label>
                                        <select class="form-control form-control-danger" name="specialization_id">
                                            <option value="">---</option>
                                            @foreach($specializations as $specialization)
                                            <option value="{{$specialization->id}}">{{$specialization->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="control-label">الموظيفة</label>
                                        <input type="text" name="job_title" id="firstName" class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group has-danger">
                                        <label class="control-label">المؤهل</label>
                                        <input type="text" name="qualification" id="lastName" class="form-control form-control-danger">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group has-danger">
                                        <label class="control-label">الحالة الاجتماعية</label>
                                        <select class="form-control form-control-danger" name="marital_status">
                                            <option value="">---</option>
                                            <option value="1">اعزب</option>
                                            <option value="0">متزوج</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row p-t-20">
                                <div class="col-md-4">
                                    <div class="form-group has-danger">
                                        <label class="control-label">الراتب</label>
                                        <input type="number" name="salary" id="firstName" class="form-control">

                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="control-label">الراتب-اليومي</label>
                                        <input type="number" name="cost_per_day" id="firstName" class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group has-danger">
                                        <label class="control-label">الراتب-الساعة</label>
                                        <input type="number" name="cost_per_hour" id="lastName" class="form-control form-control-danger">
                                    </div>
                                </div>

                            </div>
                          
                            <!--/row-->
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="control-label">ربط المستخدم</label>
                                        <select class="form-control custom-select" name="user_id" data-placeholder="اختار  المستخدم" tabindex="1">
                                            <option value="">----</option>
                                            @foreach($users as $user)
                                            <option value="{{$user->id}}"> {{$user->username}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <h3 class="card-title" style="color: black;">رفع الملفات</h3>
                                <div id="file-upload-container">
                                    <!-- First file upload set -->
                                    <div class="file-upload-set">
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
                                    </div>
                                </div>
                                <button type="button" class="btn btn-success add-set m-2">إضافة ملف جديد</button>
                            </div>
                        </div>

                    </div>

                    <div class="form-actions">
                        <div class="card-body">
                            <button type="submit" class="btn btn-success"> <i class="fa fa-check"></i> حفظ</button>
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
@endsection