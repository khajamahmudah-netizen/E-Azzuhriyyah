
<?php
$idx = $_GET['idx'] ?? '';

if (empty($idx)) {
    echo "ID kelompok tidak ditemukan.";
    return;
}

// Ambil data kelompok
$d = $db->get("kelompok_piket", [
    'id' => $idx
]);

if (empty($d)) {
    echo "Data kelompok tidak ditemukan.";
    return;
}

// Proses simpan perubahan hari
if (isset($_POST['csimpan'])) {
    $thari = $_POST['hari'] ?? '';

    $update = $db->save(
        "kelompok_piket",
        [
            'hari' => $thari
        ],
        [
            'id' => $idx
        ]
    );

    echo "<script>
        alert('Data kelompok berhasil diperbarui');
        window.location.assign('./?page=kelompok');
    </script>";
    exit;
}

// Ambil anggota kelompok
$anggota = $db->sql("
    SELECT * FROM anggota_kelompok
    WHERE id_kelompok = '$idx'
");
?>

<div class="container-fluid">

    <h4 class="mb-3">Edit Kelompok Piket</h4>

    <div class="card">
        <div class="card-body">

            <form method="post">

                <div class="mb-3">
                    <label class="form-label">Hari Piket</label>

                    <select name="hari" class="form-select" required>
                        <?php
                        $daftar_hari = [
                            'Senin',
                            'Selasa',
                            'Rabu',
                            'Kamis',
                            'Jumat',
                            'Sabtu'
                        ];

                        foreach ($daftar_hari as $hari) {
                            $selected = ($d['hari'] == $hari) ? 'selected' : '';
                            echo "<option value='$hari' $selected>$hari</option>";
                        }
                        ?>
                    </select>
                </div>

                <button type="submit" name="csimpan" class="btn btn-primary">
                    Simpan Perubahan
                </button>

                <a href="./?page=kelompok" class="btn btn-secondary">
                    Kembali
                </a>

            </form>

            <hr>

            <h5>Daftar Anggota Kelompok</h5>

            <a href="./?page=form-anggota&id=<?= $idx ?>"
               class="btn btn-success btn-sm mb-3">
                Tambah Anggota
            </a>

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Santri</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    $no = 1;

                    if (!empty($anggota)) {
                        foreach ($anggota as $a) {
                            $santri = $db->get("santri", [
                                'id' => $a['id_santri']
                            ]);

                            if (!empty($santri)) {
                    ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= htmlspecialchars($santri['nama']) ?></td>
                                </tr>
                    <?php
                            }
                        }
                    } else {
                    ?>
                        <tr>
                            <td colspan="2" class="text-center">
                                Belum ada anggota kelompok.
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>

        </div>
    </div>

</div>
