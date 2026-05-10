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
                    <div class="table-responsive" style="overflow-x: auto;">
                        <button onclick="printBarcodes()" class="btn btn-primary mb-3">طباعة</button>
                        <a href="{{ route('generate.barcode') }}" class="btn btn-danger mb-3">تحديث جميع أكواد BarCode</a>

                        <table id="qrCodeTable" class="table table-striped table-bordered">
                            <thead style="position: sticky; top: 0; background-color: #fff; z-index: 10; border-bottom: 3px solid black;">
                                <tr style="color: black; white-space: nowrap;">
                                    <th>#</th>
                                    <th>الاسم</th>
                                    <th>QR Code</th>
                                </tr>
                            </thead>
                            <tbody style="color: black; white-space: nowrap;">
                                @foreach($emplotyeeBarcode as $index => $employee)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $employee->name }}</td>
                                    <td>
                                        {!! DNS1D::getBarcodeHTML("$employee->barcode", 'C128', 2, 50) !!}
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

<!-- Print Styles -->
<style>
    @media print {
        body {
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid black;
            padding: 8px;
            text-align: center;
        }

        td img,
        td svg {
            filter: invert(100%);
        }
    }
</style>

<!-- Print Script -->
<script>
    function printBarcodes() {
        var printContents = document.getElementById("barcodeTable").outerHTML;
        var originalContents = document.body.innerHTML;

        var printWindow = window.open('', '', 'height=600,width=800');
        printWindow.document.write('<html><head><title>Print Barcodes</title>');

        // Add RTL direction and Arabic font support
        printWindow.document.write(`
    <style>
        body {
            direction: rtl;
            text-align: right;
            font-family: 'Tajawal', Arial, sans-serif;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: center;
        }
        thead {
            border-bottom: 3px solid black;
        }
        img {
            max-width: 100px;
            max-height: 100px;
        }
    </style>
`);


        printWindow.document.write('</head><body>');
        printWindow.document.write(printContents);
        printWindow.document.write('</body></html>');

        printWindow.document.close();
        printWindow.print();
        printWindow.close();
    }
</script>


@endsection