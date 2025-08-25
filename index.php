<?php

if ($_GET['module']=='ktm'){
	include "ktm/index.php";
}else if ($_GET['module']=='view_ktm'){
	include "ktm/view_ktm.php";
}else if ($_GET['module']=='view_krs'){
	include "krs/view_krs.php";
}else if ($_GET['module']=='view_khs'){
	include "khs/view_khs.php";
}
?>



