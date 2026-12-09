<?php include 'koneksi.php'; session_start(); date_default_timezone_set('Asia/Jakarta');
if(isset($_POST['bayar'])){
    $no=$_POST['no_meja'] ?? ''; $kasir="Admin"; $tgl=date('Y-m-d H:i:s'); $total=0;
    $stmtPesanan = $pdo->prepare("INSERT INTO pesanan(no_meja,nama_kasir,tanggal,total_bayar,status) VALUES(?,?,?,'0','lunas') RETURNING id");
    $stmtPesanan->execute([$no, $kasir, $tgl]);
    $id = (int)$stmtPesanan->fetchColumn();

    $stmtMenu = $pdo->prepare("SELECT * FROM menu WHERE id = ?");
    $stmtDetail = $pdo->prepare("INSERT INTO detail_pesanan(id_pesanan,id_menu,nama_menu,harga_jual,jumlah,subtotal,modal,jenis) VALUES(?,?,?,?,?,?,0,?)");
    foreach($_SESSION['cart'] as $item){
        $stmtMenu->execute([(int)$item['id']]);
        $m = $stmtMenu->fetch();
        if (!$m) continue;
        $hj=($item['jenis']=='dingin')?$m['harga_dingin']:$m['harga_panas'];
        $sub=$hj*$item['jumlah']; $total+=$sub;
        $stmtDetail->execute([$id, (int)$item['id'], $m['nama_menu'], $hj, (int)$item['jumlah'], $sub, $item['jenis']]);
    }
    $stmtUpdate = $pdo->prepare("UPDATE pesanan SET total_bayar = ? WHERE id = ?");
    $stmtUpdate->execute([$total, $id]);
    unset($_SESSION['cart']);
    echo "<script>alert('Pesanan Tersimpan! Total: Rp".number_format($total)."'); window.location='kasir.php';</script>";
}
?>