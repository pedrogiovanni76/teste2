<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jogo;
use App\Models\Cenario;
use App\Http\Requests\StoreJogoRequest;
use App\Http\Requests\UpdateJogoRequest;
use App\Models\JogoUsuario;
use App\Models\Empresa;
use App\Models\User;

class JogoController extends Controller
{
    public function index()
    {

        $jogos = Jogo::query()
        ->with(['cenario'])
        ->withCount(['empresas','usuarios'])
        ->orderByDesc('created_at')
        ->paginate(10);

        return view('admin.jogos.index', compact('jogos'));
    }


    public function create()
    {
        $cenarios = Cenario::orderBy('nome')->get(); // para select
        return view('admin.jogos.create', compact('cenarios'));
    }

    public function store(StoreJogoRequest $request)
    {
        $jogo = Jogo::create($request->validated());
        return redirect()->route('admin.jogos.show', $jogo)->with('success', 'Jogo criado com sucesso.');
    }

    public function edit(Jogo $jogo)
    {
        // $jogo = Jogo::findOrFail($jogo->id);
        $cenarios = Cenario::orderBy('nome')->get(['id','nome']);
        $empresas = $jogo->empresas()
           ->with([
               'users' => fn ($q) => $q
                   ->wherePivot('jogo_id', $jogo->id)
                   ->select('users.id', 'users.name', 'users.email')
           ])
           ->orderBy('nome')
           ->get();
        // Empresas ainda NÃO vinculadas ao jogo (para o select "Adicionar empresa")
        $idsEmpresasDoJogo = $empresas->pluck('id');
        $todasEmpresas = Empresa::query()
            ->when($idsEmpresasDoJogo->isNotEmpty(), fn ($q) => $q->whereNotIn('id', $idsEmpresasDoJogo))
            ->orderBy('nome')
            ->get(['id','nome','codigo']);

        // Pivot com usuários do jogo (linhas editáveis da tabela)
        $jogoUsuarios = JogoUsuario::query()
            ->where('jogo_id', $jogo->id)
            ->with([
                'user:id,name,email',
                'empresa:id,nome',
            ])
            ->orderByDesc('created_at')
            ->get(['id','jogo_id','user_id','empresa_id','papel','ativo','created_at']);

        // Usuários que AINDA não estão no jogo (para o select "Adicionar usuário")
        $idsUsersNoJogo = $jogoUsuarios->pluck('user_id');
        $usuariosDisponiveis = User::query()
            ->when($idsUsersNoJogo->isNotEmpty(), fn ($q) => $q->whereNotIn('id', $idsUsersNoJogo))
            ->orderBy('name')
            ->get(['id','name','email']);

        // Cenário do jogo (para exibir na tela)
        $jogo->loadMissing('cenario');

        return view('admin.jogos.edit', compact(
            'jogo',
            'cenarios',
            'empresas',
            'todasEmpresas',
            'jogoUsuarios',
            'usuariosDisponiveis'
        ));
    }

    public function show(Jogo $jogo)
    {
        $jogo->load('cenario');

        // Empresas do jogo + usuários daquela empresa NESTE jogo (via wherePivot)
        $empresas = $jogo->empresas()
            ->with(['users' => fn ($q) => $q->wherePivot('jogo_id', $jogo->id)])
            ->orderBy('nome')
            ->get();

        $totalUsuarios = $empresas->sum(fn ($e) => $e->users->count());

        return view('admin.jogos.show', compact('jogo', 'empresas', 'totalUsuarios'));
    }

    public function update(UpdateJogoRequest $request, Jogo $jogo)
    {
        $jogo->update($request->validated());
        return redirect()->route('admin.jogos.edit', $jogo)->with('success', 'Jogo atualizado com sucesso.');
    }
}
