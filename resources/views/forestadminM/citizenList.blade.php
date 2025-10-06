@extends('layouts.header')
@section('content')
<div class="row layout-top-spacing" id="cancel-row">

 <div class="col-xl-12 col-lg-12 col-sm-12  layout-spacing">
  <div class="widget-content widget-content-area br-6">
   <table id="html5-extension" class="table table-hover non-hover" style="width:100%">
    {{--  model Button....<button type="button" class="btn btn-primary mb-2 mr-2 float-right" style='margin-top:1.2%' data-toggle="modal" data-target="#zoomupModal">Register New</button> --}}
  
    <thead>
     <tr>
      <th> Names</th>
      <th>Phone</th>
      <th>National ID</th>
      <th>Passport</th>
      <th>Province</th>
      <th>District</th>
      <th>Sector</th>
      <th>Status</th>
      <th class="dt-no-sorting">Action</th>
     </tr>
    </thead>
    <tbody>
     <tr>
      <td>Tiger Nixon</td>
      <td>System Architect</td>
      <td>Edinburgh</td>
      <td>61</td>
      <td>2011/04/25</td>
      <td>$320,800</td>
      <td>5421</td>
      <td>
       <span class="badge badge-warning" data-toggle="modal" data-target="#zoomupModal"> ...Pendiing </span>

      </td>
      <td>
       <div class="btn-group">
        <button type="button" class="btn btn-dark btn-sm">Open</button>
        <button type="button" class="btn btn-dark btn-sm dropdown-toggle dropdown-toggle-split" id="dropdownMenuReference1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-reference="parent">
         <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-down">
          <polyline points="6 9 12 15 18 9"></polyline>
         </svg>
        </button>
        <div class="dropdown-menu" aria-labelledby="dropdownMenuReference1">
         <a class="dropdown-item" href="#">Update info</a>
         <a class="dropdown-item" href="#">View info</a>
         <a class="dropdown-item" href="#">Remove</a>

        </div>
       </div>
      </td>
     </tr>

     <tr>
      <td>Jenette Caldwell</td>
      <td>Development Lead</td>
      <td>New York</td>
      <td>30</td>
      <td>2011/09/03</td>
      <td>$345,000</td>
      <td>1937</td>
      <td>
       <span class="badge badge-success "> Aproved.. </span>
      </td>
      <td>
       <div class="btn-group">
        <button type="button" class="btn btn-dark btn-sm">Open</button>
        <button type="button" class="btn btn-dark btn-sm dropdown-toggle dropdown-toggle-split" id="dropdownMenuReference21" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-reference="parent">
         <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-down">
          <polyline points="6 9 12 15 18 9"></polyline>
         </svg>
        </button>
        <div class="dropdown-menu" aria-labelledby="dropdownMenuReference1">
         <a class="dropdown-item" href="#">Update info</a>
         <a class="dropdown-item" href="#">View info</a>
         <a class="dropdown-item" href="#">Remove</a>

        </div>
       </div>
      </td>
     </tr>
     <tr>
      <td>Caesar Vance</td>
      <td>Pre-Sales Support</td>
      <td>New York</td>
      <td>21</td>
      <td>2011/12/12</td>
      <td>$106,450</td>
      <td>8330</td>
      <td>
        <span class="badge badge-warning" data-toggle="modal" data-target="#zoomupModal"> Pendiing..</span>
      </td>
      <td>
       <div class="btn-group">
        <button type="button" class="btn btn-dark btn-sm">Open</button>
        <button type="button" class="btn btn-dark btn-sm dropdown-toggle dropdown-toggle-split" id="dropdownMenuReference23" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-reference="parent">
         <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-down">
          <polyline points="6 9 12 15 18 9"></polyline>
         </svg>
        </button>
        <div class="dropdown-menu" aria-labelledby="dropdownMenuReference1">
         <a class="dropdown-item" href="#">Update info</a>
         <a class="dropdown-item" href="#">View info</a>
         <a class="dropdown-item" href="#">Remove</a>

        </div>
       </div>
      </td>
     </tr>
     <tr>
      <td>Doris Wilder</td>
      <td>Sales Assistant</td>
      <td>Sidney</td>
      <td>23</td>
      <td>2010/09/20</td>
      <td>$85,600</td>
      <td>3023</td>
      <td>
        <span class="badge badge-warning" data-toggle="modal" data-target="#zoomupModal"> Pendiing..</span>
      </td>
      <td>
       <div class="btn-group">
        <button type="button" class="btn btn-dark btn-sm">Open</button>
        <button type="button" class="btn btn-dark btn-sm dropdown-toggle dropdown-toggle-split" id="dropdownMenuReference24" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-reference="parent">
         <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-down">
          <polyline points="6 9 12 15 18 9"></polyline>
         </svg>
        </button>
        <div class="dropdown-menu" aria-labelledby="dropdownMenuReference1">
         <a class="dropdown-item" href="#">Update info</a>
         <a class="dropdown-item" href="#">View info</a>
         <a class="dropdown-item" href="#">Remove</a>

        </div>
       </div>
      </td>
     </tr>
     <tr>
      <td>Angelica Ramos</td>
      <td>Chief Executive Officer (CEO)</td>
      <td>London</td>
      <td>47</td>
      <td>2009/10/09</td>
      <td>$1,200,000</td>
      <td>5797</td>
      <td>
       <span class="badge badge-success "> Aproved.. </span>
      </td>
      <td>
       <div class="btn-group">
        <button type="button" class="btn btn-dark btn-sm">Open</button>
        <button type="button" class="btn btn-dark btn-sm dropdown-toggle dropdown-toggle-split" id="dropdownMenuReference25" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-reference="parent">
         <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-down">
          <polyline points="6 9 12 15 18 9"></polyline>
         </svg>

        </button>
        <div class="dropdown-menu" aria-labelledby="dropdownMenuReference1">
         <a class="dropdown-item" href="#">Update info</a>
         <a class="dropdown-item" href="#">View info</a>
         <a class="dropdown-item" href="#">Remove</a>

        </div>
       </div>
      </td>
     </tr>
     <tr>
      <td>Gavin Joyce</td>
      <td>Developer</td>
      <td>Edinburgh</td>
      <td>42</td>
      <td>2010/12/22</td>
      <td>$92,575</td>
      <td>8822</td>
      <td>
        <span class="badge badge-warning" data-toggle="modal" data-target="#zoomupModal"> Pendiing..</span>
      </td>
      <td>
       <div class="btn-group">
        <button type="button" class="btn btn-dark btn-sm">Open</button>
        <button type="button" class="btn btn-dark btn-sm dropdown-toggle dropdown-toggle-split" id="dropdownMenuReference26" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-reference="parent">
         <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-down">
          <polyline points="6 9 12 15 18 9"></polyline>
         </svg>
        </button>
        <div class="dropdown-menu" aria-labelledby="dropdownMenuReference1">
         <a class="dropdown-item" href="#">Update info</a>
         <a class="dropdown-item" href="#">View info</a>
         <a class="dropdown-item" href="#">Remove</a>

        </div>
       </div>
      </td>
     </tr>
     <tr>
      <td>Jennifer Chang</td>
      <td>Regional Director</td>
      <td>Singapore</td>
      <td>28</td>
      <td>2010/11/14</td>
      <td>$357,650</td>
      <td>9239</td>
      <td>
        <span class="badge badge-warning" data-toggle="modal" data-target="#zoomupModal"> Pendiing..</span>
      </td>
      <td>
       <div class="btn-group">
        <button type="button" class="btn btn-dark btn-sm">Open</button>
        <button type="button" class="btn btn-dark btn-sm dropdown-toggle dropdown-toggle-split" id="dropdownMenuReference27" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-reference="parent">
         <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-down">
          <polyline points="6 9 12 15 18 9"></polyline>
         </svg>
        </button>
        <div class="dropdown-menu" aria-labelledby="dropdownMenuReference1">
         <a class="dropdown-item" href="#">Update info</a>
         <a class="dropdown-item" href="#">View info</a>
         <a class="dropdown-item" href="#">Remove</a>

        </div>
       </div>
      </td>
     </tr>
     <tr>
      <td>Brenden Wagner</td>
      <td>Software Engineer</td>
      <td>San Francisco</td>
      <td>28</td>
      <td>2011/06/07</td>
      <td>$206,850</td>
      <td>1314</td>
      <td>
        <span class="badge badge-warning" data-toggle="modal" data-target="#zoomupModal"> Pendiing..</span>
      </td>
      <td>
       <div class="btn-group">
        <button type="button" class="btn btn-dark btn-sm">Open</button>
        <button type="button" class="btn btn-dark btn-sm dropdown-toggle dropdown-toggle-split" id="dropdownMenuReference28" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-reference="parent">
         <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-down">
          <polyline points="6 9 12 15 18 9"></polyline>
         </svg>
        </button>
        <div class="dropdown-menu" aria-labelledby="dropdownMenuReference1">
         <a class="dropdown-item" href="#">Update info</a>
         <a class="dropdown-item" href="#">View info</a>
         <a class="dropdown-item" href="#">Remove</a>

        </div>
       </div>
      </td>
     </tr>
    </tbody>
   </table>
  </div>
 </div>

</div>
{{-- Model --}}
<div id="zoomupModal" class="modal animated zoomInUp custo-zoomInUp" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Check Information to Aprove</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                </button>
            </div>
            <div class="modal-body">
                <form method="POST" action="{{ 'hello' }}">
                    <div class="row mb-4">
                        <div class="col">
                            <input type="text" class="form-control" placeholder="ID number" readonly name="nid">
                        </div>
                        <div class="col">
                            <input type="text" class="form-control" placeholder="citizen Names " name="names" readonly>
                        </div>
                    </div>
            </div>
            <div class="modal-footer md-button">
                <button class="btn" data-dismiss="modal"><i class="flaticon-cancel-12"></i> Exit</button>
                <button type="submit" class="btn btn-primary">Aprove Info</button>
            </form>
            </div>
        </div>
    </div>
</div>

@endsection
<script>
 //First upload
 var firstUpload = new FileUploadWithPreview('myFirstImage')
 //Second upload
 var secondUpload = new FileUploadWithPreview('mySecondImage')

</script>
<!-- END PAGE LEVEL PLUGINS -->
