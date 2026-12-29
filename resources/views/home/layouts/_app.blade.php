<!DOCTYPE html>
<html lang="en">

@include('home.layouts._head')
<body>
    @include('home.layouts._header')

    @yield('content')
    
    @include('home.layouts._footer')
</body>

</html>
