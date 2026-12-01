

async function loadProducts(type = null) {
    const container = document.getElementById('product-grid');
    console.log('Container ketemu?', container);
    console.log('Mau fetch ke:', type ? `${API_URL}/${type}` : API_URL);

    if (!container) {
        alert('ID product-grid tidak ketemu di HTML!');
        return;
    }

    let url = API_URL;
    if (type) url = `${API_URL}/${type}`;

    try {
        const res = await fetch(url);
        console.log('Status fetch:', res.status);
        const products = await res.json();
        console.log('Data:', products);

        if (products.length === 0) {
            container.innerHTML = '<p>Data kosong, seeder belum jalan</p>';
            return;
        }

        container.innerHTML = '';
        products.forEach(p => {
            container.innerHTML += `
                <div class="card" style="border:1px solid #ddd; padding:15px; margin:10px; border-radius:8px;">
                    <span style="background:green; color:white; padding:2px 8px; border-radius:4px;">${p.type}</span>
                    <h3>${p.name}</h3>
                    <p>${p.description}</p>
                    <b>Rp ${p.price}</b> | Stok: ${p.stock}
                </div>
            `;
        });
    } catch (e) {
        console.error(e);
        container.innerHTML = `<p style="color:red;">GAGAL FETCH: ${e.message} <br> Cek 1: php artisan serve masih nyala? <br> Cek 2: Buka tab baru http://127.0.0.1:8000/api/products/tokopedia bisa?</p>`;
    }
}

const page = window.location.pathname;
if (page.includes('Tokopedia')) loadProducts('tokopedia');
else if (page.includes('Mbizmarket')) loadProducts('mbizmarket');
else if (page.includes('marketplace')) loadProducts('marketplace');
else if (page.includes('dropshipping')) loadProducts('dropship');
else if (page.includes('subscription')) loadProducts('subscription');
else loadProducts();