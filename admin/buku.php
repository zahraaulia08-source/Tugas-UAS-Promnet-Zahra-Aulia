<!--  nyambungin header.php, isinya ada template sama database  -->
<?php
require_once '../layouts/header.php';


// Proses simpan buku baru/update buku lama
// pakai method post
if (isset($_POST['simpan'])) {
    // Nangkep data yang diketik admin di form + ngamanin teks biar nggak error kena tanda kutip
    $judul = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $penulis = mysqli_real_escape_string($koneksi, $_POST['penulis']);
    $id_kategori = $_POST['id_kategori'];
    $id_penerbit = $_POST['id_penerbit'];
    $tahun_terbit = $_POST['tahun_terbit'];
    $stok = $_POST['stok'];
    // kalau kosong artinya tambah data, kalau ada berarti update 
    $id_buku = $_POST['id_buku'];





    // menghandel upload sampul
    $sampul = $_POST['sampul_lama'];
    if ($_FILES['sampul']['name'] != "") {
        $nama_file = time() . '_' . $_FILES['sampul']['name'];
        // kasih angka waktu di file foto, biar ga bentrok
        $tmp_file = $_FILES['sampul']['tmp_name'];
        $path = "../uploads/sampul/" . $nama_file;

        if (move_uploaded_file($tmp_file, $path)) {
            $sampul = $nama_file;
            // hapus sampul lama
            if ($_POST['sampul_lama'] != "default.png" && file_exists('../uploads/sampul/' . $_POST['sampul_lama'])) {
                unlink("../uploads/sampul/" . $_POST['sampul_lama']);
            }
        }
    }



    //Cek Mau Nambah Baru atau Ngubah Data
    if ($id_buku == "") {
        // // Kalau id_buku kosong ---- masukin sebagai baris baru ke tabel buku
        $query = "INSERT INTO buku (judul, id_kategori, id_penerbit, penulis, tahun_terbit, stok, 
        sampul) VALUES ('$judul', '$id_kategori', '$id_penerbit', '$penulis', '$tahun_terbit', '$stok',
        '$sampul')";
    } else {
        // Kalau id_buku ada ---- update data buku yang dipilih sesuai id
        $query = "UPDATE buku SET judul='$judul', id_kategori='$id_kategori', 
        id_penerbit='$id_penerbit', penulis='$penulis', tahun_terbit='$tahun_terbit', stok='$stok',
        sampul='$sampul' WHERE id_buku='$id_buku'";
    }
    // jalanin perintahnya ke database, 
    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Data buku berhasil disimpan!'); window.location='buku.php';</script>";
    }
}


// Menghapus Data Buku
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];

    // Cek hanya peminjaman yang masih aktif (status = 'dipinjam')
    $cek = mysqli_query($koneksi, "SELECT * FROM peminjaman WHERE id_buku = '$id' AND status = 'dipinjam'");
    if (mysqli_num_rows($cek) > 0) {
        echo "<script>alert('Buku tidak bisa dihapus karena masih ada yang meminjam!'); window.location='buku.php';</script>";
        exit;
    }

    // Hapus riwayat lama yang sudah dikembalikan agar tidak terblokir Foreign Key
    mysqli_query($koneksi, "DELETE FROM peminjaman WHERE id_buku = '$id' AND status = 'dikembalikan'");

    // Hapus data buku
    mysqli_query($koneksi, "DELETE FROM buku WHERE id_buku = '$id'");
    echo "<script>alert('Buku berhasil dihapus!'); window.location='buku.php';</script>";
    exit;
}

// NGITUNG HALAMAN (PAGINATION)
// jumlah data yang ditampilkan per halaman
$jumlahDataPerHalaman = 10;

// hitung jumlah seluruh data
$resultTotal = mysqli_query($koneksi, "SELECT * FROM buku");
$jumlahData = mysqli_num_rows($resultTotal);

// hitung jumlah halaman
$jumlahHalaman = ceil($jumlahData / $jumlahDataPerHalaman);

// Halaman aktif
$halamanAktif = isset($_GET["halaman"]) ? (int) $_GET["halaman"] : 1;

// menentukan awal data
$awalData = ($jumlahDataPerHalaman * $halamanAktif) - $jumlahDataPerHalaman;

?>




<!-- TOMBOL TAMBAH BUKU -->
<div class="row">
    <div class="col-md-12">
        <button type="button" class="btn btn-success mb-4" data-bs-toggle="modal" data-bs-target="#modalBuku"
            onclick="resetForm()">
            <i class="fas fa-plus me-2"></i>Tambah Buku Baru
        </button>
    </div>
</div>

<!-- tabel katalog buku -->
<div class="card card-custom p-4 bg-white">
    <h5 class="fw-bold mb-4">Katalog Buku</h5>


    <!-- Manggil tampilan kotak pencarian -->
    <?php include '../layouts/search.php'; ?>

    <!-- table -->
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="bg-light">
                <tr>
                    <th>No.</th>
                    <th> Sampul</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Penerbit</th>
                    <th>Penulis</th>
                    <th> Stok</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                
                <?php
                
                
                // Biar nomor urutnya nyambung terus pas pindah halaman
                $no = $awalData + 1;

                // Ngambil data buku + gabungin (LEFT JOIN) sama tabel kategori & penerbit
                // biar yang muncul nama kategori & penerbitnya (bukan cuma angka ID-nya)
                $query = mysqli_query($koneksi, "SELECT buku.*, kategori.nama_kategori, 
                penerbit.nama_penerbit FROM buku LEFT JOIN kategori ON buku.id_kategori = kategori.id_kategori
                LEFT JOIN penerbit ON buku.id_penerbit = penerbit.id_penerbit ORDER BY buku.id_buku DESC
                LIMIT $awalData, $jumlahDataPerHalaman");

                // untuk mencari data melalui input "cari data..."
                if (isset($_POST["cari"])) {
                    $keyword = mysqli_real_escape_string($koneksi, $_POST["keyword"]);
                    $query = mysqli_query($koneksi, "SELECT buku.*, kategori.nama_kategori, 
                    penerbit.nama_penerbit FROM buku LEFT JOIN kategori ON buku.id_kategori = kategori.id_kategori
                    LEFT JOIN penerbit ON buku.id_penerbit = penerbit.id_penerbit
                    WHERE buku.judul LIKE '%$keyword%' OR buku.penulis LIKE '%$keyword%' 
                    OR kategori.nama_kategori LIKE '%$keyword%' OR penerbit.nama_penerbit LIKE '%$keyword%'
                    ORDER BY buku.id_buku DESC");
                }

                // Ngulangin data buku baris demi baris ke dalam tabel HTML
                while ($row = mysqli_fetch_assoc($query)):
                ?>
                
                <tr>
                    <td><?= $no++ ?></td>
                    <td>
                        <img src="../uploads/sampul/<?= $row['sampul'] ?>" alt="Cover" width="50"
                            class="rounded">
                    </td>
                    <td><?= $row['judul'] ?></td>
                    <td><?= $row['nama_kategori'] ?></td>
                    <td><?= $row['nama_penerbit'] ?></td>
                    <td><?= $row['penulis'] ?></td>
                    <td><?= $row['stok'] ?></td>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-info text-white" onclick="editData(<?= htmlspecialchars(json_encode($row)) ?>)">
                            <i class="fas fa-edit"></i>
                        </button>
                        <a href="?hapus=<?= $row['id_buku'] ?>" class="btn btn-sm 
                        btn-danger" onclick="return confirm('Yakin akan menghapus data?')">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <!-- Manggil tampilan tombol Prev -->
     <?php include '../layouts/pagination.php'; ?>
    </div>
</div>

<!-- POP-UP FORM TAMBAH & EDIT BUKU, buat Tambah Data sekaligus Edit Data -->

<div class="modal fade" id="modalBuku" tabindex="-1" aria-labelledby="modalBukuLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fs-5" id="modalBukuLabel">Form Buku</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <!-- upload file foto pakai enctype="multipart/form-data" -->
             <form action="" method="post" enctype="multipart/form-data">
                <div class="modal-body">

                    <input type="hidden" name="id_buku" id="id_buku">
                    <input type="hidden" name="sampul_lama" id="sampul_lama">

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Judul Buku</label>
                            <input type="text" name="judul" id="judul" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Penulis</label>
                            <input type="text" name="penulis" id="penulis" class="form-control" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kategori</label>
                            <select name="id_kategori" id="id_kategori" class="form-select" required>
                                <option value="">Pilih kategori</option>
                                <?php
                                $ktg = mysqli_query($koneksi, "SELECT * FROM kategori");
                                while ($k = mysqli_fetch_assoc($ktg)) {
                                ?>
                                    <option value="<?= $k['id_kategori'] ?>"><?= $k['nama_kategori'] ?></option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Penerbit</label>
                            <select name="id_penerbit" id="id_penerbit" class="form-select" required>
                                <option value="">Pilih penerbit</option>
                                <?php
                                $pnb = mysqli_query($koneksi, "SELECT * FROM penerbit");
                                while ($p = mysqli_fetch_assoc($pnb)) {
                                ?>
                                    <option value="<?= $p['id_penerbit'] ?>"><?= $p['nama_penerbit'] ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="col-md-6 mb-3">
                                <label for="tahun_terbit" class="form-label">Tahun Terbit</label>
                                <input type="number" name="tahun_terbit" id="tahun_terbit"
                                    class="form-control" value="<?= date('Y') ?>">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="stok" class="form-label">Stok</label>
                                <input type="number" name="stok" id="stok"
                                    class="form-control" value="0">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="sampul" class="form-label">Sampul</label>
                            <input type="file" name="sampul" id="sampul" class="form-control" accept="image/*">
                            <small class="text-muted">Biarkan kosong jika tidak ingin mengunggah sampul.</small>
                        </div>
                    </div>

                    <!-- agar ngedit hasil dari buku -->
                    <script>
                        // Pas tombol biru (Edit) diklik, isiin kotak-kotak form pake data buku yang dipilih
                        function editData(data) {
                            document.getElementById('id_buku').value = data.id_buku;
                            document.getElementById('judul').value = data.judul;
                            document.getElementById('penulis').value = data.penulis;
                            document.getElementById('id_kategori').value = data.id_kategori;
                            document.getElementById('id_penerbit').value = data.id_penerbit;
                            document.getElementById('tahun_terbit').value = data.tahun_terbit;
                            document.getElementById('stok').value = data.stok;
                            document.getElementById('sampul_lama').value = data.sampul;
                            document.getElementById('modalBukuLabel').value = "Edit Data Buku";
                            var myModal = new bootstrap.Modal(document.getElementById('modalBuku'));
                            myModal.show();
                        }

                        //agar mereset  gform sblm disimpan 
                        function resetForm() {
                            document.getElementById('id_buku').value = "";
                            document.getElementById('judul').value = "";
                            document.getElementById('penulis').value = "";
                            document.getElementById('id_kategori').value = "";
                            document.getElementById('id_penerbit').value = "";
                            document.getElementById('tahun_terbit').value = "<?= date('Y') ?>";
                            document.getElementById('stok').value = "0";
                            document.getElementById('sampul_lama').value = "default.png";
                            document.getElementById('modalBukuLabel').value = "Tambah Buku Baru";
                        }
                    </script>





                    <!-- penutup modal body -->
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary" name="simpan">Simpan Buku</button>
                    </div>
            </form>
        </div>
    </div>
</div>

<?php
require_once '../layouts/footer.php';
?>