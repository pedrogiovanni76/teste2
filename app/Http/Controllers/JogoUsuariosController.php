<?php

namespace App\Http\Controllers;

use App\Models\Jogo;
use App\Models\User;
use App\Models\Empresa;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class JogoUsuariosController extends Controller
{
    /**
     * Lista usuários vinculados a um jogo, com busca/filtros e paginação.
     */
    public function index(Request $request, Jogo $jogo)
    {
        $q       = $request->string('q')->toString();
        $papel   = $request->string('papel')->toString();
        $empresa = $request->integer('empresa_id');

        $usuarios = $jogo->usuarios()
            ->withPivot(['papel', 'empresa_id', 'is_active', 'created_at'])
            ->when($q, fn ($w) => $w->where(function ($s) use ($q) {
                $s->where('users.name', 'like', "%{$q}%")
                  ->orWhere('users.email', 'like', "%{$q}%");
            }))
            ->when($papel, fn ($w) => $w->wherePivot('papel', $papel))
            ->when($empresa, fn ($w) => $w->wherePivot('empresa_id', $empresa))
            ->orderBy('users.name')
            ->paginate(12)
            ->withQueryString();

        $papeis    = ['mediador','coordenador','observador','diretor'];
        $empresas  = $jogo->empresas()->orderBy('nome')->get();

        return view('admin.jogos.usuarios.index', compact('jogo', 'usuarios', 'q', 'papeis', 'empresas', 'papel', 'empresa'));
    }

    /**
     * Cria um novo vínculo usuário<-jogo (com empresa) OU ajusta para mediador (sem empresa).
     * Regras:
     *  - 1º usuário do jogo => 'mediador' e empresa_id = null.
     *  - 'mediador' nunca tem empresa.
     *  - Outros papéis exigem empresa que pertença ao jogo.
     *  - Um usuário só pode ter UM vínculo por jogo (simplifica edição/rotas).
     */
    public function store(Request $request, Jogo $jogo)
    {
        $papeis = ['mediador','coordenador','observador','diretor'];

        // Se for o primeiro vínculo do jogo, força mediador
        $isFirst = $jogo->usuarios()->count() === 0;

        $data = $request->validate([
            'user_id'    => ['required', 'exists:users,id'],
            'papel'      => ['required', Rule::in($papeis)],
            'empresa_id' => [
                'nullable',
                // Empresa obrigatória para qualquer papel que NÃO seja mediador
                Rule::requiredIf(function () use ($request, $isFirst) {
                    // se é o primeiro, ignoraremos empresa; se não é o primeiro e papel != mediador, requer empresa.
                    return !$isFirst && $request->input('papel') !== 'mediador';
                }),
                'integer',
                'exists:empresas,id',
            ],
        ]);

        // Se for o primeiro usuário do jogo, força papel mediador e remove empresa
        if ($isFirst) {
            $data['papel']      = 'mediador';
            $data['empresa_id'] = null;
        }

        // Se for mediador, nunca pode ter empresa
        if ($data['papel'] === 'mediador') {
            $data['empresa_id'] = null;
        } else {
            // Para papéis não-mediator, a empresa é obrigatória e deve pertencer ao jogo
            $this->abortIfEmpresaNotInGame($jogo, (int) $data['empresa_id']);
        }

        // Evita duplicidade de vínculo do mesmo usuário no mesmo jogo
        $alreadyLinked = $jogo->usuarios()->where('users.id', $data['user_id'])->exists();
        if ($alreadyLinked) {
            return back()->withErrors(['user_id' => 'Este usuário já possui vínculo neste jogo.'])->withInput();
        }

        // Cria vínculo
        $jogo->usuarios()->attach($data['user_id'], [
            'empresa_id' => $data['empresa_id'],
            'papel'      => $data['papel'],
            'is_active'  => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('status', 'Usuário vinculado ao jogo com sucesso.');
    }

    /**
     * Formulário de edição do vínculo do usuário no contexto do jogo.
     */
    public function edit(Jogo $jogo, User $user)
    {
        $vinculo = $jogo->usuarios()
            ->withPivot(['papel','empresa_id','is_active'])
            ->where('users.id', $user->id)
            ->firstOrFail();

        $papeis   = ['mediador','coordenador','observador','diretor'];
        $empresas = $jogo->empresas()->orderBy('nome')->get();

        return view('admin.jogos.usuarios.edit', compact('jogo', 'user', 'vinculo', 'papeis', 'empresas'));
    }

    /**
     * Atualiza papel/empresa do vínculo.
     * Regras mantidas: 'mediador' sem empresa; outros papéis exigem empresa do jogo.
     */
    public function update(Request $request, Jogo $jogo, User $user)
    {
        $papeis = ['mediador','coordenador','observador','diretor'];

        $data = $request->validate([
            'papel'      => ['required', Rule::in($papeis)],
            'empresa_id' => [
                'nullable',
                Rule::requiredIf(fn () => $request->input('papel') !== 'mediador'),
                'integer',
                'exists:empresas,id',
            ],
            'is_active'  => ['nullable', 'boolean'],
        ]);

        if ($data['papel'] === 'mediador') {
            $data['empresa_id'] = null;
        } else {
            $this->abortIfEmpresaNotInGame($jogo, (int) $data['empresa_id']);
        }

        // Atualiza pivot
        $jogo->usuarios()->updateExistingPivot($user->id, [
            'papel'      => $data['papel'],
            'empresa_id' => $data['empresa_id'] ?? null,
            'is_active'  => (bool)($data['is_active'] ?? true),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('admin.jogos.usuarios.index', $jogo)
            ->with('status', 'Vínculo de usuário atualizado.');
    }

    /**
     * Remove o vínculo do usuário com o jogo.
     */
    public function destroy(Jogo $jogo, User $user)
    {
        $jogo->usuarios()->detach($user->id);

        return back()->with('status', 'Usuário desvinculado do jogo com sucesso.');
    }

    /**
     * Helper: garante que a empresa está vinculada ao jogo.
     */
    private function abortIfEmpresaNotInGame(Jogo $jogo, int $empresaId): void
    {
        $isLinked = $jogo->empresas()->where('empresas.id', $empresaId)->exists();
        abort_unless($isLinked, 422, 'A empresa informada não pertence a este jogo.');
    }
}
