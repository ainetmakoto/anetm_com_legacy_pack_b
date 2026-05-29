<?php
//sc=dsp_memkaiyaku
//登録解約画面を表示

//require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLRGM6010.php");
//require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLRGM6012.php");

//require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLANM6330.php");

//require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLRGM6970.php");
//require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLRGM6972.php");


echo "ok\n";
//exit;

$htmldatas = '';
	require_once("./phmail/mail_batmail.php");

$mbody='';

/////////////

//require_once("./phdsp/chk_secure.php");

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




if ($q0111 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0111."\n";
}
if ($q0112 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0112."\n";
}
if ($q0113 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0113."\n";
}
if ($q0114 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0114."\n";
}
if ($q0115 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0115."\n";
}
if ($q0116 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0116."\n";
}
if ($q0117 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0117."\n";
}
if ($q0118 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0118."\n";
}
if ($q0119 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0119."\n";
}
if ($q0120 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0120."\n";
}
if ($q0121 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0121."\n";
}
if ($q0122 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0122."\n";
}
if ($q0123 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0123."\n";
}
if ($q0124 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0124."\n";
}
if ($q0201 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0201."\n";
}
if ($q0202 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0202."\n";
}
if ($q0203 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0203."\n";
}
if ($q0204 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0204."\n";
}
if ($q0205 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0205."\n";
}
if ($q0206 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0206."\n";
}
if ($q0207 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0207."\n";
}
if ($q0208 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0208."\n";
}
if ($q0209 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0209."\n";
}
if ($q0210 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0210."\n";
}
if ($q0211 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0211."\n";
}
if ($q0212 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0212."\n";
}
if ($q0213 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0213."\n";
}
if ($q0214 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0214."\n";
}
if ($q0215 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0215."\n";
}
if ($q0216 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0216."\n";
}
if ($q0217 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0217."\n";
}
if ($q0218 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0218."\n";
}
if ($q0219 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0219."\n";
}
if ($q0220 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0220."\n";
}
if ($q0501 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0501."\n";
}
if ($q0502 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0502."\n";
}
if ($q0503 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0503."\n";
}
if ($q0504 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0504."\n";
}
if ($q0505 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0505."\n";
}
if ($q0506 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0506."\n";
}
if ($q0507 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0507."\n";
}
if ($q0601 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0601."\n";
}
if ($q0602 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0602."\n";
}
if ($q0603 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0603."\n";
}
if ($q0604 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0604."\n";
}
if ($q0605 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0605."\n";
}
if ($q0606 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0606."\n";
}
if ($q0607 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0607."\n";
}
if ($q0801 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0801."\n";
}
if ($q0802 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0802."\n";
}
if ($q0803 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0803."\n";
}
if ($q0804 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0804."\n";
}
if ($q0805 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0805."\n";
}
if ($q0901 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0901."\n";
}
if ($q0902 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0902."\n";
}
if ($q0903 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0903."\n";
}
if ($q0904 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0904."\n";
}
if ($q0905 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0905."\n";
}
if ($q0906 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0906."\n";
}
if ($q0907 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0907."\n";
}
if ($q0908 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0908."\n";
}
if ($q0909 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0909."\n";
}
if ($q0910 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0910."\n";
}
if ($q0911 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0911."\n";
}
if ($q0912 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0912."\n";
}
if ($q0913 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0913."\n";
}
if ($q0914 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0914."\n";
}
if ($q0915 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0915."\n";
}
if ($q0916 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0916."\n";
}
if ($q0917 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0917."\n";
}
if ($q0918 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0918."\n";
}
if ($q0919 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0919."\n";
}
if ($q0920 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0920."\n";
}
if ($q0921 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0921."\n";
}
if ($q0922 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0922."\n";
}
if ($q0923 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0923."\n";
}
if ($q0924 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0924."\n";
}
if ($q0925 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0925."\n";
}
if ($q0926 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0926."\n";
}
if ($q0927 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0927."\n";
}
if ($q0928 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0928."\n";
}
if ($q0929 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0929."\n";
}
if ($q0930 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0930."\n";
}
if ($q0931 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0931."\n";
}
if ($q0932 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0932."\n";
}
if ($q0933 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0933."\n";
}
if ($q0934 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0934."\n";
}
if ($q0935 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0935."\n";
}
if ($q0936 != ""){
	$mbody .= ""."\n";
	$mbody .= $q0936."\n";
}
if ($q1001 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1001."\n";
}
if ($q1002 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1002."\n";
}
if ($q1003 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1003."\n";
}
if ($q1004 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1004."\n";
}
if ($q1005 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1005."\n";
}
if ($q1006 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1006."\n";
}
if ($q1007 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1007."\n";
}
if ($q1008 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1008."\n";
}
if ($q1009 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1009."\n";
}
if ($q1010 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1010."\n";
}
if ($q1011 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1011."\n";
}
if ($q1101 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1101."\n";
}
if ($q1102 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1102."\n";
}
if ($q1103 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1103."\n";
}
if ($q1104 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1104."\n";
}
if ($q1105 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1105."\n";
}
if ($q1106 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1106."\n";
}
if ($q1107 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1107."\n";
}
if ($q1108 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1108."\n";
}
if ($q1201 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1201."\n";
}
if ($q1202 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1202."\n";
}
if ($q1203 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1203."\n";
}
if ($q1204 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1204."\n";
}
if ($q1301 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1301."\n";
}
if ($q1302 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1302."\n";
}
if ($q1303 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1303."\n";
}
if ($q1304 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1304."\n";
}
if ($q1401 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1401."\n";
}
if ($q1402 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1402."\n";
}
if ($q1403 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1403."\n";
}
if ($q1404 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1404."\n";
}
if ($q1405 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1405."\n";
}
if ($q1501 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1501."\n";
}
if ($q1502 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1502."\n";
}
if ($q1503 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1503."\n";
}
if ($q1504 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1504."\n";
}
if ($q1505 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1505."\n";
}
if ($q1506 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1506."\n";
}
if ($q1507 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1507."\n";
}
if ($q1508 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1508."\n";
}
if ($q1509 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1509."\n";
}
if ($q1601 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1601."\n";
}
if ($q1602 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1602."\n";
}
if ($q1603 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1603."\n";
}
if ($q1604 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1604."\n";
}
if ($q1701 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1701."\n";
}
if ($q1702 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1702."\n";
}
if ($q1703 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1703."\n";
}
if ($q1704 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1704."\n";
}
if ($q1705 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1705."\n";
}
if ($q1706 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1706."\n";
}
if ($q1707 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1707."\n";
}
if ($q1708 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1708."\n";
}
if ($q1801 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1801."\n";
}
if ($q1802 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1802."\n";
}
if ($q1803 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1803."\n";
}
if ($q1804 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1804."\n";
}
if ($q1805 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1805."\n";
}
if ($q1806 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1806."\n";
}
if ($q1807 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1807."\n";
}
if ($q1808 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1808."\n";
}
if ($q1809 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1809."\n";
}
if ($q1810 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1810."\n";
}
if ($q1821 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1821."\n";
}
if ($q1822 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1822."\n";
}
if ($q1823 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1823."\n";
}
if ($q1824 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1824."\n";
}
if ($q1825 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1825."\n";
}
if ($q1826 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1826."\n";
}
if ($q1827 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1827."\n";
}
if ($q1828 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1828."\n";
}
if ($q1829 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1829."\n";
}
if ($q1830 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1830."\n";
}
if ($q1831 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1831."\n";
}
if ($q1832 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1832."\n";
}
if ($q1833 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1833."\n";
}
if ($q1901 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1901."\n";
}
if ($q1902 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1902."\n";
}
if ($q1903 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1903."\n";
}
if ($q1904 != ""){
	$mbody .= ""."\n";
	$mbody .= $q1904."\n";
}
if ($q2001 != ""){
	$mbody .= ""."\n";
	$mbody .= $q2001."\n";
}
if ($q2002 != ""){
	$mbody .= ""."\n";
	$mbody .= $q2002."\n";
}
if ($q2003 != ""){
	$mbody .= ""."\n";
	$mbody .= $q2003."\n";
}
if ($q2101 != ""){
	$mbody .= ""."\n";
	$mbody .= $q2101."\n";
}
if ($q2102 != ""){
	$mbody .= ""."\n";
	$mbody .= $q2102."\n";
}
if ($q2103 != ""){
	$mbody .= ""."\n";
	$mbody .= $q2103."\n";
}
if ($q2104 != ""){
	$mbody .= ""."\n";
	$mbody .= $q2104."\n";
}
if ($q2105 != ""){
	$mbody .= ""."\n";
	$mbody .= $q2105."\n";
}
if ($q2106 != ""){
	$mbody .= ""."\n";
	$mbody .= $q2106."\n";
}
if ($q2201 != ""){
	$mbody .= ""."\n";
	$mbody .= $q2201."\n";
}
if ($q2202 != ""){
	$mbody .= ""."\n";
	$mbody .= $q2202."\n";
}
if ($q2203 != ""){
	$mbody .= ""."\n";
	$mbody .= $q2203."\n";
}
if ($q2204 != ""){
	$mbody .= ""."\n";
	$mbody .= $q2204."\n";
}
if ($q2205 != ""){
	$mbody .= ""."\n";
	$mbody .= $q2205."\n";
}
if ($q2206 != ""){
	$mbody .= ""."\n";
	$mbody .= $q2206."\n";
}


//$htmlbody .= $Hname."様<br />\n";


//$htmlbody .= "<br />\n";
//$htmlbody .= "<br />\n";

//Q&Aの説明です。
$email='vs@anetm.com';
$from='ainetmakoto@gmail.com';
$fromname='山之内薬局';
$to=$email;
$subject='お問い合わせ有難うございます';
$Mailbody='';
$attachfile='';

	$Mailbody .= "プラットフォーム\n";
	$Mailbody .= "$Remote_addr\n";
//	#$Mailbody .= "$Http_referer\n";
	$Mailbody .= "$Http_user_agent\n";
 
	$Mailbody .= "\n";

	$mbody .= "\n";


	mail_batmail($from, $fromname, $to, $subject, $Mailbody, $attachfile);

echo "mail_batmail ok\n";

exit;




	$email=COV_TRIMSTR($email);


	if(strlen($email) == 0){
		$InputErrMsg1 = "あなたのｅ‐ｍａｉｌアドレスを入力してください。";
		DSP_INPUTERRMSG();
	}


	$email=COV_SINGQSTR($email);




	if (strlen($email) == 0 ) {
		$InputErrMsg1 = "メールアドレスを入力してください。";
		//$InputErrMsg2 = "入力されるようお願いします。";
		DSP_INPUTERRMSG();
	}





















































































































//////メール送信

	//require_once("./phmail/mail_retpass.php");
	//mail_retpass($Email,$Hname,$url,$MembID,$Pass,$Email);

	require_once("./phmail/mail_batmail.php");

$from='ainetmakoto@gmail.com';
$fromname='アイネットマコト(Ainetmakoto)';
$to=$email;
$subject='お問い合わせ有難うございます';
$Mailbody='';
$attachfile='';


	$Mailbody = "  $cmpname \n";
	$Mailbody .= "  $simei 様 \n";
	$Mailbody .= "\n";
	$Mailbody .= "こちらは、アイネットマコト(Ainetmakoto) の鶴丸と申します。\n";
	$Mailbody .= "\n";
	$Mailbody .= "お問い合わせありがとうございました。 \n";
	$Mailbody .= "このメールは、お問い合わせの控えとなっております。\n";
	$Mailbody .= "\n";
	$Mailbody .= "・・・‥‥……━━━━━━━━━\n";
	$Mailbody .= "●お客様送信日付： $now \n";
	$Mailbody .= "\n";
	$Mailbody .= "●お客様会社名： $cmpname \n";
	$Mailbody .= "●お客様お名前： $simei \n";
	$Mailbody .= "●お客様メールアドレス： $email \n";
	$Mailbody .= "●お客様電話番号： $telno \n";

	$Mailbody .= "\n";
	$Mailbody .= "●ご希望の内容\n";
	$Mailbody .= "★プラットホーム(iOS)\n";

	$Mailbody .= $nmq01."\n";

	$Mailbody .= "\n";
	$Mailbody .= "★プラットホーム(Android)\n";

	$Mailbody .= $nmq02."\n";

	$Mailbody .= "\n";
	$Mailbody .= "★画面の向き\n";

	$Mailbody .= $nmq03."\n";

	$Mailbody .= "\n";
	$Mailbody .= "★デザイン\n";

	$Mailbody .= $nmq04."\n";

	$Mailbody .= "\n";
	$Mailbody .= "★アプリの仕様や企画\n";

	$Mailbody .= $nmq05."\n";

	$Mailbody .= "\n";
	$Mailbody .= "★アプリの配布形態\n";

	$Mailbody .= $nmq06."\n";

	$Mailbody .= "\n";
	$Mailbody .= "★搭載する機能\n";



	$Mailbody .= $riyousuru."\n";

	$Mailbody .= "\n";
	$Mailbody .= "★搭載しない機能\n";

	$Mailbody .= $riyousinai."\n";

	$Mailbody .= "\n";
	$Mailbody .= "\n";
	$Mailbody .= "●詳細：$naiyo \n";
	$Mailbody .= "\n";


	$Mailbody .= "★ストアでの販売価格帯\n";
	$Mailbody .= "$storeprice \n";
	$Mailbody .= "\n";
	$Mailbody .= "★参考、または競合アプリ\n";
	$Mailbody .= "$appname2 \n";
	$Mailbody .= "\n";

	$Mailbody .= "\n";
	$Mailbody .= "●お見積金額:".$mt02."万円\n";
	$Mailbody .= "\n";
	$Mailbody .= "概算です。\n";

	$Mailbody .= "━━━━━━━━━……‥‥・・・\n";
	$Mailbody .= "後程、担当者よりご連絡をさせて頂きます。\n";
	$Mailbody .= "２営業日以内に、当方より連絡がない場合は、再度お問い合わせ下さい。\n";
	$Mailbody .= "\n";
	$Mailbody .= "大変お手数をおかけ致します。\n";
	$Mailbody .= "\n";
	$Mailbody .= "\n";
	$Mailbody .= "・・・‥‥……━━━━━━━━━\n";
	$Mailbody .= "アイネットマコト (Ainetmakoto)\n";
	$Mailbody .= "https://www.anetm.com/jt/\n";
	$Mailbody .= "━━━━━━━━━……‥‥・・・\n";


$Remote_addr = $_SERVER['REMOTE_ADDR'];
$Http_referer = $_SERVER['HTTP_REFERER'];
$Http_user_agent = $_SERVER['HTTP_USER_AGENT'];



	$Mailbody .= "プラットフォーム\n";
	$Mailbody .= "$Remote_addr\n";
//	#$Mailbody .= "$Http_referer\n";
	$Mailbody .= "$Http_user_agent\n";
 
	$Mailbody .= "\n";


	mail_batmail($from, $fromname, $to, $subject, $Mailbody, $attachfile);






$to='ainetmakoto@gmail.com';

	$Mailbody = "  $cmpname \n";
	$Mailbody .= "  $simei 様 \n";
	$Mailbody .= "\n";
	$Mailbody .= "こちらは、アイネットマコト(Ainetmakoto) の鶴丸と申します。\n";
	$Mailbody .= "\n";
	$Mailbody .= "お問い合わせありがとうございました。 \n";
	$Mailbody .= "このメールは、お問い合わせの控えとなっております。\n";
	$Mailbody .= "\n";
	$Mailbody .= "・・・‥‥……━━━━━━━━━\n";
	$Mailbody .= "●お客様送信日付： $now \n";
	$Mailbody .= "\n";
	$Mailbody .= "●お客様会社名： $cmpname \n";
	$Mailbody .= "●お客様お名前： $simei \n";
	$Mailbody .= "●お客様メールアドレス： $email \n";
	$Mailbody .= "●お客様電話番号： $telno \n";

	$Mailbody .= "\n";
	$Mailbody .= "●ご希望の内容\n";
	$Mailbody .= "★プラットホーム(iOS)\n";

	$Mailbody .= $nmq01."\n";

	$Mailbody .= "\n";
	$Mailbody .= "★プラットホーム(Android)\n";

	$Mailbody .= $nmq02."\n";

	$Mailbody .= "\n";
	$Mailbody .= "★画面の向き\n";

	$Mailbody .= $nmq03."\n";

	$Mailbody .= "\n";
	$Mailbody .= "★デザイン\n";

	$Mailbody .= $nmq04."\n";

	$Mailbody .= "\n";
	$Mailbody .= "★アプリの仕様や企画\n";

	$Mailbody .= $nmq05."\n";

	$Mailbody .= "\n";
	$Mailbody .= "★アプリの配布形態\n";

	$Mailbody .= $nmq06."\n";

	$Mailbody .= "\n";
	$Mailbody .= "★搭載する機能\n";



	$Mailbody .= $riyousuru."\n";

	$Mailbody .= "\n";
	$Mailbody .= "★搭載しない機能\n";

	$Mailbody .= $riyousinai."\n";

	$Mailbody .= "\n";
	$Mailbody .= "\n";
	$Mailbody .= "●詳細：$naiyo \n";
	$Mailbody .= "\n";


	$Mailbody .= "★ストアでの販売価格帯\n";
	$Mailbody .= "$storeprice \n";
	$Mailbody .= "\n";
	$Mailbody .= "★参考、または競合アプリ\n";
	$Mailbody .= "$appname2 \n";
	$Mailbody .= "\n";

	$Mailbody .= "\n";
	$Mailbody .= "●お見積金額:".$mt02."万円\n";
	$Mailbody .= "\n";
	$Mailbody .= "概算です。\n";
	$Mailbody .= "\n";
	$Mailbody .= "━━━━━━━━━……‥‥・・・\n";
	$Mailbody .= "後程、担当者よりご連絡をさせて頂きます。\n";
	$Mailbody .= "２営業日以内に、当方より連絡がない場合は、再度お問い合わせ下さい。\n";
	$Mailbody .= "\n";
	$Mailbody .= "大変お手数をおかけ致します。\n";
	$Mailbody .= "\n";
	$Mailbody .= "\n";
	$Mailbody .= "・・・‥‥……━━━━━━━━━\n";
	$Mailbody .= "アイネットマコト (Ainetmakoto)\n";
	$Mailbody .= "https://www.anetm.com/jt/\n";
	$Mailbody .= "\n";
	$Mailbody .= "━━━━━━━━━━━━━━━━━━━━━━……‥‥・・・\n";
	$Mailbody .= "プラットフォーム\n";
	$Mailbody .= "$Remote_addr\n";
	#$Mailbody .= "$Http_referer\n";
	$Mailbody .= "$Http_user_agent\n";

	mail_batmail($from, $fromname, $to, $subject, $Mailbody, $attachfile);


	$htmlbody .= "        <div align=\"center\"><br>\n";
	$htmlbody .= "          <br>\n";
	$htmlbody .= "          <font size=\"3\" color=\"#009966\"><b><font size=\"4\">山之内薬局：お問い合わせありがとうございました。</font></b></font><br>\n";
	$htmlbody .= "          <br>\n";
	$htmlbody .= "        <p><font color=\"#FF66CC\">お問い合わせ情報の控えメールを（$Email）宛てに送信いたしました。</font><br>\n";
	$htmlbody .= "      <font size=\"2\">※メールが届かない場合は、メールアドレスが間違っている可能\性があります。</font><br>\n";
	$htmlbody .= "      <font size=\"2\">お手数ですが、もう一度ご確認ください。（通常は、数分で届きます）</font>\n";
	$htmlbody .= "      <br>\n";
	$htmlbody .= "          <br>\n";
	$htmlbody .= "          <br>\n";
	//$htmlbody .= "          <a href=\"index.htm\">戻る</a><br>\n";
	$htmlbody .= "          <br>\n";
	$htmlbody .= "        </div>\n";



$htmlbody .= "<br />\n";
$htmlbody .= "<br />\n";



///////////////////////////////////////////////////////////////////////////

$htmlheaddatatitle='詳細ページ';
require("$PCMOJPATH/phdsp/mbuserhead.php");
require("$PCMOJPATH/phdsp/mbuserfutta.php");

//携帯版ユーザーヘッダ
$htmldatas .= $htmlheaddatas;

$htmldatas .= $htmlbody;

//携帯版ユーザーフッタ
$htmldatas .= $htmlfuttadatas;

echo $htmldatas ;


?>
