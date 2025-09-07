<?php

namespace App\Http\Controllers;

use App\Models\Insumo;
use App\Models\Cenario;
use App\Models\Fornecedor;
use Illuminate\Http\Request;
use App\Http\Requests\StoreInsumoRequest;
use App\Http\Requests\UpdateInsumoRequest;

class InsumoController extends Controller
{
    public function index(Request $request)
    {
        $q            = $request->string('q')->toString();
        $cenarioId    = $request->integer('cenario_id');
        $fornecedorId = $request->integer('fornecedor_id');

        $insumos = Insumo::query()
            ->with(['cenario', 'fornecedor'])
            ->when($q, fn ($w) => $w->where(function ($s) use ($q) {
                $s->where('nome', 'like', "%{$q}%")
                  ->orWhere('tipo', 'like', "%{$q}%")
                  ->orWhere('unidade_medida', 'like', "%{$q}%");
            }))
            ->when($cenarioId, fn ($w) => $w->where('cenario_id', $cenarioId))
            ->when($fornecedorId, fn ($w) => $w->where('fornecedor_id', $fornecedorId))
            ->orderBy('nome')
            ->paginate(15)
            ->withQueryString();

        $cenarios     = Cenario::orderBy('nome')->get(['id', 'nome']);
        $fornecedores = Fornecedor::orderBy('nome')->get(['id', 'nome']);

        return view('admin.insumos.index', compact(
            'insumos',
            'q',
            'cenarios',
            'fornecedores',
            'cenarioId',
            'fornecedorId'
        ));
    }

    public function create()
    {
        $cenarios     = Cenario::orderBy('nome')->get(['id', 'nome']);
        $fornecedores = Fornecedor::orderBy('nome')->get(['id', 'nome']);

        return view('admin.insumos.create', compact('cenarios', 'fornecedores'));
    }

    public function store(StoreInsumoRequest $request)
    {
        $insumo = Insumo::create($request->validated());

        return redirect()
            ->route('admin.insumos.show', $insumo)
            ->with('status', 'Insumo criado com sucesso.');
    }

    public function show(Insumo $insumo)
    {
        $insumo->load(['cenario', 'fornecedor']);

        return view('admin.insumos.show', compact('insumo'));
    }

    public function edit(Insumo $insumo)
    {
        $cenarios     = Cenario::orderBy('nome')->get(['id', 'nome']);
        $fornecedores = Fornecedor::orderBy('nome')->get(['id', 'nome']);

        return view('admin.insumos.edit', compact('insumo', 'cenarios', 'fornecedores'));
    }

    public function update(UpdateInsumoRequest $request, Insumo $insumo)
    {
        $insumo->update($request->validated());

        return redirect()
            ->route('admin.insumos.show', $insumo)
            ->with('status', 'Insumo atualizado.');
    }

    public function destroy(Insumo $insumo)
    {
        $insumo->delete();

        return redirect()
            ->route('admin.insumos.index')
            ->with('status', 'Insumo excluído.');
    }
}
