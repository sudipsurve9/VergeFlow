(function () {
    document.querySelectorAll('[data-dismiss="alert"]').forEach(function (el) {
        el.setAttribute('data-bs-dismiss', 'alert');
    });
    document.querySelectorAll('[data-dismiss="modal"]').forEach(function (el) {
        el.setAttribute('data-bs-dismiss', 'modal');
    });
    document.querySelectorAll('[data-toggle="modal"]').forEach(function (el) {
        el.setAttribute('data-bs-toggle', 'modal');
        var target = el.getAttribute('data-target');
        if (target) {
            el.setAttribute('data-bs-target', target);
        }
    });
    document.querySelectorAll('[data-toggle="dropdown"]').forEach(function (el) {
        el.setAttribute('data-bs-toggle', 'dropdown');
    });
    document.querySelectorAll('[data-toggle="collapse"]').forEach(function (el) {
        el.setAttribute('data-bs-toggle', 'collapse');
        var target = el.getAttribute('data-target');
        if (target) {
            el.setAttribute('data-bs-target', target);
        }
    });
    document.querySelectorAll('.alert .close').forEach(function (el) {
        el.addEventListener('click', function () {
            var alert = el.closest('.alert');
            if (alert) {
                alert.remove();
            }
        });
    });
})();
