<?php
session_start();
include 'koneksi.php';
if(!isset($_SESSION['user'])) header("Location: login.php");

// TAMBAH PENGELUARAN
if(isset($_POST['simpan_pengeluaran'])){
    $kategori=trim($_POST['kategori']); $ket=trim($_POST['keterangan']); $jumlah=(int)$_POST['jumlah']; $user=$_SESSION['user'];
    $stmt = $pdo->prepare('INSERT INTO pengeluaran (kategori, keterangan, jumlah, "user") VALUES (?, ?, ?, ?)');
    $stmt->execute([$kategori, $ket, $jumlah, $user]);
    header("Location: kasir.php?page=pengeluaran");
    exit;
}

// HAPUS PENGELUARAN - INI BARUNYA
if(isset($_GET['hapus_pengeluaran'])){ 
    $id=(int)$_GET['hapus_pengeluaran']; 
    $stmt = $pdo->prepare("DELETE FROM pengeluaran WHERE id = ?");
    $stmt->execute([$id]); 
    header("Location: kasir.php?page=pengeluaran"); 
    exit; 
}

// UPDATE STATUS PESAN
if(isset($_GET['proses'])){ $id=(int)$_GET['proses']; $pdo->prepare("UPDATE pesanan SET status = 'proses' WHERE id = ?")->execute([$id]); header("Location: kasir.php?filter=proses"); exit; }
if(isset($_GET['selesai'])){ $id=(int)$_GET['selesai']; $pdo->prepare("UPDATE pesanan SET status = 'selesai' WHERE id = ?")->execute([$id]); header("Location: kasir.php?filter=selesai"); exit; }

$page = isset($_GET['page']) ? $_GET['page'] : 'pesanan';
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'pending';
$tgl_awal = isset($_GET['tgl_awal']) ? $_GET['tgl_awal'] : date('Y-m-d');
$tgl_akhir = isset($_GET['tgl_akhir']) ? $_GET['tgl_akhir'] : date('Y-m-d');
?>
<!DOCTYPE html>
<html lang="id"><head>
<title>KASIR - BRO'S WARKOP</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
:root{ --hitam:#0A0A0C; --kuning:#FF6B00; --abu:#141418; --abu2:#1C1C22; --putih:#FFF; --hijau:#22C55E; --biru:#3B82F6; --merah:#EF4444;}
*{box-sizing:border-box;}
body{background:var(--hitam); color:var(--putih); font-family:'Segoe UI',Arial,sans-serif; margin:0; padding:20px;}
header{text-align:center; padding:16px 20px; background:#000; border-radius:14px; margin-bottom:20px; border:1px solid var(--kuning);}
.kasir-logo{max-height:64px; width:auto; display:block; margin:0 auto 8px; object-fit:contain;}
header h1{color:var(--kuning); margin:0; font-size:20px;}
.menu-atas{display:flex; gap:10px; justify-content:center; margin-bottom:20px; flex-wrap:wrap;}
.menu-atas a{padding:10px 20px; background:var(--abu); color:white; text-decoration:none; border-radius:999px; font-weight:bold; border:1px solid #2A2A34; transition:all 0.2s;}
.menu-atas a.active{background:var(--kuning); color:#FFF; border-color:var(--kuning);}
.grid-kasir{display:grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap:20px;}
.card-pesanan{background:var(--abu); border:1px solid #2A2A34; border-radius:14px; padding:16px;}
.card-pesanan.pending{border-color:var(--kuning);}.card-pesanan.proses{border-color:var(--biru);}.card-pesanan.selesai{border-color:var(--hijau); opacity:0.75;}
.card-pesanan h3{color:var(--kuning); margin:0 0 8px 0; display:flex; justify-content:space-between; font-size:16px;}
.item-list{margin:10px 0; padding:10px; background:var(--abu2); border-radius:10px; max-height:200px; overflow-y:auto;}
.item-list div{display:flex; justify-content:space-between; padding:4px 0; font-size:14px;}
.total{text-align:right; font-size:18px; font-weight:bold; color:var(--kuning); margin:10px 0;}
.btn-aksi{display:flex; gap:10px;} .btn-aksi a{flex:1; text-align:center; padding:10px; border-radius:10px; text-decoration:none; font-weight:bold; color:white;}
.btn-cetak{background:var(--kuning); color:#FFF!important;}.btn-proses{background:var(--biru);}.btn-selesai{background:var(--hijau);}
.kosong{text-align:center; padding:50px; color:#777; grid-column: 1 / -1;}
.box-laporan{background:var(--abu); padding:20px; border-radius:14px; border:1px solid var(--kuning);}
.filter-tgl{display:flex; gap:10px; margin-bottom:20px; flex-wrap:wrap; align-items:flex-end;}
.filter-tgl input{padding:10px; background:var(--abu2); color:white; border:1px solid #2A2A34; border-radius:8px;}
.filter-tgl button{padding:10px 20px; background:var(--kuning); color:#FFF; border:none; border-radius:8px; font-weight:bold; cursor:pointer;}
.kartu-omset{display:grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap:15px; margin-bottom:20px;}
.card-omset{background:var(--abu2); padding:20px; border-radius:12px; text-align:center; border-left:4px solid var(--kuning);}
.card-omset.laba{border-left-color:var(--hijau);}
.card-omset h4{margin:0; color:#BBB; font-size:14px;}
.card-omset p{margin:10px 0 0 0; font-size:24px; font-weight:bold; color:var(--kuning);}
.tabel-laporan{width:100%; border-collapse:collapse; background:var(--abu2);}
.tabel-laporan th{background:var(--kuning); color:#FFF; padding:12px;}
.tabel-laporan td{padding:10px; border:1px solid #2A2A34; text-align:center;}
.form-pengeluaran input, .form-pengeluaran select{padding:10px; margin:5px; background:var(--abu2); color:white; border:1px solid #2A2A34; border-radius:8px;}
.btn-hapus{background:var(--merah); color:white; padding:5px 10px; border-radius:6px; text-decoration:none; font-size:12px; font-weight:bold;}
</style>
</head><body>

<header>
    <img src="img/logo.jpg" alt="BRO'S WARKOP" class="kasir-logo">
    <h1>HALAMAN KASIR</h1>
    <div style="display:flex; justify-content:space-between; align-items:center; margin-top:10px;">
        <span>Login sebagai: <b style="color:#FF6B00;"><?=$_SESSION['user']?></b> [<?=$_SESSION['role']?>]</span>
        <a href="logout.php" style="background:var(--merah); color:white; padding:8px 15px; border-radius:8px; text-decoration:none; font-weight:bold;">LOGOUT</a>
    </div>
</header>

<div class="menu-atas">
    <a href="kasir.php?page=pesanan" class="<?=($page=='pesanan')?'active':''?>">Pesanan</a>
    <a href="kasir.php?page=laporan" class="<?=($page=='laporan')?'active':''?>">Laporan</a>
    <a href="kasir.php?page=pengeluaran" class="<?=($page=='pengeluaran')?'active':''?>">Pengeluaran</a>
    <?php if($_SESSION['role'] == 'admin'){?><a href="admin_dashboard.php">Admin Menu</a><?php }?>
</div>

<?php if($page == 'pesanan'){?>
    <div class="menu-atas" style="margin-top:-10px;">
        <a href="kasir.php?page=pesanan&filter=pending" class="<?=($filter=='pending')?'active':''?>">Pesanan Baru</a>
        <a href="kasir.php?page=pesanan&filter=proses" class="<?=($filter=='proses')?'active':''?>">Diproses</a>
        <a href="kasir.php?page=pesanan&filter=selesai" class="<?=($filter=='selesai')?'active':''?>">Selesai</a>
    </div>
    <div class="grid-kasir">
    <?php
    $stmtQ = $pdo->prepare("SELECT * FROM pesanan WHERE status = ? ORDER BY tanggal ASC");
    $stmtQ->execute([$filter]);
    $pesananList = $stmtQ->fetchAll();
    if(count($pesananList) == 0){ echo "<div class='kosong'>Belum ada pesanan '".htmlspecialchars($filter)."'</div>"; }
    $stmtDetail = $pdo->prepare("SELECT * FROM detail_pesanan WHERE id_pesanan = ?");
    foreach($pesananList as $p){ $id=$p['id'];
        $metode = (!empty($p['metode_bayar']) && $p['metode_bayar'] !== '-') ? strtoupper($p['metode_bayar']) : 'TUNAI';
        $badge_bg = ($metode === 'QRIS') ? '#00BCD4' : '#4CAF50';
    ?>
        <div class='card-pesanan <?=$filter?>'>
            <h3>Pesanan #<?=$id?> <span style="background:#555; padding:3px 8px; border-radius:5px; font-size:11px;"><?=htmlspecialchars($p['nama_pelanggan'])?></span></h3>
            <div style="font-size:13px; color:#BBB; margin-bottom:10px; display:flex; justify-content:space-between; align-items:center;">
                <span>Jam: <?=date('d/m H:i', strtotime($p['tanggal']))?></span>
                <span style="background:<?=$badge_bg?>; color:#000; padding:2px 8px; border-radius:4px; font-size:11px; font-weight:bold;"><?=$metode?></span>
            </div>
            <div class='item-list'>
            <?php $stmtDetail->execute([$id]); $details = $stmtDetail->fetchAll(); foreach($details as $d){ $jenis=$d['jenis']? "(".ucfirst($d['jenis']).")" : ""; $sub=$d['harga_jual']*$d['jumlah']; echo "<div><span>".htmlspecialchars($d['nama_menu'])." ".htmlspecialchars($jenis)." x$d[jumlah]</span><span>Rp".number_format($sub)."</span></div>"; }?>
            </div>
            <div class='total'>Total: Rp<?=number_format($p['total_harga'])?></div>
            <div class='btn-aksi'>
                <a href='cetak_struk.php?id=<?=$id?>' target='_blank' class='btn-cetak'>CETAK</a>
                <?php if($filter=='pending') echo "<a href='kasir.php?page=pesanan&proses=$id' class='btn-proses'>PROSES</a>";?>
                <?php if($filter=='proses') echo "<a href='kasir.php?page=pesanan&selesai=$id' class='btn-selesai'>SELESAI</a>";?>
            </div>
        </div>
    <?php }?>
    </div>

<?php } elseif($page == 'laporan'){?>
    <div class="box-laporan">
        <h2 style="color:var(--kuning);">📊 Laporan Penjualan</h2>
        <form method="GET"><input type="hidden" name="page" value="laporan">
            <div class="filter-tgl">
                <div><label>Tanggal Awal</label><br><input type="date" name="tgl_awal" value="<?=$tgl_awal?>"></div>
                <div><label>Tanggal Akhir</label><br><input type="date" name="tgl_akhir" value="<?=$tgl_akhir?>"></div>
                <div><button type="submit">TAMPILKAN</button></div>
            </div>
        </form>

        <?php 
        $stmtOmset = $pdo->prepare("SELECT COALESCE(SUM(total_harga), 0) AS omset FROM pesanan WHERE status = 'selesai' AND DATE(tanggal) BETWEEN ? AND ?");
        $stmtOmset->execute([$tgl_awal, $tgl_akhir]);
        $omset = (int)$stmtOmset->fetchColumn();
        $stmtPengeluaran = $pdo->prepare("SELECT COALESCE(SUM(jumlah), 0) AS total FROM pengeluaran WHERE DATE(tanggal) BETWEEN ? AND ?");
        $stmtPengeluaran->execute([$tgl_awal, $tgl_akhir]);
        $pengeluaran = (int)$stmtPengeluaran->fetchColumn();
        $laba = $omset - $pengeluaran;
        ?>
        <div class="kartu-omset">
            <div class="card-omset"><h4>Total Omset</h4><p>Rp<?=number_format($omset)?></p></div>
            <div class="card-omset"><h4>Total Pengeluaran</h4><p style="color:var(--merah);">Rp<?=number_format($pengeluaran)?></p></div>
            <div class="card-omset laba"><h4>Laba Bersih</h4><p>Rp<?=number_format($laba)?></p></div>
        </div>
    </div>

<?php } else { // HALAMAN PENGELUARAN ?>
    <div class="box-laporan">
        <h2 style="color:var(--kuning);">💸 Catat Pengeluaran</h2>
        <form method="POST" class="form-pengeluaran">
            <select name="kategori" required><option value="">Pilih Kategori</option><option>Gaji</option><option>Listrik</option><option>Gas</option><option>Bahan Baku</option><option>Lainnya</option></select>
            <input type="text" name="keterangan" placeholder="Keterangan" required>
            <input type="number" name="jumlah" placeholder="Jumlah Rp" required>
            <button type="submit" name="simpan_pengeluaran">SIMPAN</button>
        </form>

        <h3 style="margin-top:20px;">Riwayat Pengeluaran</h3>
        <table class="tabel-laporan">
            <tr><th>Tanggal</th><th>Kategori</th><th>Keterangan</th><th>Jumlah</th><th>User</th><th>Aksi</th></tr>
            <?php $pengeluaranList=$pdo->query("SELECT * FROM pengeluaran ORDER BY tanggal DESC LIMIT 50")->fetchAll();
            foreach($pengeluaranList as $d){?>
            <tr>
                <td><?=date('d/m/Y H:i', strtotime($d['tanggal']))?></td>
                <td><?=$d['kategori']?></td>
                <td><?=$d['keterangan']?></td>
                <td>Rp<?=number_format($d['jumlah'])?></td>
                <td><?=$d['user']?></td>
                <td>
                    <a href="kasir.php?page=pengeluaran&hapus_pengeluaran=<?=$d['id']?>" 
                       onclick="return confirm('Yakin mau hapus pengeluaran ini?')"
                       class="btn-hapus">HAPUS</a>
                </td>
            </tr>
            <?php }?>
        </table>
    </div>
<?php }?>
</body></html>