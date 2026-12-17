<?php 

$p=$_GET['page'];

switch ($p){
	case 'pengumuman':
		require_once 'pengumuman.php';
		break;

	case 'kelompok':
		require_once 'kelompok.php';
		break;

		case 'edit':
			require_once 'edit-anggota.php';
		 	break;

	case 'form-anggota':
			require_once 'form-anggota.php';
		 	break;
	case 'jadwal':
			require_once 'jadwal-piket.php';
		 	break;
	 	
	case 'tambah-jadwal':
			require_once 'form-jadwal.php';
		 	break;
		case 'pengaduan':
			require_once 'aduan-fasilitas.php';
		 	break;
	case 'ajukan-pengaduan':
			require_once 'form-aduan.php';
		 	break;
	case 'isi-pengumuman':
			require_once 'isi-pengumuman.php';
		 	break;
	/*case 'form-anggota':
    	require_once 'form-anggota.php';
    	break;
*/
		default:
		require_once 'dashboard.php';
		break;

 }
