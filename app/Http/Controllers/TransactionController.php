<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    public function index()
    {

        // logged in user categories
        $transactions = Auth::user()->transactions()->with('category')->get();
        // dd($transactions);

        return view('transactions.index', compact('transactions'));
    }

    public function create()
    {

        // logged in user categories
        $categories = Auth::user()->categories()->get();

        // dd($categories);

        return view('transactions.create', compact('categories'));
    }

    public function store(Request $request)
    {

        $data = $request->validate([
            'category_id' => ['required'],
            'type' => ['required', 'string', 'in:income,expense'],
            'amount' => ['required'],
            'occurred_on' => ['required', 'date'],
            'note' => ['nullable', 'string'],
        ]);

        // storing transaction by user id who is logged in
        Transaction::create([
            'category_id' => $data['category_id'],
            'type' => $data['type'],
            'amount' => $data['amount'],
            'occurred_on' => $data['occurred_on'],
            'user_id' => Auth::user()->id,
        ]);

        // return back to categories page
        return redirect()->route('transactions.index')->with('success', 'Transaction successfully added');

    }

    public function getByType(Request $request)
    {

        $data = $request->validate([
            'selectedType' => ['required', 'in:income,expense'],
        ]);

        $selectedType = $data['selectedType'];

        // logged in user categories
        $categories = Auth::user()->categories()->where('type', $selectedType)->select('id', 'name')->get();

        return response()->json($categories);

    }
}
