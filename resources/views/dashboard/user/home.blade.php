@extends('layouts.header')
@section('content')
@include('sweetalert::alert')
<div class="row layout-top-spacing">
    <div class="col-xl-5 col-lg-12 col-md-12 col-sm-12 col-12 layout-spacing">
        <div class="widget widget-one">
            <div class="widget-heading">
                <h6 class="">Help About the system functionality</h6>
            </div>
            <div class="w-chart">
            This system is designed for forest farmer that help them to register and asking permission for
                harvesting forest and also help he/she to get the document for harvesting forest.It can notify
                farmer about incoming event and activities.
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-12 layout-spacing">
        <div class="widget widget-account-invoice-two">
            <div class="widget-content">
                <div class="account-box">
                    <div class="info">

                        <h5 class="">Yearly permissions</h5>
                        <p class="inv-balance">  <?php
                         $countPermission=
                         $data=DB::table('payments')
                            ->join('forests', 'forests.id','payments.forest_id')
                            ->join('citisens', 'citisens.id', 'forests.citizen_id')
                            ->where('payments.status','successful')
                            ->where('forests.citizen_id',Auth::guard('web')->user()->id)
                            ->orderByDesc('payments.id')
                            ->whereYear('payments.created_at', date('Y'))
                            ->count();?>
                      {{ $countPermission }}</p></p>
                    </div>
                    <div class="acc-action">
                        <div class="">

                            <a href="javascript:void(0);"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-plus"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>Permissions failled to pay</a>
                        </div>
                        <a href="javascript:void(0);"> <?php
                        $countPermission=
                        $data=DB::table('payments')
                            ->join('forests', 'forests.id','payments.forest_id')
                            ->join('citisens', 'citisens.id', 'forests.citizen_id')
                            ->where('payments.status','successful')
                            ->where('forests.citizen_id',Auth::guard('web')->user()->id)
                            ->orderByDesc('payments.id')
                            ->count();
                        ?>{{ $countPermission }}</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-lg-6 col-md-6 col-sm-6 col-12 layout-spacing">
        <div class="widget widget-card-four">
            <div class="widget-content">
                <div class="w-content">
                    <div class="w-info">
                        <div class="w-detail">
                            <p class="w-title">All Forest I have</p>
                            <p class="w-stats text-success">
                                <!-- All Ucitizzen Forest innn   the system is Updated now -->
                                <?php use App\Models\forest;  $count=forest::all()->where('citizen_id',Auth::user()->id)->count();?>{{ $count }}</p>
                        </div>

                    </div>
                    <div class="">
                        <div class="w-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-home"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                        </div>
                    </div>
                    <div class="w-detail">
                        <p class="w-title">All My Aproved Forest </p>
                        <p class="w-stats">
                            <?php  $count=forest::all()->where('status',1)->where('citizen_id',Auth::user()->id)->count();?> {{ $count }}</p>
                    </div>
                </div>
                <div class="progress">
                    <div class="progress-bar bg-gradient-secondary" role="progressbar" style="width: 57%" aria-valuenow="57" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-9 col-lg-12 col-md-12 col-sm-12 col-12 layout-spacing">
        <div class="widget widget-chart-three">
            <div class="widget-heading">
                <div class="">
                    <h5 class="">Our count Map</h5>
                </div>
            </div>
            <div class="mapouter"><div class="gmap_canvas"><iframe width="100%" height="375" id="gmap_canvas" src="https://maps.google.com/maps?q=rwanda&t=&z=13&ie=UTF8&iwloc=&output=embed" frameborder="0" scrolling="no" marginheight="0" marginwidth="0"></iframe><a href="https://www.embedgooglemap.net/blog/divi-discount-code-elegant-themes-coupon"></a><br><style>.mapouter{position:relative;text-align:right;height:375px;width:100%;}</style><a href="https://www.embedgooglemap.net">how to add google map</a><style>.gmap_canvas {overflow:hidden;background:none!important;height:375px;width:100%;}</style>
            </div>
        </div>
        </div>
    </div>

    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 col-12 layout-spacing">
        <div class="widget widget-activity-three">

            <div class="widget-heading">
                <h5 class="">Announcement Natifications</h5>
            </div>

            <div class="widget-content">

                <div class="mt-container mx-auto">
                    <div class="timeline-line">
                        <?php  use  App\Models\annaunciment;
                             $data1=annaunciment::all(); ?>
                            @foreach($data1 as $data)
                        <div class="item-timeline timeline-new">
                            <div class="t-dot">
                                <div class="t-primary"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-check"><polyline points="20 6 9 17 4 12"></polyline></svg></div>
                            </div>
                            <div class="t-content">
                                <div class="t-uppercontent">
                                    <h5>{{ $data['title'] }}</h5>
                                    <span class="">{{ date('Y-M-d') }}</span>
                                </div>
                                <p><span>{{ $data['message'] }}</span></p>
                                {{-- <div class="tags">
                                    <div class="badge badge-primary">Admin</div>
                                    <div class="badge badge-success">HR</div>
                                    <div class="badge badge-warning">Mail</div>
                                </div> --}}
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



@endsection
