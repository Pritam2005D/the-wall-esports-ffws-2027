<?php $page='calculator'; require __DIR__.'/includes/header.php'; ?>
<div class="container page-shell">
  <div class="section-head"><div><p class="eyebrow">Official punch table engine</p><h1 class="section-title">Points <span>Calculator</span></h1></div></div>
  <div class="calculator-grid">
    <section class="glass-card quick-card">
      <h2>01 // Single Match</h2>
      <div class="field"><label>Placement</label><select id="calc-placement"><?php for($i=1;$i<=12;$i++): ?><option value="<?= $i ?>"><?= $i ?><?= $i==1?'st':($i==2?'nd':($i==3?'rd':'th')) ?></option><?php endfor; ?></select></div>
      <div class="field" style="margin-top:14px"><label>Kills</label><input id="calc-kills" type="number" min="0" step="1" value="0"></div>
      <div class="booyah">BOOYAH!</div>
      <div class="calc-output"><span>TOTAL MATCH POINTS</span><strong id="total-points">12</strong></div>
      <div class="calc-breakdown"><span>PLACEMENT <b id="placement-points">12</b></span><b>+</b><span>KILLS <b id="kill-points">0</b></span></div>
      <div class="progress" style="margin-top:20px"><i></i></div>
    </section>
    <section class="glass-card lobby-card">
      <h2>02 // 12-Team Lobby</h2>
      <div class="table-wrap lobby-table"><table><thead><tr><th>Rank</th><th>Team Name</th><th>Placement</th><th>Kills</th><th>Total</th></tr></thead><tbody id="lobby-body">
      <?php for($i=1;$i<=12;$i++): ?>
        <tr><td class="rank">-</td><td><input class="team-name" value="Squad <?= $i ?>"></td><td><select class="placement"><?php for($p=1;$p<=12;$p++): ?><option value="<?= $p ?>"><?= $p ?></option><?php endfor; ?></select></td><td><input class="kills" type="number" min="0" value="0"></td><td><strong class="total">12</strong></td></tr>
      <?php endfor; ?>
      </tbody></table></div>
      <div class="lobby-actions"><button class="btn" id="rank-lobby">RANK LOBBY</button><button class="btn secondary" id="export-lobby">EXPORT MATCH CSV</button><button class="btn danger" id="reset-lobby">RESET</button></div>
    </section>
  </div>
</div>
<?php require __DIR__.'/includes/footer.php'; ?>
