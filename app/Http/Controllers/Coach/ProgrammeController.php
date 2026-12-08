<?php

namespace App\Http\Controllers\Coach;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProgrammeRequest;
use App\Http\Requests\UpdateProgrammeRequest;
use App\Models\Programme;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProgrammeController extends Controller
{
    public function index(Request $request): View
    {
        $programmes = $request->user()->programmes()
            ->withCount('inscriptions')
            ->latest()
            ->paginate(10);

        return view('coach.programmes.index', compact('programmes'));
    }

    public function create(): View
    {
        return view('coach.programmes.create', ['niveaux' => Programme::NIVEAUX]);
    }

    public function store(StoreProgrammeRequest $request): RedirectResponse
    {
        $request->user()->programmes()->create($request->validated());

        return redirect()
            ->route('coach.programmes.index')
            ->with('succes', 'Le programme a bien été créé.');
    }

    public function edit(Programme $programme): View
    {
        $this->authorize('modifier', $programme);

        return view('coach.programmes.edit', [
            'programme' => $programme,
            'niveaux' => Programme::NIVEAUX,
        ]);
    }

    public function update(UpdateProgrammeRequest $request, Programme $programme): RedirectResponse
    {
        $this->authorize('modifier', $programme);

        $programme->update($request->validated());

        return redirect()
            ->route('coach.programmes.index')
            ->with('succes', 'Le programme a bien été modifié.');
    }

    public function destroy(Programme $programme): RedirectResponse
    {
        $this->authorize('supprimer', $programme);

        $programme->delete();

        return redirect()
            ->route('coach.programmes.index')
            ->with('succes', 'Le programme a bien été supprimé.');
    }
}
