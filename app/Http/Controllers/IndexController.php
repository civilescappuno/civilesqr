<?php

namespace App\Http\Controllers;

use App\Models\Capitulo;
use App\Models\Colegiado;
use App\Models\Matricula;
use App\Models\Persona;
use App\Models\Curso;
use BaconQrCode\Encoder\MatrixUtil;
use Illuminate\Http\Request;
use PDF;
use Carbon\Carbon;
use Hamcrest\Core\IsNot;
use Illuminate\Support\Facades\Auth;
use Illuminate\Auth\Access\Response;
use Illuminate\Support\Facades\Gate;

use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\File;
use Picqer\Barcode\BarcodeGeneratorPNG;
use PDFMerger;



class IndexController extends Controller
{
    public function pdfgenerate()
    {
        $imagePath = public_path('ambiental46.jpg');
    $imageData = File::get($imagePath);
    $qrUrl = QrCode::size(115)->generate('https://cursoscertificados.cippuno.org.pe/');
    
    $barcodeGenerator = new BarcodeGeneratorPNG();
    $barcode = $barcodeGenerator->getBarcode('cip-56789', $barcodeGenerator::TYPE_CODE_128);
    $qr=$qrUrl;
    $pdf = PDF::loadView('pdfdow', compact('imageData', 'qr', 'barcode'))
        ->setPaper('a4', 'landscape') // Establecer tamaño A4 en orientación horizontal
        ->setOption('margin-top', 0)
        ->setOption('margin-bottom', 0)
        ->setOption('margin-left', 0)
        ->setOption('margin-right', 0)
        ->setOption('images', true);

    return $pdf->stream('asd.pdf');
           
    }


    public function index(){
        return view('users.index');
    }

    public function capcursos($request)
    {
        $cursos=Curso::where('capitulo_id', 'like', $request)
        ->orderBy('id', 'desc')
                ->paginate(8);
        return view('users.ccapitulos', compact('cursos'));
    }
    
    public function cursoss(Request $request)
    {
        $id= $request['puno'];
        $cursos=Curso::where('slug', $id)->first();
        if(!is_null($cursos)){
            return view('livewire.users.show-curso', compact('cursos'));
        }
        else{
            abort(404,"Error 404 Slug not Valid");
        }
    }

    public function certificado(Request $request)
    {
        $matricula=substr($request->string,7);
        $matricula;
        $matricula=Matricula::find($matricula);
        $curso=$matricula->curso;
        $individuo=Colegiado::find($matricula->colegiado_id);
        if(is_null($individuo))
        {
            $individuo=Persona::where('id', $matricula->persona_id)->first();
        }
        $withdd=$curso->asisy-26;
        $qr=$curso->horas-22;
        $url = $request->fullUrl();
        $pdf = PDF::loadView('users.certificado0', compact('matricula', 'curso', 'individuo', 'url', 'withdd','qr'))->setPaper('a4', 'landscape');
        return $pdf->stream('CIP CD-Puno.pdf');
        
    }
    public function certificado0(Request $request)
    {
        $matricula=substr($request->string,7);
        $matricula=Matricula::find($matricula);
        $curso=$matricula->curso;
        $individuo=Colegiado::find($matricula->colegiado_id);
        if(is_null($individuo))
        {
            $individuo=Persona::where('id', $matricula->persona_id)->first();
        }
        $textStyles=json_decode($curso->descripcioncertificado, true);
        $textAStyles=json_decode($curso->asisx, true);
        $qrAStyles=json_decode($curso->asisy, true);
    
        $textStyles = [
            'fontFamily' => $textStyles['fontFamily'],
            'fontSize' => $textStyles['fontSize'],
            'fontWeight' => $textStyles['fontWeight'],
            'fontStyle' => $textStyles['fontStyle'],
            'top' => (1.76*intval($textStyles['top']))."px",
            'left' => (1.76*intval($textStyles['left']))."px"
        ];

        // Estilos iniciales para el textoA
        $textAStyles = [
            'fontFamily' => $textAStyles['fontFamily'],
            'fontSize' => $textAStyles['fontSize'],
            'fontWeight' => $textAStyles['fontWeight'],
            'fontStyle' => $textAStyles['fontStyle'],
            'top' => (1.76*intval($textAStyles['top']))."px",
            'left' => (1.76*intval($textAStyles['left']))."px"
        ];

        // Estilos iniciales para el qrA
        $qrAStyles = [
            'top' => (1.76*intval($qrAStyles['top']))."px",
            'left' => (1.76*intval($qrAStyles['left']))."px"
        ];

        $url = $request->fullUrl();

        $imagePath = public_path('storage/'.$curso->certificado);
        $imageData = File::get($imagePath);

        $reverso=null;
        if($curso->reverso)
        {
            $reverso= public_path('storage/'.$curso->reverso);
            $reverso= File::get($reverso);
        }
        
        $imageData = File::get($imagePath);
        $qrUrl = QrCode::size(120)->generate($url);
        $barcodeGenerator = new BarcodeGeneratorPNG();
        $b="C".$matricula->number_cod;
        $barcode = $barcodeGenerator->getBarcode($b, $barcodeGenerator::TYPE_CODE_128);
        
        $pdf = PDF::loadView('users.certificado0', compact('matricula', 'curso', 'individuo', 'url', 'qrUrl', 'barcode', 'imageData', 'textStyles', 'textAStyles', 'qrAStyles', 'reverso'))
        ->setPaper('a4', 'landscape') // Establecer tamaño A4 en orientación horizontal
        ->setOption('page-width', '210mm') // Tamaño A4
        ->setOption('page-height', '297mm')
        ->setOption('margin-top', '0mm')
        ->setOption('margin-right', '0mm')
        ->setOption('margin-bottom', '0mm')
        ->setOption('margin-left', '0mm')
        ->setOption('dpi', 300) // Ajusta la resolución si es necesario
        ->setOption('viewport-size', '1920x1080')
        ->setOption('images', true);

        return $pdf->stream('CIP CD-Puno.pdf');
    }

    public function certificado1(Request $request)
    {
        $matricula=substr($request->string,7);
        $matricula=Matricula::find($matricula);
        $curso=$matricula->curso;
        $individuo=Colegiado::find($matricula->colegiado_id);
        if(is_null($individuo))
        {
            $individuo=Persona::where('id', $matricula->persona_id)->first();
        }
        $textStyles=json_decode($curso->descripcioncertificado, true);
        $textAStyles=json_decode($curso->asisx, true);
        $qrAStyles=json_decode($curso->asisy, true);
    
        $textStyles = [
            'fontFamily' => $textStyles['fontFamily'],
            'fontSize' => $textStyles['fontSize'],
            'fontWeight' => $textStyles['fontWeight'],
            'fontStyle' => $textStyles['fontStyle'],
            'top' => (1.76*intval($textStyles['top']))."px",
            'left' => (1.76*intval($textStyles['left']))."px"
        ];

        // Estilos iniciales para el textoA
        $textAStyles = [
            'fontFamily' => $textAStyles['fontFamily'],
            'fontSize' => $textAStyles['fontSize'],
            'fontWeight' => $textAStyles['fontWeight'],
            'fontStyle' => $textAStyles['fontStyle'],
            'top' => (1.76*intval($textAStyles['top']))."px",
            'left' => (1.76*intval($textAStyles['left']))."px"
        ];

        // Estilos iniciales para el qrA
        $qrAStyles = [
            'top' => (1.76*intval($qrAStyles['top']))."px",
            'left' => (1.76*intval($qrAStyles['left']))."px"
        ];

        $url = $request->fullUrl();

        $imagePath = public_path('storage/'.$curso->certificado);
        $imageData = File::get($imagePath);

        $reverso=null;
        if($curso->reverso)
        {
            $reverso= public_path('storage/'.$curso->reverso);
            $reverso= File::get($reverso);
        }
        
        $imageData = File::get($imagePath);
        $qrUrl = QrCode::size(120)->generate($url);
        $barcodeGenerator = new BarcodeGeneratorPNG();
        $b="C".$matricula->num_participante;
        $barcode = $barcodeGenerator->getBarcode($b, $barcodeGenerator::TYPE_CODE_128);
        
        $pdf = PDF::loadView('users.certificado1', compact('matricula', 'curso', 'individuo', 'url', 'qrUrl', 'barcode', 'imageData', 'textStyles', 'textAStyles', 'qrAStyles', 'reverso'))
        ->setPaper('a4', 'landscape') // Establecer tamaño A4 en orientación horizontal
        ->setOption('page-width', '210mm') // Tamaño A4
        ->setOption('page-height', '297mm')
        ->setOption('margin-top', '0mm')
        ->setOption('margin-right', '0mm')
        ->setOption('margin-bottom', '0mm')
        ->setOption('margin-left', '0mm')
        ->setOption('dpi', 300) // Ajusta la resolución si es necesario
        ->setOption('viewport-size', '1920x1080')
        ->setOption('images', true);

        return $pdf->stream('CIP CD-Puno.pdf');
    }

    public function certificado2(Request $request)
    {
        $matricula=substr($request->string,7);
        $matricula=Matricula::find($matricula);
        $curso=$matricula->curso;
        $individuo=Colegiado::find($matricula->colegiado_id);
        if(is_null($individuo))
        {
            $individuo=Persona::where('id', $matricula->persona_id)->first();
        }
        $textStyles=json_decode($curso->descripcioncertificado, true);
        $textAStyles=json_decode($curso->asisx, true);
        $qrAStyles=json_decode($curso->asisy, true);
    
        $textStyles = [
            'fontFamily' => $textStyles['fontFamily'],
            'fontSize' => $textStyles['fontSize'],
            'fontWeight' => $textStyles['fontWeight'],
            'fontStyle' => $textStyles['fontStyle'],
            'top' => (1.76*intval($textStyles['top']))."px",
            'left' => (1.76*intval($textStyles['left']))."px"
        ];

        // Estilos iniciales para el textoA
        $textAStyles = [
            'fontFamily' => $textAStyles['fontFamily'],
            'fontSize' => $textAStyles['fontSize'],
            'fontWeight' => $textAStyles['fontWeight'],
            'fontStyle' => $textAStyles['fontStyle'],
            'top' => (1.76*intval($textAStyles['top']))."px",
            'left' => (1.76*intval($textAStyles['left']))."px"
        ];

        // Estilos iniciales para el qrA
        $qrAStyles = [
            'top' => (1.76*intval($qrAStyles['top']))."px",
            'left' => (1.76*intval($qrAStyles['left']))."px"
        ];

        $url = $request->fullUrl();

        $imagePath = public_path('storage/'.$curso->certificado);
        $imageData = File::get($imagePath);
        $reverso=null;
	if($curso->reverso)
        {
            $reverso= public_path('storage/'.$curso->reverso);
            $reverso= File::get($reverso);
        }

        $imageData = File::get($imagePath);
        $qrUrl = QrCode::size(120)->generate($url);
        $barcodeGenerator = new BarcodeGeneratorPNG();
        $b="C".$matricula->num_ponente;
        $barcode = $barcodeGenerator->getBarcode($b, $barcodeGenerator::TYPE_CODE_128);
        
        $pdf = PDF::loadView('users.certificado2', compact('matricula', 'curso', 'individuo', 'url', 'qrUrl', 'barcode', 'imageData', 'textStyles', 'textAStyles', 'qrAStyles', 'reverso'))
        ->setPaper('a4', 'landscape') // Establecer tamaño A4 en orientación horizontal
	->setOption('page-width', '210mm') // Tamaño A4
        ->setOption('page-height', '297mm')
        ->setOption('margin-top', '0mm')
        ->setOption('margin-bottom', '0mm')
        ->setOption('margin-left', '0mm')
        ->setOption('margin-right', '0mm')
	->setOption('dpi', 300) // Ajusta la resolución si es necesario
        ->setOption('viewport-size', '1920x1080')
        ->setOption('images', true);

        return $pdf->stream('CIP CD-Puno.pdf');
    }
    public function exportall($cursoId)
    {   
        $curso = Curso::find($cursoId);
        $matriculas = Matricula::where('curso_id', $curso->id)->where('rol', '1')->get();

        // Estilos de texto, textoA y qrA deben defini
        $textStyles=json_decode($curso->descripcioncertificado, true);
        $textAStyles=json_decode($curso->asisx, true);
        $qrAStyles=json_decode($curso->asisy, true);

            $textStyles = [
                'fontFamily' => $textStyles['fontFamily'],
                'fontSize' => $textStyles['fontSize'],
                'fontWeight' => $textStyles['fontWeight'],
                'fontStyle' => $textStyles['fontStyle'],
                'top' => (1.76*intval($textStyles['top']))."px",
                'left' => (1.76*intval($textStyles['left']))."px"
            ];

        // Estilos iniciales para el textoA
            $textAStyles = [
                'fontFamily' => $textAStyles['fontFamily'],
                'fontSize' => $textAStyles['fontSize'],
                'fontWeight' => $textAStyles['fontWeight'],
                'fontStyle' => $textAStyles['fontStyle'],
                'top' => (1.76*intval($textAStyles['top']))."px",
                'left' => (1.76*intval($textAStyles['left']))."px"
            ];

        // Estilos iniciales para el qrA
        $qrAStyles = [
            'top' => (1.76*intval($qrAStyles['top']))."px",
            'left' => (1.76*intval($qrAStyles['left']))."px"
        ];
        $imagePath = public_path('storage/'.$curso->certificado);
        $imageData = File::get($imagePath);
        $reverso=null;
        $pdf2 = PDFMerger::init();
        if($curso->reverso)
        {
            $reverso= public_path('storage/'.$curso->reverso);
            $reverso= File::get($reverso);
        }
        $tempDir = storage_path('temp_pdfs');
        if (!file_exists($tempDir)) {
            mkdir($tempDir, 0755, true);
        }

        foreach ($matriculas as $matricula) {
            $pdfFileName = uniqid('certificado_') . '.pdf';
            $barcodeGenerator = new BarcodeGeneratorPNG();
            $b = "C" . $matricula->number_cod;
            $barcode = $barcodeGenerator->getBarcode($b, $barcodeGenerator::TYPE_CODE_128);
            
            $string="type".$matricula->codigo[3]."=?".$matricula->id;
            $url = route('certificadosasistente', ['string' => $string]);
            $qrUrl = QrCode::size(120)->generate($url);
            $individuo=Persona::find($matricula->persona_id);
            $pdf=PDF::loadView('users.certificado0', compact('matricula', 'curso', 'individuo', 'url', 'qrUrl', 'barcode', 'imageData', 'textStyles', 'textAStyles', 'qrAStyles', 'reverso'))
                ->setPaper('a4', 'landscape')
                ->setOption('page-width', '210mm')
                ->setOption('page-height', '297mm')
                    ->setOption('margin-top', '0mm')
                    ->setOption('margin-right', '0mm')
                    ->setOption('margin-bottom', '0mm')
                    ->setOption('margin-left', '0mm')
                    ->setOption('dpi', 300)
                    ->setOption('viewport-size', '1920x1080')
                    ->setOption('images', true);

            $pdf->save($tempDir . '/' . $pdfFileName);
            $pdf2->addPDF($tempDir . '/' . $pdfFileName, 'all');
        }
        try {
            // Intenta fusionar los certificados en un solo archivo PDF
            $pdf2->merge();
    
            // Obtén el contenido del PDF combinado
            $pdfContent = $pdf2->output();
    
            // Crea una respuesta HTTP con el contenido del PDF
            $response = response($pdfContent);
    
            // Define las cabeceras de la respuesta para indicar que es un archivo PDF
            $response->header('Content-Type', 'application/pdf');
            $response->header('Content-Disposition', 'attachment; filename="certificados.pdf"');
    
            // Devuelve la respuesta HTTP para que el usuario pueda descargar el PDF
            return $response;
        } catch (\Exception $e) {
            // En caso de error, puedes devolver un mensaje de error o una respuesta de error 404 según tus necesidades
            return response("Error al fusionar los certificados.", 404);
        }
    }
}
