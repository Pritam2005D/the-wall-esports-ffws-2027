<?php
session_start();
require_once __DIR__.'/../config/db.php';
if(!isset($_SESSION['admin_id']))json_response(['success'=>false,'error'=>'Unauthorized'],401);
$teamId=filter_input(INPUT_POST,'team_id',FILTER_VALIDATE_INT);
$status=strtoupper(trim($_POST['status']??''));
if(!$teamId||!in_array($status,['APPROVED','REJECTED','DISQUALIFIED'],true))json_response(['success'=>false,'error'=>'Invalid request'],422);
try{$stmt=db()->prepare("UPDATE teams SET status=? WHERE id=?");$stmt->execute([$status,$teamId]);json_response(['success'=>true,'status'=>$status]);}
catch(Throwable $e){json_response(['success'=>false,'error'=>'Status update failed'],500);}
