@php
$layout = auth()->user()->type === env('SUPPORT_USER') ? 'Layouts.SupportLayout' : 'Layouts.AdminLayout';
@endphp

@extends($layout)

@section('layout')
<!-- jQuery UI CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/jquery-ui@1.12.1/themes/base/jquery-ui.css">
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- jQuery UI -->
<script src="https://cdn.jsdelivr.net/npm/jquery-ui@1.12.1/jquery-ui.min.js"></script>


<style>
    label {
        color: black;
        font-size: large;
    }

    .page-title {
        color: black;
        font-weight: bold;
    }
</style>

<div class="page-breadcrumb">
    <!-- Breadcrumb content -->
</div>

<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
            @if(auth()->user()->type === env('ADMIN_USER'))
                <form action="{{route('saveClient')}}" method="post" enctype="multipart/form-data">
                    @else
                    <form action="{{route('support.saveClient')}}" method="post" enctype="multipart/form-data">

                    @endif
                    @csrf
                    <div class="card-body">
                        <h3 class="card-title" style="color: black;">ادخل بيانات العملاء</h3>
                    </div>
                    <hr>
                    <div class="form-body">
                        <div class="card-body">
                            <div class="row p-t-20">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="control-label">الاسم</label>
                                        <input type="text" name="name" id="name" class="form-control" placeholder="الاسم" required>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group has-danger">
                                        <label class="control-label">رقم التليفون 1</label>
                                        <input type="text" name="phone" id="phone1" class="form-control form-control-danger" placeholder="رقم التليفون 1" required>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group has-danger">
                                        <label class="control-label">رقم التليفون 2</label>
                                        <input type="text" name="phone2" id="phone2" class="form-control form-control-danger" placeholder="رقم التليفون 2" >
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group has-danger">
                                        <label class="control-label">الرقم الارضي</label>
                                        <input type="text" name="landline_number" id="landline" class="form-control form-control-danger" placeholder="الرقم الارضي" >
                                    </div>
                                </div>
                            </div>
                            <div class="row p-t-20">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="control-label">الدولة</label>
                                        <input type="text" name="country" id="country" class="form-control" placeholder="الدولة" >
                                    </div>
                                </div>
                            
                                <div class="col-md-3">
                                    <div class="form-group has-danger">
                                        <label class="control-label">المحافظة</label>
                                        <input type="text" name="governorate" id="province" class="form-control form-control-danger" placeholder="المحافظة" >
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group has-danger">
                                        <label class="control-label">المدينة</label>
                                        <input type="text" name="city" id="city" class="form-control form-control-danger" placeholder="المدينة" >
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group has-danger">
                                        <label class="control-label">العنوان</label>
                                        <input type="text" name="address" id="address" class="form-control form-control-danger" placeholder="العنوان" >
                                    </div>
                                </div>
                            </div>
                            <div class="row p-t-20">
                                <div class="col-md-3">
                                    <div class="form-group has-danger">
                                        <label class="control-label">البريد إلكتروني</label>
                                        <input type="email" name="email" id="email" class="form-control form-control-danger" placeholder="البريد الإلكتروني" >
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="control-label">نوع الاشتراك</label>
                                        <input type="text" name="subscription_type" id="subscription_type" class="form-control" placeholder="نوع الاشتراك" >
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group has-danger">
                                        <label class="control-label">المندوب</label>
                                        <input type="text" name="delegate" id="agent" class="form-control form-control-danger" placeholder="المندوب" >
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group has-danger">
                                        <label class="control-label">الرقم الدفترى</label>
                                        <input type="text" name="book_number" id="record_number" class="form-control form-control-danger" placeholder="الرقم الدفترى" >
                                    </div>
                                </div>
                            </div>
                            <div class="row p-t-20">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="control-label">{{$classification_names->classification1}}</label>
                                        <input type="text" id="classification1" name="classification1" class="form-control" placeholder="{{$classification_names->classification1}}">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="control-label">{{$classification_names->classification2}}</label>
                                        <input type="text" id="classification2" name="classification2" class="form-control" placeholder="{{$classification_names->classification2}}">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="control-label">{{$classification_names->classification3}}</label>
                                        <input type="text" id="classification3" name="classification3" class="form-control" placeholder="{{$classification_names->classification3}}">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="control-label">البصمة</label>
                                        <input type="text" name="fingerprint" id="fingerprint" class="form-control form-control-danger" placeholder="البصمة">
                                    </div>
                                </div>
                            </div>
                            <div class="row p-t-20">
                                <div class="col-md-6">
                                    <div class="form-group has-danger">
                                        <label class="control-label">لون العميل</label>
                                        <input type="color" name="client_color" id="email" class="form-control form-control-danger" value="#E8F9FF">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label">لون التقارير</label>
                                        <input type="color" name="report_color" id="subscription_type" class="form-control" value="#E8F9FF">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-actions">
                            <div class="card-body">
                                <button type="submit" class="btn btn-success"> <i class="fa fa-check"></i> حفظ</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const suggestions1 = @json($classification1);
        const suggestions2 = @json($secondClass);
        const suggestions3 = @json($classification3);

        function autocomplete(input, suggestions) {
            let currentFocus;
            input.addEventListener("input", function() {
                let a, b, i, val = this.value;
                closeAllLists();
                if (!val) {
                    return false;
                }
                currentFocus = -1;
                a = document.createElement("DIV");
                a.setAttribute("id", this.id + "-autocomplete-list");
                a.setAttribute("class", "autocomplete-items");
                this.parentNode.appendChild(a);
                for (i = 0; i < suggestions.length; i++) {
                    if (suggestions[i].substr(0, val.length).toUpperCase() == val.toUpperCase()) {
                        b = document.createElement("DIV");
                        b.innerHTML = "<strong>" + suggestions[i].substr(0, val.length) + "</strong>";
                        b.innerHTML += suggestions[i].substr(val.length);

                        b.addEventListener("click", (function(value) {
                            return function() {
                                input.value = value;
                                closeAllLists();
                            };
                        })(suggestions[i]));

                        b.addEventListener("mouseover", function() {
                            this.style.backgroundColor = "red";
                            this.style.color = "white";
                            this.style.cursor = "pointer";
                        });

                        b.addEventListener("mouseout", function() {
                            this.style.backgroundColor = "";
                            this.style.color = "";
                            this.style.cursor = "";
                        });

                        a.appendChild(b);
                    }
                }
            });

            input.addEventListener("keydown", function(e) {
                let x = document.getElementById(this.id + "-autocomplete-list");
                if (x) x = x.getElementsByTagName("div");
                if (e.keyCode == 40) {
                    currentFocus++;
                    addActive(x);
                } else if (e.keyCode == 38) {
                    currentFocus--;
                    addActive(x);
                } else if (e.keyCode == 13) {
                    e.preventDefault();
                    if (currentFocus > -1) {
                        if (x) x[currentFocus].click();
                    }
                }
            });

            function addActive(x) {
                if (!x) return false;
                removeActive(x);
                if (currentFocus >= x.length) currentFocus = 0;
                if (currentFocus < 0) currentFocus = (x.length - 1);
                x[currentFocus].classList.add("autocomplete-active");
            }

            function removeActive(x) {
                for (let i = 0; i < x.length; i++) {
                    x[i].classList.remove("autocomplete-active");
                }
            }

            function closeAllLists(elmnt) {
                let x = document.getElementsByClassName("autocomplete-items");
                for (let i = 0; i < x.length; i++) {
                    if (elmnt != x[i] && elmnt != input) {
                        x[i].parentNode.removeChild(x[i]);
                    }
                }
            }

            document.addEventListener("click", function(e) {
                closeAllLists(e.target);
            });
        }

        autocomplete(document.getElementById("classification1"), suggestions1);
        autocomplete(document.getElementById("classification2"), suggestions2);
        autocomplete(document.getElementById("classification3"), suggestions3);
    });
</script>

@endsection