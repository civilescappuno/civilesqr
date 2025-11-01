<?php

namespace App\Http\Livewire\Admin;

use App\Exports\UsersExport;
use App\Models\Capitulo;
use App\Models\Colegiado;
use App\Models\Curso;
use App\Models\Matricula;
use App\Models\Persona;
use Livewire\Component;
use PDF;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;
use Livewire\WithFileUploads;
use App\Imports\PersonaImport;

class InscritosCurso extends Component
{
    use WithPagination;
    use WithFileUploads;

    public $cursos;
    public $rol;
    public $Ponentes;
    public $matricula;
    public $nombre;
    public $searchid;
    public $individuo;
    public $cargo;
    public $file;
    protected $listeners=['render'=>'render', 'deleteCo', 'deletePe'];
    public function mount(Curso $curso){
        $this->cursos=$curso;
    }
    public function updating()
    {
        $this->resetPage();
    }

    public function render()
{
    $search = $this->nombre;
    $searchdni = $this->searchid;
    $individual = $this->individuo;

    $colegiadosQuery = Matricula::join('colegiados', 'matriculas.colegiado_id', '=', 'colegiados.id')
        ->select('matriculas.id AS id_matricula', 'colegiados.id', 'colegiados.dni', 'colegiados.nombres', 'colegiados.paterno', 'colegiados.materno', 'matriculas.rol')
        ->where('matriculas.curso_id', $this->cursos->id)
        ->where(function ($query) use ($search) {
            $query->orWhere('colegiados.nombres', 'like', "%$search%");
            $query->orWhere('colegiados.paterno', 'like', "%$search%");
            $query->orWhere('colegiados.materno', 'like', "%$search%");
        })
        ->where('colegiados.dni', 'like', '%' . $searchdni . '%');

    if (!empty($individual)) {
        if ($individual == 1) {
            $colegiadosQuery->where('matriculas.rol', 'like', '%1%');
        } elseif ($individual == 2) {
            $colegiadosQuery->where('matriculas.rol1', 'like', '%1%');
        } elseif ($individual == 3) {
            $colegiadosQuery->where('matriculas.rol2', 'like', '%1%');
        }
    }

    $colegiados = $colegiadosQuery->paginate(30);

    $personasQuery = Matricula::join('personas', 'matriculas.persona_id', '=', 'personas.id')
        ->select('matriculas.id AS id_matricula', 'personas.id', 'personas.dni', 'personas.nombres', 'personas.paterno', 'personas.materno', 'matriculas.rol', 'matriculas.rol1', 'matriculas.rol2')
        ->where('matriculas.curso_id', $this->cursos->id)
        ->where(function ($query) use ($search) {
            $query->orWhere('personas.nombres', 'like', "%$search%");
            $query->orWhere('personas.paterno', 'like', "%$search%");
            $query->orWhere('personas.materno', 'like', "%$search%");
        })
        ->where('personas.dni', 'like', '%' . $searchdni . '%');

    if (!empty($individual)) {
        if ($individual == 1) {
            $personasQuery->where('matriculas.rol', 'like', '%1%');
        } elseif ($individual == 2) {
            $personasQuery->where('matriculas.rol1', 'like', '%1%');
        } elseif ($individual == 3) {
            $personasQuery->where('matriculas.rol2', 'like', '%1%');
        }
    }

    $personas = $personasQuery->paginate(30);

    return view('livewire.admin.inscritos-curso', compact('colegiados', 'personas'));
}


    public function AsignarP(Colegiado $colegiado)
    {
        $matricula=$colegiado->matriculas;
        foreach ($matricula as $key => $value) {
            if($value->curso_id==$this->cursos->id)
            {
                if ($value->rol=="0") {
                    $value->rol="1";
                } else if ($value->rol=="0") {
                    $value->rol="0";
                }
                $value->save();
            }
        }
        /* if ($matricula[0]->rol=="0") {
            $matricula[0]->rol="1";
        } else {
            $matricula[0]->rol="0";
        }
        $matricula[0]->save(); */
    }
    public function AsignarC(Persona $colegiado)
    {   
        $matricula=$colegiado->matriculas;
        foreach ($matricula as $key => $value) {
            if($value->curso_id==$this->cursos->id)
            {
                if ($value->rol2=="0") {
                    $value->rol2="1";
                    $cantidad= Matricula::where('rol', '=','1')->count()+Matricula::where('rol1', '=','1')->count()+Matricula::where('rol2', '=','1')->count();
                    $value->num_ponente=$cantidad+1;
                } else {
                    $value->rol2="0";
                }
                $value->save();
            }
        }
        /* $matricula=$colegiado->matriculas;
        foreach ($matricula as $key => $value) {
            if($value->curso_id==$this->cursos->id)
            {
                if ($value->rol=="0") {
                    $value->rol="1";
                } else {
                    $value->rol="0";
                }
                $value->save();
            }
        } */
    }

    public function AsignarC1(Persona $colegiado)
    {
        $allmatricuala= Matricula::get();
        $matricula=$colegiado->matriculas;
        foreach ($matricula as $key => $value) {
            if($value->curso_id==$this->cursos->id)
            {
                if ($value->rol1=="0") {
                    $value->rol1="1";
                    $cantidad= Matricula::where('rol', '=','1')->count()+Matricula::where('rol1', '=','1')->count()+Matricula::where('rol2', '=','1')->count();
                    $value->num_participante=$cantidad+1;
                } else {
                    $value->rol1="0";
                }
                $value->save();
            }
        }
    }

    public function AsignarC2(Persona $colegiado)
    {
        $matricula=$colegiado->matriculas;
        foreach ($matricula as $key => $value) {
            if($value->curso_id==$this->cursos->id)
            {
                if ($value->rol=="0") {
                    $value->rol="1";
                    $cantidad= Matricula::where('rol', '=','1')->count()+Matricula::where('rol1', '=','1')->count()+Matricula::where('rol2', '=','1')->count();
                    $value->number_cod=$cantidad+1;
                } else {
                    $value->rol="0";
                }
                $value->save();
            }
        }
    }
    public function deleteCo(Colegiado $colegiado){
        $matriculas = Matricula::where('colegiado_id', $colegiado->id)
            ->where('curso_id', $this->cursos->id)
            ->first();
        $matriculas->delete();
    }

    public function deletePe(Persona $persona){
        $matriculas = Matricula::where('persona_id', $persona->id)
            ->where('curso_id', $this->cursos->id)
            ->first();
        $matriculas->delete();
    }
    public $codigoscertificados;

    public function singin($colegiad){
        $colegiado=$colegiad['dni'];
        $colegiados=Matricula::join('colegiados', 'colegiados.id', '=', 'matriculas.colegiado_id')
            ->select('matriculas.id', 'matriculas.codigo')
            ->where('matriculas.curso_id', $this->cursos->id)
            ->where('colegiados.dni', $colegiado)
            ->first();
        if(is_null($colegiados))
        {
            $colegiados=Matricula::join('personas', 'personas.id', '=', 'matriculas.persona_id')
                ->select('matriculas.id', 'matriculas.codigo', 'matriculas.rol2')
                ->where('matriculas.curso_id', $this->cursos->id)
                ->where('personas.dni', $colegiado)
                ->first();
        }
        if ($colegiados->rol2==1) {
            $string="type".$colegiados->codigo[3]."=?".$colegiados->id;
            redirect()->route('certificadosponentes', compact('string'));
        }
    }

    public function singin1($colegiad){
        $colegiado=$colegiad['dni'];
        $colegiados=Matricula::join('colegiados', 'colegiados.id', '=', 'matriculas.colegiado_id')
            ->select('matriculas.id', 'matriculas.codigo')
            ->where('matriculas.curso_id', $this->cursos->id)
            ->where('colegiados.dni', $colegiado)
            ->first();
        if(is_null($colegiados))
        {
            $colegiados=Matricula::join('personas', 'personas.id', '=', 'matriculas.persona_id')
                ->select('matriculas.id', 'matriculas.codigo', 'matriculas.rol1')
                ->where('matriculas.curso_id', $this->cursos->id)
                ->where('personas.dni', $colegiado)
                ->first();
        }
        if ($colegiados->rol1==1) {
            $string="type".$colegiados->codigo[3]."=?".$colegiados->id;
            redirect()->route('certificadosorganizador', compact('string'));
        }
    }
    public function singin2($colegiados){
        $colegiado=$colegiados['dni'];
        
        $colegiados=Matricula::join('colegiados', 'colegiados.id', '=', 'matriculas.colegiado_id')
            ->select('matriculas.id', 'matriculas.codigo')
            ->where('matriculas.curso_id', $this->cursos->id)
            ->where('colegiados.dni', $colegiado)
            ->first();
        if(!$colegiados)
        {
            $colegiados=Matricula::join('personas', 'personas.id', '=', 'matriculas.persona_id')
                ->select('matriculas.id', 'matriculas.codigo','matriculas.rol')
                ->where('matriculas.curso_id', $this->cursos->id)
                ->where('personas.dni', $colegiado)
                ->first();
        }
        if ($colegiados->rol==1) {
            $string="type".$colegiados->codigo[3]."=?".$colegiados->id;
            redirect()->route('certificadosasistente', compact('string'));
        }
    }
    
    public function gcertificados(){
        $colegiados = Matricula::join('colegiados', 'matriculas.colegiado_id', '=', 'colegiados.id')
            ->select('matriculas.id','matriculas.codigo')
            ->where('matriculas.curso_id', $this->cursos->id)
            ->get();
        $personas = Matricula::join('personas', 'matriculas.persona_id', '=', 'personas.id')
            ->select('matriculas.codigo')
            ->where('matriculas.curso_id', $this->cursos->id)
            ->get();
        //Creas el objeto para trabajar
        foreach ($colegiados as $key => $value) {
            /* $string="type".$value->codigo[3]."=?".$value->id; */
            //Una vez descargues la librería, haces el enlace
            /* $pdf = new DOMPDF(); */
            /* $pdf = PDF::loadView('users.certificado')->setPaper('a4', 'landscape'); */
            
            /* $pdf->load_html($html); */
            /* $pdf->render();
            $pdf->stream("Admit card.pdf",array("Attachment"=>0)); */
            /* response()->streamDownload(function () use($pdf) {
                echo  $pdf->stream();
            }, 'invoice'.$key.'.pdf'); */
            /* $pdf->clear(); */
            /* return $pdf->stream('tutsmake.pdf'); */
            /* redirect()->route('certificados', compact('string')); */
        }
    }

    public function exportexcel()
    {
        $search=$this->nombre;
        $searchdni=$this->searchid;
        $colegiados = Matricula::join('colegiados', 'matriculas.colegiado_id', '=', 'colegiados.id')
                ->select('matriculas.id AS id_matricula', 'colegiados.id', 'colegiados.dni', 'colegiados.nombres', 'colegiados.paterno', 'colegiados.materno', 'matriculas.rol', 'colegiados.telefono', 'colegiados.email')
                ->where('matriculas.curso_id', $this->cursos->id)
                ->where(function ($query) use ($search) {
                    $query = $query->orWhere('colegiados.nombres','like',"%$search%");
                    $query = $query->orWhere('colegiados.paterno','like',"%$search%");
                    $query = $query->orWhere('colegiados.materno','like',"%$search%");
                  })
                  ->where('colegiados.dni', 'like', '%'.$this->searchid.'%')
                  ->where('matriculas.rol', 'like','%'.$this->individuo.'%')
                ->get();

            $personas = Matricula::join('personas', 'matriculas.persona_id', '=', 'personas.id')
                ->select('matriculas.id AS id_matricula', 'personas.id', 'personas.dni', 'personas.nombres', 'personas.paterno', 'personas.materno', 'matriculas.rol', 'personas.telefono', 'personas.email')
                ->where('matriculas.curso_id', $this->cursos->id)
                ->where(function ($query) use ($search) {
                    $query = $query->orWhere('personas.nombres','like',"%$search%");
                    $query = $query->orWhere('personas.paterno','like',"%$search%");
                    $query = $query->orWhere('personas.materno','like',"%$search%");
                  })
                  ->where('personas.dni', 'like', '%'.$this->searchid.'%')
                  ->where('matriculas.rol', 'like','%'.$this->individuo.'%')
                ->get();
        return Excel::download(new usersExport($colegiados, $personas, $this->cursos), 'users.xlsx');
    }

    public $pathh;
    public function importexcel()
    {
        $this->validate([
            'file' => 'required|file|mimes:xlsx',
        ]);

        if ($this->file && $this->file->getClientOriginalExtension() === 'xlsx') {
            $path = $this->file->getRealPath();

            try {
                // Importa los datos desde el archivo Excel utilizando la clase PersonaImport
                $dataFromExcel = Excel::toArray(new PersonaImport(), $path)[0];
                if (!isset($dataFromExcel[0]['dni'])) {
                    session()->flash('success', 'El archivo no contiene la columna "dni".');
                    return;
                }

                if (!isset($dataFromExcel[0]['nombres'])) {
                    session()->flash('success', 'El archivo no contiene la columna "nombres".');
                    return;
                }

                if (!isset($dataFromExcel[0]['paterno'])) {
                    session()->flash('error', 'El archivo no contiene la columna "paterno".');
                    return;
                }

                if (!isset($dataFromExcel[0]['materno'])) {
                    session()->flash('error', 'El archivo no contiene la columna "materno".');
                    return;
                }

                if (!isset($dataFromExcel[0]['direccion'])) {
                    session()->flash('error', 'El archivo no contiene la columna "dirección".');
                    return;
                }

                if (!isset($dataFromExcel[0]['email'])) {
                    session()->flash('error', 'El archivo no contiene la columna "email".');
                    return;
                }

                if (!isset($dataFromExcel[0]['telefono'])) {
                    session()->flash('error', 'El archivo no contiene la columna "telefono".');
                    return;
                }

                foreach ($dataFromExcel as $row) {
                    
                    $dni = $row['dni']; // Asegúrate de adaptar esto a la estructura de tu Excel

                    // Verificar si la persona ya existe en la tabla personas
                    $persona = Persona::where('dni', $dni)->first();

                    if (!$persona) {
                        // Si la persona no existe, crear una nueva entrada en la tabla personas
                        $persona = Persona::create([
                            'dni' => $dni,
                            'nombres' => $row['nombres'],
                            'paterno' => $row['paterno'],
                            'materno' => $row['materno'],
                            'telefono' => substr($row['telefono'], 0, 12), // Limita el teléfono a 255 caracteres
                            'email' => $row['email'],
                            'direccion' => $row['direccion'],
                            // ... otros campos de persona ...
                        ]);
                    }

                    // Verificar si la persona ya está matriculada en el curso
                    $cursoId = $this->cursos->id; // Asegúrate de obtener el ID del curso correctamente
                    $matriculaExistente = Matricula::where('curso_id', $cursoId)
                        ->where('persona_id', $persona->id)
                        ->first();

                    if (!$matriculaExistente) {
                        $permitted_chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
                        $idmatriculua= Matricula::latest()->first();
                        $codigo = substr(str_shuffle($permitted_chars), 0, 1). $this->cursos->nombre[0] . $idmatriculua->id.substr(str_shuffle($permitted_chars), 0, 1);
                        $cantidad= Matricula::where('rol', '=','1')->count()+Matricula::where('rol1', '=','1')->count()+Matricula::where('rol2', '=','1')->count();
                        Matricula::create([
                            'curso_id' => $cursoId,
                            'persona_id' => $persona->id,
                            'codigo' => $codigo,
                            'number_cod' => $cantidad
                        ]);
                    }
                }
            } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
                // Si se produce una excepción de validación (por ejemplo, falta la columna "DNI"), muestra un mensaje de error personalizado
                session()->flash('error', 'El archivo no coincide con el formato esperado.');
            } catch (\Illuminate\Database\QueryException $e) {
                // Si se produce un error de base de datos (por ejemplo, el teléfono es demasiado largo), muestra un mensaje de error personalizado
                session()->flash('error', 'Error al insertar datos en la base de datos: ' . $e->getMessage());
            }

            session()->flash('success', 'Los datos se importaron correctamente.');
        } else {
            session()->flash('error', 'Cargar archivo.');
        }

        $this->file = null;
    }

    public function exportall(){
        $id=$this->cursos->id;
        redirect()->route('exportall', compact('id'));
    }
}
