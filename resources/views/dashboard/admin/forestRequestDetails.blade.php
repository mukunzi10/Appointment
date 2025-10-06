@extends('layouts.adminHeader')
@section('content')
    <div class="row mt-3">
        @foreach ($forestDetails as $request)
            <div class="col-sm-4 mb-2">
                <div class="card">
                    <div class="card-body" style="padding: 5px">
                        <div style="padding: 5px;">
                            <h4>Details information </h4>
                        </div>

                        <div style="padding: 5px;">
                            <h6> <b>Owner Information</b></h6>
                            <hr>

                            <p><b>Under names of:</b> {{ $request->cit_fname . ' ' . $request->cit_lname }}</p>
                            <p><b>National ID:</b> {{ $request->cit_nid }}</p>
                            <p><b>Passport Number: </b>{{ $request->cit_passport }}</p>
                            <p><b>Phone number:</b> {{ $request->cit_phone }}</p>
                            <p><b>Province:</b> {{ $request->cit_province }}</p>
                            <p><b>District:</b> {{ $request->cit_district }}</p>
                            <p><b>Sector:</b> {{ $request->cit_sector }}</p>
                            <p><b>Cell: </b>{{ $request->cit_cell }}</p>
                            <p><b>Village:</b> {{ $request->cit_village }}</p>
                            <br>
                            <h6 style="text-transform: uppercase"> <b>Forest Information</b></h6>
                            <hr>
                            <p><b>Forest own category:</b> {{ $request->forest_owner_category }}</p>
                            <p><b>Forest UPI:</b> {{ $request->forest_upi }}</p>
                            <p><b>Total area: </b>{{ $request->forest_area }}</p>
                            <p><b>Date of planting:</b> {{ $request->forest_planted_date }}</p>
                            <p><b>Last harvested date:</b> {{ $request->forest_last_harvested_date }}</p>
                            <p><b>Province of lacation:</b> {{ $request->forest_province }}</p>
                            <p><b>District of location:</b> {{ $request->forest_district }}</p>
                            <p><b>Sector of location: </b>{{ $request->forest_sector }}</p>
                            <p><b>Cell of location:</b> {{ $request->forest_cell }}</p>
                            <p><b>Village of location:</b> {{ $request->forest_village }}</p>

                            <p>
                            <div class="mt-2 alert alert-warning text-center">
                                <b>
                                    After reviewing all neccessary documents and information, then decide whta to do.
                                </b>

                                <table style="width: 100%" class="mt-2">
                                    <tr>
                                        <td>
                                            <form action="{{ route('admin.confirm-request', $request->forest_id) }}"
                                                method="post">
                                                @csrf
                                                <input type="hidden" value="1" name="status">
                                                <button class="btn btn-success">Confirm</button>
                                            </form>
                                        </td>
                                        <td>
                                            <form action="{{ route('admin.confirm-request', $request->forest_id) }}"
                                                method="post">
                                                @csrf
                                                <input type="hidden" value="Rejected" name="status">
                                                   <button class="btn btn-danger">Denie</button>
                                            </form>


                                        </td>
                                    </tr>
                                </table>

                            </div>
                            </p>
                        </div>

                    </div>
                </div>
            </div>
            <div class="col-sm-8">
                <div class="card">
                    <div class="card-body" style="padding: 5px">
                        <h4>
                            Required documents
                        </h4>
                        <h5><b>UPI</b></h5>
                        <br>
                        <div class="table-responsive">
                            <img src="/image/{{ $request->forest_upi_image }}" alt="upi_missing">

                        </div>
                        <hr>
                        <h5>
                            <b> SECTOR DOCUMENT</b>
                        </h5>
                        <div style="overflow: auto">
                            {{-- <img src="/image/{{ $request->forest_upi _image }}" alt="upi_missing"> --}}

                            <div class="row justify-content-center">
                                <iframe src="/sectorDoc/{{ $request->file }}" style="width: 100%;height:40em;">
                                    This browser does not support PDFs. Please download the PDF to view it: <a
                                        href="{{ asset('sectorDoc/', $request->file) }}">Download PDF</a>
                                </iframe>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        @endforeach

    </div>
@endsection
