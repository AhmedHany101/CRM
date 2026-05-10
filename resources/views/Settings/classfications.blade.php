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
                    <h4 class="card-title" style="color: black; font-weight: bold;">التصنيفات</h4>
                    <div class="table-responsive">
                        <table id="zero_config" class="table table-striped table-bordered tab_data" style="font-weight: bold;">
                            <thead>
                                <tr style="color: black;">
                                    <th>التصنيف 1</th>
                                    <th>التصنيف 2</th>
                                    <th>التصنيف 3</th>
                                    @if(auth()->user()->roles && auth()->user()->roles->edite === 1)
                                    <th>تعديل</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody style="color: black;">
                                <tr>
                                    <td>{{ $data->classification1 ?? '' }}</td>
                                    <td>{{ $data->classification2 ?? '' }}</td>
                                    <td>{{ $data->classification3 ?? '' }}</td>

                                    @if(auth()->user()->roles && auth()->user()->roles->edite === 1)
                                    <td> 
                                        <a href="#"
                                            class="btn btn-warning"
                                            style="font-weight: bold; color: white;"
                                            onclick="openEditModal({{ $data->id }}, '{{ $data->classification1 }}', '{{ $data->classification2 }}', '{{ $data->classification3 }}')">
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
                <h5 class="modal-title" id="editModalLabel">تعديل التصنيفات</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="editAlertBox" class="alert d-none" role="alert"></div> <!-- Alert Box for editing -->
                <form id="editForm">
                    <input type="hidden" id="editId" name="id">
                    <div class="form-group">
                        <label for="editInputField">التصنيف 1 :</label>
                        <input type="text" class="form-control" id="classification1" name="classification1" required>
                    </div>
                    <div class="form-group">
                        <label for="editInputField">التصنيف 2 :</label>
                        <input type="text" class="form-control" id="classification2" name="classification2" required>
                    </div>
                    <div class="form-group">
                        <label for="editInputField">التصنيف 3 :</label>
                        <input type="text" class="form-control" id="classification3" name="classification3" required>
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
    function openEditModal(id, classification1, classification2, classification3) {
        // Populate modal fields
        $('#editId').val(id);
        $('#classification1').val(classification1);
        $('#classification2').val(classification2);
        $('#classification3').val(classification3);

        // Clear previous alerts
        $('#editAlertBox').removeClass('alert-success alert-danger d-block').addClass('d-none');

        // Open the modal
        $('#editModal').modal('show');
    }

    function submitEditForm() {
        // Get the input values
        var id = $('#editId').val();
        var classification1 = $('#classification1').val();
        var classification2 = $('#classification2').val();
        var classification3 = $('#classification3').val();

        // Clear previous alerts
        $('#editAlertBox').removeClass('alert-success alert-danger d-block').addClass('d-none');

        // Send data using AJAX
        $.ajax({
            url: '/admin/update/classification',
            type: 'POST',
            data: {
                id: id,
                classification1: classification1,
                classification2: classification2,
                classification3: classification3,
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