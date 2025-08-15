@extends('app')

@section('body')

<div class="conteiner-fluid pt-3 pb-3">
    <div class="card-body">
        <form id="form" action="{{ route('usuario.store') }}" method="post">
            @csrf
            @include('usuario.form')
        </form>
    </div>
</div>

@endsection