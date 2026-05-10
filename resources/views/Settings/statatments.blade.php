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
                    <h4 class="card-title" style="color: black; font-weight: bold;">بنود العمليات</h4>
                    @if(auth()->user()->roles && auth()->user()->roles->add === 1)
                    <a href="#" type="button" class="btn btn-success m-3" style="font-weight: bold; color: white;" data-toggle="modal" data-target="#addModel">
                        اضافة بند
                    </a> @endif
                    <div class="table-responsive">
                        <table id="zero_config" class="table table-striped table-bordered tab_data" style="font-weight: bold;">
                            <thead>
                                <tr style="color: black;">
                                    <th>البند</th>
                                    @if(auth()->user()->roles && auth()->user()->roles->edite === 1)
                                    <th>تعديل</th>
                                    @endif
                                    @if(auth()->user()->roles && auth()->user()->roles->delete === 1)
                                    <th>حذف</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody style="color: black;">
                                @foreach($data as $item)
                                <tr>
                                    <td>{{ $item->name ?? '' }}</td>

                                    @if(auth()->user()->roles && auth()->user()->roles->edite === 1)
                                    <td>
                                        <a href="#" class="btn btn-warning" style="font-weight: bold; color: white;" onclick="openEditModal({{ $item->id }}, '{{ $item->name }}')">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    </td>
                                    @endif
                                    @if(auth()->user()->roles && auth()->user()->roles->delete === 1)
                                    <td>
                                        <a href="#" class="btn btn-danger" style="font-weight: bold; color: white;" onclick="openDeleteModal({{ $item->id }})">
                                            <i class="fas fa-trash-alt"></i>
                                        </a>
                                    </td>
                                    @endif
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot style="color: black;">
                                <tr style="color: black;">
                                    <th>البند</th>
                                    @if(auth()->user()->roles && auth()->user()->roles->edite === 1)
                                    <th>تعديل</th>
                                    @endif
                                    @if(auth()->user()->roles && auth()->user()->roles->delete === 1)
                                    <th>حذف</th>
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
        return confirm('هل أنت متأكد أنك تريد حذف العميل');
    }
</script>
<div class="modal fade" id="addModel" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="myModalLabel">اضافة بند</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="alertBox" class="alert d-none" role="alert"></div> <!-- Alert Box -->

                <form id="myForm">
                    <div class="form-group">
                        <label for="inputField">ادخل البند:</label>
                        <input type="text" name="name" class="form-control" id="inputField" placeholder="ادخل البند" required>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">اغلاق</button>
                <button type="button" class="btn btn-primary" onclick="submitForm()">اضافة</button>
            </div>
        </div>
    </div>
</div>
<!-- The Modal for Editing -->
<div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editModalLabel">تعديل الاسم</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="editAlertBox" class="alert d-none" role="alert"></div> <!-- Alert Box for editing -->
                <form id="editForm">
                    <input type="hidden" id="editId" name="id">
                    <div class="form-group">
                        <label for="editInputField">اسم العنصر:</label>
                        <input type="text" class="form-control" id="editInputField" name="name" required>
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
<!-- The Modal for Deleting -->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">تأكيد الحذف</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>هل أنت متأكد أنك تريد حذف هذا العنصر?</p>
                <input type="hidden" id="deleteId" name="id">
                <div id="deleteAlertBox" class="alert d-none" role="alert"></div> <!-- Alert Box for deletion -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">اغلاق</button>
                <button type="button" class="btn btn-danger" onclick="submitDelete()">حذف</button>
            </div>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    function submitForm() {
        // Get the input value
        var inputValue = $('#inputField').val();

        // Clear previous alerts
        $('#alertBox').removeClass('alert-success alert-danger d-block').addClass('d-none');

        // Send data using AJAX
        $.ajax({
            url: '/admin/save/statements', // Replace with your server endpoint
            type: 'POST',
            data: {
                data: inputValue,
                _token: '{{ csrf_token() }}' // Include CSRF token for Laravel
            },
            success: function(response) {
                // Handle success response
                $('#alertBox').removeClass('d-none alert-danger').addClass('alert-success d-block');
                $('#alertBox').html('عملية ناجحة: ' + response.message);
                $('#myForm')[0].reset();
                $('.tab_data').load(location.href + ' .tab_data');

            },
            error: function(xhr) {
                // Handle error response
                $('#alertBox').removeClass('d-none alert-success').addClass('alert-danger d-block');
                $('#alertBox').html('حدث خطأ: ' + xhr.responseJSON.message);
            }
        });
    }
</script>
<script>
    function openEditModal(id, name) {
        // Set the ID and name in the modal fields
        $('#editId').val(id);
        $('#editInputField').val(name);

        // Clear previous alerts
        $('#editAlertBox').removeClass('alert-success alert-danger d-block').addClass('d-none');

        // Open the modal
        $('#editModal').modal('show');
    }

    function submitEditForm() {
        // Get the input values
        var id = $('#editId').val();
        var name = $('#editInputField').val();

        // Clear previous alerts
        $('#editAlertBox').removeClass('alert-success alert-danger d-block').addClass('d-none');

        // Send data using AJAX
        $.ajax({
            url: '/admin/update/statements/' + id, // Replace with your update endpoint
            type: 'POST',
            data: {
                name: name,
                _token: '{{ csrf_token() }}' // Include CSRF token for Laravel
            },
            success: function(response) {
                // Handle success response
                $('#editAlertBox').removeClass('d-none alert-danger').addClass('alert-success d-block');
                $('#editAlertBox').html('تم تعديل الاسم بنجاح');
                $('.tab_data').load(location.href + ' .tab_data');
                $('#editModal').modal('hide'); // Close the modal


                // Optionally, you can update the table row without reloading the page
                // Update the relevant table row here if needed
            },
            error: function(xhr) {
                // Handle error response
                $('#editAlertBox').removeClass('d-none alert-success').addClass('alert-danger d-block');
                $('#editAlertBox').html('حدث خطأ: ' + xhr.responseJSON.message);
            }
        });
    }
</script>
<script>
    function openDeleteModal(id) {
        // Set the ID in the delete modal
        $('#deleteId').val(id);

        // Clear previous alerts
        $('#deleteAlertBox').removeClass('alert-success alert-danger d-block').addClass('d-none');

        // Open the modal
        $('#deleteModal').modal('show');
    }

    function submitDelete() {
        var id = $('#deleteId').val();

        // Clear previous alerts
        $('#deleteAlertBox').removeClass('alert-success alert-danger d-block').addClass('d-none');

        // Send delete request using AJAX
        $.ajax({
            url: '/admin/client/delete/' + id, // Replace with your delete endpoint
            type: 'DELETE', // Use DELETE method for deletion
            data: {
                _token: '{{ csrf_token() }}' // Include CSRF token for Laravel
            },
            success: function(response) {
                // Handle success response
                $('#deleteAlertBox').removeClass('d-none alert-danger').addClass('alert-success d-block');
                $('#deleteAlertBox').html('تم حذف العنصر بنجاح!');

                // Optionally, remove the row from the table without reloading the page
                $('#deleteModal').on('hidden.bs.modal', function() {
                    $('.tab_data').load(location.href + ' .tab_data');
                });

                // Close the modal after a brief delay
                setTimeout(function() {
                    $('#deleteModal').modal('hide');
                }, 2000);
            },
            error: function(xhr) {
                // Handle error response
                $('#deleteAlertBox').removeClass('d-none alert-success').addClass('alert-danger d-block');
                $('#deleteAlertBox').html('حدث خطأ: ' + xhr.responseJSON.message);
            }
        });
    }
</script>
@endsection