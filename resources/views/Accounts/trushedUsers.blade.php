@extends('Layouts.AdminLayout')
@section('layout')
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
                        <li class="breadcrumb-item active" aria-current="page">ادارة المستخدمين</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title" style="color: black;font-weight:bold">المستخدمين</h4>
                    @if(auth()->user()->type !== $admin && auth()->user()->roles?->add === 1)
                    <a href="{{route('add-users')}}" type="button" class="btn btn-success m-3" style="font-weight: bold;color:white;">اضافة مستخدمين</a>
                    @endif
                    <div class="table-responsive">
                        <table id="col_render" class="table table-striped table-bordered display" style="width:100%">
                            <thead>
                                <tr style="color: black;">
                                    <th>الاسم</th>
                                    <th>اسم المستخدم</th>
                                    <th>رقم المحمول</th>
                                    <th>الدور</th>
                                    <th>اخر زهور</th>
                                    <th>QR</th>
                                    <th>بار كود</th>
                                    <th>اعادة</th>
                                    @if(auth()->user()->roles && auth()->user()->roles->delete === 1)
                                    <th>حذف نهائي</th>
                                    @endif

                                </tr>
                            </thead>
                            <tbody style="color: black;">
                                @foreach($users as $user)
                                <tr>
                                    <td>{{$user->name}}</td>
                                    <td>{{$user->username}}</td>
                                    <td>{{$user->userdata->phone1 ?? ''}}</td>
                                    <td>
                                        @if($user->type == env('ADMIN_USER'))
                                        ادمن
                                        @elseif($user->type == env('SUPPORT_USER'))
                                        دعم
                                        @elseif($user->type == env('MANAGER_USER'))
                                        مشرف
                                        @else
                                        غير معرف
                                        @endif
                                    </td>
                                    <td>
                                        @if($user->last_login)
                                        {{$user->last_login->login_time }} <!-- Format the date -->
                                        @else
                                        لا يوجد تسجيل دخول
                                        @endif
                                    </td>
                                    <td>
                                        {!! DNS2D::getBarcodeHTML("$user->qr_code ?? ''",'QRCODE', 3, 3) !!}
                                    </td>
                                    <td>
                                        {!! DNS1D::getBarcodeHTML("$user->barcode",'PHARMA', 1, 40) !!}
                                    </td>
                                    <td>
                                        <a href="{{ url('/admin/restore/user/' . Crypt::encryptString($user->id)) }}" onclick="return confirmRestor()"
                                            type="button"
                                            class="btn btn-warning"
                                            style="font-weight: bold; color: white;">
                                            <i class="fas fa-undo-alt" 
                                            ></i>

                                        </a>
                                    </td>
                                    </td>
                                    @if(auth()->user()->roles && auth()->user()->roles->delete === 1)
                                    <td>
                                         <a href="{{url('/admin/destroy/user/' . Crypt::encryptString($user->id))}}"  onclick="return confirmEdit()" type="button" class="btn btn-danger" style="font-weight: bold;color:white;"><i class="fas fa-trash-alt"></i></a>
                                    </td>
                                    @endif
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th>الاسم</th>
                                    <th>اسم المستخدم</th>
                                    <th>رقم المحمول</th>
                                    <th>الدور</th>
                                    <th>QR</th>
                                    <th>بار كود</th>
                                    <th>اخر زهور</th>
                                    <th>اعادة</th>
                                    @if(auth()->user()->roles && auth()->user()->roles->delete === 1)
                                    <th>حذف نهائي</th>
                                    @endif
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<script>
    function confirmEdit() {
        return confirm('هل أنت متأكد أنك تريد حذف  المستخدم نهائي');
    }

    function confirmRestor() {
        return confirm('هل أنت متأكد أنك تريد اعادة المستخدم');

    }
</script>
@endsection