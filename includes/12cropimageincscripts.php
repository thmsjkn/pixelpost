<?php
require_once __DIR__ . '/deny_direct.php';
pp_deny_direct_file(__FILE__);
////////////////////////////////////////////////////////////////////////////////////////////////////
//////////////////////////                                                //////////////////////////
//////////////////////////                 1 2 CROP IMAGE                 //////////////////////////
//////////////////////////                                                //////////////////////////
//////////////////////////             (c) 2002 Roel Meurders             //////////////////////////
//////////////////////////         mail: scripts@roelmeurders.com         //////////////////////////
//////////////////////////                  version 0.2                   //////////////////////////
//////////////////////////                                                //////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////////////
///// CREDITS: Most Javascript is taken from DHTMLCentral.com and is made by Thomas Brattli. ///////
////////////////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////////////
///// Modified by:   Ramin Mehran @ March 2005
///// Modifications: Modified substantially to make it
/////				 compatible with Pixelpost (Pixelpost.org) and the original php
/////				 file has been broken into seperated parts.
/////
///// SVN file version:
///// $Id$
/////
////////////////////////////////////////////////////////////////////////////////////////////////////

// You do not need to access this if not logged in - securing it

pp_require_admin();

echo  '<script type="text/javascript" src="'.$javafile .'"></script>';

//require("pixelpost.php");
/* start up mysql */
pp_db_error();

// save new post when '12c' is selected as the croping tool

$cfgquery = pp_query("SELECT * FROM `".$pixelpost_db_prefix."config`");
$cfgrow   = pp_fetch_array($cfgquery,MYSQL_ASSOC);

if((isset($_GET['x']) AND $_GET['x'] == "save" || ($_GET['view'] == "images" && $_GET['id'] != "")) && $cfgrow['crop'] == '12c')
{
    $headline = clean($_POST['headline']);
    if($headline == "" AND isset($_GET['view']) AND $_GET['view'] != "images")
    {
        echo "<div id='cropdiv'></div><div id='myimg'></div>";
    }
}

// put these jscripts on the html section
echo "
<script type=\"text/javascript\">
<!-- BEGIN

function libinit(){
    obj=new lib_obj('cropdiv');
    obj.dragdrop();
    rimg = new lib_obj('myimg');
}
function cropCheck(crA,thumbfilename){
    if (
	   ((obj.x) <= rimg.cr + rimg.x)&&
	   ((obj.y) <= rimg.cb + rimg.y)&&
	   (obj.x >= rimg.x)&&
	   (obj.y >= rimg.y)&&
	   (obj.x + obj.cr <= rimg.cr + rimg.x)&&
	   (obj.y + obj.cb <= rimg.cb + rimg.y)
	   )
    {
        if (crA == 'def'){
            var form = document.createElement('form');
            form.method = 'post';
            form.action = 'index.php';
            form.acceptCharset = 'UTF-8';
            var fields = {
                x: '12cropthumb',
                sw: String(obj.x-rimg.x),
                sh: String(obj.y-rimg.y),
                dw: String(obj.cr),
                dh: String(obj.cb),
                filename: thumbfilename,
                pp_csrf: '".pp_h(pp_csrf_token())."'
            };
            for (var name in fields) {
                var input = document.createElement('input');
                input.type = 'hidden';
                input.name = name;
                input.value = fields[name];
                form.appendChild(input);
            }
            document.body.appendChild(form);
            form.submit();
        }
    } else {
        alert('".$txt['selectioninpicture']."');
    }
}
function stopZoom() {
    loop = false;
    clearTimeout(zoomtimer);
}
function cropZoom(dir){
    zoomtimer = null;
    loop = true;
    prop = ".$crh." / ".$crw.";

    direction = dir;
    if (loop == true) {
        if (direction == 'in') {
            if ((obj.cr > ".$crw/$imgProp.")&&(obj.cb > ".$crh/$imgProp.")){
                cW = obj.cr - 1;
                cH = parseInt(prop * cW);
                obj.clipTo(0,cW,cH,0,1);
            }
        }else{
            if ((obj.cr < (rimg.cr-2))&&(obj.cb < (rimg.cr-2))){
                cW = obj.cr + 1;
                cH = parseInt(prop * cW);
                obj.clipTo(0,cW,cH,0,1);
            }
        }
        zoomtimer = setTimeout('cropZoom(direction)', 10);
    }
}
onload = libinit;
// -->
</script>";

// necessary styles
$imgProp1 = $crw * $imgProp;
$imgProp2 = $crh * $imgProp;

$toecho = '
<style type="text/css">
    #cropdiv {position:absolute;width:'.$imgProp1.'px;height:'.$imgProp2.'px;z-index:2;background-image: url('.$spacer.'); }
    #myimg {position:absolute;border:1px}
</style>';

echo $toecho; // add necessary styles to the admin/index.php

?>