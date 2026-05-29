<!DOCTYPE html>
<html>
<head>

    <title>Tambah Material</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body>

<div class="container mt-5">

    <div class="card shadow p-4">

        <h2 class="mb-4">

            Tambah Bahan 📦

        </h2>

        <form action="/materials/store"
              method="post">

            <div class="mb-3">

                <label>Nama Bahan</label>

                <input type="text"
                       name="nama_bahan"
                       class="form-control"
                       required>

            </div>

            <div class="mb-3">

                <label>Warna</label>

                <input type="text"
                       name="warna"
                       class="form-control"
                       required>

            </div>

            <div class="mb-3">

                <label>Asal Bahan</label>

                <input type="text"
                       name="asal_bahan"
                       class="form-control"
                       required>

            </div>

            <div class="mb-3">

                <label>Batch Code</label>

                <input type="text"
                       name="batch_code"
                       class="form-control"
                       required>

            </div>

            <button type="submit"
                    class="btn btn-dark">

                Simpan

            </button>

        </form>

    </div>

</div>

</body>
</html>