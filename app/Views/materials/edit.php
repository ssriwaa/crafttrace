<?php /** @var array $material */ ?>

<!DOCTYPE html>
<html>
<head>

    <title>Edit Material</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

</head>
<body>

<div class="container mt-5">

    <h2>Edit Material</h2>

    <form method="post"
        action="/materials/update/<?= $material['id'] ?>">

        <div class="mb-3">

            <label>Nama Bahan</label>

            <input type="text"
                name="nama_bahan"
                class="form-control"
                value="<?= $material['nama_bahan'] ?>">

        </div>

        <div class="mb-3">

            <label>Warna</label>

            <input type="text"
                name="warna"
                class="form-control"
                value="<?= $material['warna'] ?>">

        </div>

        <div class="mb-3">

            <label>Asal Bahan</label>

            <input type="text"
                name="asal_bahan"
                class="form-control"
                value="<?= $material['asal_bahan'] ?>">

        </div>

        <div class="mb-3">

            <label>Batch Code</label>

            <input type="text"
                name="batch_code"
                class="form-control"
                value="<?= $material['batch_code'] ?>">

        </div>

        <button class="btn btn-primary">

            Update

        </button>

    </form>

</div>

</body>
</html>
