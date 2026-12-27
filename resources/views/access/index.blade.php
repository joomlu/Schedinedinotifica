@extends('layouts.master')
@section('title', 'Tanggo ID')
@section('content')
<style>
.access-integration-actions a.btn{border:1px solid #8c1d2c;text-decoration:none!important;font-weight:600;padding:10px 18px}
.access-integration-actions a.btn.btn-primary,.access-integration-actions a.btn.btn-primary:visited,.access-integration-actions a.btn.btn-primary:focus,.access-integration-actions a.btn.btn-primary:active,.access-integration-actions a.btn.btn-primary:hover{color:#fff!important;background:#8c1d2c!important}
.access-integration-actions a.btn.btn-outline-primary,.access-integration-actions a.btn.btn-light{color:#8c1d2c!important;background:#fffdfa!important;border-color:#8c1d2c!important}
.access-integration-actions a.btn.btn-outline-primary:hover,.access-integration-actions a.btn.btn-light:hover{color:#fff!important;background:#8c1d2c!important}
.access-integration-actions a.btn:focus-visible{outline:3px solid #8c1d2c;outline-offset:3px}
</style>
<div class="row"><div class="col-xl-9"><div class="card"><div class="card-body">
<h1 class="h3">Tanggo ID</h1><p class="text-muted">Documenti e check-in · {{ $hotel->nome_struttura }}</p>
<p>Acquisisci e controlla i documenti oppure invita l’ospite a completare il check-in. I dati verificati arrivano nelle bozze di Schedine di Notifica.</p>
<p><a href="{{ route('help.module', ['slug' => 'tanggo-id']) }}">Guida operativa: dai documenti al check-in in Schedina</a> · <a href="https://id.tanggo.software/manuale" target="_blank" rel="noopener">Manuale completo Tanggo ID <span class="visually-hidden">(nuova scheda)</span></a></p>
@if($pronto)
<div class="access-integration-actions d-flex flex-wrap gap-3 my-4">
<a class="btn btn-primary" href="{{ route('access.avvia', ['azione' => 'documenti']) }}" target="_blank" rel="noopener">Acquisisci documenti <span class="visually-hidden">(nuova scheda)</span></a>
<a class="btn btn-outline-primary" href="{{ route('access.avvia', ['azione' => 'checkin']) }}" target="_blank" rel="noopener">Invita al check-in <span class="visually-hidden">(nuova scheda)</span></a>
<a class="btn btn-light" href="{{ route('schedina.bozze') }}">Apri le bozze</a>
</div><p class="mb-0 text-muted">Entrerai con la tua identità attuale, nella struttura selezionata. Controlla i dati prima della conferma definitiva.</p>
@else
<div class="alert alert-info mb-0">Il modulo è abilitato. Il collegamento deve essere configurato dall’amministrazione prima dell’utilizzo.</div>
@endif
</div></div></div></div>
@endsection
