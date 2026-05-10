@extends('Layouts.AdminLayout')

@section('layout')


<main id="main" class="main">

    <div class="pagetitle" style="direction: rtl;">
        <h1>الاخطاء</h1>
    </div><!-- End Page Title -->

    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body table-responsive" dir="rtl" lang="ar">
                        <h5 class="card-title"></h5>
                        <table class="table table-bordered datatable">
                            <thead>
                                <tr>
                                    <th>رسالة الخطاء</th>
                                    <th>تتبع الخطاء</th>
                                    <th>التاريخ</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($logs as $log)
                                <tr>
                                    <td>{{ $log->message }}</td>
                                    <td>
                                        <div class="stack-trace-container">
                                            <pre class="stack-trace-preview">{{ Str::limit($log->stack_trace, 100) }}</pre>
                                            <button class="btn btn-link show-more" data-full-text="{{ addslashes($log->stack_trace) }}">عرض المزيد</button>
                                        </div>
                                    </td>
                                    <td>{{ $log->created_at }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <!-- Modal for showing full stack trace -->
                        <div class="modal fade" id="stackTraceModal" tabindex="-1" aria-labelledby="stackTraceModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="stackTraceModalLabel">تتبع الخطاء الكامل</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <pre id="fullStackTrace"></pre>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                document.querySelectorAll('.show-more').forEach(button => {
                                    button.addEventListener('click', function() {
                                        const fullText = this.getAttribute('data-full-text');
                                        document.getElementById('fullStackTrace').textContent = fullText;
                                        const modal = new bootstrap.Modal(document.getElementById('stackTraceModal'));
                                        modal.show();
                                    });
                                });
                            });
                        </script>
                    </div>
                </div>
            </div>
        </div>
    </section>

</main>

@endsection