<?php

namespace App\Http\Controllers;

use App\Models\Account;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    // a) Sąskaitų sąrašas (rikiuota pagal pavardę)
    public function index()
    {
        $accounts = Account::orderBy('last_name')->get();

        return view('accounts.index', [
            'accounts' => $accounts,
        ]);
    }

    // b) Naujos sąskaitos forma
    public function create()
    {
        return view('accounts.create');
    }

    // b) Naujos sąskaitos išsaugojimas
    public function store(Request $request)
    {
        $data = $request->validate([
            'first_name'     => 'required|string|max:255',
            'last_name'      => 'required|string|max:255',
            'account_number' => 'required|string|max:255|unique:accounts,account_number',
            'personal_code'  => 'required|string|max:255',
        ]);

        // Sąskaita visada nuo 0
        $data['balance'] = 0;

        Account::create($data);

        return redirect()
            ->route('accounts.index')
            ->with('success', 'Sąskaita sėkmingai sukurta.');
    }

    // c) Pridėti lėšas - forma
    public function showAdd(Account $account)
    {
        return view('accounts.add', [
            'account' => $account,
        ]);
    }

    // c) Pridėti lėšas - veiksmas
    public function add(Request $request, Account $account)
    {
        $data = $request->validate([
            'amount' => 'required|numeric|min:0.01',
        ]);

        $account->balance += $data['amount'];
        $account->save();

        return redirect()
            ->route('accounts.index')
            ->with('success', 'Lėšos sėkmingai pridėtos.');
    }

    // d) Nuskaičiuoti lėšas - forma
    public function showWithdraw(Account $account)
    {
        return view('accounts.withdraw', [
            'account' => $account,
        ]);
    }

    // d) Nuskaičiuoti lėšas - veiksmas
    public function withdraw(Request $request, Account $account)
    {
        $data = $request->validate([
            'amount' => 'required|numeric|min:0.01',
        ]);

        if ($data['amount'] > $account->balance) {
            return back()
                ->withErrors(['amount' => 'Suma viršija sąskaitos likutį.'])
                ->withInput();
        }

        $account->balance -= $data['amount'];
        $account->save();

        return redirect()
            ->route('accounts.index')
            ->with('success', 'Lėšos sėkmingai nuskaičiuotos.');
    }

    // Ištrinti sąskaitą
    public function destroy(Account $account)
    {
        $account->delete();

        return redirect()
            ->route('accounts.index')
            ->with('success', 'Sąskaita ištrinta.');
    }
}
