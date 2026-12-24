<?php
require_once __DIR__ . '/../deny_direct.php';
pp_deny_direct_file(__FILE__);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<title>Exifer sample</title>
</head>
<body>
<?php

// SVN file version:
// $Id$

//This page just shows how you would use my library.  
//Look in exif.php for more information
//Enjoy.

include('exif.php');

$path="image.jpg";
$verbose = 0;

$result = read_exif_data_raw($path,$verbose);	
echo "<PRE>"; 
print_r($result); 
echo "</PRE>";
?>

</body></html>