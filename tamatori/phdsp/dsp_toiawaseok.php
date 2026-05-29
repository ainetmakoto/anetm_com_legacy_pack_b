<?php
//sc=dsp_memkaiyaku
//登録解約画面を表示

//require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLRGM6010.php");
//require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLRGM6012.php");

//require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLANM6330.php");

//require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLRGM6970.php");
//require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLRGM6972.php");


//echo "ok\n";
//exit;

$htmldatas = '';
	require_once("./phmail/mail_batmail.php");

$mbody='';

/////////////

//require_once("./phdsp/chk_secure.php");

$q0101 = trim($q0101);
$q0102 = trim($q0102);
$q0103 = trim($q0103);
$q0104 = trim($q0104);
$q0105 = trim($q0105);
$q0106 = trim($q0106);
$q0107 = trim($q0107);
$q0108 = trim($q0108);
$q0109 = trim($q0109);
$q0110 = trim($q0110);
$q0111 = trim($q0111);
$q0112 = trim($q0112);
$q0113 = trim($q0113);
$q0114 = trim($q0114);
$q0115 = trim($q0115);
$q0116 = trim($q0116);
$q0117 = trim($q0117);
$q0118 = trim($q0118);
$q0119 = trim($q0119);
$q0120 = trim($q0120);
$q0121 = trim($q0121);
$q0122 = trim($q0122);
$q0123 = trim($q0123);
$q0124 = trim($q0124);
$q0201 = trim($q0201);
$q0202 = trim($q0202);
$q0203 = trim($q0203);
$q0204 = trim($q0204);
$q0205 = trim($q0205);
$q0206 = trim($q0206);
$q0207 = trim($q0207);
$q0208 = trim($q0208);
$q0209 = trim($q0209);
$q0210 = trim($q0210);
$q0211 = trim($q0211);
$q0212 = trim($q0212);
$q0213 = trim($q0213);
$q0214 = trim($q0214);
$q0215 = trim($q0215);
$q0216 = trim($q0216);
$q0217 = trim($q0217);
$q0218 = trim($q0218);
$q0219 = trim($q0219);
$q0220 = trim($q0220);
$q0501 = trim($q0501);
$q0502 = trim($q0502);
$q0503 = trim($q0503);
$q0504 = trim($q0504);
$q0505 = trim($q0505);
$q0506 = trim($q0506);
$q0507 = trim($q0507);
$q0601 = trim($q0601);
$q0602 = trim($q0602);
$q0603 = trim($q0603);
$q0604 = trim($q0604);
$q0605 = trim($q0605);
$q0606 = trim($q0606);
$q0607 = trim($q0607);
$q0801 = trim($q0801);
$q0802 = trim($q0802);
$q0803 = trim($q0803);
$q0804 = trim($q0804);
$q0805 = trim($q0805);
$q0901 = trim($q0901);
$q0902 = trim($q0902);
$q0903 = trim($q0903);
$q0904 = trim($q0904);
$q0905 = trim($q0905);
$q0906 = trim($q0906);
$q0907 = trim($q0907);
$q0908 = trim($q0908);
$q0909 = trim($q0909);
$q0910 = trim($q0910);
$q0911 = trim($q0911);
$q0912 = trim($q0912);
$q0913 = trim($q0913);
$q0914 = trim($q0914);
$q0915 = trim($q0915);
$q0916 = trim($q0916);
$q0917 = trim($q0917);
$q0918 = trim($q0918);
$q0919 = trim($q0919);
$q0920 = trim($q0920);
$q0921 = trim($q0921);
$q0922 = trim($q0922);
$q0923 = trim($q0923);
$q0924 = trim($q0924);
$q0925 = trim($q0925);
$q0926 = trim($q0926);
$q0927 = trim($q0927);
$q0928 = trim($q0928);
$q0929 = trim($q0929);
$q0930 = trim($q0930);
$q0931 = trim($q0931);
$q0932 = trim($q0932);
$q0933 = trim($q0933);
$q0934 = trim($q0934);
$q0935 = trim($q0935);
$q0936 = trim($q0936);
$q1001 = trim($q1001);
$q1002 = trim($q1002);
$q1003 = trim($q1003);
$q1004 = trim($q1004);
$q1005 = trim($q1005);
$q1006 = trim($q1006);
$q1007 = trim($q1007);
$q1008 = trim($q1008);
$q1009 = trim($q1009);
$q1010 = trim($q1010);
$q1011 = trim($q1011);
$q1101 = trim($q1101);
$q1102 = trim($q1102);
$q1103 = trim($q1103);
$q1104 = trim($q1104);
$q1105 = trim($q1105);
$q1106 = trim($q1106);
$q1107 = trim($q1107);
$q1108 = trim($q1108);
$q1201 = trim($q1201);
$q1202 = trim($q1202);
$q1203 = trim($q1203);
$q1204 = trim($q1204);
$q1301 = trim($q1301);
$q1302 = trim($q1302);
$q1303 = trim($q1303);
$q1304 = trim($q1304);
$q1401 = trim($q1401);
$q1402 = trim($q1402);
$q1403 = trim($q1403);
$q1404 = trim($q1404);
$q1405 = trim($q1405);
$q1501 = trim($q1501);
$q1502 = trim($q1502);
$q1503 = trim($q1503);
$q1504 = trim($q1504);
$q1505 = trim($q1505);
$q1506 = trim($q1506);
$q1507 = trim($q1507);
$q1508 = trim($q1508);
$q1509 = trim($q1509);
$q1601 = trim($q1601);
$q1602 = trim($q1602);
$q1603 = trim($q1603);
$q1604 = trim($q1604);
$q1701 = trim($q1701);
$q1702 = trim($q1702);
$q1703 = trim($q1703);
$q1704 = trim($q1704);
$q1705 = trim($q1705);
$q1706 = trim($q1706);
$q1707 = trim($q1707);
$q1708 = trim($q1708);
$q1801 = trim($q1801);
$q1802 = trim($q1802);
$q1803 = trim($q1803);
$q1804 = trim($q1804);
$q1805 = trim($q1805);
$q1806 = trim($q1806);
$q1807 = trim($q1807);
$q1808 = trim($q1808);
$q1809 = trim($q1809);
$q1810 = trim($q1810);
$q1821 = trim($q1821);
$q1822 = trim($q1822);
$q1823 = trim($q1823);
$q1824 = trim($q1824);
$q1825 = trim($q1825);
$q1826 = trim($q1826);
$q1827 = trim($q1827);
$q1828 = trim($q1828);
$q1829 = trim($q1829);
$q1830 = trim($q1830);
$q1831 = trim($q1831);
$q1832 = trim($q1832);
$q1833 = trim($q1833);
$q1901 = trim($q1901);
$q1902 = trim($q1902);
$q1903 = trim($q1903);
$q1904 = trim($q1904);
$q2001 = trim($q2001);
$q2002 = trim($q2002);
$q2003 = trim($q2003);
$q2101 = trim($q2101);
$q2102 = trim($q2102);
$q2103 = trim($q2103);
$q2104 = trim($q2104);
$q2105 = trim($q2105);
$q2106 = trim($q2106);
$q2201 = trim($q2201);
$q2202 = trim($q2202);
$q2203 = trim($q2203);
$q2204 = trim($q2204);
$q2205 = trim($q2205);
$q2206 = trim($q2206);



if ($q0101 != ""){
	#$mbody .= ""."\n";
	$q01mbody .= $q0101."\n";
}
if ($q0102 != ""){
	#$mbody .= ""."\n";
	$q01mbody .= $q0102."\n";
}
if ($q0103 != ""){
	#$mbody .= ""."\n";
	$q01mbody .= $q0103."\n";
}
if ($q0104 != ""){
	#$mbody .= ""."\n";
	$q01mbody .= $q0104."\n";
}
if ($q0105 != ""){
	#$mbody .= ""."\n";
	$q01mbody .= $q0105."\n";
}
if ($q0106 != ""){
	#$mbody .= ""."\n";
	$q01mbody .= $q0106."\n";
}
if ($q0107 != ""){
	#$mbody .= ""."\n";
	$q01mbody .= $q0107."\n";
}
if ($q0108 != ""){
	#$mbody .= ""."\n";
	$q01mbody .= $q0108."\n";
}
if ($q0109 != ""){
	#$mbody .= ""."\n";
	$q01mbody .= $q0109."\n";
}
if ($q0110 != ""){
	#$mbody .= ""."\n";
	$q01mbody .= $q0110."\n";
}
if ($q0111 != ""){
	#$mbody .= ""."\n";
	$q01mbody .= $q0111."\n";
}
if ($q0112 != ""){
	#$mbody .= ""."\n";
	$q01mbody .= $q0112."\n";
}
if ($q0113 != ""){
	#$mbody .= ""."\n";
	$q01mbody .= $q0113."\n";
}
if ($q0114 != ""){
	#$mbody .= ""."\n";
	$q01mbody .= $q0114."\n";
}
if ($q0115 != ""){
	#$mbody .= ""."\n";
	$q01mbody .= $q0115."\n";
}
if ($q0116 != ""){
	#$mbody .= ""."\n";
	$q01mbody .= $q0116."\n";
}
if ($q0117 != ""){
	#$mbody .= ""."\n";
	$q01mbody .= $q0117."\n";
}
if ($q0118 != ""){
	#$mbody .= ""."\n";
	$q01mbody .= $q0118."\n";
}
if ($q0119 != ""){
	#$mbody .= ""."\n";
	$q01mbody .= $q0119."\n";
}
if ($q0120 != ""){
	#$mbody .= ""."\n";
	$q01mbody .= $q0120."\n";
}
if ($q0121 != ""){
	#$mbody .= ""."\n";
	$q01mbody .= $q0121."\n";
}
if ($q0122 != ""){
	#$mbody .= ""."\n";
	$q01mbody .= $q0122."\n";
}
if ($q0123 != ""){
	#$mbody .= ""."\n";
	$q01mbody .= $q0123."\n";
}
if ($q0124 != ""){
	#$mbody .= ""."\n";
	$q01mbody .= $q0124."\n";
}

$q01mhead  = "--------------------------------------------------------------------------\n";
$q01mhead .= "どんな時に症状が悪化しますか？\n";
$q01mhead .= "--------------------------------------------------------------------------\n";
if (trim($q01mbody )==""){
	$q01mbody = $q01mhead."(なし)\n";
}else{
	$q01mbody = $q01mhead.$q01mbody;
}


if ($q0201 != ""){
	#$mbody .= ""."\n";
	$q02mbody .= $q0201."\n";
}
if ($q0202 != ""){
	#$mbody .= ""."\n";
	$q02mbody .= $q0202."\n";
}
if ($q0203 != ""){
	#$mbody .= ""."\n";
	$q02mbody .= $q0203."\n";
}
if ($q0204 != ""){
	#$mbody .= ""."\n";
	$q02mbody .= $q0204."\n";
}
if ($q0205 != ""){
	#$mbody .= ""."\n";
	$q02mbody .= $q0205."\n";
}
if ($q0206 != ""){
	#$mbody .= ""."\n";
	$q02mbody .= $q0206."\n";
}
if ($q0207 != ""){
	#$mbody .= ""."\n";
	$q02mbody .= $q0207."\n";
}
if ($q0208 != ""){
	#$mbody .= ""."\n";
	$q02mbody .= $q0208."\n";
}
if ($q0209 != ""){
	#$mbody .= ""."\n";
	$q02mbody .= $q0209."\n";
}
if ($q0210 != ""){
	#$mbody .= ""."\n";
	$q02mbody .= $q0210."\n";
}
if ($q0211 != ""){
	#$mbody .= ""."\n";
	$q02mbody .= $q0211."\n";
}
if ($q0212 != ""){
	#$mbody .= ""."\n";
	$q02mbody .= $q0212."\n";
}
if ($q0213 != ""){
	#$mbody .= ""."\n";
	$q02mbody .= $q0213."\n";
}
if ($q0214 != ""){
	#$mbody .= ""."\n";
	$q02mbody .= $q0214."\n";
}
if ($q0215 != ""){
	#$mbody .= ""."\n";
	$q02mbody .= $q0215."\n";
}
if ($q0216 != ""){
	#$mbody .= ""."\n";
	$q02mbody .= $q0216."\n";
}
if ($q0217 != ""){
	#$mbody .= ""."\n";
	$q02mbody .= $q0217."\n";
}
if ($q0218 != ""){
	#$mbody .= ""."\n";
	$q02mbody .= $q0218."\n";
}
if ($q0219 != ""){
	#$mbody .= ""."\n";
	$q02mbody .= $q0219."\n";
}
if ($q0220 != ""){
	#$mbody .= ""."\n";
	$mq02body .= $q0220."\n";
}

$q02mhead  = "--------------------------------------------------------------------------\n";
$q02mhead .= "どんな時に症状が軽くなりますか？\n";
$q02mhead .= "--------------------------------------------------------------------------\n";
if (trim($q02mbody )==""){
	$q02mbody = $q02mhead."(なし)\n";
}else{
	$q02mbody = $q02mhead.$q02mbody;
}




if ($q0501 != ""){
	#$mbody .= ""."\n";
	$q05mbody .= $q0501."\n";
}
if ($q0502 != ""){
	#$mbody .= ""."\n";
	$q05mbody .= $q0502."\n";
}
if ($q0503 != ""){
	#$mbody .= ""."\n";
	$q05mbody .= $q0503."\n";
}
if ($q0504 != ""){
	#$mbody .= ""."\n";
	$q05mbody .= $q0504."\n";
}
if ($q0505 != ""){
	#$mbody .= ""."\n";
	$q05mbody .= $q0505."\n";
}
if ($q0506 != ""){
	#$mbody .= ""."\n";
	$q05mbody .= $q0506."\n";
}
if ($q0507 != ""){
	#$mbody .= ""."\n";
	$q05mbody .= $q0507."\n";
}

$q05mhead  = "--------------------------------------------------------------------------\n";
$q05mhead .= "神経\n";
$q05mhead .= "--------------------------------------------------------------------------\n";
if (trim($q05mbody )==""){
	$q05mbody = $q05mhead."(なし)\n";
}else{
	$q05mbody = $q05mhead.$q05mbody;
}





if ($q0601 != ""){
	#$mbody .= ""."\n";
	$q06mbody .= $q0601."\n";
}
if ($q0602 != ""){
	#$mbody .= ""."\n";
	$q06mbody .= $q0602."\n";
}
if ($q0603 != ""){
	#$mbody .= ""."\n";
	$q06mbody .= $q0603."\n";
}
if ($q0604 != ""){
	#$mbody .= ""."\n";
	$q06mbody .= $q0604."\n";
}
if ($q0605 != ""){
	#$mbody .= ""."\n";
	$q06mbody .= $q0605."\n";
}
if ($q0606 != ""){
	#$mbody .= ""."\n";
	$q06mbody .= $q0606."\n";
}
if ($q0607 != ""){
	#$mbody .= ""."\n";
	$q06mbody .= $q0607."\n";
}

$q06mhead  = "--------------------------------------------------------------------------\n";
$q06mhead .= "飲酒\n";
$q06mhead .= "--------------------------------------------------------------------------\n";
if (trim($q06mbody )==""){
	$q06mbody = $q06mhead."(なし)\n";
}else{
	$q06mbody = $q06mhead.$q06mbody;
}



if ($q0801 != ""){
	#$mbody .= ""."\n";
	$q08mbody .= $q0801."\n";
}
if ($q0802 != ""){
	#$mbody .= ""."\n";
	$q08mbody .= $q0802."\n";
}
if ($q0803 != ""){
	#$mbody .= ""."\n";
	$q08mbody .= $q0803."\n";
}
if ($q0804 != ""){
	#$mbody .= ""."\n";
	$q08mbody .= $q0804."\n";
}
if ($q0805 != ""){
	#$mbody .= ""."\n";
	$q08mbody .= $q0805."\n";
}

$q08mhead  = "--------------------------------------------------------------------------\n";
$q08mhead .= "嗜好\n";
$q08mhead .= "--------------------------------------------------------------------------\n";
if (trim($q08mbody )==""){
	$q08mbody = $q08mhead."(なし)\n";
}else{
	$q08mbody = $q08mhead.$q08mbody;
}





if ($q0901 != ""){
	#$mbody .= ""."\n";
	$q09mbody .= $q0901."\n";
}
if ($q0902 != ""){
	#$mbody .= ""."\n";
	$q09mbody .= $q0902."\n";
}
if ($q0903 != ""){
	#$mbody .= ""."\n";
	$q09mbody .= $q0903."\n";
}
if ($q0904 != ""){
	#$mbody .= ""."\n";
	$q09mbody .= $q0904."\n";
}
if ($q0905 != ""){
	#$mbody .= ""."\n";
	$q09mbody .= $q0905."\n";
}
if ($q0906 != ""){
	#$mbody .= ""."\n";
	$q09mbody .= $q0906."\n";
}
if ($q0907 != ""){
	#$mbody .= ""."\n";
	$q09mbody .= $q0907."\n";
}
if ($q0908 != ""){
	#$mbody .= ""."\n";
	$q09mbody .= $q0908."\n";
}
if ($q0909 != ""){
	#$mbody .= ""."\n";
	$q09mbody .= $q0909."\n";
}
if ($q0910 != ""){
	#$mbody .= ""."\n";
	$q09mbody .= $q0910."\n";
}
if ($q0911 != ""){
	#$mbody .= ""."\n";
	$q09mbody .= $q0911."\n";
}
if ($q0912 != ""){
	#$mbody .= ""."\n";
	$q09mbody .= $q0912."\n";
}
if ($q0913 != ""){
	#$mbody .= ""."\n";
	$q09mbody .= $q0913."\n";
}
if ($q0914 != ""){
	#$mbody .= ""."\n";
	$q09mbody .= $q0914."\n";
}
if ($q0915 != ""){
	#$mbody .= ""."\n";
	$q09mbody .= $q0915."\n";
}
if ($q0916 != ""){
	#$mbody .= ""."\n";
	$q09mbody .= $q0916."\n";
}
if ($q0917 != ""){
	#$mbody .= ""."\n";
	$q09mbody .= $q0917."\n";
}
if ($q0918 != ""){
	#$mbody .= ""."\n";
	$q09mbody .= $q0918."\n";
}
if ($q0919 != ""){
	#$mbody .= ""."\n";
	$q09mbody .= $q0919."\n";
}
if ($q0920 != ""){
	#$mbody .= ""."\n";
	$q09mbody .= $q0920."\n";
}
if ($q0921 != ""){
	#$mbody .= ""."\n";
	$q09mbody .= $q0921."\n";
}
if ($q0922 != ""){
	#$mbody .= ""."\n";
	$q09mbody .= $q0922."\n";
}
if ($q0923 != ""){
	#$mbody .= ""."\n";
	$q09mbody .= $q0923."\n";
}
if ($q0924 != ""){
	#$mbody .= ""."\n";
	$q09mbody .= $q0924."\n";
}
if ($q0925 != ""){
	#$mbody .= ""."\n";
	$q09mbody .= $q0925."\n";
}
if ($q0926 != ""){
	#$mbody .= ""."\n";
	$q09mbody .= $q0926."\n";
}
if ($q0927 != ""){
	#$mbody .= ""."\n";
	$q09mbody .= $q0927."\n";
}
if ($q0928 != ""){
	#$mbody .= ""."\n";
	$q09mbody .= $q0928."\n";
}
if ($q0929 != ""){
	#$mbody .= ""."\n";
	$q09mbody .= $q0929."\n";
}
if ($q0930 != ""){
	#$mbody .= ""."\n";
	$q09mbody .= $q0930."\n";
}
if ($q0931 != ""){
	#$mbody .= ""."\n";
	$q09mbody .= $q0931."\n";
}
if ($q0932 != ""){
	#$mbody .= ""."\n";
	$q09mbody .= $q0932."\n";
}
if ($q0933 != ""){
	#$mbody .= ""."\n";
	$q09mbody .= $q0933."\n";
}
if ($q0934 != ""){
	#$mbody .= ""."\n";
	$q09mbody .= $q0934."\n";
}
if ($q0935 != ""){
	#$mbody .= ""."\n";
	$q09mbody .= $q0935."\n";
}
if ($q0936 != ""){
	#$mbody .= ""."\n";
	$q09mbody .= $q0936."\n";
}


$q09mhead  = "--------------------------------------------------------------------------\n";
$q09mhead .= "全身の症状\n";
$q09mhead .= "--------------------------------------------------------------------------\n";
if (trim($q09mbody )==""){
	$q09mbody = $q09mhead."(なし)\n";
}else{
	$q09mbody = $q09mhead.$q09mbody;
}




if ($q1001 != ""){
	#$mbody .= ""."\n";
	$q10mbody .= $q1001."\n";
}
if ($q1002 != ""){
	#$mbody .= ""."\n";
	$q10mbody .= $q1002."\n";
}
if ($q1003 != ""){
	#$mbody .= ""."\n";
	$q10mbody .= $q1003."\n";
}
if ($q1004 != ""){
	#$mbody .= ""."\n";
	$q10mbody .= $q1004."\n";
}
if ($q1005 != ""){
	#$mbody .= ""."\n";
	$q10mbody .= $q1005."\n";
}
if ($q1006 != ""){
	#$mbody .= ""."\n";
	$q10mbody .= $q1006."\n";
}
if ($q1007 != ""){
	#$mbody .= ""."\n";
	$q10mbody .= $q1007."\n";
}
if ($q1008 != ""){
	#$mbody .= ""."\n";
	$q10mbody .= $q1008."\n";
}
if ($q1009 != ""){
	#$mbody .= ""."\n";
	$q10mbody .= $q1009."\n";
}
if ($q1010 != ""){
	#$mbody .= ""."\n";
	$q10mbody .= $q1010."\n";
}
if ($q1011 != ""){
	#$mbody .= ""."\n";
	$q10mbody .= $q1011."\n";
}

$q10mhead  = "--------------------------------------------------------------------------\n";
$q10mhead .= "むくみ\n";
$q10mhead .= "--------------------------------------------------------------------------\n";
if (trim($q10mbody )==""){
	$q10mbody = $q10mhead."(なし)\n";
}else{
	$q10mbody = $q10mhead.$q10mbody;
}





if ($q1101 != ""){
	#$mbody .= ""."\n";
	$q11mbody .= $q1101."\n";
}
if ($q1102 != ""){
	#$mbody .= ""."\n";
	$q11mbody .= $q1102."\n";
}
if ($q1103 != ""){
	#$mbody .= ""."\n";
	$q11mbody .= $q1103."\n";
}
if ($q1104 != ""){
	#$mbody .= ""."\n";
	$q11mbody .= $q1104."\n";
}
if ($q1105 != ""){
	#$mbody .= ""."\n";
	$q11mbody .= $q1105."\n";
}
if ($q1106 != ""){
	#$mbody .= ""."\n";
	$q11mbody .= $q1106."\n";
}
if ($q1107 != ""){
	#$mbody .= ""."\n";
	$q11mbody .= $q1107."\n";
}
if ($q1108 != ""){
	#$mbody .= ""."\n";
	$q11mbody .= $q1108."\n";
}

$q11mhead  = "--------------------------------------------------------------------------\n";
$q11mhead .= "頭痛\n";
$q11mhead .= "--------------------------------------------------------------------------\n";
if (trim($q11mbody )==""){
	$q11mbody = $q11mhead."(なし)\n";
}else{
	$q11mbody = $q11mhead.$q11mbody;
}




if ($q1201 != ""){
	#$mbody .= ""."\n";
	$q12mbody .= $q1201."\n";
}
if ($q1202 != ""){
	#$mbody .= ""."\n";
	$q12mbody .= $q1202."\n";
}
if ($q1203 != ""){
	#$mbody .= ""."\n";
	$q12mbody .= $q1203."\n";
}
if ($q1204 != ""){
	#$mbody .= ""."\n";
	$q12mbody .= $q1204."\n";
}

$q12mhead  = "--------------------------------------------------------------------------\n";
$q12mhead .= "★\n";
$q12mhead .= "--------------------------------------------------------------------------\n";
if (trim($q12mbody )==""){
	$q12mbody = $q12mhead."(なし)\n";
}else{
	$q12mbody = $q12mhead.$q12mbody;
}






if ($q1301 != ""){
	#$mbody .= ""."\n";
	$q13mbody .= $q1301."\n";
}
if ($q1302 != ""){
	#$mbody .= ""."\n";
	$q13mbody .= $q1302."\n";
}
if ($q1303 != ""){
	#$mbody .= ""."\n";
	$q13mbody .= $q1303."\n";
}
if ($q1304 != ""){
	#$mbody .= ""."\n";
	$q13mbody .= $q1304."\n";
}

$q13mhead  = "--------------------------------------------------------------------------\n";
$q13mhead .= "痰\n";
$q13mhead .= "--------------------------------------------------------------------------\n";
if (trim($q13mbody )==""){
	$q13mbody = $q13mhead."(なし)\n";
}else{
	$q13mbody = $q13mhead.$q13mbody;
}


if ($q1401 != ""){
	#$mbody .= ""."\n";
	$q14mbody .= $q1401."\n";
}
if ($q1402 != ""){
	#$mbody .= ""."\n";
	$q14mbody .= $q1402."\n";
}
if ($q1403 != ""){
	#$mbody .= ""."\n";
	$q14mbody .= $q1403."\n";
}
if ($q1404 != ""){
	#$mbody .= ""."\n";
	$q14mbody .= $q1404."\n";
}
if ($q1405 != ""){
	#$mbody .= ""."\n";
	$q14mbody .= $q1405."\n";
}

$q14mhead  = "--------------------------------------------------------------------------\n";
$q14mhead .= "鼻水\n";
$q14mhead .= "--------------------------------------------------------------------------\n";
if (trim($q14mbody )==""){
	$q14mbody = $q14mhead."(なし)\n";
}else{
	$q14mbody = $q14mhead.$q14mbody;
}


if ($q1501 != ""){
	#$mbody .= ""."\n";
	$q15mbody .= $q1501."\n";
}
if ($q1502 != ""){
	#$mbody .= ""."\n";
	$q15mbody .= $q1502."\n";
}
if ($q1503 != ""){
	#$mbody .= ""."\n";
	$q15mbody .= $q1503."\n";
}
if ($q1504 != ""){
	#$mbody .= ""."\n";
	$q15mbody .= $q1504."\n";
}
if ($q1505 != ""){
	#$mbody .= ""."\n";
	$q15mbody .= $q1505."\n";
}
if ($q1506 != ""){
	#$mbody .= ""."\n";
	$q15mbody .= $q1506."\n";
}
if ($q1507 != ""){
	#$mbody .= ""."\n";
	$q15mbody .= $q1507."\n";
}
if ($q1508 != ""){
	#$mbody .= ""."\n";
	$q15mbody .= $q1508."\n";
}
if ($q1509 != ""){
	#$mbody .= ""."\n";
	$q15mbody .= $q1509."\n";
}

$q15mhead  = "--------------------------------------------------------------------------\n";
$q15mhead .= "口\n";
$q15mhead .= "--------------------------------------------------------------------------\n";
if (trim($q15mbody )==""){
	$q15mbody = $q15mhead."(なし)\n";
}else{
	$q15mbody = $q15mhead.$q15mbody;
}




if ($q1601 != ""){
	#$mbody .= ""."\n";
	$q16mbody .= $q1601."\n";
}
if ($q1602 != ""){
	#$mbody .= ""."\n";
	$q16mbody .= $q1602."\n";
}
if ($q1603 != ""){
	#$mbody .= ""."\n";
	$q16mbody .= $q1603."\n";
}
if ($q1604 != ""){
	#$mbody .= ""."\n";
	$q16mbody .= $q1604."\n";
}

$q16mhead  = "--------------------------------------------------------------------------\n";
$q16mhead .= "目\n";
$q16mhead .= "--------------------------------------------------------------------------\n";
if (trim($q16mbody )==""){
	$q16mbody = $q16mhead."(なし)\n";
}else{
	$q16mbody = $q16mhead.$q16mbody;
}






if ($q1701 != ""){
	#$mbody .= ""."\n";
	$q17mbody .= $q1701."\n";
}
if ($q1702 != ""){
	#$mbody .= ""."\n";
	$q17mbody .= $q1702."\n";
}
if ($q1703 != ""){
	#$mbody .= ""."\n";
	$q17mbody .= $q1703."\n";
}
if ($q1704 != ""){
	#$mbody .= ""."\n";
	$q17mbody .= $q1704."\n";
}
if ($q1705 != ""){
	#$mbody .= ""."\n";
	$q17mbody .= $q1705."\n";
}
if ($q1706 != ""){
	#$mbody .= ""."\n";
	$q17mbody .= $q1706."\n";
}
if ($q1707 != ""){
	#$mbody .= ""."\n";
	$q17mbody .= $q1707."\n";
}
if ($q1708 != ""){
	#$mbody .= ""."\n";
	$q17mbody .= $q1708."\n";
}

$q17mhead  = "--------------------------------------------------------------------------\n";
$q17mhead .= "耳\n";
$q17mhead .= "--------------------------------------------------------------------------\n";
if (trim($q17mbody )==""){
	$q17mbody = $q17mhead."(なし)\n";
}else{
	$q17mbody = $q17mhead.$q17mbody;
}




if ($q1801 != ""){
	#$mbody .= ""."\n";
	$q18mbody .= $q1801."\n";
}
if ($q1802 != ""){
	#$mbody .= ""."\n";
	$q18mbody .= $q1802."\n";
}
if ($q1803 != ""){
	#$mbody .= ""."\n";
	$q18mbody .= $q1803."\n";
}
if ($q1804 != ""){
	#$mbody .= ""."\n";
	$q18mbody .= $q1804."\n";
}
if ($q1805 != ""){
	#$mbody .= ""."\n";
	$q18mbody .= $q1805."\n";
}
if ($q1806 != ""){
	#$mbody .= ""."\n";
	$q18mbody .= $q1806."\n";
}
if ($q1807 != ""){
	#$mbody .= ""."\n";
	$q18mbody .= $q1807."\n";
}
if ($q1808 != ""){
	#$mbody .= ""."\n";
	$q18mbody .= $q1808."\n";
}
if ($q1809 != ""){
	#$mbody .= ""."\n";
	$q18mbody .= $q1809."\n";
}
if ($q1810 != ""){
	#$mbody .= ""."\n";
	$q18mbody .= $q1810."\n";
}
if ($q1821 != ""){
	#$mbody .= ""."\n";
	$q18mbody .= $q1821."\n";
}
if ($q1822 != ""){
	#$mbody .= ""."\n";
	$q18mbody .= $q1822."\n";
}
if ($q1823 != ""){
	#$mbody .= ""."\n";
	$q18mbody .= $q1823."\n";
}
if ($q1824 != ""){
	#$mbody .= ""."\n";
	$q18mbody .= $q1824."\n";
}
if ($q1825 != ""){
	#$mbody .= ""."\n";
	$q18mbody .= $q1825."\n";
}
if ($q1826 != ""){
	#$mbody .= ""."\n";
	$q18mbody .= $q1826."\n";
}
if ($q1827 != ""){
	#$mbody .= ""."\n";
	$q18mbody .= $q1827."\n";
}
if ($q1828 != ""){
	#$mbody .= ""."\n";
	$q18mbody .= $q1828."\n";
}
if ($q1829 != ""){
	#$mbody .= ""."\n";
	$q18mbody .= $q1829."\n";
}
if ($q1830 != ""){
	#$mbody .= ""."\n";
	$q18mbody .= $q1830."\n";
}
if ($q1831 != ""){
	#$mbody .= ""."\n";
	$q18mbody .= $q1831."\n";
}
if ($q1832 != ""){
	#$mbody .= ""."\n";
	$q18mbody .= $q1832."\n";
}
if ($q1833 != ""){
	#$mbody .= ""."\n";
	$q18mbody .= $q1833."\n";
}

$q18mhead  = "--------------------------------------------------------------------------\n";
$q18mhead .= "腹部の症状\n";
$q18mhead .= "--------------------------------------------------------------------------\n";
if (trim($q18mbody )==""){
	$q18mbody = $q18mhead."(なし)\n";
}else{
	$q18mbody = $q18mhead.$q18mbody;
}





if ($q1901 != ""){
	#$mbody .= ""."\n";
	$q19mbody .= $q1901."\n";
}
if ($q1902 != ""){
	#$mbody .= ""."\n";
	$q19mbody .= $q1902."\n";
}
if ($q1903 != ""){
	#$mbody .= ""."\n";
	$q19mbody .= $q1903."\n";
}
if ($q1904 != ""){
	#$mbody .= ""."\n";
	$q19mbody .= $q1904."\n";
}

$q19mhead  = "--------------------------------------------------------------------------\n";
$q19mhead .= "手\n";
$q19mhead .= "--------------------------------------------------------------------------\n";
if (trim($q19mbody )==""){
	$q19mbody = $q19mhead."(なし)\n";
}else{
	$q19mbody = $q19mhead.$q19mbody;
}





if ($q2001 != ""){
	#$mbody .= ""."\n";
	$q20mbody .= $q2001."\n";
}
if ($q2002 != ""){
	#$mbody .= ""."\n";
	$q20mbody .= $q2002."\n";
}
if ($q2003 != ""){
	#$mbody .= ""."\n";
	$q20mbody .= $q2003."\n";
}

$q20mhead  = "--------------------------------------------------------------------------\n";
$q20mhead .= "肩・首\n";
$q20mhead .= "--------------------------------------------------------------------------\n";
if (trim($q20mbody )==""){
	$q20mbody = $q20mhead."(なし)\n";
}else{
	$q20mbody = $q20mhead.$q20mbody;
}


if ($q2101 != ""){
	#$mbody .= ""."\n";
	$q21mbody .= $q2101."\n";
}
if ($q2102 != ""){
	#$mbody .= ""."\n";
	$q21mbody .= $q2102."\n";
}
if ($q2103 != ""){
	#$mbody .= ""."\n";
	$q21mbody .= $q2103."\n";
}
if ($q2104 != ""){
	#$mbody .= ""."\n";
	$q21mbody .= $q2104."\n";
}
if ($q2105 != ""){
	#$mbody .= ""."\n";
	$q21mbody .= $q2105."\n";
}
if ($q2106 != ""){
	#$mbody .= ""."\n";
	$q21mbody .= $q2106."\n";
}

$q21mhead  = "--------------------------------------------------------------------------\n";
$q21mhead .= "足\n";
$q21mhead .= "--------------------------------------------------------------------------\n";
if (trim($q21mbody )==""){
	$q21mbody = $q21mhead."(なし)\n";
}else{
	$q21mbody = $q21mhead.$q21mbody;
}


if ($q2201 != ""){
	#$mbody .= ""."\n";
	$q22mbody .= $q2201."\n";
}
if ($q2202 != ""){
	#$mbody .= ""."\n";
	$q22mbody .= $q2202."\n";
}
if ($q2203 != ""){
	#$mbody .= ""."\n";
	$q22mbody .= $q2203."\n";
}
if ($q2204 != ""){
	#$mbody .= ""."\n";
	$q22mbody .= $q2204."\n";
}
if ($q2205 != ""){
	#$mbody .= ""."\n";
	$q22mbody .= $q2205."\n";
}
if ($q2206 != ""){
	#$mbody .= ""."\n";
	$q22mbody .= $q2206."\n";
}

$q22mhead  = "--------------------------------------------------------------------------\n";
$q22mhead .= "腰\n";
$q22mhead .= "--------------------------------------------------------------------------\n";
if (trim($q22mbody )==""){
	$q22mbody = $q22mhead."(なし)\n";
}else{
	$q22mbody = $q22mhead.$q22mbody;
}


//$htmlbody .= $Hname."様<br />\n";


//$htmlbody .= "<br />\n";
//$htmlbody .= "<br />\n";

//Q&Aの説明です。
//$email='vs@anetm.com';
$from='kusuriya10@gmail.com';
$fromname='山内薬局';
$to=$email;
$subject='お問い合わせ有難うございます(お客様控え)';
$Mailbody='';
$attachfile='';

//	$Mailbody .= "プラットフォーム\n";
//	$Mailbody .= "$Remote_addr\n";
////	#$Mailbody .= "$Http_referer\n";
//	$Mailbody .= "$Http_user_agent\n";
// 
//	$Mailbody .= "\n";

	$Mailbody .= "$simei さま\n";
	$Mailbody .= "お問い合わせ有難うございます。山内薬局です\n";
	$Mailbody .= "\n";


//	$Mailbody .= "$mbody\n";

	$Mailbody .= "おなまえ      : $simei\n";
	$Mailbody .= "メールアドレス: $email\n";
	$Mailbody .= "郵便番号      : $ybnno\n";
	$Mailbody .= "電話番号      : $telno\n";
	$Mailbody .= "\n";
	$Mailbody .= "--------------------------------------------------------------------------\n";
	$Mailbody .= "今一番困っている症状をお書き下さい。\n";
	$Mailbody .= "--------------------------------------------------------------------------\n";
	$Mailbody .= "$syuso\n";
	$Mailbody .= "\n";

	$Mailbody .= "--------------------------------------------------------------------------\n";
	$Mailbody .= "その症状はいつから始まりましたか？\n";
	$Mailbody .= "--------------------------------------------------------------------------\n";
	$Mailbody .= "$syusonaiyo\n";
	$Mailbody .= "\n";




	$Mailbody .= "$q01mbody";
	$Mailbody .= "$q02mbody";
	$Mailbody .= "\n";


	$Mailbody .= "--------------------------------------------------------------------------\n";
	$Mailbody .= "他に何か付け加える症状がございましたらお書き下さい。\n";
	$Mailbody .= "--------------------------------------------------------------------------\n";
	$Mailbody .= "$tukrnaiyo\n";
	$Mailbody .= "\n";


	$Mailbody .= "--------------------------------------------------------------------------\n";
	$Mailbody .= "それらに対して、これまでにどのような治療をしてこられましたか？\n";
	$Mailbody .= "--------------------------------------------------------------------------\n";
	$Mailbody .= "$tukrnaiyotiryo\n";
	$Mailbody .= "\n";


	$Mailbody .= "--------------------------------------------------------------------------\n";
	$Mailbody .= "現在の服用薬・健康食品・サプリメントは？\n";
	$Mailbody .= "--------------------------------------------------------------------------\n";
	$Mailbody .= "$sapli\n";
	$Mailbody .= "\n";


	$Mailbody .= "--------------------------------------------------------------------------\n";
	$Mailbody .= "以前にいつ頃どのような病気をなさいましたか？（既往歴）\n";
	$Mailbody .= "--------------------------------------------------------------------------\n";
	$Mailbody .= "$byoki\n";
	$Mailbody .= "\n";


	$Mailbody .= "--------------------------------------------------------------------------\n";
	$Mailbody .= "以前に漢方薬を飲まれたことがありますか？\n";
	$Mailbody .= "--------------------------------------------------------------------------\n";
	$Mailbody .= "$q03\n";
	$Mailbody .= "\n";

	$Mailbody .= "--------------------------------------------------------------------------\n";
	$Mailbody .= "年齢\n";
	$Mailbody .= "--------------------------------------------------------------------------\n";
	$Mailbody .= "$nenrei\n";
	$Mailbody .= "\n";

	$Mailbody .= "--------------------------------------------------------------------------\n";
	$Mailbody .= "性別\n";
	$Mailbody .= "--------------------------------------------------------------------------\n";
	$Mailbody .= "$q04\n";
	$Mailbody .= "\n";

	$Mailbody .= "--------------------------------------------------------------------------\n";
	$Mailbody .= "身長\n";
	$Mailbody .= "--------------------------------------------------------------------------\n";
	$Mailbody .= "$sintyo\n";
	$Mailbody .= "\n";

	$Mailbody .= "--------------------------------------------------------------------------\n";
	$Mailbody .= "体重\n";
	$Mailbody .= "--------------------------------------------------------------------------\n";
	$Mailbody .= "$taijyu\n";
	$Mailbody .= "\n";

	$Mailbody .= "--------------------------------------------------------------------------\n";
	$Mailbody .= "職業・できるだけ詳しく\n";
	$Mailbody .= "--------------------------------------------------------------------------\n";
	$Mailbody .= "$syokugyo\n";
	$Mailbody .= "\n";


	$Mailbody .= "$q05mbody";
	$Mailbody .= "$q06mbody";
	$Mailbody .= "\n";

	$Mailbody .= "--------------------------------------------------------------------------\n";
	$Mailbody .= "喫煙\n";
	$Mailbody .= "--------------------------------------------------------------------------\n";
	$Mailbody .= "$kituen\n";
	$Mailbody .= "\n";

	$Mailbody .= "$q08mbody";
	$Mailbody .= "$q09mbody";
	$Mailbody .= "$q10mbody";
	$Mailbody .= "$q11mbody";
	$Mailbody .= "$q12mbody";
	$Mailbody .= "$q13mbody";
	$Mailbody .= "$q14mbody";
	$Mailbody .= "$q15mbody";
	$Mailbody .= "\n";

	$Mailbody .= "--------------------------------------------------------------------------\n";
	$Mailbody .= "その他の口の症状\n";
	$Mailbody .= "--------------------------------------------------------------------------\n";
	$Mailbody .= "$kutisyo\n";
	$Mailbody .= "\n";

	$Mailbody .= "$q16mbody";
	$Mailbody .= "$q17mbody";
	$Mailbody .= "$q18mbody";
	$Mailbody .= "$q19mbody";
	$Mailbody .= "$q20mbody";

	$Mailbody .= "$q21mbody";
	$Mailbody .= "$q22mbody";
	$Mailbody .= "\n";


	$Mailbody .= "--------------------------------------------------------------------------\n";
	$Mailbody .= "婦人科の症状 生理に関して\n";
	$Mailbody .= "--------------------------------------------------------------------------\n";
	$Mailbody .= "$fujinka\n";
	$Mailbody .= "\n";


	$Mailbody .= "--------------------------------------------------------------------------\n";
	$Mailbody .= "その他何でも結構です。お気づきの点がございましたら\n";
	$Mailbody .= "--------------------------------------------------------------------------\n";
	$Mailbody .= "$sonota\n";

	$Mailbody .= "\n";




	mail_batmail($from, $fromname, $to, $subject, $Mailbody, $attachfile);


//Q&Aの説明です。
//$email='vs@anetm.com';
$from='kusuriya10@gmail.com';
$fromname='山内薬局';
$to="kusuriya10@gmail.com";
$subject='お問い合わせ有難うございます';
//$Mailbody='';
$attachfile='';


	mail_batmail($from, $fromname, $to, $subject, $Mailbody, $attachfile);

//echo "mail_batmail ok\n";

//exit;

//$from='kusuriya10@gmail.com';
//$fromname='山内薬局';
//$to="ainetmakoto@gmail.com";
//$subject='お問い合わせ有難うございます';
////$Mailbody='';
//$attachfile='';
//
//
//	mail_batmail($from, $fromname, $to, $subject, $Mailbody, $attachfile);


	$htmlbody = "        <div align=\"center\"><br>\n";
	$htmlbody .= "          <br>\n";
	$htmlbody .= "          <font size=\"3\" color=\"#009966\"><b><font size=\"4\">山内薬局：お問い合わせありがとうございました。</font></b></font><br>\n";
	$htmlbody .= "          <br>\n";
	$htmlbody .= "        <p><font color=\"#FF66CC\">お問い合わせ情報の控えメールを（ $email ）宛てに送信いたしました。</font></p><br>\n";
	$htmlbody .= "      <font size=\"2\">※メールが届かない場合は、メールアドレスが間違っている可能\性があります。</font><br>\n";
	$htmlbody .= "      <font size=\"2\">お手数ですが、もう一度ご確認ください。（通常は、数分で届きます）</font>\n";
	$htmlbody .= "      <br>\n";
	$htmlbody .= "          山内<br>\n";
	$htmlbody .= "          <br>\n";
	$htmlbody .= "          <a href=\"https://tamatori.sakura.ne.jp/\">戻る</a><br>\n";
	$htmlbody .= "          <br>\n";
	$htmlbody .= "        </div>\n";



$htmlbody .= "<br />\n";
$htmlbody .= "<br />\n";

//echo "ok\n";

///////////////////////////////////////////////////////////////////////////

$htmlheaddatatitle='詳細ページ';
require("./phdsp/mbuserhead.php");
require("./phdsp/mbuserfutta.php");

//echo "test2\n";

//携帯版ユーザーヘッダ
$htmldatas .= $htmlheaddatas;

$htmldatas .= $htmlbody;

//携帯版ユーザーフッタ
$htmldatas .= $htmlfuttadatas;

echo $htmldatas ;


?>
