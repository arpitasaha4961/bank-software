<?php

namespace App\Http\Controllers;

use App\Models\BankAccount;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $bankAccounts = BankAccount::all();
        
        $totalAccounts = $bankAccounts->count();
        $totalBalance = $bankAccounts->sum('balance');
        $avgBalance = $totalAccounts > 0 ? $totalBalance / $totalAccounts : 0;
        $recentAccounts = $bankAccounts->sortByDesc('created_at')->take(5);

        return view('dashboard', compact('totalAccounts', 'totalBalance', 'avgBalance', 'recentAccounts'));
    }
}
