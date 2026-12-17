<?php

$id=$_GET['id'];


if(!empty($id)){
  $data=$db->get("santri",[
    'id'=>$id
  ]); 
}



if(isset($_POST['csimpan'])){

  $tnama=$_POST['tnama'];
  $tkamar=$_POST['tkamar'];
  $tuser=$_POST['tuser'];
  $tpass=md5($_POST['tpass']);
  $trole=$_POST['trole']??'';
  /*$waktu=date("Y-m-d H:i:s");
  $tfile=$_FILES['tfile'];
  $namafile=basename($tfile['name']);
  $ukuranfile=number_format($tfile['size']/1024);
  $tipefile=$tfile['type'];*/

  // echo "($namafile, $ukuranfile KB, $tipefile)";
  // if($tipefile!="image/jpg" && $tipefile!="image/jpeg" && $tipefile!="image/png"){
  //   $error="File yang diupload harus gambar!";
  // }

  // if($ukuranfile>500){
  //   $error="Ukuran terlalu besar, maksimal 500 KB";
  // }

  // if(empty($error)){
  //exit;

 // if(empty($id)){
     $db->insert("users",[
      'user'=>$tuser,
      'pass'=> $tpass,
      'role'=>$trole,
      
    ]);
//    }else{

     // unlink("../assets/img2/$data[gambar]");

      $akun= $db->get("users",[
      'user'=>$tuser,
     /* 'pass'=>$tpass,
      'role'=>$trole,*/
      //'kamar'=>$tkamar
      /*'waktu'=>$waktu,
      'gambar'=>$namafile*/
      ]);
      $db->insert("santri", [
        'id_user' => $akun['id'],
        'nama' => $tnama,
        'kamar' => $tkamar
    ]);
    
  
  /*if(!empty($namafile)){

   move_uploaded_file($tfile['tmp_name'], "../assets/img2/".$namafile);
  }
*/
  echo"<script>window.location.assign('./?page=santri&pesan=sukses');</script>";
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
                <h1 class="mb-0 fs-3">Tambah Santri</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Tambah Santri</li>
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
                  	<form action="#" method="post" enctype="multipart/form-data">
                  		<table>
                  			<tr><td>Nama Santri</td>
                          <td>
                  			<input type="text" name="tnama" class="form-control" required>
                  			</td>
                      </tr>
                  
                  			<tr><td>Kamar</td>
                          <td>
                  			<textarea  name="tkamar" class="form-control" required></textarea>
                  			</td>
                      </tr>

                      <tr><td>Username</td>
                          <td>
                        <input  name="tuser" class="form-control" required>
                        </td>
                      </tr>

                      <tr><td>Password</td>
                          <td>
                        <input  name="tpass" class="form-control" required>
                        </td>
                      </tr>

                      <tr><td>Role</td>
                      <td>
                        <select name="trole" class="form-control" required>
                          <option value="">-pilih role-</option>
                          <option value="kebersihan">Kebersihan</option>
                          <option value="dosen"> Ustadz </option>
                          <option value="mahasiswa">Santri</option>
                          <option value="perlengkapan">Perkap</option>
                        </select></td></tr>

                      
                  			<tr><td>
                        <input type="submit" name="csimpan" class="btn btn-success" value="simpan">
                      </td></tr>

                  		</table>
                  		
                  	</form>
                  </div>
                  <!-- /.card-body -->
                  <div class="card-footer">The footer of the card</div>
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