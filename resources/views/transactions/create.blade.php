@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4>Добавить транзакцию</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('transactions.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="type" class="form-label">Тип операции *</label>
                        <select class="form-select" id="type" name="type" required>
                            <option value="">Выберите тип</option>
                            <option value="income" {{ old('type') == 'income' ? 'selected' : '' }}>Доход</option>
                            <option value="expense" {{ old('type') == 'expense' ? 'selected' : '' }}>Расход</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="amount" class="form-label">Сумма *</label>
                        <input type="number" step="0.01" class="form-control" id="amount" name="amount"
                               value="{{ old('amount') }}" required min="0.01">
                    </div>

                    <div class="mb-3">
                        <label for="category" class="form-label">Категория *</label>
                        <input type="text" class="form-control" id="category" name="category"
                               value="{{ old('category') }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Описание</label>
                        <textarea class="form-control" id="description" name="description" rows="3">{{ old('description') }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label for="date" class="form-label">Дата *</label>
                        <input type="date" class="form-control" id="date" name="date"
                               value="{{ old('date', date('Y-m-d')) }}" required>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">Сохранить</button>
                        <a href="{{ route('transactions.index') }}" class="btn btn-secondary">Отмена</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
