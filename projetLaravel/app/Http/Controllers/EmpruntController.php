<?php

namespace App\Http\Controllers;

use App\Exceptions\EmpruntImpossible;
use App\Models\Emprunt;
use App\Models\Livre;
use App\Services\ServiceEmprunt;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmpruntController extends Controller
{
    public function __construct(private readonly ServiceEmprunt $serviceEmprunt) {}

    public function store(Request $request, Livre $livre): RedirectResponse
    {
        try {
            $this->serviceEmprunt->emprunter($request->user(), $livre);
        } catch (EmpruntImpossible $exception) {
            return back()->with('error', $exception->getMessage());
        }

        return back()->with('success', 'Le livre a bien été emprunté.');
    }

    public function mes(Request $request): View
    {
        $emprunts = $request->user()
            ->emprunts()
            ->enCours()
            ->with('livre')
            ->orderBy('retour_prevu_le')
            ->get();

        return view('emprunts.mes', ['emprunts' => $emprunts]);
    }

    public function retour(Emprunt $emprunt): RedirectResponse
    {
        try {
            $this->serviceEmprunt->retourner($emprunt);
        } catch (EmpruntImpossible $exception) {
            return back()->with('error', $exception->getMessage());
        }

        return back()->with('success', 'Le retour du livre a bien été enregistré.');
    }

    public function retards(): View
    {
        $emprunts = Emprunt::query()
            ->enRetard()
            ->with(['user', 'livre'])
            ->orderBy('retour_prevu_le')
            ->get();

        return view('gestion.emprunts.retards', ['emprunts' => $emprunts]);
    }
}
