@extends('app')

@section('body')

<div class="card-body">
    <div class="row text-center">
        <div class="col">
            <h1>Perfil</h1>
            <a class="nav-link text-light" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <img src="{{ asset('imgs/sair.png') }}" alt="Logout" width="30">
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
        </div>
    </div>
    
    <div class="row pt-5">
        <div class="col pt-2 border border-success rounded-4">
            @include('profile.partials.update-profile-information-form')
        </div>
    </div>

    <div class="row pt-5">
        <div class="col pt-2 border border-success rounded-4">
            @include('profile.partials.update-password-form')
        </div>
    </div>

    <div class="row pt-5">
        <div class="col p-4 border border-danger rounded-4">
            @include('profile.partials.delete-user-form')
        </div>
    </div>
</div>

@endsection