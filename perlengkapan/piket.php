<?php


$id_user = $_SESSION['id_user'];

$santri = $db->get("santri", [
    'id_user' => $id_user
]);

?>

<div class="card">

    <div class="card-header">
        <h3 class="card-title">Jadwal Piket</h3>
    </div>

    <div class="card-body">

        <?php

        if ($santri) {

           
            $anggota = $db->get("anggota_kelompok", [
                'id_santri' => $santri['id']
            ]);

            if ($anggota) {

               
                $data_jadwal = $db->getWhere("checklist_piket", [
                    'id_anggota' => $anggota['id']
                ]);

                if (count($data_jadwal) > 0) {

        ?>

            <div class="table-responsive">

                <table class="table table-bordered table-striped">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Hari</th>
                            <th>Tanggal</th>
                            <th>Tugas Piket</th>
                             <th>Aksi</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php

                        $no = 1;

                        foreach ($data_jadwal as $j) {

                            $hari = $db->get("kelompok_piket", [
                                'id' => $anggota['id_kelompok']
                            ]);

                            $tugas = $db->get("tugas_piket", [
                                'id' => $j['id_tugas']
                            ]);

                        ?>

                            <tr>

                                <td><?= $no++; ?></td>

                                <td>
                                    <?= $hari['hari'] ?? '-'; ?>
                                </td>

                                <td>
                                    <?= date('d-m-Y', strtotime($j['tanggal'])); ?>
                                </td>

                                <td>
                                    <?= $tugas['nama_tugas'] ?? '-'; ?>
                                </td>
                        
<td>
    <?php if ($j['status'] == 1) { ?>

        <span class="badge bg-success">
            <i class="bi bi-check-circle"></i>
            Selesai
        </span>

    <?php } else { ?>

        <form method="POST" action="cheklist-piket.php"
              onsubmit="return confirm('Tandai tugas ini sebagai selesai?')">

            <input type="hidden" name="id"
                   value="<?= $j['id']; ?>">

            <input type="checkbox"
                   onchange="this.form.submit()">

        </form>

    <?php } ?>
</td>

                                <td>

                                    <?php if ($j['status'] == 1) { ?>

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

        <?php

                } else {

                    echo "<p class='text-muted'>Belum ada jadwal piket untuk kamu.</p>";

                }

            } else {

                echo "<p class='text-muted'>Kamu belum terdaftar dalam kelompok piket.</p>";

            }

        } else {

            echo "<p class='text-danger'>Data santri tidak ditemukan.</p>";

        }

        ?>

    </div>
</div>