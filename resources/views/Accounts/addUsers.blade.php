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
                <form action="{{route('saveAccount')}}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="card-body">
                        <h3 class="card-title" style="color: black;">ادخل بيانات المستخدم</h3>
                    </div>
                    <hr>
                    <div class="form-body">
                        <div class="card-body">
                            <div class="row p-t-20">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="control-label">الاسم</label>
                                        <input type="text" name="name" id="firstName" class="form-control" placeholder="اسم المستخدم" require>
                                        <small class="form-control-feedback" style="color:red ;">*مطلوب*</small>
                                    </div>
                                </div>
                                <!--/span-->
                                <div class="col-md-3">
                                    <div class="form-group has-danger">
                                        <label class="control-label">اسم المستخدم</label>
                                        <input type="text" name="username" id="lastName" class="form-control form-control-danger" placeholder="اسم المستخدم" required>
                                        <small class="form-control-feedback" style="color:red ;">*مطلوب*</small>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group has-danger">
                                        <label class="control-label">كلمة المرور</label>
                                        <input type="password" name="password" id="lastName" class="form-control form-control-danger" placeholder="كلمة المرور" required>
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
                                        <select class="form-control custom-select" name="type" data-placeholder="اختار نوع المستخدم" tabindex="1">
                                            <option value="support">دعم </option>
                                            <option value="admin"> ادمن</option>
                                        </select>
                                    </div>
                                </div>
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