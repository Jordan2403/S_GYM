@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('/css/index.css') }}">
@endsection

@section('content')
<div id="container-index">
    <main>
        <div class="cards-container">

            <section class="card" id="membresia">
                <a href="{{url('/clases')}}">
                    <img src="{{ asset('/img/index-img/clases.png') }}" alt="Clases">
                    <p>Clases</p>
                </a>
            </section>

            <section class="card" id="membresia">
                <a href="{{url('/membresia')}}">
                    <img src="{{ asset('/img/index-img/Membresía.webp') }}" alt="Membresía">
                    <p>Membresía</p>
                </a>
            </section>
        </div>
    </main>
</div>
@endsection
