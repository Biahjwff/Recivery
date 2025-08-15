@extends('app')

@section('body')

<div class="conteiner-fluid pt-3 pb-3">
    <div class="card-body">
        <form id="form" action="{{ route('residuo.store') }}" method="post">
            @csrf
            @include('residuo.form')
        </form>
    </div>
</div>

@endsection