<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function index()
    {
        try {
            // Проверяем существование модели
            if (!class_exists(Transaction::class)) {
                throw new \Exception('Model Transaction not found');
            }

            $transactions = Transaction::orderBy('date', 'desc')->get();
            $totalIncome = Transaction::where('type', 'income')->sum('amount');
            $totalExpense = Transaction::where('type', 'expense')->sum('amount');
            $balance = $totalIncome - $totalExpense;

            // Проверяем существование view
            if (!view()->exists('transactions.index')) {
                throw new \Exception('View transactions.index not found');
            }

            return view('transactions.index', compact(
                'transactions',
                'totalIncome',
                'totalExpense',
                'balance'
            ));

        } catch (\Exception $e) {
            // Временное решение - показываем простую страницу
            return response()->view('simple_index', [
                'error' => $e->getMessage()
            ]);
        }
    }

    public function create()
    {
        return view('transactions.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:income,expense',
            'amount' => 'required|numeric|min:0.01',
            'category' => 'required|string|max:255',
            'description' => 'nullable|string',
            'date' => 'required|date'
        ]);

        Transaction::create($request->all());

        return redirect()->route('transactions.index')
            ->with('success', 'Транзакция успешно добавлена!');
    }

    public function edit(Transaction $transaction)
    {
        return view('transactions.edit', compact('transaction'));
    }

    public function update(Request $request, Transaction $transaction)
    {
        $request->validate([
            'type' => 'required|in:income,expense',
            'amount' => 'required|numeric|min:0.01',
            'category' => 'required|string|max:255',
            'description' => 'nullable|string',
            'date' => 'required|date'
        ]);

        $transaction->update($request->all());

        return redirect()->route('transactions.index')
            ->with('success', 'Транзакция успешно обновлена!');
    }

    public function destroy(Transaction $transaction)
    {
        $transaction->delete();

        return redirect()->route('transactions.index')
            ->with('success', 'Транзакция успешно удалена!');
    }

    public function report()
    {
        $monthlyData = Transaction::select(
            DB::raw('YEAR(date) as year'),
            DB::raw('MONTH(date) as month'),
            DB::raw('SUM(CASE WHEN type = "income" THEN amount ELSE 0 END) as total_income'),
            DB::raw('SUM(CASE WHEN type = "expense" THEN amount ELSE 0 END) as total_expense')
        )
            ->groupBy('year', 'month')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->get();

        $categoryData = Transaction::select(
            'category',
            'type',
            DB::raw('SUM(amount) as total_amount')
        )
            ->groupBy('category', 'type')
            ->get();

        return view('transactions.report', compact('monthlyData', 'categoryData'));
    }
}
