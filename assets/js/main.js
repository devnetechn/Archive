$(document).ready(function() {
    // Sidebar toggle
    $('#sidebarToggle').on('click', function() {
        $('#wrapper').toggleClass('toggled');
    });

    // Initialize DataTables on tables with .data-table class
    if ($.fn.DataTable && $('.data-table').length) {
        $('.data-table').DataTable({
            responsive: true,
            pageLength: 10,
            order: [[0, 'desc']],
            language: {
                search: "Search:",
                lengthMenu: "Show _MENU_ entries",
                info: "Showing _START_ to _END_ of _TOTAL_ entries"
            }
        });
    }

    // Auto-hide alerts after 5 seconds
    setTimeout(function() {
        $('.alert').fadeOut('slow');
    }, 5000);

    // Confirm delete actions
    $(document).on('click', '.btn-delete', function(e) {
        if (!confirm('Are you sure you want to delete this item?')) {
            e.preventDefault();
        }
    });

    // Cascading dropdown: department -> program
    $('#department_id').on('change', function() {
        var deptId = $(this).val();
        var programSelect = $('#program_id');
        programSelect.html('<option value="">Loading...</option>');

        if (deptId) {
            $.get(BASE_URL + 'ajax/get-programs.php', { department_id: deptId }, function(data) {
                var options = '<option value="">-- Select Program --</option>';
                data.forEach(function(p) {
                    options += '<option value="' + p.id + '">' + p.code + ' - ' + p.name + '</option>';
                });
                programSelect.html(options);
            }, 'json');
        } else {
            programSelect.html('<option value="">-- Select Program --</option>');
        }
    });
});

// Global BASE_URL variable
var BASE_URL = '/capstone%20eko/';
