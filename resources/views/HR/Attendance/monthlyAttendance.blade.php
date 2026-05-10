@extends('Layouts.AdminLayout')

@section('layout')
<div class="page-breadcrumb">
    <div class="row">
        <div class="col-5 align-self-center">
            <h4 class="page-title">الحضور و الانصراف</h4>
        </div>
        <div class="col-7 align-self-center">
            <div class="d-flex align-items-center justify-content-end">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{route('admin.dashboard')}}">الرئيسية</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page"> الحضور و الانصراف الشهري </li>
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
                    <h4 class="card-title" style="color: black; font-weight: bold;">الحضور و الانصراف الشهري</h4>

                    <!-- 🔍 Date Filter Inputs -->
                    <div class="row">
                        <div class="col-md-4">
                            <label>من</label>
                            <input type="date" class="form-control" id="from_date">
                        </div>
                        <div class="col-md-4">
                            <label>إلى</label>
                            <input type="date" class="form-control" id="to_date">
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <button class="btn btn-primary me-2" onclick="filterAttendance()">تصفية</button>
                            <button class="btn btn-secondary mr-2" onclick="resetFilter()">إعادة تعيين</button>
                        </div>
                    </div>
                    <br>

                    <div class="table-responsive">
                        <table id="attendance_table" class="table table-striped table-bordered tab_data" style="font-weight: bold;">
                            <thead style="color: black; font-weight: bolder;">
                                <tr>
                                    <th>الموظف</th>
                                    <th>تاريخ ووقت الحضور</th>
                                    <th>تاريخ ووقت الانصراف</th>
                                    <th>عدد ساعات العمل</th>
                                </tr>
                            </thead>
                            <tbody id="attendance_body" style="color: black; font-weight: bold;">
                                @foreach($attendanceData as $record)
                                <tr>
                                    <td>{{ $record->employee_name }}</td>

                                    <!-- Date & Time Columns with Class for Filtering -->
                                    <td class="attendance-date">{{ \Carbon\Carbon::parse($record->attend_datetime)->format('Y-m-d H:i') }}</td>
                                    <td class="attendance-date">{{ \Carbon\Carbon::parse($record->dismissal_datetime)->format('Y-m-d H:i') }}</td>

                                    <!-- Calculate Work Hours -->
                                    <td>
                                        @php
                                        $attend = \Carbon\Carbon::parse($record->attend_datetime);
                                        $dismissal = \Carbon\Carbon::parse($record->dismissal_datetime);
                                        $diff = $attend->diff($dismissal);
                                        @endphp
                                        {{ $diff->h > 0 ? $diff->h . ' ساعة ' : '' }}
                                        {{ $diff->i > 0 ? $diff->i . ' دقيقة ' : '' }}
                                        {{ $diff->s > 0 ? $diff->s . ' ثانية ' : '' }}
                                    </td>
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

<!-- JavaScript for Filtering -->
<script>
    function filterAttendance() {
        let fromDate = document.getElementById("from_date").value;
        let toDate = document.getElementById("to_date").value;
        let rows = document.querySelectorAll("#attendance_body tr");

        rows.forEach(row => {
            let dateCell = row.querySelector(".attendance-date");
            let recordDate = new Date(dateCell.textContent.trim().split(" ")[0]); // Extract only the date part

            let showRow = true;

            if (fromDate && recordDate < new Date(fromDate)) {
                showRow = false;
            }
            if (toDate && recordDate > new Date(toDate)) {
                showRow = false;
            }

            row.style.display = showRow ? "" : "none";
        });
    }

    function resetFilter() {
        document.getElementById("from_date").value = "";
        document.getElementById("to_date").value = "";

        let rows = document.querySelectorAll("#attendance_body tr");
        rows.forEach(row => {
            row.style.display = "";
        });
    }
</script>

@endsection
