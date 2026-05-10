

function filterTable(problemId) {
    let fromDate = document.getElementById("fromDate_" + problemId).value;
    let toDate = document.getElementById("toDate_" + problemId).value;

    let rows = document.querySelectorAll("#statusTable_" + problemId + " tr");

    rows.forEach(row => {
        let dateCell = row.querySelector(".operation-date"); // Fix: Ensure class exists
        if (!dateCell) return;

        let dateText = dateCell.innerText.trim();
        if (!dateText) return;

        let date = new Date(dateText);
        let from = fromDate ? new Date(fromDate) : null;
        let to = toDate ? new Date(toDate) : null;

        // Fix: Ensure valid date comparisons
        if ((from && date < from) || (to && date > to)) {
            row.style.display = "none"; // Hide row
        } else {
            row.style.display = ""; // Show row
        }
    });
}

// Reset filter function
function resetFilter(problemId) {
    document.getElementById("fromDate_" + problemId).value = "";
    document.getElementById("toDate_" + problemId).value = "";
    filterTable(problemId);
}

function confirmEdit() {
    return confirm('هل أنت متأكد أنك تريد حذف العميل');
}

function canNotDoAction() {
    return alert('لا يكن اجراء العملية !');

}

function openEditStatusModal(id, date, note) {
    // Populate the modal inputs with provided data
    $('#statusId').val(id); // Set hidden input for the ID
    $('#editDate').val(date); // Set the date
    $('#editNote').val(note); // Set the note

    // Show the modal
    $('#editStatusModal').modal('show');
}

function EditeCaseStatus(event) {
    event.preventDefault(); // Prevent form submission

    // Clear previous alerts
    $('#editAlertStatusBox').removeClass('alert-success alert-danger d-block').addClass('d-none');

    // Get the input values
    const note = $('#editNote').val(); // Get the note value
    const date = $('#editDate').val(); // Get the date value
    const selectedStatus = $('input[name="editCaseStatus"]:checked').val(); // Get the selected status
    const id = $('#statusId').val(); // Get the ID



    // Send data using AJAX
    $.ajax({
        url: updateStatus, // Laravel endpoint for update
        type: 'POST',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') // Add CSRF header
        },
        data: {
            id: id,
            note: note,
            date: date,
            editCaseStatus: selectedStatus, // Use selectedStatus here
            // _token: '{{ csrf_token() }}' // Include CSRF token for Laravel
        },
        success: function(response) {
            // Handle success response
            $('#editAlertStatusBox').removeClass('d-none alert-danger').addClass('alert-success d-block');
            $('#editAlertStatusBox').html('تم اضافة الحالة بنجاح');
            $('.myData').load(location.href + ' .myData');


            $('#editStatusModal').modal('hide'); // Close the modal
        },
        error: function(xhr) {
            // Handle error response
            $('#editAlertStatusBox').removeClass('d-none alert-success').addClass('alert-danger d-block');
            $('#editAlertStatusBox').html('حدث خطأ: ' + xhr.responseJSON.message);
        }
    });
}
// Attach event listener to the form
$(document).ready(function() {
    $('#editStatusForm').on('submit', EditeCaseStatus);
});





function filterData() {
    const from_date = document.getElementById('from_date').value;
    const to_date = document.getElementById('to_date').value;

    if (!from_date || !to_date) {
        alert("يرجى تحديد تاريخ البداية والنهاية");
        return;
    }

    const fromDate = new Date(from_date);
    const toDate = new Date(to_date);

    // Select all rows (problems & statuses)
    const rows = document.querySelectorAll('.filter-row');

    rows.forEach(row => {
        const date = row.getAttribute('data-date');

        if (date) {
            const rowDate = new Date(date);

            // Show the row if it falls within the selected date range
            if (rowDate >= fromDate && rowDate <= toDate) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        }
    });
}

function showAllData() {
    document.querySelectorAll('.filter-row').forEach(row => {
        row.style.display = '';
    });

    document.getElementById('from_date').value = '';
    document.getElementById('to_date').value = '';
}



document.addEventListener("DOMContentLoaded", function() {
    function scrollToLastRow() {
        const tableBody = document.querySelector('#zero_config tbody');
        if (tableBody && tableBody.rows.length > 0) {
            const lastRow = tableBody.lastElementChild;
            if (lastRow) {
                lastRow.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });
            }
        }
    }

    // Initial scroll after page load
    setTimeout(scrollToLastRow, 500);

    // Handle table updates dynamically (e.g., via AJAX)
    $(document).on('ajaxComplete', scrollToLastRow);
});

function adddStatusModal(id) {
    // Set the ID in the modal field
    $('#editId').val(id);

    // Clear previous alerts
    $('#editAlertBox').removeClass('alert-success alert-danger d-block').addClass('d-none');

    // Open the modal
    $('#adddStatusModal').modal('show');
}

function addStatus() {
    $('#editAlertBox').removeClass('alert-success alert-danger d-block').addClass('d-none');

    const note = $('#note').val();
    const date = $('input[name="date"]').val();
    const status = $('input[name="status"]:checked').val();
    const id = $('#editId').val();

    $.ajax({
        url: addNewStatus,
        type: 'POST',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') // Add CSRF header
        },
        data: {
            id: id,
            note: note,
            date: date,
            status: status
        },
        success: function(response) {
            $('#editAlertBox').removeClass('d-none alert-danger').addClass('alert-success d-block');
            $('#editAlertBox').html('تم اضافة الحالة بنجاح');
            $('#editForm')[0].reset();
            // $('.tab_data').load(location.href + ' .tab_data');
            $('.myData').load(location.href + ' .myData');
         
        },
        error: function(xhr) {
            $('#editAlertBox').removeClass('d-none alert-success').addClass('alert-danger d-block');
            $('#editAlertBox').html('حدث خطأ: ' + xhr.responseJSON.message);
        }
    });
}

function openNoticModel() {
    // Clear previous alerts
    $('#editAlertBox').removeClass('alert-success alert-danger d-block').addClass('d-none');
    // Open the modal
    $('#NoticModel').modal('show');
}


$(document).ready(function () {
    $("#addClientNoticeFrom").submit(function (event) {
        event.preventDefault(); // Prevent default form submission

        $('#editAlertStatusBox').removeClass('alert-success alert-danger d-block').addClass('d-none');

        const note = $('#notey').val().trim();
        const id = $('#client_id').val();
        const csrfToken = $('meta[name="csrf-token"]').attr('content');


        if (!note) {
            $('#editAlertStatusBox')
                .removeClass('d-none alert-success')
                .addClass('alert-danger d-block')
                .html('⚠️ الرجاء إدخال ملاحظة.');
            return;
        }

        $.ajax({
            url: addNote,
            type: 'POST',
            headers: { 'X-CSRF-TOKEN': csrfToken },
            data: { id: id, note: note },
            success: function(response) {
                $('#editAlertStatusBox')
                $('#editAlertBox').removeClass('d-none alert-danger').addClass('alert-success d-block');
                $('#editAlertBox').html('تم اضافة الحالة بنجاح');

                $('#addClientNoticeFrom')[0].reset(); // Reset form
                setTimeout(function () {
                    $('#NoticModel').modal('hide');
                }, 200);
                $(".myData").load(location.href + " .myData", function () {

                    // Wait for the reload to complete, then scroll to the bottom
                    setTimeout(function () {
                        $('html, body').animate({
                            scrollTop: $(document).height() // Scroll to the bottom
                        }, 800);
                    }, 500);
                });
            },
            error: function(xhr) {
                console.log("Error response:", xhr.responseJSON);
                $('#editAlertStatusBox')
                    .removeClass('d-none alert-success')
                    .addClass('alert-danger d-block')
                    .html('❌ حدث خطأ: ' + (xhr.responseJSON.errors ? JSON.stringify(xhr.responseJSON.errors) : 'خطأ غير معروف'));
            }
        });
    });
});
