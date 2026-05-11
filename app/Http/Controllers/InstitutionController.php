<?php

namespace App\Http\Controllers;

use App\Models\Institution;
use App\Models\UserLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InstitutionController extends Controller
{
    public function index(): View
    {
        $institutions = Institution::withCount('users')->latest()->paginate(20);
        return view('institutions.index', compact('institutions'));
    }

    public function create(): View
    {
        return view('institutions.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:institutions'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:255'],
        ]);

        $institution = Institution::create($validated);

        UserLog::log('create', 'institution', $institution->id, "Cadastrou instituição: {$institution->name}");

        return redirect()->route('institutions.index')->with('success', 'Instituição cadastrada com sucesso.');
    }

    public function show(Institution $institution): View
    {
        $institution->load('users');
        return view('institutions.show', compact('institution'));
    }

    public function edit(Institution $institution): View
    {
        return view('institutions.edit', compact('institution'));
    }

    public function update(Request $request, Institution $institution): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:institutions,email,' . $institution->id],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:255'],
        ]);

        $institution->update($validated);

        UserLog::log('update', 'institution', $institution->id, "Atualizou instituição: {$institution->name}");

        return redirect()->route('institutions.index')->with('success', 'Instituição atualizada com sucesso.');
    }

    public function destroy(Institution $institution): RedirectResponse
    {
        UserLog::log('delete', 'institution', $institution->id, "Removeu instituição: {$institution->name}");

        $institution->delete();
        return redirect()->route('institutions.index')->with('success', 'Instituição removida com sucesso.');
    }
}
