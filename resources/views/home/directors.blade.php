@extends('home.layouts._app')

@section('content')




    <!--/content-inner-section-->
    <div class="container">
        <div class="w3_content_agilleinfo_inner">
            <div class="agile_featured_movies">

                <h3 class="agile_w3_title" style="margin-top: 25px">Directors Of <span>Movies</span>
                    <form action="" style="float: revert;
                    max-width: 250px;
                    margin-top: 25px;
                    margin-bottom: 25px" >
                    <input name="Search2" class="form-control form-directors" type="search" placeholder="Search by director" style="margin-top: 5px;">
                    <input type="hidden" id="selector-directors" name="selector-directors" value="">
                </form>
                </h3>
                <!--/requested-movies-->
                <div class="wthree_agile-requested-movies">
                    @if ($directors->count() > 0)
                        @foreach ($directors as $item)
                            <div class="col-md-5 w3l-movie-gride-agile requested-movies" style="border: 3px solid #4FD3C4; margin-right: 15px;
                            border-radius: 15px;
                            padding: 25px;">
                                <a href="{{ route('directors.show', ['id' => $item->id]) }}" class="hvr-sweep-to-bottom">

                                </a>
                                <div class="mid-1 agileits_w3layouts_mid_1_home">
                                    <div class="w3l-movie-text">
                                        <h6><a href="{{ route('directors.show', ['id' => $item->id]) }}">{{ Str::of($item->name)->limit(25) }}
                                        <span style="float: right;
                                        color: #4FD3C4;"> {{$item->movies->count()}} <i class="fa fa-film"></i></span>
                                        </a>
                                        </h6>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                    @else
                        <h2 style="margin: 0 auto"><i class="fa fa-film"></i> No movies to show</h2>
                    @endif

                    <div class="clearfix"></div>
                </div>
                <!--//requested-movies-->
                <div class="blog-pagenat-wthree">
                    <ul>


                    </ul>

                    <!--//requested-movies-->
                    <h3 class="agile_w3_title"> Top  <span> Movies</span></h3>
                    <!--/movies-->
                    <div class="w3_agile_latest_movies">

                        <div id="owl-demo" class="owl-carousel owl-theme">
                            @foreach ($top_movies as $item)
                            <div class="item" style="margin: 0 25px;">
                                <div class="w3l-movie-gride-agile w3l-movie-gride-slider ">
                                    <a href="{{ route('movie.show', ['id'=>$item->id]) }}" class="hvr-sweep-to-bottom"><img src="{{$item->poster}}"
                                            title="Movies Pro" class="img-responsive" alt=" " />
                                        <div class="w3l-action-icon"><i class="fa fa-play-circle-o"
                                                aria-hidden="true"></i></div>
                                    </a>
                                    <div class="mid-1 agileits_w3layouts_mid_1_home">
                                        <div class="w3l-movie-text">
                                            <h6><a href="{{ route('movie.show', ['id'=>$item->id]) }}">{{Str::of($item->name)->limit(25)}} </a></h6>
                                        </div>
                                        <div class="mid-2 agile_mid_2_home">
                                            <p>{{$item->views}} <i class="fa fa-eye"></i></p>

                                            <div class="clearfix"></div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            @endforeach

                        </div>
                    </div>
                    <!--//movies-->
                </div>
            </div>
        </div>
    </div>
    <!--//content-inner-section-->


    @endsection
