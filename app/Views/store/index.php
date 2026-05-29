<!DOCTYPE html>
<html>
<head>

    <title>Data Penjualan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body style="background:#f5f5f5;">

<div class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2>Data Penjualan 🏪</h2>

        <div class="d-flex gap-2">

            <a href="/dashboard"
               class="btn btn-secondary">

                Kembali

            </a>

            <a href="/store/create"
               class="btn btn-dark">

                + Input Penjualan

            </a>

        </div>

    </div>

    <div class="card shadow border-0 p-4">

        <table class="table table-bordered table-hover">

            <thead class="table-dark">

                <tr>

                    <th>No</th>

                    <th>Nama Toko</th>

                    <th>Lokasi</th>

                    <th>Harga</th>

                    <th>Aksi</th>

                    <th>QR</th>

                </tr>

            </thead>

            <tbody>

                <?php $no = 1; ?>

                <?php foreach($stores as $s) : ?>

                <tr>

                    <td><?= $no++ ?></td>

                    <td><?= $s['nama_toko'] ?></td>

                    <td><?= $s['lokasi'] ?></td>

                    <td>
                        Rp <?= number_format($s['harga']) ?>
                    </td>

             
<td>

    <a href="/store/edit/<?= $s['id'] ?>"
       class="btn btn-warning btn-sm">

        Edit

    </a>

    <a href="/store/delete/<?= $s['id'] ?>"
       class="btn btn-danger btn-sm">

        Hapus

    </a>

</td>



                    <td>

                        <img
                            src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=http://localhost:8080/trace/<?= $s['id'] ?>">

                    </td>

                </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    </div>

</div>

</body>
</html>
