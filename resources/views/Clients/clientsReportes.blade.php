@php
$layout = auth()->user()->type === env('SUPPORT_USER') ? 'Layouts.SupportLayout' : 'Layouts.AdminLayout';
@endphp

@extends($layout)

@section('layout')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<style>
    .wrap-text {
        white-space: normal;
        word-wrap: break-word;
        max-width: 200px;
        overflow: hidden;
    }

    .table-responsive {
        max-height: 450px;
        overflow-y: auto;
    }

    .table-wrapper {
        max-height: 500px;
        /* Adjust the height as needed */
        overflow-y: auto;
        position: relative;
    }

    .table-header {
        position: sticky;
        top: 0;
        background: white;
        z-index: 1000;
    }
</style>

<div class="page-breadcrumb">
    <div class="row">
        <div class="col-5 align-self-center">
            <h4 class="page-title">ادارة العملاء</h4>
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
                        <li class="breadcrumb-item active" aria-current="page">ادارة العملاء</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-md-3">
            <label for="from_date">من تاريخ</label>
            <input type="date" id="from_date" class="form-control">
        </div>
        <div class="col-md-3">
            <label for="to_date">الى تاريخ</label>
            <input type="date" id="to_date" class="form-control">
        </div>
        <div class="col-md-3 d-flex align-items-end">
            <button class="btn btn-primary" onclick="filterData()">تصفية</button>
            <button class="btn btn-secondary mr-2" onclick="showAllData()">عرض الكل</button>
        </div>

    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title" style="color: black; font-weight: bold;">تقارير : {{$client->name}}</h4>
                    @if(auth()->user()->roles && auth()->user()->roles->add === 1)
                    @if(auth()->user()->type === env('ADMIN_USER'))
                    <a href="{{ route('addVisite', ['client_id' => $client->id]) }}" class="btn btn-success m-3" style="font-weight: bold; color: white;">
                        اضافة عملية
                    </a>
                    @else
                    <a href="{{ route('support.addVisite', ['client_id' => $client->id]) }}" class="btn btn-success m-3" style="font-weight: bold; color: white;">
                        اضافة عملية
                    </a>
                    @endif
                    <a href="#" class="btn btn-primary" style="font-weight: bold; color: white;" onclick="openNoticModel()">
                        <i class="fas fa-edit"></i> اضافة ملاحظة
                    </a>
                    @endif

                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-12">
                                <div class="card myData">
                                    <div class="card-body">
                                        <h4 class="card-title">بيانات العميل</h4>
                                    </div>
                                    <div class="visibility-controls">
                                        <label><input type="checkbox" class="column-toggle" data-column="0" checked> كود العملية</label>
                                        <label><input type="checkbox" class="column-toggle" data-column="1" checked> الموظف المسؤل</label>
                                        <label><input type="checkbox" class="column-toggle" data-column="2" checked> البند</label>
                                        <label><input type="checkbox" class="column-toggle" data-column="3" checked> البيان </label>
                                        <label><input type="checkbox" class="column-toggle" data-column="4" checked> ملاحظة</label>
                                        <label><input type="checkbox" class="column-toggle" data-column="5" checked> تاريخ العملية </label>
                                        <label><input type="checkbox" class="column-toggle" data-column="6" checked> الحالة</label>
                                        <label><input type="checkbox" class="column-toggle" data-column="7" checked> اخر تحديث</label>
                                        <label><input type="checkbox" class="column-toggle" data-column="8" checked> اضافة حالة</label>
                                        <label><input type="checkbox" class="column-toggle" data-column="9" checked> تعديل</label>
                                        <label><input type="checkbox" class="column-toggle" data-column="10" checked> حذف</label>
                                    </div>

                                    <div class="table-responsive table-wrapper">
                                        <table class="table table-bordered">
                                            <thead class="table-header">
                                                <tr style="color: black;">
                                                    <th>كود العملية</th>
                                                    <th>الموظف المسؤل</th>
                                                    <th>البند</th>
                                                    <th>البيان</th>
                                                    <th>ملاحظة</th>
                                                    <th>تاريخ العملية</th>
                                                    <th>الحالة</th>
                                                    <th>اخر تحديث</th>
                                                    @if(auth()->user()->roles)
                                                    @if(auth()->user()->roles->add === 1)<th>اضافة حالة</th>@endif
                                                    @if(auth()->user()->roles->edite === 1)<th>تعديل</th>@endif
                                                    @if(auth()->user()->roles->delete === 1)<th>حذف</th>@endif
                                                    @endif
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php
                                                $colors = ['#D1E8E2', '#FFDDC1']; // Define two alternating colors
                                                $colorIndex = 0; // Start with the first color
                                                @endphp

                                                @foreach ($problems as $problem)
                                                @php
                                                $problemColor = $colors[$colorIndex]; // Assign the current alternating color
                                                $colorIndex = 1 - $colorIndex; // Switch to the next color for the next problem
                                                @endphp

                                                <!-- Main Problem Row -->
                                                <tr style="background-color: {{ $problemColor }}; color: black;">
                                                    <td>{{ $problem->code ?? '' }}</td>
                                                    <td>{{ $problem->user->name ?? '' }}</td>
                                                    @if($problem->type === 2)
                                                    <td class="wrap-text">ملاحظة</td>
                                                    @else
                                                    <td>{{ $problem->statement->name ?? '' }}</td>
                                                    @endif
                                                    <td class="wrap-text">{{ $problem->module ?? '' }}</td>
                                                    <td class="wrap-text">{{ $problem->reason ?? '' }}</td>
                                                    <td>{{ $problem->start_date ?? '' }}</td>
                                                    <td><strong>{{ $problem->status === 0 ? 'نشطة' : 'غير نشط' }}</strong></td>
                                                    <td>{{ $problem->updated_at ? $problem->updated_at->format('Y-m-d') : '' }}</td>

                                                    @if(auth()->user()->roles)
                                                    @if(auth()->user()->roles->add === 1)
                                                    @if($problem->type === 2)
                                                    <td><a href="#" class="btn btn-info disabled"><i class="fas fa-plus-circle"></i></a></td>
                                                    @else
                                                    @if($problem->status === 0)
                                                    <td><a href="#" class="btn btn-info" onclick="adddStatusModal({{ $problem->id }})"><i class="fas fa-plus-circle"></i></a></td>
                                                    @else
                                                    <td><a href="#" class="btn btn-info disabled"><i class="fas fa-plus-circle"></i></a></td>
                                                    @endif
                                                    @endif
                                                    @endif
                                                    @if(auth()->user()->roles->edite === 1)
                                                    @if(auth()->user()->type === env('ADMIN_USER'))
                                                    @if($problem->type === 2)
                                                    <td>
                                                        <a href="#" class="btn btn-info" onclick="editNote({{ $problem->id }}, '{{ $problem->module }}')" data-bs-toggle="modal" data-bs-target="#editNoteModal">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                    </td>
                                                    @else
                                                    <td><a href="{{ url('/admin/edite/visit/' . Crypt::encryptString($problem->id)) }}" class="btn btn-warning"><i class="fas fa-edit"></i></a></td>
                                                    @endif
                                                    @else
                                                    @if($problem->type === 2)
                                                    <td>
                                                        <a href="#" class="btn btn-warning" onclick="editNote({{ $problem->id }}, '{{ $problem->module }}')" data-bs-toggle="modal" data-bs-target="#editNoteModal">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                    </td>
                                                    @else
                                                    <td><a href="{{ url('/support/edite/visit/' . Crypt::encryptString($problem->id)) }}" class="btn btn-warning"><i class="fas fa-edit"></i></a></td>
                                                    @endif
                                                    @endif
                                                    @endif
                                                    @if(auth()->user()->roles->delete === 1)
                                                    @if(auth()->user()->type === env('ADMIN_USER'))
                                                    <td><a href="{{ url('/admin/delete/visit/' . Crypt::encryptString($problem->id)) }}" onclick="return confirmEdit()" class="btn btn-danger"><i class="fas fa-trash-alt"></i></a></td>
                                                    @else
                                                    <td><a href="{{ url('/support/delete/visit/' . Crypt::encryptString($problem->id)) }}" onclick="return confirmEdit()" class="btn btn-danger"><i class="fas fa-trash-alt"></i></a></td>

                                                    @endif
                                                    @endif
                                                    @endif
                                                </tr>

                                                <!-- Status Rows (Same Color as the Problem) -->
                                                @foreach($problem->statues->sortBy('date') as $status)
                                                <tr style="background-color: {{ $problemColor }}; color: black;">
                                                    <td colspan="2"></td>
                                                    <td class="wrap-text">{{ $status->user->name ?? '' }}</td>
                                                    <td class="wrap-text">{{ $status->note }}</td>
                                                    <td colspan="1"></td>
                                                    <td>{{ \Carbon\Carbon::parse($status->date)->format('Y-m-d') }}</td>
                                                    <td><strong>{{ $status->status === 0 ? 'نشطة' : 'غير نشط' }}</strong></td>
                                                    <td>{{ \Carbon\Carbon::parse($status->updated_at)->format('Y-m-d') }}</td>

                                                    @if(auth()->user()->roles)
                                                    @if(auth()->user()->roles->add === 1) <td></td> @endif
                                                    @if(auth()->user()->roles->edite === 1)
                                                    <td>
                                                        <a href="#" class="btn btn-warning"
                                                            onclick="openEditStatusModal('{{ $status->id }}', '{{ $status->date }}', '{{ $status->note }}')">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                    </td>
                                                    @endif
                                                    @if(auth()->user()->roles->delete === 1)
                                                    @if(auth()->user()->type === env('ADMIN_USER'))
                                                    <td>
                                                        <a href="{{ url('/admin/status/delete/' . Crypt::encryptString($status->id)) }}" onclick="return confirmEdit()" class="btn btn-danger">
                                                            <i class="fas fa-trash-alt"></i>
                                                        </a>
                                                    </td>
                                                    @else
                                                    <td>
                                                        <a href="{{ url('/support/status/delete/' . Crypt::encryptString($status->id)) }}" onclick="return confirmEdit()" class="btn btn-danger">
                                                            <i class="fas fa-trash-alt"></i>
                                                        </a>
                                                    </td>
                                                    @endif
                                                    @endif
                                                    @endif
                                                </tr>
                                                @endforeach
                                                @endforeach

                                            </tbody>
                                        </table>
                                    </div> <!-- table-responsive -->

                                </div> <!-- card myData -->
                            </div> <!-- col-12 -->
                        </div> <!-- row -->
                    </div> <!-- container-fluid -->
                </div> <!-- card-body -->
            </div> <!-- card -->
        </div> <!-- col-12 -->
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


<div class="modal fade" id="NoticModel" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editModalLabel">اضافة ملاحظة</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="addClientNoticeFrom">
                <div class="modal-body">
                    <div id="editAlertStatusBox" class="alert d-none" role="alert"></div>

                    <input type="hidden" value="{{ $client->id }}" id="client_id" name="id" required>

                    <div class="form-group">
                        <label for="note">الملاحظات</label>
                        <textarea class="form-control" id="notey" name="note" rows="3" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">اغلاق</button>
                    <button type="submit" class="btn btn-primary">حفظ</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Note Modal -->

<div class="modal fade" id="editNoteModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editNoteModalLabel">تعديل الملاحظة</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="addClientNoticeFrom">
                <div class="modal-body">
                <div id="editAlertStatusBox" class="alert d-none" role="alert"></div>
                    <input type="hidden" id="problemId">

                    <div class="mb-3">
                        <label for="moduleInput" class="form-label">الملاحظة</label>
                        <textarea class="form-control" id="moduleInput" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">اغلاق</button>
                    <button type="button" class="btn btn-primary" onclick="saveNote()">حفظ التغييرات</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function editNote(problemId, moduleText) {
        // Set values inside the modal
        document.getElementById("problemId").value = problemId;
        document.getElementById("moduleInput").value = moduleText;

        // Show the modal
        var modal = new bootstrap.Modal(document.getElementById("editNoteModal"));
        modal.show();
    }
    function saveNote() {
    let problemId = document.getElementById("problemId").value;
    let updatedNote = document.getElementById("moduleInput").value;

    $.ajax({
        url: updateNote, // Ensure route is correct
        type: "POST",
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content")
        },
        data: {
            id: problemId,
            note: updatedNote
        },
        success: function(response) {
            setTimeout(function () {
                $('#editNoteModal').modal('hide'); // Hide modal
            }, 1000); // Adjust delay as necessary

       

            // Reload data without full page refresh
            $('.myData').load(location.href + ' .myData');
        },
        error: function(xhr) {

            $('#editAlertStatusBox')
                .removeClass('d-none alert-success') // Remove hidden and success classes
                .addClass('alert-danger d-block') // Add danger and block classes
                .html('حدث خطأ: ' + (xhr.responseJSON ? xhr.responseJSON.message : "خطأ غير معروف"));
        }
    });
}
</script>







<script>
    var updateStatus = "{{ auth()->user()->type === env('ADMIN_USER') ? '/admin/update/status/visit' : '/support/update/status/visit' }}";
    var addNewStatus = "{{ auth()->user()->type === env('ADMIN_USER') ? '/admin/save/visit/status' : '/support/save/visit/status' }}";
    var addNote = "{{ auth()->user()->type === env('ADMIN_USER') ? '/admin/save/client/note' : '/support/save/client/note' }}";
    var updateNote = "{{ auth()->user()->type === env('ADMIN_USER') ? '/admin/update/client/note' : '/support/update/client/note' }}";
</script>

<script src="{{ asset('CustomeJs/clientsReportes.js') }}"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        setTimeout(function() {
            let table = document.querySelector(".table-responsive tbody tr:last-child");
            if (table) {
                table.scrollIntoView({
                    behavior: "smooth",
                    block: "end"
                });
            }
        }, 500); // Delayed execution to ensure content is fully loaded
    });
</script>


<script>
    document.addEventListener("DOMContentLoaded", function() {
        var table = document.querySelector("table"); // Get the table

        // Load column visibility settings from localStorage
        if (localStorage.getItem("columnVisibility")) {
            var visibilitySettings = JSON.parse(localStorage.getItem("columnVisibility"));
            document.querySelectorAll(".column-toggle").forEach(checkbox => {
                let columnIndex = parseInt(checkbox.getAttribute("data-column"));
                let isVisible = visibilitySettings[columnIndex] ?? true;
                checkbox.checked = isVisible;
                toggleColumn(columnIndex, isVisible);
            });
        }

        // Function to show/hide columns, accounting for colspan
        function toggleColumn(index, show) {
            document.querySelectorAll("table tr").forEach(row => {
                let actualIndex = 0; // Track the real column index
                let cells = Array.from(row.children);

                for (let cell of cells) {
                    let cellColspan = cell.colSpan || 1;

                    if (actualIndex === index) {
                        cell.style.display = show ? "" : "none";
                    }

                    actualIndex += cellColspan; // Move to the next logical column index
                }
            });
        }

        // Listen for checkbox changes
        document.querySelectorAll(".column-toggle").forEach((checkbox) => {
            checkbox.addEventListener("change", function() {
                let columnIndex = parseInt(this.getAttribute("data-column"));
                let isChecked = this.checked;
                toggleColumn(columnIndex, isChecked);

                // Save to localStorage
                let visibilitySettings = JSON.parse(localStorage.getItem("columnVisibility")) || {};
                visibilitySettings[columnIndex] = isChecked;
                localStorage.setItem("columnVisibility", JSON.stringify(visibilitySettings));
            });
        });
    });
    document.addEventListener("DOMContentLoaded", function() {
        var table = document.querySelector("table"); // Get the table

        // Load column visibility settings from localStorage
        if (localStorage.getItem("columnVisibility")) {
            var visibilitySettings = JSON.parse(localStorage.getItem("columnVisibility"));
            document.querySelectorAll(".column-toggle").forEach(checkbox => {
                let columnIndex = parseInt(checkbox.getAttribute("data-column"));
                let isVisible = visibilitySettings[columnIndex] ?? true;
                checkbox.checked = isVisible;
                toggleColumn(columnIndex, isVisible);
            });
        }

        // Function to show/hide columns, accounting for colspan
        function toggleColumn(index, show) {
            document.querySelectorAll("table tr").forEach(row => {
                let actualIndex = 0; // Track the real column index
                let cells = Array.from(row.children);

                for (let cell of cells) {
                    let cellColspan = cell.colSpan || 1;

                    if (actualIndex === index) {
                        cell.style.display = show ? "" : "none";
                    }

                    actualIndex += cellColspan; // Move to the next logical column index
                }
            });
        }

        // Listen for checkbox changes
        document.querySelectorAll(".column-toggle").forEach((checkbox) => {
            checkbox.addEventListener("change", function() {
                let columnIndex = parseInt(this.getAttribute("data-column"));
                let isChecked = this.checked;
                toggleColumn(columnIndex, isChecked);

                // Save to localStorage
                let visibilitySettings = JSON.parse(localStorage.getItem("columnVisibility")) || {};
                visibilitySettings[columnIndex] = isChecked;
                localStorage.setItem("columnVisibility", JSON.stringify(visibilitySettings));
            });
        });

        // Function to filter data based on date range
        window.filterData = function() {
            let fromDate = document.getElementById("from_date").value;
            let toDate = document.getElementById("to_date").value;

            document.querySelectorAll("table tbody tr").forEach(row => {
                let dateCells = row.querySelectorAll("td:nth-child(6), td:nth-child(7)"); // Adjust column index if necessary
                let rowVisible = false;

                dateCells.forEach(cell => {
                    let cellDate = cell.innerText.trim();
                    if (cellDate && isDateInRange(cellDate, fromDate, toDate)) {
                        rowVisible = true;
                    }
                });

                row.style.display = rowVisible ? "" : "none";
            });
        };

        // Function to check if a date is in range
        function isDateInRange(cellDate, fromDate, toDate) {
            let dateObj = new Date(cellDate);
            let fromObj = fromDate ? new Date(fromDate) : null;
            let toObj = toDate ? new Date(toDate) : null;

            if (fromObj && dateObj < fromObj) return false;
            if (toObj && dateObj > toObj) return false;

            return true;
        }

        // Function to reset filters and show all rows
        window.showAllData = function() {
            document.getElementById("from_date").value = "";
            document.getElementById("to_date").value = "";

            document.querySelectorAll("table tbody tr").forEach(row => {
                row.style.display = "";
            });
        };
    });
</script>

@endsection