<?php
require_once __DIR__.'/../config/db.php';
$teamId=filter_input(INPUT_GET,'team_id',FILTER_VALIDATE_INT);
if(!$teamId)json_response(['success'=>false,'error'=>'Invalid team'],422);
try{
  $team=db()->prepare("SELECT id,team_name,captain_contact,discord_handle,status FROM teams WHERE id=?");
  $team->execute([$teamId]);$teamData=$team->fetch();
  if(!$teamData)json_response(['success'=>false,'error'=>'Team not found'],404);
  $players=db()->prepare("
    SELECT ign,uid,level,rank_name,age,role FROM players WHERE team_id=? 
    ORDER BY CASE role WHEN 'CAPTAIN' THEN 1 WHEN 'MAIN' THEN 2 ELSE 3 END");
  $players->execute([$teamId]);
  json_response(['success'=>true,'team'=>$teamData,'players'=>$players->fetchAll()]);
}catch(Throwable $e){json_response(['success'=>false,'error'=>'Could not load roster'],500);}
