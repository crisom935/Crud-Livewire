<?php

use Livewire\Component;

new class extends Component {
    //
};
?>

<div class="p-6 max-w-4xl mx-auto">

    {{-- MENSAJE DE ÉXITO --}}
    @if (session()->has('message'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
            {{ session('message') }}
        </div>
    @endif

    {{-- FORMULARIO DE CREACIÓN --}}
    <div class="bg-white p-4 rounded-lg shadow-md mb-6">
        <h2 class="text-xl font-bold mb-4">Crear Nuevo Usuario</h2>

        <form wire:submit="{{ $editingId ? 'update' : 'save' }}">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                {{-- Nombre --}}
                <div>
                    <input type="text" wire:model="name" placeholder="Nombre" class="w-full p-2 border rounded">
                    @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                {{-- Email --}}
                <div>
                    <input type="email" wire:model="email" placeholder="Correo" class="w-full p-2 border rounded">
                    @error('email') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                {{-- Password --}}
                <div>
                    <input type="password" wire:model="password" placeholder="Contraseña"
                        class="w-full p-2 border rounded">
                    @error('password') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
            </div>

            {{-- BOTONES DINÁMICOS --}}
            <div class="mt-4 flex gap-2">
                <button type="submit"
                    class="px-4 py-2 rounded text-white {{ $editingId ? 'bg-yellow-500 hover:bg-yellow-600' : 'bg-blue-600 hover:bg-blue-700' }}">
                    {{ $editingId ? 'Actualizar Usuario' : 'Guardar Usuario' }}
                </button>

                @if($editingId)
                    <button type="button" wire:click="cancel"
                        class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                        Cancelar Edición
                    </button>
                @endif
            </div>
        </form>
    </div>

    {{-- BUSCADOR Y LISTA DE USUARIOS --}}

    <div class="p-6">
        {{-- Input de Búsqueda --}}
        <div class="mb-4">
            <input type="text" wire:model.live="search" placeholder="Buscar usuario..."
                class="w-full p-2 border border-gray-300 rounded-lg">
            {{--
            ANÁLISIS LÓGICO:
            wire:model.live="search" -> Esto conecta el input con la variable $search de PHP.
            .live -> Le dice a Livewire: "¡Actualiza el servidor cada vez que escriba una letra!"
            Sin .live, solo actualizaría al perder el foco (blur).
            --}}
        </div>

        {{-- Lista de Resultados --}}
        <ul class="bg-white border border-gray-200 rounded-lg shadow-sm">
            @foreach($users as $user)
                <li class="p-3 border-b border-gray-100 last:border-b-0 hover:bg-gray-50 flex justify-between items-center">

                    {{-- Datos del usuario --}}
                    <div>
                        <span class="font-bold text-gray-800">{{ $user->name }}</span>
                        <span class="text-sm text-gray-500 ml-2">{{ $user->email }}</span>
                    </div>

                    {{-- Botones de Acción --}}
                    <div class="flex gap-2">
                        {{-- Botón EDITAR --}}
                        <button wire:click="edit({{ $user->id }})"
                            class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded text-sm hover:bg-yellow-200 transition">
                            Editar
                        </button>

                        {{-- Botón BORRAR (Con confirmación nativa de Livewire) --}}
                        <button wire:click="delete({{ $user->id }})"
                            wire:confirm="¿Estás seguro de borrar a {{ $user->name }}?"
                            class="bg-red-100 text-red-700 px-3 py-1 rounded text-sm hover:bg-red-200 transition">
                            Borrar
                        </button>
                    </div>

                </li>
            @endforeach
        </ul>
    </div>