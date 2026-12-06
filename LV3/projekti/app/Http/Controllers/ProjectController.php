<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ProjectController extends Controller
{
    // Profil korisnika: projekti koje vodi + projekti na kojima je član
    public function index(Request $request): View
    {
        $user = $request->user();

        $vodim = Project::where('user_id', $user->id)
            ->with('clanovi')
            ->latest()
            ->get();

        $clan = Project::whereHas('clanovi', fn ($q) => $q->where('users.id', $user->id))
            ->with('voditelj')
            ->latest()
            ->get();

        return view('dashboard', compact('vodim', 'clan'));
    }

    public function create(Request $request): View
    {
        return view('projects.create', [
            'users'    => User::where('id', '!=', $request->user()->id)->orderBy('name')->get(),
            'odabrani' => [],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->pravilaCijelog());

        $clanovi = collect($data['clanovi'] ?? [])
            ->reject(fn ($id) => (int) $id === $request->user()->id) // voditelj nije i član
            ->unique()
            ->values()
            ->all();
        unset($data['clanovi']);

        $project = new Project($data);
        $project->user_id = $request->user()->id; // voditelj = tko je otvorio projekt
        $project->save();
        $project->clanovi()->sync($clanovi);

        return redirect()->route('projects.show', $project)->with('status', 'Projekt je stvoren.');
    }

    public function show(Project $project): View
    {
        Gate::authorize('view', $project);

        $project->load('voditelj', 'clanovi');

        return view('projects.show', compact('project'));
    }

    public function edit(Request $request, Project $project): View
    {
        Gate::authorize('view', $project);

        $project->load('clanovi');

        return view('projects.edit', [
            'project'  => $project,
            'users'    => User::where('id', '!=', $project->user_id)->orderBy('name')->get(),
            'odabrani' => $project->clanovi->pluck('id')->all(),
        ]);
    }

    public function update(Request $request, Project $project): RedirectResponse
    {
        if (Gate::allows('update', $project)) {
            // Voditelj: mijenja sve podatke i članove tima
            $data = $request->validate($this->pravilaCijelog());

            $clanovi = collect($data['clanovi'] ?? [])
                ->reject(fn ($id) => (int) $id === $project->user_id)
                ->unique()
                ->values()
                ->all();
            unset($data['clanovi']);

            $project->update($data);
            $project->clanovi()->sync($clanovi);
        } else {
            // Član tima: smije mijenjati SAMO obavljene poslove.
            // Validira se i sprema samo to polje, sve ostalo iz zahtjeva se ignorira.
            Gate::authorize('updateObavljeniPoslovi', $project);

            $data = $request->validate([
                'obavljeni_poslovi' => ['nullable', 'string'],
            ]);

            $project->update(['obavljeni_poslovi' => $data['obavljeni_poslovi'] ?? null]);
        }

        return redirect()->route('projects.show', $project)->with('status', 'Projekt je spremljen.');
    }

    public function destroy(Project $project): RedirectResponse
    {
        Gate::authorize('delete', $project);

        $project->delete();

        return redirect()->route('dashboard')->with('status', 'Projekt je obrisan.');
    }

    private function pravilaCijelog(): array
    {
        return [
            'naziv'             => ['required', 'string', 'max:255'],
            'opis'              => ['nullable', 'string'],
            'cijena'            => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'obavljeni_poslovi' => ['nullable', 'string'],
            'datum_pocetka'     => ['required', 'date'],
            'datum_zavrsetka'   => ['nullable', 'date', 'after_or_equal:datum_pocetka'],
            'clanovi'           => ['nullable', 'array'],
            'clanovi.*'         => ['integer', 'exists:users,id'],
        ];
    }
}