<?php
include 'koneksi.php';
$id = (int)($_GET['id'] ?? 0);
$stmtO = $pdo->prepare("SELECT * FROM pesanan WHERE id = ?");
$stmtO->execute([$id]);
$o = $stmtO->fetch();
if (!$o) {
    die("Pesanan tidak ditemukan.");
}
$stmtItems = $pdo->prepare("SELECT * FROM detail_pesanan WHERE id_pesanan = ?");
$stmtItems->execute([$id]);
$items = $stmtItems->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
<title>Struk #<?=$id?></title>
<style>
body{width:58mm; font-family:monospace; font-size:12px; margin:0; padding:5px;}
hr{border:none; border-top:1px dashed #000; margin:5px 0;}
.center{text-align:center;}
</style>
</head>
<body onload="window.print()">
    <div class="center"><strong>BRO'S WARKOP</strong><br>Struk Pesanan</div><hr>
    No: #<?=$o['id']?><br>
    Nama: <?=htmlspecialchars($o['nama_pelanggan'] ?? '')?><br>
    Tgl: <?=date('d/m/Y H:i', strtotime($o['tanggal']))?><hr>
    <?php foreach($items as $it): 
        $jenis = $it['jenis']? "(".ucfirst($it['jenis']).")" : "";
        $sub = $it['harga_jual']*$it['jumlah'];
    ?>
        <?=htmlspecialchars($it['nama_menu'])?> <?=htmlspecialchars($jenis)?> x<?=$it['jumlah']?> <br>
        Rp <?=number_format($sub)?><br>
    <?php endforeach; ?>
    <hr>
    <div style="text-align:right;"><b>TOTAL: Rp <?=number_format($o['total_harga'])?></b></div>
    METODE: <?=strtoupper(htmlspecialchars($o['metode_bayar'] ?? 'TUNAI'))?><br>
    <hr><div class="center">Terima Kasih!</div>
    <script>setTimeout(() => window.close(), 500);</script>
</body>
</html>