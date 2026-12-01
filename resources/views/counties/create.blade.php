@extends('layout')

@section('title')
<h1>Megye létrehozása</h1>
@endsection

@section('content')
<form action="{{ route('counties.store') }}" method="POST">
    @csrf
    <fieldset>
        <label for="name">Név</label>
        <input type="text" name="name" id="name">
    </fieldset>
    <fieldset>
        <label for="badge_url">Címer URL</label>
        <input type="text" name="badge_url" id="badge_url">
    </fieldset>
    <button type="submit">Megye létrehozása</button>
</form>
@endsection