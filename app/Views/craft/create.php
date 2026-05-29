<?php /** @var array $materials */ ?>

<!DOCTYPE html>
<html>
<head>

    <title>Tambah Produk Handmade</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body>

<div class="container mt-5">

    <div class="card p-4 shadow">

        <h2 class="mb-4">

            Tambah Produk Handmade 👜

        </h2>

        <form action="/craft/store"
              method="post">


<div class="mb-3">

    <label>Pilih Bahan</label>

    <select name="material_id" class="form-control">

        <?php foreach($materials as $m) : ?>

            <option value="<?= $m['id'] ?>">

                <?= $m['nama_bahan'] ?>
                -
                <?= $m['batch_code'] ?>

            </option>

        <?php endforeach; ?>

    </select>

</div>



            <div class="mb-3">

                <label>Nama Produk</label>

                <input type="text"
                       name="nama_produk"
                       class="form-control">

            </div>

            <div class="mb-3">

                <label>Teknik</label>

                <input type="text"
                       name="teknik"
                       class="form-control">

            </div>

            <div class="mb-3">

                <label>Tanggal Produksi</label>

                <input type="date"
                       name="tanggal_produksi"
                       class="form-control">

            </div>

          



            <button class="btn btn-dark">

                Simpan

            </button>

        </form>

    </div>

</div>

</body>
</html>