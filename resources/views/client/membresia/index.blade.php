@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('/css/membresia.css') }}">

<div id="container-membresia">
    {{-- Información general --}}
    <div class="info-container">
        <h2 class="section-title-membre">Información General</h2>
        <div class="general-info-membre">
            <p>Estado de la membresía:
                <strong>
                    {{ $member ? ucfirst($member->status) : 'Inactiva' }}
                </strong>
            </p>
            <p>Tipo de membresía:
                <strong>
                    {{ $member ? ucfirst($member->membership_type) : 'Ninguna' }}
                </strong>
            </p>
            <p>Fecha de inicio y vencimiento de la membresía:
                <strong>
                    {{ $member ? $member->start_date . ' / ' . $member->end_date : 'No disponible' }}
                </strong>
            </p>
        </div>
    </div>

    <hr class="divider" />

    {{-- Botones de acción --}}
    <div class="buttons-container-membre">
        <a href="#" class="renew-button-membre">Renovar Membresía</a>
        <a href="#" class="cancel-button-membre">Cancelar Membresía</a>
    </div>

    <hr class="divider" />

    {{-- Planes disponibles --}}
    <div class="plans-membre">
        <h2 class="section-title-membre">Planes de Membresía</h2>
        <div class="plan-cards-membre">
            @php
                $plans = [
                    ['name' => 'Plan Mensual', 'image' => 'mensual.png'],
                    ['name' => 'Plan Trimestral', 'image' => 'trimestral.png'],
                    ['name' => 'Plan Anual', 'image' => 'anual.png'],
                ];
            @endphp

            @foreach ($plans as $plan)
                <div class="plan-card-membre">
                    <img src="{{ asset('img/membresia-img/' . $plan['image']) }}" alt="{{ $plan['name'] }}">

                    @php
                        // Normalizamos el nombre del plan actual para compararlo con el tipo de membresía
                        $planType = strtolower(str_replace('Plan ', '', $plan['name']));
                    @endphp

                    {{-- Si el usuario no tiene ese tipo de membresía activa, mostramos el botón de compra --}}
                    @if (!$member || $member->membership_type !== $planType)
                        <form action="" method="GET">
                            <input type="hidden" name="plan" value="{{ $plan['name'] }}">
                            <button type="submit">Comprar</button>
                        </form>
                    @else
                        <div class="text-success mt-2"><strong>Ya adquirida</strong></div>
                    @endif
                </div>
            @endforeach

        </div>
    </div>

    <hr class="divider" />

    {{-- Beneficios por membresía --}}
    <div class="combined-plans-membre">
        <h2 class="section-title-membre">Beneficios de la Membresía</h2>
        <div class="benefits-membre">
            @php
                $benefits = [
                    [
                        'title' => 'Membresía por Mes',
                        'image' => 'mensual.png',
                        'details' => [
                            'Acceso Ilimitado a Equipos de Gimnasio.',
                            'Acceso a Clases Grupales.',
                            'Uso de la Piscina y Sauna.',
                            'Descuento en Eventos Especiales (5%).'
                        ]
                    ],
                    [
                        'title' => 'Membresía Trimestral',
                        'image' => 'trimestral.png',
                        'details' => [
                            'Acceso Ilimitado a Equipos.',
                            'Clases Grupales incluidas.',
                            'Piscina y Sauna disponibles.',
                            'Descuento en Eventos (10%).',
                            'Una Sesión con Entrenador Personal.'
                        ]
                    ],
                    [
                        'title' => 'Membresía Anual',
                        'image' => 'anual.png',
                        'details' => [
                            'Acceso total a instalaciones por un año.',
                            'Clases Grupales ilimitadas.',
                            'Piscina y Sauna libre.',
                            '20% de descuento en Eventos.',
                            '6 Sesiones con Entrenador.',
                            'Acceso Prioritario a Nuevas Clases.',
                            '10% de descuento en productos de la tienda.'
                        ]
                    ]
                ];
            @endphp

            @foreach ($benefits as $benefit)
                <div class="benefit-membre">
                    <h3>{{ $benefit['title'] }}</h3>
                    <div class="benefit-content-membre">
                        <img src="{{ asset('/img/membresia-img/' . $benefit['image']) }}" alt="{{ $benefit['title'] }}">
                        <ul>
                            @foreach ($benefit['details'] as $detail)
                                <li><b>- {{ $detail }}</b></li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
