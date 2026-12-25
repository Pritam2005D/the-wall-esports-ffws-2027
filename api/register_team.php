<?php
require_once __DIR__.'/../config/db.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_response(['success'=>false,'error'=>'POST required'],405);

$teamName=trim($_POST['team_name']??'');
$contact=trim($_POST['captain_contact']??'');
$discord=trim($_POST['discord_handle']??'');
$proof=trim($_POST['proof_type']??'');
$igns=$_POST['ign']??[];$uids=$_POST['uid']??[];$levels=$_POST['level']??[];$ranks=$_POST['rank']??[];$ages=$_POST['age']??[];
$subIgns=$_POST['sub_ign']??[];$subUids=$_POST['sub_uid']??[];
$badWords=['bitch','fuck','hacker','abuse'];

if(strlen($teamName)<3||strlen($teamName)>80) json_response(['success'=>false,'error'=>'Invalid team name'],422);
if(!filter_var($contact,FILTER_VALIDATE_EMAIL)) json_response(['success'=>false,'error'=>'Invalid captain email'],422);
if(strlen($discord)<3||!isset($_POST['fair_play'],$_POST['age_confirm'])) json_response(['success'=>false,'error'=>'Fair play confirmation required'],422);
if(count($igns)!==4||count($uids)!==4) json_response(['success'=>false,'error'=>'Exactly 4 main players required'],422);

foreach($igns as $i=>$ign){
  $ign=trim((string)$ign);$uid=trim((string)$uids[$i]);$level=(int)$levels[$i];$age=(int)$ages[$i];
  foreach($badWords as $word){if(stripos($ign,$word)!==false) json_response(['success'=>false,'error'=>'Vulgar/offensive IGN detected'],422);}
  if(strlen($ign)<2||strlen($uid)<3||$level<40||$age<16) json_response(['success'=>false,'error'=>"Invalid player data for main {$i}"],422);
  if(!in_array($ranks[$i]??'',['Platinum I','Platinum II','Platinum III','Diamond I','Diamond II','Diamond III','Diamond IV','Heroic','Grandmaster'],true)) json_response(['success'=>false,'error'=>'Invalid rank'],422);
}

try{
  $pdo=db();$pdo->beginTransaction();
  $tour=$pdo->query("SELECT id FROM tournaments WHERE status IN ('LIVE','UPCOMING') ORDER BY id DESC LIMIT 1")->fetch();
  if(!$tour) throw new Exception('No active tournament');
  $stmt=$pdo->prepare("INSERT INTO teams (tournament_id,team_name,captain_contact,discord_handle,nationality_confirmed,proof_type,status) VALUES (?,?,?,?,1,?, 'PENDING')");
  $stmt->execute([$tour['id'],$teamName,$contact,$discord,$proof]);
  $teamId=(int)$pdo->lastInsertId();
  $player=$pdo->prepare("INSERT INTO players (team_id,ign,uid,level,rank_name,age,nationality,role) VALUES (?,?,?,?,?,?,'India',?)");
  foreach($igns as $i=>$ign){
    $role=$i===0?'CAPTAIN':'MAIN';
    $player->execute([$teamId,trim($ign),trim($uids[$i]),(int)$levels[$i],$ranks[$i],(int)$ages[$i],$role]);
  }
  foreach($subIgns as $i=>$ign){
    $ign=trim($ign);$uid=trim($subUids[$i]??'');
    if($ign!==''||$uid!==''){
      if(strlen($ign)<2||strlen($uid)<3) throw new Exception('Complete or leave substitute slots empty');
      $player=$pdo->prepare("INSERT INTO players (team_id,ign,uid,level,rank_name,age,nationality,role) VALUES (?,?,?,?,?,?,?,?)");
      $player->execute([$teamId,$ign,$uid,40,'Platinum I',16,'India','SUB']);
    }
  }
  $pdo->commit();
  json_response(['success'=>true,'team_id'=>$teamId,'message'=>'Squad registered successfully']);
}catch(PDOException $e){
  if(isset($pdo)&&$pdo->inTransaction())$pdo->rollBack();
  $duplicate = str_contains($e->getMessage(),'Duplicate') || str_contains($e->getMessage(),'UNIQUE constraint failed');
  json_response(['success'=>false,'error'=>$duplicate?'IGN, UID or team name already exists':'Registration could not be saved'],409);
}catch(Throwable $e){
  if(isset($pdo)&&$pdo->inTransaction())$pdo->rollBack();
  json_response(['success'=>false,'error'=>$e->getMessage()],422);
}
