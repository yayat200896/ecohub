<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Marketplace — Multi-Vendor | EcoHub</title>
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
.search-box{max-width:500px;margin:20px auto 0;display:flex;background:#fff;border-radius:30px;overflow:hidden;padding:4px}
.search-box input{flex:1;border:none;outline:none;padding:12px 16px;font-size:14px}
.search-box button{background:#0f0f2a;color:#fff;border:none;padding:0 22px;border-radius:30px;font-weight:700;cursor:pointer}
.stats{display:flex;gap:16px;justify-content:center;margin-top:22px;flex-wrap:wrap}
.stats div{background:rgba(255,255,255,.15);padding:10px 18px;border-radius:12px;text-align:center}
.stats b{font-size:18px;display:block} .stats span{font-size:12px;opacity:.9}
.container{max-width:1100px;margin:0 auto;padding:32px 20px}
.filters{display:flex;gap:10px;flex-wrap:wrap;justify-content:center;margin-bottom:28px}
.filters span{background:#fff;padding:8px 16px;border-radius:20px;font-size:13px;font-weight:700;box-shadow:0 2px 8px rgba(0,0,0,.06);cursor:pointer}
.filters span.active{background:#e41e4a;color:#fff}
.grid-3{display:grid;grid-template-columns:repeat(3,1fr);gap:20px}
.card{background:#fff;border-radius:16px;overflow:hidden;box-shadow:0 4px 16px rgba(0,0,0,.07);display:flex;flex-direction:column;position:relative}
.card:hover{transform:translateY(-4px);box-shadow:0 10px 24px rgba(0,0,0,.12)}
.card img{width:100%;height:210px;object-fit:cover}
.badge{position:absolute;top:12px;left:12px;background:#e41e4a;color:#fff;font-size:11px;font-weight:800;padding:6px 10px;border-radius:20px}
.badge.green{background:#00a651} .badge.orange{background:#ff7a00} .badge.blue{background:#0f2a5a}
.card-body{padding:18px;display:flex;flex-direction:column;flex:1}
.vendor{display:flex;align-items:center;gap:6px;font-size:12px;color:#777;margin-bottom:6px}
.vendor b{color:#222} .verif{color:#00a651;font-weight:800}
.card-body h3{font-size:16px}
.rating{font-size:13px;color:#777;margin:6px 0}
.price{color:#e41e4a;font-size:19px;font-weight:800}
.old{font-size:13px;color:#aaa;text-decoration:line-through;margin-left:6px}
.btn-row{display:flex;gap:8px;margin-top:12px}
.btn-keranjang{flex:1;background:#fff;border:2px solid #e41e4a;color:#e41e4a;padding:11px;border-radius:9px;font-weight:700;font-size:14px;cursor:pointer}
.btn-beli{flex:1;background:#e41e4a;color:#fff;padding:11px;border-radius:9px;font-weight:700;font-size:14px;border:none;cursor:pointer}
.btn-beli:hover{background:#c01038}
.cta{background:#fff;border-radius:16px;padding:24px;text-align:center;box-shadow:0 4px 16px rgba(0,0,0,.07);margin-top:32px}
.cta h3{font-size:19px} .cta p{font-size:14px;color:#777;margin:6px 0 14px}
.btn-outline{border:2px solid #e41e4a;color:#e41e4a;background:#fff;padding:10px 22px;border-radius:30px;font-weight:800;cursor:pointer}
.trust{text-align:center;margin-top:24px}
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
    <li><a href="/marketplace" class="active">Marketplace</a></li>
    <li><a href="/dropshipping">Dropship</a></li>
    <li><a href="/subscription">Subscription</a></li>
    <li><a href="/cart" class="btn-cart">🛒 Keranjang (<span id="cart-badge">0</span>)</a></li>
  </ul>
</div>

<div class="hero">
  <h1>Marketplace — Multi-Vendor 🏪</h1>
  <p>Ratusan penjual, jutaan produk dalam satu platform. Semua terverifikasi!</p>
  <div class="search-box">
    <input type="text" id="cari" placeholder="Cari produk / nama toko..." oninput="cari()">
    <button onclick="cari()">Cari</button>
  </div>
  <div class="stats">
    <div><b>1.200+</b><span>Vendor Terverifikasi</span></div>
    <div><b>50.000+</b><span>Produk</span></div>
    <div><b>4.8/5</b><span>Rating Marketplace</span></div>
  </div>
</div>

<div class="container">
  <div class="filters">
    <span class="active" onclick="filterKategori('semua',this)">🔥 Semua</span>
    <span onclick="filterKategori('elektronik',this)">🎧 Elektronik</span>
    <span onclick="filterKategori('fashion',this)">👕 Fashion</span>
    <span onclick="filterKategori('rumah',this)">🏠 Rumah</span>
    <span onclick="filterKategori('olahraga',this)">👟 Olahraga</span>
    <span onclick="filterKategori('edukasi',this)">📚 Edukasi</span>
  </div>

  <h2 style="margin-bottom:18px">Produk dari Berbagai Vendor</h2>
  <div class="grid-3" id="list-produk">
    <div class="card" data-nama="Headphone Bluetooth" data-toko="Audio Store" data-kategori="elektronik">
      <div class="badge">🔥 BEST SELLER</div>
      <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=600" alt="Headphone">
      <div class="card-body">
        <div class="vendor">🏪 <b>Audio Store</b> <span class="verif">✔ Terverifikasi</span> • Jakarta</div>
        <h3>Headphone Bluetooth</h3>
        <div class="rating">⭐ 4.8 | Terjual 1.500+</div>
        <div><span class="price">Rp 350.000</span><span class="old">Rp 420.000</span></div>
        <div class="btn-row">
          <button class="btn-keranjang" onclick="tambahKeranjang('Headphone Bluetooth',350000,'🎧','Marketplace - Audio Store')">🛒 + Keranjang</button>
          <button class="btn-beli" onclick="beliSekarang('Headphone Bluetooth',350000,'Marketplace - Audio Store')">Beli Sekarang →</button>
        </div>
      </div>
    </div>

    <div class="card" data-nama="Headphone Bluetooth" data-toko="Audio Store" data-kategori="elektronik">
      <div class="badge">🔥 BEST SELLER</div>
      <img src="https://cdn.ruparupa.io/fit-in/400x400/filters:format(webp)/filters:quality(90)/ruparupa-com/image/upload/Products/10564886_8.jpg" alt="Headphone">
      <div class="card-body">
        <div class="vendor">🏪 <b>Audio Store</b> <span class="verif">✔ Terverifikasi</span> • Jakarta</div>
        <h3>Coffe Maker</h3>
        <div class="rating">⭐ 4.8 | Terjual 1.500+</div>
        <div><span class="price">Rp 750.000</span><span class="old">Rp 420.000</span></div>
        <div class="btn-row">
          <button class="btn-keranjang" onclick="tambahKeranjang('Headphone Bluetooth',350000,'🎧','Marketplace - Audio Store')">🛒 + Keranjang</button>
          <button class="btn-beli" onclick="beliSekarang('Headphone Bluetooth',350000,'Marketplace - Audio Store')">Beli Sekarang →</button>
        </div>
      </div>
    </div>

    <div class="card" data-nama="Headphone Bluetooth" data-toko="Audio Store" data-kategori="elektronik">
      <div class="badge">🔥 BEST SELLER</div>
      <img src="https://gw.alicdn.com/imgextra/i4/2209967018194/O1CN01Xur3yF2AOuSgsm0HG_!!2209967018194.jpg" alt="Headphone">
      <div class="card-body">
        <div class="vendor">🏪 <b>Audio Store</b> <span class="verif">✔ Terverifikasi</span> • Jakarta</div>
        <h3>Strika Uap Honnly</h3>
        <div class="rating">⭐ 4.8 | Terjual 1.500+</div>
        <div><span class="price">Rp 350.000</span><span class="old">Rp 420.000</span></div>
        <div class="btn-row">
          <button class="btn-keranjang" onclick="tambahKeranjang('Headphone Bluetooth',350000,'🎧','Marketplace - Audio Store')">🛒 + Keranjang</button>
          <button class="btn-beli" onclick="beliSekarang('Headphone Bluetooth',350000,'Marketplace - Audio Store')">Beli Sekarang →</button>
        </div>
      </div>
    </div>

    <div class="card" data-nama="Headphone Bluetooth" data-toko="Audio Store" data-kategori="elektronik">
      <div class="badge">🔥 BEST SELLER</div>
      <img src="https://down-id.img.susercontent.com/file/b4e2826bd72e7c26e35301d637d37773" alt="Headphone">
      <div class="card-body">
        <div class="vendor">🏪 <b>Audio Store</b> <span class="verif">✔ Terverifikasi</span> • Jakarta</div>
        <h3>Hand Mixer</h3>
        <div class="rating">⭐ 4.8 | Terjual 1.500+</div>
        <div><span class="price">Rp 350.000</span><span class="old">Rp 420.000</span></div>
        <div class="btn-row">
          <button class="btn-keranjang" onclick="tambahKeranjang('Headphone Bluetooth',350000,'🎧','Marketplace - Audio Store')">🛒 + Keranjang</button>
          <button class="btn-beli" onclick="beliSekarang('Headphone Bluetooth',350000,'Marketplace - Audio Store')">Beli Sekarang →</button>
        </div>
      </div>
    </div>

    <div class="card" data-nama="Headphone Bluetooth" data-toko="Audio Store" data-kategori="elektronik">
      <div class="badge">🔥 BEST SELLER</div>
      <img src="https://cdn.ruparupa.io/fit-in/850x850/filters:format(webp)/filters:watermark(content.ruparupa.io,products/wm/rr.png,0,-0,0,100,100)/ruparupa-com/image/upload/Products/10509783_1.jpg" alt="Headphone">
      <div class="card-body">
        <div class="vendor">🏪 <b>Audio Store</b> <span class="verif">✔ Terverifikasi</span> • Jakarta</div>
        <h3>Blender Glinder</h3>
        <div class="rating">⭐ 4.8 | Terjual 1.500+</div>
        <div><span class="price">Rp 250.000</span><span class="old">Rp 420.000</span></div>
        <div class="btn-row">
          <button class="btn-keranjang" onclick="tambahKeranjang('Headphone Bluetooth',350000,'🎧','Marketplace - Audio Store')">🛒 + Keranjang</button>
          <button class="btn-beli" onclick="beliSekarang('Headphone Bluetooth',350000,'Marketplace - Audio Store')">Beli Sekarang →</button>
        </div>
      </div>
    </div>

    <div class="card" data-nama="Headphone Bluetooth" data-toko="Audio Store" data-kategori="elektronik">
      <div class="badge">🔥 BEST SELLER</div>
      <img src="https://down-id.img.susercontent.com/file/dcda8b952214202349170709622a0421" alt="Headphone">
      <div class="card-body">
        <div class="vendor">🏪 <b>Audio Store</b> <span class="verif">✔ Terverifikasi</span> • Jakarta</div>
        <h3>New Phillips Magic Com</h3>
        <div class="rating">⭐ 4.8 | Terjual 1.500+</div>
        <div><span class="price">Rp 250.000</span><span class="old">Rp 420.000</span></div>
        <div class="btn-row">
          <button class="btn-keranjang" onclick="tambahKeranjang('Headphone Bluetooth',350000,'🎧','Marketplace - Audio Store')">🛒 + Keranjang</button>
          <button class="btn-beli" onclick="beliSekarang('Headphone Bluetooth',350000,'Marketplace - Audio Store')">Beli Sekarang →</button>
        </div>
      </div>
    </div>


    <div class="card" data-nama="Kemeja Flanel Premium" data-toko="FashionID" data-kategori="fashion">
      <div class="badge orange">🆕 BARU</div>
      <img src="https://images.unsplash.com/photo-1596755094514-f87e34085b2c?w=600" alt="Kemeja">
      <div class="card-body">
        <div class="vendor">🏪 <b>FashionID</b> <span class="verif">✔ Terverifikasi</span> • Bandung</div>
        <h3>Kemeja Flanel Premium</h3>
        <div class="rating">⭐ 4.7 | Terjual 820+</div>
        <div><span class="price">Rp 180.000</span><span class="old">Rp 220.000</span></div>
        <div class="btn-row">
          <button class="btn-keranjang" onclick="tambahKeranjang('Kemeja Flanel Premium',180000,'👕','Marketplace - FashionID')">🛒 + Keranjang</button>
          <button class="btn-beli" onclick="beliSekarang('Kemeja Flanel Premium',180000,'Marketplace - FashionID')">Beli Sekarang →</button>
        </div>
      </div>
    </div>

    <div class="card" data-nama="Kemeja Flanel Premium" data-toko="FashionID" data-kategori="fashion">
      <div class="badge orange">🆕 BARU</div>
      <img src="https://ribsgold.com/wp-content/uploads/2026/05/MJB00011-copy-1-scaled.jpg" alt="Kemeja">
      <div class="card-body">
        <div class="vendor">🏪 <b>FashionID</b> <span class="verif">✔ Terverifikasi</span> • Bandung</div>
        <h3>Kemeja Flanel Shadow Plaid</h3>
        <div class="rating">⭐ 4.8 | Terjual 820+</div>
        <div><span class="price">Rp 280.000</span><span class="old">Rp 220.000</span></div>
        <div class="btn-row">
          <button class="btn-keranjang" onclick="tambahKeranjang('Kemeja Flanel Premium',180000,'👕','Marketplace - FashionID')">🛒 + Keranjang</button>
          <button class="btn-beli" onclick="beliSekarang('Kemeja Flanel Premium',180000,'Marketplace - FashionID')">Beli Sekarang →</button>
        </div>
      </div>
    </div>

    <div class="card" data-nama="Kemeja Flanel Premium" data-toko="FashionID" data-kategori="fashion">
      <div class="badge orange">🆕 BARU</div>
      <img src="https://image.uniqlo.com/UQ/ST3/id/imagesgoods/481224/sub/idgoods_481224_sub3_3x4.jpg?width=600" alt="Kemeja">
      <div class="card-body">
        <div class="vendor">🏪 <b>FashionID</b> <span class="verif">✔ Terverifikasi</span> • Bandung</div>
        <h3>Kemeja Flanel Uniqlo</h3>
        <div class="rating">⭐ 4.7 | Terjual 820+</div>
        <div><span class="price">Rp 180.000</span><span class="old">Rp 220.000</span></div>
        <div class="btn-row">
          <button class="btn-keranjang" onclick="tambahKeranjang('Kemeja Flanel Premium',180000,'👕','Marketplace - FashionID')">🛒 + Keranjang</button>
          <button class="btn-beli" onclick="beliSekarang('Kemeja Flanel Premium',180000,'Marketplace - FashionID')">Beli Sekarang →</button>
        </div>
      </div>
    </div>

    <div class="card" data-nama="Kemeja Flanel Premium" data-toko="FashionID" data-kategori="fashion">
      <div class="badge orange">🆕 BARU</div>
      <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRIjlFeyxRjxnERy7K2TjtIp31iaKaLbQQUjUz7LmCtrA&s=10" alt="Kemeja">
      <div class="card-body">
        <div class="vendor">🏪 <b>FashionID</b> <span class="verif">✔ Terverifikasi</span> • Bandung</div>
        <h3>Celana Cargo Pants</h3>
        <div class="rating">⭐ 4.9 | Terjual 820+</div>
        <div><span class="price">Rp 280.000</span><span class="old">Rp 220.000</span></div>
        <div class="btn-row">
          <button class="btn-keranjang" onclick="tambahKeranjang('celana cargo pants',180000,'👕','Marketplace - FashionID')">🛒 + Keranjang</button>
          <button class="btn-beli" onclick="beliSekarang('celana cargo pants',180000,'Marketplace - FashionID')">Beli Sekarang →</button>
        </div>
      </div>
    </div>

    <div class="card" data-nama="Kemeja Flanel Premium" data-toko="FashionID" data-kategori="fashion">
      <div class="badge orange">🆕 BA2c?w=600RU</div>
      <img src="https://p16-oec-va.ibyteimg.com/tos-maliva-i-o3syd03w52-us/ea963a173a32448db0912a2fac8be702~tplv-o3syd03w52-resize-jpeg:1200:0.image" alt="Kemeja">
      <div class="card-body">
        <div class="vendor">🏪 <b>FashionID</b> <span class="verif">✔ Terverifikasi</span> • Bandung</div>
        <h3>Celana cargo Serut Cewe</h3>
        <div class="rating">⭐ 4.7 | Terjual 820+</div>
        <div><span class="price">Rp 190.000</span><span class="old">Rp 220.000</span></div>
        <div class="btn-row">
          <button class="btn-keranjang" onclick="tambahKeranjang('Celana cargo serut cewe',180000,'👕','Marketplace - FashionID')">🛒 + Keranjang</button>
          <button class="btn-beli" onclick="beliSekarang('Celana cargo serut cewe',180000,'Marketplace - FashionID')">Beli Sekarang →</button>
        </div>
      </div>
    </div>

    <div class="card" data-nama="Kemeja Flanel Premium" data-toko="FashionID" data-kategori="fashion">
      <div class="badge orange">🆕 BARU</div>
      <img src="https://id.hm.com/cdn/shop/files/f5b8d5200210d1672e7aeb93b0a0bb701c66f2d7_xxl-1.jpg?v=1793803525" alt="Kemeja">
      <div class="card-body">
        <div class="vendor">🏪 <b>FashionID</b> <span class="verif">✔ Terverifikasi</span> • Bandung</div>
        <h3>Celana Cargo katun</h3>
        <div class="rating">⭐ 4.7 | Terjual 820+</div>
        <div><span class="price">Rp 280.000</span><span class="old">Rp 220.000</span></div>
        <div class="btn-row">
          <button class="btn-keranjang" onclick="tambahKeranjang('Celana Cargo Katun',180000,'👕','Marketplace - FashionID')">🛒 + Keranjang</button>
          <button class="btn-beli" onclick="beliSekarang('Celana Cargo Katun',180000,'Marketplace - FashionID')">Beli Sekarang →</button>
        </div>
      </div>
    </div>

    <div class="card" data-nama="Lampu LED Smart WiFi" data-toko="HomeTech" data-kategori="rumah">
      <div class="badge green">✅ STOK READY</div>
      <img src="https://images.unsplash.com/photo-1565814329452-e1efa11c5b89?w=600" alt="Lampu">
      <div class="card-body">
        <div class="vendor">🏪 <b>HomeTech</b> <span class="verif">✔ Terverifikasi</span> • Surabaya</div>
        <h3>Lampu LED Smart WiFi</h3>
        <div class="rating">⭐ 4.7 | Terjual 670+</div>
        <div><span class="price">Rp 220.000</span><span class="old">Rp 280.000</span></div>
        <div class="btn-row">
          <button class="btn-keranjang" onclick="tambahKeranjang('Lampu LED Smart WiFi',220000,'💡','Marketplace - HomeTech')">🛒 + Keranjang</button>
          <button class="btn-beli" onclick="beliSekarang('Lampu LED Smart WiFi',220000,'Marketplace - HomeTech')">Beli Sekarang →</button>
        </div>
      </div>
    </div>

    <div class="card" data-nama="Sepatu Running Pro" data-toko="SportZone" data-kategori="olahraga">
      <div class="badge blue">🏃 SPORT</div>
      <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=600" alt="Sepatu">
      <div class="card-body">
        <div class="vendor">🏪 <b>SportZone</b> <span class="verif">✔ Terverifikasi</span> • Jakarta</div>
        <h3>Sepatu Running Pro</h3>
        <div class="rating">⭐ 4.9 | Terjual 2.100+</div>
        <div><span class="price">Rp 450.000</span><span class="old">Rp 550.000</span></div>
        <div class="btn-row">
          <button class="btn-keranjang" onclick="tambahKeranjang('Sepatu Running Pro',450000,'👟','Marketplace - SportZone')">🛒 + Keranjang</button>
          <button class="btn-beli" onclick="beliSekarang('Sepatu Running Pro',450000,'Marketplace - SportZone')">Beli Sekarang →</button>
        </div>
      </div>
    </div>

    <div class="card" data-nama="Sepatu Running Pro" data-toko="SportZone" data-kategori="olahraga">
      <div class="badge blue">🏃 SPORT</div>
      <img src="https://i0.wp.com/speedsindo.com/wp-content/uploads/2024/04/id-11134207-7r98v-lo95lyhipvf369.jpeg?fit=1024%2C1024&ssl=1" alt="Sepatu">
      <div class="card-body">
        <div class="vendor">🏪 <b>SportZone</b> <span class="verif">✔ Terverifikasi</span> • Jakarta</div>
        <h3>Rakcket Speed</h3>
        <div class="rating">⭐ 4.9 | Terjual 2.100+</div>
        <div><span class="price">Rp 550.000</span><span class="old">Rp 550.000</span></div>
        <div class="btn-row">
          <button class="btn-keranjang" onclick="tambahKeranjang('Racket Speed',450000,'👟','Marketplace - SportZone')">🛒 + Keranjang</button>
          <button class="btn-beli" onclick="beliSekarang('Racket Speed',450000,'Marketplace - SportZone')">Beli Sekarang →</button>
        </div>
      </div>
    </div>

    <div class="card" data-nama="Sepatu Running Pro" data-toko="SportZone" data-kategori="olahraga">
      <div class="badge blue">🏃 SPORT</div>
      <img src="https://p16-oec-sg.ibyteimg.com/tos-alisg-i-aphluv4xwc-sg/01eec15ebf784a538773d40629c304c8~tplv-aphluv4xwc-resize-jpeg:700:0.jpeg" alt="Sepatu">
      <div class="card-body">
        <div class="vendor">🏪 <b>SportZone</b> <span class="verif">✔ Terverifikasi</span> • Jakarta</div>
        <h3>Racket Padel Hold</h3>
        <div class="rating">⭐ 4.9 | Terjual 2.100+</div>
        <div><span class="price">Rp 450.000</span><span class="old">Rp 550.000</span></div>
        <div class="btn-row">
          <button class="btn-keranjang" onclick="tambahKeranjang('Sepatu Running Pro',450000,'👟','Marketplace - SportZone')">🛒 + Keranjang</button>
          <button class="btn-beli" onclick="beliSekarang('Sepatu Running Pro',450000,'Marketplace - SportZone')">Beli Sekarang →</button>
        </div>
      </div>
    </div>

    <div class="card" data-nama="Sepatu Running Pro" data-toko="SportZone" data-kategori="olahraga">
      <div class="badge blue">🏃 SPORT</div>
      <img src="https://i0.wp.com/speedsindo.com/wp-content/uploads/2023/11/SKU-032-11-23inch-Hitam-05.jpg?fit=1024%2C1024&ssl=1 alt="Sepatu">
      <div class="card-body">
        <div class="vendor">🏪 <b>SportZone</b> <span class="verif">✔ Terverifikasi</span> • Jakarta</div>
        <h3>Raket Tenis Speed</h3>
        <div class="rating">⭐ 4.9 | Terjual 2.200+</div>
        <div><span class="price">Rp 450.000</span><span class="old">Rp 550.000</span></div>
        <div class="btn-row">
          <button class="btn-keranjang" onclick="tambahKeranjang('Racket Tenis',450000,'👟','Marketplace - SportZone')">🛒 + Keranjang</button>
          <button class="btn-beli" onclick="beliSekarang('Racket Tenis',450000,'Marketplace - SportZone')">Beli Sekarang →</button>
        </div>
      </div>
    </div>

    <div class="card" data-nama="Sepatu Running Pro" data-toko="SportZone" data-kategori="olahraga">
      <div class="badge blue">🏃 SPORT</div>
      <img src="https://upload.jaknot.com/2026/02/images/products/f176ce/original/taffsport-set-bola-tennis-ball-natural-rubber-synthetic-fabric-3-pcs-x36.jpg" alt="Sepatu">
      <div class="card-body">
        <div class="vendor">🏪 <b>SportZone</b> <span class="verif">✔ Terverifikasi</span> • Jakarta</div>
        <h3>Tenis Ball</h3>
        <div class="rating">⭐ 4.9 | Terjual 2.100+</div>
        <div><span class="price">Rp 450.000</span><span class="old">Rp 550.000</span></div>
        <div class="btn-row">
          <button class="btn-keranjang" onclick="tambahKeranjang('Racket Tenis Meja',450000,'👟','Marketplace - SportZone')">🛒 + Keranjang</button>
          <button class="btn-beli" onclick="beliSekarang('Racket Tenis Meja',450000,'Marketplace - SportZone')">Beli Sekarang →</button>
        </div>
      </div>
    </div>

    <div class="card" data-nama="Sepatu Running Pro" data-toko="SportZone" data-kategori="olahraga">
      <div class="badge blue">🏃 SPORT</div>
      <img src="https://gymfitnessindo.com/wp-content/uploads/2026/06/product-sprintr-display-1.jpg" alt="Sepatu">
      <div class="card-body">
        <div class="vendor">🏪 <b>SportZone</b> <span class="verif">✔ Terverifikasi</span> • Jakarta</div>
        <h3>Tradmill</h3>
        <div class="rating">⭐ 4.9 | Terjual 2.100+</div>
        <div><span class="price">Rp 450.000</span><span class="old">Rp 550.000</span></div>
        <div class="btn-row">
          <button class="btn-keranjang" onclick="tambahKeranjang('Tradmil',450000,'👟','Marketplace - SportZone')">🛒 + Keranjang</button>
          <button class="btn-beli" onclick="beliSekarang('Tradmill',450000,'Marketplace - SportZone')">Beli Sekarang →</button>
        </div>
      </div>
    </div>

    

    <div class="card" data-nama="Paket Buku Python + ML" data-toko="BukuKita" data-kategori="edukasi">
      <div class="badge">-25% DISKON</div>
      <img src="https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?w=600" alt="Buku">
      <div class="card-body">
        <div class="vendor">🏪 <b>BukuKita</b> <span class="verif">✔ Terverifikasi</span> • Yogyakarta</div>
        <h3>Paket Buku Python + ML</h3>
        <div class="rating">⭐ 5.0 | Terjual 450+</div>
        <div><span class="price">Rp 150.000</span><span class="old">Rp 200.000</span></div>
        <div class="btn-row">
          <button class="btn-keranjang" onclick="tambahKeranjang('Paket Buku Python + ML',150000,'📚','Marketplace - BukuKita')">🛒 + Keranjang</button>
          <button class="btn-beli" onclick="beliSekarang('Paket Buku Python + ML',150000,'Marketplace - BukuKita')">Beli Sekarang →</button>
        </div>
      </div>
    </div>

    <div class="card" data-nama="Paket Buku Python + ML" data-toko="BukuKita" data-kategori="edukasi">
      <div class="badge">-25% DISKON</div>
      <img src="https://deepublishstore.com/wp-content/uploads/2021/02/Matematika-Diskret-Teknik_Seng-Hansun-Convert-2-scaled.jpg" alt="Buku">
      <div class="card-body">
        <div class="vendor">🏪 <b>BukuKita</b> <span class="verif">✔ Terverifikasi</span> • Yogyakarta</div>
        <h3>Paket Matematika Distrik</h3>
        <div class="rating">⭐ 5.0 | Terjual 450+</div>
        <div><span class="price">Rp 150.000</span><span class="old">Rp 200.000</span></div>
        <div class="btn-row">
          <button class="btn-keranjang" onclick="tambahKeranjang('matematika distrik',150000,'📚','Marketplace - BukuKita')">🛒 + Keranjang</button>
          <button class="btn-beli" onclick="beliSekarang('matematika distrik',150000,'Marketplace - BukuKita')">Beli Sekarang →</button>
        </div>
      </div>
    </div>

    <div class="card" data-nama="Paket Buku Python + ML" data-toko="BukuKita" data-kategori="edukasi">
      <div class="badge">-25% DISKON</div>
      <img src="https://deepublishstore.com/wp-content/uploads/2024/11/MATEMATIKA-EKONOMI_Muhammad-Qodri_REV-2.0_DEPAN-scaled.jpg" alt="Buku">
      <div class="card-body">
        <div class="vendor">🏪 <b>BukuKita</b> <span class="verif">✔ Terverifikasi</span> • Yogyakarta</div>
        <h3>Buku Matematika Ekonomi</h3>
        <div class="rating">⭐ 5.0 | Terjual 450+</div>
        <div><span class="price">Rp 150.000</span><span class="old">Rp 200.000</span></div>
        <div class="btn-row">
          <button class="btn-keranjang" onclick="tambahKeranjang('matematika distrik',150000,'📚','Marketplace - BukuKita')">🛒 + Keranjang</button>
          <button class="btn-beli" onclick="beliSekarang('matematika distrik',150000,'Marketplace - BukuKita')">Beli Sekarang →</button>
        </div>
      </div>
    </div>


    <div class="card" data-nama="Blender Portable Mini" data-toko="DapurKu" data-kategori="rumah">
      <div class="badge green">✅ STOK READY</div>
      <img src="https://images.unsplash.com/photo-1610970881699-44a5587cabec?w=600" alt="Blender">
      <div class="card-body">
        <div class="vendor">🏪 <b>DapurKu</b> <span class="verif">✔ Terverifikasi</span> • Medan</div>
        <h3>Blender Portable Mini</h3>
        <div class="rating">⭐ 4.8 | Terjual 980+</div>
        <div><span class="price">Rp 190.000</span><span class="old">Rp 240.000</span></div>
        <div class="btn-row">
          <button class="btn-keranjang" onclick="tambahKeranjang('Blender Portable Mini',190000,'🥤','Marketplace - DapurKu')">🛒 + Keranjang</button>
          <button class="btn-beli" onclick="beliSekarang('Blender Portable Mini',190000,'Marketplace - DapurKu')">Beli Sekarang →</button>
        </div>
      </div>
    </div>

    <div class="card" data-nama="Blender Portable Mini" data-toko="DapurKu" data-kategori="rumah">
      <div class="badge green">✅ STOK READY</div>
      <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSW8bo0kOgk1fp5klIc4hqiqYkwZo9dDw-hKkU-U3zXbtJLo1ArexiN7Gc&s=10" alt="Blender">
      <div class="card-body">
        <div class="vendor">🏪 <b>DapurKu</b> <span class="verif">✔ Terverifikasi</span> • Medan</div>
        <h3>Pisau Dapur</h3>
        <div class="rating">⭐ 4.8 | Terjual 980+</div>
        <div><span class="price">Rp 190.000</span><span class="old">Rp 240.000</span></div>
        <div class="btn-row">
          <button class="btn-keranjang" onclick="tambahKeranjang('pisau dapur',190000,'🥤','Marketplace - DapurKu')">🛒 + Keranjang</button>
          <button class="btn-beli" onclick="beliSekarang('pisau dapur',190000,'Marketplace - DapurKu')">Beli Sekarang →</button>
        </div>
      </div>
    </div>
  </div>
  <p id="tidak-ketemu" style="display:none;text-align:center;color:#888;margin-top:20px">😢 Produk / toko tidak ketemu. Coba kata lain ya!</p>

  <div class="cta">
    <h3>Punya Toko? Jualan di EcoHub Marketplace, Gratis! 🎉</h3>
    <p>Jangkau 10.000+ pelanggan aktif. Daftar jadi vendor dalam 5 menit, tanpa biaya pendaftaran.</p>
    <button class="btn-outline" onclick="daftar()">Daftar Jadi Vendor →</button>
  </div>

  <div class="trust">
    <span>✔ Semua Vendor Terverifikasi</span>
    <span>🔒 Pembayaran Aman / Rekber</span>
    <span>↩️ Garansi Retur 7 Hari</span>
    <span>⚡ Pengiriman 1x24 Jam</span>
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
  document.getElementById('toast-isi').innerHTML='<b>'+nama+'</b> masuk keranjang.<br>Dari: '+platform+'<br>Admin sudah dapat notifnya.';
  document.getElementById('toast').style.display='block';
  setTimeout(()=>{document.getElementById('toast').style.display='none'},4000);
}
function tambahKeranjang(nama,harga,gambar,platform){
  let cart=getCart();
  let ada=cart.find(x=>x.nama===nama);
  if(ada) ada.qty++;
  else cart.push({nama,harga,qty:1,gambar,platform:platform||'Marketplace'});
  localStorage.setItem('ecohub_cart',JSON.stringify(cart));
  updateBadge();
  let notif=getCartNotif();
  notif.unshift({id:'CART-'+Date.now().toString().slice(-6),tgl:new Date().toLocaleString('id-ID'),produk:nama,harga:harga,qty:1,gambar:gambar||'🛒',platform:platform||'Marketplace',status:'Baru Masuk Keranjang - Belum Checkout',tipe:'KERANJANG'});
  localStorage.setItem('ecohub_cart_notif',JSON.stringify(notif));
  showToast(nama,platform||'Marketplace');
}
function beliSekarang(nama,harga,platform){
  localStorage.setItem('ecohub_buy_now',JSON.stringify({nama,harga,qty:1,platform:platform||'Marketplace'}));
  window.location.href='/checkout?buy=now';
}
function cari(){
  let q=document.getElementById('cari').value.toLowerCase();
  let cards=document.querySelectorAll('#list-produk .card');
  let ketemu=0;
  cards.forEach(c=>{
    let nama=c.dataset.nama.toLowerCase(); let toko=c.dataset.toko.toLowerCase();
    if(nama.includes(q)||toko.includes(q)){c.style.display='flex';ketemu++} else {c.style.display='none'}
  });
  document.getElementById('tidak-ketemu').style.display=ketemu===0?'block':'none';
}
function filterKategori(kat,el){
  document.querySelectorAll('.filters span').forEach(s=>s.classList.remove('active'));
  el.classList.add('active');
  document.querySelectorAll('#list-produk .card').forEach(c=>{
    c.style.display=(kat==='semua'||c.dataset.kategori===kat)?'flex':'none';
  });
}
function daftar(){
  // Ganti alert jadi toast juga biar ga ada popup hitam lagi
  document.getElementById('toast-isi').innerHTML='🎉 Pendaftaran vendor berhasil!<br>Tim kami akan verifikasi toko Anda dalam 1x24 jam.';
  document.getElementById('toast').style.display='block';
  setTimeout(()=>{document.getElementById('toast').style.display='none'},4000);
}
updateBadge();
</script>
</body>
</html>