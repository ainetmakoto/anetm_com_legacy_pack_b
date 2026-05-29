<?php

if (strlen($yymd)>0 ){
}else{
    $yymd= date("Ymd", strtotime("+0 day"  ));
}

$daystrparam=$yymd;
$daystrnowfull= date("Y/m/d", strtotime("$yymd"  ));

//require("$PCMOJPATH/phdsp/chk_roumulist.php");
//require("$PCMOJPATH/phdsp/chk_roumudtl.php");

$calref = 'sc=dsp_top';

require("$PCMOJPATH/phdsp/dsp_head.php");


?>

<script type="text/javascript">  
function switchDisplay(btncls,btnmenu,btnhid){  
    if(document.getElementById(btnhid).value == "Close"){  
        document.getElementById(btncls).value = "＋";  
        document.getElementById(btnmenu).style.display = "none";  
        document.getElementById(btnhid).value = "Open"  
    }else{  
        document.getElementById(btncls).value = "－";  
        document.getElementById(btnmenu).style.display = "block";  
        document.getElementById(btnhid).value = "Close"  
    }  
}  
</script>  

	<main>
		<div>
			<h1>北海道</h1>
		</div>
		<div>
			<input type="button" id="btn_erea_01" value="＋" onclick="switchDisplay('btn_erea_01','erea_menu_01','btn_erea_01_click');">
		</div>
		<div id="erea_menu_01" style="display:none;">
			<div>
			<p>北海道</p>
			<p>メニュー２</p>
			<p>メニュー３</p>
			</div>
		</div>
	</main>
	<span>
		<input type="hidden" id="btn_erea_01_click" value="Open">
	</span>



<ul class="syncer-acdn-parent">
	<li><p><a class="syncer-acdn" data-target="syncer-acdn-03">北海道</a></p>
		<ul id="syncer-acdn-03" class="syncer-acdn-child">
			<li><a href="#syncer-acdn-01">北海道</a></li>
		</ul>
	</li>
	<li><p><a class="syncer-acdn" data-target="syncer-acdn-04">東北</a></p>
		<ul id="syncer-acdn-04" class="syncer-acdn-child">
			<li><a href="#syncer-acdn-02">青森県</a></li>
			<li><a href="#syncer-acdn-02">岩手県</a></li>
			<li><a href="#syncer-acdn-02">秋田県</a></li>
			<li><a href="#syncer-acdn-02">宮城県</a></li>
			<li><a href="#syncer-acdn-02">山形県</a></li>
			<li><a href="#syncer-acdn-02">福島県</a></li>
		</ul>
	</li>
	<li><p><a class="syncer-acdn" data-target="syncer-acdn-05">関東</a></p>
		<ul id="syncer-acdn-05" class="syncer-acdn-child">
			<li><a href="#syncer-acdn-03">茨城県</a></li>
			<li><a href="#syncer-acdn-03">栃木県</a></li>
			<li><a href="#syncer-acdn-03">群馬県</a></li>
			<li><a href="#syncer-acdn-03">埼玉県</a></li>
			<li><a href="#syncer-acdn-03">千葉県</a></li>
			<li><a href="#syncer-acdn-03">東京都</a></li>
			<li><a href="#syncer-acdn-03">神奈川県</a></li>
		</ul>
	</li>
	<li><p><a class="syncer-acdn" data-target="syncer-acdn-06">中部</a></p>
		<ul id="syncer-acdn-06" class="syncer-acdn-child">
			<li><a href="#syncer-acdn-04">山梨県</a></li>
			<li><a href="#syncer-acdn-04">長野県</a></li>
			<li><a href="#syncer-acdn-04">新潟県</a></li>
			<li><a href="#syncer-acdn-04">富山県</a></li>
			<li><a href="#syncer-acdn-04">石川県</a></li>
			<li><a href="#syncer-acdn-04">福井県</a></li>
			<li><a href="#syncer-acdn-04">静岡県</a></li>
			<li><a href="#syncer-acdn-04">岐阜県</a></li>
		</ul>
	</li>
	<li><p><a class="syncer-acdn" data-target="syncer-acdn-07">近畿</a></p>
		<ul id="syncer-acdn-07" class="syncer-acdn-child">
			<li><a href="#syncer-acdn-05">三重県</a></li>
			<li><a href="#syncer-acdn-05">滋賀県</a></li>
			<li><a href="#syncer-acdn-05">京都県</a></li>
			<li><a href="#syncer-acdn-05">大阪県</a></li>
			<li><a href="#syncer-acdn-05">兵庫県</a></li>
			<li><a href="#syncer-acdn-05">奈良県</a></li>
			<li><a href="#syncer-acdn-05">和歌山県</a></li>
		</ul>
	</li>
	<li><p><a class="syncer-acdn" data-target="syncer-acdn-08">中国</a></p>
		<ul id="syncer-acdn-08" class="syncer-acdn-child">
			<li><a href="#syncer-acdn-06">鳥取県</a></li>
			<li><a href="#syncer-acdn-06">島根県</a></li>
			<li><a href="#syncer-acdn-06">岡山県</a></li>
			<li><a href="#syncer-acdn-06">広島県</a></li>
			<li><a href="#syncer-acdn-06">山口県</a></li>
		</ul>
	</li>
	<li><p><a class="syncer-acdn" data-target="syncer-acdn-09">四国</a></p>
		<ul id="syncer-acdn-09" class="syncer-acdn-child">
			<li><a href="#syncer-acdn-07">香川県</a></li>
			<li><a href="#syncer-acdn-07">愛媛県</a></li>
			<li><a href="#syncer-acdn-07">徳島県</a></li>
			<li><a href="#syncer-acdn-07">高知県</a></li>
		</ul>
	</li>
	<li><p><a class="syncer-acdn" data-target="syncer-acdn-10">九州・沖縄</a></p>
		<ul id="syncer-acdn-10" class="syncer-acdn-child">
			<li><a href="#syncer-acdn-08">福岡県</a></li>
			<li><a href="#syncer-acdn-08">佐賀県</a></li>
			<li><a href="#syncer-acdn-08">長崎県</a></li>
			<li><a href="#syncer-acdn-08">熊本県</a></li>
			<li><a href="#syncer-acdn-08">大分県</a></li>
			<li><a href="#syncer-acdn-08">宮崎県</a></li>
			<li><a href="#syncer-acdn-08">鹿児島県</a></li>
			<li><a href="#syncer-acdn-08">沖縄県</a></li>
		</ul>
	</li>
</ul>




<?php

require("$PCMOJPATH/phdsp/dsp_futta.php");
?>