<?php /** @var array $crafts */ ?>

<!DOCTYPE html>
<html>
<head>

    <title>Data Produk Handmade</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body style="background:#f5f5f5;">

<div class="container mt-5">

    <div class="d-flex justify-content-between mb-4">

        <h2>👜 Data Produk Handmade</h2>

        <a href="/craft/create"
           class="btn btn-dark">

            + Tambah Produk

        </a>

    </div>

    <div class="card shadow border-0 p-4">

        <table class="table table-bordered">

            <tr>

                <th>No</th>

                <th>Nama Produk</th>

                <th>Teknik</th>

                <th>Tanggal Produksi</th>

                <th>Pengrajin</th>

                <th>Aksi</th>

            </tr>

            <?php $no = 1; ?>

            <?php foreach($crafts as $c) : ?>

            <tr>

                <td><?= $no++ ?></td>

                <td><?= $c['nama_produk'] ?></td>

                <td><?= $c['teknik'] ?></td>

                <td><?= $c['tanggal_produksi'] ?></td>

                <td><?= $c['pengrajin'] ?></td>

           
<td>

    <a href="/craft/edit/<?= $c['id'] ?>"
        class="btn btn-warning btn-sm">

        Edit

    </a>

    <a href="/craft/delete/<?= $c['id'] ?>"
        class="btn btn-danger btn-sm">

        Hapus

    </a>

</td>



            </tr>

            <?php endforeach; ?>

        </table>

    </div>

</div>

</body>
</html>