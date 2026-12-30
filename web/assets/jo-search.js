const JoSearch = (() => {
  const normalize = value => String(value || '').normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase();
  const groups = [
    'creare crea creo crei creiamo creano creare crear crearme crearle crearlo crearla creando creacion create creating add insert registrare registra registrazione registrar registro registracion inserire inserir inserisci inserisco inseriamo inserimento insertar insercion aggiungere aggiungi aggiungo aggiungiamo agregar anadir nuevo nueva nuevos nuevas nuovo nuova nuovi nuove new alta',
    'cliente clienti clientela clientes client customer customers ospite ospiti huesped huespedes guest guests',
    'cercare cerca cerco cerchiamo cercando ricerca ricerche ricercare trovare trova trovo troviamo buscar busco buscando buscarlo encontrar encuentro encontrarlo search find',
    'modificare modifica modifico modifiche modificazione correggere correggi correzione corregir editar edita edicion modificar aggiornare aggiorna aggiornamento actualizar update edit',
    'aprire apri apro apertura abrir abre abro open visualizzare visualizza consultare consulta consultar vedere vedi ver',
    'cambiare cambia cambio cambi cambiando cambiar cambio cambios switch',
    'eliminare elimina elimino eliminazione cancellare cancella cancellazione rimuovere rimuovi borrar borra eliminar elimina eliminacion delete remove',
    'salvare salva salvo salvi salvataggio guardar guarda guardado save',
    'importare importa importo importazione importazioni importar importacion importaciones import',
    'esportare esporta esporto esportazione esportazioni exportar exportacion exportaciones export',
    'scaricare scarica scarico download descargar descarga descargas bajar',
    'caricare carica caricamento caricamenti cargar carga subir upload',
    'scansionare scansione scansioni scansiona scanner scan scans acquisire acquisizione acquisizioni escanear escaneo digitalizar',
    'stampare stampa stampo stampe imprimir impresion print',
    'condividere condividi condivisione condivisioni compartir compartido share sharing',
    'accedere accedi accesso accessi login acceder acceso entrar ingreso ingresar iniciar',
    'uscire esci uscita logout salir cerrar',
    'password passwords contrasena contrasenas clave credenziali credenziales',
    'struttura strutture hotel hotels albergo alberghi estructura estructuras hoteles alojamiento alojamientos',
    'schedina schedine scheda schede ficha fichas pratica pratiche',
    'documento documenti documentazione documentos documento document documents',
    'identita identidad identity',
    'prenotazione prenotazioni prenotare reserva reservas reservar booking bookings',
    'arrivo arrivi arrivare llegada llegadas',
    'partenza partenze salida salidas',
    'soggiorno soggiorni estancia estancias stay stays',
    'notte notti noche noches pernottamento pernottamenti',
    'data date fecha fechas',
    'dati dato datos',
    'nome nomi nombre nombres name names',
    'cognome cognomi apellido apellidos',
    'inviare invia invio invii enviar envio envios send',
    'storico cronologia historial historico',
    'elenco elenchi lista liste listas listado listados list',
    'bozza bozze borrador borradores draft',
    'gruppo gruppi grupo grupos group groups',
    'famiglia famiglie familia familias family',
    'camera camere stanza stanze habitacion habitaciones room rooms',
    'configurazione configurazioni configurare configura configuracion configurar impostazione impostazioni settings',
    'notifica notifiche notificacion notificaciones avviso avvisi aviso avisos',
    'licenza licenze licencia licencias',
    'fattura fatture factura facturas',
    'pagamento pagamenti pagare pagar pago pagos',
    'tassa tasse tasa tasas',
    'statistica statistiche estadistica estadisticas',
    'anagrafica anagrafiche anagrafico anagrafici',
    'nascita nacimiento',
    'cittadinanza nazionalita nacionalidad',
    'nazione nazioni pais paises country countries',
    'indirizzo indirizzi direccion direcciones address',
    'telefono telefoni telefonico telefonica telefonos phone',
    'email emails mail correo correos',
    'privacy consenso consensi consentimiento consentimientos',
    'proprietario proprietari propietario propietarios dueno duenos owner',
    'amministratore amministratori administrador administradores admin',
    'aiuto aiutami ayuda ayudar ayuda soporte supporto assistenza help',
    'errore errori error errores problema problemi problemas',
    'duplicato duplicati duplicata duplicate duplicados duplicadas doppione doppioni',
    'calendario calendar',
    'tanggo tango'
  ];
  const aliases = new Map();
  for (const group of groups) {
    const words = group.split(' '), canonical = words[0];
    for (const word of words) if (!aliases.has(word)) aliases.set(word, canonical);
  }
  const stop = new Set(('a ad al allo alla alle agli ai all da dal dallo dalla dalle dagli dei del dello della delle degli di e ed il lo la le gli i l un uno una unos unas o oppure per con nel nello nella nelle negli nei sul sulla sulle su in en el los las de del al y o para por con que come como cual cuales donde puedo puedes puede poder quiero quisiera necesito hacer dar dare faccio facciamo posso puoi possiamo vorrei voglio fare fa fanno far si se mi me mio mia miei mie tu tuo tua usted ustedes io yo noi nosotros ci vi nel sistema programma programa software procedura procedure processo paso pasos spiegare spiegami spiegazione grazie favore favor bitte please the to how do i can my').split(' '));
  const words = value => normalize(value)
    .replace(/\balloggiati\s*web\b/g, 'questura')
    .replace(/\bweb[\s-]*check[\s-]*in\b|\bcheck[\s-]+in\b/g, 'checkin')
    .replace(/\btang{1,2}o\s*id\b/g, 'tanggo id')
    .match(/[a-z0-9]+(?:\.[0-9]+)?/g) || [];
  const terms = value => [...new Set(words(value).filter(w => !stop.has(w)).map(w => aliases.get(w) || w))];
  function oneTypo(a, b) {
    if (Math.min(a.length, b.length) < 5 || /\d/.test(a + b) || Math.abs(a.length - b.length) > 1) return false;
    if (a.length === b.length) {
      const diffs = [];
      for (let i = 0; i < a.length; i++) if (a[i] !== b[i]) diffs.push(i);
      return diffs.length === 1 || (diffs.length === 2 && diffs[1] === diffs[0] + 1 && a[diffs[0]] === b[diffs[1]] && a[diffs[1]] === b[diffs[0]]);
    }
    const short = a.length < b.length ? a : b, long = a.length < b.length ? b : a;
    let i = 0, j = 0, skipped = false;
    while (i < short.length && j < long.length) {
      if (short[i] === long[j]) { i++; j++; }
      else { if (skipped) return false; skipped = true; j++; }
    }
    return true;
  }
  function quality(term, tokens) {
    if (tokens.has(term)) return 1;
    if (term.length >= 3) for (const token of tokens) if (token.startsWith(term)) return .8;
    for (const token of tokens) if (oneTypo(term, token)) return .65;
    return 0;
  }
  function indexLesson(lesson) {
    const fields = [
      [lesson.title, 30], [lesson.goal, 12],
      [(lesson.steps || []).map(s => s.title).join(' '), 8],
      [lesson.module, 4], [(lesson.steps || []).map(s => s.text).join(' '), 2], [lesson.id, 40]
    ].map(([text, weight]) => ({tokens: new Set(terms(text)), weight}));
    return {lesson, fields, title: terms(lesson.title), all: new Set(fields.flatMap(f => [...f.tokens]))};
  }
  function score(index, query) {
    if (!query.length) return 0;
    let total = 0;
    for (const term of query) {
      if (!quality(term, index.all)) return -1;
      total += Math.max(...index.fields.map(f => quality(term, f.tokens) * f.weight));
    }
    if (query.every(t => quality(t, index.fields[0].tokens) === 1)) total += 120;
    if (index.title.length === query.length && query.every(t => index.fields[0].tokens.has(t))) total += 80;
    if (query.every(t => index.fields[1].tokens.has(t))) total += 30;
    return total;
  }
  function queryTerms(value) {
    return [...new Set(terms(value).map(term => {
      if (aliases.has(term)) return term;
      const candidates = new Set();
      for (const [alias, canonical] of aliases) if (oneTypo(term, alias)) candidates.add(canonical);
      return candidates.size === 1 ? [...candidates][0] : term;
    }))];
  }
  function search(indexes, value, section = '') {
    const query = queryTerms(value);
    return indexes.filter(x => !section || x.lesson.module === section)
      .map(index => ({lesson: index.lesson, score: score(index, query)}))
      .filter(x => x.score >= 0)
      .sort((a, b) => b.score - a.score || a.lesson.id.localeCompare(b.lesson.id, 'it', {numeric:true}))
      .map(x => x.lesson);
  }
  return {normalize, terms, queryTerms, indexLesson, search};
})();
if (typeof module !== 'undefined' && module.exports) module.exports = JoSearch;

