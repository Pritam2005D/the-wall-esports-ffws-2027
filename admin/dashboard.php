<?php
session_start();
if(!isset($_SESSION['admin_id'])){header('Location: login.php');exit;}
$base='../';
require_once __DIR__.'/../config/db.php';
$teams=db()->query("SELECT id,team_name,status,discord_handle FROM teams ORDER BY created_at DESC")->fetchAll();
$matches=db()->query("SELECT id,match_number,map_name FROM matches ORDER BY id")->fetchAll();
$infractions=db()->query("SELECT i.id,i.offense_type,i.severity,i.details,i.points_reduced,i.created_at,t.team_name FROM infractions i JOIN teams t ON t.id=i.team_id ORDER BY i.created_at DESC")->fetchAll();
$databaseOverview=[
  'Tournaments'=>(int)db()->query("SELECT COUNT(*) AS c FROM tournaments")->fetch()['c'],
  'Teams'=>(int)db()->query("SELECT COUNT(*) AS c FROM teams")->fetch()['c'],
  'Players'=>(int)db()->query("SELECT COUNT(*) AS c FROM players")->fetch()['c'],
  'Matches'=>(int)db()->query("SELECT COUNT(*) AS c FROM matches")->fetch()['c'],
  'Match Results'=>(int)db()->query("SELECT COUNT(*) AS c FROM match_results")->fetch()['c'],
  'Infractions'=>(int)db()->query("SELECT COUNT(*) AS c FROM infractions")->fetch()['c'],
];
$allTeams=db()->query("SELECT id,team_name,discord_handle,status,created_at FROM teams ORDER BY id")->fetchAll();
$allPlayers=db()->query("SELECT p.id,p.ign,p.uid,p.level,p.rank_name,p.age,p.role,t.team_name FROM players p JOIN teams t ON t.id=p.team_id ORDER BY t.team_name,p.role,p.ign")->fetchAll();
$page='admin';
require __DIR__.'/../includes/header.php';
?>
<div class="admin-layout">
  <div class="section-head"><div><p class="eyebrow">Operator // <?= htmlspecialchars($_SESSION['admin_name']) ?></p><h1 class="section-title">Control <span>Room</span></h1></div><a class="btn danger" href="logout.php">LOGOUT</a></div>
  <div class="admin-tabs">
    <button class="admin-tab active" data-panel="overview">DATABASE OVERVIEW</button><button class="admin-tab" data-panel="squads">SQUADS</button><button class="admin-tab" data-panel="scores">MATCH SCORES</button><button class="admin-tab" data-panel="imports">CSV IMPORT</button><button class="admin-tab" data-panel="infractions">INFRACTIONS</button>
  </div>
  <section class="admin-panel active" id="panel-overview">
    <div class="hud-grid" style="margin-bottom:18px">
      <?php foreach($databaseOverview as $label=>$count): ?><article class="stat-card"><strong><?= $count ?></strong><span><?= htmlspecialchars($label) ?></span></article><?php endforeach; ?>
    </div>
    <div class="section-head"><h2 class="section-title">Team Performance <span>Across Matches</span></h2></div>
    <div class="glass-card" style="padding:20px;margin-bottom:18px">
      <div class="form-grid" style="margin-bottom:14px">
        <div class="field"><label>Filter Team</label><select id="performance-team"><option value="">All Teams</option><?php foreach($allTeams as $team): ?><option value="<?= $team['id'] ?>"><?= htmlspecialchars($team['team_name']) ?></option><?php endforeach; ?></select></div>
        <div class="field"><label>Metric</label><select id="performance-metric"><option value="points">Match Points</option></select></div>
      </div>
      <div style="height:330px"><canvas id="performance-chart"></canvas></div>
    </div>
    <div class="section-head"><h2 class="section-title">Teams <span>Database</span></h2></div>
    <div class="table-wrap" style="margin-bottom:18px"><table><thead><tr><th>ID</th><th>Team</th><th>Discord</th><th>Status</th><th>Created</th></tr></thead><tbody>
      <?php foreach($allTeams as $team): ?><tr><td><?= $team['id'] ?></td><td><?= htmlspecialchars($team['team_name']) ?></td><td><?= htmlspecialchars($team['discord_handle']) ?></td><td><?= htmlspecialchars($team['status']) ?></td><td><?= htmlspecialchars($team['created_at']) ?></td></tr><?php endforeach; ?>
    </tbody></table></div>
    <div class="section-head"><h2 class="section-title">Players <span>Database</span></h2></div>
    <div class="table-wrap"><table><thead><tr><th>Team</th><th>IGN</th><th>UID</th><th>Level</th><th>Rank</th><th>Age</th><th>Role</th></tr></thead><tbody>
      <?php foreach($allPlayers as $player): ?><tr><td><?= htmlspecialchars($player['team_name']) ?></td><td><?= htmlspecialchars($player['ign']) ?></td><td><?= htmlspecialchars($player['uid']) ?></td><td><?= $player['level'] ?></td><td><?= htmlspecialchars($player['rank_name']) ?></td><td><?= $player['age'] ?></td><td><?= htmlspecialchars($player['role']) ?></td></tr><?php endforeach; ?>
    </tbody></table></div>
  </section>
  <section class="admin-panel" id="panel-squads">
    <div class="table-wrap"><table><thead><tr><th>Squad</th><th>Discord</th><th>Status</th><th>Actions</th><th>Roster</th></tr></thead><tbody>
    <?php foreach($teams as $team): ?><tr><td><?= htmlspecialchars($team['team_name']) ?></td><td><?= htmlspecialchars($team['discord_handle']) ?></td><td id="status-<?= $team['id'] ?>"><?= htmlspecialchars($team['status']) ?></td><td>
      <button class="btn team-status" data-team="<?= $team['id'] ?>" data-status="APPROVED">APPROVE</button>
      <button class="btn secondary team-status" data-team="<?= $team['id'] ?>" data-status="REJECTED">REJECT</button>
      <button class="btn danger team-status" data-team="<?= $team['id'] ?>" data-status="DISQUALIFIED">DQ</button>
    </td><td><button class="btn secondary roster-open" data-team="<?= $team['id'] ?>">VIEW</button></td></tr><?php endforeach; ?>
    </tbody></table></div>
  </section>
  <section class="admin-panel" id="panel-scores">
    <div class="glass-card" style="padding:20px">
      <div class="field"><label>Match</label><select id="score-match"><?php foreach($matches as $match): ?><option value="<?= $match['id'] ?>">Match <?= $match['match_number'] ?> // <?= htmlspecialchars($match['map_name']) ?></option><?php endforeach; ?></select></div>
      <div class="table-wrap lobby-table" style="margin-top:16px"><table><thead><tr><th>Team</th><th>Placement</th><th>Kills</th></tr></thead><tbody id="score-rows">
      <?php foreach($teams as $team): ?><tr data-team="<?= $team['id'] ?>"><td><?= htmlspecialchars($team['team_name']) ?></td><td><select class="placement"><?php for($p=1;$p<=12;$p++):?><option><?= $p ?></option><?php endfor;?></select></td><td><input class="kills" type="number" min="0" value="0"></td></tr><?php endforeach; ?>
      </tbody></table></div>
      <button class="btn" id="save-scores" style="margin-top:16px">LOG MATCH SCORES</button>
    </div>
  </section>
  <section class="admin-panel" id="panel-imports">
    <div class="glass-card" style="padding:20px">
      <form id="csv-import" enctype="multipart/form-data">
        <div class="form-grid"><div class="field"><label>Match</label><select name="match_id"><?php foreach($matches as $match): ?><option value="<?= $match['id'] ?>">Match <?= $match['match_number'] ?></option><?php endforeach; ?></select></div><div class="field"><label>CSV File (team_id, placement, kills)</label><input type="file" name="csv" accept=".csv,text/csv" required></div></div>
        <button class="btn" type="submit" style="margin-top:16px">IMPORT & CALCULATE</button>
      </form>
      <div style="margin-top:20px"><a class="btn secondary" href="../api/export_csv.php?type=leaderboard">EXPORT LEADERBOARD CSV</a><a class="btn secondary" href="../api/export_csv.php?type=teams">EXPORT SQUADS CSV</a></div>
    </div>
  </section>
  <section class="admin-panel" id="panel-infractions">
    <form id="infraction-form" class="glass-card" style="padding:20px;margin-bottom:16px">
      <div class="form-grid">
        <div class="field"><label>Team</label><select name="team_id"><?php foreach($teams as $team): ?><option value="<?= $team['id'] ?>"><?= htmlspecialchars($team['team_name']) ?></option><?php endforeach; ?></select></div>
        <div class="field"><label>Severity</label><select name="severity"><option>MINOR</option><option>MAJOR</option><option>REPEAT</option></select></div>
        <div class="field"><label>Offense</label><input name="offense_type" required maxlength="80"></div>
        <div class="field"><label>Points Reduced</label><input name="points_reduced" type="number" min="0" value="0"></div>
        <div class="field full"><label>Details</label><textarea name="details" rows="3"></textarea></div>
      </div>
      <button class="btn danger" type="submit" style="margin-top:14px">LOG INFRACTION</button>
    </form>
    <div class="table-wrap"><table><thead><tr><th>Time</th><th>Team</th><th>Severity</th><th>Offense</th><th>Details</th><th>Pts Reduced</th></tr></thead><tbody>
    <?php foreach($infractions as $row): ?><tr><td><?= htmlspecialchars($row['created_at']) ?></td><td><?= htmlspecialchars($row['team_name']) ?></td><td><?= htmlspecialchars($row['severity']) ?></td><td><?= htmlspecialchars($row['offense_type']) ?></td><td><?= htmlspecialchars($row['details']) ?></td><td><?= (int)$row['points_reduced'] ?></td></tr><?php endforeach; ?>
    </tbody></table></div>
  </section>
</div>
<div class="modal-backdrop" id="roster-modal"><div class="modal"><div class="modal-head"><h2 id="roster-title">TEAM ROSTER</h2><button class="modal-close" type="button">×</button></div><div id="roster-content"></div></div></div>
<script>
var performanceChart=null;
function loadPerformanceChart(){
  if(typeof Chart==='undefined')return;
  var team=document.getElementById('performance-team').value;
  fetch('../api/get_team_performance.php'+(team?'?team_id='+encodeURIComponent(team):''),{credentials:'same-origin'})
    .then(function(r){return r.json()})
    .then(function(data){
      if(!data.success)throw new Error(data.error||'Performance data unavailable');
      if(performanceChart)performanceChart.destroy();
      performanceChart=new Chart(document.getElementById('performance-chart'),{
        type:'line',
        data:{labels:data.labels,datasets:data.datasets},
        options:{
          responsive:true,
          maintainAspectRatio:false,
          interaction:{mode:'index',intersect:false},
          plugins:{
            legend:{labels:{color:'#F4F7FF',font:{family:'JetBrains Mono'}}},
            tooltip:{backgroundColor:'#11172A',borderColor:'#00F0FF',borderWidth:1}
          },
          scales:{
            x:{ticks:{color:'#92A1BB'},grid:{color:'rgba(0,240,255,.06)'}},
            y:{beginAtZero:true,ticks:{color:'#92A1BB'},grid:{color:'rgba(0,240,255,.06)'},title:{display:true,text:'Match Points',color:'#92A1BB'}}
          }
        }
      });
      showToast('PERFORMANCE DATA // '+data.raw_rows+' RAW ROWS');
    }).catch(function(error){showToast(error.message,true)});
}
document.getElementById('performance-team').addEventListener('change',loadPerformanceChart);
loadPerformanceChart();

document.querySelectorAll('.admin-tab').forEach(function(tab){
  tab.addEventListener('click',function(){
    document.querySelectorAll('.admin-tab').forEach(function(x){x.classList.remove('active')});
    document.querySelectorAll('.admin-panel').forEach(function(x){x.classList.remove('active')});
    tab.classList.add('active');document.getElementById('panel-'+tab.dataset.panel).classList.add('active');
  });
});
document.querySelectorAll('.team-status').forEach(function(button){
  button.addEventListener('click',function(){
    var form=new FormData();form.append('team_id',button.dataset.team);form.append('status',button.dataset.status);
    fetch('../api/update_team_status.php',{method:'POST',body:form}).then(r=>r.json()).then(data=>{
      if(!data.success)throw new Error(data.error||'Update failed');
      document.getElementById('status-'+button.dataset.team).textContent=data.status;showToast('TEAM STATUS // '+data.status);
    }).catch(e=>showToast(e.message,true));
  });
});
document.getElementById('save-scores').addEventListener('click',function(){
  var results=[];document.querySelectorAll('#score-rows tr').forEach(function(row){results.push({team_id:Number(row.dataset.team),placement:Number(row.querySelector('.placement').value),kills:Number(row.querySelector('.kills').value)})});
  fetch('../api/save_match.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({match_id:Number(document.getElementById('score-match').value),results:results})}).then(r=>r.json()).then(data=>{if(!data.success)throw new Error(data.error||'Save failed');showToast('MATCH SCORES LOGGED // '+data.saved+' TEAMS');}).catch(e=>showToast(e.message,true));
});
document.getElementById('csv-import').addEventListener('submit',function(e){
  e.preventDefault();fetch('../api/import_csv.php',{method:'POST',body:new FormData(this)}).then(r=>r.json()).then(data=>{if(!data.success)throw new Error(data.error||'Import failed');showToast('CSV IMPORTED // '+data.imported+' RESULTS');}).catch(e=>showToast(e.message,true));
});
document.getElementById('infraction-form').addEventListener('submit',function(e){
  e.preventDefault();fetch('../api/log_infraction.php',{method:'POST',body:new FormData(this)}).then(r=>r.json()).then(data=>{
    if(!data.success)throw new Error(data.error||'Log failed');
    showToast('INFRACTION LOGGED // '+data.severity);
    setTimeout(function(){location.reload()},600);
  }).catch(e=>showToast(e.message,true));
});
</script>
<?php require __DIR__.'/../includes/footer.php'; ?>
