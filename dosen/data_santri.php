<?php
require_once'../config.php';
$db=new Database();
$data=$db->show("santri,users");
$tcari=$_POST['tcari'];
?>

<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->

            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Data Santri</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Santri</li>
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
                    <h3 class="card-title">Data Santri Azzuhriyyah</h3>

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
                   <table><tr><td>
                    <a href="./?page=tambah-santri" class="btn btn-primary">Tambah</a></td>
                    <td>
                      <form method="post" action="#">
                        <input type="text" name="tcari" class="form-control" style="width: 200px;" placeholder="cari pengumuman" value="<?=$tcari?>"></td>
                        <td><input type="submit" name="ccari" value="Cari"></td>
                      </tr></form>
                    </table>

                    <table class="table table-striped table-hover">
                      <tr><th>NO</th><th>Nama Santri</th><th>Kamar</th><th>Opsi</th></tr>



<?php

if(!empty($tcari)){
  $data=$db->sql("select * from santri where nama like '%$tcari%'");
}else{
  $data=$db->sql("SELECT * FROM santri ORDER BY nama ASC");
}

$n=0;
foreach ($data as $d ) {
  $n++;

  if($d['gambar']!=""){
    $gambar="<a href='../assets/img2/$d[gambar]'target='blank'><img src='../assets/img2/$d[gambar]'width=100 height=100></a>";
  }else{
    $data=$db->show(" santri ");
  }


    echo"                     
     <tr><td>$n</td>
     <td>$d[nama]</td>
     <td>$d[kamar]</td>
     <td>
     <a href='?page=edit-santri&idx=" . $d['id'] . "' class='btn btn-warning'>Edit</a>
                <a href='?page=hapus-santri&idx=" . $d['id'] . "' class='btn btn-danger'>hapus</a>
     </td></tr>";
   }
   if(n==0){
   echo "<tr><td colspan=5 align=center>Tidak ada data sesuai kata kunci <b><font color='red'>$tcari</font></b></td></tr>";
}else{
  if(!empty($tcari)){
  echo "<tr><td colspan=5 align=center>Ditemukan $n data sesuai kata kunci <b><font color='green'>$tcari</font></b></td></tr>";
  }else{
    echo "<tr><td colspan=5 align=center>Ditampilkan $n data.</td></tr>";
  }
   }
   ?>

                    </table>
                  </div>
                  <!-- /.card-body -->
                 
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