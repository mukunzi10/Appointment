@extends('doctor.header')
@section('content')
@include('sweetalert::alert')
<div class="row layout-top-spacing" id="cancel-row">

    <div class="col-xl-12 col-lg-12 col-sm-12  layout-spacing">
        <div class="widget-content widget-content-area br-6">
            <table id="html5-extension" class="table table-hover non-hover" style="width:100%">
                <thead>
                    <tr>
                        <th>N0</th>
                        <th> First Name</th>
                        <th> Last Name</th>
                        <th>Gender</th>
                        <th>Phone</th>
                        <th>appointment_date</th>
                        <th>appointment_time</th>
                        <th>appointment_type</th>
                        <th>reason</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 0; ?>

                  @foreach ($appointments as $item) 
                    <tr>
                      
                        <td>
                            {{ $i=$i+1 }}
                        </td>
                        <td>{{ $item->first_name }}</td>
                        <td>{{ $item->last_name }}</td>
                        <td>{{ $item->gender }}</td>
                        <td>{{ $item->phone }}</td>
                        <td>{{ $item->appointment_date }}</td>
                        <td>{{ $item->appointment_time }}</td>
                        <td>{{ $item->appointment_type }}</td>
                        <td>{{ $item->reason }}</td>
                       
                        <td>
                            @if($item->status == 'In Progress')
                            <span class="badge badge-primary">In Progress</span>
                            @elseif($item->status == 'confirmed')
                            <span class="badge badge-success">confirmed</span>
                            @elseif(s == 'Cancelled')
                            @else
                            <span class="badge badge-info">Completed</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach 

                
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
