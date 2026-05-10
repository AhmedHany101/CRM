$(document).ready(function() {
    var table = $('#zero_config').DataTable(); // Initialize DataTable

    // Load column visibility settings from localStorage
    if (localStorage.getItem('columnVisibility')) {
        var visibilitySettings = JSON.parse(localStorage.getItem('columnVisibility'));
        visibilitySettings.forEach(function(setting, index) {
            table.column(index).visible(setting);
            $('.column-toggle[data-column="' + index + '"]').prop('checked', setting);
        });
    }

    // Toggle column visibility when checkboxes are clicked
    $('.column-toggle').on('change', function() {
        var column = table.column($(this).data('column'));
        column.visible($(this).prop('checked'));

        // Save the updated visibility settings
        saveColumnVisibility();
    });

    // Save column visibility settings to localStorage
    function saveColumnVisibility() {
        var visibility = [];
        table.columns().every(function(index) {
            visibility.push(this.visible());
        });
        localStorage.setItem('columnVisibility', JSON.stringify(visibility));
    }
});
