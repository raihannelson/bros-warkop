<?php
include 'koneksi.php';
$id = (int)$_GET['id'];
$o = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM pesanan WHERE id=$id"));
$items = mysqli_query($conn, "SELECT * FROM detail_pesanan WHERE id_pesanan=$id");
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
    Nama: <?=$o['nama_pelanggan']?><br>
    Tgl: <?=date('d/m/Y H:i', strtotime($o['tanggal']))?><hr>
    <?php while($it = mysqli_fetch_assoc($items)): 
        $jenis = $it['jenis']? "(".ucfirst($it['jenis']).")" : "";
        $sub = $it['harga_jual']*$it['jumlah'];
    ?>
        <?=$it['nama_menu']?> <?=$jenis?> x<?=$it['jumlah']?> <br>
        Rp <?=number_format($sub)?><br>
    <?php endwhile; ?>
    <hr>
    <div style="text-align:right;"><b>TOTAL: Rp <?=number_format($o['total_harga'])?></b></div>
    METODE: <?=strtoupper($o['metode_bayar'])?><br>
    <hr><div class="center">Terima Kasih!</div>
    <script>setTimeout(() => window.close(), 500);</script>
</body>
</html>