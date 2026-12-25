<?php
$page='leaderboard';
require __DIR__.'/config/db.php';
require __DIR__.'/includes/header.php';
$rows=[]; $podium=[];
try {
  $stmt=db()->query("
    SELECT t.id,t.team_name,
      COUNT(DISTINCT mr.match_id) matches_played,
      SUM(CASE WHEN mr.placement=1 THEN 1 ELSE 0 END) booyahs,
      SUM(mr.placement_points) placement_points,
      SUM(mr.kill_points) kill_points,
      SUM(mr.total_points) total_points,
      SUM(CASE WHEN mr.id=(SELECT mr2.id FROM match_results mr2 WHERE mr2.team_id=t.id ORDER BY mr2.match_id DESC LIMIT 1) THEN mr.total_points ELSE 0 END) latest_score
    FROM teams t LEFT JOIN match_results mr ON mr.team_id=t.id
    WHERE t.status='APPROVED' GROUP BY t.id,t.team_name
  ");
  $rows=$stmt->fetchAll();
  usort($rows,function($a,$b){
    if((int)$b['total_points'] !== (int)$a['total_points']) return (int)$b['total_points']-(int)$a['total_points'];
    if((int)$b['booyahs'] !== (int)$a['booyahs']) return (int)$b['booyahs']-(int)$a['booyahs'];
    if((int)$b['kill_points'] !== (int)$a['kill_points']) return (int)$b['kill_points']-(int)$a['kill_points'];
    return (int)$b['latest_score']-(int)$a['latest_score'];
  });
  $podium=array_slice($rows,0,3);
} catch(Throwable $e) {}
?>
<div class="container page-shell">
  <div class="section-head"><div><p class="eyebrow">Live match telemetry</p><h1 class="section-title">Squad <span>Standings</span></h1></div><button class="btn" id="export-leaderboard" onclick="window.location='api/export_csv.php?type=leaderboard'">EXPORT CSV</button></div>
  <?php if($podium): ?>
  <section class="podium">
    <?php foreach($podium as $i=>$team): ?>
      <article class="glass-card podium-card <?= $i===0?'first':'' ?>"><span class="podium-rank">#<?= $i+1 ?></span><strong><?= htmlspecialchars($team['team_name']) ?></strong><span><?= (int)$team['total_points'] ?> PTS // <?= (int)$team['booyahs'] ?> BOOYAH</span></article>
    <?php endforeach; ?>
  </section>
  <?php endif; ?>
  <div class="leader-tools"><input id="leaderboard-search" type="search" placeholder="SEARCH TEAM / UID / IGN"><span class="live-dot"><i></i> AUTO REFRESH 15S</span></div>
  <div class="table-wrap"><table><thead><tr><th>Rank</th><th>Team Name</th><th>Matches</th><th>Booyahs</th><th>Placement Pts</th><th>Kill Pts</th><th>Total Pts</th><th></th></tr></thead><tbody id="leaderboard-body">
  <?php foreach($rows as $i=>$team): ?>
    <tr><td><span class="rank-badge <?= $i<3?'top':'' ?>"><?= $i+1 ?></span></td><td><strong><?= htmlspecialchars($team['team_name']) ?></strong></td><td><?= (int)$team['matches_played'] ?></td><td><?= (int)$team['booyahs'] ?></td><td><?= (int)$team['placement_points'] ?></td><td><?= (int)$team['kill_points'] ?></td><td><strong><?= (int)$team['total_points'] ?></strong></td><td><button class="btn secondary roster-open" data-team="<?= (int)$team['id'] ?>">ROSTER</button></td></tr>
  <?php endforeach; ?>
  </tbody></table></div>
</div>
<div class="modal-backdrop" id="roster-modal"><div class="modal"><div class="modal-head"><h2 id="roster-title">TEAM ROSTER</h2><button class="modal-close" type="button">×</button></div><div id="roster-content"></div></div></div>
<?php require __DIR__.'/includes/footer.php'; ?>
