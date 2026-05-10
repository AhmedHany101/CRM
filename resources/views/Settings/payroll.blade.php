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
                    <h4 class="card-title" style="color: black; font-weight: bold;">اعدادات الرواتب</h4>
                    <div class="table-responsive">
                        <table id="zero_config" class="table table-striped table-bordered tab_data" style="font-weight: bold;">
                            <thead>
                                <tr style="color: black;">
                                    <th>ساعة الخصم</th>
                                    <th>  ساعة المكافأة </th>
                                    @if(auth()->user()->roles && auth()->user()->roles->edite === 1)
                                    <th>تعديل</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody style="color: black;">
                                <tr>
                                    <td>{{ $data->descount_hour ?? '' }}</td>
                                    <td>{{ $data->bons_hour ?? '' }}</td>

                                    @if(auth()->user()->roles && auth()->user()->roles->edite === 1)
                                    <td>
                                        <a href="#"
                                            class="btn btn-warning"
                                            style="font-weight: bold; color: white;"
                                            onclick="openEditModal({{ $data->id }}, '{{ $data->descount_hour }}', '{{ $data->bons_hour }}')">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                       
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
                        <label for="editInputField"> ساعة الخصم :</label>
                        <input type="number" class="form-control" id="descount_hour" name="descount_hour" required>
                    </div>
                  
                    <div class="form-group">
                    <label for="editInputField"> ساعة المكافأة :</label>
                    <input type="number" class="form-control" id="bons_hour" name="bons_hour" required>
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
    function openEditModal(id, descount_hour, bons_hour) {
        // Populate modal fields
        $('#editId').val(id);
        $('#bons_hour').val(bons_hour);
        $('#descount_hour').val(descount_hour);

        
        // Clear previous alerts
        $('#editAlertBox').removeClass('alert-success alert-danger d-block').addClass('d-none');

        // Open the modal
        $('#editModal').modal('show');
    }

    function submitEditForm() {
        // Get the input values
        var id = $('#editId').val();
        var descount_hour = $('#descount_hour').val();
        var bons_hour = $('#bons_hour').val();

        // Clear previous alerts
        $('#editAlertBox').removeClass('alert-success alert-danger d-block').addClass('d-none');

        // Send data using AJAX
        $.ajax({
            url: '/admin/update/payroll/setting',
            type: 'POST',
            data: {
                id: id,
                descount_hour: descount_hour,
                bons_hour: bons_hour,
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