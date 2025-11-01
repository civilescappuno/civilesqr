<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="content-type" content="text/html; charset=utf-8"/>
    <title>Certificado PDF</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <style>
        html{
            width: 100%;
            height: 100%;
            margin: 0;
            padding: 0;
        }
        body{
            background-image: url({{public_path('storage/'.$curso->certificado)}});
            height: 100vh;
            width: 100vh;
            background-size: cover;
            background-cover: center;
        }
        #whiteboard{
            position: relative;
            top: {{$imagey}}px; left: {{$imagex}}px;
            font-family: 'Anton', sans-serif;
            font-family: 'Oswald', sans-serif;
            text-shadow: 2px 2px #FFFFFF;
            font-family: sans-serif;
            /* font-size: 150%; */
            font-style: oblique;
            font-family: 'Pinyon Script', cursive;
            transform: translateX(-50%);
            border: 1px solid green;
            display: inline-block;
        }
        #texta{
            position: relative;
            top: {{$asisy}}px; left: {{$asisx}}px;
            font-family: 'Anton', sans-serif;
            font-family: 'Oswald', sans-serif;
            text-shadow: 2px 2px #FFFFFF;
            font-family: sans-serif;
            /* font-size: 150%; */
            font-style: oblique;
            font-family: 'Pinyon Script', cursive;
            transform: translateX(-50%);
            border: 1px solid green;
            display: inline-block;
        }
        #whiteboardimg{
            position: relative;
            top: {{$texty}}px; left: {{$textx}}px;
        }
        .qr-code {
            display: block;
            max-width: 150%;
            max-height: 150%;
        }
        .qr-wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
            width:105px; /* Adjust this value as needed */
            height: 105px; /* Adjust this value as needed */
            overflow: hidden;
        }
        img{
            top: -15px;
            left: -15px;
            position: relative;
        }
        .footer{
            position: relative;
            font-style: oblique;
            border: 1px solid green;
            display: inline-block;
            top: 624px;
        }

        .foot {
            display: flex;
            justify-content: center;
            align-items: center;
            width:120px; /* Adjust this value as needed */
            height: 150px; /* Adjust this value as needed */
            overflow: hidden;
            left: -40px;
        }
        .imags{
            left: -42px;
        }
    </style>
</head> 
    <div id="whiteboard">
        <div id="text" class="draggable" style="text-decoration: underline; font-size: 22px">|</div>
    </div>
    <div id="texta">
        <div id="text" class="draggable" style="text-decoration: underline; font-size: 22px">En Calidad de Asistente</div>
    </div>
    <div id="whiteboardimg">
        <div class="qr-wrapper">
           <img src="https://chart.googleapis.com/chart?chs=135x135&amp;cht=qr&amp;chl=holamundo&amp;choe=UTF-8"/>
        </div>
    </div>
    <div class="footer">
        <div class="foot">
            <img class="imags" alt="Aspose Barcode" src="https://products.aspose.app/barcode/embed/image.Png?BarcodeType=Code39Extended&Content=cip123&Height=58&Width=200" />
        </div>
    </div>
    
<body>

</body>
</html>