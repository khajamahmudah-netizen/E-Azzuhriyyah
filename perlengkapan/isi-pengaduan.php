<?php
require_once'../config.php';
$db=new Database();
$data=$db->show("pengaduan");

?>

<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->

            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Pengaduan</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Pengaduan Santri</li>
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
                    <h3 class="card-title">Isi Pengaduan</h3>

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
                    <table class="table table-striped table-hover">
                      <tr></tr>

<?php
require_once '../config.php';
$db = new Database();

$id = isset($_GET['idx']) ? (int) $_GET['idx'] : 0;
$pengaduan = null;
$pesanError = '';

if ($id <= 0) {
    $pesanError = "ID pengumuman tidak valid.";
} else {
    
    $rows = $db->sql("SELECT judul, waktu, keterangan FROM pengaduan WHERE id_pengaduan = $id LIMIT 1");
    if (!empty($rows) && is_array($rows)) {
        $pengaduan = $rows[0];
    } else {
        $pesanError = "Pengumuman tidak ditemukan.";
    }
}
?>

<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h1 class="mb-0 fs-3">PENGADUAN </h1>
        </div>
        <div class="col-sm-6">
          <nav aria-label="breadcrumb">
        
          </nav>
        </div>
      </div>
    </div>
  </div>


<div class="app-content">
    <div class="container-fluid">

        <?php if ($pesanError != '') { ?>

            <div class="alert alert-warning">
                <?= $pesanError ?>
            </div>

            <a href="./?page=Pengaduan" class="btn btn-secondary">
                Kembali ke Pengaduan
            </a>

        <?php } else { ?>

            <div class="card">

                <div class="card-header">
                    <h3><?= $pengaduan['judul'] ?></h3>
                    <small><?= $pengaduan['waktu'] ?></small>
                </div>

                <div class="card-body">
                    <p><?= nl2br($pengaduan['keterangan']) ?></p>

                    <a href="./?page=kembali-pengaduan" class="btn btn-secondary">
                        Kembali
                    </a>
                </div>

            </div>

        <?php } ?>

    </div>
</div>

</main>          </table>
                  </div>
                  <!-- /.card-body -->
                 
                <!--end::Card-->
              </div>
              <!-- /.col -->
            </div>
            <!--end::Row-->
          </div>
          <!--end::Container-->
        </div>
        <!--end::App Content-->
      </main>