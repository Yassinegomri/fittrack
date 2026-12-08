@if(session('succes'))
    <div class="alerte alerte--succes" role="status">{{ session('succes') }}</div>
@endif

@if(session('erreur'))
    <div class="alerte alerte--erreur" role="alert">{{ session('erreur') }}</div>
@endif
