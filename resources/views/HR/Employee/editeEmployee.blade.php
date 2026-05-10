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

                        <li class="breadcrumb-item active" aria-current="page">تعديل الموظفين</li>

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
                <form action="{{route('updateEmployee')}}" method="post" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" value="{{ $data->id }}" name="id">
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
                                        <input type="text" name="name" value="{{$data->name ?? ''}}" id="firstName" class="form-control" require>
                                        <small class="form-control-feedback" style="color:red ;">*مطلوب*</small>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group has-danger">
                                        <label class="control-label">رقم الهاتف 1 </label>
                                        <input type="text" name="phone1" value="{{$data->phone1 ?? ''}}" id="lastName" class="form-control form-control-danger" required>
                                        <small class="form-control-feedback" style="color:red ;">*مطلوب*</small>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group has-danger">
                                        <label class="control-label">رقم الهاتف 2 </label>
                                        <input type="text" name="phone2" value="{{$data->phone2 ?? ''}}" id="lastName" class="form-control form-control-danger">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group has-danger">
                                        <label class="control-label">رقم الهاتف 3 </label>
                                        <input type="text" name="phone3" value="{{$data->phone3 ?? ''}}" id="lastName" class="form-control form-control-danger">
                                    </div>
                                </div>
                            </div>
                            <div class="row p-t-20">
                                <div class="col-md-3">
                                    <div class="form-group has-danger">
                                        <label class="control-label">البريد الاكتروني</label>
                                        <input type="text" name="email" value="{{$data->email ?? ''}}" id="lastName" class="form-control form-control-danger">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="control-label">العنوان 1</label>
                                        <input type="text" name="address1" value="{{$data->address1 ?? ''}}" id="firstName" class="form-control">
                                    </div>
                                </div>


                                <div class="col-md-3">
                                    <div class="form-group has-danger">
                                        <label class="control-label">العنوان 2</label>
                                        <input type="text" name="address2" value="{{$data->address2 ?? ''}}" id="lastName" class="form-control form-control-danger">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group has-danger">
                                        <label class="control-label">العنوان 3</label>
                                        <input type="text" name="address3" value="{{$data->address3 ?? ''}}" id="lastName" class="form-control form-control-danger">
                                    </div>
                                </div>

                            </div>
                            <div class="row p-t-20">
                                <div class="col-md-3">
                                    <div class="form-group has-danger">
                                        <label class="control-label">الدولة</label>
                                        <input type="text" name="country" value="{{$data->country ?? ''}}" id="lastName" class="form-control form-control-danger">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="control-label">المدينة</label>
                                        <input type="text" name="city" value="{{$data->city ?? ''}}" id="firstName" class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group has-danger">
                                        <label class="control-label">العمر</label>
                                        <input type="text" name="age" value="{{$data->age ?? ''}}" id="lastName" class="form-control form-control-danger">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group has-danger">
                                        <label class="control-label">الجنس</label>
                                        <select class="form-control form-control-danger" name="gender">
                                            @if($data->gender === 1)
                                            <option value="1">ذكر</option>
                                            @elseif($data->gender === 0)
                                            <option value="0">انثي</option>
                                            @else
                                            <option value="">----</option>
                                            @endif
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
                                            <option value="{{$data->specialization->id ?? ''}}">{{$data->specialization->name ?? ''}}</option>
                                            @foreach($specializations as $specialization)
                                            <option value="{{$specialization->id}}">{{$specialization->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="control-label">الموظيفة</label>
                                        <input type="text" name="job_title" value="{{$data->job_title ?? ''}}" id="firstName" class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group has-danger">
                                        <label class="control-label">المؤهل</label>
                                        <input type="text" name="qualification" value="{{$data->qualification ?? ''}}" id="lastName" class="form-control form-control-danger">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group has-danger">
                                        <label class="control-label">الحالة الاجتماعية</label>
                                        <select class="form-control form-control-danger" name="marital_status">
                                            @if($data->marital_status === 1)
                                            <option value="1">اعزب</option>
                                            @elseif($data->marital_status === 0)
                                            <option value="0">متزوج</option>
                                            @else
                                            <option value="">----</option>
                                            @endif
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
                                        <input type="number" name="salary" value="{{$data->salary->salary ?? ''}}" id="firstName" class="form-control">

                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="control-label">الراتب-اليومي</label>
                                        <input type="number" name="cost_per_day" value="{{$data->salary->cost_per_day ?? ''}}" id="firstName" class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group has-danger">
                                        <label class="control-label">الراتب-الساعة</label>
                                        <input type="number" name="cost_per_hour" value="{{$data->salary->cost_per_hour ?? ''}}" id="lastName" class="form-control form-control-danger">
                                    </div>
                                </div>

                            </div>

                            <!--/row-->
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="control-label">ربط المستخدم</label>
                                        <select class="form-control custom-select" name="user_id" data-placeholder="اختار  المستخدم" tabindex="1">
                                            <option value="{{$data->user->id ?? ''}}">{{$data->user->name ?? ''}}</option>
                                            @foreach($users as $user)
                                            <option value="{{$user->id}}"> {{$user->username}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <h3 class="card-title" style="color: black;">الملفات</h3>
                                <div id="file-upload-container">
                                    <!-- Display existing files -->
                                    @if(isset($data->files) && $data->files->count() > 0)
                                    @foreach($data->files as $file)
                                    <div class="file-link">
                                        <a href="{{ url('/admin/delete/employee/file/' . $file->id) }}"

                                            class="btn btn-danger btn-sm m-1  removeFile"
                                            onclick="return confirDelete()"
                                            style="margin-left: 10px;">
                                            <i class="fas fa-trash-alt"></i>
                                        </a>
                                        <a href="{{ asset($file->file) }}" target="_blank">{{ $file->name ?? 'غير معرف' }}</a>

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
                                        <!-- <button type="button" class="btn btn-danger remove-set m-2 ">إزالة</button> -->
                                    </div>
                                </div>
                                <button type="button" class="btn btn-success add-set m-2" id="addFileButton">إضافة ملف جديد</button>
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
<script>
    function confirDelete() {
        return confirm('هل أنت تريد حذف البيانات ؟ ');

    }
</script>
@endsection