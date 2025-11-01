<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Cursos y Certificados') }}</title>

        <!-- Fonts -->
        <link rel="stylesheet" href="https://fonts.bunny.net/css2?family=Nunito:wght@400;600;700&display=swap">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <!-- Styles -->
        @livewireStyles
        @stack('css')
        <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body class="font-sans antialiased">
<div class="mx-2">
    @if ($cursos->count())
    <div class="grid grid-cols-1 md:grid-cols-4 lg:grid-cols-6 gap-4">
        @foreach ($cursos as $item)
            <div class="col-span-2 ...">
            <div class="bg-white overflow-hidden shadow-xl rounded-lg mb-4">
                <div class="">
                   <div class="border bg-gray-400">
                        <div class="text-center">
                            <img class="w-full" src="{{asset('storage/'.$item->flayer)}}" alt="">
                        </div>
                    </div>
                    <div class="border px-4 py-2">
                        <div class="text-center">
                            <h2 class="font-semibold">{{$item->nombre}}</h2>
                        </div>
                    </div>
                    <div class="border px-4 py-2 content-center text-center flex justify-center items-center">
                        <div class="content-center text-center grid grid-flow-col auto-cols-max">
                            <div class="pr-2">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                                </svg>
                            </div>
                            <div class="text-xs font-semibold">
                                @if ($item->fecha_inicio === $item->fecha_fin)
                                    {{ date('d-m-Y', strtotime($item->fecha_inicio)) }}
                                @else
                                    <span>Del </span>{{ date('d-m-Y', strtotime($item->fecha_inicio)) }}<span> al </span>{{ date('d-m-Y', strtotime($item->fecha_fin)) }}
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- <div class="p-4">
                        <div class="" style="text-align:justify">
                            {!!$item->temario!!}
                        </div>
                    </div> -->
                    <div class="p-2 text-center">
                            {{-- @livewire('users.inscripcion-curso', ['curso' => $item], key($item->id)) --}}
                            @if ($item->estado=="1")
                                <!-- <a href="{{route('cursos', $item->nombre)}}">
                                <x-jet-button class="p-2">
                                    Inscribirse
                                </x-jet-button>
                                <input type="hidden" name="dato" value="{{$item->id}}">
                                </a> -->
                                <a target="_blank" href="{{route('cursoss', ['puno'=>$item->slug])}}">
                                <input type="hidden" name="dato" value="{{$item->id}}">
                                    <x-jet-button class="p-2">
                                        Inscribirse
                                    </x-jet-button>
                                </a>
                                <!-- <form method="GET" action="{{route('cursoss')}}">
                                            <input type="hidden" name="kis" value="{{$item->id}}">
                                            <button type="submit" class="w-4">
                                            <x-jet-button class="p-2">
                                                Inscribirse
                                            </x-jet-button>
                                            </button>
                                        </form> -->
                            @endif
                    </div>
                </div>
            </div>
            <input type="hidden" name="dato" value="{{$item->id}}">
            </div>
        @endforeach
    </div>
    @else
        No existe ningun curso
    @endif
        @if ($cursos->haspages())
            <div class="px-6 py-4">
                {{$cursos->links()}}
            </div>
    @endif
</div>
        <script>
            Livewire.on('alert', function(message){
                Swal.fire(
                'Buen trabajo!',
                message,
                'success'
                )
            })
        </script>
    </body>
</html>