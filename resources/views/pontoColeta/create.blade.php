@extends('app')

@section('body')

<div class="conteiner-fluid pt-3 pb-3">
    <div class="card-body">
        <form id="form" action="{{ route('pontoColeta.store') }}"  enctype="multipart/form-data" method="post">
            @csrf
            @include('pontoColeta.form')
        </form>
    </div>
</div>

@endsection