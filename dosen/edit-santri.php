<?php
require_once '../config.php';
$db=new Database();


// Ambil parameter idx dari URL dengan aman
$idx = $_GET['idx'];

$vnama = '';
$vkamar = '';
$vuser = '';
$vpass = '';
$vrole = '';

if(isset($_POST['csimpan'])){
  $tnama=$_POST['tnama'];
  $tkamar=$_POST['tkamar'];
  $tuser=$_POST['tuser'];
  $tpass=$_POST['tpass'];
   $trole=$_POST['trole'];

  $update = $db->save(
    'santri',
    [
      'nama'=> $tnama,
      'kamar'=>$tkamar
    ],
    [
      'id'=>$idx 
    ]
  );
  $update = $db->save(
    'users',
    [
      'user'=> $tuser,
      'pass'=>$tpass,
      'role'=>$trole
    ],
    [
      'id'=>$idx 
    ]
  );
if ($update == 1) {
        echo "<script>
                alert('Data berhasil diperbarui!');
                window.location.href = './?page=santri';
              </script>";
        exit();
    } else {
        echo "<script>
                alert('Gagal memperbarui data!');
              </script>";
    }
}

if (!empty($idx)) {
    // Inisialisasi database (sesuaikan dengan cara pemanggilan di config.php Anda)
    $db = new Database();
    
    // Asumsi class Database Anda memiliki method untuk mengambil data berdasarkan ID/where
    // Atau jika menggunakan PDO langsung dari $db, sesuaikan kodenya di bawah:
    $d = $db->get("santri", ['id' => $idx]);


    if ($d) {
        $vnama = $d['nama'] ;
        $vkamar = $d['kamar'];
       
       $akun= $db->get("users",['id'=>$d['id_user']]);

       if($akun){
         $vuser = $akun['user'];
        $vpass = $akun['pass'];
        $vrole=$akun['role'];
       }
    } else {
        echo "Data tidak ditemukan.";
    }
} else {
    echo "ID pengumuman tidak valid.";
}
?>
 <main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Edit </h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Edit </li>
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
                    <h3 class="card-title">Masukan Data Santri</h3>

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
                    <form action="#" method="post">
                        <table>
                            <tr><td>Nama</td>
                          <td>
                            <input type="text" name="tnama" class="form-control" value="<?php echo $vnama; ?>" required>
                            </td>
                      </tr>
                  
                            <tr><td>Kamar</td>
                          <td>
                            <textarea name="tkamar" class="form-control" required><?php echo $vkamar; ?></textarea>
                            </td>
                      </tr>
                       <tr><td>Username</td>
                          <td>
                            <input type="Username" name="tuser" class="form-control" value="<?php echo $vuser; ?>" required>
                            </td>
                      </tr>
                       <tr><td>Password</td>
                          <td>
                            <input type="Password"name="tpass" class="form-control" value="<?php echo $vpass; ?>" required>
                            </td>
                      </tr>
                           
                    <tr><td>Role</td>
                      <td>
                        <select name="trole" class="form-control"  required>
                          <option value="<?php echo $vrole;?>">-pilih role-</option>
                          <option value="kebersihan">Kebersihan</option>
                          <option value="dosen"> Dosen </option>
                          <option value="mahasiswa">Santri</option>
                        </select></td></tr>

                      
                            <tr><td>
                        <input type="submit" name="csimpan" class="btn btn-success" value="simpan">
                      </td></tr>
                        </table>
                        
                    </form>
                  </div>
                  <!-- /.card-body -->
                  
                  <!-- /.card-footer -->
                </div>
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
