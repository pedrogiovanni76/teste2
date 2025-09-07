<?php

namespace App\Http\Controllers;

use App\Models\Cenario;
use Illuminate\Http\Request;
use App\Http\Requests\StoreCenarioRequest;
use App\Http\Requests\UpdateCenarioRequest;

class CenarioController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->string('q')->toString();

        $cenarios = Cenario::query()
            ->withCount('insumos')
            ->when($q, fn ($w) => $w->where(function ($s) use ($q) {
                $s->where('nome', 'like', "%{$q}%")
                  ->orWhere('versao', 'like', "%{$q}%")
                  ->orWhere('descricao', 'like', "%{$q}%");
            }))
            ->orderBy('nome')
            ->paginate(12)
            ->withQueryString();

        return view('admin.cenarios.index', compact('cenarios', 'q'));
    }

    public function create()
    {
        return view('admin.cenarios.create');
    }

    public function store(StoreCenarioRequest $request)
    {
        $cenario = Cenario::create($request->validated());

        return redirect()
            ->route('admin.cenarios.show', $cenario)
            ->with('status', 'Cenário criado com sucesso.');
    }

    public function show(Cenario $cenario)
    {
        $cenario->load([
            'insumos' => fn ($q) => $q->with('fornecedor')->orderBy('nome'),
        ]);

        return view('admin.cenarios.show', compact('cenario'));
    }

    public function edit(Cenario $cenario)
    {
        return view('admin.cenarios.edit', compact('cenario'));
    }

    public function update(UpdateCenarioRequest $request, Cenario $cenario)
    {
        $cenario->update($request->validated());

        return redirect()
            ->route('admin.cenarios.show', $cenario)
            ->with('status', 'Cenário atualizado.');
    }

    public function destroy(Cenario $cenario)
    {
        $cenario->delete();

        return redirect()
            ->route('admin.cenarios.index')
            ->with('status', 'Cenário excluído.');
    }
}
