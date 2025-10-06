<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">
    <title>Harvesting Management Certication System  </title>
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/assets/img/jp.PNG') }}" />
    <link href="{{ asset('assets/assets/css/loader.css') }}" rel="stylesheet" type="text/css" />
    <script src="{{ asset('assets/assets/js/loader.js') }}"></script>
    <!-- BEGIN GLOBAL MANDATORY STYLES -->
    <link href="https://fonts.googleapis.com/css?family=Quicksand:400,500,600,700&display=swap" rel="stylesheet">
    <link href="{{ asset('assets/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/assets/css/plugins.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/assets/css/authentication/form-2.css') }}" rel="stylesheet" type="text/css" />
    <!-- END GLOBAL MANDATORY STYLES -->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/assets/css/forms/theme-checkbox-radio.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/assets/css/forms/switches.css') }}">
</head>

<body class="form">
    <div class="form-container outer">
        <div class="form-form">
            <div class="form-form-wrap">
                <div class="form-container">
                    <div class="form-content">
                        <script>
                            let forest_id = localStorage.getItem("forestId");
                        </script>

                        <?php 
                        $status = $_GET['status'];
                        $transaction_id = $_GET['transaction_id'];
                        $tx_ref = $_GET['tx_ref'];
                        $forestId = "<script>document.writeln(forest_id);</script>";


                        if ($forestId != 0) {
                    ?>
                        <script>
                            localStorage.removeItem('forestId');
                        </script>
                        <?php
    
                }
                if ($status == 'failed') {
                    ?>
                        <h5>Your payment </h5> <label for="" style="color: red"><?php echo $status; ?></label>, try
                        again
                        <?php
                }
                else{
                    ?>
                        <h5>Your payment </h5> <label for="" style="color: green"><?php echo $status; ?></label>
                        <?php 
                    }
                        ?>
                        <div id="loading_redirection"></div>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="{{ asset('assets/assets/js/authentication/form-2.js') }}"></script>
    <script src="{{ asset('assets/assets/js/libs/jquery-3.1.1.min.js') }}"></script>
    <script src="{{ asset('assets/bootstrap/js/popper.min.js') }}"></script>
    <script src="{{ asset('assets/bootstrap/js/bootstrap.min.js') }}"></script>
</body>

</html>
<script>
    if (forest_id != null) {
         $.ajaxSetup({
      headers:{
        'X-CSRF-TOKEN':$('meta[name="csrf-token"]').attr('content')
      }
    });
        let status = "<?php echo $status; ?>";
        let transaction_id = "<?php echo $transaction_id; ?>";
        let tx_ref = "<?php echo $tx_ref; ?>";
        let contents = {
            status: status,
            transaction_id: transaction_id,
            tx_ref: tx_ref,
            forest_id: forest_id
        }
        $("#loading_redirection").css('color', 'red');
        $("#loading_redirection").html(
            '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Please wait to be redirected....'
            );
        $.ajax({
            type: "post",
            data: contents,
            url: "{{ route('store.payment.data') }}",
            success: function(data) {
                $("#loading_redirection").html("");
                if(data.data == 0){
                     window.location = "user/{{'forestInfo'}}";
                } else{
                    window.location = "user/{{'harvestingDocument'}}"
                }              
            },
         
        })

    }
</script>
