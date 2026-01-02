<!-- CONTENT -->

<!-- FOOTER -->
<div class="footer">
    © 2026 Designed & Developed by Zanthium
</div>

<!-- JS -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="assets/vendor/metismenu/metisMenu.min.js"></script>
<script src="assets/plugins/common/common.min.js"></script>

<script>
$(document).ready(function(){

    // Initialize MetisMenu
    $('#menu').metisMenu({ toggle: false });

    // Open all submenus on desktop
    if(window.innerWidth >= 992){
        $('#menu .has-arrow').addClass('mm-active').next('ul').addClass('mm-show');
    }

    // Hamburger click for mobile
    $('#custom-hamburger').on('click', function(){
        $('body').toggleClass('menu-open'); // only affects mobile
    });

    // Overlay click closes menu
    $('.sidebar-overlay').on('click', function(){
        $('body').removeClass('menu-open');
    });

    // Hover submenu on collapsed desktop
    $('.nk-sidebar ul li.has-arrow').hover(function(){
        if($('body').hasClass('menu-toggle')){
            $(this).children('ul').stop(true,true).slideDown(200);
        }
    }, function(){
        if($('body').hasClass('menu-toggle')){
            $(this).children('ul').stop(true,true).slideUp(200);
        }
    });

    // Window resize
    $(window).resize(function(){
        if(window.innerWidth >= 992){
            $('#menu .has-arrow').addClass('mm-active').next('ul').addClass('mm-show');
            $('body').removeClass('menu-open'); // remove mobile menu class if resized to desktop
        } else {
            $('#menu .has-arrow').next('ul').removeClass('mm-show');
        }
    });

});

</script>
<script>
$(document).ready(function () {
    $('#example').DataTable({
        "pageLength": 10,          // ek page me records
        "lengthMenu": [5, 10, 25, 50, 100],
        "ordering": true,          // sorting
        "searching": true,         // search box
        "paging": true,            // pagination
        "info": true,              // showing entries text
        "responsive": true,
        "language": {
            "search": "Search:",
            "lengthMenu": "Show _MENU_ entries",
            "info": "Showing _START_ to _END_ of _TOTAL_ entries",
            "paginate": {
                "next": "Next",
                "previous": "Previous"
            }
        }
    });
});
</script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

</body>
</html>
