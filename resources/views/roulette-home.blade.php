<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Civie Class - Role Roulette API</title>
<style>
  :root { --bg:#14110f; --card:#1f1a16; --line:#3a3029; --txt:#f3ece3; --mut:#a99a89; --acc:#e0a341; }
  * { box-sizing: border-box; }
  body { margin:0; background:var(--bg); color:var(--txt); font:15px/1.5 system-ui,Segoe UI,Arial,sans-serif; }
  main { max-width:760px; margin:0 auto; padding:28px 16px 48px; }
  h1 { font-size:24px; margin:0 0 4px; }
  p.sub { color:var(--mut); margin:0 0 20px; }
  h2 { font-size:13px; letter-spacing:.08em; text-transform:uppercase; color:var(--mut); margin:26px 0 10px; }
  .grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:10px; }
  button { background:var(--card); color:var(--txt); border:1px solid var(--line); border-radius:10px; padding:12px 14px; text-align:left; font:inherit; cursor:pointer; }
  button:hover { border-color:var(--acc); }
  button b { display:block; color:var(--acc); font-size:12px; margin-bottom:2px; }
  button span { color:var(--mut); font-size:13px; }
  pre { background:#0d0b0a; border:1px solid var(--line); border-radius:10px; padding:14px; overflow:auto; max-height:360px; margin:0; font-size:13px; white-space:pre-wrap; word-break:break-word; }
  .row { display:flex; justify-content:space-between; gap:8px; color:var(--mut); font-size:13px; margin-bottom:6px; }
  code { color:var(--acc); }
</style>
</head>
<body>
<main>
  <h1>Role Roulette API</h1>
  <p class="sub">Civie Class &middot; Kelompok 34 &middot; Klik tombol berurutan dari atas ke bawah untuk mencoba alurnya.</p>

  <h2>1. Roda</h2>
  <div class="grid">
    <button onclick="call('GET','/wheel')"><b>GET /wheel</b><span>Lihat 4 irisan roda</span></button>
  </div>

  <h2>2. Tim dan putaran</h2>
  <div class="grid">
    <button onclick="makeSession()"><b>POST /sessions</b><span>Buat sesi contoh (rivanmar, damartir, fatsahrul, rizqoluck)</span></button>
    <button onclick="spinNext()"><b>POST /sessions/{id}/spin</b><span>Putar untuk pemain berikutnya</span></button>
    <button onclick="needSession(function(){ call('GET','/sessions/'+sid); })"><b>GET /sessions/{id}</b><span>Hasil tim (layar Your Team Roles)</span></button>
  </div>

  <h2>3. Ubah dan hapus</h2>
  <div class="grid">
    <button onclick="needSession(function(){ call('PUT','/sessions/'+sid,{forumName:'Forum Baru'}); })"><b>PUT /sessions/{id}</b><span>Ganti nama forum</span></button>
    <button onclick="needSession(function(){ call('DELETE','/sessions/'+sid); sid=null; next=0; })"><b>DELETE /sessions/{id}</b><span>Hapus sesi dan pemainnya</span></button>
  </div>

  <h2>Hasil</h2>
  <div class="row"><span id="meta">Belum ada permintaan</span><span>Sesi: <code id="sidView">-</code></span></div>
  <pre id="out">Klik salah satu tombol di atas.</pre>
</main>

<script>
  var base = location.pathname.replace(/\/+$/, '');   // alamat halaman ini = /api
  var sid = null, next = 0;
  var names = ['rivanmar', 'damartir', 'fatsahrul', 'rizqoluck'];

  function uuid() {
    if (window.crypto && crypto.randomUUID) { return crypto.randomUUID(); }
    return 'r-' + Date.now() + '-' + Math.random().toString(16).slice(2);
  }

  function show(meta, data) {
    document.getElementById('meta').textContent = meta;
    document.getElementById('out').textContent = typeof data === 'string' ? data : JSON.stringify(data, null, 2);
    document.getElementById('sidView').textContent = sid || '-';
  }

  function call(method, path, body) {
    var opt = { method: method, headers: { 'Accept': 'application/json' } };
    if (body) { opt.headers['Content-Type'] = 'application/json'; opt.body = JSON.stringify(body); }
    var t0 = performance.now();
    return fetch(base + path, opt).then(function (r) {
      return r.text().then(function (txt) {
        var data; try { data = JSON.parse(txt); } catch (e) { data = txt; }
        show(method + ' ' + path + '  ->  ' + r.status + ' (' + Math.round(performance.now() - t0) + ' ms)', data);
        return { status: r.status, data: data };
      });
    }).catch(function (e) { show(method + ' ' + path + '  ->  gagal', String(e)); });
  }

  function needSession(fn) {
    if (!sid) { show('Belum ada sesi', 'Klik POST /sessions dulu.'); return; }
    fn();
  }

  function makeSession() {
    call('POST', '/sessions', { forumName: 'Forum A', players: names }).then(function (r) {
      if (r && r.status === 201) { sid = r.data.sessionId; next = 0; document.getElementById('sidView').textContent = sid; }
    });
  }

  function spinNext() {
    needSession(function () {
      if (next >= names.length) { show('Semua pemain sudah memutar', 'Klik GET /sessions/{id} untuk melihat hasil, atau buat sesi baru.'); return; }
      var who = names[next];
      call('POST', '/sessions/' + sid + '/spin', { requestId: uuid(), playerName: who }).then(function (r) {
        if (r && r.status === 200) { next++; }
      });
    });
  }
</script>
</body>
</html>
