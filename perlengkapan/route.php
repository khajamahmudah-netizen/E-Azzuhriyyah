<?php 

$p=$_GET['page'];

switch ($p){
	case 'pengumuman':
		require_once 'pengumuman.php';
		break;
	case 'isi-pengumuman':
		require_once 'isi-pengumuman.php';
		break;	
	case 'jadwal-piket':
		require_once 'piket.php';
		break;
	case 'cheklist-piket':
		require_once 'cheklist-piket.php';
		break;
	case 'pengaduan':
		require_once 'aduan-fasilitas.php';
		break;
	case 'selengkapnya':
		require_once 'isi-pengaduan.php';
		break;
	case 'kembali-pengaduan':
		require_once 'aduan-fasilitas.php';
		break;	
	case 'hapus-aduan':
		require_once 'hapus-aduan.php';
		break;	


	case 'dashboard':
		require_once 'dashboard.php';
		break;
		default:
		require_once 'dashboard.php';
		break;

 }
