// Main Custom JavaScript (main.js)
$(document).ready(function() {
    // Sidebar Toggle Logic
    $('#sidebarCollapse').on('click', function() {
        if ($(window).width() > 991.98) {
            $('body').toggleClass('sidebar-collapsed');
        } else {
            $('#sidebar').toggleClass('active');
            // Overlay effect for mobile can be added here
        }
    });

    // Close sidebar on mobile when clicking outside
    $(document).on('click', function(e) {
        if ($(window).width() <= 991.98) {
            if (!$(e.target).closest('#sidebar, #sidebarCollapse').length) {
                $('#sidebar').removeClass('active');
            }
        }
    });

    // Initialize Tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Number Counter Animation for stats
    $('.count-up').each(function () {
        $(this).prop('Counter',0).animate({
            Counter: $(this).text()
        }, {
            duration: 1500,
            easing: 'swing',
            step: function (now) {
                $(this).text(Math.ceil(now));
            }
        });
    });

    // Set Active State on Sidebar Link based on current URL
    var currentUrl = window.location.href;
    $('.sidebar-nav a').each(function() {
        if (currentUrl.includes($(this).attr('href')) && $(this).attr('href') !== '#') {
            $(this).addClass('active text-orange bg-white bg-opacity-10 fw-bold');
        }
    });

    // DataTables Config
    if ($('.datatable').length > 0) {
        $('.datatable').DataTable({
            responsive: true,
            language: {
                search: "",
                searchPlaceholder: "Search records...",
                lengthMenu: "Show _MENU_ entries"
            },
            drawCallback: function () {
                $('.dataTables_filter input').addClass('form-control form-control-sm');
                $('.dataTables_length select').addClass('form-select form-select-sm');
            }
        });
    }

    // Toggle Password Visibility (used in auth forms)
    window.togglePassword = function(inputId, iconId) {
        const resetPasswordInput = document.getElementById(inputId);
        const togglePasswordIcon = document.getElementById(iconId);
        if (resetPasswordInput && togglePasswordIcon) {
            if (resetPasswordInput.type === 'password') {
                resetPasswordInput.type = 'text';
                togglePasswordIcon.classList.remove('fa-eye-slash');
                togglePasswordIcon.classList.add('fa-eye');
            } else {
                resetPasswordInput.type = 'password';
                togglePasswordIcon.classList.remove('fa-eye');
                togglePasswordIcon.classList.add('fa-eye-slash');
            }
        }
    };
});
