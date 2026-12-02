@extends('layout')

@section('title')
<h1>Megyék</h1>
@endsection

@section('content')
@if (session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif
<a href="{{ route('counties.create') }}">Új megye létrehozása</a>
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
        <td><a href="{{ $county->badge_url}}"><img src="{{ $county->badge_url}}"  width="20px"></img></a></td>
        <td><a href="{{ route('counties.show',  $county->id) }}">Megjelenítés</a></td>
    </tr>
    @endforeach
</table>
@endsection