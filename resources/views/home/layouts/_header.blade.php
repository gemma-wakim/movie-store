<!-- header -->
<div class="header">
    <div class="container">
        <div class="w3layouts_logo col-md-4">
            <a href="/">
                <h1>myMovie<span>Store</span></h1>
            </a>
        </div>
        <div class="col-md-8" style="">
            <form action="" method="post" class="ss">
                <input class="form-control" type="search" name="Search" placeholder="Search"
                    style="max-width: 100%;
                float: left;
                min-height: 40px;" required="">
                {{-- <input type="submit" value="Go" style="outline: none;
                border: none;
                background: #212121;
                padding: 10px 0;
                font-size: 14px;
                color: #fff;
                width: 22%; float: left"> --}}
            </form>
        </div>
        <div class="clearfix"> </div>
    </div>
</div>
<!-- //header -->

<!-- bootstrap-pop-up -->
<div class="modal video-modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModal">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                Sign In & Sign Up
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                        aria-hidden="true">&times;</span></button>
            </div>
            <section>
                <div class="modal-body">
                    <div class="w3_login_module">
                        <div class="module form-module">
                            <div class="toggle"><i class="fa fa-times fa-pencil"></i>
                                <div class="tooltip">Click Me</div>
                            </div>
                            <div class="form">
                                <h3>Login to your account</h3>
                                <form action="{{ route('login') }}" method="post" id="loginForm">
                                    @csrf
                                    <input type="email" name="email" placeholder="E-mail" required=""
                                        class=" @error('email') is-invalid @enderror">

                                    @error('email')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                    <input type="password" class="@error('password') is-invalid @enderror"
                                        name="password" placeholder="Password" required="">

                                    @error('password')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                    <div class="tp">
                                        <input type="submit" value="LOGIN NOW">
                                    </div>
                                </form>
                            </div>
                            <div class="form">
                                <h3>Create an account</h3>
                                <form action="{{ route('register') }}" method="post" id="registerForm">
                                    @csrf
                                    <input type="text" name="name" placeholder="Name" required="">
                                    <span class="invalid-feedback" role="alert" id="nameError">
                                        <strong></strong>
                                    </span>
                                    <input type="email" name="email" placeholder="E-mail" required="">
                                    <span class="invalid-feedback" role="alert" id="emailError">
                                        <strong></strong>
                                    </span>
                                    <input type="password" name="password" placeholder="Password" required="">
                                    <span class="invalid-feedback" role="alert" id="passwordError">
                                        <strong></strong>
                                    </span>
                                    <input id="password-confirm" type="password" class=""
                                        name="password_confirmation" placeholder="Confirm password" required
                                        autocomplete="new-password">
                                    <div class="signin-rit">
                                        <span class="agree-checkbox">
                                            <label class="checkbox"><input type="checkbox" name="checkbox">I agree to
                                                your
                                                <a class="w3layouts-t" href="#" target="_blank">Terms of
                                                    Use</a> and <a class="w3layouts-t" href="#"
                                                    target="_blank">Privacy Policy</a></label>
                                        </span>
                                    </div>
                                    <div class="tp">
                                        <input type="submit" value="REGISTER">
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
</div>
<script>
    $('.toggle').click(function() {
        // Switches the Icon
        $(this).children('i').toggleClass('fa-pencil');
        // Switches the forms
        $('.form').animate({
            height: "toggle",
            'padding-top': 'toggle',
            'padding-bottom': 'toggle',
            opacity: "toggle"
        }, "slow");
    });
</script>
<!-- //bootstrap-pop-up -->
<!-- nav -->
<div class="movies_nav">
    <div class="container">
        <nav class="navbar navbar-default">
            <div class="navbar-header navbar-left">
                <button type="button" class="navbar-toggle collapsed" data-toggle="collapse"
                    data-target="#bs-example-navbar-collapse-1">
                    <span class="sr-only">Toggle navigation</span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
            </div>
            <!-- Collect the nav links, forms, and other content for toggling -->
            <div class="collapse navbar-collapse navbar-right" id="bs-example-navbar-collapse-1">
                <nav>
                    <ul class="nav navbar-nav">
                        <li class=" {{ Request::is('/') ? 'active' : '' }} "><a href="/">Home</a></li>
                        <li class="dropdown  {{ Request::is('genres/*') ? 'active' : '' }} ">
                            <a href="#" class="dropdown-toggle" data-toggle="dropdown">Genres <b
                                    class="caret"></b></a>
                            <ul class="dropdown-menu multi-column columns-3">
                                <li>
                                    @foreach ($genres as $item)
                                        <div class="col-sm-4">
                                            <ul class="multi-column-dropdown">
                                                <li><a
                                                        href="{{ route('movie.genres', $item->id) }}">{{ $item->name }}</a>
                                                </li>
                                            </ul>
                                        </div>
                                    @endforeach
                                    <div class="clearfix"></div>
                                </li>
                            </ul>
                        </li>
                        <li class="dropdown  {{ Request::is('country/*') ? 'active' : '' }} ">
                            <a href="#" class="dropdown-toggle " data-toggle="dropdown">Country <b
                                    class="caret"></b></a>
                            <ul class="dropdown-menu multi-column columns-3">
                                <li>
                                    @foreach ($countries as $item)
                                        <div class="col-sm-4">
                                            <ul class="multi-column-dropdown">
                                                <li><a
                                                        href="{{ route('movie.country', $item->id) }}">{{ $item->name }}</a>
                                                </li>
                                            </ul>
                                        </div>
                                    @endforeach
                                    <div class="clearfix"></div>
                                </li>
                            </ul>
                        </li>
                        <li>
                            <a href="{{ route('stars') }}">Stars</i></a>
                        </li>
                        <li>
                            <a href="{{ route('directors') }}">Directors</i></a>
                        </li>
                        <li>
                            <a href="{{ route('writers') }}">Writers</i></a>
                        </li>
                        @guest

                            <li><a href="#" data-toggle="modal" data-target="#myModal">Login</a></li>
                        @endguest
                        @auth
                            @if (Auth::user()->hasRole('super_admin|admin'))
                                <li><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            @endif
                            <li>
                                <a href="{{ route('favorite') }}"><i class="fa fa-heart"></i></a>
                            </li>
                            <li>
                                <a href="{{ route('logout') }}"
                                onclick="event.preventDefault();
                                 document.getElementById('logout-form').submit();">

                                <i style="" class="fa fa-power-off"></i>

                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </a>
                            </li>
                        @endauth
                    </ul>
                </nav>
            </div>
        </nav>
    </div>
</div>
<!-- //nav -->
