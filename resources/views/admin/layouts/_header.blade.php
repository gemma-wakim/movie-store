<!-- HEADER MOBILE-->
<header class="header-mobile d-block d-lg-none">
    <div class="header-mobile__bar">
        <div class="container-fluid">
            <div class="header-mobile-inner">
                <a class="logo" href="{{ route('home') }}">
                    myMovie
                </a>
                <button class="hamburger hamburger--slider" type="button">
                    <span class="hamburger-box">
                        <span class="hamburger-inner"></span>
                    </span>
                </button>
            </div>
        </div>
    </div>
    <nav class="navbar-mobile">
        <div class="container-fluid">
            <ul class="navbar-mobile__list list-unstyled">
                <li class="has-sub">
                    <a class="js-arrow" href="{{ route('admin.dashboard') }}">
                        <i class="fas fa-tachometer-alt"></i>Dashboard</a>

                </li>
                <li>
                    <a href="{{ route('admin.genres.index') }}">
                        <i class="fa fa-table"></i>Genres</a>
                </li>
                <li>
                    <a href="{{ route('admin.countries.index') }}">
                        <i class="fa fa-location-arrow"></i>Countries</a>
                </li>
                <li>
                    <a href="{{ route('admin.movies.index') }}">
                        <i class="fa fa-film"></i>Movies</a>
                </li>
                <li>
                    <a href="{{ route('admin.users.index') }}">
                        <i class="fa fa-user"></i>Users</a>
                </li>

                <li class="{{ Request::is('admin/writers*') ? 'active' : '' }} ">
                    <a href="{{ route('admin.writers.index') }}">
                        <i class="fa fa-edit"></i>Writers</a>
                </li>
                <li class="{{ Request::is('admin/directors*') ? 'active' : '' }} ">
                    <a href="{{ route('admin.directors.index') }}">
                        <i class="fa fa-video"></i>Directos</a>
                </li>
                <li class="{{ Request::is('admin/stars*') ? 'active' : '' }} ">
                    <a href="{{ route('admin.stars.index') }}">
                        <i class="fa fa-users"></i>Stars</a>
                </li>
                <li>
                    <a href="{{ route('admin.reports') }}">
                        <i class="fa fa-ban"></i>Reports</a>
                </li>

            </ul>
        </div>
    </nav>
</header>
<!-- END HEADER MOBILE-->

<!-- MENU SIDEBAR-->
<aside class="menu-sidebar d-none d-lg-block">
    <div class="logo">
        <a href="/">
            myMovie
        </a>
    </div>
    <div class="menu-sidebar__content js-scrollbar1">
        <nav class="navbar-sidebar">
            <ul class="list-unstyled navbar__list">
                <li class=" {{ Request::is('admin/dashboard') ? 'active' : '' }}  has-sub">
                    <a class="js-arrow" href="{{ route('admin.dashboard') }}">
                        <i class="fas fa-tachometer-alt"></i>Dashboard</a>

                <li class="{{ Request::is('admin/genres*') ? 'active' : '' }} ">
                    <a href="{{ route('admin.genres.index') }}">
                        <i class="fa fa-table"></i>Genres</a>
                </li>
                <li class="{{ Request::is('admin/countries*') ? 'active' : '' }}  ">
                    <a href="{{ route('admin.countries.index') }}">
                        <i class="fa fa-location-arrow"></i>Countries</a>
                </li>
                <li class="{{ Request::is('admin/movies*') ? 'active' : '' }} ">
                    <a href="{{ route('admin.movies.index') }}">
                        <i class="fa fa-film"></i>Movies</a>
                </li>
                <li class="{{ Request::is('admin/writers*') ? 'active' : '' }} ">
                    <a href="{{ route('admin.writers.index') }}">
                        <i class="fa fa-edit"></i>Writers</a>
                </li>
                <li class="{{ Request::is('admin/directors*') ? 'active' : '' }} ">
                    <a href="{{ route('admin.directors.index') }}">
                        <i class="fa fa-video"></i>Directos</a>
                </li>
                <li class="{{ Request::is('admin/stars*') ? 'active' : '' }} ">
                    <a href="{{ route('admin.stars.index') }}">
                        <i class="fa fa-users"></i>Stars</a>
                </li>
                <li class="{{ Request::is('admin/users*') ? 'active' : '' }} ">
                    <a href="{{ route('admin.users.index') }}">
                        <i class="fa fa-user"></i>Users</a>
                </li>
                <li class="{{ Request::is('admin/reports') ? 'active' : '' }} ">
                    <a href="{{ route('admin.reports') }}">
                        <i class="fa fa-ban"></i>Reports</a>
                </li>
            </ul>
        </nav>
    </div>
</aside>
<!-- END MENU SIDEBAR-->

<!-- PAGE CONTAINER-->
<div class="page-container">
    <!-- HEADER DESKTOP-->
    <header class="header-desktop">
        <div class="section__content section__content--p30" style="left: unset !important;">
            <div class="container-fluid">
                <div class="header-wrap">

                    <div class="header-button">

                        <div class="account-wrap">
                            <div class="account-item clearfix js-item-menu">

                                <div class="content">
                                    <a class="js-acc-btn" href="#">{{Auth::user()->name}}</a>
                                </div>
                                <div class="account-dropdown js-dropdown">


                                    <div class="account-dropdown__footer">

                    <a class="dropdown-item" href="{{ route('logout') }}"
                   onclick="event.preventDefault();
                                 document.getElementById('logout-form').submit();">

                    <i class="zmdi zmdi-power"></i> {{ __('Logout') }}

                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
                </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <!-- HEADER DESKTOP-->
