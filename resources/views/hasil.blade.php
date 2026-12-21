<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="color-scheme" content="only light">
<title>Papan Hasil | Civie Class - Kelompok 34</title>
<link rel="icon" type="image/png" href="{{ asset('iconweb.png') }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Cormorant+Garamond:ital,wght@0,500;0,700;1,500&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
<style>
:root{
  color-scheme:only light;
  --paper:#e8e3d6; --paper2:#efebe0; --ink:#111; --red:#e10600; --dark:#141210; --bone:#d9d2c0; --gold:#DDAF32;
  --heavy:"Archivo Black","Arial Black",Impact,sans-serif;
  --serif:"Cormorant Garamond",Georgia,serif;
  --mono:"Space Mono",ui-monospace,Menlo,monospace;
  --side:clamp(110px,14vw,230px);
}
*{box-sizing:border-box;margin:0;padding:0}
html{scroll-behavior:smooth}
body{background:var(--paper);color:var(--ink);font-family:var(--mono);line-height:1.6;overflow-x:hidden}
body::after{
  content:"";position:fixed;inset:0;pointer-events:none;z-index:50;opacity:.22;mix-blend-mode:multiply;
  background-image:url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='220' height='220'><filter id='n'><feTurbulence type='fractalNoise' baseFrequency='.9' numOctaves='2' stitchTiles='stitch'/><feColorMatrix values='0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 .6 0'/></filter><rect width='100%' height='100%' filter='url(%23n)'/></svg>");
}
.tiny{font-size:.68rem;letter-spacing:.14em;text-transform:uppercase;font-weight:700;color:var(--red)}
.row{display:flex;justify-content:space-between;gap:16px}

/* ===== foto di ujung kiri dan kanan ===== */
.side{position:fixed;top:0;bottom:0;width:var(--side);z-index:5;background:var(--paper2);overflow:hidden}
.side.left{left:0;border-right:3px solid var(--ink)}
.side.right{right:0;border-left:3px solid var(--ink)}
.side .ph-text{position:absolute;inset:0;display:grid;place-items:center;text-align:center;padding:12px;color:#8a8478;font-size:.66rem;letter-spacing:.18em;text-transform:uppercase}
.side img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;display:block}

/* OPSIONAL: efek titik halus di atas foto. Untuk mengaktifkan, hapus baris pembuka komentar ini dan baris penutup komentar di bawah.
.side::after{content:"";position:absolute;inset:0;mix-blend-mode:multiply;pointer-events:none;
  background:radial-gradient(circle,rgba(0,0,0,0) 38%,rgba(0,0,0,.25) 42%) 0 0/4px 4px}
*/

main{margin:0 var(--side);position:relative;z-index:2}
.pad{padding:28px clamp(18px,3.5vw,48px)}

/* ===== judul ===== */
.hero{min-height:62vh;display:flex;flex-direction:column;justify-content:space-between;position:relative;overflow:hidden}
.hero .halftone{
  position:absolute;inset:0;
  background:radial-gradient(circle,var(--ink) 34%,transparent 40%) 0 0/8px 8px;
  -webkit-mask-image:radial-gradient(ellipse 42% 34% at 50% 38%,#000 20%,transparent 72%);
          mask-image:radial-gradient(ellipse 42% 34% at 50% 38%,#000 20%,transparent 72%);
}
.hero .row{position:relative;z-index:3}
.hero h1{
  position:relative;z-index:4;text-align:center;font-family:var(--heavy);color:var(--red);
  font-size:clamp(2.6rem,9vw,7.5rem);letter-spacing:-.04em;line-height:.92;margin:6vh 0 0;
}
.hero h1 .judul-1,.hero h1 .judul-2{-webkit-text-stroke:.09em #762D3B;paint-order:stroke fill;text-shadow:0 .06em 0 #4e1d28}
.hero h1 .judul-1{color:#D5C6AC}
.hero h1 .judul-2{color:#DDAF32}
.hero small{display:table;margin-left:auto;margin-right:auto;background:var(--paper);padding:4px 14px;font-family:var(--mono);font-size:clamp(.7rem,1.3vw,.95rem);letter-spacing:.3em;margin-top:16px;color:var(--ink);font-weight:400}

/* ===== ringkasan angka ===== */
.stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:18px;position:relative;z-index:4;margin:36px 0 10px}
.stat{border:1.5px solid var(--ink);background:var(--paper);padding:14px 16px;text-align:center}
.stat b{display:block;font-family:var(--heavy);font-size:clamp(2rem,5vw,3.4rem);color:var(--red);line-height:1}
.stat span{font-size:.64rem;letter-spacing:.16em;text-transform:uppercase}

/* ===== pita konten ===== */
.band{padding:56px clamp(18px,3.5vw,48px)}
.band.light{background:var(--paper2)}
.band.dark{background:var(--dark);color:var(--bone)}
.band h2{font-family:var(--heavy);color:var(--red);font-size:clamp(2rem,6vw,4.2rem);line-height:.92;letter-spacing:-.03em}
.band.dark h2{color:var(--bone)}
.band.dark h2 em{color:var(--red);font-style:normal}
.band .sub{font-size:.7rem;letter-spacing:.14em;text-transform:uppercase;margin:8px 0 28px;color:#6d675a}
.band.dark .sub{color:#8a8478}

/* kartu sesi roulette */
.cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(270px,1fr));gap:26px}
.card{border:1.5px solid var(--ink);background:var(--paper);padding:18px 18px 12px;position:relative}
.card::before{content:"";position:absolute;inset:5px;border:1px solid rgba(17,17,17,.25);pointer-events:none}
.card .no{font-size:.64rem;letter-spacing:.18em;color:var(--red);font-weight:700;text-transform:uppercase}
.card h3{font-family:var(--heavy);font-size:1.35rem;line-height:1.1;margin:4px 0 2px;word-break:break-word}
.card .when{font-size:.66rem;letter-spacing:.1em;color:#6d675a;margin-bottom:12px}
.card ul{list-style:none}
.card li{display:flex;justify-content:space-between;gap:12px;padding:8px 0;border-top:1px dotted rgba(17,17,17,.5);font-size:.82rem}
.card li .nm{word-break:break-word}
.card li .rl{font-weight:700;color:var(--red);text-transform:uppercase;letter-spacing:.1em;font-size:.7rem;white-space:nowrap;padding-top:2px}

/* feedback */
.fb{display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:26px}
.fb article{border:1px solid var(--bone);padding:16px;position:relative}
.fb article::before{content:"";position:absolute;inset:5px;border:1px solid rgba(217,210,192,.35);pointer-events:none}
.fb .stars{color:var(--gold);letter-spacing:.15em;font-size:1rem}
.fb q{display:block;font-family:var(--serif);font-style:italic;font-size:1.25rem;line-height:1.3;margin:8px 0 12px;quotes:"“" "”";word-break:break-word}
.fb .who{font-size:.66rem;letter-spacing:.14em;text-transform:uppercase;color:#8a8478}
.kosong{font-size:.8rem;opacity:.7;border:1px dashed currentColor;padding:22px;text-align:center}

/* City DNA: peta 27 kota */
.dna-grid{display:grid;grid-template-columns:repeat(9,minmax(0,1fr));gap:10px;margin-top:34px}
.dna-slot{border:1px dashed rgba(17,17,17,.4);aspect-ratio:1;display:flex;flex-direction:column;align-items:center;justify-content:center;font-size:.64rem;color:#6d675a}
.dna-slot.on{border:1.5px solid var(--ink);background:var(--ink);color:var(--paper);box-shadow:4px 4px 0 var(--red)}
.dna-slot.on{position:relative;overflow:hidden}
.dna-slot img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover}
.dna-slot img ~ b,.dna-slot img ~ span{position:relative;background:rgba(0,0,0,.7);color:#fff;padding:0 6px}
.dna-slot img ~ b{margin-top:auto}
.dna-slot img ~ span{margin-bottom:6px}
.dna-slot b{font-family:var(--heavy);font-size:clamp(.55rem,1vw,.95rem);white-space:nowrap}
@media(max-width:600px){.dna-grid{grid-template-columns:repeat(3,minmax(0,1fr))}}

/* kaki halaman */
.foot{padding:30px clamp(18px,3.5vw,48px);display:flex;flex-wrap:wrap;gap:12px 28px;justify-content:space-between;align-items:center;font-size:.66rem;letter-spacing:.12em;text-transform:uppercase;border-top:2px solid var(--ink)}
.foot a{color:var(--ink);text-decoration:underline}
.foot label{cursor:pointer}

@media(max-width:899px){
  :root{--side:0px}
  .side{display:none}
}
</style>
</head>
<body>

<!-- Foto kiri dan kanan: taruh file di folder public/ dengan nama hasil-kiri.png dan hasil-kanan.png -->
<aside class="side left"><span class="ph-text">[ foto kiri ]</span><img src="{{ asset('hasil-kiri.png') }}" alt="" onerror="this.style.display='none'"></aside>
<aside class="side right"><span class="ph-text">[ foto kanan ]</span><img src="{{ asset('hasil-kanan.png') }}" alt="" onerror="this.style.display='none'"></aside>

<main>

  <!-- ============ JUDUL ============ -->
  <section class="hero pad">
    <div class="row">
      <span class="tiny">Kelompok 34</span>
      <span class="tiny">Papan Hasil</span>
      <span class="tiny">2026</span>
    </div>
    <div class="halftone"></div>
    <div>
      <h1>[<span class="judul-1">HASIL</span><br><span class="judul-2">GAME</span>]<small>—“ Data langsung dari server ”</small></h1>
      <div class="stats">
        <div class="stat"><b>{{ $stat['sesi'] }}</b><span>Sesi roulette</span></div>
        <div class="stat"><b>{{ $stat['feedback'] }}</b><span>Feedback masuk</span></div>
        <div class="stat"><b>{{ $stat['rata'] }}</b><span>Rata-rata bintang</span></div>
      </div>
    </div>
  </section>

  <!-- ============ HASIL ROULETTE ============ -->
  <section class="band light" id="roulette">
    <span class="tiny">Role Roulette</span>
    <h2>HASIL PERAN</h2>
    <p class="sub">5 sesi terbaru · peran ditentukan oleh server</p>
    <div class="cards">
      @forelse($sessions as $s)
        <div class="card">
          <span class="no">Sesi #{{ $s['id'] }}</span>
          <h3>{{ $s['forum'] }}</h3>
          <div class="when">{{ $s['waktu'] }} WIB</div>
          <ul>
            @foreach($s['players'] as $p)
              <li><span class="nm">{{ $p['name'] }}</span><span class="rl">{{ $p['role'] }}</span></li>
            @endforeach
          </ul>
        </div>
      @empty
        <p class="kosong">Belum ada sesi roulette. Putar roulette di game dulu.</p>
      @endforelse
    </div>
  </section>

  <!-- ============ CITY DNA ============ -->
  <section class="band light" id="city-dna">
    <span class="tiny">City DNA Scan</span>
    <h2>HASIL KOTA</h2>
    <p class="sub">5 kota terbaru · {{ $dna['ditemukan'] }} dari {{ $dna['total'] }} kota sudah muncul</p>

    <div class="cards">
      @forelse($cities as $c)
        <div class="card">
          <span class="no">Scan #{{ $c['id'] }}</span>
          <h3>{{ $c['forum'] ?: 'Kota '.$c['kode'] }}</h3>
          <div class="when">Kota {{ $c['kode'] }} · {{ $c['waktu'] }} WIB</div>
          <ul>
            @foreach($c['kartu'] as $i => $k)
              <li><span class="nm">{{ $k['nama'] }}</span><span class="rl">Ronde {{ $i + 1 }}</span></li>
            @endforeach
          </ul>
        </div>
      @empty
        <p class="kosong">Belum ada kota. Selesaikan City DNA Scan di game dulu.</p>
      @endforelse
    </div>

    <div class="dna-grid">
      @foreach($dna['slot'] as $slot)
        @if($slot)
          <div class="dna-slot on">
            @if($slot['gambar'])
              <img src="{{ $slot['gambar'] }}" alt="Kota {{ $slot['kode'] }}">
            @endif
            <b>{{ $slot['kode'] }}</b><span>×{{ $slot['jumlah'] }}</span>
          </div>
        @else
          <div class="dna-slot"><b>?</b></div>
        @endif
      @endforeach
    </div>
  </section>

  <!-- ============ FEEDBACK ============ -->
  <section class="band dark" id="feedback">
    <span class="tiny">Feedback</span>
    <h2>SUARA <em>PEMAIN</em></h2>
    <p class="sub">10 feedback terbaru dari game</p>
    <div class="fb">
      @forelse($feedbacks as $f)
        <article>
          <div class="stars">{{ str_repeat('★', $f['rating']) }}{{ str_repeat('☆', 5 - $f['rating']) }}</div>
          <q>{{ $f['comment'] }}</q>
          <div class="who">{{ $f['name'] }} · {{ $f['waktu'] }} WIB</div>
        </article>
      @empty
        <p class="kosong">Belum ada feedback.</p>
      @endforelse
    </div>
  </section>

  <!-- ============ KAKI ============ -->
  <footer class="foot">
    <span>Data MySQL · Laravel Eloquent</span>
    <span>Data mentah:
      <a href="{{ url('/api/feedback') }}">/api/feedback</a> ·
      <a href="{{ url('/api/wheel') }}">/api/wheel</a> ·
        <a href="{{ url('/api/city') }}">/api/city</a>
    </span>
    <label><input type="checkbox" id="auto" checked> Perbarui otomatis tiap 10 detik</label>
  </footer>

</main>

<script>
  setInterval(function () {
    var c = document.getElementById('auto');
    if (c && c.checked) { location.reload(); }
  }, 10000);
</script>
</body>
</html>
