<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dropshipping — Jual Tanpa Stok | EcoHub</title>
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
.how{background:#fff;border-left:4px solid #e41e4a;border-radius:12px;padding:16px 20px;font-size:14px;box-shadow:0 2px 10px rgba(0,0,0,.05);margin-bottom:28px}
.grid-3{display:grid;grid-template-columns:repeat(3,1fr);gap:20px}
.card{background:#fff;border-radius:16px;overflow:hidden;box-shadow:0 4px 16px rgba(0,0,0,.07);display:flex;flex-direction:column;position:relative}
.card:hover{transform:translateY(-4px);box-shadow:0 10px 24px rgba(0,0,0,.12)}
.card img{width:100%;height:200px;object-fit:cover}
.badge{position:absolute;top:12px;left:12px;background:#e41e4a;color:#fff;font-size:11px;font-weight:800;padding:6px 10px;border-radius:20px}
.badge.green{background:#00a651}
.badge.orange{background:#ff7a00}
.card-body{padding:20px;display:flex;flex-direction:column;flex:1}
.card-body h3{font-size:17px}
.price{color:#e41e4a;font-size:20px;font-weight:800;margin:8px 0 4px}
.profit{background:#e6f9ee;color:#00a651;font-size:12px;font-weight:700;padding:6px 10px;border-radius:20px;display:inline-block;margin-bottom:10px}
.card-body p{font-size:13px;color:#777;margin-bottom:4px}
.btn-row{display:flex;gap:8px;margin-top:14px}
.btn-keranjang{flex:1;background:#fff;border:2px solid #e41e4a;color:#e41e4a;padding:11px;border-radius:9px;font-weight:700;font-size:14px;cursor:pointer}
.btn-beli{flex:1;background:#e41e4a;color:#fff;padding:11px;border-radius:9px;font-weight:700;font-size:14px;cursor:pointer;border:none}
.btn-beli:hover{background:#c01038}
.trust{text-align:center;margin-top:36px}
.trust span{background:#fff;padding:10px 18px;border-radius:20px;font-size:13px;font-weight:700;box-shadow:0 2px 8px rgba(0,0,0,.06);display:inline-block;margin:4px}
footer{text-align:center;padding:22px;background:#111;color:#aaa;font-size:14px;margin-top:20px}
#toast{position:fixed;top:80px;right:20px;background:#0b0b26;color:#fff;padding:16px 20px;border-radius:16px;box-shadow:0 15px 35px rgba(0,0,0,.3);z-index:9999;display:none;max-width:320px}
#toast b{color:#fde68a}
@media(max-width:850px){.grid-3{grid-template-columns:1fr}.navbar{flex-direction:column;gap:10px}}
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
    <li><a href="/dropshipping" class="active">Dropship</a></li>
    <li><a href="/subscription">Subscription</a></li>
    <li><a href="/cart" class="btn-cart">🛒 Keranjang (<span id="cart-badge">0</span>)</a></li>
  </ul>
</div>

<div class="hero">
  <h1>Dropshipping — Jual Tanpa Stok</h1>
  <p>Anda jual, supplier yang kirim. Modal nol, untung jalan terus.</p>
</div>

<div class="container">
  <div class="how">💡 <b>Cara Kerja:</b> Ketika ada order, sistem otomatis meneruskan pesanan ke supplier. Supplier kirim langsung ke customer atas nama toko Anda. Anda gak perlu stok, gak perlu packing!</div>

  <h2 style="margin-bottom:18px">Produk Drop-ready 🔥</h2>

  <div class="grid-3">
    <div class="card">
      <div class="badge">🔥 BEST SELLER</div>
      <img src="https://images.unsplash.com/photo-1609091839311-d5365f9ff1c5?w=600" alt="Powerbank">
      <div class="card-body">
        <h3>Powerbank 20000mAh</h3>
        <div class="price">Rp 175.000</div>
        <span class="profit">💰 Untung kamu: Rp 45.000 / produk</span>
        <p>📦 Stok supplier: 500 unit</p>
        <p>🏭 Supplier: Shenzhen Electronics</p>
        <div class="btn-row">
          <button class="btn-keranjang" onclick="tambahKeranjang('Powerbank 20000mAh',175000,'🔋','Dropship - Shenzhen Electronics')">🛒 + Keranjang</button>
          <button class="btn-beli" onclick="beliSekarang('Powerbank 20000mAh',175000,'Dropship - Shenzhen Electronics')">Pesan →</button>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="badge green">✅ STOK AMAN</div>
      <img src="https://images.unsplash.com/photo-1579586337278-3befd40fd17a?w=600" alt="Smartwatch">
      <div class="card-body">
        <h3>Smartwatch Sport</h3>
        <div class="price">Rp 320.000</div>
        <span class="profit">💰 Untung kamu: Rp 80.000 / produk</span>
        <p>📦 Stok supplier: 500 unit</p>
        <p>🏭 Supplier: TechGlobal Co.</p>
        <div class="btn-row">
          <button class="btn-keranjang" onclick="tambahKeranjang('Smartwatch Sport',320000,'⌚','Dropship - TechGlobal Co.')">🛒 + Keranjang</button>
          <button class="btn-beli" onclick="beliSekarang('Smartwatch Sport',320000,'Dropship - TechGlobal Co.')">Pesan →</button>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="badge orange">⚡ LARIS 2.000+ TERJUAL</div>
      <img src="https://images.unsplash.com/photo-1615526675159-e248c3021d3f?w=600" alt="Kabel">
      <div class="card-body">
        <h3>Kabel USB-C Fast</h3>
        <div class="price">Rp 45.000</div>
        <span class="profit">💰 Untung kamu: Rp 15.000 / produk</span>
        <p>📦 Stok supplier: 2.000 unit</p>
        <p>🏭 Supplier: CableMaster</p>
        <div class="btn-row">
          <button class="btn-keranjang" onclick="tambahKeranjang('Kabel USB-C Fast',45000,'🔌','Dropship - CableMaster')">🛒 + Keranjang</button>
          <button class="btn-beli" onclick="beliSekarang('Kabel USB-C Fast',45000,'Dropship - CableMaster')">Pesan →</button>
        </div>
      </div>
    </div>
  </div>

  <div class="trust">
    <span>🚚 Supplier Kirim 1x24 Jam</span>
    <span>🔒 Tanpa Modal Stok</span>
    <span>↩️ Garansi Retur 7 Hari</span>
    <span>⭐ Rating Supplier 4.9/5</span>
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
// ===== ECOHUB FINAL - 1 SCRIPT AJA, GA ADA ALERT HITAM LAGI =====
function getCart(){return JSON.parse(localStorage.getItem('ecohub_cart')||'[]')}
function getCartNotif(){return JSON.parse(localStorage.getItem('ecohub_cart_notif')||'[]')}
function updateBadge(){let c=getCart();let t=c.reduce((a,b)=>a+b.qty,0);let b=document.getElementById('cart-badge');if(b)b.innerText=t}
function showToast(nama,platform){
  document.getElementById('toast-isi').innerHTML='<b>'+nama+'</b> masuk keranjang.<br>Dari: '+platform+'<br>Admin sudah dapat notifnya. Supplier akan kirim setelah checkout.';
  document.getElementById('toast').style.display='block';
  setTimeout(()=>{document.getElementById('toast').style.display='none'},4000);
}
function tambahKeranjang(nama,harga,gambar,platform){
  let cart=getCart();
  let ada=cart.find(x=>x.nama===nama);
  if(ada) ada.qty++;
  else cart.push({nama,harga,qty:1,gambar,platform:platform||'Dropship'});
  localStorage.setItem('ecohub_cart',JSON.stringify(cart));
  updateBadge();
  let notif=getCartNotif();
  notif.unshift({id:'CART-'+Date.now().toString().slice(-6),tgl:new Date().toLocaleString('id-ID'),produk:nama,harga:harga,qty:1,gambar:gambar||'🛒',platform:platform||'Dropship',status:'Baru Masuk Keranjang - Belum Checkout',tipe:'KERANJANG'});
  localStorage.setItem('ecohub_cart_notif',JSON.stringify(notif));
  showToast(nama,platform||'Dropship');
}
function beliSekarang(nama,harga,platform){
  localStorage.setItem('ecohub_buy_now',JSON.stringify({nama,harga,qty:1,platform:platform||'Dropship'}));
  window.location.href='/checkout?buy=now';
}
updateBadge();
</script>
</body>
</html>