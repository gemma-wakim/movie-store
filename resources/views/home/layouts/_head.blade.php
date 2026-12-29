<head>
    <title>myMovie</title>
    <!-- for-mobile-apps -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />

    <script type="application/x-javascript">
        addEventListener("load", function() {
            setTimeout(hideURLbar, 0);
        }, false);

        function hideURLbar() {
            window.scrollTo(0, 1);
        }
    </script>
    <!-- //for-mobile-apps -->
    <link href="{{ asset('home/css/bootstrap.css') }}" rel="stylesheet" type="text/css" media="all" />
    <link href="{{ asset('home/css/style.css') }}" rel="stylesheet" type="text/css" media="all" />
    <link rel="stylesheet" href="{{ asset('home/css/contactstyle.css') }}" type="text/css" media="all" />
    <link rel="stylesheet" href="{{ asset('home/css/faqstyle.css') }}" type="text/css" media="all" />
    <link href="{{ asset('home/css/single.css') }}" rel='stylesheet' type='text/css' />
    <link href="{{ asset('home/css/medile.css') }}" rel='stylesheet' type='text/css' />
    <!-- banner-slider -->
    <link href="{{ asset('home/css/jquery.slidey.min.css') }}" rel="stylesheet">
    <!-- //banner-slider -->
    <!-- pop-up -->
    <link href="{{ asset('home/css/popuo-box.css') }}" rel="stylesheet" type="text/css" media="all" />
    <!-- //pop-up -->
    <!-- font-awesome icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" />
    <link rel="stylesheet" href="{{ asset('home/css/font-awesome.min.css') }}" />
    <!-- //font-awesome icons -->
    <!-- js -->
    <script type="text/javascript" src="{{ asset('home/js/jquery-2.1.4.min.js') }}"></script>
    <!-- //js -->
    <!-- banner-bottom-plugin -->
    <link href="{{ asset('home/css/owl.carousel.css') }}" rel="stylesheet" type="text/css" media="all">
    <script src="{{ asset('home/js/owl.carousel.js') }}"></script>
    <script>
        $(document).ready(function() {
            $("#owl-demo").owlCarousel({

                autoPlay: 3000, //Set AutoPlay to 3 seconds

                items: 5,
                itemsDesktop: [640, 4],
                itemsDesktopSmall: [414, 3]

            });

        });
    </script>

    {{-- scrf --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- //banner-bottom-plugin -->
    <link href='//fonts.googleapis.com/css?family=Roboto+Condensed:400,700italic,700,400italic,300italic,300'
        rel='stylesheet' type='text/css'>
    <!-- start-smoth-scrolling -->
    <script type="text/javascript" src="{{ asset('home/js/move-top.js') }}"></script>
    <script type="text/javascript" src="{{ asset('home/js/easing.js') }}"></script>
    <script type="text/javascript">
        jQuery(document).ready(function($) {
            $(".scroll").click(function(event) {
                event.preventDefault();
                $('html,body').animate({
                    scrollTop: $(this.hash).offset().top
                }, 1000);
            });
        });
    </script>

    <style>
        .rating2 {
            float: left;
            border: none;
        }

        .rating2:not(:checked)>input {
            position: absolute;
            top: -9999px;
            clip: rect(0, 0, 0, 0);
        }

        .rating2:not(:checked)>label {
            float: right;
            width: 1em;
            padding: 0 .1em;
            overflow: hidden;
            white-space: nowrap;
            cursor: pointer;
            font-size: 200%;
            line-height: 1.2;
            color: #ddd;
        }

        .rating2:not(:checked)>label:before {
            content: '★ ';
        }

        .rating2>input:checked~label {
            color: #f70;
        }

        .rating2:not(:checked)>label:hover,
        .rating2:not(:checked)>label:hover~label {
            color: gold;
        }

        .rating2>input:checked+label:hover,
        .rating2>input:checked+label:hover~label,
        .rating2>input:checked~label:hover,
        .rating2>input:checked~label:hover~label,
        .rating2>label:hover~input:checked~label {
            color: #ea0;
        }

        .rating2>label:active {
            position: relative;
        }
    </style>
    <style>
        .social-btn-sp #social-links {

            margin: 0 auto;

            max-width: 500px;

        }

        .social-btn-sp #social-links ul li {

            display: inline-block;

        }

        .social-btn-sp #social-links ul li a {

            padding: 15px;

            border: 1px solid #ccc;

            margin: 1px;

            font-size: 30px;

        }

        table #social-links {

            display: inline-table;

        }

        table #social-links ul li {

            display: inline;

        }

        table #social-links ul li a {

            padding: 5px;

            border: 1px solid #ccc;

            margin: 1px;

            font-size: 15px;

            background: #e3e3ea;

        }
    </style>

    {{-- easy auto complete --}}

    <link href="{{ asset('plugins/easyautocomplete/easy-autocomplete.min.css') }}" rel="stylesheet">
    <style>
        .easy-autocomplete{
            max-width: 775px;
                margin: 0 auto;
        }
        .easy-autocomplete li{
            text-align: left !important;
        }

        .ss ul{margin-top: 40px !important;}
    </style>
</head>
