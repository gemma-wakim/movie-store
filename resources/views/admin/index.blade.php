@extends('admin.layouts._app')

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="overview-wrap">
                <h2 class="title-1">overview</h2>

            </div>
        </div>
    </div>
    <div class="row m-t-25">
        <div class="col-sm-6 col-lg-3">
            <div class="overview-item overview-item--c1">
                <div class="overview__inner">
                    <div class="overview-box clearfix">
                        <div class="icon">
                            <i class="zmdi zmdi-account-o"></i>
                        </div>
                        <div class="text">
                            <h2>{{$users}}  </h2>
                            <span>members</span>
                        </div>
                    </div>
                    <div class="overview-chart">
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="overview-item overview-item--c2">
                <div class="overview__inner">
                    <div class="overview-box clearfix">
                        <div class="icon">
                            <i class="fa fa-film"></i>
                        </div>
                        <div class="text">
                            <h2> {{$movies}} </h2>
                            <span>Movies</span>
                        </div>
                    </div>
                    <div class="overview-chart">
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="overview-item overview-item--c3">
                <div class="overview__inner">
                    <div class="overview-box clearfix">
                        <div class="icon">
                            <i class="fa fa-table"></i>
                        </div>
                        <div class="text">
                            <h2>{{$genres}}</h2>
                            <span>genres</span>
                        </div>
                    </div>
                    <div class="overview-chart">
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="overview-item overview-item--c4">
                <div class="overview__inner">
                    <div class="overview-box clearfix">
                        <div class="icon">
                            <i class="fa fa-location-arrow"></i>
                        </div>
                        <div class="text">
                            <h2>{{$countries}} </h2>
                            <span>Countries</span>
                        </div>
                    </div>
                    <div class="overview-chart">
                    </div>
                </div>
            </div>
        </div>
        {{--  --}}

        <div class="col-sm-6 col-lg-3">
            <div class="overview-item overview-item--c4" style="background-image: -webkit-linear-gradient(90deg, #0047b6 0%, #e3815b 100%);">
                <div class="overview__inner">
                    <div class="overview-box clearfix">
                        <div class="icon">
                            <i class="fa fa-video"></i>
                        </div>
                        <div class="text">
                            <h2>{{$directors}} </h2>
                            <span>Directors</span>
                        </div>
                    </div>
                    <div class="overview-chart">
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-lg-3">
            <div class="overview-item overview-item--c4" style="background-image: -webkit-linear-gradient(90deg, #b6aa45 0%, #e35b94 100%);">
                <div class="overview__inner">
                    <div class="overview-box clearfix">
                        <div class="icon">
                            <i class="fa fa-edit"></i>
                        </div>
                        <div class="text">
                            <h2>{{$writers}} </h2>
                            <span>Writers</span>
                        </div>
                    </div>
                    <div class="overview-chart">
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-lg-3">
            <div class="overview-item overview-item--c4" style="background-image: -webkit-linear-gradient(90deg, #45b649 0%, #5be377 100%);">
                <div class="overview__inner">
                    <div class="overview-box clearfix">
                        <div class="icon">
                            <i class="fa fa-users"></i>
                        </div>
                        <div class="text">
                            <h2>{{$stars}} </h2>
                            <span>Stars</span>
                        </div>
                    </div>
                    <div class="overview-chart">
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-lg-3">
            <div class="overview-item overview-item--c4" style="background-image: -webkit-linear-gradient(90deg, #b6458a 0%, #e3685b 100%) !important;">
                <div class="overview__inner">
                    <div class="overview-box clearfix">
                        <div class="icon">
                            <i class="fa fa-ban"></i>
                        </div>
                        <div class="text">
                            <h2>{{$reports}} </h2>
                            <span>Reports</span>
                        </div>
                    </div>
                    <div class="overview-chart">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="copyright">
                <p>Copyright © 2022 Albaath-students
                </p>
            </div>
        </div>
    </div>
    <!-- END MAIN CONTENT-->
    <!-- END PAGE CONTAINER-->
@endsection
