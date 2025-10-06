@extends('patient.header')
@section('content')
@include('sweetalert::alert')
<div class="row layout-top-spacing" id="cancel-row">

    <div class="col-xl-12 col-lg-12 col-sm-12  layout-spacing">
        <div class="widget-content widget-content-area br-6">
            <h5 class='text-primary'> All Appointment informaions </h5>
            <table id="html5-extension" class="table table-hover non-hover" style="width:100%">
                <thead>
                    <tr>
                        <th>N0</th>
                        <th>Appointment Date</th>
                        <th> Appointment Time</th>
                         <th>appointment_type</th>
                        <th>Doctor</th>
                        <th>Doctor Contact</th>
                        <th>Status</th>
                        <th>Read More</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 0; ?>

                    @foreach ($data as $item)
                    <tr>
                      
                        <td>
                            {{ $i=$i+1 }}
                        </td>
                        <td>{{ \Carbon\Carbon::parse($item->appointment_date)->format('d M Y') }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->appointment_time )->format('H:i') }}</td>
                        <td>{{ $item->appointment_type }}</td>
                        <td>{{ $item->doctor->user->first_name}} {{ $item->doctor->user->last_name }}</td>
                        <td> {{ $item->doctor->user->phone }}</td>
                        <td>
                            @if($item->status == 'pending')
                            <a class="dropdown-item" href="javascript:void(0);">
                                        {{-- <form  action="{{ route('admin.deleteCitizen',$item->id) }}"> --}}
                                            <form  action="">
                                            @csrf
                                            <button type="submit" class="btn btn badge badge-primary " onclick="return confirm('Do you want to confirm this  Appointment ?')">pending</button>
                                        </form>

                                    </a>
                            @elseif($item->status == 'confirmed')
                            <span class="badge badge-success">Confirmed</span>
                            @elseif($item->status == 'cancelled')
                            <span class="badge badge-danger">Cancelled</span>
                            @else
                            <span class="badge text-success">Completed</span>
                            @endif
                        </td>
                       <td>
                        <a href="{{ route('patient.viewAppointmentDetails', $item->id) }}" class="btn btn-info btn-sm">
                            {{-- view icon --}}
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-eye"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                        </a>
                       </td>
                    </tr>
                    @endforeach 

                
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection


