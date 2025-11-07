

@extends('layouts.master')

@section('content')


    
@if(session('name'))
<h1 class="bg-warning round-3 w-25">Bonjour {{session('name')}}</h1>

@endif

@endsection