@extends('layouts.adminHeader');
@section('styles')
<link href="{{ asset('assets/assets/css/components/custom-modal.css') }}" rel="stylesheet" type="text/css">
 <link rel="stylesheet" type="text/css" href="{{ asset('assets/plugins/animate/animate.css')}}">
@endsection
@section('content')
    <div class="col-lg-12 layout-spacing">
        <div class="statbox widget box box-shadow">
            <div class="widget-header">
                <div class="row">
                    <div class="col-xl-12 col-md-12 col-sm-12 col-12">
                        <h4>Citizen information collection Form</h4>
                    </div>
                </div>
            </div>
            <div class="widget-content widget-content-area">
                <form class="needs-validation" novalidate action="" method='POST'>

                    <div id="circle-basic" class="">
                        <h3>First Step</h3>
                        <section>
                            <div class="form-row">
                                <div class="col-md-4 mb-4">
                                    <label for="validationCustom01">Nationality<span style='color:red'>*</span></label>
                                    <select class="form-control" id="validationCustom01" name='nationality'>
                                        <option> ...Choose You Nationality...</option>
                                        <option> Rwandan</option>
                                        <option> Burundi</option>
                                    </select>
                                </div>
                                <div class="col-md-4 mb-4">
                                    <label for="validationCustom02">National ID<span style='color:red'>*</span></label>
                                    <input type="number" class="form-control" id="validationCustom02"
                                        placeholder="Nationality identifier" name='nid' maxlength="16" required>

                                    <div class="valid-feedback">

                                    </div>
                                </div>
                                <div class="col-md-4 mb-4">
                                    <label for="validationCustomUsername">Land Owner Cotegory </label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="inputGroupPrepend">^</span>
                                        </div>
                                        <select name="ounercategory"  class="form-control">
                                             <option disabled>...Choose you Category.....</option>
                                                <option >Individual</option>
                                                <option >Coperative</option>
                                                <option >Church</option>
                                                <option >NGO</option>
                                          </select>
                                        <div class="invalid-feedback">
                                            Please choose a Collect.

                                        </div>
                                    </div>

                                </div>
                            </div>
                            <div class="form-row">
                                <div class="col-md-4 mb-4">
                                    <label for="validationCustom01">First Name</label>
                                    <input type="text" class="form-control" id="validationCustom01" placeholder="First Name" name='fname' required>
                                </div>
                                <div class="col-md-4 mb-4">
                                    <label for="validationCustom02">Last Name<span style='color:red'>*</span></label>
                                    <input type="text" class="form-control" id="validationCustom02" placeholder="Last Name" name='lname' required>
                                    <div class="valid-feedback">

                                    </div>
                                </div>
                                <div class="col-md-4 mb-4">
                                    <label for="validationCustomUsername">Email</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="inputGroupPrepend">^</span>
                                        </div>
                                        <input type="email" class="form-control" id="validationCustom02" placeholder="rwandaRwiza@gmail.net" name='email' required>
                                        <div class="invalid-feedback">
                                            Enter Collect Email
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="col-md-6 mb-4">
                                    <label for="validationCustom03">Province</label>
                                    <label for="location">Choose Province</label>
                                    <select class="form-control  basic"name='province' id='province'>
                                        <option selected="selected">..Choose Province..</option>

                                    </select>
                                    <div class="invalid-feedback">
                                        Please provide a valid Province
                                    </div>
                                </div>
                                <div class="col-md-3 mb-4">
                                    <label for="validationCustom03">Choose District</label>
                                    <select class="form-control basic " name='district' id='district'>
                                        <option selected="selected">..Choose District..</option>

                                    </select>
                                    <div class="invalid-feedback">
                                        Please provide a valid district.
                                    </div>
                                </div>
                                <div class="col-md-3 mb-4">
                                    <label for="validationCustom05">Choose Sector</label>
                                    <select class="form-control  basic" name='sector' id='sector'>
                                        <option selected="selected">..Choose Sector..</option>

                                    </select>
                                    <div class="invalid-feedback">
                                        Please provide a valid Sector.
                                    </div>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="col-md-4 mb-4">
                                    <label for="validationCustom01">Cell<span style='color:red'>*</span></label>
                                    <select class="form-control basic" id="cell" name='cell'>
                                        <option disabled selected="selected"> ...Choose You Cell...</option>

                                    </select>
                                </div>
                                <div class="col-md-4 mb-4">
                                    <label for="validationCustom02">Village<span style='color:red'>*</span></label>
                                    <select class="form-control basic" id="village" name='village'>
                                        <option disabled selected="selected"> ...Choose You Village...</option>

                                    </select>
                                    <div class="valid-feedback">
                                    </div>
                                </div>
                                <div class="col-md-4 mb-4">
                                    <label for="validationCustomUsername">Phone Number  </label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="inputGroupPrepend">+250</span>
                                        </div>
                                        <input type="number" class="form-control" id="validationCustom02"  placeholder="Provide phone number" name='phone' maxlength="10" required>
                                        <div class="invalid-feedback">
                                            Please choose a numbert.
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </section>
                        <h3>Keep Up Second Step </h3>
                        <section>
                            <div class="form-row">
                                <div class="col-md-4 mb-4">
                                    <label for="validationCustom01">UPI(Land Identifird)<span style='color:red'>*</span></label>
                                    <input type="text" class="form-control" id="validationCustom02" placeholder="Land Identifier" name='upi' maxlength="19" required>
                                </div>
                                <div class="col-md-4 mb-4">
                                    <label for="validationCustom02">Area of Land<span style='color:red'>*</span></label>
                                    <input type="text" class="form-control" id="validationCustom02" placeholder="..Area Of Land EX: ha,are" name='landlenght' maxlength="19" required>
                                    <div class="valid-feedback">
                                    </div>
                                </div>
                                <div class="col-md-4 mb-4">
                                  <label for="validationCustom02">Data of Plant<span style='color:red'>*</span></label>
                                  <input type="date" class="form-control" id="validationCustom02"  name='date_of_plant' maxlength="19" required>
                                  <div class="valid-feedback">
                                  </div>
                              </div>
                              <div class="col-md-4 mb-4">
                                <label for="validationCustom02">Data of Harvest<span style='color:red'>*</span></label>
                                <input type="date" class="form-control" id="validationCustom02"  name='date_of_horvest' maxlength="19" required>
                                <div class="valid-feedback">
                                </div>
                            </div>
                            <div class="col-md-4 mb-4">
                              <label for="validationCustom01">Province<span style='color:red'>*</span></label>
                              <select class="form-control basic " name='forest_province' id='provincea'>
                                <option selected="selected">..Choose Province..</option>

                            </select>

                          </div>
                          <div class="col-md-4 mb-4">
                              <label for="validationCustom04">District</label>
                              <select class="form-control basic" name='forest_district' id='district'>
                                <option selected="selected">..Choose District..</option>

                            </select>
                            <div class="invalid-feedback">
                                Please provide a valid district.
                            </div>
                        </div>
                      </div>
                       </section>
                        <h3>Continue to Finish</h3>
                        <section>
                          <div class="form-row">
                            <div class="col-md-4 mb-4">
                              <label for="validationCustom05">Sector</label>
                              <select class="form-control  basic" name='forest_district' id='sector'>
                                <option selected="selected">..Choose Sector..</option>

                            </select>
                              <div class="invalid-feedback">
                                  Please provide a valid Sector.
                              </div>
                          </div>
                          <div class="col-md-4 mb-4">
                            <label for="validationCustom01">Cell<span style='color:red'>*</span></label>
                            <select class="form-control  basic" name='forest_sector' id='cell'>
                                <option selected="selected">..Choose Cell..</option>

                            </select>
                            <div class="invalid-feedback">
                                Please provide a valid Cell.
                            </div>
                        </div>
                        <div class="col-md-4 mb-4">
                          <label for="validationCustom02">Village<span style='color:red'>*</span></label>
                          <select class="form-control  basic" name='forest_cell' id='#village'>
                            <option selected="selected">..Choose Cell..</option>

                           </select>
                          <div class="invalid-feedback">
                            Please provide a valid Cell.
                            </div>
                    </div>
                      <div class="col-md-4 mb-4">
                        <label for="validationCustom02">UPI Photo<span style='color:red'>*</span></label>
                        <select class="form-control  basic" name='forest_village' id='#forest_village'>
                            <option selected="selected">..Choose Village..</option>

                        </select>
                        <div class="invalid-feedback">

                            Please provide a valid Village.
                        </div>
                    </div>
                          </div>
                          <button id="custom-message"  style="top:30%">  Submit info</button>

                            <button id="custom-message" class="mr-2 btn btn-success  float-xl-right fn" style="top:30%">  Submit info</button>
                        </section>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="form-row">
      <div class="col-md-4 mb-4">
          <div class="custom-file-container" data-upload-id="myFirstImage">
              <label>Upload (Citizen Photo-image ) <a href="javascript:void(0)" class="custom-file-container__image-clear" title="Clear Image">x</a></label>
              <label class="custom-file-container__custom-file">
                  <input type="file" class="custom-file-container__custom-file__custom-file-input" accept="image/*">
                  <input type="hidden" name="MAX_FILE_SIZE" value="10485760" />
                  <span class="custom-file-container__custom-file__custom-file-control"></span>
              </label>
              <div class="custom-file-container__image-preview"></div>
          </div>
      </div>

  </div>
  @section('javascript')
  <script src="{{ asset('assets/plugins/blockui/jquery.blockUI.min.js')}}"></script>
  <script src="{{ asset('assets/plugins/blockui/custom-blockui.js')}}"></script>
  @endsection

    <script src="{{ asset('assets/plugins/file-upload/file-upload-with-preview.min.js')}}"></script>

    <script>

        //First upload
        var firstUpload = new FileUploadWithPreview('myFirstImage')
        //Second upload
</script>
<script src="{{ asset('assets/jquery-3.6.0.min.js')}}"></script>
<script>

   const settings = {
   "async": true,
   "crossDomain": true,
   "url": "https://rwanda.p.rapidapi.com/provinces",
   "method": "GET",
   "headers": {
    "X-RapidAPI-Key": "f2e1831931mshbd1c36aacd909d3p1cd4b4jsn5d62d8eb0b43",
    "X-RapidAPI-Host": "rwanda.p.rapidapi.com"
   }
  };

  $.ajax(settings).done(function (response) {
   var dd=response.data;
   $.each(dd, function( index, value ) {
  optionText = value;
            optionValue = value;

   $('#province').append($('<option>').val(optionValue).text(optionText));
  });

  });
  /////////////two////
  $(document).ready(function(){
      // Country dependent ajax
      $("#province").on("change",function()
      {
        var countryId = $(this).val();

        const settings = {
          "async": true,
          "crossDomain": true,
          "url": "https://rwanda.p.rapidapi.com/districts?p="+countryId,
          "method": "GET",
          "headers": {
           "X-RapidAPI-Key": "f2e1831931mshbd1c36aacd909d3p1cd4b4jsn5d62d8eb0b43",
           "X-RapidAPI-Host": "rwanda.p.rapidapi.com"
          }
      };

  $.ajax(settings).done(function (response) {
   var dd=response.data;
   $.each(dd, function( index, value ) {
  optionText = value;
            optionValue = value;

   $('#district').append($('<option>').val(optionValue).text(optionText));
  });
 });
   });
  });
    /////////////three ////
    $(document).ready(function(){
      // Country dependent ajax
      $("#province")&& $("#district").on("change",function()
      {
        var secrtorId= $('#province').val();
        var secrtorI= $('#district').val();
        const settings = {
         "async": true,
         "crossDomain": true,
         "url": "https://rwanda.p.rapidapi.com/sectors?p="+secrtorId+"&d="+secrtorI,
         "method": "GET",
         "headers": {
          "X-RapidAPI-Key": "f2e1831931mshbd1c36aacd909d3p1cd4b4jsn5d62d8eb0b43",
          "X-RapidAPI-Host": "rwanda.p.rapidapi.com"
         }
         };


          $.ajax(settings).done(function (response)
          {
           var dd1=response.data;
           console.log(dd1);
           $.each(dd1, function( index, value ) {
          optionText = value;
                    optionValue = value;

            $('#sector').append($('<option>').val(optionValue).text(optionText));
           });
       });


      });
     });

  /////////////four ////
  $(document).ready(function(){
      // Country dependent ajax
      $("#province")&& $("#district")&& $("#sector").on("change",function()
      {
        var province= $('#province').val();
        var district= $('#district').val();
        var sector= $('#sector').val();
        const settings = {
         "async": true,
         "crossDomain": true,
         "url": "https://rwanda.p.rapidapi.com/cells?p="+province+"&d="+district+"&s="+sector,
         "method": "GET",
         "headers": {
          "X-RapidAPI-Key": "f2e1831931mshbd1c36aacd909d3p1cd4b4jsn5d62d8eb0b43",
          "X-RapidAPI-Host": "rwanda.p.rapidapi.com"
         }
         };


          $.ajax(settings).done(function (response)
          {
           var dd1=response.data;
           console.log(dd1);
           $.each(dd1, function( index, value ) {
          optionText = value;
          optionValue = value;


            $('#cell').append($('<option>').val(optionValue).text(optionText));
           });
       });

      });
     });

     //////////////five//////////////
     $(document).ready(function(){
      // Country dependent ajax
      $("#province")&& $("#district")&& $("#sector")&& $("#cell").on("change",function()
      {
        var province= $('#province').val();
        var district= $('#district').val();
        var sector= $('#sector').val();
        var cell= $('#cell').val();
        const settings = {
         "async": true,
         "crossDomain": true,
         "url": "https://rwanda.p.rapidapi.com/villages?p="+province+"&d="+district+"&s="+sector+"&c="+cell,
         "method": "GET",
         "headers": {
          "X-RapidAPI-Key": "f2e1831931mshbd1c36aacd909d3p1cd4b4jsn5d62d8eb0b43",
          "X-RapidAPI-Host": "rwanda.p.rapidapi.com"
         }
         };


          $.ajax(settings).done(function (response)
          {
           var dd1=response.data;
           console.log(dd1);
           $.each(dd1, function( index, value ) {
          optionText = value;
                    optionValue = value;

            $('#village').append($('<option>').val(optionValue).text(optionText));
           });
       });


      });
     });
     (function( $ ){
   $.fn.myfunction = function() {
      alert('hello world');
      return this;
   };
})( jQuery );
</script>
<script>
    const settings = {
   "async": true,
   "crossDomain": true,
   "url": "https://rwanda.p.rapidapi.com/provinces",
   "method": "GET",
   "headers": {
    "X-RapidAPI-Key": "f2e1831931mshbd1c36aacd909d3p1cd4b4jsn5d62d8eb0b43",
    "X-RapidAPI-Host": "rwanda.p.rapidapi.com"
   }
  };



</script>



@endsection
