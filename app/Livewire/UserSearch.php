<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSearch extends Component
{
    // Variables del Formulario
    public $search = '';
    public $name = '';
    public $email = '';
    public $password = '';

    // NUEVA VARIABLE DE ESTADO
    // Si es null = Modo Crear. Si tiene un ID = Modo Editar.
    public $editingId = null;

    protected $rules = [
        'name' => 'required|min:3',
        'email' => 'required|email',
        'password' => 'required|min:6',
    ];

    // --- MODO CREAR ---
    public function save()
    {
        $this->validate();
        
        User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
        ]);

        $this->reset(['name', 'email', 'password']);
        session()->flash('message', '¡Usuario creado con éxito!');
    }

    // --- MODO EDITAR (Cargar datos) ---
    public function edit($id)
    {
        // 1. Buscamos al usuario
        $user = User::find($id);

        // 2. Rellenamos el formulario con sus datos
        $this->editingId = $id; // Activamos "Modo Edición"
        $this->name = $user->name;
        $this->email = $user->email;
        $this->password = ''; // La contraseña no se pre-llena por seguridad
    }

    // --- MODO ACTUALIZAR (Guardar cambios) ---
    public function update()
    {
        // 1. Validamos (Ojo: aquí la validación de password podría ser opcional si no la cambian, pero por simpleza la dejamos required)
        $this->validate([
            'name' => 'required|min:3',
            'email' => 'required|email',
            'password' => 'nullable|min:6', // Nullable por si no quiere cambiar la pass
        ]);

        // 2. Buscamos y actualizamos
        $user = User::find($this->editingId);
        
        $data = [
            'name' => $this->name,
            'email' => $this->email,
        ];

        // Solo actualizamos password si escribió algo nuevo
        if (!empty($this->password)) {
            $data['password'] = Hash::make($this->password);
        }

        $user->update($data);

        // 3. Salimos del modo edición
        $this->cancel();
        
        session()->flash('message', '¡Usuario actualizado correctamente!');
    }

    // --- EL DELETE (Súper fácil) ---
    public function delete($id)
    {
        User::find($id)->delete();
        session()->flash('message', 'Usuario eliminado.');
    }

    // --- CANCELAR EDICIÓN ---
    public function cancel()
    {
        $this->reset(['name', 'email', 'password', 'editingId']);
    }

    public function render()
    {
        // ... (Tu código de búsqueda sigue igual aquí) ...
        $users = User::where('name', 'like', '%' . $this->search . '%')->latest()->take(10)->get();
        return view('livewire.user-search', ['users' => $users]);
    }
}