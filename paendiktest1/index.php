<?php
$nama = $harga = $jumlah = $diskon = $ndiskon = $total = $tanggal = $keterangan = '';
if (isset($_POST['simpan'])) {
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $diskon = $_POST['diskon'];
    $jumlah = $_POST['jumlah'];
    $tanggal = $_POST['tanggal'];
    $keterangan = $_POST['keterangan'];

    if ($diskon >= 0 && $diskon <= 100) {
        $hargaxjumlah = $harga * $jumlah;
        $ndiskon = $hargaxjumlah * ($diskon / 100);
        $total = $hargaxjumlah - $ndiskon;
    } elseif ($diskon > 100 || $diskon < 0) {
        echo "<script>alert('Diskon harus diantara 0-100, Lebih 100% rugi dong!!!')</script>";
    } elseif ($harga < 0){
        echo "<script>alert('Harga harus lebih dari 0 Kocak')</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latihan Diskon</title>
    <link href="bootstrap.min.css" rel="stylesheet">
    <script src="bootstrap.bundle.min.js"></script>
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <!-- Form Input -->
        <div class="col-md-6">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white text-center">
                    <h5 class="mb-0">Formulir Diskon</h5>
                </div>
                <div class="card-body">
                    <form action="" method="POST">
                        <div class="mb-3">
                            <label class="form-label">Nama Barang</label>
                            <input type="text" name="nama" class="form-control" value="<?= $nama ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Harga</label>
                            <input type="number" name="harga" class="form-control" value="<?= $harga ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Diskon (%)</label>
                            <input type="number" name="diskon" class="form-control" value="<?= $diskon ?>">
                        </div>
                        <div class="mb-3"> q
                            <label class="form-label">Jumlah</label>
                            <input type="number" name="jumlah" class="form-control" value="<?= $jumlah ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tanggal</label>
                            <input type="date" name="tanggal" class="form-control" value="<?= $tanggal ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Keterangan</label>
                            <input type="text" name="keterangan" class="form-control" value="<?= $keterangan ?>">
                        </div>
                        <div class="text-end">
                            <button type="submit" name="simpan" class="btn btn-success">Hitung</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Hasil Output -->
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-secondary text-white text-center">
                    <h5 >Hasil Perhitungan</h5>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th>Nama Barang</th>
                            <td><?= $nama ?: '-' ?></td>
                        </tr>
                        <tr>
                            <th>Harga</th>
                            <td><?= $harga ? 'Rp'.number_format($harga, 2, ',', '.') : '-' ?></td>
                        </tr>
                        <tr>
                            <th>Jumlah</th>
                            <td><?= $jumlah ?: '-' ?></td>
                        </tr>
                        <tr>
                            <th>Persentase Diskon</th>
                            <td><?= $diskon ? $diskon.'%' : '-' ?></td>
                        </tr>
                        <tr>
                            <th>Nilai Diskon</th>
                            <td><?= $ndiskon ? 'Rp'.number_format($ndiskon, 2, ',', '.') : '-' ?></td>
                        </tr>
                        <tr>
                            <th>Total Setelah Diskon</th>
                            <td><?= $total ? 'Rp'.number_format($total, 2, ',', '.') : '-' ?></td>
                        </tr>
                        <tr>
                            <th>Tanggal</th>
                            <td><?= $tanggal ?: '-' ?></td>
                        </tr>
                        <tr>
                            <th>Keterangan</th>
                            <td><?= $keterangan ?: '-' ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
