@extends('layouts.adminHeader')
@section('content')
@include('sweetalert::alert')
<div class="row layout-top-spacing" id="cancel-row">

    <div class="col-xl-12 col-lg-12 col-sm-12  layout-spacing">
        <div class="widget-content widget-content-area br-6">
            <table id="html5-extension" class="table table-hover non-hover" style="width:100%">
                <thead>
                    <tr>
                        <th>N0</th>
                        <th>Forest Ouner</th>
                        <th>UPI</th>
                        <th>District</th>
                        <th>Sector</th>
                        <th> Cell</th>
                        <th>Trans no</th>
                        <th>Phone numb</th>
                        <th>Trans Date</th>
                        <th>Amount</th>
                        <th class="dt-no-sorting">Payment</th>
                    </tr>
                </thead>
                <tbody>
                 <?php   $a=1;?>
                    @foreach ($data as $item)

                    <tr>
                        <td> {{  $a++; }}</td>
                        <td>{{ $item->cit_fname . ' ' .$item->cit_lname }}</td>
                        <td>{{ $item->forest_upi }}</td>
                        <td>{{ $item->forest_district }}</td>
                        <td>{{ $item->forest_sector}}</td>
                        <td>{{ $item->forest_cell }}</td>
                        <td>{{ $item->tx_ref }}</td>
                        <td>{{ $item->cit_phone }}</td>
                        <td>{{ $item->created_at }}</td>
                        {{-- <td>{{ $item->forest_last_harvested_date }}</td> --}}
                        <td>{{ $item->amount }}</td>
                        <td>
                            <span class="badge badge-primary"> Successfull..</span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection


