<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Form Pemesanan</title>



</head>

<body>
  <!-- Memanggil navbar -->
  <?php include 'navbar.php' ?>

  <div class="container py-4">
    <div class="card shadow-sm">
      <div class="card-body bg-light">
        <div class="h2 mb-4"><b>Form pemesanan</b> </div>

        <!-- Form pemesanan-->
        <form action="output.php" class="form-horizontal pt-5" method="post" name="tiket" onsubmit="return cekform()">
          <table>
            <div class="form-group">
              <label class="control-label col-sm-2">Nama Lengkap</label>
              <div class="col-sm-7">
                <input class="form-control" type="text" id="nama" name="nama" placeholder="Nama Lengkap Anda . . . .">
              </div>
            </div>
            <div class="form-group">
              <label class="control-label col-sm-2">Nomor Identitas</label>
              <div class="col-sm-7">
                <input class="form-control" type="number" id="nomor" name="nomor" placeholder="Sesuaikan Dengan Nomor KTP anda . . . .">
              </div>
            </div>
            <div class="form-group">
              <label class="control-label col-sm-2">Nomor Handphone</label>
              <div class="col-sm-7">
                <input class="form-control" type="number" id="hp" name="hp" placeholder="Nomor Handphone . . . .">
              </div>
            </div>
            <div class="form-group">
              <label class="control-label col-sm-2" ">Tempat Wisata</label>
            <div class=" col-sm-7">
                <select class="form-control" size="1" name="wisata" id="wisata" onchange="tujuan()" aria-label="Default select example">
                  <option selected disabled value="">Pilih Tempat Wisata</option>
                  <option value="45000">Waterpark</option>
                  <option value="60000">Waterboom</option>
                  <option value="20000">Mekarsari</option>
                </select>
            </div>
      </div>
      <div class="form-group">
        <div>
          <div class="col-sm-4">
            <img width="340" height="230" id="foto">
          </div>
          <div class="col-sm-4">
            <i>
              <b>
                <center id="namatempat">Pilih Tempat Tujuan Wisata Anda</center>
                <br>
                <center id="keterangan"></center>
              </b>
            </i>
          </div>
          <div class="col-sm-4">
            <iframe id="video" width="340" height="230"></iframe>
          </div>
        </div>
      </div>
      <div class="form-group">
        <label class="control-label col-sm-2">Tanggal Kunjungan</label>
        <div class="col-sm-7">
          <input class="form-control" type="date" id="tgl" name="tgl">
        </div>
      </div>
      <div class="form-group">
        <label class="control-label col-sm-2">Pengunjung dewasa</label>
        <div class="col-sm-7">
          <input class="form-control" type="number" id="dewasa" name="dewasa" placeholder="Pengunjung Dewasa . . . .">
        </div>
      </div>
      <div class="form-group">
        <label class="control-label col-sm-2">Pengunjung anak anak<br><small>Usia dibawah 12 tahun</small></label>
        <div class="col-sm-7">
          <input class="form-control" type="number" id="anak" name="anak" placeholder="Pengunjung Anak Anak . . . .">
        </div>
      </div>
      <div class="form-group">
        <label class="control-label col-sm-2">Harga Tiket</label>
        <div class="col-sm-7">
          <input class="form-control" readonly type="number" id="harga" name="harga" placeholder="Harga Tiket Akan Tampil Saat Anda Memilih Tempat Wisata . . . .">
        </div>
      </div>
      <div class="form-group">
        <label class="control-label col-sm-2">Total Bayar</label>
        <div class="col-sm-7">
          <input class="form-control" readonly type="number" id="total" name="total" placeholder="Total Bayar Akan Tampil Setelah Menekan Tombol 'Total Harga' . . . .">
        </div>
      </div>
      <div class="form-group">
        <div class="col-sm-2 text-right">
          <input class="form-control" style="width: 1.5rem; margin-left:100%; padding-bottom: 1rem; height: 1rem;" type="checkbox" id="cek" name="cek">
        </div>
        <label class=" col-sm-7">Saya dan / atau rombongan telah membaca, memahami, dan setuju berdasarkan syarat dan ketentuan yang telah ditetapkan</label>
      </div>
      <div class="form-group">
        <div class="col-sm-offset-2 col-sm-7">
          <button type="button" onclick="totalbayar()" class="btn btn-default" id="totalharga">Total Harga</button>
          <button type="submit" class="btn btn-default" id="submit" name="submit">Pesan Tiket</button>
          <a href="home.php" type="button" class="btn btn-default">Cancel</a>
        </div>
      </div>
      </table>
      </form>
    </div>
  </div>
  </div>
  </div>
</body>

</html>


<script>
  // Initial State 
  // untuk menampilkan value dari id wisata di dalam id harga pada saat wisata ditekan
  function tujuan() {
    // mengubah value wisata menjadi integer
    var wisata = parseInt(document.getElementById("wisata").value);

    // menampilkan value id 'harga' dengan variable wisata
    document.getElementById("harga").value = wisata;
    // Fungsi menampilkan gambar dan embed video serta menampilkan value harga pada saat pilihan dropdown diclick
    if (wisata == 60000) {
      document.getElementById('foto').setAttribute("src", "img/waterboom.jpg");
      document.getElementById('video').setAttribute("src", "https://www.youtube.com/embed/Li9IWHvJDII");
      document.getElementById('namatempat').innerHTML = "Waterboom"
      document.getElementById('keterangan').innerHTML = "Water Boom : bisa disatukan penjelasannya dengan Waterboom, yakni (umumnya) dipakai dikalangan masyarakat Indonesia dan masyarakat dunia sebelum era tren pengadaan wisata jenis 'taman air' tersebut."
    } else if (wisata == 45000) {
      document.getElementById('foto').setAttribute("src", "img/waterpark.jpg");
      document.getElementById('video').setAttribute("src", "https://www.youtube.com/embed/lcOuqGutY-Y");
      document.getElementById('namatempat').innerHTML = "Waterpark"
      document.getElementById('keterangan').innerHTML = "Water Park (atau Waterpark), adalah satu bentuk wahana rekreasi berbasis air dengan memanfaatkan pola aplikasi Engineered Water Pleasure."

    } else if (wisata == 20000) {
      document.getElementById('foto').setAttribute("src", "img/mekarsari.jpg");
      document.getElementById('video').setAttribute("src", "https://www.youtube.com/embed/pKun78WSJNA");
      document.getElementById('namatempat').innerHTML = "Mekarsari"
      document.getElementById('keterangan').innerHTML = "Taman Wisata Mekarsari adalah obyek wisata bernuansa Taman Buah, dengan udara yang bersih, dan koleksi tanaman buah terbesar di dunia."
    }
  }

  // Final State
  // Author : C L O U D Y  / Rizky Wahyudi
</script>

<script>
  // Initial State 
  // Menghitung total bayar pada saat ditekan
  function totalbayar() {
    var wisata = parseInt(document.getElementById("wisata").value);

    var dewasa = parseInt(document.getElementById("dewasa").value);
    var anak = parseInt(document.getElementById("anak").value);


    // Rumus
    if (isNaN(anak)) {
      a = 0;
    } else {
      a = (anak * wisata) / 2;
    }

    if (isNaN(dewasa)) {
      d = 0;
    } else {
      d = (dewasa * wisata);
    }

    total = (d) + (a);

    document.getElementById("total").value = total;
  }

  // Final State
  // Author : C L O U D Y  / Rizky Wahyudi
</script>

<script>
  // Initial State 
  // Validasi Untuk mengecek apakah semua form tersebut sudah diisi atau belum
  function cekform() {
    if (document.tiket.nama.value == "") {
      alert('Nama Lengkap Harus Diisi!');
      document.tiket.nama.focus();
      return false;
    } else if (document.tiket.nomor.value == "") {
      alert('Nomor identitas Harus Diisi!');
      document.tiket.nomor.focus();
      return false;
    } else if (document.tiket.nomor.value.length <= 15 || document.tiket.nomor.value.length >= 17) {
      alert('Nomor identitas Tidak Sesuai, Wajib 16 Karakter!!');
      document.tiket.nomor.focus();
      return false;
    } else if (document.tiket.hp.value == "") {
      alert('Nomor Handphone Harus Diisi!');
      document.tiket.hp.focus();
      return false;
    } else if (document.tiket.hp.length < 10) {
      alert('Nomor Handphone Tidak Sesuai, Minimal 10 Karakter!!');
      document.tiket.hp.focus();
      return false;
    } else if (document.tiket.wisata.value == "") {
      alert('Tempat Wisata Harus Diisi!');
      document.tiket.wisata.focus();
      return false;
    } else if (document.tiket.tgl.value == "") {
      alert('Tanggal Kunjangan Harus Diisi!');
      document.tiket.tgl.focus();
      return false;
    } else if (document.tiket.dewasa.value == "" && document.tiket.anak.value == "") {
      alert('Jumlah Manusia Yang Akan Berpergian Harus Diisi!');
      document.tiket.dewasa.focus();
      return false;
    } else if (document.tiket.total.value == "") {
      alert('Tekan Total Harga Terlebih Dahulu');
      document.tiket.totalharga.focus();
      return false;
    } else if (!document.tiket.cek.checked) {
      alert('Tekan Centang Untuk Menandakan Bahwa Anda Telah Setuju Dengan Syarat dan Ketentuan Yang Berlaku');
      document.tiket.cek.focus();
      return false;
    } else {
      alert('Pemesanan Sudah Berhasil Dilakukan');
      return true;
    }
  }
  // Final State
  // Author : C L O U D Y  / Rizky Wahyudi
</script>

<script>
  // Initial State 
  var today = new Date();
  var dd = String(today.getDate()).padStart(2, '0');
  var mm = String(today.getMonth() + 1).padStart(2, '0');
  var yyyy = today.getFullYear();

  today = yyyy + '-' + mm + '-' + dd;
  $('#tgl').attr('min', today);
  // Final State
  // Author : C L O U D Y  / Rizky Wahyudi
</script>