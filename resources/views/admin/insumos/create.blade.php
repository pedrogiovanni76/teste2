@extends('layouts.app')
@section('title', 'Criar Insumo - SIMULARE')
@section('content')
<section class="section"><div class="container">
  <div class="section-header" style="display:flex;align-items:center;justify-content:space-between;gap:1rem;">
    <h2 class="section-title"><i class="fas fa-box"></i> Criar Insumo</h2>
    <a href="{{ route('admin.insumos.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Voltar</a>
  </div>

  <form method="POST" action="{{ route('admin.insumos.store') }}" class="feature-card" style="display:grid; gap: var(--spacing-4);">
    @csrf
    <div>
      <label class="label">Nome</label>
      <input class="input" name="nome" value="{{ old('nome') }}" required>
      @error('nome')<div class="error">{{ $message }}</div>@enderror
    </div>
    <div>
      <label class="label">Descrição</label>
      <textarea class="input" name="descricao" rows="3">{{ old('descricao') }}</textarea>
      @error('descricao')<div class="error">{{ $message }}</div>@enderror
    </div>

    <div style="display:grid; grid-template-columns: 1fr 1fr; gap: var(--spacing-4);">
      <div>
        <label class="label">Cenário</label>
        <select class="input" name="cenario_id" required>
          <option value="">— selecione —</option>
          @foreach($cenarios as $c)
            <option value="{{ $c->id }}" @selected(old('cenario_id')==$c->id)>{{ $c->nome }}</option>
          @endforeach
        </select>
        @error('cenario_id')<div class="error">{{ $message }}</div>@enderror
      </div>

      <div>
        <label class="label" style="display:flex; align-items:center; justify-content:space-between;">
          <span>Fornecedor</span>
          <a href="{{ route('admin.fornecedores.create') }}" target="_blank" class="link" title="Criar fornecedor em nova aba">
            <i class="fas fa-truck"></i> Criar Fornecedor
          </a>
        </label>
        <select class="input" name="fornecedor_id">
          <option value="">— selecione —</option>
          @foreach($fornecedores as $f)
            <option value="{{ $f->id }}" @selected(old('fornecedor_id')==$f->id)>{{ $f->nome }}</option>
          @endforeach
        </select>
        @error('fornecedor_id')<div class="error">{{ $message }}</div>@enderror
      </div>
    </div>

    <div style="display:grid; grid-template-columns: 1fr 1fr; gap: var(--spacing-4);">
      <div>
        <label class="label">Unidade</label>
        <input class="input" name="unidade" value="{{ old('unidade') }}" placeholder="ex.: kg, un, l, m²">
        @error('unidade')<div class="error">{{ $message }}</div>@enderror
      </div>
      <div>
        <label class="label">Custo Unitário</label>
        <input class="input" type="number" step="0.01" name="custo_unitario" value="{{ old('custo_unitario') }}">
        @error('custo_unitario')<div class="error">{{ $message }}</div>@enderror
      </div>
    </div>

    <div>
      <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Salvar</button>
    </div>
  </form>
</div></section>
@endsection
