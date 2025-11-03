<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index'); //Halaman utama ketika buka di web
$routes->get('/testdb', 'TestDb::index'); //Sebagai uji coba integrasi database ke sistem
$routes->get('/login', 'Login::index'); //Melakukan login sistem
$routes->post('/login/auth', 'Login::auth'); //Proses login sistem
$routes->get('/logout', 'Login::logout'); //Melakukan logout sistem
$routes->get('/registrasi', 'Registrasi::index'); //Melakukan registrasi untuk (pasien)
$routes->post('/registrasi/simpan', 'Registrasi::simpan'); //Proses simpan registasi (pasien)
$routes->get('/home', 'Home::index'); //Ketika berhasil login ke halaman home utama dengan notif login berhasil untuk pengguna (pasien)
$routes->get('/dashboard', 'Dashboard::index'); //Ketika berhasil login ke halaman dashboard admin (admin dan dokter)

/* Pengguna */
$routes->get('/pengguna', 'Pengguna::index'); //Melakukan setup data pengguna (pasien)
$routes->get('/pengguna/tambah', 'Pengguna::tambah');
$routes->post('/pengguna/simpan', 'Pengguna::simpan');
$routes->get('/pengguna/edit/(:num)', 'Pengguna::edit/$1');
$routes->post('/pengguna/update/(:num)', 'Pengguna::update/$1');
$routes->get('/pengguna/hapus/(:num)', 'Pengguna::hapus/$1');

/* Penyakit */
$routes->get('/penyakit', 'Penyakit::index'); //Melakukan setup data penyakit
$routes->get('/penyakit/tambah', 'Penyakit::tambah');
$routes->post('/penyakit/simpan', 'Penyakit::simpan');
$routes->get('/penyakit/edit/(:num)', 'Penyakit::edit/$1');
$routes->post('/penyakit/update/(:num)', 'Penyakit::update/$1');
$routes->get('/penyakit/hapus/(:num)', 'Penyakit::hapus/$1');

/* Gejala */
$routes->get('/gejala', 'Gejala::index'); //Melakukan setup data gejala
$routes->get('/gejala/tambah', 'Gejala::tambah');
$routes->post('/gejala/simpan', 'Gejala::simpan');
$routes->get('/gejala/edit/(:num)', 'Gejala::edit/$1');
$routes->post('/gejala/update/(:num)', 'Gejala::update/$1');
$routes->get('/gejala/hapus/(:num)', 'Gejala::hapus/$1');

/* Bobot CF */
$routes->get('/bobotcf', 'Bobotcf::index'); //Melakukan setup data gejala
$routes->get('/bobotcf/tambah', 'Bobotcf::tambah');
$routes->post('/bobotcf/simpan', 'Bobotcf::simpan');
$routes->get('/bobotcf/edit/(:num)', 'Bobotcf::edit/$1');
$routes->post('/bobotcf/update/(:num)', 'Bobotcf::update/$1');
$routes->get('/bobotcf/hapus/(:num)', 'Bobotcf::hapus/$1');

/* Rule Aturan */
$routes->get('/rule', 'Rule::index'); //Melakukan seting data rule (aturan)
$routes->get('/rule/tambah', 'Rule::tambah');
$routes->post('/rule/simpan', 'Rule::simpan');
$routes->get('/rule/edit/(:num)', 'Rule::edit/$1');
$routes->post('/rule/update/(:num)', 'Rule::update/$1');
$routes->get('/rule/hapus/(:num)', 'Rule::hapus/$1');

/* Detail Rule */
$routes->get('detailrule/pilihrule', 'DetailRule::pilihRule');
$routes->get('detailrule/index/(:num)', 'DetailRule::index/$1');
$routes->get('detailrule/tambah/(:num)', 'DetailRule::tambah/$1');
$routes->post('detailrule/simpan', 'DetailRule::simpan');
$routes->get('detailrule/edit/(:num)', 'DetailRule::edit/$1');
$routes->post('detailrule/update/(:num)', 'DetailRule::update/$1');
$routes->get('detailrule/hapus/(:num)', 'DetailRule::hapus/$1');

/* Konsultasi */
$routes->get('/konsultasi', 'Konsultasi::index'); //Melihat data konsultasi
$routes->post('/konsultasi/hapus/(:num)', 'Konsultasi::hapus/$1');

/* Detail Konsultasi */
$routes->get('detailkonsultasi', 'DetailKonsultasi::index');
$routes->get('detailkonsultasi/(:num)', 'DetailKonsultasi::index/$1'); // untuk melihat detail berdasarkan id_konsultasi
$routes->get('detailkonsultasi/hapus/(:num)', 'DetailKonsultasi::hapus/$1');

/* Melakukan Konsultasi Pasien*/
$routes->get('pasien/konsultasi', 'Pasien\Konsultasi::form'); 
$routes->get('pasien/konsultasi/form', 'Pasien\Konsultasi::form');
$routes->post('pasien/konsultasi/simpan', 'Pasien\Konsultasi::simpan');
$routes->get('pasien/konsultasi/hasil/(:num)', 'Pasien\Konsultasi::hasil/$1');

/* Download PDF untuk pasien */
$routes->get('hasilkonsultasi/pdf/(:num)', 'HasilKonsultasi::pdf/$1');