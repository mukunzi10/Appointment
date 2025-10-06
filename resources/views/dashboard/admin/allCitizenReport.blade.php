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
                        <th> Name</th>
                        <th>Id No</th>
                        <th>Email</th>
                        <th>District</th>
                        <th>Sector</th>
                        <th> Cell</th>
                        <th>Village</th>
                        <th>Phone numb</th>
                        <th>Registered Date</th>
                        <th class="dt-no-sorting">Actions</th>
                    </tr>
                </thead>
                <tbody>
                 <?php   $a=1;?>
                    @foreach ($data as $item)

                    <tr>
                        <td> {{  $a++; }}</td>
                        <td>{{ $item->cit_fname . ' ' .$item->cit_lname }}</td>
                        <td>{{ $item->cit_nid }}</td>
                        <td>{{ $item->cit_email}}</td>
                        <td>{{ $item->cit_district }}</td>
                        <td>{{ $item->cit_sector}}</td>
                        <td>{{ $item->cit_cell }}</td>
                        <td>{{ $item->cit_village }}</td>
                        <td>{{ $item->cit_phone }}</td>
                        <td>{{ date('F d, Y', strtotime($item->created_at)) }}</td>
                        <td class="text-center">

                            <div class="dropdown custom-dropdown">
                                <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-more-horizontal"><circle cx="12" cy="12" r="1"></circle><circle cx="19" cy="12" r="1"></circle><circle cx="5" cy="12" r="1"></circle></svg>
                                </a>

                                <div class="dropdown-menu" aria-labelledby="dropdownMenuLink1">
                                    <a class="dropdown-item" href="{{ route('admin.updateInfo',$item->id) }}">
                                       Edit Info
                                    </a>
                                    <a class="dropdown-item" href="javascript:void(0);">
                                        <form  action="{{ route('admin.deleteCitizen',$item->id) }}">
                                            @csrf
                                            <button type="submit" class="btn btn-warning " onclick="return confirm('Do you want to delete this User in system?')">Delete.</button>
                                        </form>

                                    </a>


                                </div>
                            </div>

                        </td>
                    </tr>

                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection


