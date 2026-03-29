$(document).ready(function() {
    // Cascading filter: department -> program
    $('#filterDepartment').on('change', function() {
        var deptId = $(this).val();
        var sel = $('#filterProgram');
        sel.html('<option value="">All Programs</option>');
        if (deptId) {
            $.get(BASE_URL + 'ajax/get-programs.php', { department_id: deptId }, function(data) {
                data.forEach(function(p) {
                    sel.append('<option value="' + p.id + '">' + p.code + ' - ' + p.name + '</option>');
                });
            }, 'json');
        }
    });

    // Search form submission
    $('#searchForm').on('submit', function(e) {
        e.preventDefault();
        performSearch();
    });

    // Clear filters
    $('#btnClear').on('click', function() {
        $('#searchQuery, #filterYear').val('');
        $('#filterDepartment, #filterProgram, #filterSemester').val('');
        location.reload();
    });

    function performSearch() {
        var params = {
            q: $('#searchQuery').val(),
            department_id: $('#filterDepartment').val(),
            program_id: $('#filterProgram').val(),
            academic_year: $('#filterYear').val(),
            semester: $('#filterSemester').val()
        };

        $('#projectsList').html('<div class="text-center py-4"><div class="spinner-border text-primary"></div></div>');

        $.get(BASE_URL + 'ajax/search-archive.php', params, function(html) {
            $('#projectsList').html(html);
        }).fail(function() {
            $('#projectsList').html('<div class="alert alert-danger">Error loading results.</div>');
        });
    }
});
