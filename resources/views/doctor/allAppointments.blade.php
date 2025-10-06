@extends('doctor.header')
@section('content')
@include('sweetalert::alert')
<div class="row layout-top-spacing" id="cancel-row">

    <div class="col-xl-12 col-lg-12 col-sm-12  layout-spacing">
        <div class="widget-content widget-content-area br-6">
            <h5 class='text-primary'> All Appointment informaions</h5>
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
                        <th>Medical History</th>
                        <th>reason</th>
                        <th>Status</th>
                        <th class="dt-no-sorting">Decission</th>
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
                        <td>{{ $item->emergency_contact }}</td>
                        <td>{{ $item->appointment_date }}</td>
                        <td>{{ $item->appointment_time }}</td>
                        <td>{{ $item->appointment_type }}</td>
                        <td>
                            {{-- limit 20 char --}}

                            <?php
                            $data=subStr($item->medical_history,0,60 );
                            echo $data;
                            ?>
                        </td>

                            {{-- {{ $item->medical_history }}</td> --}}
                        <td>{{ $item->reason }}</td>
                       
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
                        <td class="text-center">
                             <div class="dropdown custom-dropdown">
                                <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-more-horizontal"><circle cx="12" cy="12" r="1"></circle><circle cx="19" cy="12" r="1"></circle><circle cx="5" cy="12" r="1"></circle></svg>
                                </a>

                                 @if($item->status =='pending')
                                <a class="dropdown-item" href="javascript:void(0);">
                                         <form  action="{{ route('doctor.cancel',$item->id) }}"> 
                                            
                                            @csrf
                                            <button type="submit" class="btn btn badge badge-danger " onclick="return confirm('Do you want to Concel This Appointment ?')">Concel</button>
                                        </form>

                                    </a>
                                    <a class="dropdown-item" href="javascript:void(0);"> 
                                    <form  action="{{ route('doctor.confirm',$item->id) }}"> 
                                            @csrf
                                            <button type="submit" class="btn btn btn badge badge-success " onclick="return confirm('Do you want to Confirm this Appointment?')">Confirm.</button>
                                        </form> 
                                    </a>
                                    @elseif ($item->status == 'cancelled')
                                    {{-- pending --}}
                                  <a class="dropdown-item" href="javascript:void(0);">
                                         <form  action="{{ route('doctor.pending',$item->id) }}"> 
                                            
                                            @csrf
                                            <button type="submit" class="btn btn badge badge-warning " onclick="return confirm('Do you want to Pend This Appointment ?')">Pending</button>
                                        </form> 

                                    </a>
                                      @elseif ($item->status == 'confirmed')
                                    {{-- pending --}}
                                  <a class="dropdown-item" href="javascript:void(0);">
                                            <form  action="{{ route('doctor.pending',$item->id) }}"> 
                                                
                                                @csrf
                                                <button type="submit" class="btn btn badge badge-warning " onclick="return confirm('Do you want to Pend This Appointment ?')">Pending</button>
                                            </form> 
                                  </a>
                                  <!-- complete -->
                                  <a class="dropdown-item" href="javascript:void(0);">
                                            <form  action="{{ route('doctor.complete',$item->id) }}"> 
                                                
                                                @csrf
                                                <button type="submit" class="btn btn badge badge-info " onclick="return confirm('Are you sure  Appointment Completed?')">Complete</button>
                                            </form> 
                                  </a>

                            @endif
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


