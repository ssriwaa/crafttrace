<?php /** @var array $crafts */ ?>

<!DOCTYPE html>
<html>
<head>

    <title>Input Penjualan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body style="background:#f5f5f5;">

<div class="container mt-5">

    <div class="card shadow border-0 p-4">

        <div class="d-flex justify-content-between mb-4">

            <h2>Input Penjualan 🏪</h2>

          
<a href="/dashboard"
    class="btn btn-secondary">

    Kembali

</a>


        </div>

        <form action="/store/store"
              method="post">

            <div class="mb-3">

                <label class="form-label">

                    Pilih Produk Handmade

                </label>

                <select name="craft_id"
                        class="form-control"
                        required>

                    <option value="">

                        -- Pilih Produk --

                    </option>

                    <?php foreach($crafts as $c) : ?>

                        <option value="<?= $c['id'] ?>">

                            <?= $c['nama_produk'] ?>

                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <div class="mb-3">

                <label class="form-label">

                    Nama Toko

                </label>

                <input type="text"
                       name="nama_toko"
                       class="form-control"
                       required>

            </div>

            <div class="mb-3">

                <label class="form-label">

                    Lokasi Toko

                </label>

                <input type="text"
                       name="lokasi"
                       class="form-control"
                       required>

            </div>

            <div class="mb-3">

                <label class="form-label">

                    Harga

                </label>

                <input type="number"
                       name="harga"
                       class="form-control"
                       required>

            </div>

            <button type="submit"
                    class="btn btn-dark">

                Simpan Penjualan

            </button>

        </form>

    </div>

</div>

</body>
</html>