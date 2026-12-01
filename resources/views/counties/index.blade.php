@extends('layout')

@section('title')
<h1>Megyék</h1>
@endsection

@section('content')
<form action="{{ route('counties.create') }}">
    <button type="submit">Új megye létrehozása</button>
</form>
<table>
    <tr>
        <th>#</th>
        <th>Név</th>
        <th>Címer</th>
    </tr>
    @foreach($counties as $county)
    <tr>
        <td>{{ $county->id }}</td>
        <td>{{ $county->name }}</td>
        <td><a href="{{ $county->badge_url}}"><img src="{{ $county->badge_url}}" alt="{{ $county->name }}" width="20px"></img></a></td>
        <td><a href="{{ route('counties.show',  $county->id) }}">Megjelenítés</a></td>
    </tr>
    @endforeach
</table>
@endsection