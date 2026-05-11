<?php

namespace App\Http\Controllers;

use App\Models\Dog;
use App\Models\Resolution;
use App\Models\UserLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ResolutionController extends Controller
{
    public function store(Request $request, Dog $dog): RedirectResponse
    {
        if (!auth()->user()->is_admin && $dog->user_id !== auth()->id()) {
            abort(403, 'Você não tem permissão para realizar esta ação.');
        }

        if ($dog->resolution) {
            return back()->with('error', 'Este animal já possui uma baixa registrada.');
        }

        $request->validate([
            'outcome' => ['required', 'in:found,adopted,not_found,returned'],
            'description' => ['nullable', 'string'],
        ]);

        Resolution::create([
            'dog_id' => $dog->id,
            'outcome' => $request->outcome,
            'description' => $request->description,
        ]);

        $dog->update(['status' => 'resolved']);

        $outcomeLabels = [
            'found' => 'Encontrado',
            'adopted' => 'Adotado',
            'not_found' => 'Não encontrado',
            'returned' => 'Devolvido',
        ];
        UserLog::log('create', 'resolution', $dog->id, "Registrou baixa para {$dog->species} #{$dog->id}: {$outcomeLabels[$request->outcome]}");

        return back()->with('success', 'Baixa registrada com sucesso!');
    }
}
