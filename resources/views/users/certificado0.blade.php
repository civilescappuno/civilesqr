<div style="page-break-before: always;">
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
        
        background-image: url("data:image/jpeg;base64,{{ base64_encode($imageData) }}");
        width: 100%;
        height: 90%;
        background-size: cover;
        background-repeat: no-repeat;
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
      <div id="text" style="position: absolute; display: inline-block; color: black; font-size: {{ $textStyles['fontSize'] }}; font-family: {{ $textStyles['fontFamily'] }}; font-weight: {{ $textStyles['fontWeight'] }};
        font-style: {{ $textStyles['fontStyle'] }}; left: {{ $textStyles['left'] }}; top: {{ $textStyles['top'] }};">
        <p style="margin-left: -50%; display: inline-block;">{{$individuo->nombres}} {{$individuo->paterno}} {{$individuo->materno}}</p>
      </div>
      <div id="textA" style="position: absolute; display: inline-block; color: black; font-size: {{ $textAStyles['fontSize'] }}; font-family: {{ $textAStyles['fontFamily'] }}; font-weight: {{ $textAStyles['fontWeight'] }};
        font-style: {{ $textAStyles['fontStyle'] }}; left: {{ $textAStyles['left'] }}; top: {{ $textAStyles['top'] }};">
        <p style="margin-left: -50%; display: inline-block;">En calidad de Asistente</p>
      </div>
      <div style="left: {{$qrAStyles['left']}}; top: {{$qrAStyles['top']}}; text-align:center; border: 1px solid white; background: white" class="draggable resizable">
        <div>{{$qrUrl}}</div>
        <div style="font-size: 10px; background: white; display: inline-block; text-align: center">
            CAP-CIVILES: {{$matricula->codigo}}
            </div>
     </div>
     <div style="position: absolute; left: 4px; top: 980px; background: white; text-align: center; display: inline-block;">
      	<div>
          <img class="imags" alt="Aspose Barcode" src="data:image/png;base64,{{ base64_encode($barcode) }}" />
          </div>
         <div style="font-size: 10px; background: white; text-align: center">
              C{{$matricula->number_cod}}
      	 </div>
      </div>
      @if ($curso->reverso)
      <div style="align-self: flex-end; position: relative; top: 10px; width: 100%; height: 996px; z-index: -1;">
        <img class="imags" alt="Aspose Barcode" src="data:image/png;base64,{{ base64_encode($reverso) }}" style="width: 100%; height: 100%;" />
      </div>
      @endif
      
</body>
</html>
</div>
