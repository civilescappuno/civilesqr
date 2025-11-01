<?php

namespace App\Http\Livewire\Admin;

use Livewire\Component;
use App\Models\Curso;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
class EditCertificado extends Component
{
    public $open=false; // para abrir y cerrar el modal

    public $textStyles = []; // Array para almacenar estilos del elemento de texto
    public $textAStyles = [];
    public $qrAStyles = [];

    public $image;

    public $datoprueba=[];

    protected $listeners = ['guardarEstilos' => 'guardarEstilos'];
    public function mount($image)
    {
        $this->image = Curso::find($image);

        $this->datoprueba=json_decode($this->image->descripcioncertificado, true);
        $A=json_decode($this->image->asisx, true);
        $q=json_decode($this->image->asisy, true);
        $this->textStyles = [
            'fontFamily' => $this->datoprueba['fontFamily'],
            'fontSize' => $this->datoprueba['fontSize'],
            'fontWeight' => $this->datoprueba['fontWeight'],
            'fontStyle' => $this->datoprueba['fontStyle'],
            'top' => $this->datoprueba['top'],
            'left' => $this->datoprueba['left'],
        ];

        // Estilos iniciales para el textoA
        $this->textAStyles = [
            'fontFamily' => $A['fontFamily'],
            'fontSize' => $A['fontSize'],
            'fontWeight' => $A['fontWeight'],
            'fontStyle' => $A['fontStyle'],
            'top' => $A['top'],
            'left' => $A['left']
        ];

        // Estilos iniciales para el qrA
        $this->qrAStyles = [
            'top' => $q['top'],
            'left' => $q['left'],
        ];

        
    }

    public function render()
    {
        return view('livewire.admin.edit-certificado');
    }


    public function guardarEstilos(array $estilos)
    {
        $textStyles = $estilos['textStyles'];
        $textAStyles = $estilos['textAStyles'];
        $qrStyles = $estilos['qrStyles'];

        // Asigna los estilos a las propiedades correspondientes en tu componente

        $this->textStyles = [
            'fontFamily' => $textStyles['fontFamily'],
            'fontSize' => $textStyles['fontSize'],
            'fontWeight' => $textStyles['fontWeight'],
            'fontStyle' => $textStyles['fontStyle'],
            'top' => $textStyles['top'],
            'left' => $textStyles['left'],
        ];

        // Estilos iniciales para el textoA
        $this->textAStyles = [
            'fontFamily' => $textAStyles['fontFamily'],
            'fontSize' => $textAStyles['fontSize'],
            'fontWeight' => $textAStyles['fontWeight'],
            'fontStyle' => $textAStyles['fontStyle'],
            'top' => $textAStyles['top'],
            'left' => $textAStyles['left']
        ];

        // Estilos iniciales para el qrA
        $this->qrAStyles = [
            'top' => $qrStyles['top'],
            'left' => $qrStyles['left'],
        ];

        $this->image->descripcioncertificado=$textStyles;
        $this->image->asisx=$this->textAStyles;
        $this->image->asisy=$qrStyles;
        
        $this->image->save();
        // Asigna otros estilos de textA aquí...

        // Puedes realizar acciones adicionales, como guardar en la base de datos
    }

}
