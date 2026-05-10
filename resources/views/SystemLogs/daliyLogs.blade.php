@extends('Layouts.AdminLayout')

@section('layout')
<main id="main" class="main">

    <div class="pagetitle" style="direction: rtl;">
        <h1>الاعضاء</h1>
    </div>

    <section class="section">
        <div class="row">
            <div class="col-lg-12">

                <div class="card">
                    <div class="card-body" dir="rtl" lang="ar">
                        <h5 class="card-title"></h5>
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label for="startDate">من تاريخ:</label>
                                <input type="date" id="startDate" class="form-control">
                            </div>
                            <div class="col-md-4">
                                <label for="endDate">إلى تاريخ:</label>
                                <input type="date" id="endDate" class="form-control">
                            </div>
                            <div class="col-md-4">
                                <label>&nbsp;</label>
                                <button id="filterButton" class="btn btn-primary form-control">تصفية</button>
                            </div>
                        </div>

                        <table class="table datatable" id="logsTable">
                            <thead>
                                <tr>
                                    <th>المستهدف</th>
                                    <th>اسم المستخدم</th>
                                    <th>النوع</th>
                                    <th>البيانات قبل التعديل</th>
                                    <th>البيانات بعد التعديل</th>
                                    <th>التاريخ</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($logs as $log)
                                <tr>
                                    <td>{{ $log->entity_type }}</td>
                                    <td>{{ $log->user->name }}</td>
                                    <td>{{ $log->activity_type }}</td>
                                    <td>
                                        <button class="btn btn-info view-data" data-bs-toggle="modal" data-bs-target="#viewModal"
                                            data-before="{{ json_encode($log->data_before) }}" data-after="null">عرض</button>
                                    </td>
                                    <td>
                                        <button class="btn btn-info view-data" data-bs-toggle="modal" data-bs-target="#viewModal"
                                            data-before="null" data-after="{{ json_encode($log->data_after) }}">عرض</button>
                                    </td>
                                    <td class="log-date">{{ $log->created_at->format('Y-m-d') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>

                    </div>
                </div>
            </div>
        </div>
    </section>

</main>

<!-- Modal -->
<div class="modal fade" id="viewModal" tabindex="-1" aria-labelledby="viewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">تفاصيل البيانات</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h6>البيانات قبل التعديل:</h6>
                <pre id="dataBefore"></pre>
                <h6>البيانات بعد التعديل:</h6>
                <pre id="dataAfter"></pre>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript -->
<script>
    // Open Modal and Show Data
    document.querySelectorAll('.view-data').forEach(button => {
        button.addEventListener('click', function() {
            const dataBefore = this.dataset.before;
            const dataAfter = this.dataset.after;

            document.getElementById('dataBefore').textContent = formatJson(dataBefore);
            document.getElementById('dataAfter').textContent = formatJson(dataAfter);
        });
    });

    function formatJson(jsonString) {
        if (!jsonString || jsonString === 'null') return 'لا توجد بيانات';
        try {
            const json = JSON.parse(jsonString);
            return JSON.stringify(json, null, 2);
        } catch (e) {
            return 'خطأ في البيانات';
        }
    }

    // Date Filter
    document.getElementById('filterButton').addEventListener('click', function() {
        const startDate = new Date(document.getElementById('startDate').value);
        const endDate = new Date(document.getElementById('endDate').value);

        document.querySelectorAll('.datatable tbody tr').forEach(row => {
            const dateCell = row.querySelector('.log-date');
            const logDate = new Date(dateCell.textContent);

            if (logDate >= startDate && logDate <= endDate) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
</script>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@endsection
