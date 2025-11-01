<?php

namespace App\Http\Livewire\Admin;

use App\Models\Capitulo;
use App\Models\Curso;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Illuminate\Support\Str;

class ShowCursos extends Component
{   use WithFileUploads;
    use WithPagination;
    public $search, $temp, $images=null, $cursos, $image=null, $identificador, $reverso=null, $tempreverso;
    public $open_edit=false;
    public $open=false;
    protected $listeners=['render'=>'render', 'delete'];
    protected $rules=[
        'cursos.nombre' => 'required',
        'cursos.slug' => 'required',
        'cursos.temario' => 'required',
        'cursos.fecha_inicio' => 'required',
        'cursos.fecha_fin' => 'required',
        'cursos.estado' => 'required',
        'cursos.capitulo_id' => 'required',
    ];

    public function mount(){
        $this->identificador=rand();
        $this->temp=rand();
        $this->tempreverso=rand();
        $this->cursos=new Curso();
    }

    public function slugfunction(){
        $this->cursos->slug=Str::slug($this->cursos->nombre);
    }

    public function render()
    {  
        $user=Auth()->user();
        if($user->can('admin.users.index')){
            $curso=Curso::where('nombre', 'like', '%'. $this->search.'%')
                ->orderBy('id', 'desc')
                ->paginate(20);
        }
        else{
            $curso=Curso::where('nombre', 'like', '%'. $this->search.'%')
                ->where('cursos.codigo', $user->id)
                ->orderBy('id', 'desc')
                ->paginate(20);
        }
        $capitulos=Capitulo::all();
        return view('livewire.admin.show-cursos', compact('curso', 'capitulos'));
    }

    public function edit(Curso $cursos){
        $this->cursos=$cursos;
        $this->open_edit=true;
        $this->reset(['image', 'images']);
    }

    public function update(){
        $this->validate();
        if ($this->image) {
            Storage::delete([$this->cursos->certificado]);
            $this->cursos->certificado=$this->image->store('posts','public');
        }
        if ($this->images) {
            if ($this->cursos->flayer) {
                Storage::delete([$this->cursos->flayer]);
            }
            $this->cursos->flayer=$this->images->store('flayer','public');
        }
        if ($this->reverso) {
            if ($this->cursos->reverso) {
                Storage::delete([$this->cursos->reverso]);
            }
            $this->cursos->reverso=$this->reverso->store('reverso','public');
        }
        $this->cursos->save();
        $this->reset(['open_edit', 'image', 'images', 'reverso']);
        $this->identificador=rand();
        $this->temp=rand();
        $this->tempreverso=rand();
        $this->emit('alert', 'El curso se actualizo satisfactoriamente');
    }

    public function delete(Curso $curso){
        $curso->delete();
    }

    public function certificado($item){
        $this->emitTo('admin.edit-certificado', 'mount');
        $this->emitTo('admin.edit-certificado', 'render');
    }
}
