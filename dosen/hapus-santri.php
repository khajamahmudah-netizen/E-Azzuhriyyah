<?php

require_once '../config.php';
$db = new Database();

if (isset($_GET['idx'])) {

    $id = intval($_GET['idx']);

    // Ambil data santri
    $data = $db->get("santri", [
        'id' => $id
    ]);

    if (!empty($data)) {

        // Ambil ID user yang terhubung
        $id_user = $data['id_user'];

        // Hapus data santri
        $hapus_santri = $db->del('santri', [
            'id' => $id
        ]);

        // Hapus akun users
        $hapus_user = $db->del('users', [
            'id' => $id_user
        ]);

        if ($hapus_santri && $hapus_user) {

            echo "<script>
                alert('Data santri dan akun berhasil dihapus!');
                window.location.href = './?page=santri';
            </script>";

        } else {

            echo "<script>
                alert('Gagal menghapus data!');
                window.location.href = './?page=santri';
            </script>";
        }

    } else {

        echo "<script>
            alert('Data santri tidak ditemukan!');
            window.location.href = './?page=santri';
        </script>";
    }

} else {
    header("Location: ./?page=data_santri");
    exit();
}
?>
 <main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->

            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Pengumuman</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Data pengumuman</li>
                  </ol>
                </nav>
              </div>
            </div>
            <!--end::Row-->
          </div>
          <!--end::Container-->
        </div>
        <!--end::App Content Header-->
        <!--begin::App Content-->
        <div class="app-content">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-12">
                <!--begin::Card-->
                <div class="card">
                  <div class="card-header">
                    <h3 class="card-title">Starter Card</h3>

                    <div class="card-tools">
                      <button
                        type="button"
                        class="btn btn-tool"
                        data-lte-toggle="card-collapse"
                        aria-label="Collapse card"
                      >
                        <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                        <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
                      </button>
                      <button
                        type="button"
                        class="btn btn-tool"
                        data-lte-toggle="card-remove"
                        aria-label="Remove card"
                      >
                        <i class="bi bi-x-lg"></i>
                      </button>
                    </div>
                  </div>
                  <!-- /.card-header -->
                  <div class="card-body">
                    <a href="./?page=tambah-pengumuman" class="btn btn-primary">Tambah</a>
                    <table class="table table-striped table-hover">
                      <tr><th>NO</th><th>Nama</th><th>Kamar</th><th>Opsi</th></tr>
<?php
$data=$db->show("santri");
foreach ($data as $d ) {
  $n++;
    echo"                     
     <tr><td>$n</td><td>$d[nama]</td><td>$d[kamar]</td><td><a href='edit-santri.php'' class='btn btn-warning'>Edit</a><a href='#' class='btn btn-danger'>hapus</a></td></tr>";
   }
   ?>
                    </table>
                  </div>