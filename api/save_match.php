<?php
session_start();
require_once __DIR__.'/../config/db.php';
if(!isset($_SESSION['admin_id']))json_response(['success'=>false,'error'=>'Unauthorized'],401);
$payload=json_decode(file_get_contents('php://input'),true);
$matchId=filter_var($payload['match_id']??null,FILTER_VALIDATE_INT);
$results=$payload['results']??[];
$rules=json_decode(file_get_contents(__DIR__.'/../config/rulebook_config.json'),true);
if(!$matchId||!is_array($results)||count($results)<1)json_response(['success'=>false,'error'=>'Match and results required'],422);
try{
  $pdo=db();$pdo->beginTransaction();
  $clean=$pdo->prepare("DELETE FROM match_results WHERE match_id=?");$clean->execute([$matchId]);
  $insert=$pdo->prepare("INSERT INTO match_results (match_id,team_id,placement,kills,placement_points,kill_points,total_points) VALUES (?,?,?,?,?,?,?)");
  foreach($results as $row){
    $teamId=filter_var($row['team_id']??null,FILTER_VALIDATE_INT);
    $placement=filter_var($row['placement']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1,'max_range'=>12]]);
    $kills=filter_var($row['kills']??0,FILTER_VALIDATE_INT,['options'=>['min_range'=>0]]);
    if(!$teamId||$placement===false||$kills===false)throw new InvalidArgumentException('Invalid match row');
    $placePoints=(int)($rules['punch_table'][(string)$placement]??0);
    $insert->execute([$matchId,$teamId,$placement,$kills,$placePoints,$kills,$placePoints+$kills]);
  }
  $pdo->commit();json_response(['success'=>true,'saved'=>count($results)]);
}catch(Throwable $e){
  if(isset($pdo)&&$pdo->inTransaction())$pdo->rollBack();
  json_response(['success'=>false,'error'=>$e->getMessage()],422);
}
