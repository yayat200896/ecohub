<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><meta name="csrf-token" content="{{ csrf_token() }}"><title>Checkout | EcoHub</title>
<style>*{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',Arial,sans-serif}body{background:#f1f5f9}.navbar{display:flex;justify-content:space-between;align-items:center;padding:14px 40px;background:#0b0b26}.logo{font-size:22px;font-weight:900;color:#f43f5e}.logo span{color:#fff}.navbar a{color:#e2e8f0;text-decoration:none;font-weight:600}.container{max-width:1100px;margin:auto;padding:26px 20px;display:grid;grid-template-columns:1.2fr .8fr;gap:20px}.card{background:#fff;border-radius:20px;padding:22px;margin-bottom:18px;box-shadow:0 6px 18px rgba(0,0,0,.07)}label{font-size:13px;font-weight:700;display:block;margin:10px 0 6px}input,select,textarea{width:100%;padding:12px;border:1px solid #ddd;border-radius:10px;outline:none}input:focus{border-color:#e11d48}.opt{border:2px solid #e2e8f0;border-radius:14px;padding:12px;display:flex;gap:10px;align-items:center;cursor:pointer;margin-bottom:8px}.opt.active{border-color:#e11d48;background:#fef2f2}.opt input{width:20px}.rincian div{display:flex;justify-content:space-between;padding:7px 0;border-bottom:1px dashed #eee;font-size:14px}.btn-main{width:100%;background:#e11d48;color:#fff;border:none;padding:14px;border-radius:12px;font-weight:800;cursor:pointer;margin-top:12px}.barcode-box{text-align:center;border:2px dashed #e11d48;border-radius:14px;padding:14px;background:#fff7ed;margin-top:12px}.popup{position:fixed;inset:0;background:rgba(0,0,0,.5);display:none;align-items:center;justify-content:center;z-index:99}.popup-box{background:#fff;padding:30px;border-radius:20px;text-align:center;max-width:350px;width:90%}@media(max-width:850px){.container{grid-template-columns:1fr}}</style></head><body>
<nav class="navbar"><div class="logo">🛍️ Eco<span>Hub</span></div><div style="display:flex;gap:16px"><a href="/">Home</a><a href="/cart">🛒 Keranjang</a><a href="/pesanan-saya">Pesanan Saya</a></div></nav>
<div class="container"><div>
<div class="card"><h3>1. Data Pembeli <span style="color:#e11d48">(Wajib)</span></h3><label>Nama Lengkap *</label><input id="nama" placeholder="Nama lengkap"><div style="display:grid;grid-template-columns:1fr 1fr;gap:10px"><div><label>No. HP / WhatsApp *</label><input id="hp" placeholder="08xxxxxxxxxx"></div><div><label>Email</label><input id="email" placeholder="email@gmail.com"></div></div><label>Alamat Lengkap *</label><textarea id="alamat" rows="2" placeholder="Jalan, No Rumah, Kelurahan, Kota"></textarea><label>Catatan</label><input id="catatan" placeholder="Opsional"></div>
<div class="card"><h3>2. Pembayaran</h3><div id="bayar-list"><label class="opt active"><input type="radio" name="bayar" value="QRIS" checked><div><b>📱 QRIS</b><br><small>Scan barcode</small></div></label><label class="opt"><input type="radio" name="bayar" value="Transfer BCA"><div><b>🏦 Transfer BCA</b><br><small>123 456 7890 a.n EcoHub</small></div></label><label class="opt"><input type="radio" name="bayar" value="Transfer BRI"><div><b>🏦 Transfer BRI</b><br><small>098 765 4321 a.n EcoHub</small></div></label><label class="opt"><input type="radio" name="bayar" value="E-Wallet DANA/OVO/GoPay"><div><b>💳 E-Wallet</b><br><small>DANA / OVO / GoPay</small></div></label><label class="opt"><input type="radio" name="bayar" value="COD"><div><b>💵 COD</b><br><small>Bayar di tempat (bukan subscription)</small></div></label></div><div id="box-barcode" class="barcode-box"><b>Scan QRIS Untuk Bayar</b><br><img id="img-barcode" style="width:170px;margin:10px auto;display:block"><b id="barcode-nominal"></b></div></div>
<div class="card" id="card-kurir"><h3>3. Pengiriman</h3><label class="opt active"><input type="radio" name="kurir" value="JNE Reguler" data-ongkir="15000" checked><div><b>🚚 JNE Reguler</b><br><small>2-4 Hari</small></div><b style="margin-left:auto">Rp 15.000</b></label><label class="opt"><input type="radio" name="kurir" value="J&T Express" data-ongkir="12000"><div><b>📦 J&T Express</b><br><small>1-3 Hari</small></div><b style="margin-left:auto">Rp 12.000</b></label><label class="opt"><input type="radio" name="kurir" value="SiCepat Halu" data-ongkir="10000"><div><b>⚡ SiCepat Halu</b><br><small>3-5 Hari</small></div><b style="margin-left:auto">Rp 10.000</b></label><label class="opt"><input type="radio" name="kurir" value="GoSend Instant" data-ongkir="25000"><div><b>🛵 GoSend Instant</b><br><small>Hari Ini</small></div><b style="margin-left:auto">Rp 25.000</b></label><label class="opt"><input type="radio" name="kurir" value="Ambil di Toko" data-ongkir="0"><div><b>🏪 Ambil di Toko</b><br><small>Gratis</small></div><b style="margin-left:auto">GRATIS</b></label></div>
</div>
<div><div class="card"><h3>Rincian Pesanan</h3><div id="badge-platform" style="background:#fef9c3;padding:8px 12px;border-radius:10px;font-size:13px;font-weight:700;margin:10px 0">Platform: -</div><label>Jenis Transaksi</label><select id="jenis" onchange="gantiJenis()"><option value="barang">🛒 Barang (Dapat Resi)</option><option value="subscription">🔁 Subscription (Dapat Barcode)</option></select><label>Pilih Produk</label><select id="produk" onchange="updateRincian()"><option value="95000" data-nama="Kaos Premium">Kaos Premium - Rp 95.000</option><option value="320000" data-nama="Sneakers Urban">Sneakers Urban - Rp 320.000</option><option value="175000" data-nama="Tas Ransel">Tas Ransel - Rp 175.000</option><option value="99000" data-nama="Paket Pro - Subscription">Paket Pro Subscription - Rp 99.000</option></select><div style="display:grid;grid-template-columns:1fr 1fr;gap:10px"><div><label>Jumlah</label><input type="number" id="qty" value="1" min="1" oninput="updateRincian()"></div><div><label>Kode Promo</label><input id="promo" placeholder="ECOHUB10" oninput="updateRincian()"></div></div><div class="rincian" style="margin-top:12px"><div><span>Subtotal</span><b id="r-sub">Rp 0</b></div><div><span>Ongkir</span><b id="r-ongkir">Rp 0</b></div><div><span>Diskon</span><b id="r-diskon" style="color:#16a34a">- Rp 0</b></div><div><span>Admin</span><b>Rp 2.000</b></div><div style="font-weight:900;font-size:17px;border:none"><span>TOTAL</span><span id="r-total" style="color:#e11d48">Rp 0</span></div></div><button class="btn-main" id="btn-pesan" onclick="buatPesanan()">Buat Pesanan & Kirim ke Admin →</button><p style="font-size:12px;color:#888;text-align:center;margin-top:8px">Admin langsung dapat notif & data kamu sudah terisi otomatis di dashboard admin.</p></div></div></div>

<div class="popup" id="popup-sukses"><div class="popup-box"><div style="font-size:60px">✅</div><h2 style="margin:10px 0">Pesanan Berhasil!</h2><p id="popup-text" style="color:#555;line-height:1.6"></p><button class="btn-main" onclick="location.href='/pesanan-saya'">Lihat Pesanan Saya →</button></div></div>

<script>
let orders=JSON.parse(localStorage.getItem('ecohub_orders')||'[]');
let currentPlatform='Manual - Checkout Langsung';
function fmt(n){return 'Rp '+n.toLocaleString('id-ID')}
function getOngkir(){let r=document.querySelector('input[name="kurir"]:checked');return r?parseInt(r.dataset.ongkir):0}
function updateRincian(){let jenis=document.getElementById('jenis').value;let sel=document.getElementById('produk');let harga=parseInt(sel.value)||0;let qty=parseInt(document.getElementById('qty').value)||1;let ongkir=jenis==='subscription'?0:getOngkir();let sub=harga*qty;let diskon=document.getElementById('promo').value.toUpperCase()==='ECOHUB10'?Math.round(sub*0.10):0;let total=sub+ongkir-diskon+2000;document.getElementById('r-sub').innerText=fmt(sub);document.getElementById('r-ongkir').innerText=jenis==='subscription'?'GRATIS (Digital)':fmt(ongkir);document.getElementById('r-diskon').innerText='- '+fmt(diskon);document.getElementById('r-total').innerText=fmt(total);document.getElementById('badge-platform').innerText='Platform: '+currentPlatform;let bayar=document.querySelector('input[name="bayar"]:checked').value;document.getElementById('box-barcode').style.display=bayar==='QRIS'?'block':'none';document.getElementById('img-barcode').src='https://api.qrserver.com/v1/create-qr-code/?size=170x170&data=ECOHUB-'+total+'-'+Date.now();document.getElementById('barcode-nominal').innerText='Nominal: '+fmt(total);return{total,ongkir,diskon,sub}}
function gantiJenis(){let j=document.getElementById('jenis').value;document.getElementById('card-kurir').style.display=j==='subscription'?'none':'block';updateRincian()}
document.querySelectorAll('input[name="bayar"],input[name="kurir"]').forEach(el=>el.addEventListener('change',()=>{document.querySelectorAll('.opt').forEach(o=>o.classList.remove('active'));document.querySelectorAll('input:checked').forEach(c=>c.closest('.opt')&&c.closest('.opt').classList.add('active'));updateRincian()}));
window.addEventListener('DOMContentLoaded',()=>{
let params=new URLSearchParams(location.search);let buyNow=JSON.parse(localStorage.getItem('ecohub_buy_now')||'null');let cart=JSON.parse(localStorage.getItem('ecohub_cart')||'[]');let sel=document.getElementById('produk');
if(params.get('buy')==='now'&&buyNow){currentPlatform=buyNow.platform||'Beli Sekarang';let o=document.createElement('option');o.value=buyNow.harga;o.dataset.nama=buyNow.nama;o.text=buyNow.nama+' - '+fmt(buyNow.harga)+' (Beli Sekarang)';o.selected=true;sel.prepend(o);if(buyNow.nama.toLowerCase().includes('subscription')||buyNow.nama.toLowerCase().includes('paket')){document.getElementById('jenis').value='subscription';gantiJenis();}}
else if(params.get('from')==='cart'&&cart.length){let total=cart.reduce((a,b)=>a+b.harga*b.qty,0);let namaGabung=cart.map(x=>x.nama+' x'+x.qty).join(', ');currentPlatform=cart.map(x=>x.platform||'Marketplace').join(' + ');let o=document.createElement('option');o.value=total;o.dataset.nama='Paket Keranjang: '+namaGabung;o.text='Paket Keranjang ('+cart.length+' jenis) - '+fmt(total);o.selected=true;sel.prepend(o);document.getElementById('qty').value=1;}
updateRincian();
});
async function buatPesanan(){
  let nama=document.getElementById('nama').value.trim();
  let hp=document.getElementById('hp').value.trim();
  let alamat=document.getElementById('alamat').value.trim();
  if(!nama||!hp||!alamat){alert('Wajib isi: Nama, No. HP, dan Alamat!');return}
  let btn=document.getElementById('btn-pesan'); btn.innerText='⏳ Mengirim ke Admin...'; btn.disabled=true;
  let jenis=document.getElementById('jenis').value;
  let sel=document.getElementById('produk');
  let hitung=updateRincian();
  let bayar=document.querySelector('input[name="bayar"]:checked').value;
  let order={
    nama,hp,wa:hp,
    email:document.getElementById('email').value,
    alamat,catatan:document.getElementById('catatan').value,
    jenis,platform:currentPlatform,
    produk:sel.options[sel.selectedIndex].dataset.nama,
    qty:parseInt(document.getElementById('qty').value),
    bayar,
    kurir:jenis==='subscription'?'Digital - Barcode':document.querySelector('input[name="kurir"]:checked').value,
    total:hitung.total,ongkir:hitung.ongkir,diskon:hitung.diskon,
    status:'Menunggu Konfirmasi Admin'
  };
  try{
    let res=await fetch('/api/checkout',{
      method:'POST',
      headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content},
      body:JSON.stringify(order)
    });
    let data=await res.json();
    if(data.success){
      order.id='ECO-'+data.id; order.tgl=new Date().toLocaleString('id-ID'); order.resi='-'; order.barcode='-'; order.sudahDibaca=false;
      orders.unshift(order); localStorage.setItem('ecohub_orders',JSON.stringify(orders));
      localStorage.removeItem('ecohub_cart'); localStorage.removeItem('ecohub_buy_now');
      document.getElementById('popup-text').innerHTML='ID Pesanan: <b>ECO-'+data.id+'</b><br>Platform: '+currentPlatform+'<br>Total: <b>'+fmt(hitung.total)+'</b><br><br>Admin sudah dapat notif, tinggal tunggu konfirmasi ya!';
      document.getElementById('popup-sukses').style.display='flex';
    }else{ alert('Gagal simpan, coba lagi ya!'); btn.innerText='Buat Pesanan & Kirim ke Admin →'; btn.disabled=false; }
  }catch(e){ alert('Gagal koneksi ke server, coba lagi!'); btn.innerText='Buat Pesanan & Kirim ke Admin →'; btn.disabled=false; }
}
updateRincian();
</script></body></html>