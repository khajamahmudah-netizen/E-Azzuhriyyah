<?php

$id=$_GET['id_pengaduan'];


if(!empty($id)){
  $data=$db->get("pengaduan",[
    'id_pengaduan'=>$id
  ]); 
}



if($_POST['csimpan']){
  $tjudul=$_POST['tjudul'];
  $tisi=$_POST['tisi'];
  $waktu=date("Y-m-d H:i:s");
  $tfile=$_FILES['tfile'];
  $namafile=basename($tfile['name']);
  $ukuranfile=number_format($tfile['size']/1024);
  $tipefile=$tfile['type'];

  // echo "($namafile, $ukuranfile KB, $tipefile)";
  // if($tipefile!="image/jpg" && $tipefile!="image/jpeg" && $tipefile!="image/png"){
  //   $error="File yang diupload harus gambar!";
  // }

  // if($ukuranfile>500){
  //   $error="Ukuran terlalu besar, maksimal 500 KB";
  // }

  // if(empty($error)){
  //exit;

  if(empty($id)){
      $db->insert("pengaduan",[
      'judul'=>$tjudul,
      'keterangan'=>$tisi,
      'waktu'=>$waktu,
      'gambar'=>$namafile
    ]);
    }else{

      unlink("../assets/img2/$data[gambar]");

      $db->save("pengaduan",[
      'judul'=>$tjudul,
      'keterangan'=>$tisi,
      'waktu'=>$waktu,
      'gambar'=>$namafile
      ],['id_pengaduan'=>$id]);
    }
  
  if(!empty($namafile)){

   move_uploaded_file($tfile['tmp_name'], "../assets/img2/".$namafile);
  }

  echo"<script>window.location.assign('./?page=pengaduan&pesan=sukses');</script>";
  // }else{
  //   echo "<script>alert('$error');</script>";
  // }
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
                <h1 class="mb-0 fs-3">Ajukan Pengaduan </h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Mengajukan Pengaduan </li>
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
                    <h3 class="card-title">Masukan Saran dan Pesan </h3>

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
                  	<form action="#" method="post" enctype="multipart/form-data">
                  		<table>
                  			<tr><td>Judul Pengaduan</td>
                          <td>
                  			<input type="text" name="tjudul" class="form-control" required>
                  			</td>
                      </tr>
                  
                  			<tr><td>Isi Pengaduan</td>
                          <td>
                  			<textarea  name="tisi" class="form-control" required></textarea>
                  			</td>
                      </tr>
                      <tr><td>Lampirkan Bukti</td><td><input type="file" name="tfile" class="form-control"></td></tr>
                  			<tr><td>
                        <input type="submit" name="csimpan" class="btn btn-success" value="simpan">
                      </td></tr>

                  		</table>
                  		
                  	</form>
                  </div>
 
 echo "<script>
                alert('Gagal menghapus data atau data tidak ditemukan!');
                window.location.href = './?page=pengumuman';
              </script>";
                  <!-- /.card-body -->
                  <div class="card-footer">
                  Tunggu beberapa waktu untuk ditindak lanjuti </div>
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