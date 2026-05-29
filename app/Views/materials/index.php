<?php /** @var array $materials */ ?>

<!DOCTYPE html>
<html>
<head>

    <title>Data Materials</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body>

<div class="container mt-5">

    <div class="d-flex justify-content-between mb-4">

        <h2>📦 Data Bahan</h2>

        <a href="/materials/create"
           class="btn btn-dark">

           + Tambah

        </a>

    </div>

    <table class="table table-bordered">

        <tr>

            <th>No</th>

            <th>Nama Bahan</th>

            <th>Warna</th>

            <th>Asal</th>

            <th>Batch</th>

            <th>Aksi</th>

        </tr>

        <?php $no = 1; ?>

        <?php foreach($materials as $m) : ?>

        <tr>

            <td><?= $no++ ?></td>

            <td><?= $m['nama_bahan'] ?></td>

            <td><?= $m['warna'] ?></td>

            <td><?= $m['asal_bahan'] ?></td>

            <td><?= $m['batch_code'] ?></td>

            <td>

                <a href="/materials/delete/<?= $m['id'] ?>"
                   class="btn btn-danger btn-sm">

                   Hapus

                </a>

                   <a href="/materials/edit/<?= $m['id'] ?>"
        class="btn btn-warning btn-sm">

        Edit

    </a>


            </td>

            




        </tr>

        <?php endforeach; ?>

    </table>

</div>

</body>
</html>