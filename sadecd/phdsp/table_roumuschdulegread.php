<?PHP

//echo LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php";

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php"); //HTL_ROUMU_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_RESERV_KHN

//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1030.php"); //HTL_SVSTIME_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM2010.php"); //HTL_SVSTYPE_KHN
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1050.php"); //HTL_USER_KHN

//echo "lib";

$htmlbody = '';



$yotei_oncolor='#ff0000';
$yotei_defcolor='#ffffff';
$jisseki_oncolor='#0000ff';
$jisseki_defcolor='#ffffff';

//とある日付のデータを取得します。
//日別データは、オーダーテーブルを日付で抽出してループ表示します。
//$Symdtime = $symd." ".'00:00';
$Symdtime = $symd." ".'09:00';
//$Eymdtime = $symd." ".'23:59';
$symdymdp = date("Y/m/d", strtotime("$symd 1 day"  ));
//$Eymdtime = $symdymdp." ".'23:59';
$Eymdtime = $symdymdp." ".'08:59';

/*
	$htmlbody .= "                            <div class=\"table-responsive\">\n";
	$htmlbody .= "                                <table class=\"table table-striped table-bordered table-hover\" id=\"dataTables-example\">\n";
	$htmlbody .= "                                    <thead>\n";
	$htmlbody .= "                                        <tr>\n";
	//$htmlbody .= "                                            <th></th>\n";
	$htmlbody .= "                                            <th>スケジュール</th>\n";
	$htmlbody .= "                                        </tr>\n";
	$htmlbody .= "                                    </thead>\n";
	$htmlbody .= "                                    <tbody>\n";

*/

/*
	while(1){


	}
*/



//	$htmlbody .= "    <div style=\"padding: 0 0 40px;\">\n";
	$htmlbody .= "        <div id=\"schedule\" class=\"schedule\"></div>\n";
//	$htmlbody .= "        <h3>Log</h3>\n";
//	$htmlbody .= "        <div style=\"padding: 12px 0 0;\">\n";
//	$htmlbody .= "            <pre id=\"logs\">\n";
//	$htmlbody .= "            </pre>\n";
//	$htmlbody .= "        </div>\n";
//	$htmlbody .= "    </div>\n";

/*
	$htmlbody .= "                                    </tbody>\n";
	$htmlbody .= "                                </table>\n";
	$htmlbody .= "\n";
	$htmlbody .= "                        </div>\n";
*/




/*

	$htmljavas .= "    <script type=\"text/javascript\">\n";
	$htmljavas .= "        $(document).ready(function(){\n";
	$htmljavas .= "            var sc = $(\"#schedule\").timeSchedule({\n";
	$htmljavas .= "                startTime: \"07:00\", // schedule start time(HH:ii)\n";
	$htmljavas .= "                endTime: \"21:00\",   // schedule end time(HH:ii)\n";
	$htmljavas .= "                widthTime:60 * 10,  // cell timestamp example 10 minutes\n";
	$htmljavas .= "                timeLineY:60,       // height(px)\n";
	$htmljavas .= "                verticalScrollbar:20,   // scrollbar (px)\n";
	$htmljavas .= "                timeLineBorder:2,   // border(top and bottom)\n";
	$htmljavas .= "                bundleMoveWidth:6,  // width to move all schedules to the right of the clicked time line cell\n";
	$htmljavas .= "                debug:\"#debug\",     // debug string output elements\n";
	$htmljavas .= "                rows : {\n";
	$htmljavas .= "                    '0' : {\n";
	$htmljavas .= "                        title : '山田 太郎',\n";
	$htmljavas .= "                        schedule:[\n";
	$htmljavas .= "                            {\n";
	$htmljavas .= "                                start:'09:00',\n";
	$htmljavas .= "                                end:'12:00',\n";
	$htmljavas .= "                                text:'Text Area',\n";
	$htmljavas .= "                                data:{\n";
	$htmljavas .= "                                }\n";
	$htmljavas .= "                            },\n";
	$htmljavas .= "                            {\n";
	$htmljavas .= "                                start:'11:00',\n";
	$htmljavas .= "                                end:'14:00',\n";
	$htmljavas .= "                                text:'Text Area',\n";
	$htmljavas .= "                                data:{\n";
	$htmljavas .= "                                }\n";
	$htmljavas .= "                            }\n";
	$htmljavas .= "                        ]\n";
	$htmljavas .= "                    },\n";
	$htmljavas .= "                    '1' : {\n";
	$htmljavas .= "                        title : '宝田 花子',\n";
	$htmljavas .= "                        schedule:[\n";
	$htmljavas .= "                            {\n";
	$htmljavas .= "                                start:'16:00',\n";
	$htmljavas .= "                                end:'17:00',\n";
	$htmljavas .= "                                text:'Text Area',\n";
	$htmljavas .= "                                data:{\n";
	$htmljavas .= "                                }\n";
	$htmljavas .= "                            }\n";
	$htmljavas .= "                        ]\n";
	$htmljavas .= "                    }\n";
	$htmljavas .= "                },\n";
	$htmljavas .= "                change: function(node,data){\n";
	//$htmljavas .= "                    $(\"#logs\").append($(\"<div>\").text(\"change event:\" + JSON.stringify(data)));\n";
	$htmljavas .= "                },\n";
	$htmljavas .= "                init_data: function(node,data){\n";
	//$htmljavas .= "                    $(\"#logs\").append($(\"<div>\").text(\"init event:\" + JSON.stringify(data)));\n";
	$htmljavas .= "                },\n";
	$htmljavas .= "                click: function(node,data){\n";
	//$htmljavas .= "                    $(\"#logs\").append($(\"<div>\").text(\"click event:\" + JSON.stringify(data)));\n";
	$htmljavas .= "                },\n";
	$htmljavas .= "                append: function(node,data){\n";
	//$htmljavas .= "                    $(\"#logs\").append($(\"<div>\").text(\"append event:\" + JSON.stringify(data)));\n";
	$htmljavas .= "                },\n";
	$htmljavas .= "                time_click: function(time,data){\n";
	//$htmljavas .= "                    $(\"#logs\").append($(\"<div>\").text(\"time click event:\" + JSON.stringify(data)));\n";
	$htmljavas .= "                },\n";
	$htmljavas .= "            });\n";
	$htmljavas .= "        });\n";
	$htmljavas .= "    </script>\n";

*/




	$htmljavas .= "    <script type=\"text/javascript\">\n";
	$htmljavas .= "        $(document).ready(function(){\n";
	$htmljavas .= "            var sc = $(\"#schedule\").timeSchedule({\n";
	$htmljavas .= "                startTime: \"07:00\", // schedule start time(HH:ii)\n";
	$htmljavas .= "                endTime: \"21:00\",   // schedule end time(HH:ii)\n";
	$htmljavas .= "                widthTime:60 * 60,  // cell timestamp example 10 minutes\n";
	$htmljavas .= "                timeLineY:60,       // height(px)\n";
	$htmljavas .= "                verticalScrollbar:20,   // scrollbar (px)\n";
	$htmljavas .= "                timeLineBorder:2,   // border(top and bottom)\n";
	$htmljavas .= "                bundleMoveWidth:58,  // width to move all schedules to the right of the clicked time line cell\n";
	$htmljavas .= "                debug:\"#debug\",     // debug string output elements\n";
	$htmljavas .= "                rows : {\n";
	$htmljavas .= "                    '0' : {\n";
	$htmljavas .= "                        title : '山田 太郎',\n";
	$htmljavas .= "                        schedule:[\n";
	$htmljavas .= "                            {\n";
	$htmljavas .= "                                start:'09:00',\n";
	$htmljavas .= "                                end:'12:00',\n";
	$htmljavas .= "                                text:'Text Area',\n";
	$htmljavas .= "                                data:{\n";
	$htmljavas .= "                                }\n";
	$htmljavas .= "                            },\n";
	$htmljavas .= "                            {\n";
	$htmljavas .= "                                start:'11:00',\n";
	$htmljavas .= "                                end:'14:00',\n";
	$htmljavas .= "                                text:'Text Area',\n";
	$htmljavas .= "                                data:{\n";
	$htmljavas .= "                                }\n";
	$htmljavas .= "                            }\n";
	$htmljavas .= "                        ]\n";
	$htmljavas .= "                    },\n";
	$htmljavas .= "                    '1' : {\n";
	$htmljavas .= "                        title : '宝田 花子',\n";
	$htmljavas .= "                        schedule:[\n";
	$htmljavas .= "                            {\n";
	$htmljavas .= "                                start:'16:00',\n";
	$htmljavas .= "                                end:'17:00',\n";
	$htmljavas .= "                                text:'Text Area',\n";
	$htmljavas .= "                                data:{\n";
	$htmljavas .= "                                }\n";
	$htmljavas .= "                            }\n";
	$htmljavas .= "                        ]\n";
	$htmljavas .= "                    }\n";
	$htmljavas .= "                },\n";
	$htmljavas .= "                change: function(node,data){\n";
	//$htmljavas .= "                    $(\"#logs\").append($(\"<div>\").text(\"change event:\" + JSON.stringify(data)));\n";
	$htmljavas .= "                },\n";
	$htmljavas .= "                init_data: function(node,data){\n";
	//$htmljavas .= "                    $(\"#logs\").append($(\"<div>\").text(\"init event:\" + JSON.stringify(data)));\n";
	$htmljavas .= "                },\n";
	$htmljavas .= "                click: function(node,data){\n";
	//$htmljavas .= "                    $(\"#logs\").append($(\"<div>\").text(\"click event:\" + JSON.stringify(data)));\n";
	$htmljavas .= "                },\n";
	$htmljavas .= "                append: function(node,data){\n";
	//$htmljavas .= "                    $(\"#logs\").append($(\"<div>\").text(\"append event:\" + JSON.stringify(data)));\n";
	$htmljavas .= "                },\n";
	$htmljavas .= "                time_click: function(time,data){\n";
	//$htmljavas .= "                    $(\"#logs\").append($(\"<div>\").text(\"time click event:\" + JSON.stringify(data)));\n";
	$htmljavas .= "                },\n";
	$htmljavas .= "            });\n";
	$htmljavas .= "        });\n";
	$htmljavas .= "    </script>\n";





	$htmlbody .= $htmljavas;

echo $htmlbody;


$htmlbody = "<br>\n";
/*
$htmlbody .= "本予・・・・本日の予約数<br>\n";
$htmlbody .= "本設室・・・本日の全室数（空き室＋予約数）<br>\n";
$htmlbody .= "明予・・・・明日の予約数<br>\n";
$htmlbody .= "明設室・・・明日の全室数全室数（空き室＋予約数）<br>\n";
$htmlbody .= "２予・・・・２ヶ月の予約数<br>\n";
$htmlbody .= "２設室・・・２ヶ月の全室数（空き室＋予約数）<br>\n";
$htmlbody .= "<br>\n";
$htmlbody .= "昨実・・・・昨日の予約数<br>\n";

echo $htmlbody;
*/

?>

