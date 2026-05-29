<?php /** @var array $trace */ ?>
<!DOCTYPE html>
<html>
<head>

    <title>Trace Product</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

</head>
<body>

<div class="container mt-5">

    <div class="card shadow border-0">

        <div class="card-body">

            <h2>Histori Produk 👜</h2>

            <hr>

            <h4><?= $trace['nama_produk'] ?></h4>

            <p><b>Bahan:</b>
                <?= $trace['nama_bahan'] ?>
            </p>

            <p><b>Warna:</b>
                <?= $trace['warna'] ?>
            </p>

            <p><b>Batch:</b>
                <?= $trace['batch_code'] ?>
            </p>

            <p><b>Pengrajin:</b>
                <?= $trace['pengrajin'] ?>
            </p>

            <p><b>Harga:</b>
                Rp <?= $trace['harga'] ?>
            </p>

            <p><b>Toko:</b>
                <?= $trace['nama_toko'] ?>
            </p>

            <p><b>Lokasi:</b>
                <?= $trace['lokasi'] ?>
            </p>

        </div>

    </div>

</div>

</body>
</html>

