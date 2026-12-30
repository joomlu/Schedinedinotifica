#!/usr/bin/env python3
"""Importa soltanto i contenuti didattici del manuale consegnato da Jo."""
import argparse
import html
import json
from pathlib import Path
import re

root = Path(__file__).resolve().parents[2]
p = argparse.ArgumentParser(description=__doc__)
p.add_argument('manuale', type=Path)
a = p.parse_args()
source = a.manuale.read_text()
data = json.loads(re.search(r'<script id="course-data" type="application/json">(.*?)</script>', source, re.S)[1])
lessons = data['lessons']
assert len(lessons) == 215 and len({c['id'] for c in lessons}) == 215
for c in lessons:
    assert c['available'] and c['url'].startswith('https://videos.tanggo.software/') and c['url'].endswith('.mp4')
    assert c['steps'] and all(s['end'] >= s['start'] >= 0 for s in c['steps'])
# Manteniamo ricerca flessibile IT/ES, sinonimi e refusi già qualificati nel corso.
search = re.search(r'(const JoSearch = .*?)\nconst data=', source, re.S)[1]
(root / 'web/assets/jo-search.js').write_text(search.rstrip()+'\n')
clean = {'lessons': [{k: c[k] for k in ('id', 'title', 'module', 'goal', 'url', 'steps')} for c in lessons]}
payload = json.dumps(clean, ensure_ascii=False, separators=(',', ':')).replace('<', '\\u003c').replace('>', '\\u003e').replace('&', '\\u0026')
esc = html.escape
fallback = '\n'.join('<details><summary>'+esc(c['id']+' · '+c['title'])+'</summary><p>'+esc(c['goal'])+'</p><a href="'+esc(c['url'])+'">Guarda il video con Jo</a><ol>'+''.join('<li><h3>'+esc(s['title'])+'</h3><p>'+esc(s['text'])+'</p></li>' for s in c['steps'])+'</ol></details>' for c in lessons)
base = (root / 'web/index.html').read_text()
head = base[:base.index('<main id="contenuto">')]
head = head.replace('class="home-product-story"', 'class="commercial-interior manuale-jo"')
head = head.replace('Software per check-in e arrivi nelle strutture ricettive | SchedinaNotifica', 'Impara con Jo | SchedinaNotifica')
head = head.replace('Organizza arrivi, Web Check-in, soggiorni e presenze di hotel e strutture ricettive con SchedinaNotifica.', '215 lezioni con Jo: video, istruzioni clic per clic e ricerca per imparare a usare SchedinaNotifica.')
head = head.replace('content="https://schedinedinotifica.tanggo.software/"', 'content="https://schedinedinotifica.tanggo.software/manuali"').replace('href="https://schedinedinotifica.tanggo.software/"','href="https://schedinedinotifica.tanggo.software/manuali"')
head = head.replace('href="/" aria-current="page"', 'href="/"').replace('href="/manuali"', 'href="/manuali" aria-current="page"')
head = head.replace('</head>', '<link rel="stylesheet" href="/site-assets/manuali-jo.css">\n</head>')
footer = base[base.index('<footer class="site-footer'):]
main = '''<main id="contenuto">
<section class="interior-hero" aria-labelledby="manuali-title"><img class="interior-hero-photo" src="/site-assets/img/foto-assistenza.webp" alt="" width="1280" height="720" fetchpriority="high"><div class="container interior-hero-inner"><div class="interior-hero-copy"><p class="eyebrow">Impara con Jo · SchedinaNotifica</p><h1 id="manuali-title">Impara con Jo.<br><em>Un clic alla volta.</em></h1><p class="lead">Sono Jo: ti accompagno dai primi passi alle operazioni complete. In 215 lezioni trovi video dimostrativi e spiegazioni scritte: scegli un argomento e segui il percorso che ti serve.</p><div class="actions"><a class="btn btn-primary" href="#guida-jo">Scegli una lezione ↓</a><a class="text-link" href="/manuali?lezione=01.06#guida-jo">Comincia dal primo accesso →</a></div></div></div></section>
<section class="container section jo-manual" id="guida-jo" aria-label="Impara con Jo">
<div class="jo-tools"><div><label for="jo-query">Chiedi a Jo: che cosa vuoi fare?</label><input id="jo-query" type="search" placeholder="Es. creare un cliente, password dimenticata…" aria-describedby="jo-search-help" autocomplete="off"><p id="jo-search-help">Cerca nelle lezioni in italiano o spagnolo, anche con parole simili o piccoli errori.</p></div><div><label for="jo-section">Argomento</label><select id="jo-section"><option value="">Tutte le sezioni</option></select></div><button class="btn btn-outline" id="jo-reset" type="button">Mostra tutto</button></div>
<div class="jo-layout"><aside class="jo-directory" aria-label="Indice delle lezioni"><p id="jo-results" role="status" aria-live="polite"></p><div id="jo-list"></div></aside>
<article class="jo-viewer" id="jo-viewer" aria-labelledby="jo-title">
<p class="eyebrow" id="jo-module"></p><h2 id="jo-title" tabindex="-1">Scegli una lezione con Jo</h2><p id="jo-goal"></p>
<div class="demo-controls jo-tabs" role="tablist" aria-label="Come vuoi imparare?">
<button id="jo-tab-video" type="button" role="tab" aria-controls="jo-panel-video" aria-selected="true">Guarda il video</button>
<button id="jo-tab-testo" type="button" role="tab" aria-controls="jo-panel-testo" aria-selected="false" tabindex="-1">Passo per passo, clic per clic</button>
</div>
<section id="jo-panel-video" role="tabpanel" aria-labelledby="jo-tab-video" tabindex="0">
<video id="jo-video" controls playsinline preload="none" aria-label="Video della lezione con Jo"></video>
<p id="jo-status" role="status" aria-live="polite"></p>
<div class="actions"><button id="jo-resume" class="btn btn-outline" type="button" hidden>Riprendi l’ultima lezione</button><button id="jo-retry" class="btn btn-outline" type="button" hidden>Riprova il video</button></div>
<p class="jo-view-hint">Vuoi leggere le istruzioni? Apri la scheda «Passo per passo, clic per clic» qui accanto.</p>
</section>
<section id="jo-panel-testo" role="tabpanel" aria-labelledby="jo-tab-testo" tabindex="0" hidden>
<div class="jo-written-scroll" tabindex="0" aria-label="Spiegazione scritta della lezione">
<details class="jo-context"><summary>Prima di seguire i clic</summary><p>Apri SchedinaNotifica con il tuo account. Controlla il nome della struttura in alto e leggi l’obiettivo della lezione. I comandi disponibili dipendono dal tuo ruolo e dai moduli abilitati: se un comando manca, verifica l’accesso con chi amministra la struttura.</p><p>Segui una spiegazione alla volta. Prima di salvare, eliminare o inviare, rileggi i dati e la conferma richiesta: il video illustra un esempio, mentre il clic nel tuo gestionale agisce sulla tua pratica.</p></details>
<h3 class="jo-written-title">La lezione, passo per passo</h3><p>Leggi la spiegazione completa. «Rivedi questo passaggio» porta il video al punto corrispondente; premi Riproduci per ascoltare Jo.</p><ol id="jo-steps" class="jo-steps"></ol>
<details class="jo-context"><summary>Come controllare il risultato</summary><p>Confronta ciò che appare nel tuo account con il risultato descritto da Jo. Se il programma mostra un errore, leggi il messaggio prima di ripetere il comando. Cerca quelle parole nel manuale; se il dubbio rimane, apri Aiuto o Supporto dal gestionale e descrivi il passaggio e il messaggio visualizzato.</p></details>
</div></section>
<nav class="actions" aria-label="Percorso delle lezioni"><button id="jo-prev" class="btn btn-outline" type="button">← Lezione precedente</button><button id="jo-next" class="btn btn-secondary" type="button">Lezione successiva →</button></nav>
</article></div>
<noscript><style>.jo-layout,.jo-tools{display:none!important}</style><p>Il manuale completo è consultabile anche senza JavaScript: apri un capitolo per leggere tutti i passaggi e guardare il video.</p>__FALLBACK__</noscript>
</section></main>
<script id="jo-course" type="application/json">__DATA__</script>
<script src="/site-assets/jo-search.js" defer></script><script src="/site-assets/manuali-jo.js" defer></script>
'''
(root / 'web/manuali.html').write_text(head+main.replace('__FALLBACK__', fallback).replace('__DATA__', payload)+footer)
for name in ('jo-search.js',):
    (root / 'public/site-assets' / name).write_bytes((root / 'web/assets' / name).read_bytes())
print(f'Importate {len(lessons)} lezioni, {sum(len(c["steps"]) for c in lessons)} spiegazioni, {len(set(c["module"] for c in lessons))} sezioni.')
