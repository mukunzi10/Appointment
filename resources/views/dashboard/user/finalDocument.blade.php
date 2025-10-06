<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Harvesting Management Certication System </title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
        }

        .container {
            width: 80%;
            margin: auto;
            padding: 10px;
        }

        .card1 {
            border: 1px black solid;
            width: 70%;
            margin: auto;
        }

        .card-body1 {
            padding: 50px;
            font-family: 'Courier New', Courier, monospace;

        }

        p {
            text-align: justify;
            margin-bottom: 2em;
            font-family: 'Courier New', Courier, monospace;
        }
    </style>
    <link href="{{ asset('assets/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />

</head>

<body>
    <div class="container">
        <div class="image"></div>
        <div style="float: left;padding:10px;position:fixed;">
            <table>
                <tr>
                   
                    <td>
                        <a href="{{'forestInfo'}}"><button class="btn btn-success">Back</button></a>

                    </td> <td>
                        <a href="javascript:void(0)" class="nav-link" onclick="export2Pdf()"> 
                            <button class="btn btn-info">Download Document</button>
                        </a>

                    </td>
                </tr>
            </table>

        </div>
        <div class="card1">

            <div class="card-body1">
                @if ($data != 0)
                    @foreach ($contents as $item)
                        <div style="float: right">
                            <b>On {{ date('Y-m-d') }}</b>
                        </div>
                        <br><br>
                        <div style="margin-top: 3em;">
                            <b> Names of the citizen: </b>{{ $item->cit_fname . ' ' . $item->cit_lname }} <br>
                            <b> Place of resident: </b>
                            {{ $item->cit_province . ', ' . $item->cit_district . ', ' . $item->cit_sector . ', ' . $item->cit_cell . ', ' . $item->cit_village }}<br>
                            <b> Telephone number: </b>{{ $item->cit_phone }} <br>

                        </div>
                        <div style="margin-top: 3em;text-align:center;text-decoration:underline;">
                            <h5>
                                <b> Approval Document for Harvesting the forest.</b>
                            </h5>
                            <br>
                        </div>
                        <div>
                            <p>
                                This certifies that <b>{{ $item->cit_fname . ' ' . $item->cit_lname }}</b> has got
                                approval to harvest the forest planted on
                                the land
                                having UPI
                                <b>{{ $item->forest_upi }}</b> on the scale of <b>{{ $item->forest_area }}</b> that was
                                previously harvested /Planted on
                                <b>{{ $item->forest_last_harvested_date }}</b>.
                            </p>
                            <p>
                                We assure that the required period to harvest the forest has reached and
                                <b>{{ $item->cit_fname . ' ' . $item->cit_lname }}</b>
                                has already paid neccessary fees <b>({{ $item->amount }}Rwf)</b> to get this document.
                            </p>

                            <p>
                                Regards
                                <br>
                                <img src="/image/signature.jpg" alt="" style="width: 8em;">
                                <br>
                                <b> Appoved, verfied and released by Forest Harvesting</b>
                            </p>
                        </div>
                    @endforeach
                @else
                    <div style="text-align: center">
                        <h3>
                            <label for="" style="color:red">
                                <h3>
                                    Error occured while generating the Document, back to the documents and try
                                    redownloading it.
                                </h3>
                            </label>
                        </h3>
                    </div>
                @endif

            </div>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
    <script>
        const export2Pdf = async () => {
            // alert("hello")
            let printHideClass = document.querySelectorAll('.print-hide');
            printHideClass.forEach(item => item.style.display = 'none');
            let response = await fetch('http://localhost:8000/user/export-pdf', { method: 'GET' });

            if (!response.ok) {
                throw new Error('Error generating PDF');
            }

            let blob = await response.blob();
            let url = window.URL.createObjectURL(blob);

            let link = document.createElement('a');
            link.href = url;
            link.download = 'forest_approval.pdf';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);

            window.URL.revokeObjectURL(url);
                    }



    </script>

</body>

</html>
