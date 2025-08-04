<!DOCTYPE html>
<html lang="en">
<meta http-equiv="content-type" content="text/html;charset=utf-8" />

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
    <title>{{ $general->siteName($pageTitle ?? '') }}</title>
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0, shrink-to-fit=no"
        name="viewport" />

    <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700,200" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/aquawolf04/font-awesome-pro@5cd1511/css/all.css" crossorigin="anonymous">

    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/css/now-ui-dashboard.min5136.css?v1.0') }}" rel="stylesheet" />
    <link href="{{ asset('assets/css/theme.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/css/bootstrap-tagsinput.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/demo/demo.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/global/css/all.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/global/css/line-awesome.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/admin/css/vendor/bootstrap-toggle.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/admin/css/vendor/select2.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/anytime.css') }}" rel="stylesheet" />

    @stack('style-lib')
    @stack('style')

</head>

<body>


    <div class="wrapper">
        @include('admin.partials.sidenav')
        <div class="main-panel" id="main-panel">
            @include('admin.partials.topnav')
            
            <div class="panel-header panel-header-sm">
            </div>



            @yield('panel')
           
           
           
            <footer class="footer">
                <div class=" container-fluid ">
                    <nav>
                        
                    </nav>
                    <div class="copyright" id="copyright">
                       
                    </div>
                </div>
            </footer>


        </div>
    </div>

    <script src="{{ asset('assets/js/core/jquery.min.js') }} "></script>
    <script src="{{ asset('assets/js/core/popper.min.js') }} "></script>
    <script src="{{ asset('assets/js/core/bootstrap.min.js?v1.0') }} "></script>
    <script src="{{ asset('assets/js/plugins/perfect-scrollbar.jquery.min.js') }} "></script>
    <script src="{{ asset('assets/js/plugins/moment.min.js') }} "></script>
    <script src="{{ asset('assets/js/plugins/bootstrap-switch.js') }} "></script>

    <script src="{{ asset('assets/js/plugins/jquery.validate.min.js') }} "></script>

    <script src="{{ asset('assets/admin/js/vendor/select2.min.js') }}"></script>

    <script src="{{ asset('assets/js/plugins/anytime.js') }} "></script>

    <script src="{{ asset('assets/js/plugins/bootstrap-tagsinput.js') }} "></script>

    <script src="{{ asset('assets/admin/js/vendor/bootstrap-toggle.min.js') }}"></script>
    
    <script src="{{ asset('assets/js/plugins/nouislider.min.js') }} "></script>

    <script src="{{ asset('assets/js/plugins/chartjs.min.js') }} "></script>

    <script src="{{ asset('assets/js/plugins/bootstrap-notify.js') }} "></script>
    <script src="{{ asset('assets/js/now-ui-dashboard.min5136.js') }}" type="text/javascript"></script>

    @stack('script-lib')
    @include('partials.notify')


    <script src="{{ asset('assets/admin/js/nicEdit.js') }}"></script>

 {{-- LOAD NIC EDIT --}}
 <script>
        "use strict";

        function showAmount(number) {
            var str = number.toString().split(".");
            str[0] = str[0].replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            return str.join(".");
        }


        bkLib.onDomLoaded(function() {
            $(".nicEdit").each(function(index) {
                $(this).attr("id", "nicEditor" + index);
                new nicEditor({
                    fullPanel: true
                }).panelInstance('nicEditor' + index, {
                    hasPanel: true
                });
            });
        });

        (function($) {
            
             $(document).on('mouseover ', '.nicEdit-main,.nicEdit-panelContain', function() {
                $('.nicEdit-main').focus();
            });

            $('.table-responsive').on('click', '[data-toggle="dropdown"]', function(e) {
                const {
                    top,
                    left
                } = $(this).next(".dropdown-menu")[0].getBoundingClientRect();
                $(this).next(".dropdown-menu").css({
                    position: "fixed",
                    inset: "unset",
                    transform: "unset",
                    top: top + "px",
                    left: left + "px",
                });
            });

            if ($('.table-responsive').length) {
                $(window).on('scroll', function(e) {
                    $('.table-responsive .dropdown-menu').removeClass('show');
                    $('.table-responsive button[data-toggle="dropdown"]').removeClass('show');
                });
            }

        })(jQuery);
    </script>


    @stack('script')

</body>

</html>