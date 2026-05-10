@php
$layout = auth()->user()->type === env('SUPPORT_USER') ? 'Layouts.SupportLayout' : 'Layouts.AdminLayout';
@endphp

@extends($layout)

@section('layout')
<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        $('#client').select2({
            placeholder: "اختر العميل",
            allowClear: true
        });

        $('#user').select2({
            placeholder: "اختر الموظف المسؤل",
            allowClear: true
        });
        $('#statment').select2({
            placeholder: "اختر البند ",
            allowClear: true
        });
    });
</script>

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
    <!-- Breadcrumb content -->
</div>

<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                @if(auth()->user()->type === env('ADMIN_USER'))
                <form action="{{route('updateVisit')}}" method="post" enctype="multipart/form-data">
                    @else
                    <form action="{{route('support.updateVisit')}}" method="post" enctype="multipart/form-data">

                        @endif
                        @csrf
                        <input type="hidden" name="id" value="{{$data->id}}" required>
                        <div class="card-body">
                            <h3 class="card-title" style="color: black;">تعديل بيانات العملية</h3>
                        </div>
                        <hr>
                        <div class="form-body">
                            <div class="card-body">
                                <div class="row p-t-20">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="control-label">العميل</label>
                                            <select name="client_id" id="client" class="form-control select2" required>
                                                <option value="{{$data->client_id}}">{{$data->client->name}}</option>
                                                @foreach($clients as $client)
                                                <option value="{{$client->id}}">{{$client->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="control-label">الموظف المسؤل</label>
                                            <select name="user_id" id="user" class="form-control select2" required>
                                                <option value="{{$data->user_id}}">{{$data->user->name}}</option>
                                                @foreach($users as $user)
                                                <option value="{{$user->id}}">{{$user->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="control-label">البند</label>
                                            <select name="statment_id" id="statment" class="form-control select2" required>
                                                <option value="{{$data->statement_id }}">{{$data->statement->name}}</option>
                                                @foreach($statment as $item)
                                                <option value="{{$item->id}}">{{$item->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group has-danger">
                                            <label class="control-label">البيان</label>
                                            <textarea type="text" rows="8" name="module" id="phone1" class="form-control form-control-danger" placeholder="البيان" required>{{$data->module}}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group has-danger">
                                            <label class="control-label">ملاحظة</label>
                                            <textarea type="text" rows="8" name="reason" id="phone1" class="form-control form-control-danger" placeholder="ملاحظة">{{$data->reason}}</textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="row p-t-20">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="control-label">التاريخ</label>
                                            <input type="date" name="start_date" id="start_date" class="form-control" value="{{ $data->start_date }}" placeholder="التاريخ">
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="control-label">اختيار الحالة</label>
                                            <div>
                                                <div class="form-check">
                                                    <input type="radio" name="status" id="status1" value="0" class="form-check-input form-control"
                                                        {{ $data->status === 0 ? 'checked' : '' }}>
                                                    <label for="status1" class="form-check-label"> قيد التنفيذ </label>
                                                </div>
                                                <div class="form-check">
                                                    <input type="radio" name="status" id="status2" value="1" class="form-check-input form-control"
                                                        {{ $data->status === 1 ? 'checked' : '' }}>
                                                    <label for="status2" class="form-check-label"> تم الانتهاء </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-actions">
                            @if($data->status === 0 )
                            <div class="card-body">
                                <button type="submit" class="btn btn-success"> <i class="fa fa-check"></i> حفظ</button>
                            </div>
                            @endif
                        </div>
            </div>
            </form>
        </div>
    </div>
</div>
</div>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const today = new Date();
        const formattedDate = today.toISOString().split("T")[0]; // Format: YYYY-MM-DD
        document.getElementById("start_date").value = formattedDate;
    });
</script>

@endsection