<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>EcoBiz Grosir | EcoHub</title>
<style>*{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',Arial,sans-serif}body{background:#f1f5f9}.navbar{display:flex;justify-content:space-between;align-items:center;padding:14px 40px;background:#0b0b26;position:sticky;top:0;z-index:100;flex-wrap:wrap;gap:10px}.logo{font-size:24px;font-weight:900;color:#f43f5e}.logo span{color:#fff}.navbar ul{list-style:none;display:flex;gap:20px;flex-wrap:wrap;align-items:center}.navbar a{color:#e2e8f0;text-decoration:none;font-weight:600}.navbar a.active{color:#fff;border-bottom:3px solid #e11d48}.btn-cart{background:#e11d48!important;color:#fff!important;padding:8px 16px;border-radius:999px}.btn-admin{background:#fff!important;color:#e11d48!important;padding:8px 16px;border-radius:999px;font-weight:800}.hero{background:linear-gradient(100deg,#1a0533,#7f1d3a 45%,#e11d48 80%,#fb923c);color:#fff;text-align:center;padding:55px 20px}.hero h1{font-size:38px}.hero h1 span{color:#fde68a}.container{max-width:1100px;margin:auto;padding:28px 20px}.card{background:#fff;border-radius:20px;padding:20px;margin-bottom:16px;box-shadow:0 6px 18px rgba(0,0,0,.07)}table{width:100%;border-collapse:collapse;font-size:14px}th{background:#0b0b26;color:#fff;padding:12px;text-align:left}td{padding:12px;border-bottom:1px solid #eee}.moq{background:#ffe8ec;color:#e11d48;font-weight:800;padding:4px 10px;border-radius:20px;font-size:12px}.diskon{background:#dcfce7;color:#16a34a;font-weight:800;padding:4px 10px;border-radius:20px;font-size:12px}.harga{font-weight:900;font-size:16px}.harga small{display:block;color:#888;font-size:12px;text-decoration:line-through;font-weight:400}.btn-row{display:flex;gap:8px;margin-top:8px}.btn-keranjang{flex:1;background:#fff;border:2px solid #e11d48;color:#e11d48;padding:9px;border-radius:10px;font-weight:800;cursor:pointer}.btn-beli{flex:1;background:#e11d48;color:#fff;border:none;padding:9px;border-radius:10px;font-weight:800;cursor:pointer}.calc{display:grid;grid-template-columns:1fr 1fr;gap:20px}.calc-result{background:linear-gradient(135deg,#0b0b26,#be123c);color:#fff;border-radius:16px;padding:22px;text-align:center}.calc-result b{font-size:26px;color:#fde68a}input,select,textarea{width:100%;padding:12px;border:1px solid #ddd;border-radius:10px;font-size:14px;outline:none}input:focus{border-color:#e11d48}.btn-main{width:100%;background:#e11d48;color:#fff;border:none;padding:13px;border-radius:12px;font-weight:800;margin-top:14px;cursor:pointer}.footer{background:#0b0b26;color:#cbd5e1;text-align:center;padding:28px}#toast{position:fixed;top:80px;right:20px;background:#0b0b26;color:#fff;padding:16px 20px;border-radius:16px;z-index:9999;display:none;max-width:320px;box-shadow:0 15px 35px rgba(0,0,0,.3)}#toast b{color:#fde68a}@media(max-width:850px){.calc{grid-template-columns:1fr}}</style></head><body>
<nav class="navbar"><div class="logo">🛍️ Eco<span>Hub</span></div><ul><li><a href="/">Home</a></li><li><a href="/tokopedia">EcoShop</a></li><li><a href="/mbizmarket" class="active">EcoBiz</a></li><li><a href="/marketplace">Marketplace</a></li><li><a href="/dropshipping">Dropship</a></li><li><a href="/subscription">Subscription</a></li><li><a href="/cart" class="btn-cart">🛒 Keranjang (<span id="cart-badge">0</span>)</a></li><li><a href="/pesanan-saya" style="color:#fde68a">📦 Pesanan Saya</a></li><li><a href="/admin-login" class="btn-admin">🔐 Admin</a></li></ul></nav>
<section class="hero"><h1>EcoBiz <span>💼</span></h1><p>Harga grosir khusus mitra bisnis. Makin banyak, makin hemat. Min. Order berlaku.</p></section>
<div class="container">
<div class="card"><h2>Katalog Grosir <span style="color:#e11d48">Mbizmarket</span></h2><div style="overflow-x:auto"><table><tr><th>Produk</th><th>MOQ</th><th>Harga Grosir</th><th>Diskon</th><th style="min-width:230px">Aksi</th></tr>
<tr><td><b>Kaos Premium</b><br><small style="color:#888">Fashion • Export</small></td><td><span class="moq">Min. 50 pcs</span></td><td><div class="harga">Rp 95.000<small>Rp 150.000 retail</small></div></td><td><span class="diskon">Hemat 20%</span></td><td><div class="btn-row"><button class="btn-keranjang" onclick="tambahKeranjang('Kaos Premium (Grosir)',95000,'👕','EcoBiz - Mbizmarket')">🛒 + Keranjang</button><button class="btn-beli" onclick="beliSekarang('Kaos Premium (Grosir)',95000,'EcoBiz - Mbizmarket')">Beli →</button></div></td></tr>
<tr><td><b>Sneakers Urban</b><br><small style="color:#888">Sepatu • Best Seller</small></td><td><span class="moq">Min. 30 pcs</span></td><td><div class="harga">Rp 320.000<small>Rp 450.000 retail</small></div></td><td><span class="diskon">Hemat 15%</span></td><td><div class="btn-row"><button class="btn-keranjang" onclick="tambahKeranjang('Sneakers Urban (Grosir)',320000,'👟','EcoBiz - Mbizmarket')">🛒 + Keranjang</button><button class="btn-beli" onclick="beliSekarang('Sneakers Urban (Grosir)',320000,'EcoBiz - Mbizmarket')">Beli →</button></div></td></tr>
<tr><td><b>Tas Ransel</b><br><small style="color:#888">Tas • Waterproof</small></td><td><span class="moq">Min. 40 pcs</span></td><td><div class="harga">Rp 175.000<small>Rp 250.000 retail</small></div></td><td><span class="diskon">Hemat 18%</span></td><td><div class="btn-row"><button class="btn-keranjang" onclick="tambahKeranjang('Tas Ransel (Grosir)',175000,'🎒','EcoBiz - Mbizmarket')">🛒 + Keranjang</button><button class="btn-beli" onclick="beliSekarang('Tas Ransel (Grosir)',175000,'EcoBiz - Mbizmarket')">Beli →</button></div></td></tr>
<tr><td><b>Jam Tangan</b><br><small style="color:#888">Aksesoris • Premium</small></td><td><span class="moq">Min. 20 pcs</span></td><td><div class="harga">Rp 500.000<small>Rp 750.000 retail</small></div></td><td><span class="diskon">Hemat 12%</span></td><td><div class="btn-row"><button class="btn-keranjang" onclick="tambahKeranjang('Jam Tangan (Grosir)',500000,'⌚','EcoBiz - Mbizmarket')">🛒 + Keranjang</button><button class="btn-beli" onclick="beliSekarang('Jam Tangan (Grosir)',500000,'EcoBiz - Mbizmarket')">Beli →</button></div></td></tr>
</table></div></div>
<div class="card"><h2>🧮 Kalkulator Hemat Grosir</h2><div class="calc"><div><label style="font-weight:700;font-size:13px">Pilih Produk</label><select id="prod" onchange="hitung()"><option value="95000" data-retail="150000">Kaos Premium - Rp 95.000</option><option value="320000" data-retail="450000">Sneakers Urban - Rp 320.000</option><option value="175000" data-retail="250000">Tas Ransel - Rp 175.000</option><option value="500000" data-retail="750000">Jam Tangan - Rp 500.000</option></select><label style="font-weight:700;font-size:13px;display:block;margin-top:12px">Jumlah (pcs)</label><input type="number" id="qty" value="50" oninput="hitung()"><p style="font-size:12px;color:#888;margin-top:8px">Min. Order sesuai MOQ produk. Kalau di bawah MOQ, tetap bisa checkout tapi harga ikut grosir.</p></div><div class="calc-result"><span style="font-size:13px;opacity:.8">Total Hemat Kamu</span><b id="hemat">Rp 2.750.000</b><span id="total" style="font-size:13px;margin-top:8px;display:block">Total bayar: Rp 4.750.000</span><span id="info-qty" style="font-size:12px;opacity:.8;display:block;margin-top:4px">50 pcs x Kaos Premium</span><button class="btn-main" style="background:#fff;color:#be123c" onclick="beliDariKalkulator()">Beli Jumlah Ini →</button></div></div></div>
<div class="card"><h2>📩 Ajukan Penawaran Korporat</h2><p style="font-size:14px;color:#777;margin-bottom:12px">Tim Account Manager akan hubungi 1x24 jam.</p><div style="display:grid;grid-template-columns:1fr 1fr;gap:12px"><input id="nama-pt" placeholder="Nama Perusahaan *"><input id="email-bisnis" placeholder="Email Bisnis *"><input id="hp-bisnis" placeholder="No. WhatsApp Bisnis *"><input id="estimasi-bisnis" placeholder="Estimasi Order / Bulan (cth: 500 pcs / Rp 50jt)"></div><textarea id="pesan-bisnis" placeholder="Produk apa yang mau ditawar? Tulis produk + jumlah + harga target kamu... (cth: Mau 500 pcs Kaos, harga target 90rb)" style="margin-top:12px;min-height:80px"></textarea><button class="btn-main" onclick="kirimPenawaran()">Kirim Penawaran →</button><p id="pesan-penawaran" style="display:none;padding:12px;border-radius:10px;font-size:13px;font-weight:700;margin-top:12px;background:#dcfce7;color:#166534"></p></div>
</div>
<footer class="footer">🛍️ <b style="color:#fff">EcoHub</b> | © 2026 EcoHub | <a href="/admin-login" style="color:#fff;font-weight:700">🔐 Login Admin</a></footer>

<div id="toast"><b>✅ Berhasil!</b><div id="toast-isi" style="font-size:13px;margin-top:4px"></div><button onclick="window.location.href='/cart'" style="background:#e11d48;color:#fff;border:none;padding:7px 12px;border-radius:8px;font-weight:700;margin-top:10px;cursor:pointer">Lihat Keranjang →</button><button onclick="document.getElementById('toast').style.display='none'" style="background:#334155;color:#fff;border:none;padding:7px 12px;border-radius:8px;margin-left:6px;cursor:pointer">Tutup</button></div>

<script>
// ===== ECOHUB FINAL MBIZMARKET - 1 SCRIPT AJA, 0 ALERT =====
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
  else cart.push({nama,harga,qty:1,gambar,platform:platform||'EcoBiz - Mbizmarket'});
  localStorage.setItem('ecohub_cart',JSON.stringify(cart));
  updateBadge();
  let notif=getCartNotif();
  notif.unshift({id:'CART-'+Date.now().toString().slice(-6),tgl:new Date().toLocaleString('id-ID'),produk:nama,harga:harga,qty:1,gambar:gambar||'🛒',platform:platform||'EcoBiz - Mbizmarket',status:'Baru Masuk Keranjang - Belum Checkout',tipe:'KERANJANG'});
  localStorage.setItem('ecohub_cart_notif',JSON.stringify(notif));
  showToast(nama,platform||'EcoBiz - Mbizmarket');
}
function beliSekarang(nama,harga,platform,qty){
  localStorage.setItem('ecohub_buy_now',JSON.stringify({nama,harga,qty:qty||1,platform:platform||'EcoBiz - Mbizmarket'}));
  window.location.href='/checkout?buy=now';
}
function hitung(){
  let sel=document.getElementById('prod');
  let g=parseInt(sel.value);
  let r=parseInt(sel.options[sel.selectedIndex].dataset.retail);
  let q=parseInt(document.getElementById('qty').value)||0;
  let nama=sel.options[sel.selectedIndex].text.split(' - ')[0];
  document.getElementById('hemat').innerText='Rp '+((r-g)*q).toLocaleString('id-ID');
  document.getElementById('total').innerText='Total bayar: Rp '+(g*q).toLocaleString('id-ID');
  document.getElementById('info-qty').innerText=q+' pcs x '+nama+' @ Rp '+g.toLocaleString('id-ID');
}
function beliDariKalkulator(){
  let sel=document.getElementById('prod');
  let nama=sel.options[sel.selectedIndex].text.split(' - ')[0];
  let q=parseInt(document.getElementById('qty').value)||1;
  // KIRIM QTY JUGA, biar di Checkout langsung keisi jumlahnya, bukan cuma 1 pcs
  beliSekarang(nama+' (Grosir)',parseInt(sel.value),'EcoBiz - Mbizmarket',q);
}
// ===== BARU: KIRIM PENAWARAN -> ADMIN DAPAT NOTIF =====
function kirimPenawaran(){
  let nama=document.getElementById('nama-pt').value.trim();
  let email=document.getElementById('email-bisnis').value.trim();
  let hp=document.getElementById('hp-bisnis').value.trim();
  let estimasi=document.getElementById('estimasi-bisnis').value.trim();
  let pesan=document.getElementById('pesan-bisnis').value.trim();
  let box=document.getElementById('pesan-penawaran');
  if(!nama||!email||!hp){
    box.style.display='block'; box.style.background='#fee2e2'; box.style.color='#991b1b';
    box.innerText='❌ Isi dulu: Nama Perusahaan, Email Bisnis, dan No. WhatsApp Bisnis!';
    return;
  }
  let list=JSON.parse(localStorage.getItem('ecohub_penawaran')||'[]');
  let baru={id:'PNW-'+Date.now().toString().slice(-6),tgl:new Date().toLocaleString('id-ID'),nama:nama,email:email,hp:hp,estimasi:estimasi||'-',pesan:pesan||'-',produk:pesan||'Penawaran Korporat',platform:'Mbizmarket - Penawaran Korporat',status:'Menunggu - Penawaran Baru',sudahDibaca:false};
  list.unshift(baru);
  localStorage.setItem('ecohub_penawaran',JSON.stringify(list));
  // GA ADA ALERT LAGI - pesan hijau di form + toast
  box.style.display='block'; box.style.background='#dcfce7'; box.style.color='#166534';
  box.innerHTML='✅ Penawaran dari <b>'+nama+'</b> terkirim! No: <b>'+baru.id+'</b><br>Admin sudah dapat notifnya dan akan hubungi kamu di '+hp+' dalam 1x24 jam.';
  document.getElementById('toast-isi').innerHTML='Penawaran dari <b>'+nama+'</b> terkirim ke Admin.<br>No: <b>'+baru.id+'</b><br>Admin akan hubungi 1x24 jam.';
  document.getElementById('toast').style.display='block';
  setTimeout(()=>{document.getElementById('toast').style.display='none'},5000);
  document.getElementById('nama-pt').value='';document.getElementById('email-bisnis').value='';document.getElementById('hp-bisnis').value='';document.getElementById('estimasi-bisnis').value='';document.getElementById('pesan-bisnis').value='';
}
hitung();updateBadge();
</script>
</body></html>