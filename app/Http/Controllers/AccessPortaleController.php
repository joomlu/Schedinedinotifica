<?php
namespace App\Http\Controllers;
use App\Services\AccessModulo;
use App\Services\AccessSessioni;
use App\Support\StrutturaAccess;
use App\Support\StrutturaCorrente;
use App\Models\Schedina;
use Illuminate\Http\Request;
final class AccessPortaleController extends Controller
{
    private function hotel(Request $request) {
        $hotel = StrutturaAccess::resolve($request);
        abort_unless($hotel->servizioAttivo() && $hotel->proprietario_id && app(AccessModulo::class)->stato($hotel->id)['abilitato'], 403, 'Tanggo ID non è abilitato per questa struttura.');
        return $hotel;
    }
    public function index(Request $request) {
        $hotel = $this->hotel($request);
        return response()->view('access.index', ['hotel' => $hotel, 'pronto' => app(AccessModulo::class)->pronto()])->header('Cache-Control', 'no-store');
    }
    public function avvia(Request $request) {
        $hotel = $this->hotel($request); abort_unless(app(AccessModulo::class)->pronto(), 503, 'Collegamento Tanggo ID non configurato.');
        $input = $request->validate(['azione' => 'nullable|in:documenti,checkin']);
        return redirect()->away(config('access.portal.origin').'/schedina/avvia?'.http_build_query(['struttura_id' => $hotel->id, 'azione' => $input['azione'] ?? 'documenti']))->header('Cache-Control', 'no-store');
    }
    public function autorizza(Request $request) {
        $hotel = $this->hotel($request); abort_unless(app(AccessModulo::class)->pronto(), 503);
        $input = $request->validate(['state' => 'required|regex:/^[a-f0-9]{64}$/D', 'azione' => 'required|in:documenti,checkin']);
        $code = app(AccessSessioni::class)->emetti($request->user(), $hotel, $input['state'], $request->session()->getId());
        return redirect()->away(config('access.portal.origin').'/schedina/ritorno?'.http_build_query(['code' => $code, 'state' => $input['state']]))
            ->header('Cache-Control', 'no-store')->header('Referrer-Policy', 'no-referrer');
    }
    public function scambia(Request $request) {
        $data = $request->validate(['code' => 'required|alpha_num|size:64', 'state' => 'required|regex:/^[a-f0-9]{64}$/D']);
        $profile = app(AccessSessioni::class)->scambia($data['code'], $data['state']);
        return response()->json([...$profile, 'collegamento' => [
            'url' => rtrim(config('access.portal.issuer') ?: config('app.url'), '/').'/api/access/v1/checkin',
            'connessioni' => [['id' => 'portale-'.$profile['struttura_id'], 'nome' => \Illuminate\Support\Str::limit($profile['nome_struttura'], 120, ''),
                'struttura_id' => $profile['struttura_id'], 'proprietario_id' => $profile['proprietario_id'], 'token' => $request->bearerToken()]],
        ]]);
    }
    public function verifica(Request $request) {
        $data = $request->validate(['sessione' => 'required|alpha_num|size:64']);
        return response()->json(app(AccessSessioni::class)->verifica($data['sessione']));
    }
    public function ritorno(Request $request) {
        $hotel = $this->hotel($request);
        $input = $request->validate(['schedina_id' => 'nullable|integer|min:1']);
        StrutturaCorrente::setId((int) $hotel->id);
        if (!empty($input['schedina_id'])) {
            $sheet = Schedina::withoutGlobalScopes()->where('struttura_id', $hotel->id)->findOrFail($input['schedina_id']);
            return redirect()->route('schedina.edit', ['id' => $sheet->id]);
        }
        return redirect()->route('access.index');
    }
}
