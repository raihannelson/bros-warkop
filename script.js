let cart = [];

// Tab System
document.querySelectorAll('.tab-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
        btn.classList.add('active');
        document.getElementById(btn.dataset.tab).classList.add('active');
    });
});

window.tambahKeKeranjang = function(nama, harga, kategori) {
    let varian = "";
    
    // Jika minuman, tanya mau panas atau dingin
    if (kategori === 'minuman') {
        let pilihan = prompt("Ketik 'P' untuk Panas atau 'D' untuk Dingin:", "D");
        if (pilihan === null) return; // Batal jika klik cancel
        varian = (pilihan.toLowerCase() === 'p') ? " (Panas)" : " (Dingin)";
    }

    const namaLengkap = nama + varian;
    const ada = cart.find(i => i.name === namaLengkap);
    
    if (ada) { 
        ada.quantity++; 
    } else { 
        cart.push({ name: namaLengkap, price: harga, quantity: 1 }); 
    }
    updateCart();
};

function updateCart() {
    const itemsEl = document.getElementById('cartItems');
    const totalEl = document.getElementById('totalPrice');
    const btn = document.getElementById('checkoutBtn');
    if (cart.length === 0) {
        itemsEl.innerHTML = '<p class="empty-cart">Keranjang kosong.</p>';
        totalEl.textContent = 'Rp 0';
        btn.disabled = true;
        return;
    }
    let html = ''; let total = 0;
    cart.forEach((item, idx) => {
        total += (item.price * item.quantity);
        html += `<div style="color:white; display:flex; justify-content:space-between; margin-bottom:10px;">
            <span>${item.name} (x${item.quantity})</span>
            <span>Rp ${(item.price * item.quantity).toLocaleString()} <button onclick="hapus(${idx})" style="color:red; background:none; border:none; cursor:pointer;">x</button></span>
        </div>`;
    });
    itemsEl.innerHTML = html;
    totalEl.textContent = `Rp ${total.toLocaleString()}`;
    btn.disabled = false;
}

window.hapus = function(idx) { cart.splice(idx, 1); updateCart(); };

document.getElementById('checkoutBtn').addEventListener('click', function() {
    const nama = document.getElementById('nama_pemesan').value.trim();
    const metode = document.querySelector('input[name="payment"]:checked').value;
    const totalHarga = cart.reduce((s, i) => s + (i.price * i.quantity), 0);

    if (!nama) { alert("Isi nama dulu bro!"); return; }

    const dataKirim = {
        nama_pemesan: nama,
        total: totalHarga,
        metode: metode,
        items: cart.map(i => ({ name: i.name, price: i.price, qty: i.quantity }))
    };

    fetch('simpan_pesanan.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(dataKirim)
    })
    .then(r => r.json())
    .then(res => {
        if (res.success) {
            if (metode === 'qris') {
                document.getElementById('modalTotal').textContent = `Rp ${totalHarga.toLocaleString()}`;
                document.getElementById('qrisModal').style.display = 'flex';
            } else { alert("Pesanan masuk! Bayar di kasir ya."); tutupPesanan(); }
        } else { alert("Gagal simpan ke database."); }
    }).catch(() => alert("Error koneksi server!"));
});

window.tutupPesanan = function() {
    document.getElementById('qrisModal').style.display = 'none';
    cart = []; document.getElementById('nama_pemesan').value = '';
    updateCart(); window.scrollTo(0,0);
};