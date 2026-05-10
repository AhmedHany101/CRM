$(document).ready(function() {
    // Destroy existing DataTable if initialized
    if ($.fn.dataTable.isDataTable('#zero_config')) {
        $('#zero_config').DataTable().destroy();
    }

    // Initialize DataTable
    var table = $('#zero_config').DataTable({
        "pageLength": 2000,
        "lengthMenu": [
            [10, 25, 50, 100, 2000],
            [10, 25, 50, 100, 2000]
        ],
        "scrollY": "700px",
        "scrollX": "700px",
        "scrollCollapse": true,
        "scroller": true,
        "processing": true,
        "serverSide": false
    });

    // Load column visibility settings from localStorage
    if (localStorage.getItem('columnVisibility')) {
        var visibilitySettings = JSON.parse(localStorage.getItem('columnVisibility'));
        visibilitySettings.forEach(function(setting, index) {
            table.column(index).visible(setting);
            $('.column-toggle[data-column="' + index + '"]').prop('checked', setting);
        });
    }

    // Save column visibility settings to localStorage
    function saveColumnVisibility() {
        var visibility = [];
        table.columns().every(function(index) {
            visibility.push(this.visible());
        });
        localStorage.setItem('columnVisibility', JSON.stringify(visibility));
    }

    // Handle individual column filtering
    $('#filter-book-number').on('keyup change', function() {
        table.column(1).search(this.value).draw();
    });

    $('#filter-name').on('keyup change', function() {
        table.column(2).search(this.value).draw();
    });

    $('#filter-phone').on('keyup change', function() {
        table.column(3).search(this.value).draw();
    });

    $('#filter-phone2').on('keyup change', function() {
        table.column(4).search(this.value).draw();
    });

    $('#filter-landline').on('keyup change', function() {
        table.column(5).search(this.value).draw();
    });

    $('#filter-country').on('keyup change', function() {
        table.column(6).search(this.value).draw();
    });

    $('#filter-city').on('keyup change', function() {
        table.column(7).search(this.value).draw();
    });

    $('#filter-governorate').on('keyup change', function() {
        table.column(8).search(this.value).draw();
    });

    $('#filter-address').on('keyup change', function() {
        table.column(9).search(this.value).draw();
    });

    $('#filter-email').on('keyup change', function() {
        table.column(10).search(this.value).draw();
    });

    $('#filter-delegate').on('keyup change', function() {
        table.column(11).search(this.value).draw();
    });

    $('#filter-subscription').on('keyup change', function() {
        table.column(12).search(this.value).draw();
    });

    $('#filter-code').on('keyup change', function() {
        table.column(13).search(this.value).draw();
    });

    $('#filter-fingerprint').on('keyup change', function() {
        table.column(14).search(this.value).draw();
    });

    $('#filter-classification1').on('keyup change', function() {
        table.column(15).search(this.value).draw();
    });

    $('#filter-classification2').on('keyup change', function() {
        table.column(16).search(this.value).draw();
    });

    $('#filter-classification3').on('keyup change', function() {
        table.column(17).search(this.value).draw();
    });

    $('#filter-status').on('keyup change', function() {
        table.column(18).search(this.value).draw();
    });

    // Handle column visibility toggle
    $('.column-toggle').on('change', function() {
        var columnIndex = $(this).data('column'); // Get the column index
        var column = table.column(columnIndex); // Get the column object

        // Toggle visibility based on checkbox state
        column.visible($(this).prop('checked'));

        // Save visibility settings
        saveColumnVisibility();
    });

    // Confirmation for deletion
    window.confirmEdit = function() {
        return confirm('هل أنت متأكد أنك تريد حذف العميل');
    };
});




