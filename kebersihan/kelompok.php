<?php
require_once '../config.php';
$db = new Database();

$tcari = $_POST['tcari'] ?? '';

if (!empty($tcari)) {
    $data = $db->sql("SELECT * FROM kelompok_piket WHERE hari LIKE '%$tcari%'");
} else {
    $data = $db->show("kelompok_piket");
}

$n = 0;
?>
<main class="app-main">

    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h1 class="mb-0 fs-3">Kelompok Piket</h1>
                </div>
                <div class="col-sm-6">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item">Home</li>
                            <li class="breadcrumb-item active">
                                Data Kelompok Piket
                            </li>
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

                    <div class="card">

                        <div class="card-header">
                            <h3 class="card-title">
                                Kelompok Piket Azzuhriyyah
                            </h3>
                        </div>

                        <div class="card-body">

                            <table>
                                <tr>
                                    <td>
                                        <a href="./?page=form-anggota"
                                           class="btn btn-primary">
                                            Tambah
                                        </a>
                                    </td>

                                    <td>
                                        <form method="post" action="#">
                                            <input type="text"
                                                   name="tcari"
                                                   class="form-control"
                                                   style="width:200px;"
                                                   placeholder="Cari hari"
                                                   value="<?= htmlspecialchars($tcari) ?>">
                                    </td>

                                    <td>
                                        <input type="submit"
                                               name="ccari"
                                               value="Cari"
                                               class="btn btn-secondary">
                                        </form>
                                    </td>
                                </tr>
                            </table>

                            <br>

                            <table class="table table-striped table-hover">

                                <tr>
                                    <th>NO</th>
                                    <th>Hari</th>
                                    <th>Anggota</th>
                                    <th>Opsi</th>
                                </tr>

                                <?php
foreach ($data as $d) {
    $n++;

    // Mengambil anggota berdasarkan ID kelompok
    $anggota = $db->sql("
        SELECT * FROM anggota_kelompok
        WHERE id_kelompok = '$d[id]'
    ");

    $nama_anggota = [];

    foreach ($anggota as $a) {

        // Mengambil nama santri berdasarkan ID santri
        $santri = $db->get("santri", [
            'id' => $a['id_santri']
        ]);

        if (!empty($santri)) {
            $nama_anggota[] = $santri['nama'];
        }
    }

    $daftar_anggota = !empty($nama_anggota)
        ? implode(', ', $nama_anggota)
        : 'Belum ada anggota';

    echo "
    <tr>
        <td>$n</td>
        <td>$d[hari]</td>
        <td>$daftar_anggota</td>
        <td>
            <a href='?page=edit&idx=$d[id]'
               class='btn btn-warning'>Edit</a>

           
        </td>
    </tr>";
}

if ($n == 0) {
    echo "<tr>
        <td colspan='4' align='center'>
            Tidak ada data kelompok piket.
        </td>
    </tr>";
}
?>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

</main>
