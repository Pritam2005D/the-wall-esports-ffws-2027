<?php
session_start();
require_once __DIR__.'/../config/db.php';
if(!isset($_SESSION['admin_id']))json_response(['success'=>false,'error'=>'Unauthorized'],401);

$teamId=filter_var($_GET['team_id']??null,FILTER_VALIDATE_INT);
try{
  $params=[];$where='';
  if($teamId){$where='WHERE mr.team_id=?';$params[]=$teamId;}
  $sql="
    SELECT m.match_number,m.map_name,t.team_name,mr.team_id,mr.placement,mr.kills,
      mr.placement_points,mr.kill_points,mr.total_points
    FROM match_results mr
    JOIN matches m ON m.id=mr.match_id
    JOIN teams t ON t.id=mr.team_id
    $where
    ORDER BY m.match_number,mr.team_id";
  $stmt=db()->prepare($sql);$stmt->execute($params);
  $rows=$stmt->fetchAll();

  $series=[];$labels=[];
  foreach($rows as $row){
    $name=$row['team_name'];
    if(!isset($series[$name])){$series[$name]=[];$series[$name]['cumulative']=0;}
    $series[$name]['data'][$row['match_number']]=(int)$row['total_points'];
  }
  for($i=1;$i<=25;$i++)$labels[]='M'.$i;

  $datasets=[];
  $colors=['#00F0FF','#FF1E42','#7B2FFF','#4DFF91','#FFB020','#FF6BD6','#5BA9FF','#F5F54A','#A0FF5B','#FF8A00','#9EFFFF','#D49AFF'];
  $index=0;
  foreach($series as $name=>$values){
    $data=[];
    for($i=1;$i<=25;$i++)$data[]=(int)($values['data'][$i]??0);
    $datasets[]=[
      'label'=>$name,
      'data'=>$data,
      'borderColor'=>$colors[$index%count($colors)],
      'backgroundColor'=>'transparent',
      'borderWidth'=>2,
      'tension'=>.32,
      'pointRadius'=>3
    ];
    $index++;
  }
  json_response(['success'=>true,'labels'=>$labels,'datasets'=>$datasets,'raw_rows'=>count($rows)]);
}catch(Throwable $e){
  json_response(['success'=>false,'error'=>'Could not load performance data'],500);
}
