(function() {
    'use strict';

    var sidebar = document.querySelector('#sidebar');
    var sidebarToggle = document.querySelector('.toggle-sidebar-btn');
    var backToTop = document.querySelector('.back-to-top');

    function toggleSidebar() {
        if (sidebar) {
            sidebar.classList.toggle('toggle-sidebar');
        }
    }

    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', toggleSidebar);
    }

    function toggleBackToTop() {
        if (backToTop) {
            if (window.scrollY > 300) {
                backToTop.style.display = 'flex';
            } else {
                backToTop.style.display = 'none';
            }
        }
    }

    if (backToTop) {
        backToTop.addEventListener('click', function(e) {
            e.preventDefault();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    window.addEventListener('scroll', toggleBackToTop);
    toggleBackToTop();

    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function(el) {
        return new bootstrap.Tooltip(el);
    });
})();
