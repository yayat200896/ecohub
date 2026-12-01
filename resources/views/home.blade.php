<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>EcoHub — Business to Consumer & Business to Business</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',Arial,sans-serif}
body{background:#f6f7fb;color:#222;line-height:1.6}
a{text-decoration:none;color:inherit}
.navbar{display:flex;justify-content:space-between;align-items:center;padding:14px 40px;background:#0f0f2a;position:sticky;top:0;z-index:100;flex-wrap:wrap;gap:10px}
.navbar .logo{font-size:22px;font-weight:800;color:#e41e4a}
.navbar .logo span{color:#fff}
.navbar ul{list-style:none;display:flex;gap:16px;flex-wrap:wrap;align-items:center}
.navbar ul li a{color:#fff;font-weight:600;font-size:14px}
.navbar ul li a:hover{color:#ff4d6d}
.navbar ul li a.active{color:#fff;border-bottom:3px solid #e41e4a;padding-bottom:4px}
.btn-checkout{background:#e41e4a!important;color:#fff!important;padding:8px 16px;border-radius:999px}
.btn-admin{background:#fff!important;color:#e41e4a!important;padding:8px 16px;border-radius:999px;font-weight:800}
.hero{text-align:center;color:#fff;padding:56px 20px;background:linear-gradient(90deg,#2a0a2e,#e41e4a 60%,#ff7a00)}
.hero h1{font-size:36px;margin-bottom:8px}
.hero h1 span{color:#fde68a}
.hero p{opacity:.9}
.promo{display:inline-block;background:rgba(255,255,255,.18);padding:6px 14px;border-radius:999px;font-size:12px;font-weight:700;margin-bottom:12px}
.search-box{max-width:520px;margin:20px auto 0;display:flex;background:#fff;border-radius:30px;overflow:hidden;padding:4px}
.search-box input{flex:1;border:none;outline:none;padding:12px 16px;font-size:14px}
.search-box button{background:#e41e4a;color:#fff;border:none;padding:0 22px;border-radius:30px;font-weight:700;cursor:pointer}
.hero-btns{display:flex;gap:10px;justify-content:center;margin-top:18px;flex-wrap:wrap}
.hero-btns a{background:#fff;color:#e41e4a;padding:10px 20px;border-radius:30px;font-weight:800;font-size:14px}
.hero-btns a.outline{background:transparent;color:#fff;border:2px solid #fff}
.container{max-width:1100px;margin:0 auto;padding:32px 20px}
.stats-card{background:#fff;border-radius:16px;padding:20px;display:flex;justify-content:space-between;flex-wrap:wrap;gap:16px;box-shadow:0 4px 16px rgba(0,0,0,.07);text-align:center;margin-bottom:28px}
.stats-card div{flex:1;min-width:140px}
.stats-card b{font-size:22px;display:block}
.stats-card span{font-size:12px;color:#888}
.grid-2{display:grid;grid-template-columns:1fr 1fr;gap:20px}
.grid-3{display:grid;grid-template-columns:repeat(3,1fr);gap:20px;margin-top:20px}
.card{background:#fff;border-radius:16px;overflow:hidden;box-shadow:0 4px 16px rgba(0,0,0,.07);display:flex;flex-direction:column;position:relative}
.card:hover{transform:translateY(-4px);box-shadow:0 10px 24px rgba(0,0,0,.12)}
.card img{width:100%;height:180px;object-fit:cover}
.badge{position:absolute;top:12px;left:12px;background:#e41e4a;color:#fff;font-size:11px;font-weight:800;padding:6px 10px;border-radius:20px}
.badge.orange{background:#ff7a00}
.card-body{padding:18px;display:flex;flex-direction:column;flex:1}
.card-body h3{font-size:17px}
.card-body p{font-size:13px;color:#777;margin:6px 0}
.price{color:#e41e4a;font-size:19px;font-weight:800}
.old{font-size:13px;color:#aaa;text-decoration:line-through;margin-left:6px}
.btn-row{display:flex;gap:8px;margin-top:12px}
.btn-keranjang{flex:1;background:#fff;border:2px solid #e41e4a;color:#e41e4a;padding:11px;border-radius:9px;font-weight:700;font-size:14px;cursor:pointer}
.btn-beli{flex:1;background:#e41e4a;color:#fff;padding:11px;border-radius:9px;font-weight:700;font-size:14px;cursor:pointer;border:none}
.section-title{display:flex;justify-content:space-between;align-items:center;margin:32px 0 8px}
.section-title a{color:#e41e4a;font-weight:700;font-size:14px}
.trust{text-align:center;margin-top:32px}
.trust span{background:#fff;padding:10px 18px;border-radius:20px;font-size:13px;font-weight:700;box-shadow:0 2px 8px rgba(0,0,0,.06);display:inline-block;margin:4px}
footer{text-align:center;padding:22px;background:#111;color:#aaa;font-size:14px;margin-top:20px}
footer a{color:#fff;font-weight:700}
#toast{position:fixed;top:80px;right:20px;background:#0b0b26;color:#fff;padding:16px 20px;border-radius:16px;box-shadow:0 15px 35px rgba(0,0,0,.3);z-index:9999;display:none;max-width:320px}
#toast b{color:#fde68a}
@media(max-width:850px){.grid-2,.grid-3{grid-template-columns:1fr}.navbar{flex-direction:column}.hero h1{font-size:28px}}
</style>
</head>
<body>

<div class="navbar">
  <div class="logo">🛍️ Eco<span>Hub</span></div>
  <ul>
    <li><a href="/" class="active">Home</a></li>
    <li><a href="/tokopedia">Tokopedia</a></li>
    <li><a href="/mbizmarket">Mbizmarket</a></li>
    <li><a href="/marketplace">Marketplace</a></li>
    <li><a href="/dropshipping">Dropship</a></li>
    <li><a href="/subscription">Subscription</a></li>
    <li><a href="/cart" class="btn-checkout">🛒 Keranjang (<span id="cart-badge">0</span>)</a></li>
    <li><a href="/pesanan-saya" style="color:#fde68a">📦 Pesanan Saya</a></li>
    <li><a href="/admin-login" id="btn-admin" class="btn-admin">🔐 Admin <span id="admin-badge" style="background:#e41e4a;color:#fff;padding:2px 7px;border-radius:999px;font-size:11px;display:none">0</span></a></li>
  </ul>
</div>

<div class="hero">
  <div class="promo">✨ GRATIS ONGKIR HARI INI • KODE: ECOHUB10</div>
  <h1>Selamat Datang di <span>EcoHub</span></h1>
  <p>Platform Business to Consumer & Business to Business<br>Satu tempat untuk belanja, grosir, dropship & langganan.</p>
  <div class="search-box">
    <input type="text" id="cari-home" placeholder="Cari produk, toko, atau kebutuhan bisnis kamu..." oninput="cariHome()">
    <button onclick="cariHome()">Cari 🔍</button>
  </div>
  <div class="hero-btns">
    <a href="/tokopedia">Jelajahi Produk →</a>
    <a href="/tokopedia" class="outline">Belanja B2C</a>
    <a href="/admin-login" class="outline">🔐 Masuk Admin</a>
  </div>
</div>

<div class="container">
  <div class="stats-card">
    <div><b>10.000+</b><span>Produk Terjual</span></div>
    <div><b>1.200+</b><span>Toko Terpercaya</span></div>
    <div><b>⭐ 4.9 / 5.0</b><span>Rating Pembeli</span></div>
    <div><b>🚚 24 Jam</b><span>Pengiriman Cepat</span></div>
  </div>

  <div class="section-title"><h2>2 Jenis E-Commerce</h2><a href="/marketplace">Lihat Semua →</a></div>
  <p style="font-size:14px;color:#777">Pilih sesuai kebutuhan bisnis kamu.</p>
  <div class="grid-2" style="margin-top:16px">
    <div class="card">
      <div class="badge">PALING LARIS</div>
      <img src="https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=800" alt="Tokopedia">
      <div class="card-body">
        <small style="color:#888;font-weight:700;font-size:11px">BUSINESS TO CONSUMER</small>
        <h3>Tokopedia</h3>
        <p>Transaksi langsung dari bisnis ke konsumen akhir. Cepat, aman, gratis ongkir member.</p>
        <div class="btn-row">
          <button class="btn-keranjang" onclick="window.location.href='/tokopedia'">Lihat Produk</button>
          <button class="btn-beli" onclick="window.location.href='/tokopedia'">Belanja →</button>
        </div>
      </div>
    </div>
    <div class="card">
      <div class="badge orange">HARGA GROSIR</div>
      <img src="https://images.unsplash.com/photo-1553413077-190dd305871c?w=800" alt="Mbizmarket">
      <div class="card-body">
        <small style="color:#888;font-weight:700;font-size:11px">BUSINESS TO BUSINESS</small>
        <h3>Mbizmarket</h3>
        <p>Transaksi antar bisnis dengan harga grosir & kontrak. Makin banyak, makin hemat.</p>
        <div class="btn-row">
          <button class="btn-keranjang" onclick="window.location.href='/mbizmarket'">Lihat Grosir</button>
          <button class="btn-beli" onclick="window.location.href='/mbizmarket'">Grosir →</button>
        </div>
      </div>
    </div>
  </div>

  <div class="section-title"><h2>Produk Pilihan Hari Ini</h2><a href="/marketplace">Semua Produk →</a></div>
  <div class="grid-3" id="list-home">
    <div class="card" data-nama="Kaos Premium">
      <div class="badge">-20% DISKON</div>
      <img src="https://down-id.img.susercontent.com/file/id-11134207-81ztp-msdm4snfidjdc2" alt="Kaos">
      <div class="card-body"><h3>Kaos Premium</h3><p>⭐ 4.9 | Terjual 1.200+ • EcoShop - Tokopedia</p><div><span class="price">Rp 150.000</span><span class="old">Rp 188.000</span></div>
      <div class="btn-row"><button class="btn-keranjang" onclick="tambahKeranjang('Kaos Premium',150000,'👕','EcoShop - Tokopedia')">🛒 + Keranjang</button><button class="btn-beli" onclick="beliSekarang('Kaos Premium',150000,'EcoShop - Tokopedia')">Beli Sekarang →</button></div></div>
    </div>
    <div class="card" data-nama="Sneakers Urban">
      <div class="badge orange">🔥 BEST SELLER</div>
      <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=600" alt="Sneakers">
      <div class="card-body"><h3>Sneakers Urban</h3><p>⭐ 4.8 | Terjual 850+ • EcoShop - Tokopedia</p><div><span class="price">Rp 450.000</span><span class="old">Rp 550.000</span></div>
      <div class="btn-row"><button class="btn-keranjang" onclick="tambahKeranjang('Sneakers Urban',450000,'👟','EcoShop - Tokopedia')">🛒 + Keranjang</button><button class="btn-beli" onclick="beliSekarang('Sneakers Urban',450000,'EcoShop - Tokopedia')">Beli Sekarang →</button></div></div>
    </div>
    <div class="card" data-nama="Headphone Bluetooth">
      <div class="badge">🔥 BEST SELLER</div>
      <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=600" alt="Headphone">
      <div class="card-body"><h3>Headphone Bluetooth</h3><p>⭐ 4.8 | Terjual 1.500+ • Marketplace - Audio Store</p><div><span class="price">Rp 350.000</span><span class="old">Rp 420.000</span></div>
      <div class="btn-row"><button class="btn-keranjang" onclick="tambahKeranjang('Headphone Bluetooth',350000,'🎧','Marketplace - Audio Store')">🛒 + Keranjang</button><button class="btn-beli" onclick="beliSekarang('Headphone Bluetooth',350000,'Marketplace - Audio Store')">Beli Sekarang →</button></div></div>
    </div>
  </div>
  <p id="tidak-ketemu" style="display:none;text-align:center;color:#888;margin-top:20px">😢 Produk tidak ketemu. Coba kata lain ya!</p>

  <div class="grid-3" style="margin-top:20px">
    <div class="card" style="padding:20px;text-align:center"><h3>🏪 Marketplace</h3><p>1.200+ Toko dalam 1 tempat. Bandingin harga, pilih yang paling hemat.</p><button class="btn-beli" style="margin-top:10px" onclick="window.location.href='/marketplace'">Buka Marketplace →</button></div>
    <div class="card" style="padding:20px;text-align:center"><h3>📦 Dropship</h3><p>Jual tanpa stok. Kamu jual, supplier yang kirim. Untung langsung masuk.</p><button class="btn-beli" style="margin-top:10px" onclick="window.location.href='/dropshipping'">Buka Dropship →</button></div>
    <div class="card" style="padding:20px;text-align:center"><h3>🔁 Subscription</h3><p>Langganan hemat 20%. Bayar sekali, nikmatin sebulan. Dapat Barcode.</p><button class="btn-beli" style="margin-top:10px" onclick="window.location.href='/subscription'">Langganan →</button></div>
  </div>

  <div class="trust">
    <span>🚚 Gratis Ongkir Member</span>
    <span>↩️ Retur 7 Hari</span>
    <span>🔒 Pembayaran Aman</span>
    <span>⭐ 4.9/5 dari 2.300+ Ulasan</span>
  </div>
</div>

<footer>© 2025 EcoHub — E-Commerce Hub | <a href="/admin-login">🔐 Login Admin</a> | <a href="/pesanan-saya">📦 Pesanan Saya</a> | <a href="/cart">🛒 Keranjang</a></footer>

<div id="toast">
  <b>✅ Berhasil!</b>
  <div id="toast-isi" style="font-size:13px;margin-top:4px"></div>
  <button onclick="window.location.href='/cart'" style="background:#e41e4a;color:#fff;border:none;padding:7px 12px;border-radius:8px;font-weight:700;margin-top:10px;cursor:pointer">Lihat Keranjang →</button>
  <button onclick="document.getElementById('toast').style.display='none'" style="background:#334155;color:#fff;border:none;padding:7px 12px;border-radius:8px;margin-left:6px;cursor:pointer">Tutup</button>
</div>

<script>
// ===== ECOHUB FINAL HOME - ADA ADMIN + KERANJANG + TOAST =====
function getCart(){return JSON.parse(localStorage.getItem('ecohub_cart')||'[]')}
function getCartNotif(){return JSON.parse(localStorage.getItem('ecohub_cart_notif')||'[]')}
function updateBadgeHome(){
  let cart=getCart(); let t=cart.reduce((a,b)=>a+b.qty,0);
  let b=document.getElementById('cart-badge'); if(b) b.innerText=t;
  // Kalau admin udah login, tombol berubah jadi Dashboard
  if(localStorage.getItem('ecohub_admin')==='login'){
    let btn=document.getElementById('btn-admin');
    if(btn){ btn.innerHTML='📊 Dashboard Admin'; btn.href='/admin-dashboard'; }
  }
  // Badge pesanan baru buat admin
  let orders=JSON.parse(localStorage.getItem('ecohub_orders')||'[]');
  let carts=getCartNotif();
  let baru=orders.filter(o=>o.status.includes('Menunggu')).length + carts.length;
  let ab=document.getElementById('admin-badge');
  if(ab && baru>0){ ab.innerText=baru; ab.style.display='inline-block'; }
}
function showToast(nama,platform){
  document.getElementById('toast-isi').innerHTML='<b>'+nama+'</b> masuk keranjang.<br>Dari: '+platform+'<br>Admin sudah dapat notifnya.';
  document.getElementById('toast').style.display='block';
  setTimeout(()=>{document.getElementById('toast').style.display='none'},4000);
}
function tambahKeranjang(nama,harga,gambar,platform){
  let cart=getCart();
  let ada=cart.find(x=>x.nama===nama);
  if(ada) ada.qty++;
  else cart.push({nama,harga,qty:1,gambar,platform:platform||'EcoHub'});
  localStorage.setItem('ecohub_cart',JSON.stringify(cart));
  updateBadgeHome();
  let notif=getCartNotif();
  notif.unshift({id:'CART-'+Date.now().toString().slice(-6),tgl:new Date().toLocaleString('id-ID'),produk:nama,harga:harga,qty:1,gambar:gambar||'🛒',platform:platform||'EcoHub',status:'Baru Masuk Keranjang - Belum Checkout',tipe:'KERANJANG'});
  localStorage.setItem('ecohub_cart_notif',JSON.stringify(notif));
  showToast(nama,platform||'EcoHub');
}
function beliSekarang(nama,harga,platform){
  localStorage.setItem('ecohub_buy_now',JSON.stringify({nama,harga,qty:1,platform:platform||'EcoHub'}));
  window.location.href='/checkout?buy=now';
}
function cariHome(){
  let q=document.getElementById('cari-home').value.toLowerCase();
  let cards=document.querySelectorAll('#list-home .card');
  let ketemu=0;
  cards.forEach(c=>{
    if(c.dataset.nama.toLowerCase().includes(q)){c.style.display='flex';ketemu++} else {c.style.display='none'}
  });
  document.getElementById('tidak-ketemu').style.display=ketemu===0?'block':'none';
  // Kalau cari produk lain yang ga ada di Home, lempar ke Tokopedia
  if(q.length>3 && ketemu===0){
    // biarin aja tampil "tidak ketemu", jangan alert
  }
}
updateBadgeHome();
setInterval(updateBadgeHome,3000);
</script>
</body>
</html>