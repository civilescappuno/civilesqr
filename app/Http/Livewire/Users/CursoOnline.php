<?php

namespace App\Http\Livewire\Users;

use Livewire\Component;
use App\Models\Curso;
use App\Models\Matricula;
use Livewire\WithPagination;

class CursoOnline extends Component
{
    use WithPagination;
    public $curso, $dato;
    public $estado='0';
    public $search;
    public $searchbool=false;
    protected $listeners=['estado'=>'estado', 'search'=>'search', 'codigo'=>'codigo'];

    public function updatingSearch(){
        $this->resetPage();
    }
    
    public function mount(){
        $this->curso=new Curso();
    }

    public function render()
    {
        if($this->estado!="0"){
            if($this->searchbool==true){
                $cursos=Curso::where('capitulo_id', 'like', $this->search)
                    ->where('estado', $this->estado)
                    ->orderBy('id', 'desc')
                    ->paginate(12);
            }
            else{
                $cursos=Curso::where('estado', $this->estado)
                ->orderBy('id', 'desc')
                ->paginate(12);
            };
        }
        else{
            if($this->searchbool==true){
                $cursos=Curso::where('capitulo_id', 'like', $this->search)
                    ->orderBy('id', 'desc')
                    ->paginate(12);
            }
            else{
                $cursos=Curso::where('capitulo_id', 'like', '%'.$this->search.'%')
                    ->orderBy('id', 'desc')
                    ->paginate(12);
            };
        }
        return view('livewire.users.curso-online', compact('cursos'));
    }

    public function codigo($codigo)
    {
        $codigos=Matricula::where('codigo', $codigo)->first();
        if (is_null($codigos))
        {
            session()->flash('message', 'Certificado no encontrado');
        }
        else
        {
            $matricula=Matricula::where('codigo', $codigo)->first();
            $string="type".$codigo[3]."=?".$matricula->id;
            redirect()->route('certificados', compact('string'));
        }
    }

    public function estado($estado){
        $this->estado=$estado;
        $this->resetPage();
    }

    public function search($search){
        if($search!="--Seleccione--"){
            $this->search=$search;
            $this->searchbool=true;
            $this->resetPage();
        }
        else{
            $this->reset(['search', 'searchbool']);
        }
    }
}
