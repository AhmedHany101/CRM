@extends('Layouts.AdminLayout')

@section('layout')

<main id="main" class="main">
<section class="section">
        @if(session('errorMesg2'))
        <div class="alerterr alert-danger" style="text-align: right;" id="errorAlert">
            <ul style="text-align: right;">
                @foreach(session('errorMesg2') as $error)
                <li style="text-align: right;">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body table-responsive">
                        <h2 class="card-title" style="direction: rtl;">سجل تسجيلات الدخول</h2>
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
                        <!-- Table with stripped rows -->
                        <table class="table datatable responsive" id="loginLogsTable">
                            <thead>
                                <tr>
                                    <th scope="col">وقت تسجيل الدخول</th>
                                    <th scope="col">المتصفح</th>
                                    <th scope="col">IP</th>
                                    <th scope="col">البريد الالكتروني </th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($logs as $item)
                                <tr>
                                    <td class="log-date">{{$item->login_time}}</td>
                                    <td>{{$item->login_agent}}</td>
                                    <td>{{$item->login_ip}}</td>
                                    <td>{{$item->user->username ?? ''}}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <!-- End Table with stripped rows -->
                    </div>
                </div>

            </div>
        </div>
    </section>
</main>

<script>
    document.getElementById('filterButton').addEventListener('click', function() {
        const startDate = new Date(document.getElementById('startDate').value);
        const endDate = new Date(document.getElementById('endDate').value);

        document.querySelectorAll('#loginLogsTable tbody tr').forEach(row => {
            const logDate = new Date(row.querySelector('.log-date').textContent);

            if (logDate >= startDate && logDate <= endDate) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
</script>

@endsection
