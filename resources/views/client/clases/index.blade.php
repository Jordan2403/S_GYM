@extends('layouts.app')
@section('css')
<link rel="stylesheet" href="{{ asset('/css/clases.css') }}">
@endsection
@section('content')
<div id="container-class">
  {{-- Planes de clases --}}
  <div class="plans-class">
    <h2 class="title-class-h2">Tipos de clases disponibles</h2>
    <div class="plan-cards-class">
      <div class="plan-card-class">
        <img src="{{ asset('/img/clases-img/yoga.webp') }}" alt="Yoga">
        <h3>Yoga</h3>
      </div>
      <div class="plan-card-class">
        <img src="{{ asset('/img/clases-img/pilates.webp') }}" alt="Pilates">
        <h3>Pilates</h3>
      </div>
      <div class="plan-card-class">
        <img src="{{ asset('/img/clases-img/meditar.webp') }}" alt="Meditación">
        <h3>Meditación</h3>
      </div>
      <div class="plan-card-class">
        <img src="{{ asset('/img/clases-img/baile.webp') }}" alt="Baile Terapia">
        <h3>Baile Terapia</h3>
      </div>
    </div>
  </div>

  <hr class="divider-class" />
  <h2 class="title-class-h2">Inscripción</h2>

  @foreach ($clases as $clase)
    <div class="benefits-class">
      <h1>{{ $clase->tipo }}</h1>
      <div class="benefit-hola-class">
        @foreach ($clase->sesiones as $sesion)
          <div class="benefit-class">
            <div class="Inf-class">
              <ul>
                <li><b>Instructor/a:</b> {{ $sesion->instructor }}</li>
                <li><b>Día:</b> {{ $sesion->dia }}</li>
                <li><b>Hora:</b> {{ $sesion->hora }}</li>
                <li><b>Ubicación:</b> {{ $sesion->ubicacion }}</li>
                <li><b>Plazas disponibles:</b> <span class="plazas" data-sesion-id="{{ $sesion->id }}">{{ $sesion->plazas }}</span></li>
              </ul>
            </div>

            @php
              $yaInscrito = auth()->check() && auth()->user()
                  ->inscripciones()
                  ->where('sesion_id', $sesion->id)
                  ->exists();
            @endphp

            @if (!$yaInscrito && $sesion->plazas > 0)
              <form class="form-inscribirse" data-clase-id="{{ $clase->id }}" data-sesion-id="{{ $sesion->id }}">
                @csrf
                <button class="boton-class">
                  <b>Inscribirse</b>
                </button>
              </form>
            @elseif ($yaInscrito)
              <button class="btn btn-secondary" disabled>Ya inscrito</button>
            @else
              <button class="btn btn-secondary" disabled>No hay plazas</button>
            @endif

          </div>
        @endforeach
      </div>
    </div>
  @endforeach

  <hr class="divider-class" />
  <div class="mis-clases-class">
    <h2 class="title-class-h2">Mis Clases:</h2>

    @if (isset($sesiones) && $sesiones->count())
      <table id="tabla-mis-clases">
        <thead>
          <tr>
            <th class="title-th">Nombre de la Clase</th>
            <th class="title-th">Fecha y Hora</th>
            <th class="title-th">Ubicación</th>
            <th class="title-th">Acciones</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($sesiones as $sesion)
            <tr data-sesion-id="{{ $sesion->id }}">
              <td>{{ $sesion->clase->tipo }}</td>
              <td>{{ $sesion->dia }} {{ $sesion->hora }}</td>
              <td>{{ $sesion->ubicacion }}</td>
              <td>
                <button class="cancelar-class">Cancelar</button>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    @else
      <p>No estás inscrito en ninguna clase.</p>
    @endif
  </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  // Inscribirse
  document.querySelectorAll('.form-inscribirse').forEach(form => {
    form.addEventListener('submit', async e => {
      e.preventDefault();

      const claseId = form.dataset.claseId;
      const sesionId = form.dataset.sesionId;
      const csrf = form.querySelector('[name="_token"]').value;

      try {
        const res = await fetch('{{ route("clase.inscribirse") }}', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrf
          },
          body: JSON.stringify({ sesion_id: sesionId })
        });

        if (!res.ok) {
          throw new Error('Error de red o respuesta inválida');
        }

        const data = await res.json();

        if (data.status === 'ok') {
          alert(data.message);
          location.reload();
        } else {
          alert(data.message);
        }
      } catch (error) {
        alert('Error al inscribirse. Intenta de nuevo.');
        console.error(error);
      }
    });
  });

  // Cancelar inscripción
  document.querySelectorAll('.cancelar-class').forEach(button => {
    button.addEventListener('click', async e => {
      e.preventDefault();

      const fila = e.target.closest('tr');
      const sesionId = fila.dataset.sesionId;
      const csrfToken = '{{ csrf_token() }}';

      if (!confirm('¿Seguro que quieres cancelar esta clase?')) return;

      try {
        const res = await fetch('{{ route("clase.cancelar") }}', {
          method: 'DELETE',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken
          },
          body: JSON.stringify({ sesion_id: sesionId })
        });

        const data = await res.json();

        if (data.status === 'ok') {
          alert(data.message);
          fila.parentNode.removeChild(fila);
        } else {
          alert(data.message);
        }
      } catch (error) {
        alert('Error al cancelar la clase.');
        console.error(error);
      }
    });
  });
});
</script>

@endsection
