@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5 class="card-title">Доходы</h5>
                <h2 class="card-text">{{ number_format($totalIncome, 2) }} ₽</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-danger">
            <div class="card-body">
                <h5 class="card-title">Расходы</h5>
                <h2 class="card-text">{{ number_format($totalExpense, 2) }} ₽</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h5 class="card-title">Баланс</h5>
                <h2 class="card-text">{{ number_format($balance, 2) }} ₽</h2>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4>Все транзакции</h4>
        <a href="{{ route('transactions.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Добавить транзакцию
        </a>
    </div>
    <div class="card-body">
        @if($transactions->count() > 0)
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                <tr>
                    <th>Дата</th>
                    <th>Тип</th>
                    <th>Категория</th>
                    <th>Описание</th>
                    <th>Сумма</th>
                    <th>Действия</th>
                </tr>
                </thead>
                <tbody>
                @foreach($transactions as $transaction)
                <tr>
                    <td>{{ $transaction->date->format('d.m.Y') }}</td>
                    <td>
                        @if($transaction->type == 'income')
                        <span class="badge bg-success">Доход</span>
                        @else
                        <span class="badge bg-danger">Расход</span>
                        @endif
                    </td>
                    <td>{{ $transaction->category }}</td>
                    <td>{{ $transaction->description ?? '-' }}</td>
                    <td class="{{ $transaction->type == 'income' ? 'text-success' : 'text-danger' }}">
                        {{ $transaction->type == 'income' ? '+' : '-' }}{{ number_format($transaction->amount, 2) }} ₽
                    </td>
                    <td>
                        <a href="{{ route('transactions.edit', $transaction) }}" class="btn btn-sm btn-warning">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('transactions.destroy', $transaction) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Удалить транзакцию?')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        @else
        <p class="text-center">Транзакций пока нет. <a href="{{ route('transactions.create') }}">Добавьте первую!</a></p>
        @endif
    </div>
</div>
@endsection
