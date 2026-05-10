@extends('Layouts.AdminLayout')
@section('layout')

<div class="page-breadcrumb">
    <div class="row">
        <div class="col-5 align-self-center">
            <h4 class="page-title">بيانات الموظفين</h4>
        </div>
        <div class="col-7 align-self-center">
            <div class="d-flex align-items-center justify-content-end">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.dashboard') }}">الرئيسية</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">بيانات الموظفين</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <div class="container-fluid">

        <div class="row">
            <!-- Column -->
            <div class="col-lg-4 col-xlg-3 col-md-5">
                <div class="card">
                    <div class="card-body">
                        <center class="m-t-30"> <img src="https://cdn-icons-png.flaticon.com/512/9187/9187604.png" class="rounded-circle" width="150" />
                            <h4 class="card-title m-t-10" style="color: black;">{{$data->name}}</h4>
                            <h6 class="card-subtitle" style="color: black;">{{$data->job_title}}</h6>
                        </center>
                    </div>
                    <div>
                        <hr>
                    </div>
                    <div class="card-body" style="color: black;"> <strong class="text-muted" style="color: black !important;"> المستخدم </strong>
                        <h6>{{ $data->user->name ?? 'الموظف غير مربوط بمستخدم' }}</h6> <strong class="text-muted p-t-30 db" style="color: black !important;">التليفون1</strong>
                        <h6>{{ $data->phone1 }}</h6> <strong class="text-muted p-t-30 db" style="color: black !important;">العنوان</strong>
                        <h6>{{ $data->address1 }}</h6>
                        <a href="{{ url('/admin/edite/employes/' . Crypt::encryptString($data->id)) }}" class="btn btn-warning m-2">تعديل <i class="fas fa-edit"></i> </a>
                        <a href="{{ url('/admin/delete/employes/' . Crypt::encryptString($data->id)) }}" onclick="return confirmEdit()" class="btn btn-danger m-2">حذف <i class="fas fa-trash-alt"></i></a>
                    </div>
                </div>
            </div>
            <!-- Column -->
            <!-- Column -->
            <div class="col-lg-8 col-xlg-9 col-md-7">
                <div class="card">
                    <!-- Tabs -->
                    <ul class="nav nav-pills custom-pills" id="pills-tab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="pills-timeline-tab" data-toggle="pill" href="#employeeData" role="tab" aria-controls="pills-timeline" aria-selected="true">بيانات الموظف</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="pills-profile-tab" data-toggle="pill" href="#attendeThisMonth" role="tab" aria-controls="pills-profile" aria-selected="false">الحضور و الانصراف </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="pills-setting-tab" data-toggle="pill" href="#advances" role="tab" aria-controls="pills-setting" aria-selected="false">السلف</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="pills-setting-tab" data-toggle="pill" href="#payRoll" role="tab" aria-controls="pills-setting" aria-selected="false">سداد الراتب </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="pills-setting-tab" data-toggle="pill" href="#payRollReport" role="tab" aria-controls="pills-setting" aria-selected="false">تقارير الرواتب</a>
                        </li>
                    </ul>
                    <!-- Tabs -->
                    <div class="tab-content" id="pills-tabContent">
                        <div class="tab-pane fade show active" id="employeeData" role="tabpanel" aria-labelledby="pills-timeline-tab" style="color: black;">
                            <div class="card-body">
                                <h3 class="card-title pb-2" style="color: black;text-decoration: underline;">بيانات الموظف</h3>
                                <div class="row">
                                    <div class="col-md-3"><strong>الاسم:</strong> {{ $data->name ?? '---' }}</div>
                                    <div class="col-md-3"><strong>رقم الهاتف 1:</strong> {{ $data->phone1 ?? '---' }}</div>
                                    <div class="col-md-3"><strong>رقم الهاتف 2:</strong> {{ $data->phone2 ?? '---' }}</div>
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-md-3"><strong>رقم الهاتف 3:</strong> {{ $data->phone3 ?? '---' }}</div>
                                    <div class="col-md-3"><strong>البريد الإلكتروني:</strong> {{ $data->email ?? '---' }}</div>
                                    <div class="col-md-3"><strong>العنوان 1:</strong> {{ $data->address1 ?? '---' }}</div>

                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-md-3"><strong>العنوان 2:</strong> {{ $data->address2 ?? '---' }}</div>
                                    <div class="col-md-3"><strong>العنوان 3:</strong> {{ $data->address3 ?? '---' }}</div>
                                    <div class="col-md-3"><strong>الدولة:</strong> {{ $data->country ?? '---' }}</div>

                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-md-3"><strong>المدينة:</strong> {{ $data->city ?? '---' }}</div>
                                    <div class="col-md-3"><strong>العمر:</strong> {{ $data->age ?? '---' }}</div>
                                    <div class="col-md-3"><strong>الجنس:</strong> {{ $data->gender === 1 ? 'ذكر' : ($data->gender === 0 ? 'أنثى' : '---') }}</div>
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-md-3"><strong>التخصص:</strong> {{ $data->specialization->name ?? '---' }}</div>
                                    <div class="col-md-3"><strong>الوظيفة:</strong> {{ $data->job_title ?? '---' }}</div>
                                    <div class="col-md-3"><strong>المؤهل:</strong> {{ $data->qualification ?? '---' }}</div>
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-md-4"><strong>الراتب:</strong> {{ $data->salary->salary ?? '---' }}</div>
                                    <div class="col-md-4"><strong>الراتب اليومي:</strong> {{ $data->salary->cost_per_day ?? '---' }}</div>
                                    <div class="col-md-4"><strong>الراتب لكل ساعة:</strong> {{ $data->salary->cost_per_hour ?? '---' }}</div>
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-md-3"><strong>الحالة الاجتماعية:</strong> {{ $data->marital_status === 1 ? 'أعزب' : ($data->marital_status === 0 ? 'متزوج' : '---') }}</div>
                                    <div class="col-md-3">
                                        <strong>المستخدم المرتبط:</strong> {{ $data->user->name ?? '---' }}
                                    </div>
                                </div>
                                <hr>
                                <h4 class="card-title">الملفات</h4>
                                @if(isset($data->files) && $data->files->count() > 0)
                                <ul>
                                    @foreach($data->files as $file)
                                    <li><a href="{{ asset($file->file) }}" target="_blank">{{ $file->name ?? 'ملف غير معرف' }}</a></li>
                                    @endforeach
                                </ul>
                                @else
                                <p>لا توجد ملفات مرفوعة</p>
                                @endif
                            </div>


                        </div>
                        <div class="tab-pane fade" id="attendeThisMonth" role="tabpanel" aria-labelledby="pills-profile-tab">
                            <div class="card-body">
                                <div class="card-body" style="color:black">
                                    <h3 class="card-title">سجل الحضور والانصراف</h3>

                                    <!-- Date Filter Inputs -->
                                    <div class="row">
                                        <div class="col-md-3">
                                            <label for="from_date">من تاريخ</label>
                                            <input type="date" id="from_date" class="form-control">
                                        </div>
                                        <div class="col-md-3">
                                            <label for="to_date">إلى تاريخ</label>
                                            <input type="date" id="to_date" class="form-control">
                                        </div>
                                        <div class="col-md-2 d-flex align-items-end">
                                            <button onclick="filterTable()" class="btn btn-primary">بحث</button>
                                        </div>
                                        <div class="col-md-3 d-flex align-items-end">
                                            <button onclick="resetTable()" class="btn btn-secondary">إعادة تعيين</button>
                                        </div>
                                    </div>

                                    <!-- Attendance Table -->
                                    <table class="table table-bordered mt-3" id="attendanceTable">
                                        <thead>
                                            <tr>
                                                <th>تاريخ الحضور</th>
                                                <th>تاريخ الانصراف</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($attendanceData as $attendance)
                                            <tr>
                                                <td class="attend_datetime">{{ $attendance->attend_datetime }}</td>
                                                <td class="dismissal_datetime">{{ $attendance->dismissal_datetime }}</td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>


                        <div class="tab-pane fade" id="payRoll" role="tabpanel" aria-labelledby="pills-setting-tab">
                            <div class="card-body">
                                <form class="form-horizontal form-material" method="post" action="{{ url('/admin/save/payroll') }}">
                                    @csrf
                                    <div class="form-group row">
                                        <!-- Total Hours Worked -->
                                        <input type="hidden" value="{{ $data->id }}" name="employee_id" required>
                                        <div class="col-md-3">
                                            <label>عدد ساعات العمل</label>
                                            <input type="text" name="totalHoursWorked" id="totalHoursWorked" value="{{ $totalHoursWorked }}" class="form-control form-control-line" readonly>
                                        </div>
                                        <!-- Total Days Attended -->
                                        <div class="col-md-3">
                                            <label>عدد ايام الحضور</label>
                                            <input type="text" name="totalDaysAttended" id="totalDaysAttended" value="{{ $totalDaysAttended }}" class="form-control form-control-line" readonly>
                                        </div>
                                        <div class="col-md-3">
                                            <label>ساعات اضافية</label>
                                            <input type="text" id="" name="extraHour" value="{{ ($totalDaysAttended ) - ( $totalHourWork ) }}" class="form-control form-control-line" readonly>
                                        </div>
                                        <div class="col-md-3">
                                            <label>اجمالي السلف</label>
                                            <input type="number" name="totalAdvance" id="totalAdvance" value="{{ $totalAdvance ?? 0 }}" class="form-control form-control-line" readonly>
                                        </div>
                                    </div>

                                    <!-- Radio Buttons for Calculation Type -->
                                    <div class="form-group row">
                                        <div class="col-md-12">
                                            <label>اختر طريقة الحساب:</label>
                                            <div>
                                                <input type="radio" id="calculateByDay" name="calculationType" value="day" onclick="calculateSalary()">
                                                <label for="calculateByDay">بناءً على الأيام</label>

                                                <input type="radio" id="calculateByHour" name="calculationType" value="hour" onclick="calculateSalary()">
                                                <label for="calculateByHour">بناءً على الساعات</label>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Cost Fields -->
                                    <div class="form-group row">
                                        <div class="col-md-6">
                                            <label>التكلفة لكل يوم</label>
                                            <input type="number" id="costPerDay" name="costPerDay" value="{{ $data->salary->cost_per_day ?? 0 }}" class="form-control form-control-line">
                                        </div>
                                        <div class="col-md-6">
                                            <label>التكلفة لكل ساعة</label>
                                            <input type="number" id="costPerHour" name="costPerHour" value="{{ $data->salary->cost_per_hour ?? 0 }}" class="form-control form-control-line">
                                        </div>
                                    </div>

                                    <!-- Bonus & Discount Inputs -->
                                    <div class="form-group row">
                                        <div class="col-md-6">
                                            <label>عدد ساعات البونص</label>
                                            <input type="number" id="bonusHours" name="bonusHours" value="0" class="form-control form-control-line" oninput="calculateSalary()">
                                        </div>
                                        <div class="col-md-6">
                                            <label>عدد ساعات الخصم</label>
                                            <input type="number" id="discountHours" name="discountHours" value="0" class="form-control form-control-line" oninput="calculateSalary()">
                                        </div>

                                    </div>

                                    <!-- Bonus & Discount Rates -->
                                    <div class="form-group row">
                                        <div class="col-md-6">
                                            <label>معدل البونص لكل ساعة</label>
                                            <input type="number" id="bonusRate" name="bonusRate" value="{{ $payrollSetting->bons_hour ?? 0 }}" class="form-control form-control-line">
                                        </div>
                                        <div class="col-md-6">
                                            <label>معدل الخصم لكل ساعة</label>
                                            <input type="number" name="discountRate" id="discountRate" value="{{ $payrollSetting->descount_hour ?? 0 }}" class="form-control form-control-line">
                                        </div>
                                    </div>


                                    <!-- Total Salary Output -->
                                    <div class="form-group row">
                                        <div class="col-md-6">
                                            <label>الراتب</label>
                                            <input type="number" id="" value="{{ $data->salary->salary ?? 0 }}" class="form-control form-control-line" readonly>
                                        </div>
                                        <div class="col-md-6">
                                            <label>إجمالي المستحق</label>
                                            <input type="text" id="totalSalary" name="totalSalary"
                                                value="{{ ($data->salary->salary ?? 0) - ($totalAdvance ?? 0) }}"
                                                class="form-control form-control-line">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-md-6">
                                            <label>سلف الشهر القادم</label>
                                            <input type="number" id="nextMonthAdvance" name="nextMonthAdvance" value="0" class="form-control form-control-line" readonly>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <div class="col-sm-12">
                                            @if($statusPayroll === 0)
                                            <button class="btn btn-success" type="submit">حفظ</button>
                                            @elseif($statusPayroll === 1)
                                            <button class="btn btn-success" onclick="return canNotAction()" type="submit">حفظ</button>
                                            @endif
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="payRollReport" role="tabpanel" aria-labelledby="pills-setting-tab">
                            <div class="card-body">

                                <!-- ✅ تصفية حسب الشهر -->
                                <div class="mb-3">
                                    <label for="dateFilter">تصفية حسب الشهر:</label>
                                    <input type="month" id="dateFilter" class="form-control" onchange="filterTableByDate()">
                                </div>

                                <!-- ✅ التحكم في إظهار / إخفاء الأعمدة -->
                                <div class="mb-3">
                                    <label>إظهار / إخفاء الأعمدة:</label>
                                    <div class="visibility-controls">
                                        <label><input type="checkbox" class="column-toggle" data-column="0" checked> الموظف</label>
                                        <label><input type="checkbox" class="column-toggle" data-column="1" checked> الشهر</label>
                                        <label><input type="checkbox" class="column-toggle" data-column="2" checked> الراتب</label>
                                        <label><input type="checkbox" class="column-toggle" data-column="3" checked> الراتب النهائي</label>
                                        <label><input type="checkbox" class="column-toggle" data-column="4" checked> الخصم</label>
                                        <label><input type="checkbox" class="column-toggle" data-column="5" checked> المكافآت</label>
                                        <label><input type="checkbox" class="column-toggle" data-column="6" checked> ساعات العمل</label>
                                        <label><input type="checkbox" class="column-toggle" data-column="7" checked> ساعات العمل الإضافية</label>
                                        <label><input type="checkbox" class="column-toggle" data-column="8" checked> أيام الغياب</label>
                                        <label><input type="checkbox" class="column-toggle" data-column="9" checked> أيام الحضور</label>
                                        <label><input type="checkbox" class="column-toggle" data-column="10" checked> ساعات الخصم</label>
                                        <label><input type="checkbox" class="column-toggle" data-column="11" checked> ساعات المكافأة</label>
                                        <label><input type="checkbox" class="column-toggle" data-column="12" checked> السلف</label>
                                        <label><input type="checkbox" class="column-toggle" data-column="13" checked> تعديل</label>
                                    </div>
                                </div>

                                <div class="table-responsive">
                                    <table id="zero_config" class="table table-striped table-bordered tab_data" style="font-weight: bold;">
                                        <thead>
                                            <tr style="color: black;">
                                                <th>الموظف</th>
                                                <th>الشهر</th>
                                                <th>الراتب</th>
                                                <th>الراتب النهائي</th>
                                                <th>الخصم</th>
                                                <th>المكافآت</th>
                                                <th>ساعات العمل</th>
                                                <th>ساعات العمل الإضافية</th>
                                                <th>أيام الغياب</th>
                                                <th>أيام الحضور</th>
                                                <th>ساعات الخصم</th>
                                                <th>ساعات المكافأة</th>
                                                <th>السلف</th>
                                                @if(auth()->user()->roles && auth()->user()->roles->delete === 1)
                                                <th>حذف</th>
                                                @endif
                                            </tr>
                                        </thead>
                                        <tbody style="color: black;">
                                            @foreach($payroll as $item)
                                            <tr>
                                                <td>{{ $item->employee->name }}</td>
                                                <td>{{ $item->month }}</td>
                                                <td>{{ $item->salary }}</td>
                                                <td>{{ $item->final_salary }}</td>
                                                <td>{{ $item->discount }}</td>
                                                <td>{{ $item->bons }}</td>
                                                <td>{{ $item->hours_work }}</td>
                                                <td>{{ $item->extra_work_hours }}</td>
                                                <td>{{ $item->absence_days }}</td>
                                                <td>{{ $item->attend_days }}</td>
                                                <td>{{ $item->discount_hours }}</td>
                                                <td>{{ $item->bons_hours }}</td>
                                                <td>{{ $item->advance }}</td>
                                                @if(auth()->user()->roles && auth()->user()->roles->delete === 1)
                                                <td>
                                                <a href="{{url('/admin/delete/payroll/' . Crypt::encryptString($item->id))}}"
                                                        onclick="confirmDelete()"
                                                        class="btn btn-danger"
                                                        style="font-weight: bold; color: white;">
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

                        <script>
                            document.addEventListener("DOMContentLoaded", function() {
                                loadColumnVisibility();

                                // ✅ التحكم في عرض وإخفاء الأعمدة
                                document.querySelectorAll(".column-toggle").forEach(checkbox => {
                                    checkbox.addEventListener("change", function() {
                                        let columnIndex = parseInt(this.getAttribute("data-column"));
                                        let isChecked = this.checked;

                                        document.querySelectorAll(`#zero_config tr`).forEach(row => {
                                            let cells = row.getElementsByTagName("td");
                                            let headers = row.getElementsByTagName("th");
                                            if (cells.length > columnIndex) {
                                                cells[columnIndex].style.display = isChecked ? "" : "none";
                                            }
                                            if (headers.length > columnIndex) {
                                                headers[columnIndex].style.display = isChecked ? "" : "none";
                                            }
                                        });

                                        saveColumnVisibility();
                                    });
                                });
                            });

                            // ✅ حفظ حالة الأعمدة في التخزين المؤقت
                            function saveColumnVisibility() {
                                let columnVisibility = {};
                                document.querySelectorAll(".column-toggle").forEach(checkbox => {
                                    columnVisibility[checkbox.getAttribute("data-column")] = checkbox.checked;
                                });
                                localStorage.setItem("columnVisibility", JSON.stringify(columnVisibility));
                            }

                            // ✅ استرجاع حالة الأعمدة عند تحميل الصفحة
                            function loadColumnVisibility() {
                                let columnVisibility = JSON.parse(localStorage.getItem("columnVisibility")) || {};

                                document.querySelectorAll(".column-toggle").forEach(checkbox => {
                                    let columnIndex = parseInt(checkbox.getAttribute("data-column"));
                                    let isChecked = columnVisibility[checkbox.getAttribute("data-column")] !== false; // افتراضي يكون مرئي

                                    checkbox.checked = isChecked;

                                    document.querySelectorAll(`#zero_config tr`).forEach(row => {
                                        let cells = row.getElementsByTagName("td");
                                        let headers = row.getElementsByTagName("th");
                                        if (cells.length > columnIndex) {
                                            cells[columnIndex].style.display = isChecked ? "" : "none";
                                        }
                                        if (headers.length > columnIndex) {
                                            headers[columnIndex].style.display = isChecked ? "" : "none";
                                        }
                                    });
                                });
                            }

                            // ✅ تصفية الجدول حسب الشهر المحدد
                            function filterTableByDate() {
                                let selectedMonth = document.getElementById("dateFilter").value;
                                let rows = document.querySelectorAll("#zero_config tbody tr");

                                rows.forEach(row => {
                                    let monthCell = row.cells[1]; // العمود الثاني يحتوي على الشهر
                                    if (monthCell) {
                                        let rowMonth = monthCell.innerText.trim();
                                        row.style.display = (selectedMonth === "" || rowMonth.startsWith(selectedMonth)) ? "" : "none";
                                    }
                                });
                            }
                        </script>

                        <div class="tab-pane fade" id="advances" role="tabpanel" aria-labelledby="pills-setting-tab">
                            <div class="card-body">
                                <div class="table-responsive">
                                    <a href="#" onclick="openAddModal()" class="btn btn-success m-2">اضافة عملية</a>
                                    <table id="zero_config" class="table table-striped table-bordered tab_data2" style="font-weight: bold;">
                                        <thead>
                                            <tr style="color: black;">
                                                <th>قيمة السلفة</th>
                                                <th> التاريخ </th>
                                                <th> ملاحظة </th>
                                                @if(auth()->user()->roles && auth()->user()->roles->edite === 1)
                                                <th>تعديل</th>
                                                @endif
                                                @if(auth()->user()->roles && auth()->user()->roles->delete === 1)
                                                <th>حذف</th>
                                                @endif
                                            </tr>
                                        </thead>
                                        <tbody style="color: black;">
                                            @foreach($advance as $item)
                                            <tr>
                                                <td>{{ $item->advance ?? '' }}</td>
                                                <td>{{ $item->created_at->format('Y/m/d') ?? '' }}</td>
                                                <td>{{ $item->note ?? '' }}</td>
                                                @if(auth()->user()->roles && auth()->user()->roles->edite === 1)
                                                @if($item->status === 0)
                                                <td>
                                                    <a href="#"
                                                        class="btn btn-warning"
                                                        style="font-weight: bold; color: white;"
                                                        onclick="openEditModal({{ $item->id }}, '{{ $item->advance }}', '{{ $item->note }}')">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                </td>
                                                @else
                                                <td>
                                                    <a href="#"
                                                        class="btn btn-warning disabled"
                                                        style="font-weight: bold; color: white;">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                </td>
                                                @endif
                                                @endif
                                                @if(auth()->user()->roles && auth()->user()->roles->delete === 1)
                                                @if($item->status === 0)
                                                <td>
                                                    <a href="{{url('/admin/advance/delete/' . Crypt::encryptString($item->id))}}"
                                                        onclick="confirmDelete()"
                                                        class="btn btn-danger"
                                                        style="font-weight: bold; color: white;">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </a>
                                                </td>
                                                @else
                                                <td> <a href="#"
                                                        class="btn btn-danger disabled"
                                                        style="font-weight: bold; color: white;">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </a>
                                                </td>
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
            <!-- Column -->
        </div>

    </div>


</div>
<!-- add new data model -->
<div class="modal fade" id="addModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editModalLabel">اضافة عملية </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="editAlertBox" class="alert d-none" role="alert"></div> <!-- Alert Box for editing -->
                <form id="editForm">
                    <input type="hidden" id="employee_id" name="employee_id" value="{{ $data->id }}">
                    <div class="form-group">
                        <label for="editInputField"> القيمة :</label>
                        <input type="number" class="form-control" id="advance" name="advance" required>
                    </div>
                    <div class="form-group">
                        <label for="editInputField"> ملاحظة :</label>
                        <textarea name="note" id="note" class="form-control"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">اغلاق</button>
                <button type="button" class="btn btn-primary" onclick="submitAddForm()">تعديل</button>
            </div>
        </div>
    </div>
</div>
<!-- update new data model -->
<div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editModalLabel">تعديل البيانات</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="editAlertBox2" class="alert d-none" role="alert"></div> <!-- Alert Box for editing -->
                <form id="editForm">
                    <input type="hidden" id="Up_editId" name="employee_id" value="{{ $data->id }}">
                    <div class="form-group">
                        <label for="editInputField"> القيمة :</label>
                        <input type="number" class="form-control" id="Up_advance" name="advance" required>
                    </div>
                    <div class="form-group">
                        <label for="editInputField"> ملاحظة :</label>
                        <textarea name="note" id="Up_note" class="form-control"></textarea>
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
    function filterTable() {
        let fromDate = document.getElementById("from_date").value;
        let toDate = document.getElementById("to_date").value;
        let rows = document.querySelectorAll("#attendanceTable tbody tr");

        rows.forEach(row => {
            let attendDate = row.querySelector(".attend_datetime").textContent.split(" ")[0]; // Extract date only

            if ((fromDate && attendDate < fromDate) || (toDate && attendDate > toDate)) {
                row.style.display = "none";
            } else {
                row.style.display = "";
            }
        });
    }

    function resetTable() {
        document.getElementById("from_date").value = "";
        document.getElementById("to_date").value = "";
        let rows = document.querySelectorAll("#attendanceTable tbody tr");

        rows.forEach(row => {
            row.style.display = "";
        });
    }
</script>
<script>
    function openAddModal() {

        // Clear previous alerts
        $('#editAlertBox').removeClass('alert-success alert-danger d-block').addClass('d-none');
        // Open the modal
        $('#addModal').modal('show');
    }

    function submitAddForm() {
        // Get the input values
        var advance = $('#advance').val();
        var note = $('#note').val();
        var employee_id = $('#employee_id').val();

        // Clear previous alerts
        $('#editAlertBox').removeClass('alert-success alert-danger d-block').addClass('d-none');

        // Send data using AJAX
        $.ajax({
            url: '/admin/add/employee/advance',
            type: 'POST',
            data: {
                advance: advance,
                note: note,
                employee_id: employee_id,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                $('#editAlertBox').removeClass('d-none alert-danger').addClass('alert-success d-block');
                $('#editAlertBox').html('تم تعديل البيانات بنجاح');
                $('.tab_data2').load(location.href + ' .tab_data2');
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
<script>
    function openEditModal(id, advance, note) {
        // Populate modal fields
        $('#Up_editId').val(id);
        $('#Up_advance').val(advance);
        $('#Up_note').val(note);


        // Clear previous alerts
        $('#editAlertBox2').removeClass('alert-success alert-danger d-block').addClass('d-none');

        // Open the modal
        $('#editModal').modal('show');
    }

    function submitEditForm() {
        // Get the input values
        var Up_id = $('#Up_editId').val();
        var Up_advance = $('#Up_advance').val();
        var Up_note = $('#Up_note').val();

        // Clear previous alerts
        $('#editAlertBox2').removeClass('alert-success alert-danger d-block').addClass('d-none');

        // Send data using AJAX
        $.ajax({
            url: '/admin/update/employee/advance',
            type: 'POST',
            data: {
                id: Up_id,
                advance: Up_advance,
                note: Up_note,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                $('#editAlertBox2').removeClass('d-none alert-danger').addClass('alert-success d-block');
                $('#editAlertBox2').html('تم تعديل البيانات بنجاح');
                $('.tab_data2').load(location.href + ' .tab_data2');
                // $('#editModal').modal('hide');
            },
            error: function(xhr) {
                // Handle error response
                $('#editAlertBox2').removeClass('d-none alert-success').addClass('alert-danger d-block');
                $('#editAlertBox2').html('حدث خطأ: ' + xhr.responseJSON.message);
            }
        });
    }

    function canNotAction() {
        return confirm('لم يمر علي سداد اخر راتب 28 يوم !');

    }

    function confirmDelete() {
        return confirm('هل تريد حذف العملية؟');

    }
</script>
<script>
    function calculateSalary() {
        let totalDays = parseInt(document.getElementById("totalDaysAttended").value) || 0;
        let totalHours = parseInt(document.getElementById("totalHoursWorked").value) || 0;
        let costPerDay = parseFloat(document.getElementById("costPerDay").value) || 0;
        let costPerHour = parseFloat(document.getElementById("costPerHour").value) || 0;

        let bonusHours = parseInt(document.getElementById("bonusHours").value) || 0;
        let discountHours = parseInt(document.getElementById("discountHours").value) || 0;
        let bonusRate = parseFloat(document.getElementById("bonusRate").value) || 0;
        let discountRate = parseFloat(document.getElementById("discountRate").value) || 0;

        let totalAdvance = parseFloat(document.getElementById("totalAdvance").value) || 0; // Current month's advance
        let nextMonthAdvance = parseFloat(document.getElementById("nextMonthAdvance").value) || 0; // Next month's advance

        let defaultSalary = parseFloat("{{ $data->salary->salary ?? 0 }}"); // Employee's base salary
        let totalSalary = defaultSalary; // Start with default salary

        if (document.getElementById("calculateByDay").checked) {
            totalSalary = totalDays * costPerDay;
        } else if (document.getElementById("calculateByHour").checked) {
            let bonusAmount = bonusHours * bonusRate;
            let discountAmount = discountHours * discountRate;
            totalSalary = (totalHours * costPerHour) + bonusAmount - discountAmount;
        }

        // Subtract advance from salary
        totalSalary -= totalAdvance;

        // Handle negative salary and update next month’s advance
        if (totalSalary < 0) {
            let newAdvance = Math.abs(totalSalary);
            alert("⚠️ الراتب الإجمالي سالب! سيتم ترحيل " + newAdvance.toFixed(2) + " جنيه إلى السلف الجديدة للشهر القادم.");
            document.getElementById("nextMonthAdvance").value = newAdvance.toFixed(2);
            totalSalary = 0; // Prevent showing negative salary
        } else {
            // If salary becomes positive after adjustments, reduce the next month’s advance
            let remainingAdvance = Math.max(nextMonthAdvance - totalSalary, 0);
            document.getElementById("nextMonthAdvance").value = remainingAdvance.toFixed(2);
        }

        document.getElementById("totalSalary").value = totalSalary.toFixed(2);
    }

    // Run default salary calculation on page load
    window.onload = function() {
        calculateSalary();
    };

    // Attach event listeners to all inputs for real-time updates
    document.querySelectorAll("input").forEach(input => {
        input.addEventListener("input", calculateSalary);
    });
</script>
@endsection