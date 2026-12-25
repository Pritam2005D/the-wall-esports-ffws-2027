<?php
session_start();
require_once __DIR__.'/../config/db.php';
if(!isset($_SESSION['admin_id']))json_response(['success'=>false,'error'=>'Unauthorized'],401);
if(!isset($_FILES['csv'])||$_FILES['csv']['error']!==UPLOAD_ERR_OK)json_response(['success'=>false,'error'=>'CSV file required'],422);
$matchId=filter_var($_POST['match_id']??null,FILTER_VALIDATE_INT);
if(!$matchId)json_response(['success'=>false,'error'=>'Match ID required'],422);
$rules=json_decode(file_get_contents(__DIR__.'/../config/rulebook_config.json'),true);
$handle=fopen($_FILES['csv']['tmp_name'],'r');
if(!$handle)json_response(['success'=>false,'error'=>'Could not read CSV'],422);
$header=fgetcsv($handle);$header=array_map(fn($v)=>strtolower(trim((string)$v)),$header?:[]);
if(!in_array('team_id',$header,true)||!in_array('placement',$header,true)||!in_array('kills',$header,true))json_response(['success'=>false,'error'=>'Required columns: team_id, placement, kills'],422);
$map=array_flip($header);$rows=[];
while(($csv=fgetcsv($handle))!==false){
  if(count($csv)<3)continue;
  $teamId=filter_var($csv[$map['team_id']]??null,FILTER_VALIDATE_INT);
  $placement=filter_var($csv[$map['placement']]??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1,'max_range'=>12]]);
  $kills=filter_var($csv[$map['kills']]??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>0]]);
  if(!$teamId||$placement===false||$kills===false)json_response(['success'=>false,'error'=>'Invalid CSV value'],422);
  $rows[]=[(int)$teamId,(int)$placement,(int)$kills];
}
fclose($handle);
try{
  $pdo=db();$pdo->beginTransaction();
  $pdo->prepare("DELETE FROM match_results WHERE match_id=?")->execute([$matchId]);
  $stmt=$pdo->prepare("INSERT INTO match_results (match_id,team_id,placement,kills,placement_points,kill_points,total_points) VALUES (?,?,?,?,?,?,?)");
  foreach($rows as [$teamId,$placement,$kills]){
    $place=(int)$rules['punch_table'][(string)$placement];$stmt->execute([$matchId,$teamId,$placement,$kills,$place,$kills,$place+$kills]);
  }
  $pdo->commit();json_response(['success'=>true,'imported'=>count($rows)]);
}catch(Throwable $e){if(isset($pdo)&&$pdo->inTransaction())$pdo->rollBack();json_response(['success'=>false,'error'=>'Import failed'],422);}
