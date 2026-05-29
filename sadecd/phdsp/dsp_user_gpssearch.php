<?php

require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLROM1010.php"); //HTL_ROUMU_KHN
require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_RESERV_KHN
require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLROM1030.php"); //HTL_SVSTIME_KHN
require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLROM1040.php"); //HTL_SVSTYPE_KHN
require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLROM1050.php"); //HTL_USER_KHN

//$Yoyakuymd = $yymd;

//$Roumu_khn_ID = $hki;

//$hankeikm = 5;  //5km
$hankeikm = 500;  //500km

if (strlen($yymd)>0 ){
}else{
    $yymd= date("Ymd", strtotime("+0 day"  ));
}

$daystrparam=$yymd;
$daystrnowfull= date("Y/m/d", strtotime("$yymd"  ));

//echo $lat;
//echo $lon;
//echo $yymd;

$selecttype = "roumu_khn_id,roumuname,roumunamekana,roumujtelno,roumuhtelno,roumuemail,roumuzip,roumuadr1,roumuadr2,roumuadr3,roumugrp,roumuarea,roumupict,roumucmnt,roumulat,roumulon,center_khn_id";
$selecttype .= ",";
$selecttype .= "  (";
$selecttype .= "    6371 * acos( "; //-- kmの場合は6371、mileの場合は3959
$selecttype .= "      cos(radians(".$lat."))";
$selecttype .= "      * cos(radians(roumulat))";
$selecttype .= "      * cos(radians(roumulon) - radians(".$lon."))";
$selecttype .= "      + sin(radians(".$lat."))";
$selecttype .= "      * sin(radians(roumulat))";
$selecttype .= "    )";
$selecttype .= "  ) AS distance";

//$PistrKENSAK = "distance <= 5"; //-- 半径?km以内
//$roumugpskensak = "distance <= $hankeikm"; //-- 半径?km以内
$PistrORDERBY = "distance";

$sorttype = 2; //距離が近い順

//echo $roumukensak;

//$roumugpskensak = "htl_roumu_khn.sts='10'";
//$roumugpskensak .= " and htl_roumu_khn.center_khn_id='$center_khn_id'";

$roumugpskensak = "  htl_roumu_khn.center_khn_id='$center_khn_id'";

/*
SELECT
  id, name, latitude, longitude,
  (
    6371 * acos( -- kmの場合は6371、mileの場合は3959
      cos(radians(35.6804067))
      * cos(radians(latitude))
      * cos(radians(longitude) - radians(139.7550152))
      + sin(radians(35.6804067))
      * sin(radians(latitude))
    )
  ) AS distance
FROM
  spots
HAVING
  distance <= 3 -- 半径3km以内
ORDER BY
  distance -- 近い順(ASC)
LIMIT 10 -- 最大10件
;*/

require("$PCMOJPATH/phdsp/chk_roumulist.php");
require("$PCMOJPATH/phdsp/chk_roumudtl.php");

$calref = 'sc=dsp_user_gpssearch&lat='.urlencode($lat).'&lon='.urlencode($lon).'&acc='.urlencode($acc);

require("$PCMOJPATH/phdsp/dsp_headgps.php");

	//ここで、勤怠  のサービス IDをチェックする
	//$PistrSVSTIME_KHN_ID=$Svstime_khn_ID;
	//SQL_CHK_ROM1030_SVSTIME_KHN_ID($PiobjRDB_Database);
	$PistrKENSAK = "sts = '10' ";
	$PistrKENSAK .= "and roumu_khn_id = '".$hki."'";
	SQL_CHK_ROM1030_ALLKENSAK($PiobjRDB_Database);
	$sthtime = $sth;
        $svstime_option ='';
        while( $row = mysql_fetch_array( $sthtime) ){
            $svstime_option .= '<option value="' . $row[svstime_khn_id] . '">' . $row[svstimename] . '</option>';
        }


	//ここで、勤怠  のサービス IDをチェックする
	//$PistrSVSTIME_KHN_ID=$Svstime_khn_ID;
	//SQL_CHK_ROM1030_SVSTIME_KHN_ID($PiobjRDB_Database);
	$PistrKENSAK = "sts = '10' ";
	$PistrKENSAK .= "and roumu_khn_id = '".$hki."'";
	SQL_CHK_ROM1040_ALLKENSAK($PiobjRDB_Database);
	$sthtype = $sth;



//メールアドレスがない場合は、新規に追加へ誘導します 


//ユーザーIDを記憶取得します
//セッションに記憶します



?>

<div id="map"></div>


        <form role="form" action="m.php" method=POST name=Form>
        <input type="hidden" name=AC value="" >
        <input type="hidden" name=SC value="dsp_user_gpssearch" >

        <input type="hidden" name=hki value="<?PHP echo $hki ?>" >
        <input type="hidden" name=yymd value="<?PHP echo $yymd ?>" >
        <input type="hidden" name=svstype value="<?PHP echo $svstype ?>" >
        <input type="hidden" name=svstime value="<?PHP echo $svstime ?>" >

    <!-- ROUMU-LIST -->
    <section>
    	<article>

            <div id="container">
                
                <div id="keyword_box"><p class="cntr" style="color:#333; margin-top:10px; font-size:1.5rem">GPS検索</p></div>
                <!--<div id="keyword_box"><p class="cntr"><?php echo $hankeikm ;?>km 圏内で該当した勤怠を表示しています</p></div>-->
                <!--div id="keyword_box"><p class="cntr" style="color:#333">[ <!--?php echo ">>(".$lat.",".$lon.")"; ?> ]<!--/p></div-->



            </div>
        </article>
    </section>

    <!-- ROUMU-LIST -->
    <?php
$gpsmapjavascript="";
$fastlat="";
$fastlon="";
    while( $row = mysql_fetch_array( $sth_roumulist) ){
        print'
    <section>
    	<article>
        	<div id="container_full">
				
				<div id="roumu_imgbox_full" style="background-image:url(upimg/' . $row[center_khn_id] .'/'. $row[roumu_khn_id] .'/'. $row[roumupict] . '); background-size:cover; background-position:center">
				<a href="m.php?sc=dsp_user_roumudtl&hki=' . $row[roumu_khn_id]  . '&yymd=' . $yymd . '" >
					<div id="blanc_box"></div>
					<div id="on_name">
					<p><strong>' . $row[roumuname] . '[' . $row[roumuarea] . ']</strong></p>
					<p align="right">距離 : ' . round($row[distance],1) . 'km　空室状況：'.$htl_akim["$row[roumu_khn_id]"].'</p>
					</div>
				</a>
				</div>
				
            </div>
        </article>
    </section>
	'
    ;
        $Vhki=$row['roumu_khn_id'] ;
        $roumuname[$Vhki]=$row['roumuname'] .'[' . $row[roumuarea] . ']';
        $roumuadr[$Vhki]='〒' . $row[roumuzip] . ' ' . $row[roumuadr1]  ;
        $roumutelno[$Vhki]='TEL : ' . $row[roumujtelno] ;
        $roumulat[$Vhki]=$row[roumulat] ;
        $roumulon[$Vhki]=$row[roumulon] ;
//        $htlname= preg_replace('@\p{Cc}@u', '', $row[roumuname]);
//        $htlname= preg_replace('@\p{Cc}@u', '', $row[roumuname]);
       // $htlname= $row[roumuname];

//        $htlname = trim(preg_replace('/[\x00-\x1f\x7f]/', '', $row[roumuname]));
        $htlname = trim($row[roumuname]);
        $htlname=str_replace("'","’",$htlname);


        $htladr='〒' . $row[roumuzip] . ' ' . $row[roumuadr1]. $row[roumuadr2]. $row[roumuadr3]  ;
        $htladr=str_replace("'","’",$htladr);
        if ($fastlat==""){
            $fastlat=$roumulat[$Vhki];
            $fastlon=$roumulon[$Vhki];
        }
//   $gpsmapjavascript .= " addMak('".$row['roumuname']."','".$row[roumuzip]."','R','".$roumulat[$Vhki]."','".$roumulon[$Vhki]."');";
//   $gpsmapjavascript .= " addMak('".$roumuname[$Vhki]."','".$roumuadr[$Vhki]."','R','".$roumulat[$Vhki]."','".$roumulon[$Vhki]."');";
//   $gpsmapjavascript .= " addMak('"."勤怠"."','"."住所"."','R','".$roumulat[$Vhki]."','".$roumulon[$Vhki]."');";
   $gpsmapjavascript .= " addMak('".$htlname."','".$htladr."','R','".$roumulat[$Vhki]."','".$roumulon[$Vhki]."');";
//   $gpsmapjavascript .= " addMak('"."勤怠"."','".$htladr."','R','".$roumulat[$Vhki]."','".$roumulon[$Vhki]."');";


//試験
//break;
    }
if ($fastlat==""){
    $fastlat=$lat;
    $fastlon=$lon;
}
    ?>
    <!-- ROUMU-LIST -->






        </form>


   <script>
      var customLabel = {
        restaurant: {
          label: 'R'
        },
        bar: {
          label: 'B'
        }
      };

   
       function initMap() {
        var map = new google.maps.Map(document.getElementById('map'), {
          //center: new google.maps.LatLng(<?php echo $lat; ?>, <?php echo $lon; ?>),
          //  center: new google.maps.LatLng(-33.863276, 151.207977),
           center: new google.maps.LatLng(<?php echo $fastlat; ?>, <?php echo $fastlon; ?>),
          zoom: 12
        });
        var infoWindow = new google.maps.InfoWindow;

        //for(let i in ar) {
         //console.log(ar[i]);
        //}



        function addMak(name,adr,type,lat,lon){
              var name = name;
              var address = adr;
              var type = type;
              var point = new google.maps.LatLng(
                  parseFloat(lat),
                  parseFloat(lon));

              var infowincontent = document.createElement('div');
              var strong = document.createElement('strong');
              strong.textContent = name
              infowincontent.appendChild(strong);
              infowincontent.appendChild(document.createElement('br'));

              var text = document.createElement('text');
              text.textContent = address
              infowincontent.appendChild(text);
              var icon = customLabel[type] || {};
              var marker = new google.maps.Marker({
                map: map,
                position: point,
                label: icon.label
              });
              marker.addListener('click', function() {
                infoWindow.setContent(infowincontent);
                infoWindow.open(map, marker);
              });

            }

            <?php echo $gpsmapjavascript ?>

        }



        /*
          // Change this depending on the name of your PHP or XML file
          downloadUrl('https://storage.googleapis.com/mapsdevsite/json/mapmarkers2.xml', function(data) {
            var xml = data.responseXML;
            var markers = xml.documentElement.getElementsByTagName('marker');
            Array.prototype.forEach.call(markers, function(markerElem) {
              var name = markerElem.getAttribute('name');
              var address = markerElem.getAttribute('address');
              var type = markerElem.getAttribute('type');
              var point = new google.maps.LatLng(
                  parseFloat(markerElem.getAttribute('lat')),
                  parseFloat(markerElem.getAttribute('lng')));

              var infowincontent = document.createElement('div');
              var strong = document.createElement('strong');
              strong.textContent = name
              infowincontent.appendChild(strong);
              infowincontent.appendChild(document.createElement('br'));

              var text = document.createElement('text');
              text.textContent = address
              infowincontent.appendChild(text);
              var icon = customLabel[type] || {};
              var marker = new google.maps.Marker({
                map: map,
                position: point,
                label: icon.label
              });
              marker.addListener('click', function() {
                infoWindow.setContent(infowincontent);
                infoWindow.open(map, marker);
              });
            });
          });
        }
      */


      /*
      function downloadUrl(url, callback) {
        var request = window.ActiveXObject ?
            new ActiveXObject('Microsoft.XMLHTTP') :
            new XMLHttpRequest;

        request.onreadystatechange = function() {
          if (request.readyState == 4) {
            request.onreadystatechange = doNothing;
            callback(request, request.status);
          }
        };

        request.open('GET', url, true);
        request.send(null);
      }
      */

      function doNothing() {}
    </script>
    <script async defer
    src="https://maps.googleapis.com/maps/api/js?key=AIzaSyA7la83pSEKvzF04bHrOiG7oIjSh0XPhtk&callback=initMap"
     charset="utf-8"
    >
    </script>


<!-- 20180118 ACCORDION -->


<?PHP require_once "phdsp/dsp_forml.php";?>

    <script src="js/scripts-futta.js"></script>

<?php

require("$PCMOJPATH/phdsp/dsp_futtagps.php");
?>
