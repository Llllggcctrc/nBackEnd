@extends('layouts.app')

@section('titulo', "Editar Produto: {$produto->sku}")

@section('conteudo')
<div class="card" style="max-width: 720px; margin: 0 auto;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2 style="color: #38bdf8; margin: 0;">Editar Produto: {{ $produto->sku }}</h2>
        <a href="{{ route('produtos.index') }}" class="btn btn-sec">← Voltar</a>
    </div>

    <form action="{{ route('produtos.update', $produto) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        @include('produtos._form', ['produto' => $produto])

        <div style="display: flex; gap: 10px; margin-top: 20px;">
            <button type="submit" class="btn">Atualizar Produto</button>
            <a href="{{ route('produtos.index') }}" class="btn btn-sec">Cancelar</a>
        </div>
    </form>
</div>
@endsection
