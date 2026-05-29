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
            <h2 class="cntr">TERMS OF SERVICE</h2>
            
            <hr>
            <div id="sub_page_title">
            第１条（本規約）
            </div>
            <div id="sub_page_word">
            株式会社 スリーアンダーパー（以下「当社」とします）は、当社が提供する「anetm.com」（以下「本サービス」とします）について、本サービスを利用するお客様（以下「会員」とします）が本サービスの機能を利用するにあたり、以下の通り利用規約（以下「本規約」とします）を定めます。
            </div>
            <div id="sub_page_title">
            第２条（本規約の変更）
            </div>
            <div id="sub_page_word">
            当社は、必要と判断した際に、会員の承諾なしに本規約の変更ができるものとします。なお、この場合、本サービスの利用条件は変更後の本規約に基づくものとします。本規約の変更は、オンラインまたは当社が別途定める方法でに公表します。変更後の本規約は、当社が公表した時点から効力を生じるものとします。
            </div>
            <div id="sub_page_title">
            第３条（サイト利用について）
            </div>
            <div id="sub_page_word">
            会員様が本サービスをご利用頂いた時点で、本会員規約の内容に同意したものとみなします。会員は、当社および当社の提携事業者が本サービスを提供するために必要な範囲において、登録情報を取得し利用することに同意します。なお、本サービスは、100%ご予約を保障するものでは、ございませんのでご了承頂きます。
            </div>
            <div id="sub_page_title">
            第４条（サイト利用の拒否）
            </div>
            <div id="sub_page_word">
            当社は、サイト利用希望者が、以下の各号のいずれかの事由に該当する場合は、当該登録希望者の会員登録を拒否することができるものとします。当社は、会員登録を拒否した場合、その理由を開示しません。
                <ul>
                <li>本規約に違反するおそれ、または違反があると当社が判断した場合</li>
                <li>悪質な予約、度重なるキャンセルが多い場合</li>
                <li>その他、理由の如何をとわず、当社が他の利用者に迷惑になると判断した場合</li>
                </ul>
            </div>
            <div id="sub_page_title">
            第５条（ご予約時IDの管理責任）
            </div>
            <div id="sub_page_word">
            ご予約時IDの利用、管理は会員の自己責任において行うものとします。
会員は、ご予約時IDの第三者への漏洩、利用許諾、貸与、譲渡、名義変更、売買、その他の担保に供するなどの行為をしてはならないものとします。
ご予約時IDの使用によって生じた損害の責任は、会員が負うものとし、当社は一切の責任を負わないものとします。
会員は、ご予約時IDの紛失、盗用、第三者による使用の事実、またはそのおそれがある事実を発見した場合は、ただちにその旨を当社に通知するものとします。
            </div>
            <div id="sub_page_title">
            第６条（損害賠償）
            </div>
            <div id="sub_page_word">
            会員は、本サービスの利用により当社または他者に対して損害を与えた場合、自己の責任と費用をもって損害を賠償するものとします。
            </div>
            <div id="sub_page_title">
            第７条（禁止事項）
            </div>
            <div id="sub_page_word">
            本サービスの利用にあたり、以下の各号のいずれかに該当する行為を禁止します。会員の行為が以下の各号のいずれかに該当すると当社が判断した場合には、事前に通知することなく、当該行為の全部または一部を停止させ、当該違反行為を排除するあらゆる措置を講じることができるものとします。<br>
				<ul>
                <li>当社もしくは他者の著作権、商標権などの知的財産権を侵害する行為</li>
                <li>他者の財産、プライバシーもしくは肖像権を侵害する行為</li>
                <li>当社、本サービスのコンテンツ提供者、その他第三者の名誉もしくは信用を毀損する行為</li>
                <li>本サービスによりアクセス可能な当社または他者の情報を改ざん、消去する行為</li>
                <li>個人情報を、他の会員や第三者に漏洩する行為</li>
                <li>他人になりすまして本サービスを利用する行為</li>
                <li>政治活動、宗教活動、またはそれらにつながる行為あるいは公序良俗に反する行為</li>
                <li>許可なく当社の名称を使用する行為</li>
                <li>会員資格の第三者への利用許諾、貸与、譲渡、売買、その他担保に供する行為</li>
                <li>本サービスの運営を妨害しようとする行為</li>
                <li>本サービスの目的に反し、犯罪に結びつく行為</li>
                <li>その他、理由の如何をとわず当社が不適切と判断する行為</li>
                </ul>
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