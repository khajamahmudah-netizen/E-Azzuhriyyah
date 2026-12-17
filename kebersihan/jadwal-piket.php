<!-- DAFTAR JADWAL PIKET -->

<?php

$data_jadwal = $db->sql("
    SELECT * FROM checklist_piket
    ORDER BY  id DESC
");

$kelompok_jadwal = array();

// Mengelompokkan jadwal berdasarkan hari dan tanggal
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
            'hari' => $hari['hari'],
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

<h4 class="mb-3">Daftar Jadwal Piket</h4>
   <table>
                                <tr>
                                    <td>
                                        <a href="./?page=tambah-jadwal"
                                           class="btn btn-success">
                                           Buat Jadwal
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

<?php

foreach ($kelompok_jadwal as $kel) {

?>

<div class="card mt-3">

    <div class="card-header">

        <h3 class="card-title">
            <tr><td><strong><?= $kel['hari']; ?></strong></td><td></td><td></td>
                <td><a href="./?page=edit-jadwal"
                                           class="btn btn-primary">
                                          Edit
                                        </a></td>
            <br>
            <small>
                Tanggal:
                <?= date('d-m-Y', strtotime($kel['tanggal'])); ?>
            </small>
        </h3>

    </div>

    <div class="card-body">


        <div class="table-responsive">

            <table class="table table-bordered table-striped">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tugas</th>
                        <th>Nama Santri</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    <?php
                    $no = 1;

                    foreach ($kel['data'] as $d) {
                    ?>

                    <tr>

                        <td><?= $no++; ?></td>

                        <td><?= $d['tugas']; ?></td>

                        <td><?= $d['santri']; ?></td>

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