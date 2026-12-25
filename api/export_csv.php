<?php
session_start();
require_once __DIR__.'/../config/db.php';
$type=strtolower(trim($_GET['type']??'leaderboard'));
header('Content-Type:text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="the-wall-'.$type.'.csv"');
$out=fopen('php://output','w');
if($type==='teams'){
  fputcsv($out,['team_id','team_name','discord_handle','status','captain_contact']);
  $rows=db()->query("SELECT id,team_name,discord_handle,status,captain_contact FROM teams ORDER BY team_name")->fetchAll();
  foreach($rows as $r)fputcsv($out,$r);
}else{
  fputcsv($out,['rank','team_name','matches','booyahs','placement_points','kill_points','total_points']);
  $stmt=db()->query("SELECT t.team_name,COUNT(DISTINCT mr.match_id) matches,SUM(CASE WHEN mr.placement=1 THEN 1 ELSE 0 END) booyahs,SUM(mr.placement_points) placement_points,SUM(mr.kill_points) kill_points,SUM(mr.total_points) total_points FROM teams t LEFT JOIN match_results mr ON mr.team_id=t.id WHERE t.status='APPROVED' GROUP BY t.id,t.team_name");
  $rows=$stmt->fetchAll();usort($rows,function($a,$b){return (int)$b['total_points']-(int)$a['total_points'];});
  foreach($rows as $i=>$r){fputcsv($out,[($i+1),$r['team_name'],$r['matches'],$r['booyahs'],$r['placement_points'],$r['kill_points'],$r['total_points']]);}
}
