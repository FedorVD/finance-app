@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4>Финансовые отчеты</h4>
            </div>
            <div class="card-body">
                <h5>Ежемесячная статистика</h5>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                        <tr>
                            <th>Месяц</th>
                            <th>Доходы</th>
                            <th>Расходы</th>
                            <th>Баланс</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($monthlyData as $data)
                        <tr>
                            <td>{{ DateTime::createFromFormat('!m', $data->month)->format('F') }} {{ $data->year }}</td>
                            <td class="text-success">{{ number_format($data->total_income, 2) }} ₽</td>
                            <td class="text-danger">{{ number_format($data->total_expense, 2) }} ₽</td>
                            <td class="{{ ($data->total_income - $data->total_expense) >= 0 ? 'text-success' : 'text-danger' }}">
                                {{ number_format($data->total_income - $data->total_expense, 2) }} ₽
                            </td>
                        </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>

                <h5 class="mt-5">Статистика по категориям</h5>
                <div class="row">
                    <div class="col-md-6">
                        <h6>Доходы по категориям</h6>
                        <ul class="list-group">
                            @foreach($categoryData->where('type', 'income') as $category)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                {{ $category->category }}
                                <span class="badge bg-success rounded-pill">{{ number_format($category->total_amount, 2) }} ₽</span>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h6>Расходы по категориям</h6>
                        <ul class="list-group">
                            @foreach($categoryData->where('type', 'expense') as $category)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                {{ $category->category }}
                                <span class="badge bg-danger rounded-pill">{{ number_format($category->total_amount, 2) }} ₽</span>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
