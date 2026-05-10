@php
$layout = auth()->user()->type === env('SUPPORT_USER') ? 'Layouts.SupportLayout' : 'Layouts.AdminLayout';
@endphp

@extends($layout)

@section('layout')
<style>
    .wrap-text {
        white-space: normal;
        word-wrap: break-word;
        max-width: 240px;
        overflow: hidden;
    }

    .wrap-text2 {
        white-space: nowrap;
    }
</style>
<div class="page-breadcrumb">
    <div class="row">
        <div class="col-5 align-self-center">
            <h4 class="page-title">ادارة الدعم الفني</h4>
        </div>
        <div class="col-7 align-self-center">
            <div class="d-flex align-items-center justify-content-end">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                            @if(auth()->user()->type === env('ADMIN_USER'))
                            <a href="{{route('admin.dashboard')}}">الرئيسية</a>
                            @else
                            <a href="{{route('support.dashboard')}}">الرئيسية</a>

                            @endif
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">ادارة الدعم الفني</li>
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
                    <h4 class="card-title">بيانات العملية</h4>
                </div>
                <div class="table-responsive">
                    <table class="table tab_data">
                        <thead>
                            <tr style="color: black;">
                                <th>كود العملية</th>
                                <th>العميل</th>
                                <th>الموظف المسؤل</th>
                                <th>البند</th>
                                <th>البيان</th>
                                <th>ملاحظة</th>
                                <th>تاريخ العملية</th>
                                <th>تاريخ التسجيل</th>
                                <th>الحالة</th>
                                <th>اخر تحديث</th>
                                @if($data->status === 0)
                                @if(auth()->user()->roles && auth()->user()->roles->add === 1)
                                <th>اضافة حالة</th>
                                @endif
                                @if(auth()->user()->roles && auth()->user()->roles->edite === 1)
                                <th>تعديل</th>
                                @endif
                                @if(auth()->user()->roles && auth()->user()->roles->delete === 1)
                                <th>حذف</th>
                                @endif
                                @else
                                <th>تاريخ انهاء العملية</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody style="color: black;">
                            <tr style="background-color: {{$data->client->client_color}};">
                                <td class="wrap-text2">{{ $data->code ?? '' }}</td>
                                <td class="wrap-text2">{{ $data->client->name ?? '' }}</td>
                                <td class="wrap-text2">{{ $data->user->name  ?? ''}}</td>
                                <td class="wrap-text2">{{ $data->statement->name ?? '' }}</td>
                                <td class="wrap-text">{{ $data->module }}</td>
                                <td class="wrap-text">{{ $data->reason}}</td>
                                <td class="wrap-text2">{{ $data->start_date ?? ''}}</td>
                                <td class="wrap-text2">{{ $data->created_at ? $data->created_at->format('y-m-d') : ''}}</td>
                                <td class="wrap-text2">
                                    <strong>
                                        @if($data->status === 0)
                                        نشطة
                                        @else
                                        غير نشط
                                        @endif
                                    </strong>
                                </td>
                                <td class="wrap-text2">{{ $data->updated_at ? $data->updated_at->format('y-m-d') : '' }}</td>
                                @if($data->status === 0)
                                @if(auth()->user()->roles && auth()->user()->roles->add === 1)
                                <td class="wrap-text2">
                                    <a href="#" class="btn btn-info" style="font-weight: bold; color: white;" onclick="adddStatusModal({{ $data->id }})">
                                        <i class="fas fa-plus-circle"></i>
                                    </a>
                                </td>
                                @endif
                                @if(auth()->user()->roles && auth()->user()->roles->edite === 1)
                                @if(auth()->user()->type === env('ADMIN_USER'))
                                <td class="wrap-text2">
                                    <a href="{{ url('/admin/edite/visit/' . Crypt::encryptString($data->id)) }}" class="btn btn-warning" style="font-weight: bold; color: white;">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                </td>
                                @else
                                <td class="wrap-text2">
                                    <a href="{{ url('/support/edite/visit/' . Crypt::encryptString($data->id)) }}" class="btn btn-warning" style="font-weight: bold; color: white;">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                </td>
                                @endif

                                @endif
                                @if(auth()->user()->roles && auth()->user()->roles->delete === 1)
                                @if(auth()->user()->type === env('ADMIN_USER'))
                                <td class="wrap-text2">
                                    <a href="{{ url('/admin/delete/visit/' . Crypt::encryptString($data->id)) }}" onclick="return confirmEdit()" class="btn btn-danger" style="font-weight: bold; color: white;">
                                        <i class="fas fa-trash-alt"></i>
                                    </a>
                                </td>
                                @else
                                <td class="wrap-text2">
                                    <a href="{{ url('/support/delete/visit/' . Crypt::encryptString($data->id)) }}" onclick="return confirmEdit()" class="btn btn-danger" style="font-weight: bold; color: white;">
                                        <i class="fas fa-trash-alt"></i>
                                    </a>
                                </td>
                                @endif
                                @endif
                                @else
                                <td class="wrap-text2"> {{ $data->end_date ?? ''}}</td>
                                @endif
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="fromDate">من تاريخ:</label>
                            <input type="date" id="fromDate" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label for="toDate">إلى تاريخ:</label>
                            <input type="date" id="toDate" class="form-control">
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <button class="btn btn-primary" onclick="filterTable()">بحث</button>
                            <button class="btn btn-secondary ms-2" onclick="resetFilter()">إعادة تعيين</button>
                        </div>
                    </div>

                    <h4 class="card-title" style="color: black; font-weight: bold;">التقارير</h4>
                    @if($data->status === 0)
                    @if(auth()->user()->roles && auth()->user()->roles->add === 1)
                    <a href="#" class="btn btn-info m-1" style="font-weight: bold; color: white;" onclick="adddStatusModal({{ $data->id }})">
                        <i class="fas fa-plus-circle"></i> اضافة حالة
                    </a>
                    @endif
                    @endif
                    <div class="table-responsive">
                        <table id="zero_config" class="table table-striped table-bordered statusData" style="font-weight: bold;">
                            <thead>
                                <tr style="color: black;">
                                    <th>تاريخ العملية</th>
                                    <th>تاريخ التسجيل</th>
                                    <th>البيان</th>
                                    <th>الحالة</th>
                                    @if($data->status === 1)
                                    <th>اسم منفذ العملية</th>
                                    @endif
                                    @if($data->status === 0)

                                    @if(auth()->user()->roles && auth()->user()->roles->edite === 1)
                                    <th>تعديل</th>
                                    @endif
                                    @if(auth()->user()->roles && auth()->user()->roles->delete === 1)
                                    <th>حذف</th>
                                    @endif
                                    @endif
                                </tr>
                            </thead>
                            <tbody style="color: black;">
                                @foreach($data->statues->sortBy('date') as $item) <!-- Sort the collection by date -->
                                <tr style="background-color: {{$data->client->client_color}};">
                                    <td>{{ $item->date ?? '' }}</td>
                                    <td>{{ $item->created_at ? $item->created_at->format('y-m-d') : '' }}</td>
                                    <td class="wrap-text">
                                        {{ $item->note }}
                                    </td>

                                    <script>
                                        $(document).ready(function() {
                                            $('[data-toggle="tooltip"]').tooltip();
                                        });
                                    </script>
                                    <td>

                                        <strong>
                                            @if($item->status === 0)
                                            نشطة
                                            @else
                                            غير نشط
                                            @endif
                                        </strong>
                                    </td>
                                    @if($data->status === 1)
                                    <td>{{ $item->user->name ?? '' }}</td>
                                    @endif
                                    @if($data->status === 0)

                                    @if(auth()->user()->roles && auth()->user()->roles->edite === 1)
                                    <td>
                                        <a href="#" class="btn btn-warning" style="font-weight: bold; color: white;"
                                            onclick="openEditStatusModal('{{ $item->id }}', '{{ $item->date }}', '{{ $item->note }}')">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    </td>

                                    @endif
                                    @if(auth()->user()->roles && auth()->user()->roles->delete === 1)
                                    @if(auth()->user()->type === env('ADMIN_USER'))
                                    <td>
                                        <a href="{{ url('/admin/status/delete/' . Crypt::encryptString($item->id)) }}" onclick="return confirmEdit()" class="btn btn-danger" style="font-weight: bold; color: white;">
                                            <i class="fas fa-trash-alt"></i>
                                        </a>
                                    </td>
                                    @else
                                    <td>
                                        <a href="{{ url('/support/status/delete/' . Crypt::encryptString($item->id)) }}" onclick="return confirmEdit()" class="btn btn-danger" style="font-weight: bold; color: white;">
                                            <i class="fas fa-trash-alt"></i>
                                        </a>
                                    </td>
                                    @endif
                                    @endif
                                    @endif
                                </tr>
                                @endforeach
                            </tbody>

                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="adddStatusModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editModalLabel">تعديل الحالة</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="editAlertBox" class="alert d-none" role="alert"></div> <!-- Alert Box for editing -->
                <form id="editForm">
                    <input type="hidden" id="editId" name="id">
                    <div class="form-group">
                        <label for="editNoteField">البيان :</label>
                        <textarea rows="5" class="form-control" id="note" name="note" required></textarea>
                    </div>
                    <div class="form-group">
                        <label for="editDateField">التاريخ :</label>
                        <input type="date" class="form-control" id="editDateField" name="date">
                    </div>
                    <div class="form-group">
                        <label class="control-label">اختيار الحالة</label>
                        <div>
                            <div class="form-check">
                                <input type="radio" name="status" id="status1" value="0" class="form-check-input" checked>
                                <label for="status1" class="form-check-label"> قيد التنفيذ </label>
                            </div>
                            <div class="form-check">
                                <input type="radio" name="status" id="status2" value="1" class="form-check-input">
                                <label for="status2" class="form-check-label"> تم الانتهاء </label>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">اغلاق</button>
                <button type="button" class="btn btn-primary" onclick="addStatus()">حفظ</button>
            </div>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
@php
    $saveVisitStatusUrl = auth()->user()->type === env('ADMIN_USER') 
        ? '/admin/save/visit/status' 
        : '/support/save/visit/status';
@endphp
<script>
    function adddStatusModal(id) {
        // Set the ID in the modal field
        $('#editId').val(id);

        // Clear previous alerts
        $('#editAlertBox').removeClass('alert-success alert-danger d-block').addClass('d-none');

        // Open the modal
        $('#adddStatusModal').modal('show');
    }

    function addStatus() {
        // Clear previous alerts
        $('#editAlertBox').removeClass('alert-success alert-danger d-block').addClass('d-none');

        // Get the input values
        const note = $('#note').val(); // Get the note value
        const date = $('input[name="date"]').val(); // Get the date value

        const status = $('input[name="status"]:checked').val(); // Get the selected status
        const id = $('#editId').val(); // Get the ID

        // Send data using AJAX
        $.ajax({
            url: "{{ $saveVisitStatusUrl }}",

            type: 'POST',
            data: {
                id: id,
                note: note,
                date: date,
                status: status,
                _token: '{{ csrf_token() }}' // Include CSRF token for Laravel
            },
            success: function(response) {
                // Handle success response
                $('#editAlertBox').removeClass('d-none alert-danger').addClass('alert-success d-block');
                $('#editAlertBox').html('تم اضافة الحالة بنجاح');
                $('#editForm')[0].reset();
                $('.tab_data').load(location.href + ' .tab_data');
                $('.statusData').load(location.href + ' .statusData');

            },
            error: function(xhr) {
                // Handle error response
                $('#editAlertBox').removeClass('d-none alert-success').addClass('alert-danger d-block');
                $('#editAlertBox').html('حدث خطأ: ' + xhr.responseJSON.message);
            }
        });
    }
</script>
@php
    $editeVisitStatusUrl = auth()->user()->type === env('ADMIN_USER') 
        ? '/admin/update/status/visit' 
        : '/support/update/status/visit';
@endphp
<script>
    function openEditStatusModal(id, date, note) {
        // Populate the modal inputs with provided data
        $('#statusId').val(id); // Set hidden input for the ID
        $('#editDate').val(date); // Set the date
        $('#editNote').val(note); // Set the note

        // Show the modal
        $('#editStatusModal').modal('show');
    }

    function EditeCaseStatus(event) {
        event.preventDefault(); // Prevent form submission

        // Clear previous alerts
        $('#editAlertStatusBox').removeClass('alert-success alert-danger d-block').addClass('d-none');

        // Get the input values
        const note = $('#editNote').val(); // Get the note value
        const date = $('#editDate').val(); // Get the date value
        const selectedStatus = $('input[name="editCaseStatus"]:checked').val(); // Get the selected status
        const id = $('#statusId').val(); // Get the ID



        // Send data using AJAX
        $.ajax({
            url: "{{ $editeVisitStatusUrl }}",
            type: 'POST',
            data: {
                id: id,
                note: note,
                date: date,
                editCaseStatus: selectedStatus, // Use selectedStatus here
                _token: '{{ csrf_token() }}' // Include CSRF token for Laravel
            },
            success: function(response) {
                // Handle success response
                $('#editAlertStatusBox').removeClass('d-none alert-danger').addClass('alert-success d-block');
                $('#editAlertStatusBox').html('تم اضافة الحالة بنجاح');
                $('.tab_data').load(location.href + ' .tab_data');
                $('.statusData').load(location.href + ' .statusData');

                $('#editStatusModal').modal('hide'); // Close the modal
            },
            error: function(xhr) {
                // Handle error response
                $('#editAlertStatusBox').removeClass('d-none alert-success').addClass('alert-danger d-block');
                $('#editAlertStatusBox').html('حدث خطأ: ' + xhr.responseJSON.message);
            }
        });
    }
    // Attach event listener to the form
    $(document).ready(function() {
        $('#editStatusForm').on('submit', EditeCaseStatus);
    });
</script>

<!-- Modal for Editing Status -->
<div class="modal fade" id="editStatusModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editModalLabel">تعديل الحالة</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="editStatusForm"> <!-- Add form element -->
                <div class="modal-body">
                    <!-- Alert Box for status -->
                    <div id="editAlertStatusBox" class="alert d-none" role="alert"></div>

                    <!-- Hidden Input for ID -->
                    <input type="hidden" id="statusId" name="id">

                    <!-- Note Input -->
                    <div class="form-group">
                        <label for="editNote">الملاحظات</label>
                        <textarea class="form-control" id="editNote" name="note" rows="3" required></textarea>
                    </div>

                    <!-- Date Input -->
                    <div class="form-group">
                        <label for="editDate">التاريخ</label>
                        <input type="date" class="form-control" id="editDate" name="date" required>
                    </div>

                    <!-- Status Selection -->
                    <div class="form-group">
                        <label class="control-label">اختيار الحالة</label>
                        <div>
                            <div class="form-check">
                                <input type="radio" name="editCaseStatus" id="editStatus1" value="0" class="form-check-input" checked>
                                <label for="editStatus1" class="form-check-label"> قيد التنفيذ </label>
                            </div>
                            <div class="form-check">
                                <input type="radio" name="editCaseStatus" id="editStatus2" value="1" class="form-check-input">
                                <label for="editStatus2" class="form-check-label"> تم الانتهاء </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">اغلاق</button>
                    <button type="submit" class="btn btn-primary">تعديل</button> <!-- Submit button -->
                </div>
            </form>
        </div>
    </div>
</div>
<script>
    function confirmEdit() {
        return confirm('هل أنت متأكد أنك تريد حذف العميل');
    }
</script>
<script>
    function filterTable() {
        let fromDate = $('#fromDate').val();
        let toDate = $('#toDate').val();

        // Convert to Date objects for comparison
        let fromDateObj = fromDate ? new Date(fromDate) : null;
        let toDateObj = toDate ? new Date(toDate) : null;

        $('table.statusData tbody tr').each(function() {
            let rowDateText = $(this).find('td:first').text().trim(); // Get text from first <td>

            // Ensure date is in correct format
            let rowDateObj = parseDate(rowDateText);

            if (!rowDateObj) {
                $(this).hide(); // Hide rows with invalid dates
                return;
            }

            if ((fromDateObj && rowDateObj < fromDateObj) || (toDateObj && rowDateObj > toDateObj)) {
                $(this).hide(); // Hide rows outside date range
            } else {
                $(this).show(); // Show valid rows
            }
        });
    }

    function resetFilter() {
        $('#fromDate').val('');
        $('#toDate').val('');
        $('table.statusData tbody tr').show();
    }

    function parseDate(dateString) {
        // Handle possible formats like "DD-MM-YYYY" or "YYYY-MM-DD"
        let parts = dateString.split('-');
        if (parts.length === 3) {
            let year = parts[0].length === 4 ? parts[0] : parts[2]; // Detect if year is first or last
            let month = parts[1] - 1; // Months are 0-based in JS
            let day = parts[0].length === 4 ? parts[2] : parts[0];

            return new Date(year, month, day);
        }
        return null; // Return null if date format is unknown
    }
</script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        function scrollToLastRow() {
            const tableBody = document.querySelector('#zero_config tbody');
            if (tableBody && tableBody.rows.length > 0) {
                const lastRow = tableBody.lastElementChild;
                if (lastRow) {
                    lastRow.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });
                }
            }
        }

        // Initial scroll after page load
        setTimeout(scrollToLastRow, 500);

        // Handle table updates dynamically (e.g., via AJAX)
        $(document).on('ajaxComplete', scrollToLastRow);
    });
</script>

@endsection