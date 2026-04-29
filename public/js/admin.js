$(document).ready(function() {
    // Sidebar Toggle
    $('#sidebarCollapse').on('click', function() {
        $('#sidebar').toggleClass('collapsed');
    });
    
    // Mobile Sidebar Toggle
    $('#sidebarToggle').on('click', function() {
        $('#sidebar').toggleClass('active');
    });
    
    // Close sidebar when clicking outside on mobile
    $(document).on('click', function(e) {
        if ($(window).width() <= 768) {
            if (!$(e.target).closest('#sidebar').length && !$(e.target).closest('#sidebarCollapse').length) {
                $('#sidebar').removeClass('active');
            }
        }
    });
    
    // Handle submenu toggles
    $('.sidebar .nav-link[data-bs-toggle="collapse"]').on('click', function() {
        if ($('#sidebar').hasClass('collapsed') && $(window).width() > 768) {
            $(this).attr('data-bs-toggle', '');
        } else {
            $(this).attr('data-bs-toggle', 'collapse');
        }
    });
});