<?php
require_once __DIR__.'/../config/db.php';
$status=strtoupper(trim($_GET['status']??'ALL'));
try{
  $sql="SELECT id,name,status,start_date,end_date,prize_pool,slot_limit FROM tournaments";
  $params=[];
  if(in_array($status,['UPCOMING','LIVE','COMPLETED'],true)){$sql.=" WHERE status=?";$params[]=$status;}
  $sql.=" ORDER BY start_date DESC";
  $stmt=db()->prepare($sql);$stmt->execute($params);
  json_response(['success'=>true,'tournaments'=>$stmt->fetchAll()]);
}catch(Throwable $e){json_response(['success'=>false,'error'=>'Could not load tournaments'],500);}
