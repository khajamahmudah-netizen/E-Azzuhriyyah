
<?php
session_start();
require_once '../config.php';

$db = new Database();

if (isset($_POST['id']) && isset($_SESSION['id_user'])) {

    $id = intval($_POST['id']);
    $id_user = $_SESSION['id_user'];

    // Cari data santri
    $santri = $db->get("santri", [
        'id_user' => $id_user
    ]);

    if ($santri) {

        // Cari anggota kelompok
        $anggota = $db->get("anggota_kelompok", [
            'id_santri' => $santri['id']
        ]);

        if ($anggota) {

            // Pastikan jadwal milik santri yang login
            $jadwal = $db->get("checklist_piket", [
                'id' => $id,
                'id_anggota' => $anggota['id']
            ]);

            if ($jadwal && $jadwal['status'] == 0) {

                // Ubah status menjadi selesai
                $hasil = $db->save("checklist_piket", [
                    'status' => 1
                ], [
                    'id' => $id,
                    'id_anggota' => $anggota['id']
                ]);

            }
        }
    }
}

header("Location: ./?page=jadwal-piket");
exit;
?>
