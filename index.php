<?php
include 'koneksi.php';
session_start();
if(!isset($_SESSION['order'])) $_SESSION['order'] = [];

$kat = isset($_GET['kat'])? $_GET['kat'] : 'minuman';

// TAMBAH KE KERANJANG
if(isset($_GET['add'])){
    $id = (int)$_GET['add']; $jenis = $_GET['jenis'] ?? 'normal';
    $stmtMenu = $pdo->prepare("SELECT * FROM menu WHERE id = ?");
    $stmtMenu->execute([$id]);
    $m = $stmtMenu->fetch();
    if (!$m) {
        header("Location: index.php?kat=" . urlencode($kat)); exit;
    }

    // Tentukan harga
    if(strtolower($m['kategori']) == 'minuman'){
        $harga = ($jenis == 'dingin')? $m['harga_dingin'] : $m['harga_panas'];
    } else {
        $harga = $m['harga_panas'] ?: $m['harga'];
        $jenis = 'normal';
    }

    $key = $id.'_'.$jenis;
    if(isset($_SESSION['order'][$key])){
        $_SESSION['order'][$key]['jumlah']++;
    } else {
        $_SESSION['order'][$key] = [
            'id'=>$m['id'],
            'nama'=>$m['nama_menu'],
            'harga'=>$harga,
            'jenis'=>$jenis,
            'jumlah'=>1
        ];
    }
    header("Location: index.php?kat=$kat"); exit;
}

// HAPUS ITEM DARI KERANJANG
if(isset($_GET['hapus_item'])){
    $key = $_GET['hapus_item'];
    unset($_SESSION['order'][$key]);
    header("Location: index.php?kat=$kat"); exit;
}

// KIRIM PESAN KE DATABASE
if(isset($_POST['kirim_pesanan'])){
    $nama_raw = trim($_POST['nama_pelanggan'] ?? '');
    $metode = (isset($_POST['metode_bayar']) && $_POST['metode_bayar'] === 'qris') ? 'qris' : 'tunai';
    if(empty($nama_raw)){
        echo "<script>alert('Nama wajib diisi');</script>";
    } elseif(empty($_SESSION['order'])){
        header("Location: index.php?kat=" . urlencode($kat)); exit;
    } else {
        $tgl = date('Y-m-d H:i:s');
        $total = 0;

        $pdo->beginTransaction();
        try {
            // 1. Simpan ke tabel pesanan
            $stmtOrder = $pdo->prepare("INSERT INTO pesanan(nama_kasir,nama_pelanggan,nama_pemesan,tanggal,total_harga,status,metode_bayar) VALUES('Pelanggan',?,?,?,'0','pending',?) RETURNING id");
            $stmtOrder->execute([$nama_raw, $nama_raw, $tgl, $metode]);
            $id_pesanan = (int)$stmtOrder->fetchColumn();

            // 2. Simpan detail pesanan
            $stmtDetail = $pdo->prepare("INSERT INTO detail_pesanan(id_pesanan,id_menu,nama_menu,harga_jual,jumlah,modal,jenis) VALUES(?,?,?,?,?,0,?)");
            foreach($_SESSION['order'] as $item){
                $hj = (int)$item['harga'];
                $qty = (int)$item['jumlah'];
                $total += $hj * $qty;
                $jenis_db = ($item['jenis'] == 'normal')? '' : $item['jenis'];
                $stmtDetail->execute([$id_pesanan, (int)$item['id'], $item['nama'], $hj, $qty, $jenis_db]);
            }

            // 3. Update total harga
            $stmtUpdate = $pdo->prepare("UPDATE pesanan SET total_harga = ? WHERE id = ?");
            $stmtUpdate->execute([$total, $id_pesanan]);
            $pdo->commit();
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }

        unset($_SESSION['order']);
        $_SESSION['pesanan_sukses'] = [
            'id' => $id_pesanan,
            'nama' => $nama_raw,
            'total' => $total,
            'metode' => $metode
        ];
        header("Location: index.php?kat=" . urlencode($kat)); exit;
    }
}

$sukses = null;
if(isset($_SESSION['pesanan_sukses'])){
    $sukses = $_SESSION['pesanan_sukses'];
    unset($_SESSION['pesanan_sukses']);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<title>BRO'S WARKOP — Menu & Pemesanan</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
<style>
:root{
    --hitam:#0A0A0C;
    --orange:#FF6B00;
    --orange-hover:#FF8524;
    --orange-soft:rgba(255,107,0,0.14);
    --abu:#141418;
    --abu2:#1C1C22;
    --border:#2A2A34;
    --putih:#FFFFFF;
    --muted:#A1A1AA;
}
*{box-sizing:border-box;}
body{
    background:var(--hitam);
    color:var(--putih);
    font-family:'Plus Jakarta Sans','Segoe UI',Arial,sans-serif;
    margin:0;
    padding-bottom:100px;
}
header{
    background:#000000;
    padding:8px 0 14px;
    text-align:center;
    border-bottom:2px solid var(--orange);
    overflow:hidden;
}
.brand-wrap{
    width:100%;
    display:flex;
    flex-direction:column;
    align-items:center;
    justify-content:center;
    gap:10px;
}
.brand-banner{
    width:100%;
    display:flex;
    align-items:center;
    justify-content:center;
}
.brand-banner::before,
.brand-banner::after{
    content:"";
    flex:1;
    height:2px;
}
.brand-banner::before{
    background:linear-gradient(90deg, transparent 0%, rgba(255,107,0,0.85) 100%);
}
.brand-banner::after{
    background:linear-gradient(270deg, transparent 0%, rgba(255,107,0,0.85) 100%);
}
.brand-logo{
    width:min(100%, 580px);
    height:auto;
    max-height:240px;
    object-fit:contain;
    display:block;
    mix-blend-mode:lighten;
    -webkit-mask-image:radial-gradient(ellipse at center, #000 76%, transparent 99%);
    mask-image:radial-gradient(ellipse at center, #000 76%, transparent 99%);
}
.brand-badge{
    font-size:12px;
    letter-spacing:1.8px;
    text-transform:uppercase;
    color:var(--putih);
    font-weight:800;
    background:linear-gradient(135deg, rgba(255,107,0,0.22), rgba(255,107,0,0.08));
    border:1px solid var(--orange);
    padding:5px 18px;
    border-radius:999px;
}
.filter{
    display:flex;
    justify-content:center;
    gap:10px;
    padding:12px 16px;
    background:rgba(16,16,20,0.94);
    backdrop-filter:blur(10px);
    border-bottom:1px solid var(--border);
    position:sticky;
    top:0;
    z-index:50;
}
.filter a{
    padding:9px 22px;
    background:var(--abu2);
    color:var(--muted);
    text-decoration:none;
    border-radius:999px;
    font-weight:700;
    font-size:14px;
    border:1px solid var(--border);
    transition:all 0.2s ease;
}
.filter a:hover{
    color:var(--putih);
    border-color:var(--orange);
}
.filter a.active{
    background:linear-gradient(135deg,var(--orange),var(--orange-hover));
    color:var(--putih);
    border-color:var(--orange);
    box-shadow:0 4px 14px rgba(255,107,0,0.35);
}
.menu-container{
    max-width:1180px;
    margin:0 auto;
    padding:22px 16px;
}
.grid{
    display:grid;
    grid-template-columns:repeat(auto-fill, minmax(195px, 1fr));
    gap:18px;
    align-items:stretch;
}
.card{
    background:linear-gradient(165deg,#18181E 0%,#111115 100%);
    border-radius:16px;
    padding:12px;
    border:1px solid var(--border);
    display:flex;
    flex-direction:column;
    height:100%;
    transition:transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
}
.card:hover{
    transform:translateY(-4px);
    border-color:var(--orange);
    box-shadow:0 10px 26px rgba(255,107,0,0.16);
}
.card-img-wrap{
    width:100%;
    aspect-ratio:4/3;
    border-radius:11px;
    overflow:hidden;
    background:#1E1E26;
    margin-bottom:11px;
}
.card-img-wrap img{
    width:100%;
    height:100%;
    object-fit:cover;
    display:block;
}
.card-body{
    flex:1;
    display:flex;
    flex-direction:column;
    justify-content:space-between;
}
.card-info{
    text-align:left;
}
.card h4{
    font-size:15px;
    font-weight:700;
    margin:0 0 8px 0;
    color:var(--putih);
    line-height:1.35;
}
.price-list{
    display:flex;
    flex-direction:column;
    gap:3px;
}
.price-row{
    display:flex;
    justify-content:space-between;
    align-items:center;
    font-size:12.5px;
    color:var(--muted);
}
.price-row b{
    color:var(--orange);
    font-weight:700;
}
.price-single{
    font-size:15px;
    font-weight:800;
    color:var(--orange);
}
.btn-jenis{
    display:flex;
    gap:8px;
    margin-top:12px;
}
.btn-jenis a{
    flex:1;
    padding:9px 8px;
    font-size:12px;
    text-decoration:none;
    border-radius:9px;
    font-weight:700;
    text-align:center;
    letter-spacing:0.3px;
    transition:opacity 0.2s ease, transform 0.15s ease;
}
.btn-jenis a:active{transform:scale(0.97);}
.panas{background:var(--orange); color:var(--putih);}
.dingin{background:#0EA5E9; color:var(--putih);}
.tambah{background:linear-gradient(135deg,var(--orange),var(--orange-hover)); color:var(--putih);}
.keranjang-bawah{
    position:fixed;
    bottom:14px;
    left:16px;
    right:16px;
    max-width:560px;
    margin:0 auto;
    background:linear-gradient(135deg,var(--orange),var(--orange-hover));
    color:var(--putih);
    padding:15px 20px;
    border-radius:14px;
    text-align:center;
    font-weight:800;
    font-size:16px;
    cursor:pointer;
    z-index:99;
    box-shadow:0 10px 28px rgba(255,107,0,0.4);
}
.popup{
    position:fixed;
    bottom:82px;
    left:16px;
    right:16px;
    max-width:560px;
    margin:0 auto;
    background:var(--abu);
    padding:20px;
    border:1px solid var(--orange);
    border-radius:16px;
    display:none;
    z-index:98;
    max-height:78vh;
    overflow-y:auto;
    box-shadow:0 20px 50px rgba(0,0,0,0.85);
}
.popup input[type="text"]{
    width:100%;
    padding:12px;
    background:var(--abu2);
    color:var(--putih);
    border:1px solid var(--border);
    border-radius:10px;
    margin-bottom:12px;
    font-family:inherit;
}
.popup input[type="text"]:focus{
    outline:none;
    border-color:var(--orange);
}
.popup button{
    width:100%;
    padding:13px;
    background:linear-gradient(135deg,var(--orange),var(--orange-hover));
    color:var(--putih);
    font-weight:800;
    border:none;
    border-radius:10px;
    cursor:pointer;
    font-family:inherit;
    font-size:14px;
}
.order-list{
    background:var(--abu2);
    border:1px solid var(--border);
    border-radius:10px;
    padding:10px 12px;
    margin-bottom:12px;
    max-height:150px;
    overflow-y:auto;
}
.order-item{
    display:flex;
    justify-content:space-between;
    align-items:center;
    font-size:13px;
    padding:5px 0;
    border-bottom:1px solid #2A2A34;
}
.order-item:last-child{border-bottom:none;}
.hapus-item{color:#FF5722; text-decoration:none; font-weight:bold; margin-left:8px; font-size:16px;}
.pay-label{display:block; margin-bottom:6px; font-size:13px; font-weight:700; color:var(--muted);}
.pay-options{display:flex; gap:10px; margin-bottom:12px;}
.pay-option{
    flex:1;
    display:flex;
    align-items:center;
    gap:8px;
    background:var(--abu2);
    border:2px solid var(--border);
    border-radius:10px;
    padding:10px 12px;
    cursor:pointer;
    font-weight:700;
    font-size:14px;
    transition:all 0.2s ease;
}
.pay-option input{accent-color:var(--orange); width:18px; height:18px; margin:0;}
.pay-option.selected{border-color:var(--orange); background:var(--orange-soft); color:var(--putih);}
.qris-box{
    display:none;
    background:var(--abu2);
    border:1px solid var(--orange);
    border-radius:12px;
    padding:14px;
    text-align:center;
    margin-bottom:12px;
}
.qris-box img{max-width:220px; width:100%; background:#FFF; padding:8px; border-radius:10px;}
.qris-box p{margin:8px 0 0 0; font-size:13px; color:#DDD;}
.modal-overlay{
    position:fixed;
    inset:0;
    background:rgba(0,0,0,0.85);
    backdrop-filter:blur(4px);
    display:flex;
    align-items:center;
    justify-content:center;
    z-index:200;
    padding:16px;
}
.modal-box{
    background:var(--abu);
    border:2px solid var(--orange);
    border-radius:16px;
    padding:24px;
    max-width:370px;
    width:100%;
    text-align:center;
    box-shadow:0 20px 50px rgba(0,0,0,0.7);
}
.modal-box h3{color:var(--orange); margin-top:0;}
.modal-box img{max-width:240px; width:100%; background:#FFF; padding:8px; border-radius:10px; margin:10px 0;}
.modal-box button{
    width:100%;
    padding:12px;
    background:linear-gradient(135deg,var(--orange),var(--orange-hover));
    color:var(--putih);
    font-weight:800;
    border:none;
    border-radius:10px;
    cursor:pointer;
    margin-top:12px;
}
@media (max-width:480px){
    .grid{grid-template-columns:repeat(2, 1fr); gap:12px;}
    .menu-container{padding:16px 12px;}
    .filter{gap:8px; padding:10px 12px;}
    .filter a{padding:8px 14px; font-size:13px;}
    .card{padding:10px;}
    .card h4{font-size:14px;}
    .btn-jenis a{padding:8px 4px; font-size:11px;}
}
</style>
</head>
<body>

<header>
    <div class="brand-wrap">
        <div class="brand-banner">
            <img src="img/logo.jpg" alt="BRO'S WARKOP" class="brand-logo">
        </div>
        <span class="brand-badge">Harga Warkop Rasa Cafe</span>
    </div>
</header>

<div class="filter">
    <a href="index.php?kat=makanan" class="<?=($kat=='makanan')?'active':''?>">Makanan</a>
    <a href="index.php?kat=minuman" class="<?=($kat=='minuman')?'active':''?>">Minuman</a>
    <a href="index.php?kat=cemilan" class="<?=($kat=='cemilan')?'active':''?>">Cemilan</a>
</div>

<div class="menu-container">
<div class="grid">
<?php
$stmtMenuList = $pdo->prepare("SELECT * FROM menu WHERE LOWER(kategori) = LOWER(?) AND status = 'tersedia' ORDER BY nama_menu ASC");
$stmtMenuList->execute([$kat]);
$menuList = $stmtMenuList->fetchAll();
foreach($menuList as $d){?>
    <div class="card">
        <div class="card-img-wrap">
            <img src="img/<?=htmlspecialchars($d['gambar'])?>" onerror="this.src='https://via.placeholder.com/300x225/1C1C22/FF6B00?text=BRO%27S+WARKOP'">
        </div>
        <div class="card-body">
            <div class="card-info">
                <h4><?=htmlspecialchars($d['nama_menu'])?></h4>
                <?php if(strtolower($d['kategori']) == 'minuman'){?>
                    <div class="price-list">
                        <div class="price-row"><span>Panas</span><b>Rp<?=number_format($d['harga_panas'])?></b></div>
                        <div class="price-row"><span>Dingin</span><b>Rp<?=number_format($d['harga_dingin'])?></b></div>
                    </div>
                <?php } else {?>
                    <div class="price-list">
                        <div class="price-single">Rp<?=number_format($d['harga_panas'] ?: $d['harga'])?></div>
                    </div>
                <?php }?>
            </div>
            <?php if(strtolower($d['kategori']) == 'minuman'){?>
                <div class="btn-jenis">
                    <a href="index.php?add=<?=$d['id']?>&jenis=panas&kat=<?=$kat?>" class="panas">PANAS</a>
                    <a href="index.php?add=<?=$d['id']?>&jenis=dingin&kat=<?=$kat?>" class="dingin">DINGIN</a>
                </div>
            <?php } else {?>
                <div class="btn-jenis">
                    <a href="index.php?add=<?=$d['id']?>&jenis=normal&kat=<?=$kat?>" class="tambah">+ TAMBAH</a>
                </div>
            <?php }?>
        </div>
    </div>
<?php }?>
</div>
</div>

<?php if(count($_SESSION['order']) > 0){
    $total_item = array_sum(array_column($_SESSION['order'], 'jumlah'));
    $total_harga = 0;
    foreach($_SESSION['order'] as $i){$total_harga += $i['harga']*$i['jumlah'];}
?>
<div class="keranjang-bawah" onclick="document.getElementById('popup').style.display='block'">
    🛒 Kirim Pesanan (<?=$total_item?> Item - Rp<?=number_format($total_harga)?>)
</div>
<div class="popup" id="popup">
    <form method="POST">
        <h3 style="color:var(--orange); margin-top:0;">Konfirmasi Pesanan</h3>
        <div class="order-list">
            <?php foreach($_SESSION['order'] as $key => $item):
                $jenis_lbl = ($item['jenis'] != 'normal') ? ' ('.ucfirst($item['jenis']).')' : '';
            ?>
            <div class="order-item">
                <span><?=htmlspecialchars($item['nama']).$jenis_lbl?> x<?=$item['jumlah']?></span>
                <span>
                    Rp<?=number_format($item['harga'] * $item['jumlah'])?>
                    <a href="index.php?hapus_item=<?=urlencode($key)?>&kat=<?=$kat?>" class="hapus-item" title="Hapus item">&times;</a>
                </span>
            </div>
            <?php endforeach; ?>
            <div style="text-align:right; font-weight:bold; color:var(--orange); margin-top:6px;">
                Total: Rp<?=number_format($total_harga)?>
            </div>
        </div>

        <label class="pay-label">Nama Anda:</label>
        <input type="text" name="nama_pelanggan" placeholder="Contoh: Budi" required>

        <label class="pay-label">Metode Pembayaran:</label>
        <div class="pay-options">
            <label class="pay-option selected" id="optTunai">
                <input type="radio" name="metode_bayar" value="tunai" checked onchange="togglePayment('tunai')">
                <span>💵 Tunai</span>
            </label>
            <label class="pay-option" id="optQris">
                <input type="radio" name="metode_bayar" value="qris" onchange="togglePayment('qris')">
                <span>📱 QRIS</span>
            </label>
        </div>

        <div class="qris-box" id="qrisPreviewBox">
            <div style="font-weight:bold; color:var(--orange); margin-bottom:8px;">Scan QRIS Pembayaran</div>
            <img src="img/qris.jpg" alt="QRIS BRO'S Warkop">
            <div style="font-size:16px; font-weight:bold; color:var(--orange); margin-top:8px;">Total: Rp<?=number_format($total_harga)?></div>
            <p>Scan QRIS di atas dengan e-wallet / m-banking, lalu klik <b>KIRIM KE KASIR</b>.</p>
        </div>

        <button type="submit" name="kirim_pesanan">KIRIM KE KASIR</button>
        <button type="button" onclick="document.getElementById('popup').style.display='none'" style="background:#555; color:white; margin-top:8px;">BATAL</button>
    </form>
</div>
<script>
function togglePayment(val){
    document.getElementById('optTunai').classList.toggle('selected', val === 'tunai');
    document.getElementById('optQris').classList.toggle('selected', val === 'qris');
    document.getElementById('qrisPreviewBox').style.display = (val === 'qris') ? 'block' : 'none';
}
</script>
<?php }?>

<?php if($sukses): ?>
<div class="modal-overlay" id="suksesModal">
    <div class="modal-box">
        <?php if($sukses['metode'] === 'qris'): ?>
            <h3>📱 Pembayaran QRIS</h3>
            <p style="font-size:14px; margin:6px 0;">Pesanan <b>#<?=$sukses['id']?></b> atas nama <b><?=htmlspecialchars($sukses['nama'])?></b> telah dikirim!</p>
            <div style="font-size:20px; font-weight:bold; color:var(--orange); margin:6px 0;">Rp<?=number_format($sukses['total'])?></div>
            <img src="img/qris.jpg" alt="QRIS Pembayaran">
            <p style="font-size:13px; color:#CCC; margin:6px 0;">Silakan selesaikan scan QRIS di atas (jika belum) dan tunjukkan bukti bayar ke kasir.</p>
        <?php else: ?>
            <h3>✅ Pesanan Terkirim!</h3>
            <p style="font-size:14px; margin:8px 0;">Pesanan <b>#<?=$sukses['id']?></b> atas nama <b><?=htmlspecialchars($sukses['nama'])?></b> telah masuk ke kasir.</p>
            <div style="font-size:20px; font-weight:bold; color:var(--orange); margin:8px 0;">Total: Rp<?=number_format($sukses['total'])?></div>
            <p style="font-size:13px; color:#CCC; margin:6px 0;">Metode: <b>TUNAI</b> — Silakan bayar di kasir dan tunggu pesanan Anda.</p>
        <?php endif; ?>
        <button type="button" onclick="document.getElementById('suksesModal').style.display='none'">TUTUP</button>
    </div>
</div>
<?php endif; ?>
</body></html>