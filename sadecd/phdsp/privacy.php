<?php

require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLROM1010.php"); //HTL_ROUMU_KHN
require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_RESERV_KHN
require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLROM1030.php"); //HTL_SVSTIME_KHN
require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLROM1040.php"); //HTL_SVSTYPE_KHN
require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLROM1050.php"); //HTL_USER_KHN

if (strlen($yymd)>0 ){
    
}else{
    $yymd= date("Ymd", strtotime("+0 day"  ));
}

$daystrparam=$yymd;
$daystrnowfull= date("Y/m/d", strtotime("$yymd"  ));


//勤怠の表示順
//適用は、勤怠のトップページの一覧のみ
//GPS位置情報は、距離が近い順、キーワード検索は絞り込みなので対象外
//$targetstrymd= date("Ymd", strtotime("-3 day"  )); //３日前からの予約件数
//$targetstrymd= date("Ymd", strtotime("+2 day"  )); //２日先からの予約件数
$targetstrymd= date("Ymd", strtotime("+0 day"  )); //本日からの予約件数
$targetstrymd= $yymd; //選択日付での予約件数
$sorttype=4;  //予約アクセスが多い順
$selectfromtype  = "htl_roumu_khn.roumu_khn_id,roumuname,roumunamekana,roumujtelno,roumuhtelno,roumuemail,roumuzip,roumuadr1,roumuadr2,roumuadr3,roumugrp,roumuarea,roumupict,roumucmnt,roumulat,roumulon,count(*) as dspno";
$selectfromgroup = "htl_roumu_khn.roumu_khn_id,roumuname,roumunamekana,roumujtelno,roumuhtelno,roumuemail,roumuzip,roumuadr1,roumuadr2,roumuadr3,roumugrp,roumuarea,roumupict,roumucmnt,roumulat,roumulon";
//$selectfromjoin  = "htl_roumu_khn left outer join htl_reserv_khn on htl_roumu_khn.roumu_khn_id=htl_reserv_khn.roumu_khn_id and htl_reserv_khn.strymd >= '$targetstrymd'";
$selectfromjoin  = "htl_roumu_khn left outer join htl_reserv_khn on htl_roumu_khn.roumu_khn_id=htl_reserv_khn.roumu_khn_id and htl_reserv_khn.strymd = '$targetstrymd'";
$selectfromorder = "dspno desc";
$selectfromkensak = "htl_roumu_khn.sts='10'";


require("$PCMOJPATH/phdsp/chk_roumulist.php");
require("$PCMOJPATH/phdsp/chk_roumudtl.php");

$calref = 'sc=dsp_top';

require("$PCMOJPATH/phdsp/dsp_head.php");

?>






<!--global_menu-->    
<div id="container">
    <section>
        <article>
            <h2 class="cntr">PRIVACY POLICY</h2>
            
            <hr>  
            <div id="sub_page_word">
            株式会社 スリーアンダーパー（以下「当社」）は、以下のとおり個人情報保護方針を定め、個人情報保護の仕組みを構築し、全従業員に個人情報保護の重要性の認識と取組みを徹底させることにより、個人情報の保護を推進致します。
            </div>
            <div id="sub_page_title">
            個人情報の管
            </div>
            <div id="sub_page_word">
            当社は、お客さまの個人情報を正確かつ最新の状態に保ち、個人情報への不正アクセス・紛失・破損・改ざん・漏洩などを防止するため、セキュリティシステムの維持・管理体制の整備・社員教育の徹底等の必要な措置を講じ、安全対策を実施し個人情報の厳重な管理を行ないます。
            </div>
            <div id="sub_page_title">
            個人情報の利用目的
            </div>
            <div id="sub_page_word">
            お客さまからお預かりした個人情報は、当社からのご連絡や業務のご案内やご質問に対する回答として、電子メールや資料のご送付に利用いたします。
            </div>
            <div id="sub_page_title">
            個人情報の第三者への開示・提供の禁止
            </div>
            <div id="sub_page_word">
            当社は、お客さまよりお預かりした個人情報を適切に管理し、次のいずれかに該当する場合を除き、個人情報を第三者に開示いたしません。
            <ul>
            <li>お客さまの同意がある場合</li>
            <li>お客さまが希望されるサービスを行なうために当社が業務を委託する業者に対して開示する場合</li>
            <li>法令に基づき開示することが必要である場合</li>
            </ul>
            </div>
            <div id="sub_page_title">
            個人情報の安全対策
            </div>
            <div id="sub_page_word">
            当社は、個人情報の正確性及び安全性確保のために、セキュリティに万全の対策を講じています。
            </div>
            <div id="sub_page_title">
            ご本人の照会
            </div>
            <div id="sub_page_word">
            お客さまがご本人の個人情報の照会・修正・削除などをご希望される場合には、ご本人であることを確認の上、対応させていただきます。
            </div>
            <div id="sub_page_title">
            法令、規範の遵守と見直し
            </div>
            <div id="sub_page_word">
            当社は、保有する個人情報に関して適用される日本の法令、その他規範を遵守するとともに、本ポリシーの内容を適宜見直し、その改善に努めます。
            </div>
            <div id="sub_page_title">
            お問い合せ
            </div>
            <div id="sub_page_word">
            当社の個人情報の取扱に関するお問い合せは下記までご連絡ください。<br>
株式会社 スリーアンダーパー<br>
〒812-0017<br>
福岡市博多区美野島2-7-7-802<br>
TEL:XXX-XXX-XXXX FAX:XXX-XXX-XXXX<br>
Mail:info@example.co.jp<br>
            </div>
            <hr>
        </article>
    </section>
</div><!--container_end-->
    

    					
</div><!--container_end-->
    <script src="js/scripts-futta.js"></script>

<?php


require("$PCMOJPATH/phdsp/dsp_futta.php");
?>