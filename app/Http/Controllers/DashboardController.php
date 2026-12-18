<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    
    public function index()  {

        // total income of logged in user
        $user = Auth::user();

        // get total income of logged in user
        $totalIncome = $user->transactions()->where("type", 'income')->sum("amount");
        $totalExpense = $user->transactions()->where("type", 'expense')->sum("amount");
        $totalBalance = $totalIncome - $totalExpense;

      //  dd($totalIncome, $totalExpense);


      //  dd($user->transactions()->get());
        
        return view("dashboard.index", compact("totalIncome", "totalExpense", "totalBalance"));
    }
}
