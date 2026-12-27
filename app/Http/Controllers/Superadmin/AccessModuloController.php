<?php
namespace App\Http\Controllers\Superadmin;
use App\Http\Controllers\Controller;
use App\Models\Struttura;
use App\Services\AccessModulo;
use Illuminate\Http\Request;
final class AccessModuloController extends Controller {
    public function index() {
        $module = app(AccessModulo::class);
        return view('superadmin.access.index', ['strutture' => Struttura::orderBy('nome_struttura')->paginate(30), 'module' => $module]);
    }
    public function update(Request $request) {
        $data = $request->validate(['ambito' => ['required', 'regex:/^(tutti|struttura:[1-9][0-9]{0,17})$/D'], 'abilitato' => 'required|boolean']);
        if ($data['ambito'] !== 'tutti') Struttura::findOrFail(substr($data['ambito'], 10));
        app(AccessModulo::class)->imposta($data['ambito'], (bool) $data['abilitato']);
        return back()->with('success', 'Abilitazione Tanggo ID aggiornata.');
    }
}
