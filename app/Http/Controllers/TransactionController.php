<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function create(Request $request) {


        $transactions = $request->user()->transactions();
        dd($transactions);
        
        // dd("aaaa");
        // $request->user()->transactions()->create([
        //     'category_id' => 1,
        //     'amount' => 200,
        //     'type' => 'expense',
        //     'occurred_on' => '2026-12-12'
        // ]);

        dd("done");


    }
}
