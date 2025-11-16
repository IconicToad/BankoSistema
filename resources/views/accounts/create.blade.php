@extends('layouts.app')

@section('content')
    <h1>Nauja sąskaita</h1>

    <form action="{{ route('accounts.store') }}" method="POST" class="mt-3">
        @csrf

        <div class="mb-3">
            <label class="form-label">Vardas</label>
            <input type="text" name="first_name" class="form-control" value="{{ old('first_name') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Pavardė</label>
            <input type="text" name="last_name" class="form-control" value="{{ old('last_name') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Sąskaitos numeris</label>
            <input type="text" name="account_number" class="form-control" value="{{ old('account_number') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Asmens kodas</label>
            <input type="text" name="personal_code" class="form-control" value="{{ old('personal_code') }}" required>
        </div>

        <button type="submit" class="btn btn-primary">Sukurti</button>
    </form>
@endsection
