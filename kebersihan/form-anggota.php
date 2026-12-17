
<?php
require_once '../config.php';
$db = new Database();

$id_kelompok = $_GET['id'] ?? '';

if (empty($id_kelompok)) {
    echo "ID kelompok tidak ditemukan.";
    return;
}

// Mengambil data kelompok
$kelompok = $db->get("kelompok_piket", [
    'id' => $id_kelompok
]);

if (empty($kelompok)) {
    echo "Kelompok tidak ditemukan.";
    return;
}

// Proses menyimpan anggota
if (isset($_POST['csimpan'])) {

    $id_santri = $_POST['id_santri'] ?? '';

    if (empty($id_santri)) {
        echo "<script>alert('Silakan pilih santri!');</script>";
    } else {

        // Cek apakah santri sudah masuk kelompok
        $cek = $db->get("anggota_kelompok", [
            'id_santri' => $id_santri
        ]);

        if (!empty($cek)) {

            echo "<script>
                alert('Santri sudah terdaftar dalam kelompok!');
            </script>";

        } else {

            $simpan = $db->insert("anggota_kelompok", [
                'id_santri' => $id_santri,
                'id_kelompok' => $id_kelompok
            ]);

            if ($simpan) {
                echo "<script>
                    alert('Anggota berhasil ditambahkan!');
                    window.location.href='./?page=edit&idx=$id_kelompok';
                </script>";
                exit;
            } else {
                echo "<script>
                    alert('Gagal menambahkan anggota!');
                </script>";
            }
        }
    }
}

// Mengambil seluruh data santri
$santri = $db->show("santri");
?>

<main class="app-main">

    <div class="app-content-header">
        <div class="container-fluid">
            <h1 class="fs-3">Tambah Anggota Kelompok</h1>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">

            <div class="row">
                <div class="col-md-8">

                    <div class="card">

                        <div class="card-header">
                            <h3 class="card-title">
                                Tambah Anggota Kelompok <?= htmlspecialchars($kelompok['hari']) ?>
                            </h3>
                        </div>

                        <div class="card-body">

                            <form method="post" action="">

                                <div class="mb-3">

                                    <label class="form-label">
                                        Nama Santri
                                    </label>

                                    <select name="id_santri"
                                            class="form-select"
                                            required>

                                        <option value="">
                                            -- Pilih Santri --
                                        </option>

                                        <?php if (!empty($santri)): ?>
                                            <?php foreach ($santri as $s): ?>

                                                <option value="<?= $s['id'] ?>">
                                                    <?= htmlspecialchars($s['nama']) ?>
                                                </option>

                                            <?php endforeach; ?>
                                        <?php endif; ?>

                                    </select>

                                </div>

                                <button type="submit"
                                        name="csimpan"
                                        class="btn btn-success">
                                    <i class="bi bi-save"></i>
                                    Simpan
                                </button>

                                <a href="./?page=edit&idx=<?= $id_kelompok ?>"
                                   class="btn btn-secondary">
                                    Kembali
                                </a>

                            </form>

                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>

</main>
