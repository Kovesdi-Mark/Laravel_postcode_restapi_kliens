@extends('layout')

@section('title')
    <h1>Bejelentkezés</h1>
@endsection

@section('content')
    <form action="{{ route('login') }}" method="POST">
        @csrf
        <fieldset>
            <label for="email">Email</label>
            <input type="text" name="email" id="email">
        </fieldset>
        <fieldset>
            <label for="password">Jelszó</label>
            <input type="password" name="password" id="password">
        </fieldset>
        <button type="submit">Bejelentkezés</button>
    </form>
@endsection