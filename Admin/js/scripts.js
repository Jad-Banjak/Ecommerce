/*!
    * Start Bootstrap - SB Admin v7.0.7 (https://startbootstrap.com/template/sb-admin)
    * Copyright 2013-2023 Start Bootstrap
    * Licensed under MIT (https://github.com/StartBootstrap/startbootstrap-sb-admin/blob/master/LICENSE)
    */
    // 
// Scripts
// 

window.addEventListener('DOMContentLoaded', event => {

    // Toggle the side navigation
    const sidebarToggle = document.body.querySelector('#sidebarToggle');
    if (sidebarToggle) {
        // Uncomment Below to persist sidebar toggle between refreshes
        // if (localStorage.getItem('sb|sidebar-toggle') === 'true') {
        //     document.body.classList.toggle('sb-sidenav-toggled');
        // }
        sidebarToggle.addEventListener('click', event => {
            event.preventDefault();
            document.body.classList.toggle('sb-sidenav-toggled');
            localStorage.setItem('sb|sidebar-toggle', document.body.classList.contains('sb-sidenav-toggled'));
        });
    }

});

// Bootstrap 5 modal bridge for legacy jQuery .modal() calls in admin pages
(function ($) {
    if (!$ || typeof bootstrap === 'undefined' || !bootstrap.Modal) {
        return;
    }
    $.fn.modal = function (action) {
        return this.each(function () {
            var instance = bootstrap.Modal.getOrCreateInstance(this);
            if (action === 'show') {
                instance.show();
            } else if (action === 'hide') {
                instance.hide();
            }
        });
    };
})(window.jQuery);
