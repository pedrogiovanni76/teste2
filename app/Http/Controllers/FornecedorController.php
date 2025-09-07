<?php

namespace App\Http\Controllers;

use App\Models\Fornecedor;
use Illuminate\Http\Request;
use App\Http\Requests\StoreFornecedorRequest;
use App\Http\Requests\UpdateFornecedorRequest;

class FornecedorController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->string('q')->toString();

        $fornecedores = Fornecedor::query()
            ->withCount('insumos')
            ->when($q, fn ($w) => $w->where('nome', 'like', "%{$q}%"))
            ->orderBy('nome')
            ->paginate(15)
            ->withQueryString();

        return view('admin.fornecedores.index', compact('fornecedores', 'q'));
    }

    public function create()
    {
        return view('admin.fornecedores.create');
    }

    public function store(StoreFornecedorRequest $request)
    {
        $fornecedor = Fornecedor::create($request->validated());

        return redirect()
            ->route('admin.fornecedores.show', $fornecedor)
            ->with('status', 'Fornecedor criado com sucesso.');
    }

    public function show(Fornecedor $fornecedor)
    {
        $fornecedor->load([
            'insumos' => fn ($q) => $q->with('cenario')->orderBy('nome'),
        ]);

        return view('admin.fornecedores.show', compact('fornecedor'));
    }

    public function edit(Fornecedor $fornecedor)
    {
        return view('admin.fornecedores.edit', compact('fornecedor'));
    }

    public function update(UpdateFornecedorRequest $request, Fornecedor $fornecedor)
    {
        $fornecedor->update($request->validated());

        return redirect()
            ->route('admin.fornecedores.show', $fornecedor)
            ->with('status', 'Fornecedor atualizado.');
    }

    public function destroy(Fornecedor $fornecedor)
    {
        $fornecedor->delete();

        return redirect()
            ->route('admin.fornecedores.index')
            ->with('status', 'Fornecedor excluído.');
    }
}
