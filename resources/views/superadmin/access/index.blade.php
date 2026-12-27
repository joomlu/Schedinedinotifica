@extends('layouts.master')
@section('title', 'Abilitazioni Tanggo ID')
@section('content')
<div class="card"><div class="card-body">
<h1 class="h3">Tanggo ID</h1>
<p>Abilita documenti e check-in integrati con Schedine. Il comando generale prevale sulle abilitazioni delle singole strutture. Le scelte non modificano pagamenti o dati degli ospiti.</p>
@if(session('success'))<div class="alert alert-success" role="status">{{ session('success') }}</div>@endif
@if($errors->any())<div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>@endif
<form action="{{ route('superadmin.access.update') }}" method="post" class="d-flex flex-wrap gap-3 align-items-center mb-4">@csrf @method('PUT')
<input type="hidden" name="ambito" value="tutti"><label for="access-tutti" class="fw-semibold">Disponibilità generale</label>
<select id="access-tutti" name="abilitato" class="form-select w-auto"><option value="1" @selected($module->stato(0)['tutti'])>Abilitato per tutte le strutture</option><option value="0" @selected(!$module->stato(0)['tutti'])>Disabilitato per tutte le strutture</option></select><button class="btn btn-primary">Salva disponibilità generale</button></form>
<ul class="list-group mb-3">
@foreach($strutture as $hotel) @php($stato = $module->stato($hotel->id))
<li class="list-group-item py-3">
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2"><h2 class="h6 mb-0">{{ $hotel->nome_struttura }}</h2><span class="badge {{ $stato['abilitato'] ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }}">{{ $stato['abilitato'] ? 'Disponibile' : 'Disabilitato' }}</span></div>
<form action="{{ route('superadmin.access.update') }}" method="post" class="d-flex flex-wrap align-items-center gap-2 mt-3">@csrf @method('PUT')
<input type="hidden" name="ambito" value="struttura:{{ $hotel->id }}"><select name="abilitato" class="form-select w-auto" aria-label="Tanggo ID per {{ $hotel->nome_struttura }}"><option value="1" @selected($stato['locale'])>Abilitato</option><option value="0" @selected(!$stato['locale'])>Disabilitato</option></select><button class="btn btn-outline-primary">Salva</button>
</form></li>
@endforeach
</ul>{{ $strutture->links() }}
</div></div>
@endsection
