<?php
session_start();
require_once __DIR__.'/../config/db.php';
if(!isset($_SESSION['admin_id']))json_response(['success'=>false,'error'=>'Unauthorized'],401);

$teamId=filter_var($_POST['team_id']??null,FILTER_VALIDATE_INT);
$severity=strtoupper(trim($_POST['severity']??''));
$offense=trim($_POST['offense_type']??'');
$details=trim($_POST['details']??'');
$points=filter_var($_POST['points_reduced']??0,FILTER_VALIDATE_INT,['options'=>['min_range'=>0]]);

if(!$teamId||!in_array($severity,['MINOR','MAJOR','REPEAT'],true)||strlen($offense)<3||$points===false){
  json_response(['success'=>false,'error'=>'Invalid infraction data'],422);
}

try{
  $stmt=db()->prepare("INSERT INTO infractions(team_id,offense_type,severity,details,points_reduced) VALUES(?,?,?,?,?)");
  $stmt->execute([$teamId,$offense,$severity,$details,(int)$points]);
  json_response(['success'=>true,'severity'=>$severity,'id'=>(int)db()->lastInsertId()]);
}catch(Throwable $e){
  json_response(['success'=>false,'error'=>'Could not log infraction'],500);
}
