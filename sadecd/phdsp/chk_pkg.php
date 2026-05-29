<?php

//パッケージ切り分け
//       	$CENTERNAME       = $_SESSION['CENTERNAME'];
//       	$CENTERPKGTAIKIN  = $_SESSION['CENTERPKGTAIKIN'];
//       	$CENTERPKGRMT     = $_SESSION['CENTERPKGRMT'];
//
//	$CENTERPKGTAIKINSTAYMD = $_SESSION['CENTERPKGTAIKINSTAYMD'];
//	$CENTERPKGTAIKINENDYMD = $_SESSION['CENTERPKGTAIKINENDYMD'];
//	$CENTERPKGRMTSTAYMD    = $_SESSION['CENTERPKGRMTSTAYMD'];
//	$CENTERPKGRMTENDYMD    = $_SESSION['CENTERPKGRMTENDYMD'];
//
//パッケージ切り分け

$CENTERPKGTAIKINFLG=0;

if ($CENTERPKGTAIKIN == "0"){
//未使用
}else if  ($CENTERPKGTAIKIN == "10"){
//期限付き

	if ($CENTERPKGTAIKINSTAYMD >= ($year.$mon.$mday)
	&& $CENTERPKGTAIKINENDYMD <= ($year.$mon.$mday) ){
	//期間内

		$CENTERPKGTAIKINFLG=1;
	}else{
	//期間外

	}

}else if  ($CENTERPKGTAIKIN == "20"){
//無期限切れによる停止
}else if  ($CENTERPKGTAIKIN == "30"){
//入金待ちによる停止
}else if  ($CENTERPKGTAIKIN == "40"){
//無期限
	$CENTERPKGTAIKINFLG=1;
}






$CENTERPKGRMTFLG=0;

if ($CENTERPKGRMT == "0"){
//未使用
}else if  ($CENTERPKGRMT == "10"){
//期限付き

	if ($CENTERPKGRMTSTAYMD >= ($year.$mon.$mday)
	&& $CENTERPKGRMTENDYMD <= ($year.$mon.$mday) ){
	//期間内

		$CENTERPKGRMTFLG=1;
	}else{
	//期間外

	}

}else if  ($CENTERPKGRMT == "20"){
//無期限切れによる停止
}else if  ($CENTERPKGRMT == "30"){
//入金待ちによる停止
}else if  ($CENTERPKGRMT == "40"){
//無期限
	$CENTERPKGRMTFLG=1;
}


?>