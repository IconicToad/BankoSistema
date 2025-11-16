@extends('layouts.app')

@section('content')
    <h1>Nuskaičiuoti lėšas</h1>

    <div class="card">
        <div class="card-body">
            <p><strong>Savininkas:</strong> {{ $account->first_name }} {{ $account->last_name }}</p>
            <p><strong>Sąskaitos numeris:</strong> {{ $account->account_number }}</p>
            <p><strong>Dabartinis likutis:</strong> {{ number_format($account->balance, 2, ',', ' ') }} €</p>

            <form action="{{ url("/accounts/{$account->id}/withdraw") }}" method="POST" class="mt-3">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Suma</label>
                    <input type="number" step="0.01" min="0.01" name="amount" class="form-control"
                           value="{{ old('amount') }}" required>
                    <small class="text-muted">Negalima įvesti daugiau nei likutis.</small>
                </div>

                <button type="submit" class="btn btn-warning">Nuskaičiuoti</button>
                <a href="{{ route('accounts.index') }}" class="btn btn-secondary">Atgal</a>
            </form>
        </div>
    </div>
@endsection
