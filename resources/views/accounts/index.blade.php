@extends('layouts.app')

@section('content')
    <h1>Sąskaitų sąrašas</h1>

    @if($accounts->isEmpty())
        <p>Nėra sąskaitų.</p>
    @else
        <table class="table table-bordered table-striped">
            <thead>
            <tr>
                <th>Vardas</th>
                <th>Pavardė</th>
                <th>Sąskaitos numeris</th>
                <th>Asmens kodas</th>
                <th>Likutis</th>
                <th>Veiksmai</th>
            </tr>
            </thead>
            <tbody>
            @foreach($accounts as $account)
                <tr>
                    <td>{{ $account->first_name }}</td>
                    <td>{{ $account->last_name }}</td>
                    <td>{{ $account->account_number }}</td>
                    <td>{{ $account->personal_code }}</td>
                    <td>{{ number_format($account->balance, 2, ',', ' ') }} €</td>
                    <td class="d-flex gap-2">
                        <a href="{{ route('accounts.add', $account) }}" class="btn btn-sm btn-success">
                            Pridėti lėšų
                        </a>
                        <a href="{{ route('accounts.withdraw', $account) }}" class="btn btn-sm btn-warning">
                            Nuskaičiuoti lėšas
                        </a>
                        <form action="{{ route('accounts.destroy', $account) }}" method="POST"
                              onsubmit="return confirm('Ar tikrai nori ištrinti šią sąskaitą?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Ištrinti</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @endif
@endsection
