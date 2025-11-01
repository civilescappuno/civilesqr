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
        
        width: 100%;
        height: 100%;
        background-size: cover;
        background-repeat: no-repeat;
        background-attachment: fixed;
        background-position: center;
    }
    .draggable {
      position: absolute;
    }
  
    .resizable {
      resize: none;
    }
    </style>
</head>
<body>
<div>
<div style="height: 50%;">
@include('users.certificado0')
</div>
<div style="page-break-before: always;"></div>
<div style="height: 50%;">
@include('users.reverso')
</div>
</div>
</body>
</html>
