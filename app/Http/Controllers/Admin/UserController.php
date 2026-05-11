<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Institution;
use App\Models\User;
use App\Models\UserLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        $users = User::with('institution')->orderBy('name')->paginate(20);
        return view('admin.users.index', compact('users'));
    }

    public function create(): View
    {
        $institutions = Institution::orderBy('name')->get();
        return view('admin.users.create', compact('institutions'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', 'min:8'],
            'institution_id' => ['required', 'exists:institutions,id'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:255'],
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $validated['is_admin'] = !is_null($validated['institution_id']);

        $user = User::create($validated);

        UserLog::log('create', 'user', $user->id, "Cadastrou usuário: {$user->name}");

        return redirect()->route('admin.users.index')->with('success', 'Administrador cadastrado com sucesso.');
    }

    public function edit(User $user): View
    {
        $institutions = Institution::orderBy('name')->get();
        return view('admin.users.edit', compact('user', 'institutions'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'password' => ['nullable', 'confirmed', 'min:8'],
            'institution_id' => ['required', 'exists:institutions,id'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:255'],
        ]);

        if ($request->filled('password')) {
            $validated['password'] = Hash::make($request->password);
        } else {
            unset($validated['password']);
        }

        $validated['is_admin'] = !is_null($validated['institution_id']);

        $user->update($validated);

        UserLog::log('update', 'user', $user->id, "Atualizou usuário: {$user->name}");

        return redirect()->route('admin.users.index')->with('success', 'Usuário atualizado com sucesso.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            return redirect()->route('admin.users.index')->with('error', 'Você não pode excluir sua própria conta.');
        }

        UserLog::log('delete', 'user', $user->id, "Removeu usuário: {$user->name}");

        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'Usuário removido com sucesso.');
    }

    public function show(User $user): View
    {
        return view('admin.users.show', compact('user'));
    }
}
