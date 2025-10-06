@extends('admin.header')

@section('content')
@include('sweetalert::alert')
<div class="row layout-top-spacing" id="cancel-row">
    {{-- users who is doctor --}}
  <div class="row layout-top-spacing" id="cancel-row">
    {{-- users who is doctor --}}
    <div class="col-xl-12 col-lg-12 col-sm-12  layout-spacing">
        <div class="widget-content widget-content-area br-6">
            <h5 class='text-primary'> All Patient informations </h5>
            <table id="html5-extension" class="table table-hover non-hover" style="width:100%">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Gender</th>
                        <th>Email</th>
                        <th>Phone Number</th>
                        <th>Address</th>
                        <th>Emmergency Contact</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $item)
                    <tr>
                        <td>{{ $item->id }}</td>
                        <td>{{ $item->first_name }}</td>
                        <td>{{ $item->last_name }}</td>
                        <td> {{$item->patient->gender}}</td>
                        <td>{{ $item->email }}</td>
                        <td>{{ $item->phone }}</td>
                        <td>{{ $item->patient->address }}</td>
                         <td>{{ $item->patient->emergency_contact }}</td>
                        <td>
                            <a href="{{ route('admin.viewDoctorProfile',$item->id) }}" class="btn btn-info">View Profile</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
<!-- Modal -->
@endsection