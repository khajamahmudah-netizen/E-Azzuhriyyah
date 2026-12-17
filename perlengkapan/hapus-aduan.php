<?php

$id = $_GET['idx'];

if (!empty($id)) {

    $data = $db->get("pengaduan", [
        "id_pengaduan" => $id
    ]);

    if ($data && $data['gambar'] != "") {
        unlink("../assets/img2/" . $data['gambar']);
    }

    $db->del("pengaduan", [
        'id_pengaduan' => $id
    ]);

    echo "<script>
        window.location.assign('./?page=pengaduan');
    </script>";
}
?>