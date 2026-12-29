@extends('home.layouts._app')

@section('content')
    <!-- banner -->
    <div id="slidey" style="display:none;">
        <ul>
            <li><img src="{{ asset('home/images/5.jpg') }}" alt=" ">
                <p class='title'>Tarzan</p>
                <p class='description'> Tarzan, having acclimated to life in London, is called back to his former home
                    in the jungle to investigate the activities at a mining encampment.</p>
            </li>
            <li><img src="{{ asset('home/images/2.jpg') }}" alt=" ">
                <p class='title'>Maximum Ride</p>
                <p class='description'>Six children, genetically cross-bred with avian DNA, take flight around the
                    country to discover their origins. Along the way, their mysterious past is ...</p>
            </li>
            <li><img src="{{ asset('home/images/3.jpg') }}" alt=" ">
                <p class='title'>Independence</p>
                <p class='description'>The fate of humanity hangs in the balance as the U.S. President and citizens
                    decide if these aliens are to be trusted ...or feared.</p>
            </li>
            <li><img src="{{ asset('home/images/4.jpg') }}" alt=" ">
                <p class='title'>Central Intelligence</p>
                <p class='description'>Bullied as a teen for being overweight, Bob Stone (Dwayne Johnson) shows up to
                    his high school reunion looking fit and muscular. Claiming to be on a top-secret ...</p>
            </li>
            <li><img src="{{ asset('home/images/6.jpg') }}" alt=" ">
                <p class='title'>Ice Age</p>
                <p class='description'>In the film's epilogue, Scrat keeps struggling to control the alien ship until
                    it crashes on Mars, destroying all life on the planet.</p>
            </li>
            <li><img src="{{ asset('home/images/7.jpg') }}" alt=" ">
                <p class='title'>X - Man</p>
                <p class='description'>In 1977, paranormal investigators Ed (Patrick Wilson) and Lorraine Warren come
                    out of a self-imposed sabbatical to travel to Enfield, a borough in north ...</p>
            </li>
        </ul>
    </div>
    <script src="{{ asset('home/js/jquery.slidey.js') }}"></script>
    <script src="{{ asset('home/js/jquery.dotdotdot.min.js') }}"></script>
    <script type="text/javascript">
        $("#slidey").slidey({
            interval: 8000,
            listCount: 5,
            autoplay: false,
            showList: true
        });
        $(".slidey-list-description").dotdotdot();
    </script>
    <!-- //banner -->
    <!-- banner-bottom -->
    <div class="banner-bottom">
        <div class="container">
            <div class="w3_agile_banner_bottom_grid">
                <div id="owl-demo" class="owl-carousel owl-theme">
                    @foreach ($latest_movies as $item)
                        <div class="item">
                            <div class="w3l-movie-gride-agile w3l-movie-gride-agile1">
                                <a href="{{ route('movie.show', $item->id) }}" class="hvr-shutter-out-horizontal"><img
                                        src="{{ $item->poster }}" title="album-name" class="img-responsive"
                                        alt=" " />
                                    <div class="w3l-action-icon"><i class="fa fa-play-circle" aria-hidden="true"></i>
                                    </div>
                                </a>
                                <div class="mid-1 agileits_w3layouts_mid_1_home">
                                    <div class="w3l-movie-text">
                                        <h6><a href="{{ route('movie.show', $item->id) }}">{{ $item->name }}</a></h6>
                                    </div>
                                    <div class="mid-2 agile_mid_2_home">
                                        <p>{{ $item->year }}</p>
                                        <div class="block-stars">
                                            <ul class="w3l-ratings">
                                                @for ($i = 1; $i <= $item->rating; $i++)
                                                    <li><a href="#"><i class="fa fa-star"
                                                                aria-hidden="true"></i></a></li>
                                                @endfor
                                                @for ($i = $item->rating; $i < 5; $i++)
                                                    <li><a href="#"><i class="fa fa-star-o"
                                                                aria-hidden="true"></i></a></li>
                                                @endfor
                                            </ul>
                                        </div>
                                        <div class="clearfix"></div>
                                    </div>
                                </div>
                                <div class="ribben">
                                    <p>NEW</p>
                                </div>
                            </div>
                        </div>
                    @endforeach

                </div>
            </div>
        </div>
    </div>
    <!-- //banner-bottom -->

    <!-- general -->
    <div class="general">
        <h4 class="latest-text w3_latest_text">TOP Movies</h4>
        <div class="container">
            <div class="bs-example bs-example-tabs" role="tabpanel" data-example-id="togglable-tabs">

                <div id="myTabContent" class="tab-content">
                    <div role="tabpanel" class="tab-pane fade active in" id="home" aria-labelledby="home-tab">
                        <div class="w3_agile_featured_movies">
                            @foreach ($top_movies as $item)
                                <div class="col-md-3 w3l-movie-gride-agile">
                                    <a href="{{ route('movie.show', $item->id) }}" class="hvr-shutter-out-horizontal"><img
                                            src="{{ $item->cover }}" title="album-name" class="img-responsive"
                                            alt=" " />
                                        <div class="w3l-action-icon"><i class="fa fa-play-circle"
                                                aria-hidden="true"></i></div>
                                    </a>
                                    <div class="mid-1 agileits_w3layouts_mid_1_home">
                                        <div class="w3l-movie-text">
                                            <h6><a href="{{ route('movie.show', $item->id) }}">{{ Str::of($item->name)->limit(25) }}</a></h6>
                                        </div>
                                        <div class="mid-2 agile_mid_2_home">
                                            <p>{{ $item->year }}</p>
                                            <div class="block-stars">
                                                <ul class="w3l-ratings">
                                                    @for ($i = 1; $i <= $item->rating; $i++)
                                                    <li><a href="#"><i class="fa fa-star"
                                                                aria-hidden="true"></i></a></li>
                                                @endfor
                                                @for ($i = $item->rating; $i < 5; $i++)
                                                    <li><a href="#"><i class="fa fa-star-o"
                                                                aria-hidden="true"></i></a></li>
                                                @endfor
                                                </ul>
                                            </div>
                                            <div class="clearfix"></div>
                                        </div>
                                    </div>
                                    <div class="ribben">
                                        <p>TOP</p>
                                    </div>
                                </div>
                            @endforeach
                            <div class="clearfix"> </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- //general -->
@endsection
