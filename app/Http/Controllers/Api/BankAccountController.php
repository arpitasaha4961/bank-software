<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BankAccount;
use Illuminate\Http\Request;

class BankAccountController extends Controller
{
    // List all bank accounts
    public function index()
    {
        $bankAccounts = BankAccount::all();
        return response()->json($bankAccounts, 200);
    }

    // Store a new bank account
    public function store(Request $request)
    {
        $request->validate([
            'account_holder' => 'required|string|max:100',
            'account_number' => 'required|unique:bank_accounts',
            'balance'        => 'required|numeric|min:0',
        ]);

        $bankAccount = BankAccount::create($request->all());

        return response()->json([
            'message' => 'Bank account created successfully!',
            'data' => $bankAccount
        ], 201);
    }

    // Show a single bank account
    public function show($id)
    {
        $bankAccount = BankAccount::findOrFail($id);
        return response()->json($bankAccount, 200);
    }

    // Update an existing bank account
    public function update(Request $request, $id)
    {
        $request->validate([
            'account_holder' => 'required|string|max:100',
            'account_number' => 'required|unique:bank_accounts,account_number,' . $id,
            'balance'        => 'required|numeric|min:0',
        ]);

        $bankAccount = BankAccount::findOrFail($id);
        $bankAccount->update($request->all());

        return response()->json([
            'message' => 'Bank account updated successfully!',
            'data' => $bankAccount
        ], 200);
    }

    // Delete a bank account
    public function destroy($id)
    {
        $bankAccount = BankAccount::findOrFail($id);
        $bankAccount->delete();

        return response()->json([
            'message' => 'Bank account deleted successfully!'
        ], 200);
    }
}
