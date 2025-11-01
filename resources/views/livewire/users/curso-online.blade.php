<div class="mx-2">
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Mensaje de error si existe -->
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        @if (session()->has('message'))
            <div class="px-4 pb-4">
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                    <strong class="font-bold">Ocurrió un error: </strong>
                    <span class="block sm:inline">{{ session('message') }}</span>
                    <span class="absolute top-0 bottom-0 right-0 px-4 py-3">
                        <svg wire:click="$set('dato', '')" class="fill-current h-6 w-6 text-red-500 cursor-pointer"
                            xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                            <title>Cerrar</title>
                            <path
                                d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.029a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 1 1 1.697 1.697l-2.758 3.152 2.758 3.15a1.2 1.2 0 0 1 0 1.698z" />
                        </svg>
                    </span>
                </div>
            </div>
        @endif
    </div>

    <!-- Cursos -->
    @if ($cursos->count())
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach ($cursos as $item)
                <div class="bg-white shadow-xl rounded-lg flex flex-col overflow-hidden h-full min-h-[360px]">
                    <!-- Imagen -->
                    <div class="h-[480px]  bg-gray-300 flex justify-center items-center">
                        <img class="object-cover w-full h-full" src="{{ 'storage/'.$item->flayer }}" alt="Imagen del curso">
                    </div>

                    <!-- Nombre -->
                    <div class="px-4 py-2 text-center border-t">
                        <h2 class="font-semibold text-gray-800 truncate">{{ $item->nombre }}</h2>
                    </div>

                    <!-- Fecha -->
                    <div class="px-4 py-2 text-sm text-gray-700 border-t flex justify-center items-center space-x-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                        </svg>
                        <span>
                            @if ($item->fecha_inicio === $item->fecha_fin)
                                {{ date('d-m-Y', strtotime($item->fecha_inicio)) }}
                            @else
                                Del {{ date('d-m-Y', strtotime($item->fecha_inicio)) }}
                                al {{ date('d-m-Y', strtotime($item->fecha_fin)) }}
                            @endif
                        </span>
                    </div>

                    <!-- Botón -->
                    <div class="px-4 py-3 mt-auto text-center border-t">
                        @if ($item->estado == "1")
                            <a target="_blank" href="{{ route('cursoss', ['puno' => $item->slug]) }}">
                                <x-jet-button class="p-2 bg-red-900 w-full justify-center">
                                    Inscribirse
                                </x-jet-button>
                            </a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-10 text-gray-500 font-semibold">
            No existe ningún curso disponible actualmente.
        </div>
    @endif

    <!-- Paginación -->
    @if ($cursos->hasPages())
        <div class="px-6 py-4">
            {{ $cursos->links() }}
        </div>
    @endif
</div>

