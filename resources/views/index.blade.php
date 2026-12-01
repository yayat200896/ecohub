<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>E-Commerce Hub — Business</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',Arial,sans-serif}
body{background:#f6f7fb;color:#222;line-height:1.6}
a{text-decoration:none;color:inherit}

/* NAVBAR - hitam kayak Mbizmarket, biar gak nimpa */
.navbar{display:flex;justify-content:space-between;align-items:center;padding:14px 40px;background:#0f0f2a}
.navbar .logo{font-size:22px;font-weight:800;color:#e41e4a}
.navbar ul{list-style:none;display:flex;gap:22px}
.navbar ul li a{color:#fff;font-weight:600;font-size:14px}
.navbar ul li a:hover{color:#ff4d6d}

/* HERO - dikasih padding biar gak kepotong */
.hero{text-align:center;color:#fff;padding:60px 20px;background:linear-gradient(90deg,#2a0a2e,#e41e4a)}
.hero h1{font-size:36px;margin-bottom:8px}
.hero p{opacity:.9}

/* CONTAINER - ini yang bikin ke tengah */
.container{max-width:1100px;margin:0 auto;padding:32px 20px}
.container h2{font-size:22px;margin-bottom:6px}
.container p.sub{color:#777;font-size:14px;margin-bottom:20px}

/* GRID - 2 kolom atas, 3 kolom bawah */
.grid-2{display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:40px}
.grid-3{display:grid;grid-template-columns:repeat(3,1fr);gap:20px}
.card{background:#fff;border-radius:16px;padding:24px;box-shadow:0 4px 16px rgba(0,0,0,.07);display:flex;flex-direction:column;gap:8px}
.card:hover{transform:translateY(-4px);box-shadow:0 10px 24px rgba(0,0,0,.12)}
.card .icon{font-size:36px}
.card .tag{font-size:12px;color:#888;text-transform:uppercase;letter-spacing:.5px;font-weight:700}
.card h3{font-size:19px}
.card p{font-size:14px;color:#666;flex:1}
.btn{display:block;text-align:center;background:#e41e4a;color:#fff;padding:11px;border-radius:9px;font-weight:700;font-size:14px;margin-top:8px}
.btn:hover{background:#c01038}
.btn-outline{display:block;text-align:center;background:#fff;color:#e41e4a;border:1.5px solid #e41e4a;padding:11px;border-radius:9px;font-weight:700;font-size:14px;margin-top:8px}
.btn-outline:hover{background:#e41e4a;color:#fff}
footer{text-align:center;padding:22px;background:#111;color:#aaa;font-size:14px;margin-top:20px}
@media(max-width:800px){.grid-2,.grid-3{grid-template-columns:1fr}.navbar{flex-direction:column;gap:10px}}
</style>
</head>
<body>

<div class="navbar">
  <div class="logo">🛍️ EcoHub</div>
  <ul>
    <li><a href="/">Home</a></li>
    <li><a href="/tokopedia">Tokopedia</a></li>
    <li><a href="/mbizmarket">Mbizmarket</a></li>
    <li><a href="/marketplace">Marketplace</a></li>
    <li><a href="/dropshipping">Dropship</a></li>
    <li><a href="/subscription">Subscription</a></li>
  </ul>
</div>

<div class="hero">
  <h1>Selamat Datang di EcoHub</h1>
  <p>Platform Business to Consumer & Business to Business</p>
</div>

<div class="container">
  <h2>2 Jenis E-Commerce</h2>
  <p class="sub">Pilih sesuai kebutuhan bisnis kamu</p>

  <div class="grid-2">
    <div class="card">
      <div class="icon">🛒</div>
      <div class="tag">Business to Consumer</div>
      <h3>Tokopedia</h3>
      <p>Transaksi langsung dari bisnis ke konsumen akhir. Cepat, mudah, dan terpercaya.</p>
      <a href="/tokopedia" class="btn">Lihat Produk →</a>
    </div>
    <div class="card">
      <div class="icon">🏢</div>
      <div class="tag">Business to Business</div>
      <h3>Mbizmarket</h3>
      <p>Transaksi antar bisnis dengan harga grosir & kontrak. Makin banyak, makin hemat.</p>
      <a href="/mbizmarket" class="btn">Lihat Produk →</a>
    </div>
  </div>

  <h2>3 Model E-Commerce</h2>
  <p class="sub">Model bisnis yang bisa kamu jalankan di EcoHub</p>

  <div class="grid-3">
    <div class="card">
      <div class="icon">🏪</div>
      <div class="tag">Marketplace</div>
      <h3>Multi-Vendor</h3>
      <p>Banyak penjual dalam satu platform. Satu tempat, semua kebutuhan.</p>
      <a href="/marketplace" class="btn-outline">Lihat Produk</a>
    </div>
    <div class="card">
      <div class="icon">📦</div>
      <div class="tag">Dropshipping</div>
      <h3>Tanpa Stok</h3>
      <p>Jual produk tanpa menyimpan inventaris. Supplier yang kirim.</p>
      <a href="/dropshipping" class="btn-outline">Lihat Produk</a>
    </div>
    <div class="card">
      <div class="icon">🔄</div>
      <div class="tag">Subscription</div>
      <h3>Langganan</h3>
      <p>Pembayaran berulang untuk produk / layanan. Pendapatan stabil.</p>
      <a href="/subscription" class="btn-outline">Lihat Produk</a>
    </div>
  </div>
</div>

<footer>© 2025 EcoHub — E-Commerce Hub</footer>
</body>
</html>