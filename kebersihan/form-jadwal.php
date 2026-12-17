
<?php

$pesan = "";

if (isset($_POST['csimpan'])) {

    $id_kelompok = $_POST['id_kelompok'];
    $tanggal = $_POST['tanggal'];
    $id_tugas = $_POST['id_tugas'];
    $anggota = $_POST['id_anggota'] ?? [];

    if (count($anggota) < 2) {

        $pesan = "Pilih 1 ";

    } else {

        $berhasil = 0;

        foreach ($anggota as $id_anggota) {

            $cek = $db->get("anggota_kelompok", [
                'id' => $id_anggota,
                'id_kelompok' => $id_kelompok
            ]);

            if ($cek) {

                $ada = $db->get("checklist_piket", [
                    'id_anggota' => $id_anggota,
                    'id_tugas' => $id_tugas,
                    'tanggal' => $tanggal
                ]);

                if (!$ada) {

                    $simpan = $db->insert("checklist_piket", [
                        'id_anggota' => $id_anggota,
                        'id_tugas' => $id_tugas,
                        'tanggal' => $tanggal,
                        'status' => 0
                    ]);

                    if ($simpan) {
                        $berhasil++;
                    }
                }
            }
        }

        if ($berhasil > 0) {
            $pesan = "Jadwal piket berhasil disimpan!";
        } else {
            $pesan = "Jadwal tidak berhasil disimpan atau sudah ada.";
        }
    }
}


$kelompok = $db->show("kelompok_piket");

$tugas = $db->show("tugas_piket");

$id_kelompok = $_POST['id_kelompok'] ?? '';

$data_anggota = [];

if (isset($_POST['ctampil']) || isset($_POST['csimpan'])) {

    $data_anggota = $db->sql("
        SELECT * FROM anggota_kelompok
        WHERE id_kelompok = '$id_kelompok'
    ");
}

?>

<!-- FORM PILIH HARI -->
<div class="card">

    <div class="card-header">
        <h3 class="card-title">Buat Jadwal Piket</h3>
    </div>

    <div class="card-body">

        <?php if ($pesan != "") { ?>
            <div class="alert alert-info">
                <?= $pesan; ?>
            </div>
        <?php } ?>

        <form method="POST">

            <div class="form-group">
                <label>Hari Kelompok</label>

                <select name="id_kelompok" class="form-control" required>

                    <option value="">-- Pilih Hari --</option>

                    <?php foreach ($kelompok as $k) { ?>

                        <option value="<?= $k['id']; ?>"
                            <?= ($id_kelompok == $k['id']) ? 'selected' : ''; ?>>

                            <?= $k['hari']; ?>

                        </option>

                    <?php } ?>

                </select>
            </div>

            <button type="submit"
                    name="ctampil"
                    value="1"
                    class="btn btn-info">

                Tampilkan Anggota

            </button>

        </form>


        <!-- FORM SIMPAN JADWAL -->
        <?php if (isset($_POST['ctampil']) || isset($_POST['csimpan'])) { ?>

            <hr>

            <form method="POST">

                <input type="hidden"
                       name="id_kelompok"
                       value="<?= htmlspecialchars($id_kelompok); ?>">

                <div class="form-group">
                    <label>Tanggal Piket</label>

                    <input type="date"
                           name="tanggal"
                           class="form-control"
                           required>
                </div>


                <div class="form-group">
                    <label>Tugas Piket</label>

                    <select name="id_tugas"
                            class="form-control"
                            required>

                        <option value="">-- Pilih Tugas --</option>

                        <?php foreach ($tugas as $t) { ?>

                            <option value="<?= $t['id']; ?>">
                                <?= $t['nama_tugas']; ?>
                            </option>

                        <?php } ?>

                    </select>
                </div>


                <div class="form-group">

                    <label>Nama Santri</label>

                    <?php

                    if (count($data_anggota) > 0) {

                        foreach ($data_anggota as $a) {

                            $santri = $db->get("santri", [
                                'id' => $a['id_santri']
                            ]);

                            if ($santri) {

                    ?>

                        <div class="form-check mb-2">

                            <input type="checkbox"
                                   name="id_anggota[]"
                                   value="<?= $a['id']; ?>"
                                   class="form-check-input"
                                   id="santri<?= $a['id']; ?>">

                            <label class="form-check-label"
                                   for="santri<?= $a['id']; ?>">

                                <?= $santri['nama']; ?>

                            </label>

                        </div>

                    <?php
                            }
                        }

                    } else {

                        echo "<p class='text-danger'>Belum ada anggota pada kelompok ini.</p>";

                    }

                    ?>

                    <small class="text-muted">
                        Pilih 2 sampai 3 santri.
                    </small>

                </div>


                <button type="submit"
                        name="csimpan"
                        value="1"
                        class="btn btn-primary">

                    <i class="fas fa-save"></i> Simpan Jadwal

                </button>

            </form>

        <?php } ?>

    </div>
</div>


<!-- DAFTAR JADWAL PIKET -->

<?php

$data_jadwal = $db->show("checklist_piket");

$kelompok_jadwal = [];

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

<h4 class="mt-4 mb-3">Daftar Jadwal Piket</h4>

<?php foreach ($kelompok_jadwal as $kel) { ?>

    <div class="card">

        <div class="card-header">

            <h3 class="card-title">
                <strong><?= $kel['hari']; ?></strong>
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
