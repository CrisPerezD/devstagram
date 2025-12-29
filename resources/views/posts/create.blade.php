@extends('layouts.app')

@section('titulo')
    Crear una Nueva Publicación
@endsection

@section('contenido')
    <div class="flex md:flex-row w-full">
        {{-- Columna izquierda --}}
        <div class="w-full md:w-1/2 px-10 flex justify-center items-center">
            Imagen aquí
        </div>

        {{-- Columna derecha --}}
        <div class="w-full md:w-1/2 p-6 bg-white rounded-lg shadow-xl mt-10 md:mt-0">
            <form action="/crear-cuenta" method="POST" class="w-full space-y-4">
                @csrf
                <div class="mb-5">
                    <label for="titulo" class="mb-2 block uppercase text-gray-500 font-bold">
                        Título
                    </label>
                    <input 
                        id="titulo"
                        name="titulo"
                        type="text"
                        placeholder="Titulo de la Publicación"
                        class="border p-3 w-full rounded-lg @error('titulo') border-red-500 @enderror"
                        value="{{ old('titulo') }}"
                    />
                    @error('titulo')
                        <p class="bg-red-500 text-white my-2 rounded-lg text-sm p-2 text-center">
                            {{ $message  }}
                        </p>
                    @enderror
                </div>

                <div class="mb-5">
                    <label for="descripcion" class="mb-2 uppercase text-gray-500 font-bold">
                        Descripción
                    </label>
                    <textarea 
                        id="descripcion"
                        name="descripcion"                        
                        placeholder="Descripción de la Publicación"
                        class="border p-3 w-full rounded-lg @error('descripcion') border-red-500 @enderror"
                        
                    >{{ old('descripcion') }}</textarea>
                    @error('descripcion')
                        <p class="bg-red-500 text-white my-2 rounded-lg text-sm p-2 text-center">
                            {{ $message  }}
                        </p>
                    @enderror
                </div>

                <input 
                    type="submit"
                    value="Crear Publicación"
                    class="bg-sky-600 hover:bg-sky-700 transition-colors cursor-pointer uppercase font-bold w-full p-3 text-white rounded-lg"
                />
            </form>
        </div>
    </div>
@endsection