@extends('layouts.app')

@section('titulo', 'Catálogo de Produtos Industriais')

@section('conteudo')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
        <div>
            <h2 style="color: #38bdf8; margin: 0;">Catálogo de Produtos Industriais</h2>
            <span style="font-size: 0.85rem; color: #94a3b8;">Cadastro e edição blindados com Form Requests, Rule customizada e CSRF</span>
        </div>
        <a href="{{ route('produtos.create') }}" class="btn">+ Novo Produto</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>Foto</th>
                <th>SKU</th>
                <th>Produto</th>
                <th>Categoria</th>
                <th>Preço Unitário</th>
                <th>Estoque</th>
                <th style="text-align: right;">Ação</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($produtos as $produto)
                <tr>
                    <td>
                        @if ($produto->imagem)
                            <img src="{{ asset('storage/' . $produto->imagem) }}" alt="{{ $produto->nome }}" style="width: 44px; height: 44px; object-fit: cover; border-radius: 4px; border: 1px solid #334155;">
                        @else
                            <span style="font-size: 0.75rem; color: #64748b;">Sem foto</span>
                        @endif
                    </td>
                    <td><code>{{ $produto->sku }}</code></td>
                    <td><strong>{{ $produto->nome }}</strong></td>
                    <td>{{ $produto->categoria->nome }}</td>
                    <td style="color: #38bdf8; font-weight: bold;">R$ {{ number_format((float) $produto->preco, 2, ',', '.') }}</td>
                    <td>{{ $produto->estoque }} un</td>
                    <td style="text-align: right;">
                        <a href="{{ route('produtos.edit', $produto) }}" class="btn">Editar</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center; color: #94a3b8;">Nenhum produto cadastrado.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
