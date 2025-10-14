<?php
session_start();
if(!isset($_SESSION['admin_user'])){
    header("Location: translator.php"); // redirect to login if not admin
    exit();
}
$adminUser = $_SESSION['admin_user'];
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Admin Dashboard</title>

  <!-- Embedded CSS (you can move to css/style.css later) -->
  <style>
    :root{
      --bg1: #0f2027;
      --bg2: #203a43;
      --accent: #00ffff;
      --accent-2:#00b3b3;
      --card-bg: rgba(255,255,255,0.04);
      --muted: #bfcfd1;
    }
    *{box-sizing:border-box;margin:0;padding:0;font-family: 'Poppins',sans-serif}
    body{min-height:100vh;background:radial-gradient(circle at top left,var(--bg1),var(--bg2));color:#e8f7f7}
    .wrap{display:flex;gap:20px;min-height:100vh;}
    /* Sidebar */
    .sidebar{width:260px;background:rgba(0,0,0,0.45);padding:22px;border-right:1px solid rgba(255,255,255,0.04)}
    .brand{display:flex;align-items:center;gap:10px;margin-bottom:18px}
    .brand .logo{height:36px;width:36px;border-radius:8px;background:linear-gradient(45deg,var(--accent),var(--accent-2));display:flex;align-items:center;justify-content:center;font-weight:700;color:#000}
    .brand h2{font-size:18px;color:var(--accent);margin:0}
    .nav{margin-top:14px}
    .nav button{display:flex;align-items:center;gap:10px;width:100%;padding:10px 12px;border-radius:10px;border:none;background:transparent;color:#cfe;cursor:pointer;margin-bottom:8px;text-align:left}
    .nav button.active, .nav button:hover{background:linear-gradient(90deg,rgba(0,255,255,0.06),transparent);box-shadow:0 6px 18px rgba(0,255,255,0.03)}
    .nav small{display:block;color:var(--muted);font-size:12px;margin-top:18px}
    /* Content */
    .content{flex:1;padding:30px 36px}
    .topbar{display:flex;justify-content:space-between;align-items:center;margin-bottom:20px}
    .welcome h1{color:var(--accent);font-size:22px}
    .top-actions{display:flex;gap:12px;align-items:center}
    .btn{background:linear-gradient(45deg,var(--accent),var(--accent-2));border:none;padding:8px 14px;border-radius:10px;color:#000;font-weight:600;cursor:pointer}
    .btn.ghost{background:transparent;border:1px solid rgba(255,255,255,0.06);color:var(--muted)}
    /* Cards */
    .cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:18px;margin-bottom:24px}
    .card{background:var(--card-bg);padding:18px;border-radius:12px;box-shadow:0 6px 20px rgba(0,0,0,0.4)}
    .card h3{margin-bottom:8px;color:var(--accent)}
    .card p{color:var(--muted);font-size:14px}
    /* Main panels */
    .panels{display:grid;grid-template-columns:2fr 1fr;gap:20px}
    .panel{background:var(--card-bg);padding:18px;border-radius:12px}
    .panel h3{color:var(--accent);margin-bottom:12px}
    /* Table */
    table{width:100%;border-collapse:collapse}
    th,td{padding:10px 8px;text-align:left;color:#dff; font-size:14px}
    thead th{color:var(--muted);font-size:13px}
    tr:nth-child(even) td{background:rgba(255,255,255,0.01);border-radius:4px}
    .action-btn{padding:6px 8px;border-radius:8px;border:none;cursor:pointer}
    .edit{background:#ffd54d;color:#000}
    .del{background:#ff6b6b;color:#fff}
    /* form small */
    .form-row{display:flex;gap:8px;align-items:center;margin-bottom:8px}
    .form-row input{flex:1;padding:8px;border-radius:8px;border:1px solid rgba(255,255,255,0.04);background:transparent;color:inherit}
    /* modal */
    .modal-backdrop{position:fixed;inset:0;background:rgba(0,0,0,0.6);display:none;align-items:center;justify-content:center;z-index:999}
    .modal{background:linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));padding:18px;border-radius:12px;width:420px}
    .modal h4{color:var(--accent);margin-bottom:8px}
    .modal .row{margin-bottom:8px}
    .small-muted{color:var(--muted);font-size:13px}
    /* responsive */
    @media (max-width:900px){ .wrap{flex-direction:column}.sidebar{width:100%;display:flex;overflow:auto}.panels{grid-template-columns:1fr} }
  </style>
</head>
<body>

<div class="wrap">

  <!-- SIDEBAR -->
  <aside class="sidebar">
    <div class="brand">
      <div class="logo">GT</div>
      <h2>GlobeTranslate</h2>
    </div>

    <nav class="nav">
      <button class="nav-btn active" data-tab="dashboard">Dashboard</button>
      <button class="nav-btn" data-tab="languages">Manage Languages</button>
      <button class="nav-btn" data-tab="train">Train Models</button>
      <button class="nav-btn" data-tab="usage">Monitor Usage</button>
      <button class="nav-btn" data-tab="api">Manage API</button>

      <small>Admin actions</small>
      <button class="nav-btn" id="logoutBtn" style="margin-top:8px;background:#ff6b6b;color:#fff">Logout</button>
    </nav>
  </aside>

  <!-- CONTENT -->
  <main class="content">


<div class="small-muted" id="welcomeTxt">
  Signed in as <?php echo htmlspecialchars($adminUser); ?>
</div>



    <div class="topbar">
      <div class="welcome">
        <h1>Admin Dashboard</h1>
        <div class="small-muted" id="welcomeTxt">Signed in as Admin</div>
      </div>
      <div class="top-actions">
        <button class="btn" id="addLangBtn">+ Add Language</button>
        <button class="btn ghost" id="trainNow">Train Now</button>
      </div>
    </div>

    <!-- Cards -->
    <div class="cards" id="dashboard">
      <div class="card">
        <h3>Users</h3>
        <p id="statUsers">1,024</p>
      </div>
      <div class="card">
        <h3>Translations</h3>
        <p id="statTrans">12,345</p>
      </div>
      <div class="card">
        <h3>Languages</h3>
        <p id="statLangs">13</p>
      </div>
      <div class="card">
        <h3>API Calls</h3>
        <p id="statApi">5,432</p>
      </div>
    </div>

    <!-- Manage area (tabbed) -->
    <section class="panels">

      <!-- MAIN LEFT PANEL: Languages / Table -->
      <div class="panel" id="languages" style="display:none">
        <h3>Manage Languages</h3>
        <p class="small-muted">Add, edit, and remove languages supported by the translator.</p>

        <div style="margin-top:14px;margin-bottom:10px;display:flex;gap:10px;align-items:center">
          <input id="searchLang" placeholder="Search languages..." style="flex:1;padding:8px;border-radius:8px;border:1px solid rgba(255,255,255,0.03);background:transparent;color:inherit">
          <button class="btn" id="refreshLang">Refresh</button>
        </div>

        <table id="languagesTable">
          <thead><tr><th>Code</th><th>Language</th><th>Direction</th><th>Actions</th></tr></thead>
          <tbody></tbody>
        </table>
      </div>

      <!-- RIGHT PANEL: Train / Usage / API -->
      <div style="display:flex;flex-direction:column;gap:16px">
        <div class="panel" id="train" style="display:none">
          <h3>Train Models</h3>
          <p class="small-muted">Upload dataset or start a training job.</p>

          <div class="form-row">
            <input id="datasetName" placeholder="Dataset name">
            <button class="btn" id="startTrain">Start</button>
          </div>
          <div id="trainLog" style="margin-top:12px;color:var(--muted)">No training jobs yet.</div>
        </div>

        <div class="panel" id="usage" style="display:none">
          <h3>Monitor Usage</h3>
          <p class="small-muted">Recent activity and quick stats.</p>
          <ul style="margin-top:12px;color:var(--muted);line-height:1.6">
            <li>Today: 452 translations</li>
            <li>Peak time: 11:00 - 12:00</li>
            <li>Average latency: 120ms</li>
          </ul>
        </div>

        <div class="panel" id="api" style="display:none">
          <h3>Manage API</h3>
          <p class="small-muted">Create or revoke API keys for third-party use.</p>

          <div style="margin-top:10px">
            <div class="small-muted">Active keys</div>
            <ul id="apiKeys" style="margin-top:8px;color:var(--muted)"></ul>
            <div style="margin-top:8px" class="form-row">
              <input id="newApiName" placeholder="Key name">
              <button class="btn" id="createKey">Create</button>
            </div>
          </div>

        </div>
      </div>

    </section>

  </main>
</div>

<!-- Modal for Add/Edit Language -->
<div class="modal-backdrop" id="modalBackdrop">
  <div class="modal" role="dialog" aria-modal="true">
    <h4 id="modalTitle">Add Language</h4>

    <div class="row">
      <label class="small-muted">Code (ex: en)</label>
      <input id="langCode" placeholder="en">
    </div>
    <div class="row">
      <label class="small-muted">Language Name</label>
      <input id="langName" placeholder="English">
    </div>
    <div class="row">
      <label class="small-muted">Direction</label>
      <select id="langDir" style="padding:8px;border-radius:8px">
        <option value="ltr">LTR</option>
        <option value="rtl">RTL</option>
      </select>
    </div>

    <div style="display:flex;gap:8px;justify-content:flex-end;margin-top:12px">
      <button class="btn ghost" id="cancelModal">Cancel</button>
      <button class="btn" id="saveLang">Save</button>
    </div>
  </div>
</div>

<!-- Embedded JS (you can move to js/main.js later) -->
<script>
  // --- Sample data (frontend-only)
  let languages = [
    { code:'en', name:'English', dir:'ltr' },
    { code:'ar', name:'Arabic', dir:'rtl' },
    { code:'es', name:'Spanish', dir:'ltr' },
    { code:'fr', name:'French', dir:'ltr' },
    { code:'de', name:'German', dir:'ltr' },
  ];

  // Utility: render dashboard stats
  function renderStats(){
    document.getElementById('statLangs').textContent = languages.length;
    // dummy numbers (you can replace)
    document.getElementById('statUsers').textContent = '1,024';
    document.getElementById('statTrans').textContent = '12,345';
    document.getElementById('statApi').textContent = '5,432';
  }

  // --- Tab navigation
  const navBtns = document.querySelectorAll('.nav-btn');
  function showTab(tab){
    // hide all tab containers (dashboard is cards area)
    document.getElementById('dashboard').style.display = tab === 'dashboard' ? 'grid' : 'none';
    document.getElementById('languages').style.display = tab === 'languages' ? 'block' : 'none';
    document.getElementById('train').style.display = tab === 'train' ? 'block' : 'none';
    document.getElementById('usage').style.display = tab === 'usage' ? 'block' : 'none';
    document.getElementById('api').style.display = tab === 'api' ? 'block' : 'none';

    navBtns.forEach(b=> b.classList.toggle('active', b.dataset.tab === tab));
  }
  navBtns.forEach(btn => btn.addEventListener('click', ()=> showTab(btn.dataset.tab)));
  // start on dashboard
  showTab('dashboard');

  // --- Render languages table
  function renderLanguages(filter=''){
    const tbody = document.querySelector('#languagesTable tbody');
    tbody.innerHTML = '';
    const f = filter.trim().toLowerCase();
    languages.filter(l=>{
      if(!f) return true;
      return l.code.includes(f) || l.name.toLowerCase().includes(f);
    }).forEach((l, i) => {
      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td>${l.code}</td>
        <td>${l.name}</td>
        <td>${l.dir}</td>
        <td>
          <button class="action-btn edit" data-i="${i}">Edit</button>
          <button class="action-btn del" data-i="${i}">Delete</button>
        </td>
      `;
      tbody.appendChild(tr);
    });
    renderStats();
  }
  renderLanguages();

  // search & refresh
  document.getElementById('searchLang').addEventListener('input', (e)=> renderLanguages(e.target.value));
  document.getElementById('refreshLang').addEventListener('click', ()=> renderLanguages(document.getElementById('searchLang').value));

  // modal controls
  const backdrop = document.getElementById('modalBackdrop');
  const modalTitle = document.getElementById('modalTitle');
  let editIndex = -1;
  document.getElementById('addLangBtn').addEventListener('click', ()=>{
    editIndex = -1;
    modalTitle.textContent = 'Add Language';
    document.getElementById('langCode').value = '';
    document.getElementById('langName').value = '';
    document.getElementById('langDir').value = 'ltr';
    backdrop.style.display = 'flex';
  });
  document.getElementById('cancelModal').addEventListener('click', ()=> backdrop.style.display='none');

  // save language (add or edit)
  document.getElementById('saveLang').addEventListener('click', ()=>{
    const code = document.getElementById('langCode').value.trim();
    const name = document.getElementById('langName').value.trim();
    const dir = document.getElementById('langDir').value;
    if(!code || !name){ alert('Please enter code and language name'); return; }
    if(editIndex === -1){
      languages.push({ code, name, dir });
    } else {
      languages[editIndex] = { code, name, dir };
    }
    backdrop.style.display = 'none';
    renderLanguages(document.getElementById('searchLang').value);
  });

  // delegate edit/delete
  document.querySelector('#languagesTable tbody').addEventListener('click', (e)=>{
    if(e.target.matches('.edit')){
      editIndex = Number(e.target.dataset.i);
      const item = languages[editIndex];
      modalTitle.textContent = 'Edit Language';
      document.getElementById('langCode').value = item.code;
      document.getElementById('langName').value = item.name;
      document.getElementById('langDir').value = item.dir;
      backdrop.style.display = 'flex';
    } else if(e.target.matches('.del')){
      const i = Number(e.target.dataset.i);
      if(confirm(`Delete ${languages[i].name}?`)){
        languages.splice(i,1);
        renderLanguages(document.getElementById('searchLang').value);
      }
    }
  });

  // Train button example
  document.getElementById('startTrain').addEventListener('click', ()=>{
    const name = document.getElementById('datasetName').value.trim() || 'dataset-' + (new Date()).toISOString();
    const log = document.getElementById('trainLog');
    log.textContent = 'Queued training job: ' + name;
    // simple fake progress
    let step=0;
    const iv=setInterval(()=>{ step++; log.textContent = 'Training... ' + (step*10) + '%'; if(step>=10){ clearInterval(iv); log.textContent='Training completed: ' + name } },400);
  });

  // API keys demo
  const apiKeysEl = document.getElementById('apiKeys');
  let apiKeys = [{k:'key_ABC123',name:'Web App'}, {k:'key_XYZ987',name:'Mobile'}];
  function renderKeys(){
    apiKeysEl.innerHTML = '';
    apiKeys.forEach((k,i)=> {
      const li = document.createElement('li');
      li.innerHTML = `${k.name} — <code style="color:#cfe">${k.k}</code> <button class="action-btn del" data-i="${i}" style="margin-left:8px">Revoke</button>`;
      apiKeysEl.appendChild(li);
    });
  }
  renderKeys();
  document.getElementById('createKey').addEventListener('click', ()=>{
    const name = document.getElementById('newApiName').value.trim() || 'key-' + Math.random().toString(36).slice(2,8);
    const newKey = { k: 'key_' + Math.random().toString(36).slice(2,8), name };
    apiKeys.push(newKey);
    renderKeys();
  });
  apiKeysEl.addEventListener('click', (e)=>{
    if(e.target.matches('.del')) {
      const i = Number(e.target.dataset.i);
      apiKeys.splice(i,1); renderKeys();
    }
  });

  // Logout (frontend-only): clear local "admin session" and redirect to login (if you have one)
  document.getElementById('logoutBtn').addEventListener('click', ()=>{
    window.location.href = 'logout.php';
});

  // small welcome text (if you used localStorage adminUser)
  const adminUser = localStorage.getItem('adminUser');
  if(adminUser) document.getElementById('welcomeTxt').textContent = 'Signed in as ' + adminUser;

  // quick demo: drag-click dashboard card to languages
  document.getElementById('statLangs').addEventListener('click', ()=> showTab('languages'));
  document.getElementById('statUsers').addEventListener('click', ()=> showTab('dashboard'));

  // convenience: refresh
  document.getElementById('refreshLang').addEventListener('click', ()=> renderLanguages(document.getElementById('searchLang').value));
</script>

</body>
</html>
