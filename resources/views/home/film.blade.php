@extends('home.layouts._app')

@section('content')
    <div class="container" style="margin-top: 50px; margin-bottom: 50px">
        <div class="">
            <div class="col-md-5 ">
                <h1>
                    {{ $movie->name }}</h1>
                <hr>
                <h2>Movie Story: <span style="font-size: 20px;
                    color: #4FD3C4;">
                        {{ $movie->description }}
                    </span>
                </h2>
                <h3 style="margin-top: 10px">{{ $movie->year }}</h3>
                <h4 class="text-uppercase  side-t-w3l-agile" style="margin-top: 15px; ">Rating: <Span class=" text-primary"
                        style="background: transparent;;">
                        <div class="block-stars">
                            <ul class="w3l-ratings">
                                @for ($i = 1; $i <= $movie->rating; $i++)
                                    <li><a href="#"><i class="fa fa-star" style="color: gold"
                                                aria-hidden="true"></i></a></li>
                                @endfor
                                @for ($i = $movie->rating; $i < 5; $i++)
                                    <li><a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a></li>
                                @endfor
                            </ul>
                        </div>
                    </Span>
                </h4>
                <h4 class="text-uppercase  side-t-w3l-agile" style="margin-top: 15px; ">Users Rating: <Span
                        class=" text-primary" style="background: transparent;;">
                        <div class="block-stars">
                            <ul class="w3l-ratings">
                                @for ($i = 1; $i <= $rating_average; $i++)
                                    <li><a href="#"><i class="fa fa-star" aria-hidden="true"></i></a></li>
                                @endfor
                                @for ($i = $rating_average; $i < 5; $i++)
                                    <li><a href="#"><i class="fa fa-star-o" aria-hidden="true"></i></a></li>
                                @endfor
                            </ul>
                        </div>
                    </Span>
                </h4>
                <hr>
                <h2>Genres: <span style="font-size: 20px;
                    color: #4FD3C4;">
                        @foreach ($movie->genres as $index => $item)
                            {{ $item->name }}

                            @if ($index < $movie->genres->count() - 1)
                                |
                            @endif
                        @endforeach
                    </span>
                </h2>
                <h3 style="margin-top: 15px">Directors: <span style="font-size: 20px;
                    color: #a902f4;">
                        @foreach ($movie->directors as $index => $item)
                            {{ $item->name }}

                            @if ($index < $movie->directors->count() - 1)
                                |
                            @endif
                        @endforeach
                    </span>
                </h3>
                <h3 style="margin-top: 5px">Writers: <span style="font-size: 20px;
                    color: #a902f4;margin-left: 18px;">
                        @foreach ($movie->writers as $index => $item)
                            {{ $item->name }}

                            @if ($index < $movie->writers->count() - 1)
                                |
                            @endif
                        @endforeach
                    </span>
                </h3>
                <h3 style="margin-top: 5px">Stars: <span style="font-size: 20px;
                    color: #a902f4;margin-left: 36px;">
                        @foreach ($movie->stars as $index => $item)
                            {{ $item->name }}

                            @if ($index < $movie->stars->count() - 1)
                                |
                            @endif
                        @endforeach
                    </span>
                </h3>
            </div>
            <div class="col-md-7">


                <div id="player"></div>

                <h5 style="margin-top: 25px; margin-bottom: 20px;">Share This :</h5>
                <div class="social-btn-sp" style="float: left">

                    {!! $shareButtons !!}

                </div>
                <div>
                    @auth
                        <a href="{{ route('download', ['id' => $movie->id]) }} " class="btn btn-success"
                            style="margin-bottom: 7px; margin-left: 35px"><i class="fa fa-download"
                                style="margin-right: 5px;"></i>
                        </a>

                        <a href="{{ route('movies.toggle_favorite', $movie->id) }}"
                            class="btn btn-danger text-capitalize movie__fav-btn" style="margin-bottom: 7px;">
                            <span
                                class="fa fa-heart movie__fav-icon movie-{{ $movie->id }} {{ $movie->is_favored ? 'text-danger' : '' }}"
                                style="margin-right: 5px;">
                            </span>
                        </a>
                    @endauth
                </div>
            </div>
            <div class="clearfix"></div>
        </div>
        <div class="col-lg-12">
            @auth
                <div class="form-singel">
                    <div class="rate-wrapper">
                        <div class="rate-label" style="padding-top: 8px;">Your
                            Rate:</div>
                        <div class="rate">

                            <form action="{{ route('rating') }}" method="POST">
                                @csrf
                                @method('POST')
                                <fieldset class="rating2">
                                    <input class="rating2" type="radio" id="star5" name="rating" value="5"
                                        {{ $rate == 5 ? 'checked' : '' }} />
                                    <label for="star5">5 stars</label>
                                    <input class="rating2" type="radio" id="star4" name="rating" value="4"
                                        {{ $rate == 4 ? 'checked' : '' }} />
                                    <label for="star4">4 stars</label>
                                    <input class="rating2" type="radio" id="star3" name="rating" value="3"
                                        {{ $rate == 3 ? 'checked' : '' }} />
                                    <label for="star3">3 stars</label>
                                    <input class="rating2" type="radio" id="star2" name="rating" value="2"
                                        {{ $rate == 2 ? 'checked' : '' }} />
                                    <label for="star2">2 stars</label>
                                    <input class="rating2" type="radio" id="star1" name="rating" value="1"
                                        {{ $rate == 1 ? 'checked' : '' }} />
                                    <label for="star1">1 star</label>
                                </fieldset>
                                <input class="rate_id" type="hidden" name="id" required=""
                                    value="{{ $movie->id }}">
                                {{-- <span class="review-no">422 reviews</span> --}}
                                {{-- <br /> --}}
                                {{-- <button class="btn btn-success" type="submit">Submit rating</button> --}}
                            </form>
                        </div>
                    </div>
                </div>
            @endauth
        </div>

        <div class="row" style="margin-top: 50px;margin-left: 18px;">
            <div class="form">
                @auth
                    <h2>LEAVE A COMMENT</h2>
                    <form method="post" action="{{ route('comment.store') }}">
                        @csrf
                        <div class="col-md-12" style="margin-top: 15px;">
                            <input type="hidden" name="movie_id" value="{{ $movie->id }}" />
                            <textarea class="form-control" style="margin-top: 15px;" placeholder="Message" name="comment" required=""></textarea>
                            <input class="btn btn-primary col-md-2" style="background-color: #4FD3C4; margin-top: 15px"
                                type="submit" value="SEND">
                        </div>
                        <div class="clearfix"> </div>
                    </form>
                @else
                    <h2 class="" style="color: #fe423f">Login to add comments & rate the movie.</h2>
                @endauth
            </div>
        </div>

        <div class="response" style="margin-top: 60px;">
            @if ($movie->comments->count() > 0)
                <h4 style="margin-bottom: 35px">Responses</h4>
            @endif
            @include('home.replies', ['comments' => $movie->comments, 'movie_id' => $movie->id])

        </div>

        <h2>Related:</h2>
        <div class="w3_agile_banner_bottom_grid">
            <div id="owl-demo" class="owl-carousel owl-theme">
                @foreach ($related_movies as $item)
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

        <h2>New uploaded:</h2>
        <div class="w3_agile_banner_bottom_grid">
            <div id="owl-demo" class="owl-carousel owl-theme" style="display: ruby !important">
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
    </div>

    <!--//content-inner-section-->

    @push('scripts')
        <script>
            @if ($movie->movie_path == 'public/movies_upload/1.mp4')
                var file =
                    "[Auto]{{ Storage::url('public/movies/1/1_0_100.m3u8') }}," +
                    "[360]{{ Storage::url('public/movies/1/1_0_100.m3u8') }}," +
                    "[480]{{ Storage::url('public/movies/1/1_1_250.m3u8') }}," +
                    "[720]{{ Storage::url('public/movies/1/1_2_500.m3u8') }}";
            @else
                var file =
                    "[Auto]{{ Storage::url('movies/' . $movie->id . '/' . $movie->id . '_0_100.m3u8') }}," +
                    "[360]{{ Storage::url('movies/' . $movie->id . '/' . $movie->id . '_0_100.m3u8') }}," +
                    "[480]{{ Storage::url('movies/' . $movie->id . '/' . $movie->id . '_1_250.m3u8') }}," +
                    "[720]{{ Storage::url('movies/' . $movie->id . '/' . $movie->id . '_2_500.m3u8') }}";
            @endif
            var player = new Playerjs({
                id: "player",
                file: file,
                poster: "{{ $movie->cover }}",
                default_quality: "Auto",
            });

            let viewsCounted = false;

            function PlayerjsEvents(event, id, data) {
                if (event == "duration") {
                    duration = data;
                }
                if (event == "time") {
                    time = data;
                }
                let percent = (time / duration) * 100;

                if (percent > 10 && !viewsCounted) {
                    $.ajax({
                        url: "{{ route('movies.increment_views', $movie->id) }}",
                        method: 'POST',
                        success: function() {
                            let views = parseInt($('#movie__views').html());
                            $('#movie__views').html(views + 1);
                            console.log('+');
                        },
                    }); //end of ajax call
                    viewsCounted = true;
                } //end of if
            } //end of player event function
        </script>
    @endpush


    @push('scripts')
        <script>
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $('input[type=radio][name=rating]').change(function(e) {
                e.preventDefault();
                // alert($('.rating:checked').val());
                $.ajax({
                    type: 'POST',
                    url: '/rating',
                    data: {
                        rating: $('.rating2:checked').val(),
                        id: $('.rate_id').val(),
                    },
                    success: function(response) {
                        alert("Your rate saved !");
                    }
                });
            });
        </script>

        <script>
            $(function() {
                function ratingEnable() {
                    $('#example-1to10').barrating('show', {
                        theme: 'bars-1to10'
                    });


                }

                ratingEnable();
            });
        </script>
    @endpush

    <!--/footer-bottom-->
@endsection
