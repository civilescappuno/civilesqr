<div>
    <div class="ml-4">
        <div class="text-right">
            <x-jet-button class="text-right px-2" wire:click="$set('open', true)">
                crear new curso
            </x-jet-button>
        </div>
    
        <x-jet-dialog-modal class="pt-6 text-left" wire:model="open">
            <x-slot name='title' class="text-left">
                Crear un nuevo curso
            </x-slot>
            <x-slot name='content'>
                <div wire:loading wire:target="image" class="mb-4 w-full bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                    <strong class="font-bold">Imagen cargando!</strong>
                    <span class="">Espere un momento</span>
                </div>
                <div class="grid grid-cols-2 gap-6">
                    <div class="col-span-2">
                        <x-jet-label value="Titulo del Curso"/>
                        <x-jet-input class="w-full" type="text" wire:model="nombre" wire:keyup='generateslug' placeholder="Ingrese el titulo del curso" />
                        <x-jet-input-error for="nombre" />
                    </div>
                    <div class="col-span-2">
                        <div wire:ignore>
                            <x-jet-label value="Temario del Curso"/>
                            <textarea id="editor" class="form-control w-full" cols="20" rows="10" wire:model.defer="temario"></textarea>
                        </div>
                        <x-jet-input-error for="temario" />
                    </div>
                    <div class="">
                        <x-jet-label value="Fecha de inicio del Curso"/>
                        <x-jet-input required class="w-full" type="date" wire:model.defer="fecha_inicio"/>
                        <x-jet-input-error for="fecha_inicio" />
                    </div>
                    <div class="">
                        <x-jet-label value="Fecha de finalización del Curso"/>
                        <x-jet-input required class="w-full" type="date" wire:model.defer="fecha_fin"/>
                        <x-jet-input-error for="fecha_fin" />
                    </div>
                    <div class="">
                        <x-jet-label value="Capitulo"/>
                        <select class="custom-select" name="estado" id="estado" wire:model="capitulo">
                            <option selected>--Seleccione--</option>
                            @foreach ($capitulos as $item)
                            <option value="{{$item->id}}">{{$item->nombre}}</option>
                            @endforeach
                        </select>
                        <x-jet-input-error for="capitulo" />
                    </div>
                    <div class="">
                        <x-jet-label value="Estado del curso"/>
                        <select class="custom-select" name="estado" id="estado" wire:model="estado">
                            <option selected>--Seleccione--</option>
                            <option selected value="1">En espera</option>
                            <option value="2">En proceso</option>
                            <option value="3">Finalizado</option>
                        </select>
                        <x-jet-input-error for="estado" />
                    </div>
                    <div class="">
                        <div x-data="{show:false}" class="container flex mx-auto">
                            <x-jet-label value="Flayer"/>
                            <button @click="show=true" class="w-4 h-4 mx-2" type="button">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 -2 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </button>
                            <div x-show="show" class="absolute inset-0 flex items-center justify-center bg-gray-400 bg-opacity-50">
                                <div @click.away="show = false" class="w-full p-6 bg-white ">
                                    <div class="mt-4">
                                        <div wire:loading wire:target="image" class="mb-4 w-full bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                                            <strong class="font-bold">Imagen cargando!</strong>
                                            <span class="">Espere un momento</span>
                                        </div>
                                        @if ($images)
                                                <img class="mb-4 w-full" src="{{$images->temporaryUrl()}}" alt="">
                                        @else
                                            <div class="flex items-center justify-between">
                                                <h3 class="">Subir imagen</h3>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-center w-full">
                            <div class="flex items-center justify-center w-full">
                                <label for="dropzone-file" class="flex flex-col items-center justify-center w-full border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 dark:hover:bg-bray-800 dark:bg-gray-700 hover:bg-gray-100 dark:border-gray-600 dark:hover:border-gray-500 dark:hover:bg-gray-600">
                                <x-jet-label value="Subir archivo flayers"/>
                                    <div class="flex flex-col items-center justify-center">
                                        <svg class="w-8 h-8 text-gray-500 dark:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 16">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 13h3a3 3 0 0 0 0-6h-.025A5.56 5.56 0 0 0 16 6.5 5.5 5.5 0 0 0 5.207 5.021C5.137 5.017 5.071 5 5 5a4 4 0 0 0 0 8h2.167M10 15V6m0 0L8 8m2-2 2 2"/>
                                        </svg>
                                    </div>
                                    <input id="dropzone-file" type="file" class="hidden" wire:model="images" id="{{$temp}}">
                                    <x-jet-input-error for="images" />
                                </label>
                            </div> 
                        </div>
                    </div>
                    <div class="">
                        <div x-data="{show:false}" class="container flex mx-auto">
                            <x-jet-label value="Diseño"/>
                            <button @click="show=true" class="w-4 h-4 mx-2" type="button">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 -2 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </button>
                            <div x-show="show" class="absolute inset-0 flex items-center justify-center bg-gray-400 bg-opacity-50">
                                <div @click.away="show = false" class="w-full p-6 bg-white ">
                                    <div class="mt-4">
                                        <div wire:loading wire:target="image" class="mb-4 w-full bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                                            <strong class="font-bold">Imagen cargando!</strong>
                                            <span class="">Espere un momento</span>
                                        </div>
                                        <!-- @if ($image)
                                                <img class="mb-4 w-full" src="{{$image->temporaryUrl()}}" alt="">
                                        @endif -->
                                        @if ($image)
                                                <img class="mb-4 w-full" src="{{$image->temporaryUrl()}}" alt="">
                                        @else
                                            <div class="flex items-center justify-between">
                                                <h3 class="">Subir imagen</h3>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center justify-center w-full">
                            <div class="flex items-center justify-center w-full">
                                <label for="dropzone-files" class="flex flex-col items-center justify-center w-full border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 dark:hover:bg-bray-800 dark:bg-gray-700 hover:bg-gray-100 dark:border-gray-600 dark:hover:border-gray-500 dark:hover:bg-gray-600">
                                <x-jet-label value="Subir archivo Fondo"/>
                                    <div class="flex flex-col items-center justify-center">
                                        <svg class="w-8 h-8 text-gray-500 dark:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 16">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 13h3a3 3 0 0 0 0-6h-.025A5.56 5.56 0 0 0 16 6.5 5.5 5.5 0 0 0 5.207 5.021C5.137 5.017 5.071 5 5 5a4 4 0 0 0 0 8h2.167M10 15V6m0 0L8 8m2-2 2 2"/>
                                        </svg>
                                    </div>
                                    <input id="dropzone-files" type="file" class="hidden" wire:model="image" id="{{$identificador}}">
                                    <x-jet-input-error for="image" />
                                </label>
                            </div> 
                        </div>
                    </div>
                    <div class="">
                        <div x-data="{show:false}" class="container flex mx-auto">
                            <x-jet-label value="Reverso"/>
                            <button @click="show=true" class="w-4 h-4 mx-2" type="button">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 -2 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </button>
                            <div x-show="show" class="absolute inset-0 flex items-center justify-center bg-gray-400 bg-opacity-50">
                                <div @click.away="show = false" class="w-full p-6 bg-white ">
                                    <div class="mt-4">
                                        <div wire:loading wire:target="image" class="mb-4 w-full bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                                            <strong class="font-bold">Imagen cargando!</strong>
                                            <span class="">Espere un momento</span>
                                        </div>
                                        <!-- @if ($image)
                                                <img class="mb-4 w-full" src="{{$image->temporaryUrl()}}" alt="">
                                        @endif -->
                                        @if ($reverso)
                                                <img class="mb-4 w-full" src="{{$reverso->temporaryUrl()}}" alt="">
                                        @else
                                            <div class="flex items-center justify-between">
                                                <h3 class="">Subir imagen</h3>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center justify-center w-full">
                            <div class="flex items-center justify-center w-full">
                                <label for="dropzone-filess" class="flex flex-col items-center justify-center w-full border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 dark:hover:bg-bray-800 dark:bg-gray-700 hover:bg-gray-100 dark:border-gray-600 dark:hover:border-gray-500 dark:hover:bg-gray-600">
                                <x-jet-label value="Subir archivo reverso (opcional)"/>
                                    <div class="flex flex-col items-center justify-center">
                                        <svg class="w-8 h-8 text-gray-500 dark:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 16">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 13h3a3 3 0 0 0 0-6h-.025A5.56 5.56 0 0 0 16 6.5 5.5 5.5 0 0 0 5.207 5.021C5.137 5.017 5.071 5 5 5a4 4 0 0 0 0 8h2.167M10 15V6m0 0L8 8m2-2 2 2"/>
                                        </svg>
                                    </div>
                                    <input id="dropzone-filess" type="file" class="hidden" wire:model="reverso" id="{{$tempreverso}}">
                                </label>
                            </div> 
                        </div>
                    </div>
                </div>
            </x-slot>
            <x-slot name='footer'>
                <div class="px-2">
                    <x-jet-secondary-button wire:click="$set('open', false)">
                        Cancelar
                    </x-jet-secondary-button>
                </div>
                <div class="px-2">
                    <x-jet-button wire:click="save" {{-- wire:loading.attr="disabled" wire:target="save, image" --}} class="disabled:opacity-25">
                        Crear
                    </x-jet-button>
                </div>
            </x-slot>
        </x-jet-modal>
        @push('js')
            <script src="https://cdn.ckeditor.com/ckeditor5/35.2.0/classic/ckeditor.js"></script>
            <script>
                ClassicEditor
                    .create( document.querySelector( '#editor' ) )
                    .then(function(editor){
                        editor.model.document.on('change:data', ()=>{
                            @this.set('temario', editor.getData());
                        });
                        Livewire.on('resetCKEditor', ()=>{
                            editor.setData('');
                        })
                    })
                    .catch( error => {
                        console.error( error );
                    } );
            </script>
        @endpush
    </div>    
</div>
