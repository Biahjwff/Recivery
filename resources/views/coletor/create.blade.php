@extends('app')

@section('body')

<div class="conteiner-fluid pt-3 pb-3">
    <div class="card-body">
        <form id="form" action="{{ route('coletor.store') }}" method="post">
            @csrf
            @include('coletor.form')
        </form>
    </div>
</div>

@endsection