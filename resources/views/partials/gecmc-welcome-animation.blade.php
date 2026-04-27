{{-- Démo GECMC : thème clair, contenu aligné sur l’app (lun.–sam., KPI, calendrier, formateur, contraintes) --}}
<style>
  .gecmc-root {
    --accent: #31acc1;
    --accent-dim: #2299ad;
    --accent-soft: rgba(49, 172, 193, 0.14);
    --accent-border: rgba(49, 172, 193, 0.45);
    --surface: #ffffff;
    --surface-2: #f8fafc;
    --surface-muted: #f1f5f9;
    --border: #e2e8f0;
    --border-strong: #cbd5e1;
    --text: #0f172a;
    --text-dim: #64748b;
    --purple: #7c3aed;
    --purple-soft: rgba(124, 58, 237, 0.1);
    --purple-border: rgba(124, 58, 237, 0.35);
    --green: #16a34a;
    --green-soft: rgba(22, 163, 74, 0.1);
    --green-border: rgba(22, 163, 74, 0.35);
    --red: #dc2626;
    --red-soft: rgba(220, 38, 38, 0.1);
    --red-border: rgba(220, 38, 38, 0.45);
    background: var(--surface);
    border-radius: 16px;
    border: 1px solid var(--border);
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.06), 0 12px 40px rgba(15, 23, 42, 0.06);
    overflow: hidden;
    font-family: 'Inter', system-ui, sans-serif;
    min-height: 520px;
    position: relative;
    color: var(--text);
    transition: all 0.3s ease;
  }

  [data-bs-theme="dark"] .gecmc-root {
    --accent: #31acc1;
    --accent-dim: #49c5d8;
    --accent-soft: rgba(49, 172, 193, 0.2);
    --accent-border: rgba(49, 172, 193, 0.5);
    --surface: #151515;
    --surface-2: #1e1e1e;
    --surface-muted: #2a2a2a;
    --border: rgba(255, 255, 255, 0.08);
    --border-strong: rgba(255, 255, 255, 0.15);
    --text: #f8fafc;
    --text-dim: #94a3b8;
    --purple: #a78bfa;
    --purple-soft: rgba(167, 139, 250, 0.15);
    --purple-border: rgba(167, 139, 250, 0.45);
    --green: #4ade80;
    --green-soft: rgba(74, 222, 128, 0.15);
    --green-border: rgba(74, 222, 128, 0.45);
    --red: #f87171;
    --red-soft: rgba(248, 113, 113, 0.15);
    --red-border: rgba(248, 113, 113, 0.45);
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.3), 0 12px 40px rgba(0, 0, 0, 0.5);
  }
  .gecmc-root, .gecmc-root * { box-sizing: border-box; }
  .gecmc-root .topbar {
    display: flex; align-items: center; gap: 10px;
    padding: 12px 20px;
    background: var(--surface-2);
    border-bottom: 1px solid var(--border);
  }
  .gecmc-root .topbar .logo {
    font-weight: 700; font-size: 15px; color: var(--accent-dim);
    letter-spacing: 0.04em;
  }
  .gecmc-root .topbar .logo span { color: var(--text-dim); font-weight: 500; font-size: 12px; margin-left: 6px; }
  .gecmc-root .topbar-right { margin-left: auto; display: flex; align-items: center; gap: 8px; }
  .gecmc-root .avatar {
    width: 28px; height: 28px; border-radius: 50%;
    background: var(--accent-soft); border: 1px solid var(--accent-border);
    display: flex; align-items: center; justify-content: center;
    font-size: 11px; color: var(--accent-dim); font-weight: 600;
  }
  .gecmc-root .badge {
    background: var(--accent-soft); border: 1px solid var(--accent-border);
    color: var(--accent-dim); font-size: 10px; font-weight: 600;
    padding: 2px 8px; border-radius: 20px; letter-spacing: 0.04em;
  }

  .gecmc-root .scene {
    position: absolute; inset: 53px 0 0 0;
    padding: 20px;
    opacity: 0; pointer-events: none;
    transition: opacity 0.5s ease;
    background: var(--surface);
  }
  .gecmc-root .scene.active { opacity: 1; pointer-events: all; }

  .gecmc-root .scene-title {
    font-size: 17px; font-weight: 600; color: var(--text);
    margin-bottom: 14px; line-height: 1.35;
  }

  .gecmc-root .glass-card {
    background: var(--surface-2);
    border: 1px solid var(--border);
    border-radius: 12px;
    padding: 14px 16px;
    transition: border-color 0.3s, box-shadow 0.3s;
  }
  .gecmc-root .glass-card.accent {
    border-color: var(--accent-border);
    box-shadow: 0 0 0 1px rgba(49, 172, 193, 0.08);
  }

  .gecmc-root .s1-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 10px; margin-bottom: 14px;
  }
  .gecmc-root .s1-stat { text-align: center; padding: 12px 8px; }
  .gecmc-root .s1-stat .n { font-size: 22px; font-weight: 700; color: var(--accent-dim); }
  .gecmc-root .s1-stat .l { font-size: 11px; color: var(--text-dim); margin-top: 2px; }
  .gecmc-root .s1-bottom { display: grid; grid-template-columns: 2fr 1fr; gap: 10px; }
  .gecmc-root .mini-cal { display: grid; grid-template-columns: repeat(6, 1fr); gap: 4px; margin-top: 8px; }
  .gecmc-root .cal-cell {
    height: 26px; border-radius: 6px;
    background: var(--surface-muted);
    display: flex; align-items: center; justify-content: center;
    font-size: 9px; font-weight: 600; color: var(--text-dim);
    border: 1px solid transparent;
    transition: all 0.3s;
  }
  .gecmc-root .cal-cell.filled {
    background: var(--accent-soft);
    border-color: var(--accent-border);
    color: var(--accent-dim);
  }
  .gecmc-root .cal-cell.today { background: var(--accent); color: #fff; font-weight: 700; }
  .gecmc-root .notif-list { display: flex; flex-direction: column; gap: 6px; margin-top: 8px; }
  .gecmc-root .notif-item {
    font-size: 11px; color: var(--text-dim);
    padding: 6px 8px;
    background: var(--surface);
    border: 1px solid var(--border);
    border-left: 3px solid var(--accent);
    border-radius: 0 8px 8px 0;
    opacity: 0;
    transform: translateX(-6px);
    transition: all 0.4s ease;
  }
  .gecmc-root .notif-item.show { opacity: 1; transform: translateX(0); }
  .gecmc-root .notif-item .nt { color: var(--text); font-weight: 600; }

  .gecmc-root .sched-header { display: grid; grid-template-columns: 52px repeat(6, 1fr); gap: 4px; margin-bottom: 4px; }
  .gecmc-root .sched-header div { font-size: 9px; font-weight: 700; color: var(--text-dim); text-align: center; text-transform: uppercase; letter-spacing: 0.06em; }
  .gecmc-root .sched-grid { display: grid; grid-template-columns: 52px repeat(6, 1fr); gap: 4px; }
  .gecmc-root .sched-time { font-size: 9px; color: var(--text-dim); display: flex; align-items: center; justify-content: flex-end; padding-right: 6px; font-weight: 600; }
  .gecmc-root .sched-cell {
    height: 36px; border-radius: 6px;
    background: var(--surface-muted);
    border: 1px solid transparent;
    transition: all 0.35s ease;
  }
  .gecmc-root .sched-cell.occupied {
    background: var(--accent-soft);
    border-color: var(--accent-border);
    display: flex; flex-direction: column; align-items: center; justify-content: center;
    font-size: 8px; font-weight: 700; color: var(--accent-dim);
    line-height: normal;
    opacity: 0;
    text-align: center;
    gap: 0; padding: 0;
  }
  .gecmc-root .sched-cell.occ2 {
    background: var(--purple-soft);
    border-color: var(--purple-border);
    color: var(--purple);
  }
  .gecmc-root .sched-cell.occ3 {
    background: var(--green-soft);
    border-color: var(--green-border);
    color: var(--green);
  }
  .gecmc-root .sched-cell.conflict {
    background: var(--red-soft);
    border-color: var(--red-border);
    color: var(--red);
    animation: gecmc-pulse-red 1s ease infinite;
  }
  @keyframes gecmc-pulse-red { 0%,100%{border-color:rgba(220,38,38,0.45)} 50%{border-color:rgba(220,38,38,0.85)} }
  .gecmc-root .sched-cell.show { opacity: 1; }

  .gecmc-root .form-header { display: flex; align-items: center; gap: 12px; margin-bottom: 0; }
  .gecmc-root .form-avatar {
    width: 44px; height: 44px; border-radius: 50%;
    background: var(--accent-soft); border: 2px solid var(--accent-border);
    display: flex; align-items: center; justify-content: center;
    font-size: 14px; color: var(--accent-dim); font-weight: 700;
  }
  .gecmc-root .form-info .name { font-size: 15px; font-weight: 600; color: var(--text); }
  .gecmc-root .form-info .role { font-size: 11px; color: var(--text-dim); }
  .gecmc-root .form-sessions { display: flex; flex-direction: column; gap: 6px; }
  .gecmc-root .session-card {
    display: flex; align-items: center; gap: 10px;
    padding: 10px 12px;
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 8px;
    opacity: 0; transform: translateY(8px);
    transition: all 0.35s ease;
  }
  .gecmc-root .session-card.show { opacity: 1; transform: translateY(0); }
  .gecmc-root .sess-dot { width: 8px; height: 8px; border-radius: 50%; background: var(--accent); flex-shrink: 0; }
  .gecmc-root .sess-dot.v { background: var(--purple); }
  .gecmc-root .sess-dot.g { background: var(--green); }
  .gecmc-root .sess-info { flex: 1; min-width: 0; }
  .gecmc-root .sess-info .sname { font-size: 12px; font-weight: 600; color: var(--text); }
  .gecmc-root .sess-info .stime { font-size: 10px; color: var(--text-dim); }
  .gecmc-root .sess-room {
    font-size: 10px; font-weight: 600;
    background: var(--surface-muted);
    border: 1px solid var(--border);
    padding: 2px 8px; border-radius: 6px; color: var(--text-dim);
    flex-shrink: 0;
  }
  .gecmc-root .volh-bar { height: 4px; border-radius: 2px; background: var(--border); margin-top: 10px; }
  .gecmc-root .volh-fill { height: 100%; border-radius: 2px; background: linear-gradient(90deg, var(--accent), var(--accent-dim)); width: 0%; transition: width 1s ease; }

  .gecmc-root .constraint-list { display: flex; flex-direction: column; gap: 8px; }
  .gecmc-root .c-item {
    display: flex; align-items: flex-start; gap: 10px; padding: 10px 12px;
    border-radius: 8px; border: 1px solid var(--border);
    background: var(--surface-2);
    opacity: 0; transform: translateY(6px);
    transition: all 0.4s ease;
  }
  .gecmc-root .c-item.show { opacity: 1; transform: translateY(0); }
  .gecmc-root .c-icon { width: 22px; height: 22px; border-radius: 6px; display: flex; align-items: center; justify-content: center; font-size: 11px; flex-shrink: 0; font-weight: 700; }
  .gecmc-root .c-ok { background: var(--green-soft); color: var(--green); }
  .gecmc-root .c-warn { background: var(--red-soft); color: var(--red); }
  .gecmc-root .c-info { background: var(--accent-soft); color: var(--accent-dim); }
  .gecmc-root .c-text .ct { font-size: 12px; font-weight: 600; color: var(--text); }
  .gecmc-root .c-text .cd { font-size: 10px; color: var(--text-dim); margin-top: 2px; line-height: 1.35; }
  .gecmc-root .resolve-btn {
    margin-top: 12px; width: 100%; padding: 9px;
    background: var(--accent-soft); border: 1px solid var(--accent-border);
    border-radius: 8px; color: var(--accent-dim); font-size: 12px; font-weight: 600;
    cursor: pointer; text-align: center;
    opacity: 0; transition: all 0.4s ease 1.2s;
    font-family: inherit;
  }
  .gecmc-root .resolve-btn.show { opacity: 1; }

  .gecmc-root .progress-bar {
    position: absolute; bottom: 0; left: 0; right: 0; height: 3px;
    background: var(--surface-muted);
  }
  .gecmc-root .progress-fill {
    height: 100%; background: var(--accent);
    border-radius: 0; width: 0%; transition: width linear;
  }

  .gecmc-root .nav-dots {
    position: absolute; bottom: 12px; left: 50%; transform: translateX(-50%);
    display: flex; gap: 6px;
  }
  .gecmc-root .dot {
    width: 6px; height: 6px; border-radius: 50%;
    background: var(--border-strong); transition: all 0.3s;
    cursor: pointer;
  }
  .gecmc-root .dot.active { background: var(--accent); width: 18px; border-radius: 3px; }

  .gecmc-root .step-pill {
    display: inline-flex; align-items: center; gap: 6px;
    background: var(--accent-soft); border: 1px solid var(--accent-border);
    border-radius: 20px; padding: 3px 10px 3px 8px;
    font-size: 10px; font-weight: 700; color: var(--accent-dim);
    margin-bottom: 10px; text-transform: uppercase; letter-spacing: 0.06em;
  }
  .gecmc-root .step-pill .step-dot { width: 5px; height: 5px; border-radius: 50%; background: var(--accent); }

  .gecmc-root .gecmc-muted-cap {
    font-size: 11px; font-weight: 700; color: var(--text-dim);
    text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 6px;
  }

  @media (max-width: 575.98px) {
    .gecmc-root .s1-grid { grid-template-columns: repeat(2, 1fr); }
    .gecmc-root .s1-bottom { grid-template-columns: 1fr; }
    .gecmc-root .sched-header,
    .gecmc-root .sched-grid { grid-template-columns: 44px repeat(6, minmax(0, 1fr)); }
  }
</style>

<div class="gecmc-root w-100" id="gecmc-welcome-demo">
  <h2 class="visually-hidden">Démo GECMC — gestion des emplois du temps OFPPT : indicateurs, calendrier, formateur et contraintes</h2>

  <div class="topbar">
    <div class="logo">GECMC <span>· gestion centralisée</span></div>
    <div class="topbar-right">
      <div class="badge">Complexe CMC · OFPPT</div>
      <div class="avatar">SI</div>
    </div>
  </div>

  <div class="scene active" id="gecmc-demo-s1">
    <div class="step-pill"><span class="step-dot"></span>Tableau de bord</div>
    <div class="scene-title">Indicateurs — semaine en cours (lun.–sam.)</div>
    <div class="s1-grid">
      <div class="glass-card s1-stat"><div class="n" id="gecmc-s1n1">0</div><div class="l">Groupes</div></div>
      <div class="glass-card s1-stat"><div class="n" id="gecmc-s1n2">0</div><div class="l">Formateurs</div></div>
      <div class="glass-card s1-stat"><div class="n" id="gecmc-s1n3">0</div><div class="l">Salles</div></div>
      <div class="glass-card s1-stat accent"><div class="n" id="gecmc-s1n4">0</div><div class="l">Séances / semaine</div></div>
    </div>
    <div class="s1-bottom">
      <div class="glass-card">
        <div class="gecmc-muted-cap">Charge planifiée (aperçu 6 jours)</div>
        <div class="mini-cal" id="gecmc-minical"></div>
      </div>
      <div class="glass-card" style="display:flex;flex-direction:column">
        <div class="gecmc-muted-cap" style="margin-bottom:4px">Alertes métier</div>
        <div class="notif-list" id="gecmc-notiflist"></div>
      </div>
    </div>
  </div>

  <div class="scene" id="gecmc-demo-s2">
    <div class="step-pill"><span class="step-dot"></span>Calendrier</div>
    <div class="scene-title">Planning hebdo — groupe &amp; salle (admin)</div>
    <div class="glass-card">
      <div class="sched-header">
        <div></div>
        <div>Lun</div><div>Mar</div><div>Mer</div><div>Jeu</div><div>Ven</div><div>Sam</div>
      </div>
      <div class="sched-grid" id="gecmc-schedgrid"></div>
    </div>
    <div style="display:flex;gap:8px;margin-top:10px;flex-wrap:wrap">
      <div style="font-size:10px;color:var(--text-dim);display:flex;align-items:center;gap:4px"><span style="width:8px;height:8px;border-radius:2px;background:var(--accent-soft);border:1px solid var(--accent-border);display:inline-block"></span> Module principal</div>
      <div style="font-size:10px;color:var(--text-dim);display:flex;align-items:center;gap:4px"><span style="width:8px;height:8px;border-radius:2px;background:var(--purple-soft);border:1px solid var(--purple-border);display:inline-block"></span> Transversal</div>
      <div style="font-size:10px;color:var(--text-dim);display:flex;align-items:center;gap:4px"><span style="width:8px;height:8px;border-radius:2px;background:var(--green-soft);border:1px solid var(--green-border);display:inline-block"></span> Langue / comm.</div>
      <div style="font-size:10px;color:var(--text-dim);display:flex;align-items:center;gap:4px"><span style="width:8px;height:8px;border-radius:2px;background:var(--red-soft);border:1px solid var(--red-border);display:inline-block"></span> Salle occupée</div>
    </div>
  </div>

  <div class="scene" id="gecmc-demo-s3">
    <div class="step-pill"><span class="step-dot"></span>Espace formateur</div>
    <div class="scene-title">Mes séances — volume horaire OFPPT</div>
    <div class="glass-card" style="margin-bottom:12px">
      <div class="form-header">
        <div class="form-avatar">AB</div>
        <div class="form-info">
          <div class="name">Formateur référent</div>
          <div class="role">TS — Développement digital (exemple)</div>
        </div>
        <div style="margin-left:auto;text-align:right;min-width:7rem">
          <div style="font-size:11px;color:var(--text-dim)">Charge (2,5 h / séance)</div>
          <div style="font-size:13px;font-weight:700;color:var(--accent-dim)" id="gecmc-volh-label">0 h / 18 h</div>
          <div class="volh-bar"><div class="volh-fill" id="gecmc-volh-fill"></div></div>
        </div>
      </div>
    </div>
    <div class="form-sessions" id="gecmc-form-sessions"></div>
  </div>

  <div class="scene" id="gecmc-demo-s4">
    <div class="step-pill"><span class="step-dot"></span>Contraintes &amp; export</div>
    <div class="scene-title">Contrôles avant publication / PDF</div>
    <div class="constraint-list" id="gecmc-clist"></div>
    <button type="button" class="resolve-btn" id="gecmc-resolve-btn">Corriger le conflit de salle (démo)</button>
  </div>

  <div class="nav-dots" id="gecmc-demo-navdots">
    <div class="dot active" data-i="0"></div>
    <div class="dot" data-i="1"></div>
    <div class="dot" data-i="2"></div>
    <div class="dot" data-i="3"></div>
  </div>
  <div class="progress-bar"><div class="progress-fill" id="gecmc-progress-fill"></div></div>
</div>

@push('scripts')
<script>
(function () {
  const root = document.getElementById('gecmc-welcome-demo');
  if (!root || window.__gecmcWelcomeAnimStarted) return;
  window.__gecmcWelcomeAnimStarted = true;

  const SCENE_DURATION = 5000;
  const scenes = ['gecmc-demo-s1', 'gecmc-demo-s2', 'gecmc-demo-s3', 'gecmc-demo-s4'];
  let current = 0;
  let timer = null;
  let progressTimer = null;

  function goTo(idx) {
    document.getElementById(scenes[current]).classList.remove('active');
    root.querySelectorAll('#gecmc-demo-navdots .dot')[current].classList.remove('active');
    current = idx;
    document.getElementById(scenes[current]).classList.add('active');
    root.querySelectorAll('#gecmc-demo-navdots .dot')[current].classList.add('active');
    runSceneAnim(current);
    startProgress();
  }

  root.querySelectorAll('#gecmc-demo-navdots .dot').forEach(function (d) {
    d.addEventListener('click', function () {
      clearTimeout(timer);
      clearInterval(progressTimer);
      goTo(parseInt(d.dataset.i, 10));
    });
  });

  function startProgress() {
    const fill = document.getElementById('gecmc-progress-fill');
    fill.style.transition = 'none';
    fill.style.width = '0%';
    setTimeout(function () {
      fill.style.transition = 'width ' + SCENE_DURATION + 'ms linear';
      fill.style.width = '100%';
    }, 20);
    clearTimeout(timer);
    timer = setTimeout(function () {
      goTo((current + 1) % scenes.length);
    }, SCENE_DURATION);
  }

  function animateCount(el, target, dur) {
    const start = performance.now();
    function step(now) {
      const t = Math.min((now - start) / dur, 1);
      el.textContent = String(Math.round(t * target));
      if (t < 1) requestAnimationFrame(step);
    }
    requestAnimationFrame(step);
  }

  function runSceneAnim(idx) {
    if (idx === 0) animS1();
    if (idx === 1) animS2();
    if (idx === 2) animS3();
    if (idx === 3) animS4();
  }

  function animS1() {
    animateCount(document.getElementById('gecmc-s1n1'), 14, 600);
    animateCount(document.getElementById('gecmc-s1n2'), 32, 700);
    animateCount(document.getElementById('gecmc-s1n3'), 12, 550);
    animateCount(document.getElementById('gecmc-s1n4'), 118, 800);

    const cal = document.getElementById('gecmc-minical');
    cal.innerHTML = '';
    const labels = ['L','M','M','J','V','S'];
    labels.forEach(function (L) {
      const h = document.createElement('div');
      h.className = 'cal-cell filled';
      h.textContent = L;
      h.style.fontWeight = '700';
      cal.appendChild(h);
    });
    const pattern = [1,1,0,1,1,0, 1,0,1,1,0,1, 0,1,1,0,1,1, 1,'today',1,0,1,0];
    pattern.forEach(function (v, i) {
      const d = document.createElement('div');
      d.className = 'cal-cell' + (v === 'today' ? ' today' : v === 1 ? ' filled' : '');
      d.textContent = v === 'today' ? '●' : '';
      cal.appendChild(d);
    });

    const notifs = [
      { t: 'Salle déjà occupée', d: 'Vérification avant enregistrement (créneau Jeu. matin)' },
      { t: 'Export PDF prêt', d: 'Emploi du temps — filière / semaine sélectionnée' },
      { t: 'Groupe sous-doté', d: 'Moins de 4 séances un jour ouvré — à compléter' }
    ];
    const nl = document.getElementById('gecmc-notiflist');
    nl.innerHTML = '';
    notifs.forEach(function (n, i) {
      const el = document.createElement('div');
      el.className = 'notif-item';
      el.innerHTML = '<span class="nt">' + n.t + '</span> — ' + n.d;
      nl.appendChild(el);
      setTimeout(function () { el.classList.add('show'); }, 200 + i * 180);
    });
  }

  function animS2() {
    const times = ['08h00','09h30','11h00','13h00','14h30'];
    const data = [
      ['TSR','MATH','','TSR','','MATH'],
      ['','MATH','LANG','','TSR',''],
      ['TSR','','MATH','LANG','',''],
      ['LANG','TSR','','','MATH',''],
      ['','LANG','TSR','','','']
    ];
    const types = { TSR: 'occupied', MATH: 'occupied occ2', LANG: 'occupied occ3' };
    const conflict = [2, 3];
    const grid = document.getElementById('gecmc-schedgrid');
    grid.innerHTML = '';
    times.forEach(function (t, row) {
      const te = document.createElement('div');
      te.className = 'sched-time';
      te.textContent = t;
      grid.appendChild(te);
      for (let col = 0; col < 6; col++) {
        const val = data[row][col];
        const cell = document.createElement('div');
        if (val) {
          const isConflict = row === conflict[0] && col === conflict[1];
          cell.className = 'sched-cell ' + (isConflict ? 'conflict' : types[val]);
          if (isConflict) {
            cell.innerHTML = '<span style="font-size:10px;line-height:1;margin:0;display:block">⚠</span><span style="font-size:6.5px;line-height:1;margin:0;display:block">salle</span>';
          } else {
            cell.textContent = val;
          }
          const delay = 100 + (row * 6 + col) * 45;
          setTimeout(function () { cell.classList.add('show'); }, delay);
        } else {
          cell.className = 'sched-cell';
        }
        grid.appendChild(cell);
      }
    });
  }

  function animS3() {
    const volh = document.getElementById('gecmc-volh-fill');
    const vlabel = document.getElementById('gecmc-volh-label');
    volh.style.width = '0%';
    let pct = 0;
    const target = 72;
    const interval = setInterval(function () {
      pct = Math.min(pct + 2, target);
      volh.style.width = pct + '%';
      vlabel.textContent = Math.round(pct / 100 * 18) + ' h / 18 h';
      if (pct >= target) clearInterval(interval);
    }, 20);

    const sessions = [
      { dot: '', name: 'Technologies Web (TSR)', time: 'Lun. 08h00 – 09h30', room: 'Salle B4' },
      { dot: '', name: 'Atelier base de données', time: 'Mar. 11h00 – 12h30', room: 'Labo 1' },
      { dot: 'v', name: 'Anglais technique', time: 'Mer. 14h30 – 16h00', room: 'Salle A2' },
      { dot: 'g', name: 'Entrepreneuriat', time: 'Jeu. 08h00 – 09h30', room: 'Amphi' }
    ];
    const fs = document.getElementById('gecmc-form-sessions');
    fs.innerHTML = '';
    sessions.forEach(function (s, i) {
      const el = document.createElement('div');
      el.className = 'session-card';
      el.innerHTML = '<div class="sess-dot ' + s.dot + '"></div><div class="sess-info"><div class="sname">' + s.name + '</div><div class="stime">' + s.time + '</div></div><div class="sess-room">' + s.room + '</div>';
      fs.appendChild(el);
      setTimeout(function () { el.classList.add('show'); }, 150 + i * 130);
    });
  }

  function animS4() {
    const constraints = [
      { type: 'c-ok', icon: '✓', title: 'Grille lun.–sam. respectée', desc: '4 créneaux / jour / salle, cohérent avec le calendrier admin.' },
      { type: 'c-ok', icon: '✓', title: 'Volume horaire formateur', desc: 'Plafond hebdomadaire OFPPT pris en compte dans le tableau de bord.' },
      { type: 'c-warn', icon: '!', title: 'Conflit de salle', desc: 'Deux groupes sur la même salle au même créneau — bloquer ou replanifier.' },
      { type: 'c-info', icon: 'i', title: 'Export PDF', desc: 'Filtres filière, groupe et semaine alignés sur la vue calendrier.' },
      { type: 'c-warn', icon: '!', title: 'Saturation salle', desc: 'Salle au-delà de 80 % sur la semaine — vue dans le tableau de bord.' }
    ];
    const cl = document.getElementById('gecmc-clist');
    cl.innerHTML = '';
    constraints.forEach(function (c, i) {
      const el = document.createElement('div');
      el.className = 'c-item';
      el.innerHTML = '<div class="c-icon ' + c.type + '">' + c.icon + '</div><div class="c-text"><div class="ct">' + c.title + '</div><div class="cd">' + c.desc + '</div></div>';
      cl.appendChild(el);
      setTimeout(function () { el.classList.add('show'); }, 100 + i * 130);
    });
    const btn = document.getElementById('gecmc-resolve-btn');
    btn.classList.remove('show');
    btn.textContent = 'Corriger le conflit de salle (démo)';
    btn.style.background = '';
    btn.style.borderColor = '';
    btn.style.color = '';
    btn.style.cursor = 'pointer';
    btn.onclick = null;
    setTimeout(function () { btn.classList.add('show'); }, 50);
    btn.onclick = function () {
      btn.textContent = '✓ Conflit levé — planning mis à jour (démo)';
      btn.style.background = 'var(--green-soft)';
      btn.style.borderColor = 'var(--green-border)';
      btn.style.color = 'var(--green)';
      btn.style.cursor = 'default';
    };
  }

  runSceneAnim(0);
  startProgress();
})();
</script>
@endpush
