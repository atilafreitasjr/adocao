<?php

namespace App\Http\Controllers;

use App\Models\Dog;
use App\Models\DogImage;
use App\Models\UserLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class DogController extends Controller
{
    public function index(): View
    {
        $dogs = Dog::with(['user', 'images', 'resolution'])
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('dogs.index', compact('dogs'));
    }

    public function create(): View
    {
        $isAdmin = auth()->user()->is_admin;
        return view('dogs.create', compact('isAdmin'));
    }

    public function store(Request $request): RedirectResponse
    {
        $isAdmin = auth()->user()->is_admin;

        $rules = [
            'type' => ['required', 'in:adoption,lost'],
            'species' => ['required', 'in:dog,cat'],
            'name' => ['nullable', 'string', 'max:255'],
            'breed' => ['nullable', 'string', 'max:255'],
            'color' => ['nullable', 'string', 'max:255'],
            'age' => ['nullable', 'string', 'max:255'],
            'gender' => ['nullable', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'images.*' => ['nullable', 'image', 'max:5120'],
        ];

        if ($request->type === 'lost') {
            $rules['last_seen_location'] = ['nullable', 'string', 'max:255'];
            $rules['last_seen_date'] = ['nullable', 'date'];
        }

        if (!$isAdmin && $request->type === 'adoption') {
            abort(403, 'Apenas administradores podem cadastrar animais para adoção.');
        }

        $request->validate($rules);

        $dog = Dog::create([
            'user_id' => auth()->id(),
            'type' => $request->type,
            'species' => $request->species,
            'name' => $request->name,
            'breed' => $request->breed,
            'color' => $request->color,
            'age' => $request->age,
            'gender' => $request->gender,
            'description' => $request->description,
            'last_seen_location' => $request->last_seen_location,
            'last_seen_date' => $request->last_seen_date,
        ]);

        if ($request->hasFile('images')) {
            $folder = 'dogs/' . $dog->id;

            foreach ($request->file('images') as $image) {
                $path = $image->store($folder, 'public');

                DogImage::create([
                    'dog_id' => $dog->id,
                    'path' => $path,
                ]);
            }
        }

        $typeLabel = $dog->type === 'adoption' ? 'adoção' : 'perdido';
        UserLog::log('create', $dog->species, $dog->id, "Cadastrou animal {$typeLabel}: {$dog->name}");

        return redirect()->route('home')->with('success', 'Animal cadastrado com sucesso!');
    }

    public function show(Dog $dog): View
    {
        $dog->load(['user', 'images', 'resolution']);

        return view('dogs.show', compact('dog'));
    }

    public function edit(Dog $dog): View
    {
        $this->authorizeAccess($dog);

        $canConvertToAdoption = auth()->user()->is_admin && $dog->can_convert_to_adoption;

        return view('dogs.edit', compact('dog', 'canConvertToAdoption'));
    }

    public function update(Request $request, Dog $dog): RedirectResponse
    {
        $this->authorizeAccess($dog);

        $isAdmin = auth()->user()->is_admin;
        $canConvert = $isAdmin && $dog->can_convert_to_adoption;

        $rules = [
            'species' => ['required', 'in:dog,cat'],
            'name' => ['required', 'string', 'max:255'],
            'breed' => ['nullable', 'string', 'max:255'],
            'color' => ['nullable', 'string', 'max:255'],
            'age' => ['nullable', 'string', 'max:255'],
            'gender' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'last_seen_location' => ['nullable', 'string', 'max:255'],
            'last_seen_date' => ['nullable', 'date'],
            'images.*' => ['nullable', 'image', 'max:5120'],
        ];

        if ($canConvert) {
            $rules['type'] = ['nullable', 'in:adoption'];
        }

        $validated = $request->validate($rules);

        $dog->update([
            'species' => $validated['species'] ?? $dog->species,
            'name' => $validated['name'],
            'breed' => $validated['breed'] ?? null,
            'color' => $validated['color'] ?? null,
            'age' => $validated['age'] ?? null,
            'gender' => $validated['gender'] ?? null,
            'description' => $validated['description'] ?? null,
            'last_seen_location' => $validated['last_seen_location'] ?? null,
            'last_seen_date' => $validated['last_seen_date'] ?? null,
            'type' => $canConvert && ($validated['type'] ?? null) === 'adoption' ? 'adoption' : $dog->type,
        ]);

        if ($request->hasFile('images')) {
            $folder = 'dogs/' . $dog->id;

            foreach ($request->file('images') as $image) {
                $path = $image->store($folder, 'public');

                DogImage::create([
                    'dog_id' => $dog->id,
                    'path' => $path,
                ]);
            }
        }

        UserLog::log('update', $dog->species, $dog->id, "Atualizou animal: {$dog->name}");

        return redirect()->route('dogs.show', $dog)->with('success', 'Animal atualizado com sucesso!');
    }

    public function destroy(Dog $dog): RedirectResponse
    {
        $this->authorizeAccess($dog);

        Storage::disk('public')->deleteDirectory('dogs/' . $dog->id);

        UserLog::log('delete', $dog->species, $dog->id, "Removeu animal: {$dog->name}");

        $dog->delete();

        return redirect()->route('dogs.index')->with('success', 'Animal removido com sucesso!');
    }

    public function myLost(): View
    {
        $dogs = auth()->user()->lostDogs()
            ->with(['images', 'resolution'])
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('dogs.my-lost', compact('dogs'));
    }

    public function deleteImage(DogImage $image): RedirectResponse
    {
        $this->authorizeAccess($image->dog);

        Storage::disk('public')->delete($image->path);

        UserLog::log('delete', 'dog_image', $image->id, "Removeu imagem do animal #{$image->dog_id}");

        $image->delete();

        return back()->with('success', 'Imagem removida com sucesso!');
    }

    private function authorizeAccess(Dog $dog): void
    {
        if (!auth()->user()->is_admin && $dog->user_id !== auth()->id()) {
            abort(403, 'Você não tem permissão para realizar esta ação.');
        }
    }
}
