@extends('layouts.app')

@section('title', 'Despesas | AgendaOne')

@section('content')

<h1>Despesas</h1>

<p style="margin: 10px 0 25px;">
    Gerencie as despesas do seu negócio.
</p>

@if(session('success'))
    <div class="card" style="margin-bottom: 20px; color: green;">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="card" style="margin-bottom: 20px; color: red;">
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

<a href="{{ route('expenses.create') }}"
   style="display:inline-block; background:#172033; color:white;
   padding:12px 20px; border-radius:7px; text-decoration:none;
   margin-bottom:20px;">
    + Nova despesa
</a>

<div class="card">

    <h2 style="margin-bottom:20px;">Histórico de despesas</h2>

    @forelse($expenses as $expense)

        <div style="padding:15px 0; border-bottom:1px solid #eee;">

            <strong>{{ $expense->description }}</strong>

            <p>Valor: R$ {{ number_format((float) $expense->amount, 2, ',', '.') }}</p>

            <p>Data: {{ $expense->expense_date->format('d/m/Y') }}</p>

            <p>Status: {{ $expense->status === 'paid' ? 'Paga' : 'Pendente' }}</p>

            <form action="{{ route('expenses.destroy', $expense) }}"
                  method="POST"
                  onsubmit="return confirm('Deseja excluir esta despesa?')">

                @csrf
                @method('DELETE')

                <button type="submit"
                        style="margin-top:10px; padding:7px 12px;">
                    Excluir
                </button>

            </form>

        </div>

    @empty

        <p>Nenhuma despesa cadastrada.</p>

    @endforelse

</div>

@endsection