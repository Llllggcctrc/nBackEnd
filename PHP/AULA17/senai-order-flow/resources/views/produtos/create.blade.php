@extends('layouts.app')

@section('titulo', 'Cadastrar Novo Produto Industrial')

@section('conteudo')
<div class="card" style="max-width: 720px; margin: 0 auto;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2 style="color: #38bdf8; margin: 0;">Cadastrar Novo Produto Industrial</h2>
        <a href="{{ route('produtos.index') }}" class="btn btn-sec">← Voltar</a>
    </div>

    <form action="{{ route('produtos.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        @include('produtos._form')

        <div style="display: flex; gap: 10px; margin-top: 20px;">
            <button type="submit" class="btn">Salvar Produto</button>
            <a href="{{ route('produtos.index') }}" class="btn btn-sec">Cancelar</a>
        </div>
    </form>
</div>
@endsection
