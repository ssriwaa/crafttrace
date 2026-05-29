<?php /** @var array $total_bahan */ ?>

<!DOCTYPE html>
<html>
<head>

    <title>Dashboard Supplier</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body style="background:#f5f5f5;">

<div class="container mt-5">

    <div class="card shadow border-0 p-4 mb-4">

        <div class="d-flex justify-content-between align-items-center">

            <div>

                <h2>Dashboard Supplier 📦</h2>

                <p class="text-muted">

                    Selamat datang,
                    <b><?= session()->get('name') ?></b>

                </p>

                <p>

                    Role:
                    <span class="badge bg-dark">

                        <?= session()->get('role') ?>

                    </span>

                </p>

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

            <div class="card shadow border-0 p-4">

                <h5>Total Materials</h5>

                <h1>

                    <?= $total_bahan ?>

                </h1>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card shadow border-0 p-4">

                <h5>Tambah Bahan</h5>

                <a href="/materials/create"
                   class="btn btn-dark mt-3">

                    + Tambah

                </a>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card shadow border-0 p-4">

                <h5>Data Materials</h5>

                <a href="/materials"
                   class="btn btn-primary mt-3">

                    Lihat Data

                </a>

            </div>

        </div>

    </div>

</div>

</body>
</html>