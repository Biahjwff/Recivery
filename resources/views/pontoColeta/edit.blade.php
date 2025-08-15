@extends('app')

@section('body') 

<div class="conteiner-fluid p-5">
    <div class="card-body">
        <form id="form" action="{{ route('pontoColeta.update', $pontoColeta->id) }}" method="post">
            @csrf
            @method('PUT')
            @include('pontoColeta.form')
        </form>
    </div>
</div>

@endsection