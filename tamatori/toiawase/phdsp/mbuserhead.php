<?php
//携帯版ユーザーヘッダ
$htmlheaddatas ='';

$htmlheaddatas .= "";




$htmlheaddatas .= "<!DOCTYPE html PUBLIC \"-//W3C//DTD XHTML 1.0 Strict//EN\" \"http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd\">\n";
$htmlheaddatas .= "<html>\n";
$htmlheaddatas .= "<head>\n";
$htmlheaddatas .= "<meta http-equiv=\"content-type\" content=\"text/html; charset=UTF-8\"/>\n";
$htmlheaddatas .= "<meta name=\"description\" content=\"\">\n";
$htmlheaddatas .= "<meta name=\"keywords\" content=\"Android,\">\n";




//ユーザーエージェントに Android か DoCoMo が含まれている必要がある
$ua=$_SERVER['HTTP_USER_AGENT'];  

if((strpos($ua,'DoCoMo')>0)||(strpos($ua,'Android')>0)) {  
//    header("Location:iphonetop.php");  
//    exit();  

//iPhone / Smartphone
$htmlheaddatas .= "<meta name=\"viewport\" content=\"width=320, initial-scale=1.0, user-scalable=yes, maximum-scale=2.0, minimum-scale=1.0, \">\n"; 

}else if((strpos($ua,'DoCoMo')>0)||(strpos($ua,'iPhone;')>0)) {  
//    header("Location:iphonetop.php");  
//    exit();  

//iPhone / Smartphone
$htmlheaddatas .= "<meta name=\"viewport\" content=\"width=320, initial-scale=1.0, user-scalable=yes, maximum-scale=2.0, minimum-scale=1.0, \">\n"; 

}else if((strpos($ua,'DoCoMo')>0)||(strpos($ua,'iPod touch;')>0)) {  
//    header("Location:iphonetop.php");  
//    exit();  

//iPhone / Smartphone
$htmlheaddatas .= "<meta name=\"viewport\" content=\"width=320, initial-scale=1.0, user-scalable=yes, maximum-scale=2.0, minimum-scale=1.0, \">\n"; 

}else if((strpos($ua,'DoCoMo')>0)||(strpos($ua,'iPad;')>0)) {  
//    header("Location:iphonetop.php");  
//    exit();  

//iPad / Tabret
$htmlheaddatas .= "<meta name=\"viewport\" content=\"width=320, initial-scale=2.0, user-scalable=yes, maximum-scale=2.0, minimum-scale=1.0, \">\n"; 

}else if((strpos($ua,'DoCoMo')>0)||(strpos($ua,'iOS')>0)) {  
//    header("Location:iphonetop.php");  
//    exit();  

//iPhone / Smartphone
$htmlheaddatas .= "<meta name=\"viewport\" content=\"width=320, initial-scale=1.0, user-scalable=yes, maximum-scale=2.0, minimum-scale=1.0, \">\n"; 


}else if((strpos($ua,'DoCoMo')>0)||(strpos($ua,'Tizen')>0)) {  
//    header("Location:tizentop.php");  
//    exit();  

//iPhone / Smartphone
$htmlheaddatas .= "<meta name=\"viewport\" content=\"width=320, initial-scale=1.0, user-scalable=yes, maximum-scale=2.0, minimum-scale=1.0, \">\n"; 

}



$htmlheaddatas .= "<title>山之内薬局</title>\n";
$htmlheaddatas .= "</head>\n";

$htmlheaddatas .= "<body leftmargin=\"0\" topmargin=\"0\">\n";
$htmlheaddatas .= "<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\" height=\"100%\">\n";


$htmlheaddatas .= " <tr>\n";
$htmlheaddatas .= "  <td valign=\"top\" >\n";

$htmlheaddatas .= "<br />\n";

/* 



?>
