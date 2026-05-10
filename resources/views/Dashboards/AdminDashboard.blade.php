@extends('Layouts.AdminLayout')
@section('layout')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

<script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
<div class="container-fluid">
    <div class="card-group">
        <div class="card">
            <div class="card-body">
                @php
                $maxClients = 100; // Set the maximum number of clients for a full progress bar
                $progressWidth = min(($clinetsNo / $maxClients) * 100, 100); // Ensure the width does not exceed 100%
                @endphp

                <div class="row">
                    <div class="col-md-12">
                        <div class="d-flex no-block align-items-center">
                            <div>
                                <i class="icon-user font-20 text-muted"></i>
                                <p class="font-16 m-b-5">العملاء</p>
                            </div>
                            <div class="ml-auto">
                                <h1 class="font-light text-right">{{ $clinetsNo }}</h1>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="progress">
                            <div
                                class="progress-bar bg-success"
                                role="progressbar"
                                style="width: {{ $progressWidth }}%; height: 6px;"
                                aria-valuenow="{{ $clinetsNo }}"
                                aria-valuemin="0"
                                aria-valuemax="{{ $maxClients }}">
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
        <div class="card">
            <div class="card-body">
                @php
                $maxvistMonthly = 100; // Maximum value for the progress bar
                $progressWidthmaxvistMonthly = min(($vistMonthly / $maxvistMonthly) * 100, 100); // Calculate width of progress bar
                @endphp

                <div class="row">
                    <div class="col-md-12">
                        <div class="d-flex no-block align-items-center">
                            <div>
                            <i class="mdi mdi-poll font-20 text-muted"></i>
                            <i class="fa fa-calendar-days"></i>
                                <p class="font-16 m-b-5">العمليات هذا الشهر</p>
                            </div>
                            <div class="ml-auto">
                                <h1 class="font-light text-right">{{ $vistMonthly }}</h1>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="progress">
                            <div
                                class="progress-bar bg-info"
                                role="progressbar"
                                style="width: {{ $progressWidthmaxvistMonthly }}%; height: 6px;"
                                aria-valuenow="{{ $vistMonthly }}"
                                aria-valuemin="0"
                                aria-valuemax="{{ $maxvistMonthly }}">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <div class="card">
            <div class="card-body">
                @php
                $maxvistYear = 100; // Set the maximum number of clients for a full progress bar
                $progressvistYearWidth = min(($vistYear / $maxvistYear) * 100, 100); // Ensure the width does not exceed 100%
                @endphp

                <div class="row">
                    <div class="col-md-12">
                        <div class="d-flex no-block align-items-center">
                            <div>
                            <i class="mdi mdi-poll font-20 text-muted"></i>
                            <p class="font-16 m-b-5">العمليات هذة السنة</p>
                            </div>
                            <div class="ml-auto">
                                <h1 class="font-light text-right">{{ $vistYear }}</h1>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="progress">
                            <div
                                class="progress-bar bg-info"
                                role="progressbar"
                                style="width: {{ $progressvistYearWidth }}%; height: 6px;"
                                aria-valuenow="{{ $vistYear }}"
                                aria-valuemin="0"
                                aria-valuemax="{{ $maxvistYear }}">
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        <div class="d-flex no-block align-items-center">
                            <div>
                                <i class="mdi mdi-poll font-20 text-muted"></i>
                                <p class="font-16 m-b-5">الشكاوي</p>
                            </div>
                            <div class="ml-auto">
                                <h1 class="font-light text-right">236</h1>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="progress">
                            <div class="progress-bar bg-danger" role="progressbar" style="width: 70%; height: 6px;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div> -->
    </div>
    <div class="container-fluid">
    <div class="row">
        
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title" style="color: black; font-weight: bold;">العمليات النشطة</h4>
                    @if(auth()->user()->roles && auth()->user()->roles->add === 1)
                    <a href="{{ route('addVisite') }}" type="button" class="btn btn-success m-3" style="font-weight: bold; color: white;">اضافة عملية</a>
                    @endif
         
                    <!-- Column Visibility Controls -->
                    <div class="visibility-controls">
                        <label><input type="checkbox" class="column-toggle" data-column="0" checked> كود العملية</label>
                        <label><input type="checkbox" class="column-toggle" data-column="1" checked> العميل</label>
                        <label><input type="checkbox" class="column-toggle" data-column="2" checked> الموظف المسؤل</label>
                        <label><input type="checkbox" class="column-toggle" data-column="3" checked> البند</label>
                        <label><input type="checkbox" class="column-toggle" data-column="4" checked> البيان</label>
                        <label><input type="checkbox" class="column-toggle" data-column="5" checked> ملاحظة</label>
                        <label><input type="checkbox" class="column-toggle" data-column="6" checked> تاريخ العملية</label>
                        <label><input type="checkbox" class="column-toggle" data-column="7" checked> تاريخ التسجيل</label>
                        <label><input type="checkbox" class="column-toggle" data-column="8" checked> الحالة</label>
                        <label><input type="checkbox" class="column-toggle" data-column="9" checked> اخر تحديث</label>
                        <label><input type="checkbox" class="column-toggle" data-column="10" checked> عرض التقرير</label>
                        @if(auth()->user()->roles && auth()->user()->roles->add === 1)
                        <label><input type="checkbox" class="column-toggle" data-column="11" checked> اضافة حالة</label>
                        @endif
                        @if(auth()->user()->roles && auth()->user()->roles->edite === 1)
                        <label><input type="checkbox" class="column-toggle" data-column="12" checked> تعديل</label>
                        @endif
                        @if(auth()->user()->roles && auth()->user()->roles->delete === 1)
                        <label><input type="checkbox" class="column-toggle" data-column="13" checked> حذف</label>
                        @endif
                    </div>

                    <div class="table-responsive">
                        <table id="operations_table" class="table table-striped table-bordered" style="width: 100%; font-weight: bold;">
                            <thead>
                                <tr>
                                    <!-- Add input filters for each column -->
                                    <th><input type="text" id="filter-code" class="form-control"></th>
                                    <th><input type="text" id="filter-client" class="form-control"></th>
                                    <th><input type="text" id="filter-employee" class="form-control"></th>
                                    <th><input type="text" id="filter-item" class="form-control"></th>
                                    <th><input type="text" id="filter-statement" class="form-control"></th>
                                    <th><input type="text" id="filter-note" class="form-control"></th>
                                    <th><input type="text" id="filter-start-date" class="form-control"></th>
                                    <th><input type="text" id="filter-registration-date" class="form-control"></th>
                                    <th><input type="text" id="filter-status" class="form-control"></th>
                                    <th><input type="text" id="filter-updated-at" class="form-control"></th>
                                    <th></th>
                                    @if(auth()->user()->roles && auth()->user()->roles->add === 1)
                                    <th></th>
                                    @endif
                                    @if(auth()->user()->roles && auth()->user()->roles->edite === 1)
                                    <th></th>
                                    @endif
                                    @if(auth()->user()->roles && auth()->user()->roles->delete === 1)
                                    <th></th>
                                    @endif
                                </tr>
                                <tr>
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
                                    <th>عرض التقرير</th>
                                    @if(auth()->user()->roles && auth()->user()->roles->add === 1)
                                    <th>اضافة حالة</th>
                                    @endif
                                    @if(auth()->user()->roles && auth()->user()->roles->edite === 1)
                                    <th>تعديل</th>
                                    @endif
                                    @if(auth()->user()->roles && auth()->user()->roles->delete === 1)
                                    <th>حذف</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody style="black;white-space: nowrap;"">
                                @foreach($data as $item)
                                <tr style="background-color: {{$item->client->client_color  ?? ''}}">
                                    <td>{{ $item->code  ?? ''}}</td>
                                    <td>{{ $item->client->name  ?? ''}}</td>
                                    <td>{{ $item->user->name  ?? ''}}</td>
                                    <td>{{ $item->statement->name  ?? ''}}</td>
                                    <td>{{ Str::limit($item->module, 30) }}</td>
                                    <td>{{ Str::limit($item->reason, 30) }}</td>
                                    <td>{{ $item->start_date }}</td>
                                    <td>{{ $item->created_at ? $item->created_at->format('y-m-d') : '' }}</td>
                                    <td>نشطة</td>
                                    <td>{{ $item->updated_at ? $item->updated_at->format('y-m-d') : '' }}</td>
                                    <td>
                                        <a href="{{ url('/admin/status/report/' . Crypt::encryptString($item->id)) }}" class="btn btn-success">
                                            <i class="fas fa-copy"></i>
                                        </a>
                                    </td>
                                    @if(auth()->user()->roles && auth()->user()->roles->add === 1)
                                    <td>
                                        <a href="#" class="btn btn-info" onclick="openEditModal({{ $item->id }})">
                                            <i class="fas fa-plus-circle"></i>
                                        </a>
                                    </td>
                                    @endif
                                    @if(auth()->user()->roles && auth()->user()->roles->edite === 1)
                                    <td>
                                        <a href="{{ url('/admin/edite/visit/' . Crypt::encryptString($item->id)) }}" class="btn btn-warning">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    </td>
                                    @endif
                                    @if(auth()->user()->roles && auth()->user()->roles->delete === 1)
                                    <td>
                                        <a href="{{ url('/admin/delete/visit/' . Crypt::encryptString($item->id)) }}" onclick="return confirm('هل أنت متأكد أنك تريد حذف العملية؟');" class="btn btn-danger">
                                            <i class="fas fa-trash-alt"></i>
                                        </a>
                                    </td>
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
<script>
    $(document).ready(function () {
    var table = $('#operations_table').DataTable({
        dom: 'Bfrtip',
        buttons: [
            {
                extend: 'print',
                text: '<i class="fas fa-print"></i> طباعة',
                title: 'العمليات النشطة',
                className: 'btn btn-primary m-3',
                customize: function (win) {
                    $(win.document.body).css('direction', 'rtl');
                }
            }
        ],
    });

    const storageKey = 'columnVisibility_operations_table';

    // Load column visibility settings
    const savedVisibility = JSON.parse(localStorage.getItem(storageKey)) || [];
    if (savedVisibility.length > 0) {
        savedVisibility.forEach((visible, index) => {
            table.column(index).visible(visible);
            $('.column-toggle[data-column="' + index + '"]').prop('checked', visible);
        });
    }

    // Save column visibility settings
    function saveColumnVisibility() {
        const visibility = table.columns().visible().toArray();
        localStorage.setItem(storageKey, JSON.stringify(visibility));
    }

    // Handle column toggle
    $('.column-toggle').on('change', function () {
        const columnIndex = $(this).data('column');
        const column = table.column(columnIndex);
        column.visible($(this).prop('checked'));
        saveColumnVisibility();
    });
});

</script>




</div>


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

<script>
    function openEditModal(id) {
        // Set the ID in the modal field
        $('#editId').val(id);

        // Clear previous alerts
        $('#editAlertBox').removeClass('alert-success alert-danger d-block').addClass('d-none');

        // Open the modal
        $('#editModal').modal('show');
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
            url: '/admin/save/visit/status', // Replace with your update endpoint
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

                //$('#editModal').modal('hide'); // Close the modal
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
    function confirmEdit() {
        return confirm('هل أنت متأكد أنك تريد حذف العميل');
    }
  
</script>
@endsection