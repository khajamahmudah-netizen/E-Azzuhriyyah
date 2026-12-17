<?php
require_once'../config.php';
$db=new Database();
$data=$db->show("pengumuman");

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
                    <h3 class="card-title">Isi Pengumuman</h3>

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
$pengumuman = null;
$pesanError = '';

if ($id <= 0) {
    $pesanError = "ID pengumuman tidak valid.";
} else {
    // Sesuaikan dengan method di class Database (misal $db->sql(...) mengembalikan array baris)
    $rows = $db->sql("SELECT judul, waktu, isi_pengumuman FROM pengumuman WHERE id = $id LIMIT 1");
    if (!empty($rows) && is_array($rows)) {
        $pengumuman = $rows[0];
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
          <h1 class="mb-0 fs-3">Pengumuman</h1>
        </div>
        <div class="col-sm-6">
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb float-sm-end">
              <li class="breadcrumb-item"><a href="./?page=dashboard">Home</a></li>
              <li class="breadcrumb-item"><a href="./?page=pengumuman">Data pengumuman</a></li>
              <li class="breadcrumb-item active" aria-current="page">Isi Pengumuman</li>
            </ol>
          </nav>
        </div>
      </div>
    </div>
  </div>

  <div class="app-content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          <?php if ($pesanError !== ''): ?>
            <div class="alert alert-warning"><?= htmlspecialchars($pesanError, ENT_QUOTES, 'UTF-8') ?></div>
            <a href="./?page=pengumuman" class="btn btn-secondary">Kembali ke Pengumuman</a>
          <?php else: ?>
            <div class="card">
              <div class="card-header">
                <h3 class="card-title"><?= htmlspecialchars($pengumuman['judul'] ?? '', ENT_QUOTES, 'UTF-8') ?></h3>
                <div class="card-tools">
                  <small class="text-muted"><?= htmlspecialchars($pengumuman['waktu'] ?? '', ENT_QUOTES, 'UTF-8') ?></small>
                </div>
              </div>
              <div class="card-body">
                <p><?= nl2br(htmlspecialchars($pengumuman['isi_pengumuman'] ?? '', ENT_QUOTES, 'UTF-8')) ?></p>
                <a href="./?page=pengumuman" class="btn btn-secondary btn-sm mt-2">Kembali</a>
              </div>
            </div>
          <?php endif; ?>
        </div>
      </div>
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