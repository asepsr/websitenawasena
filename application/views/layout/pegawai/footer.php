</div><!-- /#right-panel -->
<!-- Right Panel -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    var groups = document.querySelectorAll('#left-panel .sidebar-group');

    function closeGroup(group) {
        group.classList.remove('open');
        var menu = group.querySelector('.sidebar-submenu');
        var toggle = group.querySelector('.sidebar-toggle');
        if (menu) {
            menu.classList.remove('show');
        }
        if (toggle) {
            toggle.setAttribute('aria-expanded', 'false');
        }
    }

    groups.forEach(function (group) {
        closeGroup(group);
        var toggle = group.querySelector('.sidebar-toggle');
        if (!toggle) {
            return;
        }

        toggle.addEventListener('click', function (event) {
            event.preventDefault();
            var wasOpen = group.classList.contains('open');
            groups.forEach(closeGroup);

            if (!wasOpen) {
                group.classList.add('open');
                var menu = group.querySelector('.sidebar-submenu');
                if (menu) {
                    menu.classList.add('show');
                }
                toggle.setAttribute('aria-expanded', 'true');
            }
        });
    });

    function normalizePath(path) {
        var normalized = path.replace(/\/+$/, '');
        return normalized || '/';
    }

    var currentPath = normalizePath(window.location.pathname);
    var activeLink = null;
    var activePathLength = -1;

    document.querySelectorAll('#left-panel a.sidebar-link[href]').forEach(function (link) {
        var linkPath = normalizePath(new URL(link.href, window.location.href).pathname);
        var isExactOrChildPath = currentPath === linkPath || currentPath.indexOf(linkPath + '/') === 0;

        if (isExactOrChildPath && linkPath.length > activePathLength) {
            activeLink = link;
            activePathLength = linkPath.length;
        }
    });

    if (activeLink) {
        activeLink.classList.add('active');
        var activeGroup = activeLink.closest('.sidebar-group');
        if (activeGroup) {
            activeGroup.classList.add('open');
            var activeMenu = activeGroup.querySelector('.sidebar-submenu');
            var activeToggle = activeGroup.querySelector('.sidebar-toggle');
            if (activeMenu) {
                activeMenu.classList.add('show');
            }
            if (activeToggle) {
                activeToggle.setAttribute('aria-expanded', 'true');
            }
        }
    }
});
</script>

<script src="<?= base_url() ?>assets/dashboard/vendors/jquery/dist/jquery.min.js"></script>
<script src="<?= base_url() ?>assets/dashboard/vendors/popper.js/dist/umd/popper.min.js"></script>
<script src="<?= base_url() ?>assets/dashboard/vendors/bootstrap/dist/js/bootstrap.min.js"></script>
<script src="<?= base_url() ?>assets/dashboard/assets/js/main.js"></script>


<script src="<?= base_url() ?>assets/dashboard/vendors/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="<?= base_url() ?>assets/dashboard/vendors/datatables.net-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="<?= base_url() ?>assets/dashboard/vendors/datatables.net-buttons/js/dataTables.buttons.min.js"></script>
<script src="<?= base_url() ?>assets/dashboard/vendors/datatables.net-buttons-bs4/js/buttons.bootstrap4.min.js"></script>
<script src="<?= base_url() ?>assets/dashboard/vendors/jszip/dist/jszip.min.js"></script>
<script src="<?= base_url() ?>assets/dashboard/vendors/pdfmake/build/pdfmake.min.js"></script>
<script src="<?= base_url() ?>assets/dashboard/vendors/pdfmake/build/vfs_fonts.js"></script>
<script src="<?= base_url() ?>assets/dashboard/vendors/datatables.net-buttons/js/buttons.html5.min.js"></script>
<script src="<?= base_url() ?>assets/dashboard/vendors/datatables.net-buttons/js/buttons.print.min.js"></script>
<script src="<?= base_url() ?>assets/dashboard/vendors/datatables.net-buttons/js/buttons.colVis.min.js"></script>
<script src="<?= base_url() ?>assets/dashboard/assets/js/init-scripts/data-table/datatables-init.js"></script>


</body>

</html>