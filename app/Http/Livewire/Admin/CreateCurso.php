<?php

namespace App\Http\Livewire\Admin;

use App\Models\Capitulo;
use App\Models\Curso;
use Livewire\Component;
use Livewire\WithFileUploads;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
class CreateCurso extends Component
{
    use WithFileUploads;
    public $open=false, $slug;
    public $identificador, $temp, $oficialimage, $tempreverso;
    public $nombre, $temario, $fecha_inicio, $fecha_fin, $capitulo, $estado, $image, $images, $reverso;
    protected $rules=[
        'nombre' => 'required',
        'slug' => 'required',
        'temario' => 'required',
        'fecha_inicio' => 'required',
        'fecha_fin' => 'required',
        'estado' => 'required',
        'capitulo' => 'required',
//        '' => 'required|max:100',
        //'content' => 'requered|min:100'
   //     'content' => 'required',
        'images' => 'required|image|max:2048',
        'image' => 'required|image|max:2048'
    ];

    public function generateslug(){
        $this->slug=Str::slug($this->nombre);
    }

    public function mount(){
        $this->identificador=rand();
        $this->temp=rand();
        $this->tempreverso=rand();
    }

    public function render()
    {   $capitulos=Capitulo::all();
        return view('livewire.admin.create-curso', compact('capitulos'));
    }
    public function save(){
        $this->validate();
        Carbon::setLocale('es');
        $image=$this->image->store('posts', 'public');
        $images=$this->images->store('flayer', 'public');
        $fecha_f = Carbon::parse($this->fecha_fin);
        $fecha_i = Carbon::parse($this->fecha_inicio);
        $duracion = strval($fecha_f->diffInDays($fecha_i));
        $textStyles=[];
        $textStyles = [
            'fontFamily' => 'Arial, sans-serif',
            'fontSize' => '22px',
            'fontWeight' => 'bold',
            'fontStyle' => 'italic',
            'top' => '100px',
            'left' => '350px',
        ];

        // Estilos iniciales para el textoA
        $textAStyles = [
            'fontFamily' => 'Arial, sans-serif',
            'fontSize' => '10px',
            'fontWeight' => 'normal',
            'fontStyle' => 'normal',
            'top' => '130px',
            'left' => '340px',
        ];

        // Estilos iniciales para el qrA
        $qrAStyles = [
            'top' => '130px',
            'left' => '340px',
        ];
        $textStyles=json_encode($textStyles);
        $textAStyles=json_encode($textAStyles);
        $qrAStyles=json_encode($qrAStyles);
        $reversos=null;
        if($this->reverso){
            $reversos=$this->reverso->store('reverso', 'public');
        }
        Curso::create([
            'nombre' => $this->nombre,
            'slug' => $this->slug,
            'temario' => $this->temario,
            'duracion' => $duracion,
            'fecha_inicio' => $this->fecha_inicio,
            'fecha_fin' => $this->fecha_fin,
            'descripcioncertificado' => $textStyles,
            'horas' => 652,
            'encabezado' => 569,
            'certificado' => $image,
            'flayer'=>$images,
            'codigo' =>Auth()->user()->id,
            'capitulo_id' => $this->capitulo,
            'estado' =>$this->estado,
            'footer' => 210,
            'asisx'=> $textAStyles,
            'asisy'=> $qrAStyles,
            'reverso' => $reversos
        ]);
        $this->reset(['open', 'nombre', 'temario', 'fecha_inicio','fecha_fin', 'capitulo', 'estado', 'image', 'images', 'reverso']);
        //$this->emit('render');
        $this->identificador=rand();
        $this->temp=rand();
        $this->tempreverso=rand();
        $this->emitTo('admin.show-cursos', 'render');
        $this->emit('alert', 'Se creo el curso');
    }

    public function updatingOpen(){
        if($this->open==false){
            $this->reset(['nombre', 'temario', 'fecha_inicio','fecha_fin', 'capitulo', 'estado', 'image', 'images', 'reverso']);
            $this->emit('resetCKEditor');
        }
    }
}
