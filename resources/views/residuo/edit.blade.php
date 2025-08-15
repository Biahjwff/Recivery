@extends('app')

@section('body') 

<div class="conteiner-fluid p-5">
    <div class="card-body">
        <form id="form" action="{{ route('residuo.update', $residuo->id) }}" method="post">
            @csrf
            @method('PUT')
            @include('residuo.form')
        </form>
    </div>
</div>

@endsection