<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        @page {
            margin: 0; /* Elimina márgenes en la página */
        }

        html{
            width: 100%;
            height: 100%;
            margin: 0;
            padding: 0;
        }

        body {
            background-image: url("data:image/jpeg;base64,{{ base64_encode($imageData) }}");
            width: 100%;
            height: 100%;
            background-size: cover;
        }

        .certificado {
            width: 100vw; /* Ajusta ancho al tamaño de la ventana */
            height: 100vh; /* Ajusta alto al tamaño de la ventana */
            background-size: 100% 100%; /* Ajusta la imagen al 100% de la anchura y altura */
            text-align: center;
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .certificado-content {
            border-radius: 10px; /* Bordes redondeados para el contenido */
            padding: 20px; /* Espacio interior */
            width: 80%; /* Ancho del contenido */
        }

        .certificado-texto {
            font-size: 24px;
            color: #333;
        }

        .qr-image {
            width: 170px; /* Ancho y alto del código QR */
            height: 170px;
            margin-top: 20px; /* Espacio entre el texto y el código QR */
        }
    </style>
    <title>Certificado</title>
</head>
<body>
    {{$qr}}
    <img class="barcode-image" src="data:image/png;base64,{{ base64_encode($barcode) }}" alt="Código de Barras" width="150px">
    <div class="certificado">
        <div class="certificado-content">
            <div class="certificado-texto">
                <p>Este es certificado para</p>
                <h2>Nombre del Participante</h2>
                <p>Por completar el curso</p>
                <img class="barcode-image" src="data:image/png;base64,{{ base64_encode($barcode) }}" alt="Código de Barras" width="150px">
            </div>
        </div>
    </div>
</body>
</html>
