@php
$layout = auth()->user()->type === env('SUPPORT_USER') ? 'Layouts.SupportLayout' : 'Layouts.AdminLayout';
@endphp

@extends($layout)

@section('layout')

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
                            <a href="{{ route('admin.dashboard') }}">الرئيسية</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">ادارة الموظفين</li>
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
                    <h4 class="card-title" style="color: black; font-weight: bold;">الموظفين</h4>
                    @if(auth()->user()->roles && auth()->user()->roles->add === 1)
                    <a href="{{ route('addEmployee') }}" type="button" class="btn btn-success m-3" style="font-weight: bold; color: white;">اضافة الموظفين</a>

                    @endif



                    <div class="table-responsive" style="overflow-x: auto;">
                        <table id="zero_config" class="table table-striped table-bordered">
                            <thead style="position: sticky; top: 0; background-color: #fff; z-index: 10;">

                                <tr style="color: black;white-space: nowrap;">
                                    <th>الاسم</th>
                                    <th>التخصص</th>
                                    <th>الوظيفة </th>
                                    <th>رقم التليفون1</th>
                                    <th>عرض</th>
                                    @if(auth()->user()->roles && auth()->user()->roles->edite === 1)
                                    <th>تعديل</th>
                                    @endif
                                    @if(auth()->user()->roles && auth()->user()->roles->delete === 1)
                                    <th>حذف</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody style="color: black;white-space: nowrap;" id="clients-data">

                                @foreach($data as $item)
                                <tr class="clickable-row" data-client-id="{{ Crypt::encryptString($item->id) }}">
                                    <td>{{ $item->name ?? ''}}</td>
                                    <td>{{ $item->specialization->name ?? '' }}</td>
                                    <td>{{ $item->job_title ?? '' }}</td>
                                    <td>{{ $item->phone1 ?? '' }}</td>
                                    <td>
                                        <a href="{{ url('/admin/employee/data/' . Crypt::encryptString($item->id)) }}" class="btn btn-info">
                                            <i class="far fa-file-alt"></i>
                                        </a>
                                    </td>
                                    @if(auth()->user()->roles && auth()->user()->roles->edite === 1)
                                    <td>
                                        <a href="{{ url('/admin/edite/employes/' . Crypt::encryptString($item->id)) }}" class="btn btn-warning">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    </td>
                                    @endif
                                    @if(auth()->user()->roles && auth()->user()->roles->delete === 1)
                                    <td>
                                        <a href="{{ url('/admin/employee/delete/' . Crypt::encryptString($item->id)) }}"  onclick="confirmDelete()" class="btn btn-danger">
                                            <i class="fas fa-trash-alt"></i>
                                        </a>
                                    </td>
                                    @endif
                                </tr>
                                @php
                                $clientReportes = '/admin/employee/data';
                                @endphp
                                <script>
                                    document.addEventListener("DOMContentLoaded", function() {
                                        document.querySelectorAll('.clickable-row').forEach(row => {
                                            row.style.cursor = 'pointer';
                                            row.addEventListener('click', function() {
                                                const clientId = this.getAttribute('data-client-id');
                                                window.location.href = "{{ url($clientReportes) }}/" + clientId;
                                            });
                                        });
                                    });
                                </script>
                                @endforeach
                            </tbody>



                        </table>
                    </div>


                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    
    function confirmDelete() {
        return confirm('هل تريد حذف البيانات');

    }
</script>
@endsection