@extends('layouts.app')

@section('title', 'Nova despesa | AgendaOne')

@section('content')

<h1>Nova despesa</h1>

<div class="card" style="margin-top:25px; max-width:700px;">

    <form action="{{ route('expenses.store') }}" method="POST">

        @csrf

        <label>Descrição</label>
        <input type="text" name="description" value="{{ old('description') }}" required
               style="width:100%; padding:12px; margin:10px 0 20px;">

        <label>Categoria</label>
        <select name="category" required
                style="width:100%; padding:12px; margin:10px 0 20px;">

            <option value="">Selecione</option>
            <option value="rent">Aluguel</option>
            <option value="water">Água</option>
            <option value="electricity">Energia</option>
            <option value="internet">Internet</option>
            <option value="supplies">Materiais</option>
            <option value="maintenance">Manutenção</option>
            <option value="salaries">Salários</option>
            <option value="taxes">Impostos</option>
            <option value="other">Outros</option>

        </select>

        <label>Valor (R$)</label>
        <input type="number" name="amount" step="0.01" min="0.01"
               value="{{ old('amount') }}" required
               style="width:100%; padding:12px; margin:10px 0 20px;">

        <label>Data da despesa</label>
        <input type="date" name="expense_date"
               value="{{ old('expense_date') }}" required
               style="width:100%; padding:12px; margin:10px 0 20px;">

        <label>Forma de pagamento</label>
        <select name="payment_method" required
                style="width:100%; padding:12px; margin:10px 0 20px;">

            <option value="pix">Pix</option>
            <option value="cash">Dinheiro</option>
            <option value="credit_card">Cartão de crédito</option>
            <option value="debit_card">Cartão de débito</option>
            <option value="other">Outro</option>

        </select>

        <label>Status</label>
        <select name="status" required
                style="width:100%; padding:12px; margin:10px 0 20px;">

            <option value="pending">Pendente</option>
            <option value="paid">Paga</option>

        </select>

        <label>Observações</label>
        <textarea name="notes"
                  style="width:100%; padding:12px; margin:10px 0 20px;">{{ old('notes') }}</textarea>

        <button type="submit"
                style="background:#172033; color:white; padding:13px 22px;
                border:0; border-radius:7px; cursor:pointer;">
            Salvar despesa
        </button>

        <a href="{{ route('expenses.index') }}">Cancelar</a>

    </form>

</div>

@endsection