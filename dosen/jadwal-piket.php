
<!-- DAFTAR JADWAL PIKET -->
<div class="app-content">
    <div class="container-fluid">
<?php

$data_jadwal = $db->sql("
    SELECT * FROM checklist_piket
    ORDER BY  id DESC
");

$kelompok_jadwal = array();

foreach ($data_jadwal as $j) {

    $anggota = $db->get("anggota_kelompok", [
        'id' => $j['id_anggota']
    ]);

    if (!$anggota) {
        continue;
    }

    $santri = $db->get("santri", [
        'id' => $anggota['id_santri']
    ]);

    $hari = $db->get("kelompok_piket", [
        'id' => $anggota['id_kelompok']
    ]);

    $tugas_piket = $db->get("tugas_piket", [
        'id' => $j['id_tugas']
    ]);

    $key = $anggota['id_kelompok'] . "_" . $j['tanggal'];

    if (!isset($kelompok_jadwal[$key])) {

        $kelompok_jadwal[$key] = [
            'hari' => $hari['hari'] ?? '-',
            'tanggal' => $j['tanggal'],
            'data' => []
        ];
    }

    $kelompok_jadwal[$key]['data'][] = [
        'tugas' => $tugas_piket['nama_tugas'] ?? '-',
        'santri' => $santri['nama'] ?? '-',
        'status' => $j['status']
    ];
}

?>

<!-- JUDUL HALAMAN -->
<h4 class="mb-3">Daftar Jadwal Piket</h4>

<!-- TOMBOL DAN PENCARIAN -->
<div class="row mb-3 align-items-center">

    <div class="col-md-6 mb-2">
       
    </div>

    <div class="col-md-6 mb-2">

        <form method="post" action="">
            <div class="input-group">

                <input type="text"
                       name="tcari"
                       class="form-control"
                       placeholder="Cari hari"
                       value="<?= htmlspecialchars($tcari ?? '') ?>">

                <button type="submit"
                        name="ccari"
                        class="btn btn-secondary">
                    <i class="bi bi-search"></i> Cari
                </button>

            </div>
        </form>

    </div>

</div>


<!-- DAFTAR CARD JADWAL -->

<?php if (empty($kelompok_jadwal)) { ?>

    <div class="alert alert-info">
        Belum ada jadwal piket.
    </div>

<?php } ?>


<?php foreach ($kelompok_jadwal as $kel) { ?>

<div class="card card-primary card-outline mt-3">

    <!-- HEADER CARD -->
    <div class="card-header d-flex justify-content-between align-items-center">

        <div>
            <h5 class="mb-1">
                <strong><?= htmlspecialchars($kel['hari']); ?></strong>
            </h5>

            <small class="text-muted">
                <i class="bi bi-calendar"></i>
                <?= date('d-m-Y', strtotime($kel['tanggal'])); ?>
            </small>
        </div>

        <div>
           
        </div>

    </div>


    <!-- BODY CARD -->
    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered table-striped table-hover">

                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th>Tugas</th>
                        <th>Nama Santri</th>
                        <th width="150">Status</th>
                    </tr>
                </thead>

                <tbody>

                    <?php
                    $no = 1;

                    foreach ($kel['data'] as $d) {
                    ?>

                    <tr>

                        <td><?= $no++; ?></td>

                        <td><?= htmlspecialchars($d['tugas']); ?></td>

                        <td><?= htmlspecialchars($d['santri']); ?></td>

                        <td>

                            <?php if ($d['status'] == 1) { ?>

                                <span class="badge text-bg-success">
                                    Selesai
                                </span>

                            <?php } else { ?>

                                <span class="badge text-bg-warning">
                                    Belum Selesai
                                </span>

                            <?php } ?>

                        </td>

                    </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<?php } ?>
 </div>
</div>
