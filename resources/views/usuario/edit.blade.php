@extends('app')

@section('body') 

<div class="conteiner-fluid p-5">
    <div class="card-body">
        <form id="form" action="{{ route('usuario.update', $user->id) }}" method="post">
            @csrf
            @method('PUT')
            @include('usuario.form')
        </form>
    </div>
</div>

@endsection