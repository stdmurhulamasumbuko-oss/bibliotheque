<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>BiblioManager — Gestion de Bibliothèque</title>
  <style>
    :root {
      --primary: #1e3a5f;
      --primary-light: #2d5a9e;
      --accent: #e8a020;
      --danger: #dc3545;
      --success: #28a745;
      --warning: #ffc107;
      --bg: #f0f4f8;
      --surface: #ffffff;
      --surface2: #f7f9fc;
      --border: #dde3eb;
      --text: #1a2332;
      --text2: #5a6a7e;
      --shadow: 0 2px 12px rgba(30, 58, 95, 0.10);
      --radius: 10px;
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0
    }

    body {
      font-family: 'Segoe UI', system-ui, sans-serif;
      background: var(--bg);
      color: var(--text);
      min-height: 100vh
    }

    nav {
      background: var(--primary);
      color: #fff;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 2rem;
      height: 60px;
      position: sticky;
      top: 0;
      z-index: 100;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.18)
    }

    .nav-brand {
      display: flex;
      align-items: center;
      gap: .6rem;
      font-size: 1.25rem;
      font-weight: 700
    }

    .nav-stats {
      display: flex;
      gap: 1.2rem;
      font-size: .83rem
    }

    .nav-stat {
      background: rgba(255, 255, 255, 0.13);
      border-radius: 6px;
      padding: .2rem .75rem;
      display: flex;
      gap: .35rem;
      align-items: center
    }

    .nav-stat span.val {
      font-weight: 700;
      color: var(--accent)
    }

    main {
      max-width: 1220px;
      margin: 0 auto;
      padding: 2rem 1.5rem
    }

    .btn {
      display: inline-flex;
      align-items: center;
      gap: .4rem;
      padding: .55rem 1.2rem;
      border: none;
      border-radius: 8px;
      font-size: .9rem;
      font-weight: 600;
      cursor: pointer;
      transition: .18s
    }

    .btn-primary {
      background: var(--primary-light);
      color: #fff
    }

    .btn-primary:hover {
      background: var(--primary)
    }

    .btn-success {
      background: var(--success);
      color: #fff
    }

    .btn-success:hover {
      filter: brightness(.9)
    }

    .btn-danger {
      background: var(--danger);
      color: #fff
    }

    .btn-danger:hover {
      filter: brightness(.9)
    }

    .btn-ghost {
      background: transparent;
      color: var(--primary-light);
      border: 1.5px solid var(--primary-light)
    }

    .btn-ghost:hover {
      background: var(--primary-light);
      color: #fff
    }

    .btn-sm {
      padding: .32rem .8rem;
      font-size: .78rem
    }

    .dashboard {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
      gap: 1rem;
      margin-bottom: 1.5rem
    }

    .stat-card {
      background: var(--surface);
      border-radius: var(--radius);
      padding: 1.1rem 1.4rem;
      box-shadow: var(--shadow);
      border-left: 4px solid var(--primary-light)
    }

    .stat-card.acc {
      border-left-color: var(--accent)
    }

    .stat-card.suc {
      border-left-color: var(--success)
    }

    .stat-card.war {
      border-left-color: var(--warning)
    }

    .stat-card.prem {
      border-left-color: #9b59b6
    }

    .stat-card .lbl {
      font-size: .74rem;
      font-weight: 700;
      color: var(--text2);
      text-transform: uppercase;
      letter-spacing: .05em
    }

    .stat-card .val {
      font-size: 1.9rem;
      font-weight: 900;
      color: var(--primary)
    }

    .stat-card .sub {
      font-size: .75rem;
      color: var(--text2)
    }

    .actions-bar {
      display: flex;
      gap: .85rem;
      flex-wrap: wrap;
      align-items: center;
      margin-bottom: 1.3rem
    }

    .filters {
      background: var(--surface);
      border-radius: var(--radius);
      box-shadow: var(--shadow);
      padding: 1.1rem 1.4rem;
      margin-bottom: 1.4rem;
      display: flex;
      flex-wrap: wrap;
      gap: .9rem;
      align-items: flex-end
    }

    .fg {
      display: flex;
      flex-direction: column;
      gap: .32rem;
      min-width: 150px;
      flex: 1
    }

    .fg label {
      font-size: .75rem;
      font-weight: 700;
      color: var(--text2);
      text-transform: uppercase;
      letter-spacing: .04em
    }

    .fg input,
    .fg select {
      border: 1.5px solid var(--border);
      border-radius: 7px;
      padding: .42rem .72rem;
      font-size: .88rem;
      color: var(--text);
      background: var(--surface2);
      transition: .15s
    }

    .fg input:focus,
    .fg select:focus {
      outline: none;
      border-color: var(--primary-light)
    }

    .table-wrap {
      background: var(--surface);
      border-radius: var(--radius);
      box-shadow: var(--shadow);
      overflow: hidden
    }

    .table-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: .9rem 1.4rem;
      border-bottom: 1px solid var(--border)
    }

    .table-header h2 {
      font-size: .97rem;
      font-weight: 700;
      color: var(--primary)
    }

    .tc {
      font-size: .8rem;
      color: var(--text2)
    }

    table {
      width: 100%;
      border-collapse: collapse
    }

    thead tr {
      background: var(--surface2)
    }

    th {
      padding: .72rem 1rem;
      text-align: left;
      font-size: .76rem;
      font-weight: 700;
      color: var(--text2);
      text-transform: uppercase;
      letter-spacing: .05em;
      border-bottom: 1.5px solid var(--border);
      cursor: pointer;
      white-space: nowrap;
      user-select: none
    }

    th:hover {
      color: var(--primary-light)
    }

    td {
      padding: .78rem 1rem;
      font-size: .88rem;
      border-bottom: 1px solid var(--border);
      vertical-align: middle
    }

    tbody tr:last-child td {
      border-bottom: none
    }

    tbody tr:hover {
      background: rgba(30, 58, 95, 0.03)
    }

    .badge {
      display: inline-flex;
      align-items: center;
      gap: .25rem;
      padding: .18rem .65rem;
      border-radius: 20px;
      font-size: .74rem;
      font-weight: 700
    }

    .bd {
      background: #d4edda;
      color: #155724
    }

    .bb {
      background: #fff3cd;
      color: #856404
    }

    .bp {
      background: #e8d5f5;
      color: #5a1a8a
    }

    .bg {
      background: #dce8fa;
      color: #1a4a8a;
      font-size: .68rem;
      padding: .12rem .5rem
    }

    .row-acts {
      display: flex;
      gap: .4rem;
      flex-wrap: wrap
    }

    .cover {
      width: 40px;
      height: 53px;
      border-radius: 4px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #fff;
      font-weight: 900;
      font-size: .85rem;
      box-shadow: 0 2px 6px rgba(0, 0, 0, .2)
    }

    .pagination {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: .9rem 1.4rem;
      border-top: 1px solid var(--border);
      font-size: .83rem;
      color: var(--text2)
    }

    .pbs {
      display: flex;
      gap: .35rem
    }

    .pb {
      padding: .28rem .62rem;
      border: 1.5px solid var(--border);
      border-radius: 6px;
      background: var(--surface2);
      cursor: pointer;
      font-size: .8rem;
      transition: .15s
    }

    .pb:hover,
    .pb.act {
      background: var(--primary-light);
      color: #fff;
      border-color: var(--primary-light)
    }

    .modal-bg {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(10, 20, 40, 0.55);
      z-index: 500;
      align-items: center;
      justify-content: center
    }

    .modal-bg.open {
      display: flex
    }

    .modal {
      background: var(--surface);
      border-radius: 14px;
      padding: 2rem;
      width: 100%;
      max-width: 540px;
      box-shadow: 0 8px 40px rgba(0, 0, 0, .22);
      position: relative;
      max-height: 92vh;
      overflow-y: auto
    }

    .modal h3 {
      font-size: 1.05rem;
      font-weight: 700;
      color: var(--primary);
      margin-bottom: 1.4rem
    }

    .mclose {
      position: absolute;
      top: .85rem;
      right: .85rem;
      background: none;
      border: none;
      font-size: 1.3rem;
      cursor: pointer;
      color: var(--text2)
    }

    .fgrid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: .9rem
    }

    .fgroup {
      display: flex;
      flex-direction: column;
      gap: .35rem
    }

    .fgroup.full {
      grid-column: 1/-1
    }

    .fgroup label {
      font-size: .78rem;
      font-weight: 700;
      color: var(--text2)
    }

    .fgroup input,
    .fgroup select,
    .fgroup textarea {
      border: 1.5px solid var(--border);
      border-radius: 7px;
      padding: .48rem .72rem;
      font-size: .88rem;
      color: var(--text);
      background: var(--surface2);
      font-family: inherit;
      transition: .15s
    }

    .fgroup input:focus,
    .fgroup select:focus,
    .fgroup textarea:focus {
      outline: none;
      border-color: var(--primary-light)
    }

    .fgroup textarea {
      resize: vertical;
      min-height: 76px
    }

    .mfooter {
      display: flex;
      justify-content: flex-end;
      gap: .7rem;
      margin-top: 1.4rem
    }

    .cmodal {
      text-align: center
    }

    .cmodal .ico {
      font-size: 2.8rem;
      margin-bottom: .8rem
    }

    .cmodal p {
      color: var(--text2);
      margin-bottom: 1.4rem;
      line-height: 1.6
    }

    .toasts {
      position: fixed;
      top: 1rem;
      right: 1rem;
      z-index: 999;
      display: flex;
      flex-direction: column;
      gap: .45rem
    }

    .toast {
      padding: .7rem 1.1rem;
      border-radius: 8px;
      color: #fff;
      font-weight: 700;
      font-size: .86rem;
      box-shadow: 0 4px 16px rgba(0, 0, 0, .18);
      animation: si .22s ease;
      min-width: 230px
    }

    .ts {
      background: #28a745
    }

    .te {
      background: #dc3545
    }

    .ti {
      background: #1e3a5f
    }

    @keyframes si {
      from {
        transform: translateX(100%);
        opacity: 0
      }

      to {
        transform: translateX(0);
        opacity: 1
      }
    }

    .empty {
      text-align: center;
      padding: 3rem 1rem;
      color: var(--text2);
      font-size: .95rem
    }

    @media(max-width:768px) {
      nav {
        padding: 0 1rem
      }

      .nav-stats {
        display: none
      }

      main {
        padding: 1rem
      }

      .fgrid {
        grid-template-columns: 1fr
      }

      th,
      td {
        padding: .6rem .7rem;
        font-size: .8rem
      }
    }
  </style>
</head>

<body>

  <nav>
    <div class="nav-brand">📚 BiblioManager</div>
    <div class="nav-stats">
      <div class="nav-stat">Total : <span class="val" id="nt">0</span></div>
      <div class="nav-stat">✅ Dispo : <span class="val" id="nd">0</span></div>
      <div class="nav-stat">🔄 Empruntés : <span class="val" id="nb">0</span></div>
      <div class="nav-stat">⭐ Premium : <span class="val" id="np">0</span></div>
    </div>
  </nav>

  <div class="toasts" id="tc"></div>

  <main>
    <div class="dashboard">
      <div class="stat-card acc">
        <div class="lbl">Total livres</div>
        <div class="val" id="st">0</div>
        <div class="sub">Catalogue complet</div>
      </div>
      <div class="stat-card suc">
        <div class="lbl">Disponibles</div>
        <div class="val" id="sd">0</div>
        <div class="sub">Prêts à emprunter</div>
      </div>
      <div class="stat-card war">
        <div class="lbl">Empruntés</div>
        <div class="val" id="sb">0</div>
        <div class="sub">En cours</div>
      </div>
      <div class="stat-card prem">
        <div class="lbl">Premium</div>
        <div class="val" id="sp">0</div>
        <div class="sub">Accès restreint</div>
      </div>
    </div>

    <div class="actions-bar">
      <button class="btn btn-success" onclick="openAdd()">➕ Ajouter un livre</button>
      <button class="btn btn-ghost" onclick="exportCSV()">⬇️ Exporter CSV</button>
      <span id="selc" style="margin-left:auto;font-size:.82rem;color:var(--text2)"></span>
      <button class="btn btn-danger btn-sm" id="bdb" style="display:none" onclick="bulkDel()">🗑️ Supprimer sélection</button>
    </div>

    <div class="filters">
      <div class="fg" style="flex:2;min-width:190px">
        <label>🔍 Rechercher</label>
        <input type="text" id="fs" placeholder="Titre, auteur, ISBN…" oninput="applyF()">
      </div>
      <div class="fg">
        <label>📂 Genre</label>
        <select id="fg" onchange="applyF()">
          <option value="">Tous les genres</option>
          <option>Roman</option>
          <option>Science-fiction</option>
          <option>Histoire</option>
          <option>Biographie</option>
          <option>Philosophie</option>
          <option>Sciences</option>
          <option>Jeunesse</option>
          <option>Policier</option>
          <option>Fantastique</option>
          <option>Autre</option>
        </select>
      </div>
      <div class="fg">
        <label>📊 Statut</label>
        <select id="fst" onchange="applyF()">
          <option value="">Tous</option>
          <option value="disponible">Disponible</option>
          <option value="emprunte">Emprunté</option>
          <option value="premium">Premium</option>
        </select>
      </div>
      <div class="fg">
        <label>📅 Année</label>
        <input type="number" id="fy" placeholder="ex: 2000" min="1000" max="2099" oninput="applyF()">
      </div>
      <div class="fg">
        <label>🗂️ Trier par</label>
        <select id="fso" onchange="applyF()">
          <option value="date">Ajout récent</option>
          <option value="titre">Titre A→Z</option>
          <option value="auteur">Auteur A→Z</option>
          <option value="annee-d">Année ↓</option>
          <option value="annee-a">Année ↑</option>
        </select>
      </div>
      <button class="btn btn-ghost" onclick="resetF()" style="align-self:flex-end">✖ Reset</button>
    </div>

    <div class="table-wrap">
      <div class="table-header">
        <h2>📖 Catalogue des livres</h2>
        <span class="tc" id="tcount">0 livres</span>
      </div>
      <table>
        <thead>
          <tr>
            <th><input type="checkbox" id="sa" onchange="selAll()"></th>
            <th>Couv.</th>
            <th onclick="srt('titre')">Titre ⇅</th>
            <th onclick="srt('auteur')">Auteur ⇅</th>
            <th onclick="srt('genre')">Genre ⇅</th>
            <th onclick="srt('annee')">Année ⇅</th>
            <th>ISBN</th>
            <th onclick="srt('statut')">Statut ⇅</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody id="bt"></tbody>
      </table>
      <div class="pagination">
        <span id="pi">Page 1/1</span>
        <div class="pbs" id="pb"></div>
      </div>
    </div>
  </main>

  <!-- MODAL LIVRE -->
  <div class="modal-bg" id="bm">
    <div class="modal">
      <button class="mclose" onclick="cm('bm')">✕</button>
      <h3 id="mt">📖 Ajouter un livre</h3>
      <div class="fgrid">
        <div class="fgroup full"><label>Titre *</label><input type="text" id="it" placeholder="Titre du livre"></div>
        <div class="fgroup"><label>Auteur *</label><input type="text" id="ia" placeholder="Auteur"></div>
        <div class="fgroup"><label>Genre</label><select id="ig">
            <option>Roman</option>
            <option>Science-fiction</option>
            <option>Histoire</option>
            <option>Biographie</option>
            <option>Philosophie</option>
            <option>Sciences</option>
            <option>Jeunesse</option>
            <option>Policier</option>
            <option>Fantastique</option>
            <option>Autre</option>
          </select></div>
        <div class="fgroup"><label>Année</label><input type="number" id="iy" placeholder="ex: 2000" min="1000" max="2099"></div>
        <div class="fgroup"><label>ISBN</label><input type="text" id="ii" placeholder="978-…"></div>
        <div class="fgroup"><label>Pages</label><input type="number" id="ip" placeholder="ex: 320" min="1"></div>
        <div class="fgroup"><label>Statut</label><select id="is">
            <option value="disponible">✅ Disponible</option>
            <option value="emprunte">🔄 Emprunté</option>
            <option value="premium">⭐ Premium</option>
          </select></div>
        <div class="fgroup"><label>Langue</label><select id="il">
            <option>Français</option>
            <option>Anglais</option>
            <option>Espagnol</option>
            <option>Arabe</option>
            <option>Allemand</option>
            <option>Autre</option>
          </select></div>
        <div class="fgroup full"><label>Description</label><textarea id="id" placeholder="Résumé…"></textarea></div>
      </div>
      <div class="mfooter">
        <button class="btn btn-ghost" onclick="cm('bm')">Annuler</button>
        <button class="btn btn-success" onclick="save()">💾 Enregistrer</button>
      </div>
    </div>
  </div>

  <!-- MODAL CONFIRM -->
  <div class="modal-bg" id="cm2">
    <div class="modal cmodal" style="max-width:400px">
      <button class="mclose" onclick="cm('cm2')">✕</button>
      <div class="ico">🗑️</div>
      <h3 id="cmt" style="justify-content:center">Confirmer</h3>
      <p id="cmp">Supprimer ce livre ?</p>
      <div class="mfooter" style="justify-content:center">
        <button class="btn btn-ghost" onclick="cm('cm2')">Annuler</button>
        <button class="btn btn-danger" id="cob">Supprimer</button>
      </div>
    </div>
  </div>

  <!-- MODAL DETAIL -->
  <div class="modal-bg" id="dm">
    <div class="modal" style="max-width:460px">
      <button class="mclose" onclick="cm('dm')">✕</button>
      <h3 id="dmt">Détail</h3>
      <div id="db" style="display:grid;gap:.7rem"></div>
      <div class="mfooter"><button class="btn btn-ghost" onclick="cm('dm')">Fermer</button></div>
    </div>
  </div>

  <script>
    let books = [], filtered = [], cp = 1, PP = 8, eid = null, sel = new Set();

    // Charger les données depuis api.php au démarrage
    async function loadBooks() {
      try {
        const res = await fetch('api.php?action=list');
        books = await res.json();
        applyF();
      } catch (err) {
        toast("Erreur lors du chargement des livres", "te");
      }
    }

    function gc(s) { const h = s.split('').reduce((a, c) => a + c.charCodeAt(0), 0); return `hsl(${h % 360},52%,52%)` }
    function ini(s) { return s.split(' ').map(w => w[0]).join('').toUpperCase().slice(0, 2) }
    function toast(m, t = 'ts') { const c = document.getElementById('tc'); const d = document.createElement('div'); d.className = `toast ${t}`; d.textContent = m; c.appendChild(d); setTimeout(() => d.remove(), 3000) }
    function om(id) { document.getElementById(id).classList.add('open') }
    function cm(id) { document.getElementById(id).classList.remove('open') }
    document.querySelectorAll('.modal-bg').forEach(m => m.addEventListener('click', e => { if (e.target === m) m.classList.remove('open') }));

    function stats() {
      const t = books.length, d = books.filter(b => b.statut === 'disponible').length,
        b = books.filter(b => b.statut === 'emprunte').length, p = books.filter(b => b.statut === 'premium').length;
      document.getElementById('st').textContent = t; document.getElementById('sd').textContent = d;
      document.getElementById('sb').textContent = b; document.getElementById('sp').textContent = p;
      document.getElementById('nt').textContent = t; document.getElementById('nd').textContent = d;
      document.getElementById('nb').textContent = b; document.getElementById('np').textContent = p;
    }

    function applyF() {
      const s = document.getElementById('fs').value.toLowerCase(), g = document.getElementById('fg').value,
        st = document.getElementById('fst').value, y = document.getElementById('fy').value,
        so = document.getElementById('fso').value;
      filtered = books.filter(b => {
        if (s && !`${b.titre} ${b.auteur} ${b.isbn || ''}`.toLowerCase().includes(s)) return false;
        if (g && b.genre !== g) return false;
        if (st && b.statut !== st) return false;
        if (y && b.annee !== parseInt(y)) return false;
        return true;
      }).sort((a, b) => {
        if (so === 'titre') return a.titre.localeCompare(b.titre);
        if (so === 'auteur') return a.auteur.localeCompare(b.auteur);
        if (so === 'annee-d') return b.annee - a.annee;
        if (so === 'annee-a') return a.annee - b.annee;
        return new Date(b.d) - new Date(a.d);
      });
      render(); stats();
    }

    function resetF() { ['fs', 'fy'].forEach(id => document.getElementById(id).value = '');['fg', 'fst'].forEach(id => document.getElementById(id).value = ''); document.getElementById('fso').value = 'date'; applyF() }
    function srt(c) { const m = { titre: 'titre', auteur: 'auteur', genre: 'titre', annee: 'annee-d', statut: 'titre' }; document.getElementById('fso').value = m[c] || 'titre'; applyF() }
    function badge(s) { const m = { disponible: ['bd', '✅ Disponible'], emprunte: ['bb', '🔄 Emprunté'], premium: ['bp', '⭐ Premium'] }; const [cl, lb] = m[s] || ['bd', s]; return `<span class="badge ${cl}">${lb}</span>` }

    function render() {
      const tot = filtered.length, pages = Math.max(1, Math.ceil(tot / PP));
      if (cp > pages) cp = pages;
      const sl = filtered.slice((cp - 1) * PP, cp * PP);
      document.getElementById('tcount').textContent = `${tot} livre${tot > 1 ? 's' : ''}`;
      document.getElementById('pi').textContent = `Page ${cp}/${pages}`;
      const pb = document.getElementById('pb'); pb.innerHTML = '';
      if (pages > 1) {
        const mk = (l, p) => { const b = document.createElement('button'); b.className = 'pb' + (p === cp ? ' act' : ''); b.textContent = l; b.onclick = () => { cp = p; render() }; return b };
        if (cp > 1) pb.appendChild(mk('‹', cp - 1));
        for (let i = 1; i <= pages; i++) if (i === 1 || i === pages || Math.abs(i - cp) <= 1) pb.appendChild(mk(i, i));
        if (cp < pages) pb.appendChild(mk('›', cp + 1));
      }
      const tbody = document.getElementById('bt');
      if (!sl.length) { tbody.innerHTML = `<tr><td colspan="9"><div class="empty">📭 Aucun livre trouvé</div></td></tr>`; return }
      tbody.innerHTML = sl.map(b => `<tr>
        <td><input type="checkbox" ${sel.has(b.id) ? 'checked' : ''} onchange="tsel(${b.id},this)"></td>
        <td><div class="cover" style="background:${gc(b.titre)}">${ini(b.titre)}</div></td>
        <td><strong>${b.titre}</strong>${b.desc ? `<div style="font-size:.72rem;color:var(--text2);max-width:170px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">${b.desc}</div>` : ''}</td>
        <td>${b.auteur}</td>
        <td><span class="badge bg">${b.genre}</span></td>
        <td>${b.annee}</td>
        <td style="font-family:monospace;font-size:.76rem;color:var(--text2)">${b.isbn || '—'}</td>
        <td>${badge(b.statut)}</td>
        <td><div class="row-acts">
          <button class="btn btn-ghost btn-sm" onclick="view(${b.id})" title="Voir">👁</button>
          <button class="btn btn-primary btn-sm" onclick="openEdit(${b.id})" title="Modifier">✏️</button>
          <button class="btn btn-danger btn-sm" onclick="cdel(${b.id})" title="Supprimer">🗑️</button>
          <button class="btn btn-sm" style="background:${b.statut === 'disponible' ? '#ffc107' : '#28a745'};color:#fff" onclick="tstat(${b.id})">${b.statut === 'disponible' ? '📤' : '📥'}</button>
        </div></td>
      </tr>`).join('');
      const sc = sel.size; document.getElementById('selc').textContent = sc ? `${sc} sélectionné${sc > 1 ? 's' : ''}` : '';
      document.getElementById('bdb').style.display = sc ? 'inline-flex' : 'none';
      document.getElementById('sa').checked = sl.length && sl.every(b => sel.has(b.id));
    }

    function tsel(id, el) { if (el.checked) sel.add(id); else sel.delete(id); render() }
    function selAll() { const cb = document.getElementById('sa'); const sl = filtered.slice((cp - 1) * PP, cp * PP); if (cb.checked) sl.forEach(b => sel.add(b.id)); else sl.forEach(b => sel.delete(b.id)); render() }
    
    function bulkDel() {
      if (!sel.size) return; const n = sel.size;
      document.getElementById('cmt').textContent = 'Suppression groupée';
      document.getElementById('cmp').textContent = `Supprimer ${n} livre${n > 1 ? 's' : ''} ? Action irréversible.`;
      document.getElementById('cob').onclick = async () => {
        try {
          const res = await fetch('api.php?action=bulk_delete', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ ids: Array.from(sel) })
          });
          const r = await res.json();
          if (r.success) {
            sel.clear();
            cm('cm2');
            toast(`${n} livre${n > 1 ? 's' : ''} supprimé${n > 1 ? 's' : ''}`, 'ts');
            loadBooks();
          }
        } catch (err) { toast("Erreur lors de la suppression groupée", "te"); }
      };
      om('cm2');
    }

    function openAdd() { eid = null; document.getElementById('mt').textContent = '📖 Ajouter un livre';['it', 'ia', 'ii', 'id'].forEach(i => document.getElementById(i).value = ''); document.getElementById('iy').value = ''; document.getElementById('ip').value = ''; document.getElementById('ig').value = 'Roman'; document.getElementById('is').value = 'disponible'; document.getElementById('il').value = 'Français'; om('bm') }
    
    function openEdit(id) {
      eid = id; const b = books.find(x => x.id === id); if (!b) return;
      document.getElementById('mt').textContent = '✏️ Modifier le livre';
      document.getElementById('it').value = b.titre; document.getElementById('ia').value = b.auteur;
      document.getElementById('ig').value = b.genre; document.getElementById('iy').value = b.annee;
      document.getElementById('ii').value = b.isbn || ''; document.getElementById('ip').value = b.pages || '';
      document.getElementById('is').value = b.statut; document.getElementById('il').value = b.langue || 'Français';
      document.getElementById('id').value = b.desc || ''; om('bm');
    }

    async function save() {
      const t = document.getElementById('it').value.trim(), a = document.getElementById('ia').value.trim();
      if (!t || !a) { toast('Titre et auteur obligatoires', 'te'); return }
      
      const data = { 
        id: eid,
        titre: t, 
        auteur: a, 
        genre: document.getElementById('ig').value, 
        annee: parseInt(document.getElementById('iy').value) || new Date().getFullYear(), 
        isbn: document.getElementById('ii').value.trim(), 
        pages: parseInt(document.getElementById('ip').value) || 0, 
        statut: document.getElementById('is').value, 
        langue: document.getElementById('il').value, 
        desc: document.getElementById('id').value.trim()
      };

      try {
        const res = await fetch('api.php?action=save', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(data)
        });
        const r = await res.json();
        if (r.success) {
          toast(eid ? 'Livre modifié ✅' : 'Livre ajouté ✅', 'ts');
          cm('bm');
          loadBooks();
        }
      } catch (err) { toast("Erreur lors de l'enregistrement", "te"); }
    }

    function cdel(id) {
      const b = books.find(x => x.id === id); if (!b) return;
      document.getElementById('cmt').textContent = 'Supprimer ce livre';
      document.getElementById('cmp').textContent = `Supprimer "${b.titre}" ? Action irréversible.`;
      document.getElementById('cob').onclick = async () => {
        try {
          const res = await fetch(`api.php?action=delete&id=${id}`);
          const r = await res.json();
          if (r.success) {
            cm('cm2');
            toast('Livre supprimé', 'ts');
            loadBooks();
          }
        } catch (err) { toast("Erreur lors de la suppression", "te"); }
      };
      om('cm2');
    }

    async function tstat(id) {
      const b = books.find(x => x.id === id); if (!b) return;
      if (b.statut === 'premium') { toast('Les livres Premium ne peuvent pas être empruntés directement', 'te'); return; }
      
      try {
        const res = await fetch(`api.php?action=toggle_status&id=${id}`);
        const r = await res.json();
        if (r.success) {
          toast(`Statut mis à jour !`, 'ts');
          loadBooks();
        }
      } catch (err) { toast("Erreur de modification", "te"); }
    }

    function view(id) {
      const b = books.find(x => x.id === id); if (!b) return;
      document.getElementById('dmt').textContent = b.titre;
      const rows = [['Auteur', b.auteur], ['Genre', b.genre], ['Année', b.annee], ['ISBN', b.isbn || '—'], ['Pages', b.pages ? b.pages + ' pages' : '—'], ['Langue', b.langue || '—'], ['Statut', badge(b.statut)], ['Ajouté le', b.d], ['Description', b.desc || '—']];
      document.getElementById('db').innerHTML = rows.map(([l, v]) => `<div style="display:grid;grid-template-columns:110px 1fr;gap:.45rem;border-bottom:1px solid var(--border);padding-bottom:.45rem"><span style="font-weight:700;color:var(--text2);font-size:.77rem;text-transform:uppercase">${l}</span><span style="font-size:.88rem">${v}</span></div>`).join('');
      om('dm');
    }

    function exportCSV() {
      const h = ['ID', 'Titre', 'Auteur', 'Genre', 'Année', 'ISBN', 'Pages', 'Statut', 'Langue', 'Date'];
      const r = filtered.map(b => [b.id, `"${b.titre}"`, `"${b.auteur}"`, b.genre, b.annee, b.isbn || '', b.pages || '', b.statut, b.langue || '', b.d]);
      const csv = [h, ...r].map(x => x.join(';')).join('\n');
      const a = document.createElement('a'); a.href = 'data:text/csv;charset=utf-8,\uFEFF' + encodeURIComponent(csv);
      a.download = `bibliotheque_${new Date().toISOString().slice(0, 10)}.csv`; a.click(); toast('Export CSV réussi ✅', 'ts');
    }

    // Lancement de l'application
    loadBooks();
  </script>
</body>

</html>