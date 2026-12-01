<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>EcoShop — Belanja Retail | EcoHub</title>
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
.search-box button{background:#e41e4a;color:#fff;border:none;padding:0 22px;border-radius:30px;font-weight:700;cursor:pointer}
.container{max-width:1100px;margin:0 auto;padding:32px 20px}
.cats{display:flex;gap:10px;flex-wrap:wrap;justify-content:center;margin-bottom:28px}
.cats span{background:#fff;padding:8px 16px;border-radius:20px;font-size:13px;font-weight:700;box-shadow:0 2px 8px rgba(0,0,0,.06);cursor:pointer}
.cats span.active{background:#e41e4a;color:#fff}
.grid-3{display:grid;grid-template-columns:repeat(3,1fr);gap:20px}
.card{background:#fff;border-radius:16px;overflow:hidden;box-shadow:0 4px 16px rgba(0,0,0,.07);display:flex;flex-direction:column;position:relative}
.card:hover{transform:translateY(-4px);box-shadow:0 10px 24px rgba(0,0,0,.12)}
.card img{width:100%;height:210px;object-fit:cover}
.badge{position:absolute;top:12px;left:12px;background:#e41e4a;color:#fff;font-size:11px;font-weight:800;padding:6px 10px;border-radius:20px}
.badge.green{background:#00a651}
.badge.orange{background:#ff7a00}
.card-body{padding:18px;display:flex;flex-direction:column;flex:1}
.card-body h3{font-size:16px}
.rating{font-size:13px;color:#777;margin:6px 0}
.price-row{display:flex;align-items:center;gap:8px}
.price{color:#e41e4a;font-size:19px;font-weight:800}
.old{font-size:13px;color:#aaa;text-decoration:line-through}
.btn-row{display:flex;gap:8px;margin-top:12px}
.btn-keranjang{flex:1;background:#fff;border:2px solid #e41e4a;color:#e41e4a;padding:11px;border-radius:9px;font-weight:700;font-size:14px;cursor:pointer}
.btn-beli{flex:1;background:#e41e4a;color:#fff;padding:11px;border-radius:9px;font-weight:700;font-size:14px;cursor:pointer;border:none}
.btn-beli:hover{background:#c01038}
.trust{text-align:center;margin-top:32px}
.trust span{background:#fff;padding:10px 18px;border-radius:20px;font-size:13px;font-weight:700;box-shadow:0 2px 8px rgba(0,0,0,.06);display:inline-block;margin:4px}
footer{text-align:center;padding:22px;background:#111;color:#aaa;font-size:14px;margin-top:20px}
/* TOAST CANTIK - GANTINYA ALERT HITAM */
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
    <li><a href="/tokopedia" class="active">Tokopedia</a></li>
    <li><a href="/mbizmarket">Mbizmarket</a></li>
    <li><a href="/marketplace">Marketplace</a></li>
    <li><a href="/dropshipping">Dropship</a></li>
    <li><a href="/subscription">Subscription</a></li>
    <li><a href="/cart" class="btn-cart">🛒 Keranjang (<span id="cart-badge">0</span>)</a></li>
  </ul>
</div>

<div class="hero">
  <h1>Selamat Datang di EcoShop 🛒</h1>
  <p>Belanja retail langsung untuk konsumen akhir. Gratis ongkir untuk member!</p>
  <div class="search-box">
    <input type="text" id="cari" placeholder="Cari Kaos, Sneakers, Tas, Jam..." oninput="cariProduk()">
    <button onclick="cariProduk()">Cari</button>
  </div>
</div>

<div class="container">
  <div class="cats">
    <span class="active" onclick="filterKategori('semua',this)">🔥 Semua</span>
    <span onclick="filterKategori('fashion',this)">👕 Fashion</span>
    <span onclick="filterKategori('sepatu',this)">👟 Sepatu</span>
    <span onclick="filterKategori('tas',this)">🎒 Tas</span>
    <span onclick="filterKategori('aksesoris',this)">⌚ Aksesoris</span>
  </div>

  <h2 style="margin-bottom:18px">Produk Populer</h2>
  <div class="grid-3" id="list-produk">
    <div class="card" data-nama="Kaos Premium" data-kategori="fashion">
      <div class="badge">-20% DISKON</div>
      <img src="https://lovelygubuk.com/wp-content/uploads/2026/05/kaos-polos-heavyweight-cotton-230g-premium-t-shirt-pria-wanita-bahan-tebal-anti-terawang-baju_kemeja___12_-3.jpeg" alt="Kaos">
      <div class="card-body">
        <h3>Kaos Premium</h3>
        <div class="rating">⭐ 4.9 | Terjual 1.200+</div>
        <div class="price-row"><div class="price">Rp 150.000</div><div class="old">Rp 188.000</div></div>
        <div class="btn-row">
          <button class="btn-keranjang" onclick="tambahKeranjang('Kaos Premium',150000,'👕','EcoShop - Tokopedia')">🛒 + Keranjang</button>
          <button class="btn-beli" onclick="beliSekarang('Kaos Premium',150000,'EcoShop - Tokopedia')">Beli Sekarang →</button>
        </div>
      </div>
    </div>

    <div class="card" data-nama="Kaos Premium" data-kategori="fashion">
      <div class="badge">-20% DISKON</div>
      <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR0y_RUGDIT3LypOUdqB5bM5b87UKsJydKLqfpc7S-1cQ&s=10" alt="Kaos">
      <div class="card-body">
        <h3>Reglan</h3>
        <div class="rating">⭐ 4.9 | Terjual 1.500+</div>
        <div class="price-row"><div class="price">Rp 250.000</div><div class="old">Rp 188.000</div></div>
        <div class="btn-row">
          <button class="btn-keranjang" onclick="tambahKeranjang('Kaos Premium',150000,'👕','EcoShop - Tokopedia')">🛒 + Keranjang</button>
          <button class="btn-beli" onclick="beliSekarang('Kaos Premium',150000,'EcoShop - Tokopedia')">Beli Sekarang →</button>
        </div>
      </div>
    </div>

    <div class="card" data-nama="Kaos Premium" data-kategori="fashion">
      <div class="badge">-20% DISKON</div>
      <img src="https://images.puma.com/image/upload/f_auto,q_auto,b_rgb:fafafa,w_2000,h_2000/global/586666/02/mod01/fnd/IDN/fmt/png/Kaos-Pria-Logo-Esensial" alt="Kaos">
      <div class="card-body">
        <h3>Kaos Prias Esensial Puma</h3>
        <div class="rating">⭐ 4.9 | Terjual 1.500+</div>
        <div class="price-row"><div class="price">Rp 150.000</div><div class="old">Rp 188.000</div></div>
        <div class="btn-row">
          <button class="btn-keranjang" onclick="tambahKeranjang('Kaos Premium',150000,'👕','EcoShop - Tokopedia')">🛒 + Keranjang</button>
          <button class="btn-beli" onclick="beliSekarang('Kaos Premium',150000,'EcoShop - Tokopedia')">Beli Sekarang →</button>
        </div>
      </div>
    </div>

    <div class="card" data-nama="Kaos Premium" data-kategori="fashion">
      <div class="badge">-20% DISKON</div>
      <img src="https://assets.adidas.com/images/w_500,f_auto,q_auto/970d213c54764c0f9a2daf150099f6a7_9366/T-shirt_Adicolor_Classics_3-Stripes_Putih_IA4846_01_laydown.jpg" alt="Kaos">
      <div class="card-body">
        <h3>Kaos Adidas</h3>
        <div class="rating">⭐ 4.9 | Terjual 1.500+</div>
        <div class="price-row"><div class="price">Rp 150.000</div><div class="old">Rp 188.000</div></div>
        <div class="btn-row">
          <button class="btn-keranjang" onclick="tambahKeranjang('Kaos Premium',150000,'👕','EcoShop - Tokopedia')">🛒 + Keranjang</button>
          <button class="btn-beli" onclick="beliSekarang('Kaos Premium',150000,'EcoShop - Tokopedia')">Beli Sekarang →</button>
        </div>
      </div>
    </div>

    <div class="card" data-nama="Kaos Premium" data-kategori="fashion">
      <div class="badge">-20% DISKON</div>
      <img src="https://antarestar.com/wp-content/uploads/2021/01/Desain-tanpa-judul.png" alt="Kaos">
      <div class="card-body">
        <h3>Topi Bassball</h3>
        <div class="rating">⭐ 4.9 | Terjual 1.100+</div>
        <div class="price-row"><div class="price">Rp 150.000</div><div class="old">Rp 188.000</div></div>
        <div class="btn-row">
          <button class="btn-keranjang" onclick="tambahKeranjang('Kaos Premium',150000,'👕','EcoShop - Tokopedia')">🛒 + Keranjang</button>
          <button class="btn-beli" onclick="beliSekarang('Kaos Premium',150000,'EcoShop - Tokopedia')">Beli Sekarang →</button>
        </div>
      </div>
    </div>


    <div class="card" data-nama="Sneakers Urban" data-kategori="sepatu">
      <div class="badge orange">🔥 BEST SELLER</div>
      <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=600" alt="Sneakers">
      <div class="card-body">
        <h3>Sneakers Urban</h3>
        <div class="rating">⭐ 4.8 | Terjual 850+</div>
        <div class="price-row"><div class="price">Rp 450.000</div><div class="old">Rp 550.000</div></div>
        <div class="btn-row">
          <button class="btn-keranjang" onclick="tambahKeranjang('Sneakers Urban',450000,'👟','EcoShop - Tokopedia')">🛒 + Keranjang</button>
          <button class="btn-beli" onclick="beliSekarang('Sneakers Urban',450000,'EcoShop - Tokopedia')">Beli Sekarang →</button>
        </div>
      </div>
    </div>

    <div class="card" data-nama="Sneakers Urban" data-kategori="sepatu">
      <div class="badge orange">🔥 BEST SELLER</div>
      <img src="https://contents.mediadecathlon.com/p3039010/k$c3c756433a8e6d18b1d8b2c5527891ad/sepatu-lari-anak-kiprun-k500-grip-trail-cross-hitam-hijau-kiprun-8800255.jpg?f=1920x0&format=auto" alt="Sneakers">
      <div class="card-body">
        <h3>Kipprun K500</h3>
        <div class="rating">⭐ 4.9 | Terjual 850+</div>
        <div class="price-row"><div class="price">Rp 450.000</div><div class="old">Rp 550.000</div></div>
        <div class="btn-row">
          <button class="btn-keranjang" onclick="tambahKeranjang('Sneakers Urban',450000,'👟','EcoShop - Tokopedia')">🛒 + Keranjang</button>
          <button class="btn-beli" onclick="beliSekarang('Sneakers Urban',450000,'EcoShop - Tokopedia')">Beli Sekarang →</button>
        </div>
      </div>
    </div>

    <div class="card" data-nama="Sneakers Urban" data-kategori="sepatu">
      <div class="badge orange">🔥 BEST SELLER</div>
      <img src="https://contents.mediadecathlon.com/p3031034/k$b4f1edb81e797e9599ed482ae41d5cfd/sepatu-lari-pria-cushion-500-abu-abu-kiprun-8873070.jpg?f=1920x0&format=auto" alt="Sneakers">
      <div class="card-body">
        <h3>Chusion </h3>
        <div class="rating">⭐ 4.9 | Terjual 850+</div>
        <div class="price-row"><div class="price">Rp 350.000</div><div class="old">Rp 550.000</div></div>
        <div class="btn-row">
          <button class="btn-keranjang" onclick="tambahKeranjang('Sneakers Urban',450000,'👟','EcoShop - Tokopedia')">🛒 + Keranjang</button>
          <button class="btn-beli" onclick="beliSekarang('Sneakers Urban',450000,'EcoShop - Tokopedia')">Beli Sekarang →</button>
        </div>
      </div>
    </div>

    <div class="card" data-nama="Sneakers Urban" data-kategori="sepatu">
      <div class="badge orange">🔥 BEST SELLER</div>
      <img src="https://assets.adidas.com/images/w_500,f_auto,q_auto/4ce995da04724f04a1f572c6ed45cb2b_9366/SEPATU_MUENCHEN_Hitam_IH4206.jpg" alt="Sneakers">
      <div class="card-body">
        <h3>Sepatu Munchen </h3>
        <div class="rating">⭐ 4.9 | Terjual 850+</div>
        <div class="price-row"><div class="price">Rp 350.000</div><div class="old">Rp 550.000</div></div>
        <div class="btn-row">
          <button class="btn-keranjang" onclick="tambahKeranjang('Sneakers Urban',450000,'👟','EcoShop - Tokopedia')">🛒 + Keranjang</button>
          <button class="btn-beli" onclick="beliSekarang('Sneakers Urban',450000,'EcoShop - Tokopedia')">Beli Sekarang →</button>
        </div>
      </div>
    </div>

    <div class="card" data-nama="Sneakers Urban" data-kategori="sepatu">
      <div class="badge orange">🔥 BEST SELLER</div>
      <img src="https://image.made-in-china.com/202f0j00eFsWulZIZVYG/New-Arrived-Branded-Balance-Nb9060-Men-Running-Shoes-AAA-Sport-Sneakers-Women-Shoesmen-Shoesports-Shoe.webp4a1f572c6ed45cb2b_9366/SEPATU_MUENCHEN_Hitam_IH4206.jpg" alt="Sneakers">
      <div class="card-body">
        <h3>Sepatu New Balance </h3>
        <div class="rating">⭐ 4.9 | Terjual 850+</div>
        <div class="price-row"><div class="price">Rp 350.000</div><div class="old">Rp 550.000</div></div>
        <div class="btn-row">
          <button class="btn-keranjang" onclick="tambahKeranjang('Sneakers Urban',450000,'👟','EcoShop - Tokopedia')">🛒 + Keranjang</button>
          <button class="btn-beli" onclick="beliSekarang('Sneakers Urban',450000,'EcoShop - Tokopedia')">Beli Sekarang →</button>
        </div>
      </div>
    </div>

    <div class="card" data-nama="Sneakers Urban" data-kategori="sepatu">
      <div class="badge orange">🔥 BEST SELLER</div>
      <img src="https://www.resellerdropship.com/media/uploads/products/24893.1.jpg" alt="Sneakers">
      <div class="card-body">
        <h3>Sepatu Pria Kutzacura </h3>
        <div class="rating">⭐ 4.9 | Terjual 850+</div>
        <div class="price-row"><div class="price">Rp 350.000</div><div class="old">Rp 550.000</div></div>
        <div class="btn-row">
          <button class="btn-keranjang" onclick="tambahKeranjang('Sneakers Urban',450000,'👟','EcoShop - Tokopedia')">🛒 + Keranjang</button>
          <button class="btn-beli" onclick="beliSekarang('Sneakers Urban',450000,'EcoShop - Tokopedia')">Beli Sekarang →</button>
        </div>
      </div>
    </div>



    <div class="card" data-nama="Tas Ransel" data-kategori="tas">
      <div class="badge green">✅ STOK READY</div>
      <img src="https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=600" alt="Tas">
      <div class="card-body">
        <h3>Tas Ransel</h3>
        <div class="rating">⭐ 4.9 | Terjual 2.300+</div>
        <div class="price-row"><div class="price">Rp 250.000</div><div class="old">Rp 300.000</div></div>
        <div class="btn-row">
          <button class="btn-keranjang" onclick="tambahKeranjang('Tas Ransel',250000,'🎒','EcoShop - Tokopedia')">🛒 + Keranjang</button>
          <button class="btn-beli" onclick="beliSekarang('Tas Ransel',250000,'EcoShop - Tokopedia')">Beli Sekarang →</button>
        </div>
      </div>
    </div>

     <div class="card" data-nama="Tas Ransel" data-kategori="tas">
      <div class="badge green">✅ STOK READY</div>
      <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRBJwdtEOnLzB75jN8kDf0S5IA22NXwWuCjmWNKq5_SkDJyS8Nm7a8ZKNNe&s=10" alt="Tas">
      <div class="card-body">
        <h3>Tas Slempang Kulit Asli</h3>
        <div class="rating">⭐ 4.9 | Terjual 2.400+</div>
        <div class="price-row"><div class="price">Rp 250.000</div><div class="old">Rp 300.000</div></div>
        <div class="btn-row">
          <button class="btn-keranjang" onclick="tambahKeranjang('Tas Ransel',250000,'🎒','EcoShop - Tokopedia')">🛒 + Keranjang</button>
          <button class="btn-beli" onclick="beliSekarang('Tas Ransel',250000,'EcoShop - Tokopedia')">Beli Sekarang →</button>
        </div>
      </div>
    </div>

    <div class="card" data-nama="Tas Ransel" data-kategori="tas">
      <div class="badge green">✅ STOK READY</div>
      <img src="https://static.desty.app/desty-store/flypower/product/55c93a5c98b64ac3b678c58ae58b6d15?x-oss-process=image/format,webp" alt="Tas">
      <div class="card-body">
        <h3>Tas Travel New Borneo 02/h3>
        <div class="rating">⭐ 4.9 | Terjual 2.400+</div>
        <div class="price-row"><div class="price">Rp 250.000</div><div class="old">Rp 300.000</div></div>
        <div class="btn-row">
          <button class="btn-keranjang" onclick="tambahKeranjang('Tas Ransel',250000,'🎒','EcoShop - Tokopedia')">🛒 + Keranjang</button>
          <button class="btn-beli" onclick="beliSekarang('Tas Ransel',250000,'EcoShop - Tokopedia')">Beli Sekarang →</button>
        </div>
      </div>
    </div>

    <div class="card" data-nama="Tas Ransel" data-kategori="tas">
      <div class="badge green">✅ STOK READY</div>
      <img src="https://apgred.id/wp-content/uploads/2024/12/1_HB_Natural.jpg" alt="Tas">
      <div class="card-body">
        <h3>Jayuwon Cavaro Bag/h3>
        <div class="rating">⭐ 4.9 | Terjual 2.400+</div>
        <div class="price-row"><div class="price">Rp 250.000</div><div class="old">Rp 300.000</div></div>
        <div class="btn-row">
          <button class="btn-keranjang" onclick="tambahKeranjang('Tas Ransel',250000,'🎒','EcoShop - Tokopedia')">🛒 + Keranjang</button>
          <button class="btn-beli" onclick="beliSekarang('Tas Ransel',250000,'EcoShop - Tokopedia')">Beli Sekarang →</button>
        </div>
      </div>
    </div>

    <div class="card" data-nama="Tas Ransel" data-kategori="tas">
      <div class="badge green">✅ STOK READY</div>
      <img src="https://images.puma.com/image/upload/f_auto,q_auto,b_rgb:fafafa,w_2000,h_2000/global/090232/01/fnd/IDN/fmt/png/Tas-Tim-Sepak-Bola-teamGOAL-Small" alt="Tas">
      <div class="card-body">
        <h3>Puma Black/h3>
        <div class="rating">⭐ 4.9 | Terjual 2.400+</div>
        <div class="price-row"><div class="price">Rp 250.000</div><div class="old">Rp 300.000</div></div>
        <div class="btn-row">
          <button class="btn-keranjang" onclick="tambahKeranjang('Tas Ransel',250000,'🎒','EcoShop - Tokopedia')">🛒 + Keranjang</button>
          <button class="btn-beli" onclick="beliSekarang('Tas Ransel',250000,'EcoShop - Tokopedia')">Beli Sekarang →</button>
        </div>
      </div>
    </div>

    <div class="card" data-nama="Tas Ransel" data-kategori="tas">
      <div class="badge green">✅ STOK READY</div>
      <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQeNokkKKRDwasYaJytxl8N3LzubzACDYtA4ZsD31IlbzAXO_ayMSzrZ77K&s=10" alt="Tas">
      <div class="card-body">
        <h3>Tas Sing Bag/h3>
        <div class="rating">⭐ 4.9 | Terjual 2.400+</div>
        <div class="price-row"><div class="price">Rp 250.000</div><div class="old">Rp 300.000</div></div>
        <div class="btn-row">
          <button class="btn-keranjang" onclick="tambahKeranjang('Tas Ransel',250000,'🎒','EcoShop - Tokopedia')">🛒 + Keranjang</button>
          <button class="btn-beli" onclick="beliSekarang('Tas Ransel',250000,'EcoShop - Tokopedia')">Beli Sekarang →</button>
        </div>
      </div>
    </div>

    <div class="card" data-nama="Tas Ransel" data-kategori="tas">
      <div class="badge green">✅ STOK READY</div>
      <img src="https://img.myshopline.com/image/store/1749020664963/WR8052101-da6cb50ef38eb70ffde9a64ef02205a0.webp?w=1292&h=1579" alt="Tas">
      <div class="card-body">
        <h3>Tas Raket Wilson/h3>
        <div class="rating">⭐ 4.9 | Terjual 2.400+</div>
        <div class="price-row"><div class="price">Rp 250.000</div><div class="old">Rp 300.000</div></div>
        <div class="btn-row">
          <button class="btn-keranjang" onclick="tambahKeranjang('Tas Ransel',250000,'🎒','EcoShop - Tokopedia')">🛒 + Keranjang</button>
          <button class="btn-beli" onclick="beliSekarang('Tas Ransel',250000,'EcoShop - Tokopedia')">Beli Sekarang →</button>
        </div>
      </div>
    </div>

    <div class="card" data-nama="Tas Ransel" data-kategori="tas">
      <div class="badge green">✅ STOK READY</div>
      <img src="https://img.lazcdn.com/g/p/697046bace33800f525f37895c86f9bf.jpg_720x720q80.jpg" alt="Tas">
      <div class="card-body">205a0.webp?w=1292&h=1579
        <h3>Tas Slempang Eiger/h3>
        <div class="rating">⭐ 4.9 | Terjual 2.400+</div>
        <div class="price-row"><div class="price">Rp 250.000</div><div class="old">Rp 300.000</div></div>
        <div class="btn-row">
          <button class="btn-keranjang" onclick="tambahKeranjang('Tas Ransel',250000,'🎒','EcoShop - Tokopedia')">🛒 + Keranjang</button>
          <button class="btn-beli" onclick="beliSekarang('Tas Ransel',250000,'EcoShop - Tokopedia')">Beli Sekarang →</button>
        </div>
      </div>
    </div>

    <div class="card" data-nama="Tas Ransel" data-kategori="tas">
      <div class="badge green">✅ STOK READY</div>
      <img src="https://dynamic.zacdn.com/CMUy495-JKMT3O4fsl1ozpmT28U=/filters:quality(70):format(webp)/https://static-id.zacdn.com/p/pamole-1345-5967892-3.jpg" alt="Tas">
      <div class="card-body">205a0.webp?w=1292&h=1579
        <h3>Tas Tot Bag/h3>
        <div class="rating">⭐ 4.9 | Terjual 2.400+</div>
        <div class="price-row"><div class="price">Rp 250.000</div><div class="old">Rp 300.000</div></div>
        <div class="btn-row">
          <button class="btn-keranjang" onclick="tambahKeranjang('Tas Ransel',250000,'🎒','EcoShop - Tokopedia')">🛒 + Keranjang</button>
          <button class="btn-beli" onclick="beliSekarang('Tas Ransel',250000,'EcoShop - Tokopedia')">Beli Sekarang →</button>
        </div>
      </div>
    </div>




    <div class="card" data-nama="Jam Tangan Premium" data-kategori="aksesoris">
      <div class="badge">-15% DISKON</div>
      <img src="https://d1yutv2xslo29o.cloudfront.net/product/variant/media/9955fe91e3b5553e52cdf9d3b0c70db4.jpg" alt="Jam">
      <div class="card-body">
        <h3>Vert Sungalless</h3>
        <div class="rating">⭐ 5.0 | Terjual 500+</div>
        <div class="price-row"><div class="price">Rp 350.000</div><div class="old">Rp 880.000</div></div>
        <div class="btn-row">
          <button class="btn-keranjang" onclick="tambahKeranjang('Jam Tangan Premium',750000,'⌚','EcoShop - Tokopedia')">🛒 + Keranjang</button>
          <button class="btn-beli" onclick="beliSekarang('Jam Tangan Premium',750000,'EcoShop - Tokopedia')">Beli Sekarang →</button>
        </div>
      </div>
    </div>

     <div class="card" data-nama="Jam Tangan Premium" data-kategori="aksesoris">
      <div class="badge">-15% DISKON</div>
      <img src="https://kkomputer.com/700-large_default/jual-headphone-headset-bluetooth-apple-stn-12-malang.jpg" alt="Jam">
      <div class="card-body">
        <h3>Headseat Blouetooth</h3>
        <div class="rating">⭐ 5.0 | Terjual 500+</div>
        <div class="price-row"><div class="price">Rp 750.000</div><div class="old">Rp 880.000</div></div>
        <div class="btn-row">
          <button class="btn-keranjang" onclick="tambahKeranjang('Jam Tangan Premium',750000,'⌚','EcoShop - Tokopedia')">🛒 + Keranjang</button>
          <button class="btn-beli" onclick="beliSekarang('Jam Tangan Premium',750000,'EcoShop - Tokopedia')">Beli Sekarang →</button>
        </div>
      </div>
    </div>

     <div class="card" data-nama="Jam Tangan Premium" data-kategori="aksesoris">
      <div class="badge">-15% DISKON</div>
      <img src="https://cdnpro.eraspace.com/media/catalog/product/j/b/jbl_t520_bluetooth_blue_1.jpg" alt="Jam">
      <div class="card-body">
        <h3>JBL T520</h3>
        <div class="rating">⭐ 5.0 | Terjual 500+</div>
        <div class="price-row"><div class="price">Rp 750.000</div><div class="old">Rp 880.000</div></div>
        <div class="btn-row">
          <button class="btn-keranjang" onclick="tambahKeranjang('Jam Tangan Premium',750000,'⌚','EcoShop - Tokopedia')">🛒 + Keranjang</button>
          <button class="btn-beli" onclick="beliSekarang('Jam Tangan Premium',750000,'EcoShop - Tokopedia')">Beli Sekarang →</button>
        </div>
      </div>
    </div>

     <div class="card" data-nama="Jam Tangan Premium" data-kategori="aksesoris">
      <div class="badge">-15% DISKON</div>
      <img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=600" alt="Jam">
      <div class="card-body">
        <h3>Kaca Mata Anti Radiasi</h3>
        <div class="rating">⭐ 5.0 | Terjual 500+</div>
        <div class="price-row"><div class="price">Rp 150.000</div><div class="old">Rp 880.000</div></div>
        <div class="btn-row">
          <button class="btn-keranjang" onclick="tambahKeranjang('Jam Tangan Premium',750000,'⌚','EcoShop - Tokopedia')">🛒 + Keranjang</button>
          <button class="btn-beli" onclick="beliSekarang('Jam Tangan Premium',750000,'EcoShop - Tokopedia')">Beli Sekarang →</button>
        </div>
      </div>
    </div>

     <div class="card" data-nama="Jam Tangan Premium" data-kategori="aksesoris">
      <div class="badge">-15% DISKON</div>
      <img src="https://www.chanel.com/images///t_fashioncommercial_trim,f_auto,q_auto:good,dpr_1.1/w_3200/-9546831200286.jpg%203200w" alt="Jam">
      <div class="card-body">
        <h3>Chanel</h3>
        <div class="rating">⭐ 5.0 | Terjual 500+</div>
        <div class="price-row"><div class="price">Rp 750.000</div><div class="old">Rp 880.000</div></div>
        <div class="btn-row">
          <button class="btn-keranjang" onclick="tambahKeranjang('Jam Tangan Premium',750000,'⌚','EcoShop - Tokopedia')">🛒 + Keranjang</button>
          <button class="btn-beli" onclick="beliSekarang('Jam Tangan Premium',750000,'EcoShop - Tokopedia')">Beli Sekarang →</button>
        </div>
      </div>
    </div>

    <div class="card" data-nama="Headphone Wireless" data-kategori="aksesoris">
      <div class="badge orange">🆕 BARU</div>
      <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=600" alt="Headphone">
      <div class="card-body">
        <h3>Headphone Wireless</h3>
        <div class="rating">⭐ 4.7 | Terjual 320+</div>
        <div class="price-row"><div class="price">Rp 380.000</div><div class="old">Rp 450.000</div></div>
        <div class="btn-row">
          <button class="btn-keranjang" onclick="tambahKeranjang('Headphone Wireless',380000,'🎧','EcoShop - Tokopedia')">🛒 + Keranjang</button>
          <button class="btn-beli" onclick="beliSekarang('Headphone Wireless',380000,'EcoShop - Tokopedia')">Beli Sekarang →</button>
        </div>
      </div>
    </div>

    <div class="card" data-nama="Kacamata Fashion" data-kategori="fashion">
      <div class="badge green">✅ STOK READY</div>
      <img src="https://images.unsplash.com/photo-1572635196237-14b3f281503f?w=600" alt="Kacamata">
      <div class="card-body">
        <h3>Kacamata Fashion</h3>
        <div class="rating">⭐ 4.8 | Terjual 670+</div>
        <div class="price-row"><div class="price">Rp 120.000</div><div class="old">Rp 150.000</div></div>
        <div class="btn-row">
          <button class="btn-keranjang" onclick="tambahKeranjang('Kacamata Fashion',120000,'🕶️','EcoShop - Tokopedia')">🛒 + Keranjang</button>
          <button class="btn-beli" onclick="beliSekarang('Kacamata Fashion',120000,'EcoShop - Tokopedia')">Beli Sekarang →</button>
        </div>
      </div>
    </div>
  </div>
  <p id="tidak-ketemu" style="display:none;text-align:center;color:#888;margin-top:20px">😢 Produk tidak ketemu. Coba kata lain ya!</p>

  <div class="trust">
    <span>🚚 Gratis Ongkir Member</span>
    <span>↩️ Retur 7 Hari</span>
    <span>🔒 Pembayaran Aman</span>
    <span>⭐ 4.9/5 dari 2.300+ Ulasan</span>
  </div>
</div>

<footer>© 2025 EcoHub — E-Commerce Hub</footer>

<!-- TOAST CANTIK -->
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
  else cart.push({nama,harga,qty:1,gambar,platform:platform||'EcoShop - Tokopedia'});
  localStorage.setItem('ecohub_cart',JSON.stringify(cart));
  updateBadge();
  let notif=getCartNotif();
  notif.unshift({id:'CART-'+Date.now().toString().slice(-6),tgl:new Date().toLocaleString('id-ID'),produk:nama,harga:harga,qty:1,gambar:gambar||'🛒',platform:platform||'EcoShop - Tokopedia',status:'Baru Masuk Keranjang - Belum Checkout',tipe:'KERANJANG'});
  localStorage.setItem('ecohub_cart_notif',JSON.stringify(notif));
  showToast(nama,platform||'EcoShop - Tokopedia');
}
function beliSekarang(nama,harga,platform){
  localStorage.setItem('ecohub_buy_now',JSON.stringify({nama,harga,qty:1,platform:platform||'EcoShop - Tokopedia'}));
  window.location.href='/checkout?buy=now';
}
// Search beneran - bukan alert lagi
function cariProduk(){
  let q=document.getElementById('cari').value.toLowerCase();
  let cards=document.querySelectorAll('#list-produk .card');
  let ketemu=0;
  cards.forEach(c=>{
    let nama=c.dataset.nama.toLowerCase();
    if(nama.includes(q)){c.style.display='flex';ketemu++} else {c.style.display='none'}
  });
  document.getElementById('tidak-ketemu').style.display=ketemu===0?'block':'none';
}
function filterKategori(kat,el){
  document.querySelectorAll('.cats span').forEach(s=>s.classList.remove('active'));
  el.classList.add('active');
  document.querySelectorAll('#list-produk .card').forEach(c=>{
    c.style.display=(kat==='semua'||c.dataset.kategori===kat)?'flex':'none';
  });
}
updateBadge();
</script>
</body>
</html>