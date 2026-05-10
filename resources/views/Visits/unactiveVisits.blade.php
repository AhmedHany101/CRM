@php
$layout = auth()->user()->type === env('SUPPORT_USER') ? 'Layouts.SupportLayout' : 'Layouts.AdminLayout';
@endphp

@extends($layout)

@section('layout')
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
                    <h4 class="card-title" style="color: black; font-weight: bold;">العمليات الغير النشطة</h4>
                    <div class="visibility-controls">
                        <label><input type="checkbox" class="column-toggle1" data-column="0" checked> كود العملية</label>
                        <label><input type="checkbox" class="column-toggle1" data-column="1" checked> العميل</label>
                        <label><input type="checkbox" class="column-toggle1" data-column="2" checked> الموظف المسؤل</label>
                        <label><input type="checkbox" class="column-toggle1" data-column="3" checked> البند</label>
                        <label><input type="checkbox" class="column-toggle1" data-column="4" checked> البيان</label>
                        <label><input type="checkbox" class="column-toggle1" data-column="5" checked> ملاحظة</label>
                        <label><input type="checkbox" class="column-toggle1" data-column="6" checked> تاريخ العملية</label>
                        <label><input type="checkbox" class="column-toggle1" data-column="7" checked> تاريخ التسجيل</label>
                        <label><input type="checkbox" class="column-toggle1" data-column="8" checked> الحالة</label>
                        <label><input type="checkbox" class="column-toggle1" data-column="9" checked> اخر تحديث</label>
                        <label><input type="checkbox" class="column-toggle1" data-column="10" checked> عرض التقرير</label>
                        <label><input type="checkbox" class="column-toggle1" data-column="11" checked> حذف</label>
                    </div>
                    <div class="table-responsive">
                        <table id="zero_config2" class="table table-striped table-bordered tab_data" style="font-weight: bold;">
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
                                    <th>حذف</th>
                                </tr>
                            </thead>
                            <tbody style="color: black;">
                                @foreach($data as $item)
                                <tr style="background-color: {{$item->client->client_color ?? '' }};">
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
                                    <td>{{ $item->start_date ?? '' }}</td>
                                    <td>{{ $item->created_at ? $item->created_at->format('Y-m-d') : '' }}</td>
                                    <td><strong>نشطة</strong></td>
                                    <td>{{ $item->updated_at ? $item->updated_at->format('Y-m-d') : '' }}</td>
                                    <td>
                                        @if(auth()->user()->type === env('ADMIN_USER'))
                                        <a href="{{ url('/admin/status/report/' . Crypt::encryptString($item->id)) }}" class="btn btn-success" style="font-weight: bold; color: white;">
                                            <i class="fas fa-copy"></i>
                                        </a>
                                        @else
                                        <a href="{{ url('/support/status/report/' . Crypt::encryptString($item->id)) }}" class="btn btn-success" style="font-weight: bold; color: white;">
                                            <i class="fas fa-copy"></i>
                                        </a>
                                        @endif
                                    </td>
                                    <td>
                                        @if(auth()->user()->roles && auth()->user()->roles->delete === 1)
                                        @if(auth()->user()->type === env('ADMIN_USER'))
                                        <a href="{{ url('/admin/delete/visit/' . Crypt::encryptString($item->id)) }}" onclick="return confirmEdit()" class="btn btn-danger" style="font-weight: bold; color: white;">
                                            <i class="fas fa-trash-alt"></i>
                                        </a>
                                        @else
                                        <a href="{{ url('/support/delete/visit/' . Crypt::encryptString($item->id)) }}" onclick="return confirmEdit()" class="btn btn-danger" style="font-weight: bold; color: white;">
                                            <i class="fas fa-trash-alt"></i>
                                        </a>
                                        @endif
                                        @endif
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

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        // Load column visibility states from local storage
        $('.column-toggle1').each(function() {
            let columnIndex = $(this).data('column');
            let isVisible = localStorage.getItem('columnVisible_' + columnIndex);

            if (isVisible === 'false') {
                $(this).prop('checked', false); // Uncheck if not visible
                $('table tr').find('td:nth-child(' + (columnIndex + 1) + '), th:nth-child(' + (columnIndex + 1) + ')').hide(); // Hide column
            }
        });

        // Toggle column visibility and save state in local storage
        $('.column-toggle1').change(function() {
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