<!-- pop-up-box -->
<script src="{{ asset('home/js/jquery.magnific-popup.js') }}" type="text/javascript"></script>
<!--//pop-up-box -->
<div id="small-dialog" class="mfp-hide">
    <iframe src="https://player.vimeo.com/video/164819130?title=0&byline=0"></iframe>
</div>
<div id="small-dialog1" class="mfp-hide">
    <iframe src="https://player.vimeo.com/video/148284736"></iframe>
</div>
<div id="small-dialog2" class="mfp-hide">
    <iframe src="https://player.vimeo.com/video/165197924?color=ffffff&title=0&byline=0&portrait=0"></iframe>
</div>
<script>
    $(document).ready(function() {
        $('.w3_play_icon,.w3_play_icon1,.w3_play_icon2').magnificPopup({
            type: 'inline',
            fixedContentPos: false,
            fixedBgPos: true,
            overflowY: 'auto',
            closeBtnInside: true,
            preloader: false,
            midClick: true,
            removalDelay: 300,
            mainClass: 'my-mfp-zoom-in'
        });

    });
</script>
<!-- //Latest-tv-series -->
<!-- footer -->
<div class="footer">
    <div class="container">

        <div class="col-md-5 w3ls_footer_grid1_left">
            <p>&copy; 2022 Movies Store. All rights reserved | Design by Al-baath Student</p>
        </div>
        <div class="clearfix"> </div>
    </div>
</div>
<!-- //footer -->
<!-- Bootstrap Core JavaScript -->
<script src="{{ asset('home/js/bootstrap.min.js') }}"></script>
<script>
    $(document).ready(function() {
        $(".dropdown").hover(
            function() {
                $('.dropdown-menu', this).stop(true, true).slideDown("fast");
                $(this).toggleClass('open');
            },
            function() {
                $('.dropdown-menu', this).stop(true, true).slideUp("fast");
                $(this).toggleClass('open');
            }
        );
    });
</script>
<!-- //Bootstrap Core JavaScript -->
<!-- here stars scrolling icon -->
<script type="text/javascript">
    $(document).ready(function() {
        /*
            var defaults = {
            containerID: 'toTop', // fading element id
            containerHoverID: 'toTopHover', // fading element hover id
            scrollSpeed: 1200,
            easingType: 'linear'
            };
        */

        $().UItoTop({
            easingType: 'easeOutQuart'
        });

    });
</script>
<!-- //here ends scrolling icon -->


<script src="{{ asset('js/custom/movie.js') }}"></script>
{{-- player   js --}}
<script src="{{ asset('js/playerjs.js') }}"></script>

{{-- easy auto complete --}}
<script src="{{ asset('plugins/easyautocomplete/jquery.easy-autocomplete.min.js') }}"></script>

<script>
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });


    var options = {

        url: function(search) {

            return "/search/?search=" + search;
        },
        getValue: "name",
        template: {
            type: 'iconLeft',
            fields: {
                iconSrc: "poster",
            }
        },
        list: {
            onChooseEvent: function() {
                var value = $('.form-control[type="search"]').getSelectedItemData();
                var url = window.location.origin + "/movie/" + value
                    .id;
                window.location.replace(url);
            }
        }
    };
    $('.form-control[type="search"]').easyAutocomplete(options);

    var options2 = {

        url: function(search) {
            selector = document.getElementById("selector-category").value;
            return "/searchGenre/?search=" + search + "&category=" + selector;
        },
        getValue: "name",
        template: {
            type: 'iconLeft',
            fields: {
                iconSrc: "poster",
            }
        },
        list: {
            onChooseEvent: function() {
                var value = $('.form-category[type="search"]').getSelectedItemData();
                var url = window.location.origin + "/movie/" + value
                    .id;
                window.location.replace(url);
            }
        }
    };
    $('.form-category[type="search"]').easyAutocomplete(options2);

    var options3 = {

        url: function(search) {
            selector = document.getElementById("selector-country").value;
            return "/searchCountry/?search=" + search + "&country=" + selector;
        },
        getValue: "name",
        template: {
            type: 'iconLeft',
            fields: {
                iconSrc: "poster",
            }
        },
        list: {
            onChooseEvent: function() {
                var value = $('.form-country[type="search"]').getSelectedItemData();
                var url = window.location.origin + "/movie/" + value
                    .id;
                window.location.replace(url);
            }
        }
    };
    $('.form-country[type="search"]').easyAutocomplete(options3);

    var options4 = {

        url: function(search) {
            selector = document.getElementById("selector-directors").value;
            return "/searchDirectors/?search=" + search;
        },
        getValue: "name",
        list: {
            onChooseEvent: function() {
                var value = $('.form-directors[type="search"]').getSelectedItemData();
                var url = window.location.origin + "/directors/" + value
                    .id;
                window.location.replace(url);
            }
        }
    };
    $('.form-directors[type="search"]').easyAutocomplete(options4);

    var options5 = {

url: function(search) {
    selector = document.getElementById("selector-writers").value;
    return "/searchWriters/?search=" + search;
},
getValue: "name",
list: {
    onChooseEvent: function() {
        var value = $('.form-writers[type="search"]').getSelectedItemData();
        var url = window.location.origin + "/writers/" + value
            .id;
        window.location.replace(url);
    }
}
};
$('.form-writers[type="search"]').easyAutocomplete(options5);

var options6 = {

url: function(search) {
    selector = document.getElementById("selector-stars").value;
    return "/searchStars/?search=" + search;
},
getValue: "name",
list: {
    onChooseEvent: function() {
        var value = $('.form-stars[type="search"]').getSelectedItemData();
        var url = window.location.origin + "/stars/" + value
            .id;
        window.location.replace(url);
    }
}
};
$('.form-stars[type="search"]').easyAutocomplete(options6);

    $(document).ready(function() {
        $("#banner .movies").owlCarousel({
            loop: true,
            nav: false,
            items: 1,
            dots: false,
        });
        $(".listing .movies").owlCarousel({
            loop: true,
            nav: false,
            stagePadding: 50,
            responsive: {
                0: {
                    items: 1
                },
                600: {
                    items: 2
                },
                1000: {
                    items: 4
                }
            },
            dots: false,
            margin: 15,
            loop: true,
        });
    });
</script>
@stack('scripts')
