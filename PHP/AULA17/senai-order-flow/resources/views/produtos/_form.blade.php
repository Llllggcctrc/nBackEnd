@if ($errors->any())
    <div class="alert-error">
        <strong>Corrija os erros abaixo antes de continuar:</strong>
        <ul style="margin: 8px 0 0 18px; padding: 0;">
            @foreach ($errors->all() as $erro)
                <li>{{ $erro }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="form-group">
    <label for="categoria_id">Categoria</label>
    <select name="categoria_id" id="categoria_id" class="form-control">
        <option value="">Selecione...</option>
        @foreach ($categorias as $categoria)
            <option value="{{ $categoria->id }}" @selected(old('categoria_id', $produto->categoria_id ?? '') == $categoria->id)>
                {{ $categoria->nome }}
            </option>
        @endforeach
    </select>
    @error('categoria_id')
        <div class="field-error">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label for="sku">Código SKU (ex.: PRD-1042)</label>
    <input type="text" name="sku" id="sku" value="{{ old('sku', $produto->sku ?? '') }}" class="form-control">
    @error('sku')
        <div class="field-error">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label for="nome">Nome do Produto</label>
    <input type="text" name="nome" id="nome" value="{{ old('nome', $produto->nome ?? '') }}" class="form-control">
    @error('nome')
        <div class="field-error">{{ $message }}</div>
    @enderror
</div>

<div class="form-grid-2">
    <div class="form-group">
        <label for="preco">Preço Unitário (R$)</label>
        <input type="number" step="0.01" name="preco" id="preco" value="{{ old('preco', $produto->preco ?? '') }}" class="form-control">
        @error('preco')
            <div class="field-error">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <label for="estoque">Estoque Inicial</label>
        <input type="number" name="estoque" id="estoque" value="{{ old('estoque', $produto->estoque ?? 0) }}" class="form-control">
        @error('estoque')
            <div class="field-error">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="form-group">
    <label for="imagem">Foto do Produto (JPG, PNG, WEBP — máx. 2MB)</label>
    <input type="file" name="imagem" id="imagem" class="form-control">
    @error('imagem')
        <div class="field-error">{{ $message }}</div>
    @enderror

    @if (!empty($produto?->imagem))
        <div style="margin-top: 10px;">
            <span style="font-size: 0.8rem; color: #94a3b8; display: block; margin-bottom: 4px;">Imagem atual:</span>
            <img src="{{ asset('storage/' . $produto->imagem) }}" alt="{{ $produto->nome }}" style="max-height: 90px; border-radius: 6px; border: 1px solid #334155;">
        </div>
    @endif
</div>
