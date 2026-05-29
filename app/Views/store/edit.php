<?php /** @var array $store */ ?>
<!DOCTYPE html>
<html>
<head>

    <title>Edit Penjualan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body>

<div class="container mt-5">

    <div class="card shadow border-0 p-4">

        <h2>Edit Penjualan</h2>

        <form method="post"
              action="/store/update/<?= $store['id'] ?>">

            <div class="mb-3">

                <label>Nama Toko</label>

                <input type="text"
                       name="nama_toko"
                       class="form-control"
                       value="<?= $store['nama_toko'] ?>">

            </div>

            <div class="mb-3">

                <label>Lokasi</label>

                <input type="text"
                       name="lokasi"
                       class="form-control"
                       value="<?= $store['lokasi'] ?>">

            </div>

            <div class="mb-3">

                <label>Harga</label>

                <input type="number"
                       name="harga"
                       class="form-control"
                       value="<?= $store['harga'] ?>">

            </div>

            <button class="btn btn-primary">

                Update

            </button>

        </form>

    </div>

</div>

</body>
</html>
