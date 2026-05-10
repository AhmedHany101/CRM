@extends('Layouts.SupportLayout')
@section('layout')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title" style="color: black; font-weight: bold;">العمليات النشطة لديك</h4>
                    @if(auth()->user()->roles && auth()->user()->roles->add === 1)
                    <a href="{{ route('support.addVisite') }}" type="button" class="btn btn-success m-3" style="font-weight: bold; color: white;">اضافة عملية</a>
                    @endif
                    <div class="visibility-controls">
                        <label><input type="checkbox" class="column-toggle2" data-column="0" checked> كود العملية</label>
                        <label><input type="checkbox" class="column-toggle2" data-column="1" checked> العميل</label>
                        <label><input type="checkbox" class="column-toggle2" data-column="2" checked> الموظف المسؤل</label>
                        <label><input type="checkbox" class="column-toggle2" data-column="3" checked> البند</label>
                        <label><input type="checkbox" class="column-toggle2" data-column="4" checked> البيان</label>
                        <label><input type="checkbox" class="column-toggle2" data-column="5" checked> ملاحظة</label>
                        <label><input type="checkbox" class="column-toggle2" data-column="6" checked> تاريخ العملية</label>
                        <label><input type="checkbox" class="column-toggle2" data-column="7" checked> تاريخ التسجيل</label>
                        <label><input type="checkbox" class="column-toggle2" data-column="8" checked> الحالة</label>
                        <label><input type="checkbox" class="column-toggle2" data-column="9" checked> اخر تحديث</label>
                        <label><input type="checkbox" class="column-toggle2" data-column="10" checked> عرض التقرير</label>

                        <label><input type="checkbox" class="column-toggle2" data-column="11" checked> أضافة حالة</label>

                        <label><input type="checkbox" class="column-toggle2" data-column="12" checked> تعديل</label>

                        <label><input type="checkbox" class="column-toggle2" data-column="13" checked> حذف</label>
                    </div>
                    <div class="table-responsive">
                        <table id="zero_config" class="table table-striped table-bordered tab_data" style="font-weight: bold;">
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
                            <tbody style="color: black;">
                                @foreach($data as $item)
                                <tr style="background-color: {{$item->client->client_color ?? ''}};">
                                    <td>{{ $item->code ?? '' }}</td>
                                    <td>{{ $item->client->name ?? '' }}</td>
                                    <td>{{ $item->user->name  ?? ''}}</td>
                                    <td>{{ $item->statement->name ?? '' }}</td>
                                    <td>
                                        <span title="{{ $item->module }}" style="cursor: pointer;"> 
                                            {{ Str::limit($item->module, 30, '...') }}
                                        </span>
                                    </td>
                                    <td>
                                        <span title="{{ $item->reason }}" style="cursor: pointer;">
                                            {{ Str::limit($item->reason, 30, '...') }}
                                        </span>
                                    </td>
                                    <script>
                                        $(document).ready(function() {
                                            $('[data-toggle="tooltip"]').tooltip();
                                        });
                                    </script>

                                    <td>{{ $item->start_date ?? ''}}</td>
                                    <td>{{ $item->created_at ? $item->created_at->format('y-m-d') : ''}}</td>
                                    <td><strong>نشطة</strong></td>
                                    <td>{{ $item->updated_at ? $item->updated_at->format('y-m-d') : '' }}</td>
                                    <td>
                                        <a href="{{ url('/support/status/report/' . Crypt::encryptString($item->id)) }}" class="btn btn-success" style="font-weight: bold; color: white;">
                                            <i class="fas fa-copy"></i>
                                        </a>
                                    </td>
                                    @if(auth()->user()->roles && auth()->user()->roles->add === 1)
                                    <td>
                                        <a href="#" class="btn btn-info" style="font-weight: bold; color: white;" onclick="openEditModal({{ $item->id }})">
                                            <i class="fas fa-plus-circle"></i>
                                        </a>
                                    </td>
                                    @endif
                                    @if(auth()->user()->roles && auth()->user()->roles->edite === 1)
                                    <td>
                                        <a href="{{ url('/support/edite/visit/' . Crypt::encryptString($item->id)) }}" class="btn btn-warning" style="font-weight: bold; color: white;">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    </td>
                                    @endif
                                    @if(auth()->user()->roles && auth()->user()->roles->delete === 1)
                                    <td>
                                        <a href="{{ url('/support/delete/visit/' . Crypt::encryptString($item->id)) }}" onclick="return confirmEdit()" class="btn btn-danger" style="font-weight: bold; color: white;">
                                            <i class="fas fa-trash-alt"></i>
                                        </a>
                                    </td>
                                    @endif
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot style="color: black;">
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
@php
    $saveVisitStatusUrl = auth()->user()->type === env('ADMIN_USER') 
        ? '/admin/save/visit/status' 
        : '/support/save/visit/status';
@endphp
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
    $(document).ready(function() {
        // Load column visibility states from local storage
        $('.column-toggle2').each(function() {
            let columnIndex = $(this).data('column');
            let isVisible = localStorage.getItem('columnVisible_' + columnIndex);

            if (isVisible === 'false') {
                $(this).prop('checked', false); // Uncheck if not visible
                $('table tr').find('td:nth-child(' + (columnIndex + 1) + '), th:nth-child(' + (columnIndex + 1) + ')').hide(); // Hide column
            }
        });

        // Toggle column visibility and save state in local storage
        $('.column-toggle2').change(function() {
            let columnIndex = $(this).data('column');
            let isChecked = $(this).is(':checked');

            // Show or hide the column
            $('table tr').find('td:nth-child(' + (columnIndex + 1) + '), th:nth-child(' + (columnIndex + 1) + ')').toggle(isChecked);

            // Save the visibility state in local storage
            localStorage.setItem('columnVisible_' + columnIndex, isChecked);
        });
    });
</script>
@endsection