<?php 

$p=$_GET['page'];

switch ($p){
	case 'dashboard':
		require_once 'dashboard.php';
		break;
	case 'pengumuman':
		require_once 'pengumuman.php';
		break;

	case 'tambah-pengumuman':
		require_once 'form-pengumuman.php';
		break;

		case 'edit':
			require_once 'edit.php';
		 	break;

		 case 'edit-santri':
			require_once 'edit-santri.php';
		 	break;

		case 'hapus':
			require_once 'hapus.php';
			 break;

		case 'hapus-santri':
			require_once 'hapus-santri.php';
			 break;

		case 'santri':
		require_once 'data_santri.php';
		break;

		case 'tambah-santri':
		require_once 'form-santri.php';
		break;

		case 'jadwal-piket':
		require_once 'jadwal-piket.php';
		break;

		case 'aduan':
		require_once 'aduan-fasilitas.php';
		break;

		case 'selengkapnya':
		require_once 'isi-pengaduan.php';
		break;


		default:
		require_once 'dashboard.php';
		break;

 }
