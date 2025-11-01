<div>
@if (session()->has('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif
@if (session()->has('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif
    <div class="float-left p-2 m-2 text-center">
        <div x-data="{show:false}" class="container">
            <div>
                <div>
                <button @click="show=true" class="p-2"><svg class="w-6 h-6 text-black bg-white dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 16 20">
    <path d="M5 5V.13a2.96 2.96 0 0 0-1.293.749L.879 3.707A2.96 2.96 0 0 0 .13 5H5Z"/>
    <path d="M14.067 0H7v5a2 2 0 0 1-2 2H0v4h7.414l-1.06-1.061a1 1 0 1 1 1.414-1.414l2.768 2.768a1 1 0 0 1 0 1.414l-2.768 2.768a1 1 0 0 1-1.414-1.414L7.414 13H0v5a1.969 1.969 0 0 0 1.933 2h12.134A1.97 1.97 0 0 0 16 18V2a1.97 1.97 0 0 0-1.933-2Z"/>
  </svg></button>
                </div>
                <div style="font-size: 10px;">
                    Importar
                </div>
            </div>
            <div x-show="show" class="fixed inset-0 flex items-center justify-center bg-gray-500 bg-opacity-50">
                <div @click.away="show = false" class="bg-white w-96 p-6 rounded shadow-xl">
                    <div wire:loading wire:target="image" class="mb-4 w-full bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                        <strong class="font-bold">Archivo cargando!</strong>
                        <span class="">Espere un momento</span>
                    </div>

                    <div>
                        <div>
                            Subir archivo de nuevos colegiados
                        </div>
                        <div class="mt-2">
                            <input type="file" wire:model="file" name="documento" class="p-2 m-2" id="customFile">
                        </div>
                        <div class="mt-2">
                            <x-jet-button class="p-2 m-2" wire:click="importexcel">Importar Excel</x-jet-button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="float-left p-2 m-2 text-center">
    <div>
    <button class="p-2" wire:click="exportexcel"><svg class="w-6 h-6 text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 16 20">
    <path d="M5 5V.13a2.96 2.96 0 0 0-1.293.749L.879 3.707A2.96 2.96 0 0 0 .13 5H5Z"/>
    <path d="M13.768 15.475a1 1 0 0 1-1.414-1.414L13.414 13H6a1 1 0 0 1 0-2h7.414l-1.06-1.061a1 1 0 1 1 1.414-1.414L16 10.757V2a1.97 1.97 0 0 0-1.933-2H7v5a2 2 0 0 1-2 2H0v11a1.969 1.969 0 0 0 1.933 2H14a2 2 0 0 0 2-2v-4.757l-2.232 2.232Z"/>
  </svg>
    </button>
    </div>
    <div style="font-size: 10px;">Exportar</div>
    </div>
    
    <div class="float-left p-2 m-2 text-center">
    <div>
    <button class="p-2" wire:click="exportall"><svg class="w-6 h-6 text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 16 18">
    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 1v11m0 0 4-4m-4 4L4 8m11 4v3a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2v-3"/>
  </svg>
    </button>
    </div>
    <div style="font-size: 10px;">Certificados</div>
    </div>

    <br>
    <br>
    <br>
    <hr>

    <div class="my-2 flex">
        <div class="w-full flex">
            <div class="w-full"><x-jet-label value="Nombre" />
            <x-jet-input wire:model="nombre" class="w-full border pl-4" type="text" placeholder="Ingrese el nombre"/></div>
        </div>
        <div class="w-1/4 flex px-2">
            <div class="w-full">
                <x-jet-label value="Buscar DNI" />
                <x-jet-input type="text" wire:model="searchid" class="w-full border" placeholder="DNI"/>
            </div>
        </div>
        <div class="w-1/4 px-2">
            <div class="w-full">
                <x-jet-label value="Seleccione"/>
                <select class="custom-select" name="estado" id="estado" wire:model="individuo">
                    <option selected value="">Todo</option>
                    <option value="1">Participantes</option>
                    <option value="2">Organizador</option>
                    <option value="3">Ponentes</option>
                </select>
            </div>
        </div>
    </div>
    @if ($colegiados->count())
    <table id="pager" class="table table-striped table-bordered text-start w-100 mb-4">
        <thead>
            <tr class="bg-secondary">
                <th scope="col" class="text-center">DNI</th>
                <th scope="col" class="text-center">Nombres</th>
                <th scope="col" class="text-center">Rol</th>
                <th scope="col" class="text-center">Ponente</th>
                <th scope="col" class="text-center">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($colegiados as $colegiado)
            <tr>
                <td>{{ $colegiado->dni }}</td>
                <td class="">{{ $colegiado->nombres }} {{$colegiado->paterno}} {{$colegiado->materno}} {{$codigoscertificados}}</td>
                @if($colegiado->rol=="0")
                <td class="text-center"><span class="badge bg-secondary p-2">Participante</span></td>
                @else
                <td class="text-center"><span class="badge bg-success p-2">Participa en el curso como</span></td>
                @endif

                <td>
                    <!-- <div class="row">
                        <input wire:change="AsignarP({{$colegiado->id}})" type="checkbox" <?php if ($colegiado->rol == "1") { echo 'checked="checked"'; } ?> {{-- value="{{$colegiado->rol}}? : 1 : 0" --}} class="w-4 h-4 text-teal-600 bg-gray-100 rounded border-gray-300 focus:ring-teal-500 dark:focus:ring-teal-600 dark:ring-offset-gray-400 focus:ring-2 dark:bg-gray-300 dark:border-gray-900">
                        <label for="teal-checkbox" class="ml-2 text-sm font-medium text-gray-900 dark:text-gray-700">Asignar Ponente</label>
                    </div> -->
                </td>
                <td>
                    <div class="col d-flex justify-content-center">
                        <div class="w-4 mr-2 transform hover:text-purple-500 hover:scale-110">
                            <a wire:click="$emit('deleteC', {{$colegiado->id}})">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </a>
                        </div>
                        <div class="w-4 mr-2 transform hover:text-purple-500 hover:scale-110">
                            <a wire:click="singin({{$colegiado->dni}})">
                                <svg class="h-4 w-4 text-black"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round">  <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" />  <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z" /></svg>
                            </a>
                        </div>
                        {{-- <form action="{{ route('eliminarparticipante',$colegiado->id_matricula)}}" method="POST">
                            @method('DELETE')
                            @csrf
                            <button class="btn bg-transparent border border-danger">Eliminar</button>
                        </form> --}}
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{-- {{$colegiados->links()}} --}}
        @if ($colegiados->hasPages())
        <div class="px-6 py-4">
            {{$colegiados->links()}}
        </div>
        @endif
    @else   
        <div class="px-4 py-6">No existe datos</div>                
    @endif
    Personas:
    <hr>
    @if ($personas->count())
    <table class="table table-striped table-bordered text-start w-100 mb-2">
        <thead>
            <tr class="bg-secondary">
                <th scope="col" class="text-center">N°</th>
                <th scope="col" class="text-center">DNI</th>
                <th scope="col" class="text-center">Nombres</th>
                <th scope="col" class="text-center">Ponente</th>
                <th scope="col" class="text-center">Organizador</th>
                <th scope="col" class="text-center">Asistente</th>
                <th scope="col" class="text-center">Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $cantidad=1;
            ?>
            @foreach($personas as $persona)
            <tr>
                <td>{{ $cantidad }}</td>
                <td>{{ $persona->dni }}</td>
                <td class="">{{ $persona->nombres }} {{$persona->paterno}} {{$persona->materno}}</td>
                <td>
                    <div class="row">
                    <input wire:change="AsignarC({{$persona->id}})" type="checkbox" <?php if ($persona->rol2 == 1) { echo 'checked="checked"'; } ?> {{-- value="{{$colegiado->rol}}? : 1 : 0" --}} class="w-4 h-4 text-teal-600 bg-gray-100 rounded border-gray-300 focus:ring-teal-500 dark:focus:ring-teal-600 dark:ring-offset-gray-400 focus:ring-2 dark:bg-gray-300 dark:border-gray-900">
                        <label for="teal-checkbox" class="ml-2 text-sm font-medium text-gray-900 dark:text-gray-700">Asignar</label>
                        <a wire:click="singin({{$persona}})" class="pl-2">
                           <svg class="h-4 w-4 text-black"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round">  <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" />  <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z" /></svg>
                        </a>
                    </div>
                </td>
                <td>
                <div class="row">
                        <input wire:change="AsignarC1({{$persona->id}})" type="checkbox" <?php if ($persona->rol1 == 1) { echo 'checked="checked"'; } ?> {{-- value="{{$colegiado->rol}}? : 1 : 0" --}} class="w-4 h-4 text-teal-600 bg-gray-100 rounded border-gray-500 focus:ring-teal-500 dark:focus:ring-teal-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-300 dark:border-gray-600">
                        <label for="teal-checkbox" class="ml-2 text-sm font-medium text-gray-900 dark:text-gray-800">Asignar</label>
                        <a wire:click="singin1({{$persona}})" class="pl-2">
                                <svg class="h-4 w-4 text-black"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round">  <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" />  <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z" /></svg>
                        </a>
                    </div>
                </td>
                <td>
                <div class="row">
                        <input wire:change="AsignarC2({{$persona->id}})" type="checkbox" <?php if ($persona->rol == 1) { echo 'checked="checked"'; } ?> {{-- value="{{$colegiado->rol}}? : 1 : 0" --}} class="w-4 h-4 text-teal-600 bg-gray-100 rounded border-gray-500 focus:ring-teal-500 dark:focus:ring-teal-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-300 dark:border-gray-600">
                        <label for="teal-checkbox" class="ml-2 text-sm font-medium text-gray-900 dark:text-gray-800">Asignar</label>
                        <a wire:click="singin2({{$persona}})" class="pl-2">
                                <svg class="h-4 w-4 text-black"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round">  <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" />  <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z" /></svg>
                            </a>
                    </div>
                </td>
                <td>
                    <div class="col d-flex justify-content-center">
                        <div class="w-4 mr-2 transform hover:text-purple-500 hover:scale-110">
                            <a wire:click="$emit('deleteP', {{$persona->id}})">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </a>
                        </div>
                        <div class="w-4 mr-2 transform hover:text-purple-500 hover:scale-110">
                            <!-- <a wire:click="singin({{$persona->dni}})">
                                <svg class="h-4 w-4 text-black"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round">  <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" />  <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z" /></svg>
                            </a> -->
                        </div>
                        {{-- <form action="{{ route('eliminarparticipante',$persona->id_matricula)}}" method="POST">
                            @method('DELETE')
                            @csrf
                            <button class="btn bg-transparent border border-danger">Eliminar</button>
                        </form> --}}
                    </div>
                </td>
            </tr>
            <?php
            $cantidad++;
            ?>
            @endforeach
        </tbody>
    </table>
        @if ($personas->hasPages())
        <div class="px-6 py-4">
            {{$personas->links()}}
        </div>
        @endif
    @else   
        <div class="px-4 py-6">No existe datos</div>                
    @endif
    @push('js')    
    <script src="sweetalert2.all.min.js"></script>
        <script>
            Livewire.on('deleteC', postId=>{
                Swal.fire({
                title: 'Quieres eliminar el curso?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Si, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    
                    Livewire.emitTo('admin.inscritos-curso', 'deleteCo', postId);
                    Swal.fire(
                        'Eliminado!',
                        'Eliminaste de forma satisfactoria el curso.',
                        'success'
                )
                }
            })
            })
        </script>
        <script>
            Livewire.on('deleteP', postId=>{
                Swal.fire({
                title: 'Quieres eliminar el curso?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Si, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    Livewire.emitTo('admin.inscritos-curso', 'deletePe', postId);
                    Swal.fire(
                        'Eliminado!',
                        'Eliminaste de forma satisfactoria el curso.',
                        'success'
                )
                }
            })
            })
        </script>
    @endpush
</div>