<?php

namespace App\Http\Controllers;

use App\Models\Jogo;
use App\Models\Empresa;
use Illuminate\Http\Request;
use App\Http\Requests\StoreEmpresaRequest;
use App\Http\Requests\UpdateEmpresaRequest;

class JogoEmpresasController extends Controller
{
    /**
     * Lista empresas vinculadas a um jogo, com busca e paginação.
     */
    public function index(Request $request, Jogo $jogo)
    {
        $q = $request->string('q')->toString();

        $empresas = $jogo->empresas()
            ->when($q, fn ($w) => $w->where(function ($s) use ($q) {
                $s->where('nome', 'like', "%{$q}%")
                  ->orWhere('codigo', 'like', "%{$q}%");
            }))
            ->orderBy('nome')
            ->paginate(12)
            ->withQueryString();

        return view('admin.empresas.index', compact('jogo', 'empresas', 'q'));
    }

    public function create(Jogo $jogo)
    {
        // Se você listar empresas existentes para vínculo neste form,
        // garanta filtrar apenas as que NÃO pertencem a nenhum jogo:
        // $disponiveis = Empresa::whereDoesntHave('jogos')->orderBy('nome')->get();
        return view('admin.empresas.create', compact('jogo'));
    }

    /**
     * Cria uma empresa nova e já vincula ao jogo
     * OU vincula uma existente (se vier empresa_id).
     */
    public function store(Request $request, Jogo $jogo)
    {
        // Caso 1: vincular existente
        if ($request->filled('empresa_id')) {
            $data = $request->validate([
                'empresa_id' => ['required', 'exists:empresas,id'],
            ]);

            $empresa = Empresa::findOrFail($data['empresa_id']);

            // Regra de negócio: empresa não pode estar em nenhum outro jogo
            if ($empresa->jogos()->exists()) {
                return back()
                    ->withErrors(['empresa_id' => 'Esta empresa já pertence a um jogo e não pode ser vinculada a outro.'])
                    ->withInput();
            }

            $jogo->empresas()->attach($empresa->id, ['created_at' => now()]);

            return back()->with('status', 'Empresa vinculada ao jogo com sucesso.');
        }

        // Caso 2: criar nova + vincular
        $empresa = Empresa::create(app(StoreEmpresaRequest::class)->validated());
        $jogo->empresas()->attach($empresa->id, ['created_at' => now()]);

        return redirect()
            ->route('admin.empresas.index', $jogo)
            ->with('status', 'Empresa criada e vinculada ao jogo.');
    }

    /**
     * Mostra formulário de edição da empresa dentro do contexto do jogo.
     * (Somente se a empresa realmente pertence a este jogo.)
     */
    public function edit(Jogo $jogo, Empresa $empresa)
    {
        return view('admin.empresas.edit', compact('jogo', 'empresa'));
    }

    /**
     * Atualiza dados da empresa enquanto vinculada ao jogo.
     * (Não mexe no vínculo; apenas edita o cadastro.)
     */
    public function update(UpdateEmpresaRequest $request, Jogo $jogo, Empresa $empresa)
    {
        $empresa->update($request->validated());

        return redirect()
            ->route('admin.empresas.index', $jogo)
            ->with('status', 'Dados da empresa atualizados.');
    }

    /**
     * Desvincula a empresa do jogo (a empresa continua existindo no sistema).
     */
    public function destroy(Jogo $jogo, Empresa $empresa)
    {
        // Aqui não precisa verificar se pertence ao jogo,
        // porque pela regra de negócio e constraints do banco isso é sempre verdade.

        DB::transaction(function () use ($empresa) {
            $empresa->jogoUsuarios()->delete(); // remove vínculos
            $empresa->jogos()->detach();        // remove pivot
            $empresa->delete();                 // exclui empresa
        });

        return redirect()
            ->route('admin.jogos.empresas.index', $jogo)
            ->with('status', 'Empresa excluída com sucesso.');
    }
}