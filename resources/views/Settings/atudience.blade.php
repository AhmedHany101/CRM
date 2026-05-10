@extends('Layouts.AdminLayout')
@section('layout')
<div class="page-breadcrumb">
    <div class="row">
        <div class="col-5 align-self-center">
            <h4 class="page-title">الاعدادات</h4>
        </div>
        <div class="col-7 align-self-center">
            <div class="d-flex align-items-center justify-content-end">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{route('admin.dashboard')}}">الرئيسية</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page"> الاعدادات </li>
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
                    <h4 class="card-title" style="color: black; font-weight: bold;">اعدادات الح والانصراف</h4>
                    <div class="table-responsive">
                        <table id="zero_config" class="table table-striped table-bordered tab_data" style="font-weight: bold;">
                            <thead>
                                <tr style="color: black;">
                                    <th>عدد ساعات العمل</th>
                                    <th>قارئ الحضور و الانصراف</th>
                                    <th>فرق وقت القراءة</th>
                                    <th> عدد ايام العمر </th>

                                    @if(auth()->user()->roles && auth()->user()->roles->edite === 1)
                                    <th>تعديل</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody style="color: black;">
                                <tr>
                                    <td>{{ $atudience->shift_hours ?? '' }}</td>
                                    <td>
                                        @if($atudience->atudiences_type === 0)
                                        باركود
                                        @elseif($atudience->atudiences_type === 1)
                                        كيواركود
                                        @else
                                        غير معرف
                                        @endif
                                    </td>
                                    <td>{{ $atudience->last_action ?? '' }}</td>
                                    <td>{{ $atudience->work_days ?? '' }}</td>

                                    @if(auth()->user()->roles && auth()->user()->roles->edite === 1)
                                    <td>
                                        @if(!empty($atudience) && $atudience->id)
                                        <a href="#"
                                            class="btn btn-warning"
                                            style="font-weight: bold; color: white;"
                                            onclick="openEditModal({{ $atudience->id }}, '{{ $atudience->shift_hours }}', '{{ $atudience->atudiences_type }}', '{{ $atudience->last_action }}', '{{ $atudience->work_days }}')">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        @else
                                        <span style="color: red;">لا يوجد بيانات</span>
                                        @endif
                                    </td>
                                    @endif

                                </tr>
                            </tbody>

                            <tfoot style="color: black;">
                                <tr style="color: black;">
                                    <th>البند</th>
                                    @if(auth()->user()->roles && auth()->user()->roles->edite === 1)
                                    <th>تعديل</th>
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
<!-- The Modal for Editing -->
<div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editModalLabel">تعديل الاعدادات</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="editAlertBox" class="alert d-none" role="alert"></div> <!-- Alert Box for editing -->
                <form id="editForm">
                    <input type="hidden" id="editId" name="id">
                    <div class="form-group">
                        <label for="editInputField"> عدد ساعات العمل :</label>
                        <input type="text" class="form-control" id="shift_hours" name="shift_hours" required>
                    </div>
                    <div class="form-group">
                        <label for="editInputField"> ايام العمل  :</label>
                        <input type="number" class="form-control" id="work_days" name="work_days" required>
                    </div>
                    <div class="form-group">
                        <label for="editInputField"> قارئ الحضور و الانصراف :</label>
                        <select class="form-control" id="atudiences_type" name="atudiences_type" required>
                            <option value="0">باركود</option>
                            <option value="1">كيواركود</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="editInputField"> فرق وقت القراءة :</label>
                        <input type="text" class="form-control" id="last_action" name="last_action" required>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">اغلاق</button>
                <button type="button" class="btn btn-primary" onclick="submitEditForm()">تعديل</button>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    function openEditModal(id, shift_hours, atudiences_type, last_action, work_days) {
        // Populate modal fields
        $('#editId').val(id);
        $('#shift_hours').val(shift_hours);
        $('#last_action').val(last_action);
        $('#work_days').val(work_days);

        // Set the selected option in the dropdown
        $('#atudiences_type').val(atudiences_type);

        // Clear previous alerts
        $('#editAlertBox').removeClass('alert-success alert-danger d-block').addClass('d-none');

        // Open the modal
        $('#editModal').modal('show');
    }

    function submitEditForm() {
        // Get the input values
        var id = $('#editId').val();
        var shift_hours = $('#shift_hours').val();
        var atudiences_type = $('#atudiences_type').val();
        var last_action = $('#last_action').val();
        var work_days = $('#work_days').val();

        // Clear previous alerts
        $('#editAlertBox').removeClass('alert-success alert-danger d-block').addClass('d-none');

        // Send data using AJAX
        $.ajax({
            url: '/admin/update/atudiences/setting',
            type: 'POST',
            data: {
                id: id,
                shift_hours: shift_hours,
                atudiences_type: atudiences_type,
                last_action: last_action,
                work_days: work_days,

                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                $('#editAlertBox').removeClass('d-none alert-danger').addClass('alert-success d-block');
                $('#editAlertBox').html('تم تعديل البيانات بنجاح');
                $('.tab_data').load(location.href + ' .tab_data');
                // $('#editModal').modal('hide');
            },
            error: function(xhr) {
                // Handle error response
                $('#editAlertBox').removeClass('d-none alert-success').addClass('alert-danger d-block');
                $('#editAlertBox').html('حدث خطأ: ' + xhr.responseJSON.message);
            }
        });
    }
</script>

@endsection