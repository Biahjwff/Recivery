@extends('app')

@section('body')

<div class="conteiner-fluid p-5">
    <div class="card">
        <div class="card-body">
            <div class="row">
                
            </div>
            <div class="row">
                <div class="col-10 border border-success" id="map" style="height: 500px; width: 100%;"></div>
            </div>
        </div>
    </div>
</div>
@push('script')
    @vite(['resources/js/leaflet'])
@endpush

@endsection
