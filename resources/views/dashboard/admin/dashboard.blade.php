@extends('layouts.adminHeader')
@section('content')
@include('sweetalert::alert')
<div class="row layout-top-spacing">
    <div class="col-xl-5 col-lg-12 col-md-12 col-sm-12 col-12 layout-spacing">
        <div class="widget widget-one">
            <div class="widget-heading">
                <h6 class=""> Forest  Information</h6>
            </div>
            <div class="w-chart">
                <div class="w-chart-section">
                    <div class="w-detail">
                        <?php  $count=0; ?>
                  @foreach ($data1 as  $data )
                  {{ $count=$count+1 }}
                  @endforeach
                        <p class="w-title"><b>Total  Permissions</b></p>
                        <p class="w-stats">{{ $count }}</p><p>Permissions Today</p>

                    </div>
                    <div class="w-chart-render-one">
                    </div>
                </div>
                <?php   $amount=0?>
                @foreach ($data1 as  $data )
                <?php $amount=$amount+$data->amount; ?>

                @endforeach
                <div class="w-chart-section">
                    <div class="w-detail">
                        <p class="w-title"> Total   Revenue From  Permissions  </p>
                        <p class="w-stats text-success">
                            {{ $amount}} Frws
                        </p>
                    </div>
                    <div class="w-chart-render-one">

                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-12 layout-spacing">
        <div class="widget widget-account-invoice-two">
            <div class="widget-content">
                <div class="account-box">
                    <div class="info">
                        <h5 class="">Total forest Farmers</h5>
                    </div>
                    <div class="acc-action">
                        <div class="">

                            <a href="javascript:void(0);"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-plus"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>{{ $count }} Farmers</a>

                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-lg-6 col-md-6 col-sm-6 col-12 layout-spacing bg-light ">
        <div class="widget widget-card-four">
            <div class="widget-content">
                <div class="w-content">
                    <div class="w-info">
                        <h6 class="value">All Registered Forest Now</h6>
                       <button class='btn btn-light-info text-warning'>{{ $countForest }} Available Forest  In System</button>
                    </div>
                    <div class="">
                        <div class="w-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-home"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                        </div>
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
                <h5 class="">All Report Analytic{{ date('Y-M-D') }}</h5>
            </div>
            <div class="widget-content">
                <div id="chart-3" class=""></div>
            </div>

        <canvas id="myChart"></canvas>
        <script src="{{ asset('assets/Chart.min.js') }}"></script>
        <script>
        var xValues = ["citizen", "Total Forest", "Total Harvested Forest", "Payment", "Failed Payment"];
        var yValues = [{{ $count }}, {{ $countForest }}, {{ $pymentdone }}  , {{ $amount}}, {{ $paymentFailled }}];
        var barColors = ["red", "green","blue","orange","brown"];

        new Chart("myChart", {
        type: "bar",
        data: {
            labels: xValues,
            datasets: [{
            backgroundColor: barColors,
            data: yValues
            }]
        },
        options: {
            legend: {display: false},
            title: {
            display: true,
            text: "Year Analytic Report  and implemation :<?php echo date('Y')?>",

            }
        }
        });
        </script>

    </div>
</div>
    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 col-12 layout-spacing">
        <div class="widget widget-activity-three">
      <div class="widget-content">



                <div class="mt-container mx-auto">
                    <div class="timeline-line">
                        <?php $count=1 ?>
                        @foreach ($notifications as $notification)


                        <div class="item-timeline timeline-new">
                            <div class="t-dot">
                                <div class="t-success"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-mail"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg></div>
                            </div>
                            <div class="t-content">
                                <div class="t-uppercontent">
                                    <h5>Message</h5>   <h6 class=" text-danger "><b>{{ $count++ }}</b></h6>
                                    ..<span class=""> <?php $newtime = strtotime($notification->created_at);
                                        echo  date('M d, Y',$newtime);?></span>
                                </div>

                                <p>{{substr($notification->title, 0, 20) }} <a href="javascript:void(0);"></p>
                                <div class="tags">
                                    <div class="badge badge-primary">Read More</div>
                                    <div class="badge badge-success">Edit</div>
                                    <div class="badge badge-warning">Remove</div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>


     <!-- Modal -->
            <div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalCenterTitle">Massage for Farmer</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                              <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form action="{{ route('admin.createmessage') }}" method="post">
                                @csrf
                                <div class='form-group'>
                                @foreach($phone as $phone)
                                <input type="hidden" name="phone[]" value="{{ $phone->cit_phone}}">
                                @endforeach
                                     <label for="title">Title</label>
                                     <textarea cols="12" rows='2'  name="title" id="title" placeholder="Title" required class="form-control @error('title') is-invalid @enderror"  value="{{ old('title') }}" autocomplete="title"></textarea>
                                     @error('title')
                                     <span class="invalid-feedback" role="alert"> <strong>{{ $message . old('title') }}</strong> </span>
                                 @enderror
                                </div>
                                <div class='form-group'>
                                    <label for="description">Description</label>
                                    <textarea cols="12" rows='6' type="text" name="message" id="description" placeholder="Message" class="form-control @error('message') is-invalid @enderror" required  value="{{ old('message') }}" autocomplete></textarea>
                                    @error('message')
                                    <span class="invalid-feedback" role="alert"> <strong>{{ $message . old('message') }}</strong></span>
                                @enderror

                                </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Send Message</button>
                            <button class="btn" data-dismiss="modal"><i class="flaticon-cancel-12"></i> Exit Hire!</button>
                        </div>
                    </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
