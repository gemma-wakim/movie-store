<!DOCTYPE html>
<html lang="en">

@include('admin.layouts._head')
@include('admin.layouts._header')
<!-- Navbar -->

<body class="animsition">
    <div class="page-wrapper">
        <!-- MAIN CONTENT-->
        <div class="main-content">
            <div class="section__content section__content--p30">
                <div class="container-fluid">
                    @yield('content')

                </div>
            </div>
        </div>
    </div>
    </div>
    @include('admin.layouts._footer')
</body>

</html>
<!-- end document-->
