@extends('Layouts.AdminLayout')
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
    <div class="row">
        <div class="col-5 align-self-center">
            <h4 class="page-title">ادارة العملاء</h4>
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
                        <li class="breadcrumb-item active" aria-current="page">
                            @if(auth()->user()->type === env('ADMIN_USER'))
                            <a href="{{route('clients')}}">ادارة العملاء</a>
                            @else
                            <a href="{{route('support.clients')}}">ادارة العملاء</a>
                            @endif
                        </li>

                        <li class="breadcrumb-item active" aria-current="page">اضافة العملاء</li>

                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                @if(auth()->user()->type === env('ADMIN_USER'))

                <form action="{{route('editeClient')}}" method="post" enctype="multipart/form-data">
                    @else
                    <form action="{{route('support.editeClient')}}" method="post" enctype="multipart/form-data">

                        @endif
                        @csrf
                        <input type="hidden" hiddn name="id" value="{{$client->id}}">
                        <div class="card-body">
                            @if(auth()->user()->roles && auth()->user()->roles->edite === 1)
                            <button type="button" id="editButton" class="btn btn-primary mb-3">تعديل البيانات</button>
                            @endif

                            <h3 class="card-title" style="color: black;"> بيانات العملاء</h3>
                        </div>
                        <hr>
                        <div class="form-body">
                            <div class="card-body">
                                <div class="row p-t-20">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="control-label">الاسم</label>
                                            <input type="text" name="name" id="name" class="form-control" value="{{$client->name}}" readonly required>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group has-danger">
                                            <label class="control-label">رقم التليفون 1</label>
                                            <input type="text" name="phone" id="phone1" class="form-control form-control-danger" value="{{$client->phone}}" readonly required>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group has-danger">
                                            <label class="control-label">رقم التليفون 2</label>
                                            <input type="text" name="phone2" id="phone2" class="form-control form-control-danger" value="{{$client->phone2}}" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group has-danger">
                                            <label class="control-label">الرقم الارضي</label>
                                            <input type="text" name="landline_number" id="landline" class="form-control form-control-danger" value="{{$client->landline_number}}" readonly>
                                        </div>
                                    </div>
                                </div>
                                <div class="row p-t-20">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="control-label">الدولة</label>
                                            <input type="text" name="country" id="country" class="form-control" value="{{$client->country}}" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group has-danger">
                                            <label class="control-label">المدينة</label>
                                            <input type="text" name="city" id="city" class="form-control form-control-danger" value="{{$client->city}}" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group has-danger">
                                            <label class="control-label">المحافظة</label>
                                            <input type="text" name="governorate" id="province" class="form-control form-control-danger" value="{{$client->governorate}}" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group has-danger">
                                            <label class="control-label">العنوان</label>
                                            <input type="text" name="address" id="address" class="form-control form-control-danger" value="{{$client->address}}" readonly>
                                        </div>
                                    </div>
                                </div>
                                <div class="row p-t-20">
                                    <div class="col-md-3">
                                        <div class="form-group has-danger">
                                            <label class="control-label">البريد إلكتروني</label>
                                            <input type="email" name="email" id="email" class="form-control form-control-danger" value="{{$client->email}}" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="control-label">نوع الاشتراك</label>
                                            <input type="text" name="subscription_type" id="subscription_type" class="form-control" value="{{$client->subscription_type}}" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group has-danger">
                                            <label class="control-label">المندوب</label>
                                            <input type="text" name="delegate" id="agent" class="form-control form-control-danger" value="{{$client->delegate}}" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group has-danger">
                                            <label class="control-label">الرقم الدفترى</label>
                                            <input type="text" name="book_number" id="record_number" class="form-control form-control-danger" value="{{$client->book_number}}" readonly>
                                        </div>
                                    </div>
                                </div>
                                <div class="row p-t-20">
                                    <!-- HTML for the input fields -->
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="control-label">{{$classification_names->classification1}}</label>
                                            <input type="text" id="classification1" name="classification1" class="form-control" value="{{$client->classification1}}" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="control-label">{{$classification_names->classification2}}</label>
                                            <input type="text" id="classification2" name="classification2" class="form-control" value="{{$client->classification2}}" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="control-label">{{$classification_names->classification3}}</label>
                                            <input type="text" id="classification3" name="classification3" class="form-control" value="{{$client->classification3}}" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="control-label">البصمة</label>
                                            <input type="text" name="fingerprint" id="fingerprint" class="form-control form-control-danger" value="{{$client->fingerprint}}" readonly>
                                        </div>
                                    </div>
                                </div>
                                <div class="row p-t-20">
                                    <div class="col-md-6">
                                        <div class="form-group has-danger">
                                            <label class="control-label">لون العميل</label>
                                            <input type="color" name="client_color" class="form-control form-control-danger" value="{{$client->client_color}}" disabled>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="control-label">لون التقارير</label>
                                            <input type="color" name="report_color" class="form-control" value="{{$client->report_color}}" disabled>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-actions">
                            <div class="card-body">
                                <button type="submit" class="btn btn-success" id="submitButton" disabled> <i class="fa fa-check"></i> حفظ</button>
                            </div>
                        </div>
                    </form>
            </div>
        </div>
    </div>
</div>


<script>
    document.getElementById('editButton').addEventListener('click', function() {
        // Enable all input fields, select, and checkboxes
        document.querySelectorAll('input, select').forEach(element => {
            element.removeAttribute('disabled');
            element.removeAttribute('readonly');
        });

        // Enable the submit and add file buttons
        document.getElementById('submitButton').removeAttribute('disabled');
        document.getElementById('addFileButton').removeAttribute('disabled');

        // Hide the Edit button after it's clicked
        document.getElementById('editButton').hidden = true;
    });
</script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Passing the PHP data to JavaScript via JSON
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