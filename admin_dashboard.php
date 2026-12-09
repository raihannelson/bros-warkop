<?php
session_start();
include 'koneksi.php';
if(!isset($_SESSION['user']) || $_SESSION['role']!= 'admin') { header("Location: login.php"); exit; }

// TAMBAH MENU
if(isset($_POST['tambah'])){
    $nama=trim($_POST['nama']); $harga=(int)$_POST['harga']; $kategori=trim($_POST['kategori']);
    $stmt = $pdo->prepare("INSERT INTO menu (nama_menu, harga, harga_panas, harga_dingin, kategori, status) VALUES (?, ?, ?, ?, ?, 'tersedia')");
    $stmt->execute([$nama, $harga, $harga, $harga, $kategori]);
    header("Location: admin_dashboard.php");
    exit;
}

// EDIT MENU
if(isset($_POST['edit'])){
    $id=(int)$_POST['id']; $nama=trim($_POST['nama']); $harga=(int)$_POST['harga']; $kategori=trim($_POST['kategori']);
    $stmt = $pdo->prepare("UPDATE menu SET nama_menu = ?, harga = ?, harga_panas = ?, harga_dingin = ?, kategori = ? WHERE id = ?");
    $stmt->execute([$nama, $harga, $harga, $harga, $kategori, $id]);
    header("Location: admin_dashboard.php");
    exit;
}

// HAPUS MENU
if(isset($_GET['hapus'])){
    $id=(int)$_GET['hapus'];
    $stmt = $pdo->prepare("DELETE FROM menu WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: admin_dashboard.php");
    exit;
}

// SET SOLD OUT
if(isset($_GET['soldout'])){
    $id=(int)$_GET['soldout'];
    $stmt = $pdo->prepare("UPDATE menu SET status = 'soldout' WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: admin_dashboard.php");
    exit;
}

// SET TERSEDIA
if(isset($_GET['tersedia'])){
    $id=(int)$_GET['tersedia'];
    $stmt = $pdo->prepare("UPDATE menu SET status = 'tersedia' WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: admin_dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<title>Admin Dashboard - BRO'S WARKOP</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
:root{ --hitam:#0A0A0C; --kuning:#FF6B00; --abu:#141418; --abu2:#1C1C22; --putih:#FFF; --merah:#EF4444;}
*{box-sizing:border-box;}
body{background:var(--hitam); color:var(--putih); font-family:'Segoe UI',Arial,sans-serif; margin:0; padding:20px;}
header{text-align:center; padding:16px 20px; background:#000; border-radius:14px; margin-bottom:20px; border:1px solid var(--kuning);}
.admin-logo{max-height:64px; width:auto; display:block; margin:0 auto 8px; object-fit:contain;}
header h1{color:var(--kuning); margin:0; font-size:20px;}
.box-form,.box-tabel{background:var(--abu); padding:20px; border-radius:14px; margin-bottom:20px; border:1px solid #2A2A34;}
.box-form h2,.box-tabel h2{color:var(--kuning); margin-top:0;}
input, select{padding:10px; margin:5px; border-radius:8px; border:1px solid #2A2A34; background:var(--abu2); color:var(--putih);}
button{padding:10px 18px; background:linear-gradient(135deg,#FF6B00,#FF8524); border:none; border-radius:8px; cursor:pointer; font-weight:bold; color:#FFF;}
.tabel{width:100%; border-collapse:collapse; margin-top:20px;}
.tabel th{background:var(--kuning); color:#FFF; padding:12px;}
.tabel td{padding:10px; border:1px solid #2A2A34; text-align:center;}
.btn-aksi a{padding:6px 12px; border-radius:6px; text-decoration:none; margin:2px; color:white; font-size:12px; display:inline-block; font-weight:bold;}
.btn-edit{background:#3B82F6;}.btn-hapus{background:var(--merah);}.btn-soldout{background:#FF6B00;}.btn-tersedia{background:#22C55E;}
.modal{display:none; position:fixed; z-index:1; left:0; top:0; width:100%; height:100%; background:rgba(0,0,0,0.8);}
.modal-content{background:var(--abu); margin:15% auto; padding:22px; width:320px; border-radius:14px; border:1px solid var(--kuning);}
</style>
</head>
<body>

<header>
    <img src="img/logo.jpg" alt="BRO'S WARKOP" class="admin-logo">
    <h1>ADMIN DASHBOARD</h1>
    <div style="display:flex; justify-content:space-between; align-items:center; margin-top:10px;">
        <span>Selamat Datang, <b style="color:#FF6B00;"><?=$_SESSION['user']?></b> [Admin]</span>
        <a href="logout.php" style="background:var(--merah); color:white; padding:8px 15px; border-radius:8px; text-decoration:none; font-weight:bold;">LOGOUT</a>
    </div>
</header>

<div class="box-form">
    <h2>Tambah Menu Baru</h2>
    <form method="POST">
        <input type="text" name="nama" placeholder="Nama Menu" required>
        <input type="number" name="harga" placeholder="Harga" required>
        <select name="kategori"><option>Kopi</option><option>Non Kopi</option><option>Makanan</option></select>
        <button type="submit" name="tambah">TAMBAH</button>
    </form>
</div>

<div class="box-tabel">
    <h2>Daftar Menu</h2>
    <a href="kasir.php" style="background:#4CAF50; color:white; padding:10px; border-radius:5px; text-decoration:none;">Ke Halaman Kasir</a>
    <table class="tabel">
        <tr><th>No</th><th>Nama</th><th>Harga</th><th>Kategori</th><th>Status</th><th>Aksi</th></tr>
        <?php $no=1; $menus=$pdo->query("SELECT * FROM menu ORDER BY kategori, nama_menu")->fetchAll(); foreach($menus as $d){
            $is_tersedia = ($d['status'] === 'tersedia');
        ?>
        <tr style="background:<?=!$is_tersedia?'#3a1f1f':''?>">
            <td><?=$no++?></td>
            <td><?=htmlspecialchars($d['nama_menu'])?></td>
            <td>Rp<?=number_format($d['harga'])?></td>
            <td><?=htmlspecialchars($d['kategori'])?></td>
            <td><?=$is_tersedia ? '<span style="color:#4CAF50; font-weight:bold;">Tersedia</span>' : '<span style="color:#FF5722; font-weight:bold;">SOLD OUT</span>'?></td>
            <td class="btn-aksi">
                <a href="#" onclick="openModal(<?=$d['id']?>,'<?=htmlspecialchars($d['nama_menu'], ENT_QUOTES)?>',<?=$d['harga']?>,'<?=htmlspecialchars($d['kategori'], ENT_QUOTES)?>')" class="btn-edit">Edit</a>
                <?php if($is_tersedia): ?>
                    <a href="admin_dashboard.php?soldout=<?=$d['id']?>" class="btn-soldout">Soldout</a>
                <?php else: ?>
                    <a href="admin_dashboard.php?tersedia=<?=$d['id']?>" class="btn-tersedia">Tersedia</a>
                <?php endif; ?>
                <a href="admin_dashboard.php?hapus=<?=$d['id']?>" class="btn-hapus" onclick="return confirm('Yakin?')">Hapus</a>
            </td>
        </tr>
        <?php }?>
    </table>
</div>

<div id="editModal" class="modal"><div class="modal-content">
    <h3>Edit Menu</h3>
    <form method="POST">
        <input type="hidden" name="id" id="edit_id">
        <input type="text" name="nama" id="edit_nama" required><br>
        <input type="number" name="harga" id="edit_harga" required><br>
        <select name="kategori" id="edit_kategori"><option>Kopi</option><option>Non Kopi</option><option>Makanan</option></select><br><br>
        <button type="submit" name="edit">SIMPAN</button>
        <button type="button" onclick="closeModal()">BATAL</button>
    </form>
</div></div>
<script>
function openModal(id,nama,harga,kategori){ document.getElementById('edit_id').value=id; document.getElementById('edit_nama').value=nama; document.getElementById('edit_harga').value=harga; document.getElementById('edit_kategori').value=kategori; document.getElementById('editModal').style.display='block'; }
function closeModal(){ document.getElementById('editModal').style.display='none'; }
</script>
</body></html>