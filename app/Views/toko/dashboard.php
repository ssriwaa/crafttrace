<?php /** @var array $total_produk */ ?>
<?php /** @var array $crafts */ ?>

<!DOCTYPE html>
<html>
<head>

    <title>Dashboard Toko</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body style="background:#f5f5f5;">

<div class="container mt-5">

    <div class="card shadow border-0 p-4">

        <div class="d-flex justify-content-between">

            <div>

                <h2>Dashboard Toko 🏪</h2>

                <p>

                    Selamat datang,
                    <b><?= session()->get('name') ?></b>

                </p>

            </div>

            <div>

                <a href="/logout"
                   class="btn btn-danger">

                    Logout

                </a>

            </div>

        </div>

        <hr>

        <div class="row mt-4">

            <div class="col-md-4">

                <div class="card bg-dark text-white p-4 shadow">

                    <h5>Total Produk Handmade</h5>

                    <h1><?= $total_produk ?></h1>

                </div>

            </div>

            <div class="col-md-4">

                <div class="card bg-primary text-white p-4 shadow">

                    <h5>Input Penjualan</h5>

                    <a href="/store/create"
                       class="btn btn-light mt-3">

                        Tambah Penjualan

                    </a>

                </div>

            </div>

            <div class="col-md-4">

                <div class="card bg-success text-white p-4 shadow">

                    <h5>Generate QR</h5>

                    <a href="/store"
                       class="btn btn-light mt-3">

                        Lihat Data

                    </a>

                </div>

            </div>

        </div>

<div class="card shadow border-0 mt-4">

    <div class="card-body">

        <h4>Data Produk Handmade</h4>

        <table class="table table-bordered">

            <tr>

                <th>Produk</th>

                <th>Pengrajin</th>

            </tr>

            <?php foreach($crafts as $c) : ?>

            <tr>

                <td><?= $c['nama_produk'] ?></td>

                <td><?= $c['pengrajin'] ?></td>

            </tr>

            <?php endforeach; ?>

        </table>

    </div>

</div>



    </div>

    

</div>

</body>
</html>