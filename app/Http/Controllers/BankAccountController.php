<?php

namespace App\Http\Controllers;

use App\Models\BankAccount;
use Illuminate\Http\Request;

class BankAccountController extends Controller
{

    public function index()
{
     $bankAccounts = BankAccount::all();
    return view('bank_accounts.index', compact('bankAccounts'));
}


    public function create(){
        return view("bank_accounts.create");

    }
    

public function store(Request $request)
{
    $request->validate([
        'account_holder' => 'required|string|max:100',
        'account_number' => 'required|unique:bank_accounts',
        'balance'        => 'required|numeric|min:0',

        // nominee validation
        'nominee_name.*' => 'required|string|max:100',
        'relation.*'     => 'required|string|max:100',
        'nominee_age.*'  => 'required|integer|min:1',
        'phone.*'        => 'required|string|max:15',
    ]);

    // Create Bank Account
    $bankAccount = BankAccount::create([
        'account_holder' => $request->account_holder,
        'account_number' => $request->account_number,
        'balance'        => $request->balance,
    ]);

    // Save Nominees
    $nominees  = $request->nominee_name;
    $relations = $request->relation;
    $ages      = $request->nominee_age;
    $phones    = $request->phone;   

    foreach ($nominees as $index => $name) {
        $bankAccount->nominees()->create([
            'nominee_name' => $name,
            'relation'     => $relations[$index],
            'nominee_age'  => $ages[$index],
            'phone_number' => $phones[$index],

        ]);
    }

    return redirect()->back()->with('success', 'Bank account created successfully!');
}


public function show($id)
{
    // Find the bank account by ID or fail
    $bankAccount = BankAccount::findOrFail($id);

    // Pass it to a Blade view
    return view('bank_accounts.show', compact('bankAccount'));
}


public function edit($id)
     {
         $bankAccount = BankAccount::findOrFail($id);
     return view('bank_accounts.edit', compact('bankAccount'));

     }

public function update(Request $request, $id)
{
    $request->validate([
        'account_holder' => 'required|string|max:100',
        'account_number' => 'required|unique:bank_accounts,account_number,' . $id,
        'balance'        => 'required|numeric|min:0',

        // nominee validation (optional fields)
        'nominee_name.*' => 'nullable|string|max:100',
        'relation.*'     => 'nullable|string|max:100',
        'nominee_age.*'  => 'nullable|integer|min:1',
        'phone.*'        => 'nullable|string|max:15',
    ]);

    $bankAccount = BankAccount::findOrFail($id);

    // Update bank account info
    $bankAccount->update([
        'account_holder' => $request->account_holder,
        'account_number' => $request->account_number,
        'balance'        => $request->balance,
    ]);

    // Delete old nominees (optional: if you want to replace all)
    $bankAccount->nominees()->delete();

    // Save new/updated nominees
    $nominees  = $request->nominee_name ?? [];
    $relations = $request->relation ?? [];
    $ages      = $request->nominee_age ?? [];
    $phones    = $request->phone ?? [];

    foreach ($nominees as $index => $name) {
        // Skip empty rows
        if (empty($name) && empty($relations[$index]) && empty($ages[$index]) && empty($phones[$index])) {
            continue;
        }

        $bankAccount->nominees()->create([
            'nominee_name' => $name ?: null,
            'relation'     => $relations[$index] ?: null,
            'nominee_age'  => $ages[$index] ?: null,
            'phone_number' => $phones[$index] ?: null,
        ]);
    }

    return redirect()->route('bank-accounts.index')
                     ->with('success', 'Bank account updated successfully!');
}


public function destroy($id)
{
    $bankAccount = BankAccount::findOrFail($id);
    $bankAccount->delete();

    return redirect()->route('bank-accounts.index')
                     ->with('success', 'Bank account deleted successfully!');
}


}
