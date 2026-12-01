<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Subscription — Bayar Berkala | EcoHub</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',Arial,sans-serif}
body{background:#f6f7fb;color:#222;line-height:1.6}
a{text-decoration:none;color:inherit}
.navbar{display:flex;justify-content:space-between;align-items:center;padding:14px 40px;background:#0f0f2a;position:sticky;top:0;z-index:100;flex-wrap:wrap}
.navbar .logo{font-size:22px;font-weight:800;color:#e41e4a}
.navbar ul{list-style:none;display:flex;gap:22px;flex-wrap:wrap;align-items:center}
.navbar ul li a{color:#fff;font-weight:600;font-size:14px}
.navbar ul li a:hover{color:#ff4d6d}
.navbar ul li a.active{color:#fff;border-bottom:3px solid #e41e4a;padding-bottom:4px}
.btn-cart{background:#e41e4a!important;color:#fff!important;padding:8px 16px;border-radius:999px}
.hero{text-align:center;color:#fff;padding:56px 20px;background:linear-gradient(90deg,#2a0a2e,#e41e4a)}
.hero h1{font-size:34px;margin-bottom:8px}
.hero p{opacity:.9}
.container{max-width:1100px;margin:0 auto;padding:32px 20px}
.grid-3{display:grid;grid-template-columns:repeat(3,1fr);gap:20px}
.card{background:#fff;border-radius:16px;overflow:hidden;box-shadow:0 4px 16px rgba(0,0,0,.07);display:flex;flex-direction:column;position:relative;padding:28px 22px;text-align:center}
.card:hover{transform:translateY(-4px);box-shadow:0 10px 24px rgba(0,0,0,.12)}
.card.populer{border:2px solid #e41e4a;transform:scale(1.02)}
.badge-pop{position:absolute;top:0;left:50%;transform:translate(-50%,-50%);background:#e41e4a;color:#fff;font-size:11px;font-weight:800;padding:6px 14px;border-radius:20px;letter-spacing:1px}
.card h3{font-size:19px;margin-top:6px}
.harga{font-size:32px;font-weight:800;color:#e41e4a;margin:10px 0 4px}
.harga small{font-size:14px;color:#888;font-weight:400}
.desc{font-size:13px;color:#777;margin-bottom:16px}
.fitur{text-align:left;font-size:13px;color:#444;margin-bottom:20px;list-style:none}
.fitur li{margin-bottom:8px;padding-left:4px}
.fitur li b{color:#00a651}
.btn-row{display:flex;gap:8px;margin-top:auto}
.btn-keranjang{flex:1;background:#fff;border:2px solid #e41e4a;color:#e41e4a;padding:11px;border-radius:9px;font-weight:700;font-size:14px;cursor:pointer}
.btn-beli{flex:1;background:#e41e4a;color:#fff;padding:11px;border-radius:9px;font-weight:700;font-size:14px;cursor:pointer;border:none}
.btn-beli:hover{background:#c01038}
.btn-keranjang-outline{flex:1;background:#fff;border:2px solid #e41e4a;color:#e41e4a}
.note{text-align:center;font-size:12px;color:#888;margin-top:16px}
.promo-box{background:#fff;border-radius:16px;padding:24px;text-align:center;box-shadow:0 4px 16px rgba(0,0,0,.07);margin-top:32px}
.promo-box h3{font-size:19px}
.promo-box p{font-size:14px;color:#777;margin:6px 0 14px}
.btn-promo{background:#0f0f2a;color:#fff;border:none;padding:11px 24px;border-radius:30px;font-weight:800;cursor:pointer}
.trust{text-align:center;margin-top:24px}
.trust span{background:#fff;padding:10px 18px;border-radius:20px;font-size:13px;font-weight:700;box-shadow:0 2px 8px rgba(0,0,0,.06);display:inline-block;margin:4px}
footer{text-align:center;padding:22px;background:#111;color:#aaa;font-size:14px;margin-top:20px}
#toast{position:fixed;top:80px;right:20px;background:#0b0b26;color:#fff;padding:16px 20px;border-radius:16px;box-shadow:0 15px 35px rgba(0,0,0,.3);z-index:9999;display:none;max-width:320px}
#toast b{color:#fde68a}
@media(max-width:850px){.grid-3{grid-template-columns:1fr}.navbar{flex-direction:column;gap:10px}.card.populer{transform:none}}
</style>
</head>
<body>

<div class="navbar">
  <div class="logo">🛍️ EcoHub</div>
  <ul>
    <li><a href="/">Home</a></li>
    <li><a href="/tokopedia">EcoShop</a></li>
    <li><a href="/mbizmarket">EcoBiz</a></li>
    <li><a href="/marketplace">Marketplace</a></li>
    <li><a href="/dropshipping">Dropship</a></li>
    <li><a href="/subscription" class="active">Subscription</a></li>
    <li><a href="/cart" class="btn-cart">🛒 Keranjang (<span id="cart-badge">0</span>)</a></li>
  </ul>
</div>

<div class="hero">
  <h1>Subscription 🔁</h1>
  <p>Nikmati layanan eksklusif dengan pembayaran bulanan. Bisa berhenti kapan saja.</p>
  <p style="font-size:13px;margin-top:8px;opacity:.8">Bayar sekali, nikmatin sebulan. Dapat Barcode, bukan Resi.</p>
</div>

<div class="container">
  <h2 style="text-align:center;margin-bottom:6px">Pilih Paket Langganan</h2>
  <p style="text-align:center;color:#777;font-size:14px;margin-bottom:28px">Pilih yang paling pas buat kebutuhan kamu. Semua paket bisa upgrade kapan saja.</p>

  <div class="grid-3">
    <!-- BASIC -->
    <div class="card">
      <h3>Eco Basic</h3>
      <div class="harga">Rp 49.000<small>/bln</small></div>
      <p class="desc">Buat pemula yang baru mulai jualan</p>
      <ul class="fitur">
        <li><b>✅</b> Gratis ongkir 2x/bulan</li>
        <li><b>✅</b> Diskon 5% semua produk</li>
        <li><b>✅</b> Support via chat</li>
      </ul>
      <div class="btn-row">
        <button class="btn-keranjang" onclick="tambahKeranjang('Eco Basic - Subscription',49000,'📦','Subscription')">🛒 + Keranjang</button>
        <button class="btn-beli" style="background:#fff;color:#e41e4a;border:2px solid #e41e4a" onclick="beliSekarang('Eco Basic - Subscription',49000,'Subscription')">Langganan</button>
      </div>
    </div>

    <!-- PREMIUM - TERPOPULER -->
    <div class="card populer">
      <div class="badge-pop">TERPOPULER</div>
      <h3>Eco Premium</h3>
      <div class="harga">Rp 99.000<small>/bln</small></div>
      <p class="desc">Paling banyak dipilih, paling hemat</p>
      <ul class="fitur">
        <li><b>✅</b> Gratis ongkir 10x/bulan</li>
        <li><b>✅</b> Diskon 15% semua produk</li>
        <li><b>✅</b> Akses early sale & flash sale</li>
        <li><b>✅</b> Support prioritas 24 jam</li>
      </ul>
      <div class="btn-row">
        <button class="btn-keranjang" onclick="tambahKeranjang('Eco Premium - Subscription',99000,'⭐','Subscription')">🛒 + Keranjang</button>
        <button class="btn-beli" onclick="beliSekarang('Eco Premium - Subscription',99000,'Subscription')">Langganan</button>
      </div>
    </div>

    <!-- BUSINESS -->
    <div class="card">
      <h3>Eco Business</h3>
      <div class="harga">Rp 199.000<small>/bln</small></div>
      <p class="desc">Buat toko & perusahaan yang udah jalan</p>
      <ul class="fitur">
        <li><b>✅</b> Gratis ongkir unlimited</li>
        <li><b>✅</b> Diskon 25% semua produk</li>
        <li><b>✅</b> Dedicated account manager</li>
        <li><b>✅</b> Laporan penjualan bulanan</li>
      </ul>
      <div class="btn-row">
        <button class="btn-keranjang" onclick="tambahKeranjang('Eco Business - Subscription',199000,'👑','Subscription')">🛒 + Keranjang</button>
        <button class="btn-beli" style="background:#fff;color:#e41e4a;border:2px solid #e41e4a" onclick="beliSekarang('Eco Business - Subscription',199000,'Subscription')">Langganan</button>
      </div>
    </div>
  </div>
  <p class="note">💳 Pembayaran aman via transfer, e-wallet, & kartu. Garansi 7 hari uang kembali.</p>

  <div class="promo-box">
    <h3>Diskon 10.000 — Pelanggan & Mitra Bisnis 🎉</h3>
    <p>Pakai kode <b style="color:#e41e4a">ECOHUB10</b> di Checkout untuk potongan 10% paket langganan kamu.</p>
    <button class="btn-promo" onclick="window.location.href='/tokopedia'">Belanja Dulu →</button>
  </div>

  <div class="trust">
    <span>🔁 Bisa Berhenti Kapan Saja</span>
    <span>📱 Dapat Barcode Otomatis</span>
    <span>🔒 Pembayaran Aman</span>
    <span>⭐ 4.9/5 dari 2.300+ Member</span>
  </div>
</div>

<footer>© 2025 EcoHub — E-Commerce Hub</footer>

<div id="toast">
  <b>✅ Berhasil!</b>
  <div id="toast-isi" style="font-size:13px;margin-top:4px"></div>
  <button onclick="window.location.href='/cart'" style="background:#e41e4a;color:#fff;border:none;padding:7px 12px;border-radius:8px;font-weight:700;margin-top:10px;cursor:pointer">Lihat Keranjang →</button>
  <button onclick="document.getElementById('toast').style.display='none'" style="background:#334155;color:#fff;border:none;padding:7px 12px;border-radius:8px;margin-left:6px;cursor:pointer">Tutup</button>
</div>

<script>
// ===== ECOHUB FINAL - SUBSCRIPTION, GA ADA ALERT HITAM LAGI =====
function getCart(){return JSON.parse(localStorage.getItem('ecohub_cart')||'[]')}
function getCartNotif(){return JSON.parse(localStorage.getItem('ecohub_cart_notif')||'[]')}
function updateBadge(){let c=getCart();let t=c.reduce((a,b)=>a+b.qty,0);let b=document.getElementById('cart-badge');if(b)b.innerText=t}
function showToast(nama,platform){
  document.getElementById('toast-isi').innerHTML='<b>'+nama+'</b> masuk keranjang.<br>Dari: '+platform+'<br>Admin sudah dapat notifnya. Checkout untuk dapat Barcode.';
  document.getElementById('toast').style.display='block';
  setTimeout(()=>{document.getElementById('toast').style.display='none'},4000);
}
function tambahKeranjang(nama,harga,gambar,platform){
  let cart=getCart();
  let ada=cart.find(x=>x.nama===nama);
  if(ada) ada.qty++;
  else cart.push({nama,harga,qty:1,gambar,platform:platform||'Subscription'});
  localStorage.setItem('ecohub_cart',JSON.stringify(cart));
  updateBadge();
  let notif=getCartNotif();
  notif.unshift({id:'CART-'+Date.now().toString().slice(-6),tgl:new Date().toLocaleString('id-ID'),produk:nama,harga:harga,qty:1,gambar:gambar||'🔁',platform:platform||'Subscription',status:'Baru Masuk Keranjang - Belum Checkout',tipe:'KERANJANG'});
  localStorage.setItem('ecohub_cart_notif',JSON.stringify(notif));
  showToast(nama,platform||'Subscription');
}
function beliSekarang(nama,harga,platform){
  // INI KUNCINYA: langsung ke checkout, checkout akan otomatis ganti jadi mode Subscription (Barcode, bukan Resi, tanpa ongkir)
  localStorage.setItem('ecohub_buy_now',JSON.stringify({nama,harga,qty:1,platform:platform||'Subscription'}));
  window.location.href='/checkout?buy=now';
}
updateBadge();
</script>
</body>
</html>