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
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/aquawolf04/font-awesome-pro@5cd1511/css/all.css"
        crossorigin="anonymous">

    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/css/now-ui-dashboard.min5136.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/css/bootstrap-tagsinput.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/demo/demo.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/global/css/all.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/global/css/line-awesome.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/admin/css/vendor/bootstrap-toggle.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/admin/css/vendor/select2.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/anytime.css') }}" rel="stylesheet" />

    <style> 
        /* login css start */

.login-main {
  padding: 100px 0;
  background-size: cover;
  background-repeat: no-repeat;
  min-height: 100vh;
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  align-items: center;
  position: relative;
  z-index: 1;
  overflow: hidden;
  background-color: #3d2bfb;
}

@media (max-width: 575px) {
  .login-main {
    padding: 50px 0;
  }
}

.login-main::before {
  position: absolute;
  content: '';
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background-color: #1e157d;
  opacity: 0.57;
  z-index: -1;
}

.login-area {
  position: relative;
}

.login-area::after {
  position: absolute;
  content: '';
  width: 247px;
  height: 247px;
  right: -80px;
  top: -100px;
  border: 40px solid rgba(255, 255, 255, 0.31);
  box-sizing: border-box;
  filter: blur(2px);
  border-radius: 50%;
  -webkit-border-radius: 50%;
  -moz-border-radius: 50%;
  -ms-border-radius: 50%;
  -o-border-radius: 50%;
}

.login-wrapper {
  background: linear-gradient(#888, #000 80%);
  border-radius: 10px;
  -webkit-border-radius: 10px;
  -moz-border-radius: 10px;
  -ms-border-radius: 10px;
  -o-border-radius: 10px;
  overflow: hidden;
}

.login-wrapper__top {
  padding: 60px 30px 40px 30px;
  text-align: center;
  background-color:rgb(255, 255, 255);
  border-radius: 10px;
  -webkit-border-radius: 10px;
  -moz-border-radius: 10px;
  -ms-border-radius: 10px;
  -o-border-radius: 10px;
  position: relative;
  z-index: 1;
}

@media (max-width: 575px) {
  .login-wrapper__top {
    padding: 40px 15px;
  }
}

.login-wrapper__top::after {
  position: absolute;
  content: '';
  bottom: -24px;
  left: 5px;
  right: 5px;
  z-index: -1;
  border-width: 25px 256px 0px 256px;
  border-style: solid;
  border-color:rgb(255, 255, 255) transparent transparent transparent;
}

@media (max-width: 1399px) {
  .login-wrapper__top::after {
    border-width: 25px 218px 0px 218px;
  }
}


@media (max-width: 575px) {
  .login-wrapper__top::after {
    display: none;
  }
}

.login-wrapper__top .title {
  font-size: 30px;
  font-weight: 600;
}

@media (max-width: 575px) {
  .login-wrapper__top .title {
    font-size: 24px;
  }
}

@media (max-width: 360px) {
  .login-wrapper__top .title {
    font-size: 22px;
  }
}

.login-wrapper__top p {
  font-size: 17px;
}

@media (max-width: 575px) {
  .login-wrapper__top p {
    font-size: 14px;
  }
}

.login-wrapper__body {
  padding: 60px 40px 40px 40px;
}

@media (max-width: 575px) {
  .login-wrapper__body {
    padding: 30px 20px;
  }
}

.login-form label {
  color: rgba(255, 255, 255, 0.6);
  font-size: 16px;
  font-weight: 500;
}

.login-form label.form-check-label {
  font-size: 14px;
}

.login-form .form-control {
  height: 50px;
  border: 1px solid rgba(255, 255, 255, 0.3);
  color: #fff;
  font-size: 16px;
  padding: 20px;
}

.login-form .form-control::-webkit-input-placeholder {
  color: rgba(255, 255, 255, 0.31) !important;
}

.login-form .form-control::-moz-placeholder {
  color: rgba(255, 255, 255, 0.31) !important;
}

.login-form .form-control:-ms-input-placeholder {
  color: rgba(255, 255, 255, 0.31) !important;
}

.login-form .form-control:-moz-placeholder {
  color: rgba(255, 255, 255, 0.31) !important;
}

.login-form .form-control:focus {
  background-color: transparent;
  border-color:rgb(248, 248, 248);
}

.login-form .forget-text {
  color: rgba(255, 255, 255, 0.7);
  text-decoration: underline;
}

.login-form .forget-text:hover {
  color: #fff;
}

.login-form .cmn-btn {
  margin-top: 15px;
}

.cmn-btn {
  background-color:rgb(255, 255, 255);
  color: #000;
  height: 50px;
}

.cmn-btn:hover,
.btn:focus-visible,
.cmn-btn:active {
  background-color:rgb(255, 255, 255) !important;
  color: #fff !important;
  border-color: transparent !important;
}

.login-form .form-check {
  position: relative;
  padding-left: 0;
}

.login-form .form-check .form-check-input {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100% !important;
  margin-left: 0;
  opacity: 0;
}

.login-form .form-check .form-check-label {
  position: relative;
  padding-left: 25px;
}

.login-form .form-check .form-check-label::before {
  position: absolute;
  content: '';
  font-family: 'Line Awesome Free';
  font-weight: 900;
  top: 3px;
  left: 0;
  width: 15px;
  height: 15px;
  border: 1px solid #fff;
  border-radius: 3px;
  color: #fff;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 11px;
  transition: all 0.3s;
}

.login-form .form-check .form-check-input:checked~.form-check-label::before {
  content: '\f00c';
  background-color:rgb(255, 255, 255);
  border-color:rgb(255, 255, 255);
  color: #000;
}

/* login css end */
    </style>

    @stack('style-lib')
    @stack('style')

</head>

<body>


    <div class="wrapper">
        <div class="wrapper wrapper-full-page ">
            <!-- Navbar -->

            <!-- End Navbar -->
            <div class="full-page register-page section-image" filter-color="black">


                @yield('content')


                <footer class="footer">
                    <div class="container-fluid ">
                    
                    </div>
                </footer>


                <div class="full-page-background" style="">
                </div>


            </div>
        </div>
    </div>

    <script src="{{ asset('assets/js/core/jquery.min.js') }} "></script>
    <script src="{{ asset('assets/js/core/popper.min.js') }} "></script>
    <script src="{{ asset('assets/js/core/bootstrap.min.js') }} "></script>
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


    <script src="{{ asset('assets/admin/js/cu-modal.js') }}"></script>
    <script src="{{ asset('assets/admin/js/nicEdit.js') }}"></script>


    @stack('script')

</body>

</html>