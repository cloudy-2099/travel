<!--  Initial State -->
<?php
// Memanggil koneksi 
include 'connect.php';

// jika saat button submit ditekan
if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $nomor = $_POST['nomor'];
    $hp = $_POST['hp'];
    $wisata = $_POST['wisata'];
    $tgl = $_POST['tgl'];
    $dewasa = $_POST['dewasa'];
    $anak = $_POST['anak'];
    $harga = $_POST['harga'];
    $total = $_POST['total'];
    if ($_POST['wisata'] == 45000) {
        $tempatwisata = "Waterpark";
    } else if ($_POST['wisata'] == 60000) {
        $tempatwisata = "Waterboom";
    } else {
        $tempatwisata = "Mekarsari";
    }

    // Query untuk memasukan data
    $sql = "INSERT INTO tiket values ('','$nama','$nomor','$hp','$tempatwisata','$tgl','$dewasa','$anak','$harga','$total')";
    mysqli_query($db, $sql);
}
?>

<!-- Final State -->
<!-- Author : C L O U D Y / Rizky Wahyudi -->

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Terimakasih!</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-gH2yIJqKdNHPEq0n4Mqa/HGKIhSkIHeL5AyhkYV8i59U5AR6csBvApHHNl/vI1Bx" crossorigin="anonymous">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
</head>


<body>
    <!-- Memanggil navbar -->
    <?php include 'navbar.php' ?>


    <div class="py-5">
        <div class="container py-5">
            <div class="card shadow-sm">
                <div class="card-body bg-light">
                    <form action="print.php" method="post">
                        <input value="<?php echo $_POST['nama'] ?>" type="text" name="nama" hidden>
                        <input value="<?php echo $_POST['nomor'] ?>" type="number" name="nomor" hidden>
                        <input value="<?php echo $_POST['hp'] ?>" type="number" name="hp" hidden>
                        <input value="<?php echo $tempatwisata ?>" type="text" name="tempatwisata" hidden>
                        <input value="<?php echo $_POST['tgl'] ?>" type="date" name="tgl" hidden>
                        <input value="<?php echo $_POST['dewasa'] ?>" type="number" name="dewasa" hidden>
                        <input value="<?php echo $_POST['anak'] ?>" type="number" name="anak" hidden>
                        <input value="<?php echo $_POST['harga'] ?>" type="number" name="harga" hidden>
                        <input value="<?php echo $_POST['total'] ?>" type="number" name="total" hidden>

                        <!-- Output Hasil input pada form pemesanan-->
                        <table>
                            <tr>
                                <th colspan="2">
                                    <h3>Pesanan Kami Terima!</h3>
                                    <br>
                                    Berikut Data Yang Anda Masukan :
                                </th>
                            </tr>

                            <tr>
                                <td width="256px">Nama</td>
                                <td>: <?php echo $_POST['nama'] ?></td>
                                <td></td>
                            </tr>

                            <tr>
                                <td>Nomor Identitas</td>
                                <td>: <?php echo $_POST['nomor'] ?></td>
                            </tr>
                            <tr>
                                <td>Nomor Handphone</td>
                                <td>: <?php echo $_POST['hp'] ?></td>
                            <tr>
                            <tr>
                                <td>Tempat Wisata</td>
                                <td>: <?php echo $tempatwisata ?></td>
                            </tr>
                            <tr>
                                <td>Tanggal Pengunjungan</td>
                                <td>: <?php echo $_POST['tgl'] ?></td>
                            </tr>
                            <tr>
                                <td>Pengunjung dewasa</td>
                                <td>: <?php echo $_POST['dewasa'] . " Orang"; ?></td>
                            </tr>
                            <tr>
                                <td>Pengunjung anak anak</td>
                                <td>: <?php echo $_POST['anak'] . " Orang"; ?></td>
                            </tr>
                            <tr>
                                <td>Harga Tiket</td>
                                <td>: <?php echo "Rp. " . $_POST['harga']; ?></td>
                            </tr>
                            <tr>
                                <td>Total Harga</td>
                                <td>: <?php echo "Rp. " . $_POST['total']; ?></td>
                            </tr>
                        </table>
                        <div class="text-center">
                            <!--Button untuk menampilkan modal-->
                            <button type="submit" class="btn btn-success" name="submit" value="cetak">Cetak Pemesanan</button>
                            <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#Modal">Kembali</button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>


    <!-- Modal pada saat button dengan id="modal" ditekan-->
    <div class="modal fade" id="Modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Kembali</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Apakah Anda Yakin Ingin Melakukan Pendaftaran Ulang?
                </div>
                <div class="modal-footer">
                    <a href="formtiket.php" type="button" onclick="kembali()" class="btn btn-outline-success">Iya</a>
                    <button type="button" class="btn btn-outline-danger" data-bs-dismiss="modal">Tidak</button>
                </div>
            </div>
        </div>
    </div>


</body>

</html>
<script>
    // Initial State
    // Menampilkan alert pada saat button "Iya" Ditekan
    function kembali() {
        alert("Silahkan melakukan pendaftaran ulang")
    }
    // Final State
    // Author : C L O U D Y / Rizky Wahyudi
</script>

<!-- CDN js -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-A3rJD856KowSb7dwlZdYEkO39Gagi7vIsF0jrRAoQmDKKtQBHUuLZ9AsSv4jD4Xa" crossorigin="anonymous"></script>