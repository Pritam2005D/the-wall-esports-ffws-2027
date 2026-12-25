<?php
require_once __DIR__.'/../config/db.php';
try{
  $stmt=db()->query("
    SELECT t.id,t.team_name,
      COUNT(DISTINCT mr.match_id) matches_played,
      SUM(CASE WHEN mr.placement=1 THEN 1 ELSE 0 END) booyahs,
      SUM(mr.placement_points) placement_points,
      SUM(mr.kill_points) kill_points,
      SUM(mr.total_points) total_points
    FROM teams t LEFT JOIN match_results mr ON mr.team_id=t.id
    WHERE t.status='APPROVED' GROUP BY t.id,t.team_name");
  $rows=$stmt->fetchAll();
  usort($rows,function($a,$b){
    if((int)$b['total_points'] !== (int)$a['total_points'])return (int)$b['total_points']-(int)$a['total_points'];
    if((int)$b['booyahs'] !== (int)$a['booyahs'])return (int)$b['booyahs']-(int)$a['booyahs'];
    return (int)$b['kill_points']-(int)$a['kill_points'];
  });
  json_response(['success'=>true,'standings'=>$rows]);
}catch(Throwable $e){json_response(['success'=>false,'error'=>'Could not load leaderboard'],500);}
