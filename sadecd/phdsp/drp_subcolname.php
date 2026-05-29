<?PHP


	$VColnamedropdown = str_replace('drp_roumu','',$VCdropdownlist);


	$VColnamedropdownname= $VColnamedropdown."_name";
	$$VColnamedropdownname=$val;

//$puthtml .= "text:".$VColname."=".$val."<br>"."\n";
//$puthtml .= "text:".$VColnamedropdownname."=".$$VColnamedropdownname."<br>"."\n";
//$puthtml .= "text:".$kanja_khn_id."=".$Kanjadata_ID."<br>"."\n";
//$puthtml .= "text:".$kensin_khn_id."=".$Kensindata_ID."<br>"."\n";


	//require("./phdsp/".$VCdropdownlist.".php"); //
	require("phdsp/".$VCdropdownlist.".php"); //
	//require "phdsp/drp_roumedrptimehh.php"; //

	$def_selectname='def_'.$VColnamedropdown.'name';





	$VColnameoption = $VColnamedropdown."option";
	$VColnamehelp = $VColnamedropdown."optionhelp";


	$htmlbody .= "<div class=\"form-group\"  $divpadding >\n";
	//$htmlbody .= "	<label $lblstyle>$VFieldsjp</label>\n";
	//$htmlbody .= "<br>\n";
	$htmlbody .= "<select id=\"$VColname"."Select\" class=\"inputfocus\" name=\"$VColname\" style=\"$selectstyle\" >\n";
	$htmlbody .= "    ".$$VColnameoption."\n";
	$htmlbody .= "</select>\n";
	//$htmlbody .= "<br>\n";
	$htmlbody .= "".$$VColnamehelp."\n";

	$defjavacol .= '$'."('#".$VColname."Select option').filter(function(index){";
	$defjavacol .= "	return ".'$'."(this).text() === '".$val."';";
	$defjavacol .= "}).prop('selected', true);";


	$htmlbody .= "$VChelpwordmsg</div>\n";

?>