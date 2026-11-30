@extends('layout')

@section('title')
<h1>{{ $county->name }}</h1>
@endsection

@section('content')
<ul>
    <li>{{ $county->id }}</li>
    <li>{{ $county->name }}</li>
    <li><a href="{{ $county->badge_url }}"><img src="{{ $county->badge_url }}" width="20"></a></li>
</ul>
@endsection