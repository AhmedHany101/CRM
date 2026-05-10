@extends('Layouts.AdminLayout')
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
                            <a href="{{route('admin.dashboard')}}">الرئيسية</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">ادارة العملاء</li>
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
                    <h4 class="card-title" style="color: black; font-weight: bold;">المهملات</h4>
                    <div class="table-responsive">
                        <table id="zero_config" class="table table-striped table-bordered" style="font-weight: bold;">
                            <thead>
                                <tr style="color: black;">
                                    <th>الكود</th>
                                    <th>الاسم</th>
                                    <th>رقم التليفون</th>
                                    <th>نوع الاشتراك</th>
                                    <th>الرقم الدفترى</th>
                                    <th>البصمة</th>
                                    <th>{{ $classification_names->classification1 }}</th>
                                    <th>{{ $classification_names->classification2 }}</th>
                                    <th>{{ $classification_names->classification3 }}</th>
                                    <th>اعادة</th>
                                    @if(auth()->user()->roles && auth()->user()->roles->delete === 1)
                                    <th>حذف نهائي</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody style="color: black;">
                                @foreach($clients as $client)
                                <tr style="background-color: {{$client->client_color}};">
                                    <td>{{ $client->code ?? 'N/A' }}</td>
                                    <td>{{ $client->name }}</td>
                                    <td>{{ $client->phone }}</td>
                                    <td>{{ $client->subscription_type }}</td>
                                    <td>{{ $client->book_number }}</td>
                                    <td>{{ $client->fingerprint }}</td>
                                    <td>{{ $client->classification1 }}</td>
                                    <td>{{ $client->classification2 }}</td>
                                    <td>{{ $client->classification3 }}</td>

                                    <td>
                                        <a href="{{ url('/admin/client/restore/' . Crypt::encryptString($client->id)) }}" onclick="return confirmRestor()" class="btn btn-warning" style="font-weight: bold; color: white;">
                                            <i class="fas fa-undo-alt"></i>
                                        </a>
                                    </td>
                                    @if(auth()->user()->roles && auth()->user()->roles->delete === 1)
                                    <td>
                                        <a href="{{ url('/admin/trush/client/delete/' . Crypt::encryptString($client->id)) }}" onclick="return confirmEdit()" class="btn btn-danger" style="font-weight: bold; color: white;">
                                            <i class="fas fa-trash-alt"></i>
                                        </a>
                                    </td>
                                    @endif
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot style="color: black;">
                                <tr>
                                    <th>الكود</th>
                                    <th>الاسم</th>
                                    <th>رقم التليفون</th>
                                    <th>نوع الاشتراك</th>
                                    <th>الرقم الدفترى</th>
                                    <th>البصمة</th>
                                    <th>{{ $classification_names->classification1 }}</th>
                                    <th>{{ $classification_names->classification2 }}</th>
                                    <th>{{ $classification_names->classification3 }}</th>
                                    <th>اعادة</th>
                                    @if(auth()->user()->roles && auth()->user()->roles->delete === 1)
                                    <th>حذف نهائي</th>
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
        return confirm('هل أنت متأكد أنك تريد حذف  العميل نهائي');
    }

    function confirmRestor() {
        return confirm('هل أنت متأكد أنك تريد اعادة العميل');

    }
</script>

@endsection