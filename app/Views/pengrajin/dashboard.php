<?php /** @var array $total_produk */ ?>
<?php /** @var array $materials */ ?>

<!DOCTYPE html>
<html>
<head>

    <title>Dashboard Pengrajin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body style="background:#f5f5f5;">

<div class="container mt-5">

    <div class="card shadow p-4 border-0 mb-4">

        <div class="d-flex justify-content-between">

            <div>

                <h2>Dashboard Pengrajin 👜</h2>

                <p>

                    Selamat datang,
                    <b><?= session()->get('name') ?></b>

                </p>

                <span class="badge bg-dark">

                    <?= session()->get('role') ?>

                </span>

            </div>

            <div>

                <a href="/logout"
                   class="btn btn-danger">

                    Logout

                </a>

            </div>

        </div>

    </div>

    <div class="row">

        <div class="col-md-4">

            <div class="card shadow p-4 border-0">

                <h5>Total Produk</h5>

                <h1>

                <?= $total_produk ?>



                </h1>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card shadow p-4 border-0">

                <h5>Tambah Produk</h5>

                <a href="/craft/create"
                   class="btn btn-dark mt-3">

                    + Tambah

                </a>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card shadow p-4 border-0">

                <h5>Data Produk</h5>

                <a href="/craft"
                   class="btn btn-primary mt-3">

                    Lihat Data

                </a>

            </div>

        </div>

    </div>

    <div class="card shadow border-0 mt-4">

    <div class="card-body">

        <h4>Data Bahan Supplier</h4>

        <table class="table table-bordered">

            <tr>
                <th>Nama Bahan</th>
                <th>Warna</th>
                <th>Batch</th>
            </tr>

            <?php foreach($materials as $m) : ?>

            <tr>
                <td><?= $m['nama_bahan'] ?></td>
                <td><?= $m['warna'] ?></td>
                <td><?= $m['batch_code'] ?></td>
            </tr>

            <?php endforeach; ?>

        </table>

    </div>

</div>

</div>



</body>
</html>