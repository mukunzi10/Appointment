@extends('layouts.adminHeader')
@section('content')
@include('sweetalert::alert')
<div class="row layout-top-spacing" id="cancel-row">

    <div class="col-xl-12 col-lg-12 col-sm-12  layout-spacing">
        <div class="widget-content widget-content-area br-6">
            <button  class="btn btn-primary  text-white" type="button"   data-placement="top" data-placement="topleft"><a  href="{{ route('admin.respond-requests') }}" class="text-white">Go  to review</a>
            </a></button>
            <table id="html5-extension" class="table table-hover non-hover" style="width:100%">
                <thead>
                    <tr>
                        <th>UPI Name</th>
                        <th>Id No</th>
                        <th>UPI</th>
                        <th>District</th>
                        <th>Sector</th>
                        <th> Cell</th>
                        <th>Village</th>
                        <th>Planted Date</th>
                        <th>Harvested</th>
                        <th class="dt-no-sorting">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($data as $item)
                    <tr>
                        <td>{{ $item->cit_fname . ' ' .$item->cit_lname }}</td>
                        <td>{{ $item->cit_nid}}</td>
                        <td>{{ $item->forest_upi }}</td>
                        <td>{{ $item->forest_district }}</td>
                        <td>{{ $item->forest_sector}}</td>
                        <td>{{ $item->forest_cell }}</td>
                        <td>{{ $item->forest_village }}</td>
                        <td>{{ $item->forest_planted_date }}</td>
                        <td>{{ $item->forest_last_harvested_date }}</td>
                        <td>
                            <span class="badge badge-warning"> Panding..</span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>
</div>
</div>
</div>
@endsection


