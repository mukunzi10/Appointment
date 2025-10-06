@extends('layouts.adminHeader')
@section('content')
    <div class="row layout-top-spacing" id="cancel-row">

        <div class="col-xl-12 col-lg-12 col-sm-12  layout-spacing">
            <div class="widget-content widget-content-area br-6" style="padding: 10px">
                <div class="row">
                    @if (Session::get('success'))
                        <div class="alert alert-success">
                            {{ Session::get('success') }}
                        </div>
                    @endif
                    @if (Session::get('fail'))
                        <div class="alert alert-danger">
                            {{ Session::get('fail') }}
                        </div>
                    @endif
                    <?php $count = 1; ?>

                    @foreach ($data as $requests)
                        <div class="col-sm-3">
                            <div class="card">
                                <div class="card-header text-center bg-info ">
                                    <h5  class="text-white">{{ $count++ }}</h5>
                                </div>
                                <div class="card-body">
                                    <p><b>Forest Owner:</b> {{ $requests->forest_owner_category }}</p>
                                    <p><b>Under names of:</b> {{ $requests->cit_fname . ' ' . $requests->cit_lname }}</p>
                                    <p><b>UPI:</b> {{ $requests->forest_upi }}</p>
                                    <p><b>Total area of the forest: </b>{{ $requests->forest_area }}</p>
                                    <p>
                                        <a href="{{ route('admin.request-details', $requests->forest_id) }}"><button
                                                class="btn btn-warning">More details and Decide</button></a>
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

    </div>

@endsection
