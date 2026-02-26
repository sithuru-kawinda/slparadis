        </div> <!-- .admin-content -->
        </div> <!-- .admin-main -->

        <!-- Scripts -->
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.js"></script>

        <script>
// Auto‑hide alerts after 5 seconds
setTimeout(function() {
    document.querySelectorAll('.alert').forEach(function(alert) {
        alert.style.transition = 'opacity 0.5s';
        alert.style.opacity = '0';
        setTimeout(() => alert.remove(), 500);
    });
}, 5000);

<
!--Scripts-- >
<
script src = "https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" >
        </script>
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.js"></script>
        <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

        <script>
// Initialize AOS
AOS.init({
    duration: 800,
    once: true,
    disable: window.innerWidth < 768
});

// Sidebar functionality
function toggleSidebar() {
    const sidebar = document.getElementById('adminSidebar');
    const backdrop = document.querySelector('.sidebar-backdrop');

    sidebar.classList.toggle('active');
    backdrop.classList.toggle('active');

    // Prevent body scroll when sidebar is open on mobile
    if (window.innerWidth <= 768) {
        document.body.style.overflow = sidebar.classList.contains('active') ? 'hidden' : '';
    }
}

function toggleSidebarCollapse() {
    const sidebar = document.getElementById('adminSidebar');
    const main = document.getElementById('adminMain');
    const icon = document.getElementById('collapseIcon');

    sidebar.classList.toggle('collapsed');
    main.classList.toggle('sidebar-collapsed');

    if (sidebar.classList.contains('collapsed')) {
        icon.classList.remove('fa-chevron-left');
        icon.classList.add('fa-chevron-right');
    } else {
        icon.classList.remove('fa-chevron-right');
        icon.classList.add('fa-chevron-left');
    }

    // Store preference in localStorage
    localStorage.setItem('sidebarCollapsed', sidebar.classList.contains('collapsed'));
}

// Load sidebar preference
document.addEventListener('DOMContentLoaded', function() {
    const collapsed = localStorage.getItem('sidebarCollapsed') === 'true';
    if (collapsed && window.innerWidth > 768) {
        document.getElementById('adminSidebar').classList.add('collapsed');
        document.getElementById('adminMain').classList.add('sidebar-collapsed');
        document.getElementById('collapseIcon').classList.remove('fa-chevron-left');
        document.getElementById('collapseIcon').classList.add('fa-chevron-right');
    }
});

// Close sidebar when clicking on backdrop
document.querySelector('.sidebar-backdrop').addEventListener('click', function() {
    toggleSidebar();
});

// Handle window resize
let resizeTimer;
window.addEventListener('resize', function() {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(function() {
        if (window.innerWidth > 768) {
            document.getElementById('adminSidebar').classList.remove('active');
            document.querySelector('.sidebar-backdrop').classList.remove('active');
            document.body.style.overflow = '';
        }
    }, 250);
});

// Auto-dismiss alerts after 5 seconds
setTimeout(function() {
    document.querySelectorAll('.alert').forEach(function(alert) {
        const bsAlert = new bootstrap.Alert(alert);
        bsAlert.close();
    });
}, 5000);

// Touch device optimizations
if ('ontouchstart' in window) {
    document.documentElement.style.setProperty('--btn-min-height', '44px');

    // Prevent zoom on double tap
    document.addEventListener('touchstart', function(event) {
        if (event.touches.length > 1) {
            event.preventDefault();
        }
    }, {
        passive: false
    });
}

// Smooth scroll for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// Add loading state to buttons on click
document.querySelectorAll('.btn-admin').forEach(button => {
    button.addEventListener('click', function(e) {
        if (this.href && !this.classList.contains('no-loading')) {
            this.classList.add('loading');
        }
    });
});

// Handle orientation change
window.addEventListener('orientationchange', function() {
    setTimeout(function() {
        window.scrollTo(0, 0);
        if (window.innerWidth > 768) {
            document.getElementById('adminSidebar').classList.remove('active');
            document.querySelector('.sidebar-backdrop').classList.remove('active');
        }
    }, 100);
});

// Initialize tooltips
const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
tooltipTriggerList.map(function(tooltipTriggerEl) {
    return new bootstrap.Tooltip(tooltipTriggerEl);
});

// Initialize popovers
const popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
popoverTriggerList.map(function(popoverTriggerEl) {
    return new bootstrap.Popover(popoverTriggerEl);
});

// DataTable default settings
if ($.fn.DataTable) {
    $.extend(true, $.fn.DataTable.defaults, {
        language: {
            search: "Search:",
            lengthMenu: "Show _MENU_ entries",
            info: "Showing _START_ to _END_ of _TOTAL_ entries",
            paginate: {
                first: "First",
                last: "Last",
                next: "Next",
                previous: "Previous"
            }
        },
        responsive: true,
        pageLength: 25
    });
}

// Summernote default settings
if ($.fn.summernote) {
    $.extend(true, $.fn.summernote.defaults, {
        height: window.innerWidth < 768 ? 200 : 300,
        minHeight: window.innerWidth < 768 ? 200 : 300,
        toolbar: [
            ['style', ['style']],
            ['font', ['bold', 'underline', 'italic', 'clear']],
            ['fontname', ['fontname']],
            ['color', ['color']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['table', ['table']],
            ['insert', ['link', 'picture', 'video']],
            ['view', ['fullscreen', 'codeview', 'help']]
        ],
        dialogsInBody: true,
        dialogsFade: true
    });
}

// Handle escape key to close sidebar
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && document.getElementById('adminSidebar').classList.contains('active')) {
        toggleSidebar();
    }
});

// Prevent body scroll when modal is open
document.addEventListener('shown.bs.modal', function() {
    document.body.style.overflow = 'hidden';
});

document.addEventListener('hidden.bs.modal', function() {
    document.body.style.overflow = '';
});
        </script>
        </body>

        </html>