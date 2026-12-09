<?php include 'koneksi.php'; session_start(); date_default_timezone_set('Asia/Jakarta');
if(isset($_POST['bayar'])){
    $no=$_POST['no_meja']; $kasir="Admin"; $tgl=date('Y-m-d H:i:s'); $total=0;
    mysqli_query($conn,"INSERT INTO pesanan(no_meja,nama_kasir,tanggal,total_bayar,status) VALUES('$no','$kasir','$tgl','0','lunas')");
    $id=mysqli_insert_id($conn);
    foreach($_SESSION['cart'] as $item){
        $m=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM menu WHERE id=$item[id]"));
        $hj=($item['jenis']=='dingin')?$m['harga_dingin']:$m['harga_panas'];
        $sub=$hj*$item['jumlah']; $total+=$sub;
        mysqli_query($conn,"INSERT INTO detail_pesanan(id_pesanan,id_menu,nama_menu,harga_jual,jumlah,subtotal,modal,jenis) VALUES('$id','$item[id]','$m[nama_menu]','$hj','$item[jumlah]','$sub','0','$item[jenis]')");
    }
    mysqli_query($conn,"UPDATE pesanan SET total_bayar='$total' WHERE id=$id");
    unset($_SESSION['cart']);
    echo "<script>alert('Pesanan Tersimpan! Total: Rp".number_format($total)."'); window.location='kasir.php';</script>";
}
?>