@extends('app')

@section('body') 

<div class="conteiner-fluid p-5">
    <div class="card-body">
        <form id="form" action="{{ route('coletor.update', $coletor->id) }}" method="post">
            @csrf
            @method('PUT')
            @include('coletor.form')
        </form>
    </div>
</div>

@endsection