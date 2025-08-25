<?php ob_start();


include("koneksi-1.php");
//========================================================================
include "ktm/phpqrcode/qrlib.php"; 
$tempdir = "ktm/temp/"; //Nama folder tempat menyimpan file qrcode
if (!file_exists($tempdir)) mkdir($tempdir);

$codeContents = 'http://document.poltekindonusa.ac.id/ktm-'.$_GET['nim'].'.html'; 
QRcode::png($codeContents, $tempdir.md5($_GET['nim']).'.png', QR_ECLEVEL_H, 1, 1);
$QR = imagecreatefrompng($tempdir.md5($_GET['nim']).'.png');
$QR_width = imagesx($QR);
$QR_height = imagesy($QR);
imagepng($QR, $tempdir.md5($_GET['nim']).'.png');
$isiBarcode = $tempdir.md5($_GET['nim']).'.png';
$nim = $_GET['nim'];
 
 
//========================================================================

$sql=mysqli_query($connection,"SELECT 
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
    MD5(mp.nipd) = '".$_GET['nim']."'
		 LIMIT 1");
		
$count = mysqli_num_rows($sql);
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

$alamat .= $data['kode_pos'] ?? '';

$alamat=str_replace(' - Indonesia','',$alamat);
$alamat=str_replace(' - Prov.',',',$alamat);
$alamat=str_replace(' - Kab.',', Kab',$alamat);
$alamat=str_replace(' - Kota.',', Kota',$alamat);
$alamat=str_replace(', -, tidak ada','-',$alamat);

// $alamat = substr($alamat, 0, 25);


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
<center>
<table>
	<tr><td>
	<div  style='border:1px solid black; width:318px; height:209px; float:left; background:url(../ktm/img/ktm_depans.png); background-size:contain; margin-top:10px; margin-left:0px; z-index:-1;' >
	<div width='15%' style='float:left;margin-left:5px;margin-right:0px'>
		<img src='https://siakadv2.poltekindonusa.ac.id/mhs/foto/".MD5($data['nipd']).".jpg?v=".time()."' width='60px' height='78px' style='margin-top:80px; margin-left:10px; border:3px solid white;'>
	</div>
	
	
	<div width='85%' style='float:left;margin-left:10px'>
	
<table width='100%' border='0'  style='padding-top:75px; padding-left:0px; border-spacing:-1; cellpadding:1px;' cellspacing='0px'>
	
	<tr>
	    <td width='58px' ><font color='white' style='font-size:8px; font-family:arial;'>NIM</td>
		<td  width='4px' ><font color='white' style='font-size:8px; font-family:arial;'>:</td>
		<td  width='100px' colspan='2'><font color='white' style='font-size:8px; font-family:arial;'>$data[nipd]</td>
	</tr>

	<tr><td ><font color='white' style='font-size:8px; font-family:arial;'>Nama</td>
		<td ><font color='white' style='font-size:8px; font-family:arial;'>:</td>
		<td colspan='2'><font color='white' style='font-size:8px; font-family:arial;'>".ucfirst($data['nm_pd'] ?? '')."</td>
	</tr>
	
	<tr><td><font color='white' style='font-size:8px; font-family:arial;'>Program Studi</td>
		<td><font color='white' style='font-size:8px; font-family:arial;'>:</td>
		<td colspan='2'><font color='white' style='font-size:8px; font-family:arial;'>$data[nama_prodi]</td>
	</tr>
	
	
	<tr><td><font color='white' style='font-size:8px; font-family:arial;'>TTL</td>
		<td><font color='white' style='font-size:8px; font-family:arial;'>:</td>
		<td colspan='2'><font color='white' style='font-size:8px; font-family:arial;'>
		$tp_lahir, $data[tgl_lahir]</td>
	</tr>
	
	<tr><td><font color='white' style='font-size:8px; font-family:arial;'>Jenis Kelamin</td>
		<td><font color='white' style='font-size:8px; font-family:arial;'>:</td>
		<td colspan='2'><font color='white' style='font-size:8px; font-family:arial;'>$data[jenis_kelamin]</td>
	</tr>
	<tr><td><font color='white' style='font-size:9px; font-family:arial;'>Agama</td>
		<td><font color='white' style='font-size:9px; font-family:arial;'>:</td>
		<td><font color='white' style='font-size:9px; font-family:arial;'>$data[nm_agama]</td>
		<td rowspan='5'>
			<img src='$isiBarcode' style=' height:40px;margin-top:0px; margin-left:0px; margin-right:0px; border:1px solid white;'></img>
		</td>
	</tr>
	<tr><td style='vertical-align:top'><font color='white' style='font-size:8px; font-family:arial;'>Alamat</td>
		<td style='vertical-align:top'><font color='white' style='font-size:8px; font-family:arial;'>:</td>
		<td style='vertical-align:top;max-width:100px; word-wrap: break-word;' rowspan='3'><font color='white' style='font-size:8px; font-family:arial;'>$alamat</td>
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
	
	
	
	</td></tr>
	
	<tr>
	<td>
			<div width='100%' height='100%' style='width:100%; float:left; padding-top:15px; border:solid 0px red;' text-align='center'>
	
	
	
	

	<div  style='margin-top: 50px; border:1px solid black; width:318px; height:209px; float:left; background:url(ktm/img/ktm_belakangs.png); background-size:contain; margin-top:10px; margin-left:0px;' >
	<div style='text-align:center;' text-align='center' width='100%'>
	<br>
	<br>
		<table width='100%' style='margin-left:30px; margin-right:40px; margin-top:20px' border='0'>
		    <tr>
		        <td style='text-align:center;' text-align='center'>
		            <table width='80%' border='0' style='text-align:justify'>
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

	
	</td>
	
	</tr>
</table>
</center>


	</div>
";	

//<img src='$isiBarcode'  style='margin-top:0px; margin-left:0px; margin-right:0px; border:1px solid white;'></img>
if($count == 1){
    echo $KTMDepan;
}else{
    echo "Tidak Ada Data!";
}

?>