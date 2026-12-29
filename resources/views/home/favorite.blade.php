@extends('home.layouts._app')

@section('content')
    <!--/content-inner-section-->
    <div class="container">
        <div class="w3_content_agilleinfo_inner">
            <div class="agile_featured_movies" style="min-height: 60vh;">
                <h3 class="agile_w3_title" style="margin-top: 35PX;
                margin-bottom: 25px">FAVORITE</h3>
                <!--/requested-movies-->
                <div class="wthree_agile-requested-movies">
                    @if ($movies->count() > 0)
                        @foreach ($movies as $item)
                            <div class="col-md-2 w3l-movie-gride-agile requested-movies">
                                <a href="{{ route('movie.show', ['id' => $item->id]) }}" class="hvr-sweep-to-bottom"><img
                                        src="{{ $item->poster }}" title="Movies Pro" class="img-responsive"
                                        alt=" ">
                                    <div class="w3l-action-icon"><i class="fa fa-play-circle-o" aria-hidden="true"></i>
                                    </div>
                                </a>
                                <div class="mid-1 agileits_w3layouts_mid_1_home">
                                    <div class="w3l-movie-text">
                                        <h6><a
                                                href="{{ route('movie.show', ['id' => $item->id]) }}">{{ Str::of($item->name)->limit(25) }}</a>
                                        </h6>
                                    </div>
                                    <div class="mid-2 agile_mid_2_home">
                                        <p>{{ $item->views }} <i class="fa fa-eye"></i></p>
                                        <div class="block-stars">
                                            <ul class="w3l-ratings">
                                                @for ($i = 1; $i <= $item->rating; $i++)
                                                    <li><a href="#"><i class="fa fa-star" aria-hidden="true"></i></a>
                                                    </li>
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
                            </div>
                        @endforeach
                    @else
                        <h2 style="margin: 0 auto"><i class="fa fa-film"></i> No movies to show</h2>
                    @endif
                    <div class="clearfix"></div>
                </div>
                <ul>
                    {{ $movies->links() }}

                </ul>
                @if ($related->count() > 0)
                <h2>Related:</h2>
                <div class="w3_agile_banner_bottom_grid">
                    <div id="owl-demo" class="owl-carousel owl-theme">
                        @foreach ($related as $item)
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
                                                        <li><a href="#"><i class="fa fa-star" aria-hidden="true"></i></a>
                                                        </li>
                                                    @endfor
                                                    @for ($i = $item->rating; $i < 5; $i++)
                                                        <li><a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a>
                                                        </li>
                                                    @endfor
                                                </ul>
                                            </div>
                                            <div class="clearfix"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                    </div>
                </div>
                @endif

            </div>
        </div>
    </div>
    <!--//content-inner-section-->


@endsection
