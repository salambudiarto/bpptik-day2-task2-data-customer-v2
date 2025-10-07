<!doctype html>
<!-- Deklarasi tipe dokumen HTML5 untuk memastikan browser merender halaman menggunakan standar modern -->
<html lang="en">
  <head>
    <!-- Metadata karakter encoding dan viewport agar tampilan responsif di berbagai perangkat -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CRUD Data Customer</title>

    <!-- Memuat file CSS Bootstrap dari folder lokal untuk styling -->
    <link href="./css/bootstrap.min.css" rel="stylesheet">
  </head>

  <body>
    <div class="container mt-5">
      <!-- Judul utama halaman -->
      <h1>Data Customer</h1>
      <hr>

      <?php
        // ================================================================
        // BAGIAN BACKEND: CRUD Data Customer berbasis file JSON
        // ================================================================

        // Menentukan file tempat penyimpanan data customer
        $file = 'data_customer.json';

        // Membaca isi file JSON jika ada, jika tidak maka menggunakan array kosong
        $data_customer = file_exists($file) ? json_decode(file_get_contents($file), true) : [];

        // Variabel sementara untuk menyimpan data yang sedang di-edit
        $edit_nama = "";
        $edit_jenis_kelamin = "";
        $edit_id = "";

        // ================================================================
        // CREATE & UPDATE DATA
        // ================================================================
        if (isset($_POST['kirim'])) {
          $items = $_POST;

          // Jika terdapat ID, maka proses UPDATE
          if (!empty($items['id'])) {
            foreach ($data_customer as &$data) {
              if ($data['id'] === $items['id']) {
                $data['nama'] = $items['nama'];
                $data['jenis_kelamin'] = $items['jenis_kelamin'];
              }
            }
            unset($data); // Hapus referensi terakhir dari loop agar aman
          } else {
            // Jika ID kosong, maka proses CREATE data baru
            $data_baru = array(
              'id' => uniqid(), // Membuat ID unik untuk membedakan tiap entri
              'nama' => $items['nama'],
              'jenis_kelamin' => $items['jenis_kelamin']
            );
            $data_customer[] = $data_baru;
          }

          // Menyimpan hasil perubahan kembali ke file JSON
          file_put_contents($file, json_encode($data_customer, JSON_PRETTY_PRINT));
        }

        // ================================================================
        // DELETE DATA
        // ================================================================
        if (isset($_POST['delete']) && isset($_POST['id'])) {
          $id = $_POST['id'];

          // Filter data agar hanya menyisakan yang ID-nya tidak dihapus
          $data_customer = array_filter($data_customer, fn($data) => $data['id'] !== $id);

          // Reindex array agar urut kembali setelah dihapus
          $data_customer = array_values($data_customer);

          // Simpan hasil penghapusan ke file JSON
          file_put_contents($file, json_encode($data_customer, JSON_PRETTY_PRINT));
        }

        // ================================================================
        // LOAD DATA UNTUK FORM EDIT
        // ================================================================
        if (isset($_POST['edit']) && isset($_POST['id'])) {
          $id = $_POST['id'];

          // Mencari data berdasarkan ID untuk dimuat ke form
          foreach ($data_customer as $data) {
            if ($data['id'] === $id) {
              $edit_id = $data['id'];
              $edit_nama = $data['nama'];
              $edit_jenis_kelamin = $data['jenis_kelamin'];
              break;
            }
          }
        }

        // ================================================================
        // FUNGSI UNTUK MENAMPILKAN TABEL DATA CUSTOMER
        // ================================================================
        function sajikan_data($data_array) {
          $rows = '';

          // Looping setiap data customer untuk membuat baris tabel
          foreach ($data_array as $key => $value) {
            $rows .= "<tr>
              <td>" . ($key + 1) . "</td>
              <td>{$value['nama']}</td>
              <td>{$value['jenis_kelamin']}</td>
              <td>
                <!-- Tombol Edit: Mengirim ID ke server untuk dimuat di form -->
                <form method='post' style='display:inline-block;'>
                  <input type='hidden' name='id' value='{$value['id']}'>
                  <button type='submit' name='edit' class='btn btn-warning btn-sm'>Edit</button>
                </form>

                <!-- Tombol Delete: Menghapus data berdasarkan ID unik -->
                <form method='post' style='display:inline-block;'>
                  <input type='hidden' name='id' value='{$value['id']}'>
                  <button type='submit' name='delete' class='btn btn-danger btn-sm'>Delete</button>
                </form>
              </td>
            </tr>";
          }

          // Membungkus semua baris dalam elemen tabel Bootstrap
          return "<table class='table table-bordered'>
            <thead class='table-active'>
              <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Jenis Kelamin</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>{$rows}</tbody>
          </table>";
        }
      ?>

      <!-- ================================================================ -->
      <!-- FORM INPUT DATA CUSTOMER (Create & Update) -->
      <!-- ================================================================ -->
      <form action="" method="post" class="mb-4">
        <!-- Input tersembunyi untuk menyimpan ID saat edit -->
        <input type="hidden" name="id" value="<?= htmlspecialchars($edit_id) ?>">

        <div class="mb-3">
          <label class="form-label">Nama</label>
          <input type="text" class="form-control" name="nama" value="<?= htmlspecialchars($edit_nama) ?>" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Jenis Kelamin</label>
          <input type="text" class="form-control" name="jenis_kelamin" value="<?= htmlspecialchars($edit_jenis_kelamin) ?>" required>
        </div>

        <!-- Tombol simpan data (kirim POST) -->
        <button type="submit" name="kirim" class="btn btn-primary">Simpan</button>

        <!-- Tombol batal muncul hanya saat mode edit aktif -->
        <?php if (!empty($edit_id)): ?>
          <a href="" class="btn btn-secondary">Batal</a>
        <?php endif; ?>
      </form>

      <!-- ================================================================ -->
      <!-- TABEL PENAMPIL DATA CUSTOMER -->
      <!-- ================================================================ -->
      <?= sajikan_data($data_customer); ?>
    </div>

    <!-- File JS Bootstrap untuk fitur interaktif -->
    <script src="./js/bootstrap.bundle.min.js"></script>
  </body>
</html>
