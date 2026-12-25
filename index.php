<?php
$page = 'home';
require __DIR__ . '/includes/header.php';
$rules = json_decode(file_get_contents(__DIR__ . '/config/rulebook_config.json'), true);
?>
<section class="hero">
  <div class="container hero-inner">
    <span class="live-dot"><i></i> FFWS INDIA 2027 // LIVE FINALS</span>
    <h1>THE WALL <em>ESPORTS</em></h1>
    <p class="eyebrow">Official Free Fire tournament & scrim control</p>
    <div class="hero-actions">
      <a class="btn" href="register.php">ENLIST YOUR SQUAD</a>
      <a class="btn secondary" href="leaderboard.php">VIEW LIVE STANDINGS</a>
      <a class="btn danger" href="admin/login.php">ADMIN CONTROL ROOM</a>
    </div>
  </div>
</section>

<div class="container page-shell">
  <section class="section">
    <div class="hud-grid">
      <article class="stat-card"><strong>12</strong><span>Registered squads</span></article>
      <article class="stat-card"><strong>48</strong><span>Main players</span></article>
      <article class="stat-card"><strong>3</strong><span>Battle maps</span></article>
      <article class="stat-card"><strong>₹2.5L</strong><span>Prize pool</span></article>
    </div>
  </section>

  <section class="section">
    <div class="section-head">
      <h2 class="section-title">Tournament <span>Command</span></h2>
      <div class="status-filter" aria-label="Filter tournaments">
        <button class="active" data-status="ALL">ALL</button>
        <button data-status="UPCOMING">UPCOMING</button>
        <button data-status="LIVE">LIVE</button>
        <button data-status="COMPLETED">COMPLETED</button>
      </div>
    </div>
    <div id="tournament-list" class="tournament-strip">
      <article class="glass-card tourney-card">
        <header><span class="live-dot"><i></i> LIVE</span><span><?= htmlspecialchars('INR 2,50,000') ?></span></header>
        <h3>FFWS INDIA 2027 Finals</h3><p>12 squads // Bermuda / Kalahari / Purgatory</p>
      </article>
    </div>
  </section>

  <section class="section">
    <div class="section-head"><h2 class="section-title">Official <span>Game HUD</span></h2></div>
    <div class="settings-grid">
      <?php foreach ($rules['game_settings'] as $label => $value): ?>
        <article class="spec"><span><?= ucwords(str_replace('_', ' ', $label)) ?></span><strong><?= htmlspecialchars($value) ?></strong></article>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="section">
    <div class="section-head"><h2 class="section-title">FFWS INDIA 2027 <span>Punch Table</span></h2></div>
    <div class="punch-grid">
      <?php foreach ($rules['punch_table'] as $place => $points): ?>
        <article class="punch-cell"><span><?= $place ?><?= $place == 1 ? 'st' : ($place == 2 ? 'nd' : ($place == 3 ? 'rd' : 'th')) ?> Place</span><strong><?= $points ?> PT</strong></article>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="section">
    <div class="section-head"><h2 class="section-title">Official <span>Rulebook</span></h2></div>
    <article class="glass-card" style="padding:12px 20px">
      <div class="rule-item"><button class="rule-trigger">Team Composition & Eligibility</button><div class="rule-content"><ul><li>4 mandatory mains and up to 2 substitutes.</li><li>One designated captain; no mid-match substitutions.</li><li>Minimum level 40, rank Platinum+, age 16+, India confirmation required.</li></ul></div></div>
      <div class="rule-item"><button class="rule-trigger">Reconnection, Remake & Rehost</button><div class="rule-content"><ul><li>Disconnections require rejoin during the match.</li><li>Individual drops and intentional disconnect penalties apply.</li><li>Remake: game-server failure, or 10+ simultaneous disconnected players.</li><li>Rehost: loading issues, 2+ player network issues at start, or observer network/loading issues.</li></ul></div></div>
      <div class="rule-item"><button class="rule-trigger">Map Pool & Match Settings</button><div class="rule-content"><p>Maps: Bermuda, Kalahari, Purgatory — random selection. Mobile devices only. 10-minute forfeit warning. External or mobile POV only.</p></div></div>
      <div class="rule-item"><button class="rule-trigger">Prohibited Conduct & Penalties</button><div class="rule-content"><ul><li>Cheats, teaming, exploits, ringing, betting, bribery and unauthorized streaming are prohibited.</li><li>Minor: warning or point reduction. Major: forfeit or disqualification. Repeat: escalated severity.</li><li>Harassment, vulgar/hateful speech, drugs/alcohol and violence are prohibited.</li></ul></div></div>
      <div class="rule-item"><button class="rule-trigger">Disputes, Force Majeure & Finality</button><div class="rule-content"><p>Raise disputes immediately post-match via Discord to referees. TWE's organizer decision is final. Force majeure and player age below 16 are disqualification clauses.</p></div></div>
    </article>
  </section>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
