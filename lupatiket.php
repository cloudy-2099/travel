<?php
include "navbar.php";
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Form Pemesanan</title>

</head>

<body>
    <div class="container py-4">
        <div class="card shadow-sm">
            <div class="card-body bg-light">
                <div class="h2 mb-4"><b>Lupa Tiket</b> </div>

                <!-- Form Dilakukan tanpa pindah halaman-->
                <form action="" method="post">
                    <div class="form-group">
                        <label class="control-label col-sm-3">Nomor Handphone</label>
                        <div class="col-sm-7">
                            <input class="form-control" type="number" id="hp" name="hp" placeholder="Nomor Handphone . . . .">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-default" id="submit" name="submit">Cari tiket</button>
                </form>

                <!-- Table Header-->
                <table class="w3-table-all">
                    <tr class="w3-light-grey ">
                        <th width="25" scope="col">No</th>
                        <th width="128" scope="col">Nama Lengkap</th>
                        <th width="82" scope="col">Nomor Identitas</th>
                        <th width="81" scope="col">Nomor Handphone</th>
                        <th width="82" scope="col">Wisata</th>
                        <th width="82" scope="col">Tanggal Kunjungan</th>
                        <th width="82" scope="col">Dewasa</th>
                        <th width="82" scope="col">Anak Anak</th>
                        <th width="82" scope="col">Harga Tiket</th>
                        <th width="82" scope="col">Total Harga</th>
                    </tr>

                    <!-- Initial State -->
                    <?php
                    // Koneksi ke File connect.php
                    include "connect.php";

                    // Jika pada saat tombol submit ditekan
                    if (isset($_POST['submit'])) {
                        $hp = $_POST['hp'];

                        // Mengambil data berdasarkan input
                        $sql = "SELECT * FROM tiket WHERE hp = '$hp'";
                        // fungsi php untuk menjalankan instruksi atau argumen ke mysql
                        $query = mysqli_query($db, $sql);

                        // Menampilkan Data Jika ada
                        if ($query->num_rows > 0) {
                            $no = 1;
                            while ($data = mysqli_fetch_array($query)) {
                                echo "<tr class='w3-hover-class'>
                                            <td>" . $no . "</td>
                                            <td>" . $data['nama'] . "</td>
                                            <td>" . $data['nomor'] . "</td>
                                            <td>" . $data['hp'] . "</td>
                                            <td>" . $data['wisata'] . "</td>
                                            <td>" . $data['tgl'] . "</td>
                                            <td>" . $data['dewasa'] . "</td>
                                            <td>" . $data['anak'] . "</td>
                                            <td>" . $data['harga'] . "</td>
                                            <td>" . $data['total'] . "</td>
                                        </tr>";

                                $no++;
                            }
                        } else {
                            // Jika data tidak ada
                            echo "<tr>
                                <td>Data Tidak Ditemukan</td>
                                <tr>";
                        }
                    }
                    ?>
                    <!-- Final State -->
                    <!-- Author : C L O U D Y / Rizky Wahyudi-->

                </table>
            </div>
        </div>
    </div>
    </div>