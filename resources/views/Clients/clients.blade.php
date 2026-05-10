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
                    <h4 class="card-title" style="color: black; font-weight: bold;">العملاء</h4>
                    @if(auth()->user()->roles && auth()->user()->roles->add === 1)
                    @if(auth()->user()->type === env('ADMIN_USER'))
                    <a href="{{ route('addClients') }}" type="button" class="btn btn-success m-3" style="font-weight: bold; color: white;">اضافة العملاء</a>
                    @else
                    <a href="{{ route('support.addClients') }}" type="button" class="btn btn-success m-3" style="font-weight: bold; color: white;">اضافة العملاء</a>

                    @endif
                    @endif
                    @if(auth()->user()->roles && auth()->user()->roles->delete === 1)
                    <button id="delete-users-btn" class="btn btn-danger" style="font-weight: bold; color: white;">
                        حذف العملاء
                    </button>
                    @endif

                    <!-- Column Visibility Controls -->
                    <div class="visibility-controls">
                        <label><input type="checkbox" class="column-toggle" data-column="0" checked> التحديد</label>
                        <label><input type="checkbox" class="column-toggle" data-column="1" checked> الرقم الدفترى </label>
                        <label><input type="checkbox" class="column-toggle" data-column="2" checked> الاسم</label>
                        <label><input type="checkbox" class="column-toggle" data-column="3" checked> رقم التليفون</label>
                        <label><input type="checkbox" class="column-toggle" data-column="4" checked> 1 رقم التليفون</label>
                        <label><input type="checkbox" class="column-toggle" data-column="5" checked> الرقم الارضي</label>
                        <label><input type="checkbox" class="column-toggle" data-column="6" checked> البريد</label>

                        <label><input type="checkbox" class="column-toggle" data-column="7" checked> الدولة</label>
                        <label><input type="checkbox" class="column-toggle" data-column="8" checked> المدينة</label>
                        <label><input type="checkbox" class="column-toggle" data-column="9" checked> المحافظة</label>
                        <label><input type="checkbox" class="column-toggle" data-column="10" checked> العنوان</label>

                        <label><input type="checkbox" class="column-toggle" data-column="11" checked> المندوب</label>
                        <label><input type="checkbox" class="column-toggle" data-column="12" checked> نوع الاشتراك</label>

                        <label><input type="checkbox" class="column-toggle" data-column="13" checked> الكود</label>
                        <label><input type="checkbox" class="column-toggle" data-column="14" checked> البصمة</label>

                        <label><input type="checkbox" class="column-toggle" data-column="15" checked> {{ $classification_names->classification1 }}</label>
                        <label><input type="checkbox" class="column-toggle" data-column="16" checked> {{ $classification_names->classification2 }}</label>
                        <label><input type="checkbox" class="column-toggle" data-column="17" checked> {{ $classification_names->classification3 }}</label>

                        <label><input type="checkbox" class="column-toggle" data-column="18" checked> الحالة</label>
                        <label><input type="checkbox" class="column-toggle" data-column="19" checked> التقارير</label>

                        <label><input type="checkbox" class="column-toggle" data-column="20" checked> تعديل</label>
                        <label><input type="checkbox" class="column-toggle" data-column="21" checked> حذف</label>
                    </div>

                    <div class="table-responsive" style="overflow-x: auto;">
                        <table id="zero_config" class="table table-striped table-bordered" style="width: 100%; font-weight: bold;">
                            <thead style="position: sticky; top: 0; background-color: #fff; z-index: 10;">
                                <tr style="color: black;">
                                    <th></th>
                                    <th><input type="text" id="filter-book-number" class="form-control" style="width: 100%;"></th>

                                    <th><input type="text" id="filter-name" class="form-control" style="width: 100%;"></th>
                                    <th><input type="text" id="filter-phone" class="form-control" style="width: 100%;"></th>
                                    <th><input type="text" id="filter-phone2" class="form-control" style="width: 100%;"></th>
                                    <th><input type="text" id="filter-landline" class="form-control" style="width: 100%;"></th>
                                    <th><input type="text" id="filter-country" class="form-control" style="width: 100%;"></th>
                                    <th><input type="text" id="filter-city" class="form-control" style="width: 100%;"></th>
                                    <th><input type="text" id="filter-governorate" class="form-control" style="width: 100%;"></th>
                                    <th><input type="text" id="filter-address" class="form-control" style="width: 100%;"></th>
                                    <th><input type="text" id="filter-email" class="form-control" style="width: 100%;"></th>
                                    <th><input type="text" id="filter-delegate" class="form-control" style="width: 100%;"></th>
                                    <th><input type="text" id="filter-subscription" class="form-control" style="width: 100%;"></th>

                                    <th><input type="text" id="filter-code" class="form-control" style="width: 100%;"></th>

                                    <th><input type="text" id="filter-fingerprint" class="form-control" style="width: 100%;"></th>
                                    <th><input type="text" id="filter-classification1" class="form-control" style="width: 100%;"></th>
                                    <th><input type="text" id="filter-classification2" class="form-control" style="width: 100%;"></th>
                                    <th><input type="text" id="filter-classification3" class="form-control" style="width: 100%;"></th>
                                    <th><input type="text" id="filter-status" class="form-control" style="width: 100%;"></th>
                                    <th></th>
                                    <th></th>
                                    @if(auth()->user()->roles && auth()->user()->roles->delete === 1)
                                    <th></th>
                                    @endif
                                </tr>
                                <tr style="color: black;white-space: nowrap;">
                                    <th><input type="checkbox" id="select-all"></th> <!-- Select All Checkbox -->

                                    <th>الرقم الدفترى</th>
                                    <th>الاسم</th>
                                    <th>رقم التليفون</th>
                                    <th>1 رقم التليفون</th>
                                    <th>الرقم الارضي</th>
                                    <th>الدولة</th>
                                    <th>المدينة</th>
                                    <th>المحافظة</th>
                                    <th>العنوان</th>
                                    <th>البريد</th>
                                    <th>المندوب</th>
                                    <th>نوع الاشتراك</th>
                                    <th>الكود</th>

                                    <th>البصمة</th>
                                    <th>{{ $classification_names->classification1 }}</th>
                                    <th>{{ $classification_names->classification2 }}</th>
                                    <th>{{ $classification_names->classification3 }}</th>
                                    <th>الحالة</th>
                                    <th>التقارير</th>
                                    @if(auth()->user()->roles && auth()->user()->roles->edite === 1)
                                    <th>تعديل</th>
                                    @endif
                                    @if(auth()->user()->roles && auth()->user()->roles->delete === 1)
                                    <th>حذف</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody style="color: black;white-space: nowrap;" id="clients-data">

                                @foreach($clients as $client)
                                <tr class="clickable-row" style="background-color: {{ $client->client_color ?? '' }};" data-client-id="{{ Crypt::encryptString($client->id) }}">
                                    <!-- Checkbox for Selecting User -->
                                    <td><input type="checkbox" class="user-checkbox" value="{{ $client->id }}"></td>

                                    <td>{{ $client->book_number }}</td>
                                    <td>{{ $client->name }}</td>
                                    <td>{{ $client->phone }}</td>
                                    <td>{{ $client->phone2 }}</td>
                                    <td>{{ $client->landline_number }}</td>
                                    <td>{{ $client->country }}</td>
                                    <td>{{ $client->city }}</td>
                                    <td>{{ $client->governorate }}</td>
                                    <td>{{ $client->address }}</td>
                                    <td>{{ $client->email }}</td>
                                    <td>{{ $client->delegate }}</td>
                                    <td>{{ $client->subscription_type }}</td>
                                    <td>{{ $client->code ?? 'N/A' }}</td>
                                    <td>{{ $client->fingerprint }}</td>
                                    <td>{{ $client->classification1 }}</td>
                                    <td>{{ $client->classification2 }}</td>
                                    <td>{{ $client->classification3 }}</td>
                                    <td>
                                        @if($client->problem->where('status', 0)->isNotEmpty())
                                        نشط
                                        @else
                                        لا يوجد عمليات
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ url('/admin/clients/report/' . Crypt::encryptString($client->id)) }}" class="btn btn-info">
                                            <i class="far fa-file-alt"></i>
                                        </a>
                                    </td>
                                    @if(auth()->user()->roles && auth()->user()->roles->edite === 1)
                                    @if(auth()->user()->type === env('ADMIN_USER'))
                                    <td>
                                        <a href="{{ url('/admin/client/info/' . Crypt::encryptString($client->id)) }}" class="btn btn-warning">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    </td>
                                    @else
                                    <td>
                                        <a href="{{ url('/support/client/info/' . Crypt::encryptString($client->id)) }}" class="btn btn-warning">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    </td>
                                    @endif
                                    @endif
                                    @if(auth()->user()->roles && auth()->user()->roles->delete === 1)
                                    @if(auth()->user()->type === env('ADMIN_USER'))
                                    <td>
                                        <a href="{{ url('/admin/client/delete/' . Crypt::encryptString($client->id)) }}" onclick="return confirmEdit()" class="btn btn-danger">
                                            <i class="fas fa-trash-alt"></i>
                                        </a>
                                    </td>
                                    @else
                                    <td>
                                        <a href="{{ url('/support/client/delete/' . Crypt::encryptString($client->id)) }}" onclick="return confirmEdit()" class="btn btn-danger">
                                            <i class="fas fa-trash-alt"></i>
                                        </a>
                                    </td>
                                    @endif
                                    @endif
                                </tr>
                                @php
                                $clientReportes = auth()->user()->type === env('ADMIN_USER')
                                ? '/admin/clients/report'
                                : '/support/clients/report';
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
@php
$deleteSelectedUser = auth()->user()->type === env('ADMIN_USER')
    ? '/admin/delete-selected-users'
    : '/support/delete-selected-users';
@endphp
<script src="{{ asset('CustomeJs/clients.js') }}"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const selectAllCheckbox = document.getElementById("select-all");
        const userCheckboxes = document.querySelectorAll(".user-checkbox");
        const selectUsersBtn = document.getElementById("select-users-btn");

        // Prevent unwanted actions when clicking checkboxes
        userCheckboxes.forEach(checkbox => {
            checkbox.addEventListener("click", function(event) {
                event.stopPropagation();
            });
        });

        // Handle "Select All" checkbox
        selectAllCheckbox?.addEventListener("change", function() {
            userCheckboxes.forEach(checkbox => {
                checkbox.checked = selectAllCheckbox.checked;
            });
        });

        // Uncheck "Select All" if any checkbox is unchecked
        userCheckboxes.forEach(checkbox => {
            checkbox.addEventListener("change", function() {
                if (!this.checked) {
                    selectAllCheckbox.checked = false;
                }
            });
        });

        // Handle "Select Users" button click
        selectUsersBtn?.addEventListener("click", function() {
            let selectedUsers = [];

            // Collect selected users
            userCheckboxes.forEach(checkbox => {
                if (checkbox.checked) {
                    selectedUsers.push(checkbox.value);
                }
            });

            if (selectedUsers.length === 0) {
                alert("لم يتم تحديد أي مستخدمين!");
                return;
            }

            // Redirect to deletion URL with selected users
            const url = `{{ url($deleteSelectedUser) }}?users=${selectedUsers.join(",")}`;
            window.location.href = url;
        });
    });
</script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const deleteUsersBtn = document.getElementById("delete-users-btn");
        const userCheckboxes = document.querySelectorAll(".user-checkbox");
        const selectAllCheckbox = document.getElementById("select-all");

        deleteUsersBtn?.addEventListener("click", function() {
            let selectedUsers = [];

            // Collect selected users
            userCheckboxes.forEach(checkbox => {
                if (checkbox.checked) {
                    selectedUsers.push(checkbox.value);
                }
            });

            if (selectedUsers.length === 0) {
                alert("لم يتم تحديد أي مستخدمين للحذف!");
                return;
            }

            // Confirm deletion
            if (!confirm("هل أنت متأكد أنك تريد حذف المستخدمين المحددين؟")) {
                return;
            }

            // Send AJAX request to delete users
            fetch('{{ url($deleteSelectedUser) }}', {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ users: selectedUsers })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert("تم حذف المستخدمين بنجاح!");

                    // Remove deleted users from the table
                    userCheckboxes.forEach(checkbox => {
                        if (checkbox.checked) {
                            checkbox.closest("tr").remove();
                        }
                    });

                    // Uncheck "Select All" checkbox
                    selectAllCheckbox.checked = false;
                } else {
                    alert("فشل الحذف: " + data.error);
                }
            })
            .catch(error => {
                alert("حدث خطأ أثناء الحذف!");
                console.error(error);
            });
        });
    });
</script>



@endsection