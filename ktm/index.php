<?php
ob_start();
header('Content-Type: image/jpeg');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
ob_clean(); // Bersihkan output buffer
flush(); 
// Include necessary files
include("koneksi-1.php");
require_once('vendor/autoload.php'); // Composer autoloader for mPDF

// Initialize mPDF object with options
$mpdf = new \Mpdf\Mpdf([
    'format' => 'Legal', // You can change the format or other options here
]);

$mpdf->AddPage();

// QR code generation (unchanged)
include "ktm/phpqrcode/qrlib.php"; 
$tempdir = "ktm/temp/"; // Folder for storing the QR code
if (!file_exists($tempdir)) mkdir($tempdir);

$codeContents = 'http://document.poltekindonusa.ac.id/ktm-'.$_GET['nim'].'.html'; 
QRcode::png($codeContents, $tempdir.md5($_GET['nim']).'.png', QR_ECLEVEL_H, 1, 1);
$QR = imagecreatefrompng($tempdir.md5($_GET['nim']).'.png');
$QR_width = imagesx($QR);
$QR_height = imagesy($QR);
imagepng($QR, $tempdir.'qrwithlogo.png');
$isiBarcode = $tempdir.'qrwithlogo.png';
$nim = $_GET['nim'];

// Ambil parameter dari URL dan filter
$nim_md5 = $_GET['nim'] ?? '';

// SQL Query
$query = "SELECT 
    m.nm_pd,
    m.tmpt_lahir,
    mp.nipd,
    a.nm_agama,
    CASE SUBSTR(mp.nipd, 1, 1)
        WHEN 'A' THEN 'Teknologi Otomotif'
        WHEN 'B' THEN 'Sistem Informasi'
        WHEN 'C' THEN 'Komunikasi Massa'
        WHEN 'D' THEN 'Perhotelan'
        WHEN 'E' THEN 'Farmasi'
        WHEN 'F' THEN 'Manajemen Informasi Kesehatan'
        WHEN 'G' THEN 'Teknologi Laboratorium Medis'
        WHEN 'H' THEN 'Bisnis Manajemen Ritel'
        ELSE '-'
    END AS nama_prodi,
    CASE m.jk
        WHEN 'P' THEN 'Perempuan'
        WHEN 'L' THEN 'Laki-laki'
        ELSE '-'
    END AS jenis_kelamin,
    DATE_FORMAT(m.tgl_lahir, '%d-%m-%Y') AS tgl_lahir,
    m.jln,
    m.rt,
    m.rw,
    m.nm_dsn,
    m.ds_kel,
    w.value,
    mp.id_jns_daftar
FROM 
    wsia_mahasiswa m
LEFT JOIN 
    wsia_mahasiswa_pt mp ON m.xid_pd = mp.id_pd
LEFT JOIN 
    wsia_agama a ON m.id_agama = a.id_agama
LEFT JOIN 
    siakad_wilayah w ON m.id_wil = w.id
WHERE 
    MD5(mp.nipd) = ?";

// Siapkan statement
$stmt = mysqli_prepare($connection, $query);

// Cek jika statement berhasil dibuat
// Binding parameter (hanya satu string)
mysqli_stmt_bind_param($stmt, "s", $nim_md5);
    
// Eksekusi query
mysqli_stmt_execute($stmt);
    
// Ambil hasil
$result = mysqli_stmt_get_result($stmt);
$count = mysqli_num_rows($result);
if ($count === 0) {
    die("Data tidak ditemukan.");
}
$data = mysqli_fetch_assoc($result);

// Format tempat lahir
$tp_lahir = ucwords(strtolower($data['tmpt_lahir']));


$alamat="";
if (($data['jln']!='') AND ($data['jln']!='-')){
	$alamat=$data['jln'];
}

if ($data['nm_dsn']!=''){
	$namadusun=strtolower($data['nm_dsn']);
	$namadusun=ucfirst($namadusun);
	if($alamat==''){
		$alamat.= $namadusun;
	}else{
		$alamat.=", ".$namadusun;
	}
	
}


if (($data['rt']!='') AND ($data['rt']!='0')) {
	if($alamat==''){
		$alamat.="RT ".$data['rt'];
	}else{
	    if ($data['nm_dsn']!=''){
	   	$alamat.=" RT ".$data['rt'];
	        
	    }else{
	   
		$alamat.=", RT ".$data['rt'];
	    }
	}
}

if (($data['rw']!='') AND ($data['rw']!='0')){
	if($alamat==''){
		$alamat.="RW ".$data['rw'];
	}else{
		if (($data['rt']!='') AND ($data['rt']!='0')) {
			$alamat.="/RW ".$data['rw'];
		}else{
			$alamat.=", RW ".$data['rw'];
		}
		
	}
}



if ($data['ds_kel']!=''){
	$namakelurahan=strtolower($data['ds_kel']);
	$namakelurahan=ucfirst($namakelurahan);
	if($alamat==''){
		$alamat.=$namakelurahan;
	}else{
		$alamat.=", ".$namakelurahan;
	}
}

if ($data['value']!=''){
	if($alamat==''){
		$alamat.=$data['value'];
	}else{
		$alamat.=", ".$data['value'];
	}

	
}

if (isset($data['kode_pos']) && $data['kode_pos']!=''){
	if($alamat==''){
		$alamat.=$data['kode_pos'];
	}else{
		$alamat.=", ".$data['kode_pos'];
	}
}


$alamat=str_replace(' - Indonesia','',$alamat);
$alamat=str_replace(' - Prov.',',',$alamat);
$alamat=str_replace(' - Kab.',', Kab',$alamat);
$alamat=str_replace(' - Kota.',', Kota',$alamat);
$alamat=str_replace(', -, tidak ada','-',$alamat);


$angkatan=substr($data['nipd'],1,2);

if ((substr($data['nipd'],0,1)=='F' || substr($data['nipd'],0,1)=='A' || substr($data['nipd'],0,1)=='B' || substr($data['nipd'],0,1)=='C' || substr($data['nipd'],0,1)=='G') && $data['id_jns_daftar'] == '1'){
	$durasikuliah=4;
}else if($data['id_jns_daftar'] == '2'){
    $durasikuliah=1;
}else{
	$durasikuliah=3;
}

$masaberlaku=$angkatan+$durasikuliah;
$KTMDepan="
<br>
<br>

<div width='100%' height='100%' style='float:left; padding-left:205px; border:solid 0px red;'>
	<div  style='border:1px solid black; width:318px; height:209px; float:left; background:url(ktm/img/ktm_depans.png); background-size:contain; margin-top:10px; margin-left:20px;' >
	<div width='25%' style='float:left;'>
		<img src='https://siakadv2.poltekindonusa.ac.id/mhs/foto/".MD5($data['nipd']).".jpg?v=".time()."' width='60px' height='78px' style='margin-top:83px; margin-left:10px; border:1px solid white;'>
	</div>
	
	
	<div width='75%' style='float:left;'>
	
		
	<br><br><br><br>
<table width='220px' border='0'  style='padding-top:3px; border-spacing:-1;z-index:-1;'>
	
	<tr><td width='63px' ><font color='white' style='font-size:9px; font-family:arial;'>NIM</td>
		<td  width='6px' ><font color='white' style='font-size:9px; font-family:arial;'>:</td>
		<td  width='100px' colspan='2'><font color='white' style='font-size:9px; font-family:arial;'>$data[nipd]</td>
	</tr>

	<tr><td ><font color='white' style='font-size:9px; font-family:arial;'>Nama</td>
		<td ><font color='white' style='font-size:9px; font-family:arial;'>:</td>
		<td colspan='2'><font color='white' style='font-size:9px; font-family:arial;'>".ucfirst($data['nm_pd'])."</td>
	</tr>
	
	<tr><td><font color='white' style='font-size:9px; font-family:arial;'>Program Studi</td>
		<td><font color='white' style='font-size:9px; font-family:arial;'>:</td>
		<td colspan='2'><font color='white' style='font-size:9px; font-family:arial;'>$data[nama_prodi]</td>
	</tr>
	
	
	<tr><td><font color='white' style='font-size:9px; font-family:arial;'>TTL</td>
		<td><font color='white' style='font-size:9px; font-family:arial;'>:</td>
		<td colspan='2'><font color='white' style='font-size:9px; font-family:arial;'>
		
		$tp_lahir, $data[tgl_lahir]</td>
	</tr>
	
	<tr><td><font color='white' style='font-size:9px; font-family:arial;'>Jenis Kelamin</td>
		<td><font color='white' style='font-size:9px; font-family:arial;'>:</td>
		<td width='105px'><font color='white' style='font-size:9px; font-family:arial;'>$data[jenis_kelamin]</td>
		<td rowspan='5'>
			<img src='$isiBarcode'  style='margin-top:0px; margin-left:0px; margin-right:0px; border:0px solid black;'></img>

		
		</td>
	</tr>
	
	<tr><td><font color='white' style='font-size:9px; font-family:arial;'>Agama</td>
		<td><font color='white' style='font-size:9px; font-family:arial;'>:</td>
		<td><font color='white' style='font-size:9px; font-family:arial;'>$data[nm_agama]</td>
		
	</tr>
	<tr><td style='vertical-align:top'><font color='white' style='font-size:9px; font-family:arial;'>Alamat</td>
		<td style='vertical-align:top'><font color='white' style='font-size:9px; font-family:arial;'>:</td>
		<td style='vertical-align:top'><font color='white' style='font-size:8px; font-family:arial;'>$alamat</td>
	</tr>
	
	<tr></td>
		<td></td>
		<td></td>
	</tr>
	
	<tr></td>
		<td style='vertical-align:top'></td>
		<td style='vertical-align:top'></td>
	</tr>
	
	<tr></td>
		<td style='vertical-align:top'></td>
		<td style='vertical-align:top'></td>
		<td style='vertical-align:top'></td>
	</tr>
</table>
	
	
	
	</div>
	</div>
	
	
	
	<div style='height:30px; width:100%;'></div>
	


	<div  style='margin-top: 50px; border:1px solid black; width:318px; height:209px; float:left; background:url(ktm/img/ktm_belakangs.png); background-size:contain; margin-top:10px; margin-left:20px;' >
	<div style='text-align:center;' text-align='center' width='100%'>
	<br>
	<br>
		
		<table width='100%' style='margin-left:30px; margin-right:40px; margin-top:15px;z-index:-1;' border='0'>
    		<tr>
		        <td>
		            <table width='100%' border='0' style='text-align:justify'>
		                <tr><td colspan='2' align='center'><font color='black' style='font-size:10px; font-family:arial;'><b>Ketentuan</b><br></td></tr>
		                <tr><td style='vertical-align:top'><font color='black' style='font-size:8px; font-family:arial;'>1</td><td><font color='black' style='font-size:8px; font-family:arial;'>Kartu ini berlaku bagi pemegang yang namanya tercantum di atas dan berlaku selama menjadi mahasiswa Politeknik Indonusa Surakarta</td></tr>
		                <tr><td style='vertical-align:top'><font color='black' style='font-size:8px; font-family:arial;'>2</td><td><font color='black' style='font-size:8px; font-family:arial;'>Kartu ini harus selalu dibawa selama mengikuti kegiatan pendidikan di Politeknik Indonusa Surakarta</td></tr>
		                <tr><td style='vertical-align:top'><font color='black' style='font-size:8px; font-family:arial;'>3</td><td><font color='black' style='font-size:8px; font-family:arial;'>
		                        Apabila menemukan kartu ini mohon dikembalikan pada alamat : <br>
		                        Politeknik Indonusa Surakarta. Jl. KH. Samanhudi No 31, Mangkuyudan, Surakarta
		                    </td>
		                </tr>
		                <tr><td></td><td><font color='black' style='font-size:8px; font-family:arial;'>Berlaku s/d : 31 Agustus 20$masaberlaku</td></tr>
            		        </td>
            		    </tr>
            		</table>
            	</td>
            </tr>
		</table>
	</div>
	</div>
	</div>
	
";	


$namaMahasiswa = ucfirst($data['nm_pd']);

if ($count == 1) {
    $mpdf->WriteHTML($KTMDepan);	
} else {
    $mpdf->WriteHTML("Tidak Ada Data!");
}

// Output the PDF file
$mpdf->Output('KTM-'.$namaMahasiswa.'.pdf', 'D'); // Forces download
// $mpdf->Output(); // If you want to display it in the browser
?>