/* Solo consultazione del corso: nessun accesso al gestionale o invio di dati. */
(() => {
  'use strict';
  const data = JSON.parse(document.getElementById('jo-course').textContent).lessons;
  const get = id => document.getElementById('jo-' + id);
  const video = get('video'), query = get('query'), section = get('section');
  const tabs = ['video', 'testo'];
  function switchTab(name, focus = false) {
    if (name !== 'video') video.pause();
    for (const tab of tabs) {
      const active = tab === name, button = get('tab-' + tab);
      button.setAttribute('aria-selected', String(active));
      button.tabIndex = active ? 0 : -1;
      get('panel-' + tab).hidden = !active;
    }
    if (focus) get('tab-' + name).focus();
  }
  for (const [index, name] of tabs.entries()) {
    const button = get('tab-' + name);
    button.addEventListener('click', () => switchTab(name));
    button.addEventListener('keydown', event => {
      let next;
      if (event.key === 'ArrowRight' || event.key === 'ArrowLeft') next = tabs[1 - index];
      if (event.key === 'Home') next = tabs[0];
      if (event.key === 'End') next = tabs[1];
      if (next) { event.preventDefault(); switchTab(next, true); }
    });
  }
  const indexes = data.map(JoSearch.indexLesson), key = 'schedinanotifica-manuale-jo';
  let current, saved, lastSave = 0, pendingTime = 0;
  try { saved = JSON.parse(localStorage.getItem(key) || 'null'); } catch {}
  function el(tag, text, cls) {
    const node = document.createElement(tag);
    if (text !== undefined) node.textContent = text;
    if (cls) node.className = cls;
    return node;
  }
  function stamp(seconds) {
    const value = Math.floor(seconds);
    return Math.floor(value / 60) + ':' + String(value % 60).padStart(2, '0');
  }
  for (const module of new Set(data.map(c => c.module))) {
    const option = el('option', module); option.value = module; section.append(option);
  }
  function draw() {
    const results = JoSearch.search(indexes, query.value, section.value);
    const fragment = document.createDocumentFragment();
    let group;
    for (const lesson of results) {
      if (!query.value.trim() && group !== lesson.module) {
        group = lesson.module; fragment.append(el('h3', group));
      }
      const button = el('button', lesson.id + ' · ' + lesson.title, 'jo-chapter');
      button.type = 'button'; button.setAttribute('aria-controls', 'jo-viewer');
      if (lesson.id === current?.id) button.setAttribute('aria-current', 'true');
      button.append(el('small', lesson.module));
      button.addEventListener('click', () => choose(lesson, 0, true)); fragment.append(button);
    }
    get('list').replaceChildren(fragment);
    get('results').textContent = results.length ? results.length + ' lezioni trovate' : 'Nessuna lezione trovata. Prova altre parole o scegli Tutte le sezioni.';
  }
  function save() {
    if (!current) return;
    try { localStorage.setItem(key, JSON.stringify({id: current.id, time: video.currentTime})); } catch {}
  }
  function seek(seconds) {
    pendingTime = seconds;
    if (video.readyState >= 1) {
      video.currentTime = Math.min(seconds, Math.max(0, video.duration - .1));
      pendingTime = 0;
    } else { video.preload = 'metadata'; video.load(); }
  }
  function choose(lesson, time = 0, focus = false, updateURL = true) {
    video.pause();
    current = lesson; pendingTime = time;
    get('title').textContent = lesson.id + ' · ' + lesson.title;
    get('module').textContent = lesson.module; get('goal').textContent = lesson.goal;
    get('status').textContent = 'Premi Riproduci per seguire Jo. Per leggere i passaggi, scegli la scheda qui accanto.';
    get('retry').hidden = true;
    video.preload = 'none'; video.src = lesson.url; video.load();
    const steps = lesson.steps.map((step, index) => {
      const li = el('li'); li.append(el('h4', step.title), el('p', step.text));
      const button = el('button', 'Rivedi questo passaggio · ' + stamp(step.start), 'text-link');
      button.type = 'button'; button.setAttribute('aria-label', 'Passaggio ' + (index + 1) + ': ' + step.title + ', minuto ' + stamp(step.start));
      button.addEventListener('click', () => {
        switchTab('video'); video.pause(); seek(step.start);
        get('status').textContent = 'Passaggio ' + (index + 1) + ': ' + step.title + '. Premi Riproduci per ascoltare Jo.';
        video.scrollIntoView({block: 'center'}); video.focus({preventScroll: true});
      });
      li.append(button); return li;
    });
    get('steps').replaceChildren(...steps);
    document.querySelector('.jo-written-scroll').scrollTop = 0;
    const position = data.indexOf(lesson);
    get('prev').disabled = position === 0; get('next').disabled = position === data.length - 1;
    if (updateURL) {
      const url = new URL(location.href); url.searchParams.set('lezione', lesson.id);
      history.replaceState(null, '', url.pathname + url.search + url.hash);
    }
    draw();
    if (time > 0) seek(time);
    if (focus) { get('title').focus({preventScroll: true}); get('viewer').scrollIntoView({block: 'start'}); }
  }
  video.addEventListener('loadedmetadata', () => { if (pendingTime > 0) seek(pendingTime); });
  video.addEventListener('error', () => {
    get('status').textContent = 'Il video non è raggiungibile in questo momento. Le istruzioni restano disponibili nella scheda «Passo per passo, clic per clic»; puoi riprovare la riproduzione.';
    get('retry').hidden = false;
  });
  get('retry').addEventListener('click', () => { get('retry').hidden = true; video.load(); video.play().catch(() => {}); });
  video.addEventListener('timeupdate', () => { if (Date.now() - lastSave > 3000) { lastSave = Date.now(); save(); } });
  video.addEventListener('pause', save); window.addEventListener('pagehide', save);
  const resumable = saved && data.find(c => c.id === saved.id) && Number.isFinite(saved.time) && saved.time >= 0;
  get('resume').hidden = !resumable;
  get('resume').addEventListener('click', () => { if (resumable) choose(data.find(c => c.id === saved.id), saved.time, true); });
  get('prev').addEventListener('click', () => choose(data[data.indexOf(current) - 1], 0, true));
  get('next').addEventListener('click', () => choose(data[data.indexOf(current) + 1], 0, true));
  query.addEventListener('input', draw); section.addEventListener('change', draw);
  get('reset').addEventListener('click', () => { query.value = ''; section.value = ''; draw(); query.focus(); });
  window.addEventListener('popstate', () => choose(data.find(c => c.id === new URLSearchParams(location.search).get('lezione')) || data[0], 0, false, false));
  choose(data.find(c => c.id === new URLSearchParams(location.search).get('lezione')) || data[0]);
})();
