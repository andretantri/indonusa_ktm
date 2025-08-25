<?php ob_start();


include("koneksi-1.php");
include("mpdf/mpdf.php");
//========================================================================
include "ktm/phpqrcode/qrlib.php"; 
$tempdir = "ktm/temp/"; //Nama folder tempat menyimpan file qrcode
if (!file_exists($tempdir)) //Buat folder bername temp
mkdir($tempdir);
$codeContents = 'http://document.poltekindonusa.ac.id/view_ktm-'.$_GET['nim'].'.html';  
QRcode::png($codeContents, $tempdir.$_GET['nim'].'.png', QR_ECLEVEL_H, 1.5,1);
$QR = imagecreatefrompng($tempdir.$_GET['nim'].'.png');
$QR_width = imagesx($QR);
$QR_height = imagesy($QR);
imagepng($QR,$tempdir.$_GET['nim'].'.png');
$isiBarcode=$tempdir.$_GET['nim'].'.png';
 
 
//========================================================================

$sql=mysqli_query($connection,"SELECT wsia_mahasiswa.nm_pd, wsia_mahasiswa.tmpt_lahir,wsia_mahasiswa_pt.nipd, wsia_agama.nm_agama,(
		IF(substr(wsia_mahasiswa_pt.nipd,1,1)='A','Mesin Otomotif',
		IF(substr(wsia_mahasiswa_pt.nipd,1,1)='B','Manajemen Informatika',
		IF(substr(wsia_mahasiswa_pt.nipd,1,1)='C','Komunikasi Massa',
		IF(substr(wsia_mahasiswa_pt.nipd,1,1)='D','Perhotelan',
		IF(substr(wsia_mahasiswa_pt.nipd,1,1)='E','Farmasi',
		IF(substr(wsia_mahasiswa_pt.nipd,1,1)='F','Manajemen Informasi Kesehatan',
		'-'))))))) AS nama_prodi,
		IF(wsia_mahasiswa.jk='P','Perempuan',IF(wsia_mahasiswa.jk='L','Laki-laki','-')) AS jenis_kelamin,
		
		DATE_FORMAT(wsia_mahasiswa.tgl_lahir,'%d-%m-%Y') AS tgl_lahir,
		wsia_mahasiswa.jln, wsia_mahasiswa.rt, wsia_mahasiswa.rw, wsia_mahasiswa.nm_dsn, wsia_mahasiswa.ds_kel,
		siakad_wilayah.value
		FROM wsia_mahasiswa 
		LEFT JOIN wsia_mahasiswa_pt ON wsia_mahasiswa.xid_pd=wsia_mahasiswa_pt.id_pd 
		LEFT JOIN wsia_agama ON wsia_mahasiswa.id_agama=wsia_agama.id_agama
		LEFT JOIN siakad_wilayah ON wsia_mahasiswa.id_wil=siakad_wilayah.id
		WHERE wsia_mahasiswa_pt.nipd='".$_GET['nim']."'
		");
$data=mysqli_fetch_array($sql);
$tp_lahir=strtolower($data['tmpt_lahir']);
$tp_lahir=ucwords($tp_lahir);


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

if ($data['kode_pos']!=''){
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

if (substr($data['nipd'],0,1)=='F'){
	$durasikuliah=4;
}else{
	$durasikuliah=3;
}

$masaberlaku=$angkatan+$durasikuliah;




$KTMDepan="
<br>
<br>
<center>
<table>
	<tr><td>
	<table style='border:1px solid black; width:324px; height:209px; float:left; background:url(ktm/img/ktmdepan.jpg); background-size:contain; margin-top:10px; margin-left:0px;'>
	<tr>
	<td width='25%' style='float:left;'>
		<img src='https://siakadv2.poltekindonusa.ac.id/mhs/foto/".MD5($data['nipd']).".jpg' width='60px' height='78px' style='margin-top:83px; margin-left:10px; border:1px solid white;'>
	</td>
	
	
	<td width='75%' style='float:left;'>
	
<table width='251px' border='0'  style='padding-top:9px; padding-left:5px; border-spacing:-1; cellpadding:1px;' cellspacing='0px'>
	
	<tr><td width='58px' ><font color='black' style='font-size:9px; font-family:arial;'>NIM</td>
		<td  width='4px' ><font color='black' style='font-size:9px; font-family:arial;'>:</td>
		<td  width='100px' colspan='2'><font color='black' style='font-size:9px; font-family:arial;'>$data[nipd]</td>
	</tr>

	<tr><td ><font color='black' style='font-size:9px; font-family:arial;'>Nama</td>
		<td ><font color='black' style='font-size:9px; font-family:arial;'>:</td>
		<td colspan='2'><font color='black' style='font-size:9px; font-family:arial;'>".ucfirst($data['nm_pd'])."</td>
	</tr>
	
	<tr><td><font color='black' style='font-size:9px; font-family:arial;'>Program Studi</td>
		<td><font color='black' style='font-size:9px; font-family:arial;'>:</td>
		<td colspan='2'><font color='black' style='font-size:9px; font-family:arial;'>$data[nama_prodi]</td>
	</tr>
	
	
	<tr><td><font color='black' style='font-size:9px; font-family:arial;'>TTL</td>
		<td><font color='black' style='font-size:9px; font-family:arial;'>:</td>
		<td <td colspan='2'><font color='black' style='font-size:9px; font-family:arial;'>
		$tp_lahir, $data[tgl_lahir]</td>
	</tr>
	
	<tr><td><font color='black' style='font-size:9px; font-family:arial;'>Jenis Kelamin</td>
		<td><font color='black' style='font-size:9px; font-family:arial;'>:</td>
		<td width=''><font color='black' style='font-size:9px; font-family:arial;'>$data[jenis_kelamin]</td>
		<td rowspan='5'>
			<img src='$isiBarcode'  style='margin-top:0px; margin-left:0px; margin-right:0px; border:1px solid white;'></img>

		
		</td>
	</tr>
	
	<tr><td><font color='black' style='font-size:9px; font-family:arial;'>Agama</td>
		<td><font color='black' style='font-size:9px; font-family:arial;'>:</td>
		<td><font color='black' style='font-size:9px; font-family:arial;'>$data[nm_agama]</td>
		
	</tr>
	<tr><td style='vertical-align:top'><font color='black' style='font-size:9px; font-family:arial;'>Alamat</td>
		<td style='vertical-align:top'><font color='black' style='font-size:9px; font-family:arial;'>:</td>
		<td style='vertical-align:top'><font color='black' style='font-size:8px; font-family:arial;'>$alamat</td>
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
	</td></tr></table>
	
	
	
	
	</td></tr>
	
	<tr>
	<td>
			<div width='100%' height='100%' style='width:100%; float:left; padding-top:15px; border:solid 0px red;' text-align='center'>
	
	
	
	

	<div  style='margin-top: 50px; border:1px solid black; width:324px; height:209px; float:left; background:url(ktm/img/ktmbelakang.jpg); background-size:contain; margin-top:10px; margin-left:0px;' >
	<div style='text-align:center;' text-align='center' width='100%'>
	<br>
	<br>
		
		<table width='100%' border='0'>
		<tr><td style='text-align:center;' text-align='center'>
		<table width='90%' border='0'>
		<tr><td colspan='2'><font color='black' style='font-size:9px; font-family:arial;'><b>Ketentuan</b></td></tr>
		<tr><td style='vertical-align:top'><font color='black' style='font-size:9px; font-family:arial;'>1</td><td><font color='black' style='font-size:9px; font-family:arial;'>Kartu ini berlaku bagi pemegang yang namanya tercantum di atas dan berlaku selama menjadi mahasiswa Politeknik Indonusa Surakarta</td></tr>
		<tr><td style='vertical-align:top'><font color='black' style='font-size:9px; font-family:arial;'>2</td><td><font color='black' style='font-size:9px; font-family:arial;'>Kartu ini harus selalu dibawa selama mengikuti kegiatan pendidikan di Politeknik Indonusa Surakarta</td></tr>
		<tr><td style='vertical-align:top'><font color='black' style='font-size:9px; font-family:arial;'>3</td><td><font color='black' style='font-size:9px; font-family:arial;'>
		Apabila menemukan kartu ini mohon dikembalikan pada alamat : <br>
		Politeknik Indonusa Surakarta. Jl. KH. Samanhudi No 31, Mangkuyudan, Surakarta

		</td></tr>
		<tr><td></td><td><font color='black' style='font-size:9px; font-family:arial;'></td></tr>
		<tr><td></td><td><font color='black' style='font-size:9px; font-family:arial;'>Berlaku s/d : 31 Agustus 20$masaberlaku</td></tr>
		</td></tr>
		</table>
		</td></tr>
		</table>
	</div>
	</div>

	
	</td>
	
	</tr>
</table>
</center>


	</div>
";	

//<img src='$isiBarcode'  style='margin-top:0px; margin-left:0px; margin-right:0px; border:1px solid white;'></img>
echo $KTMDepan;

?>