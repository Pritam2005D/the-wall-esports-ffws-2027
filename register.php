<?php $page='register'; require __DIR__.'/includes/header.php'; ?>
<div class="container page-shell">
  <div class="section-head"><div><p class="eyebrow">Squad enlistment // FFWS INDIA 2027</p><h1 class="section-title">Registration <span>Portal</span></h1></div></div>
  <div class="glass-card form-card">
    <div class="stepper"><span class="active"></span><span></span><span></span><span></span></div>
    <form id="registration-form">
      <section class="form-step active">
        <h2>01 // Team Identity</h2>
        <div class="form-grid">
          <div class="field"><label>Team Name</label><input name="team_name" required minlength="3" maxlength="80"><div class="field-error"></div></div>
          <div class="field"><label>Captain Contact</label><input name="captain_contact" type="email" required><div class="field-error"></div></div>
          <div class="field"><label>Discord Handle</label><input name="discord_handle" required placeholder="Captain#0000"><div class="field-error"></div></div>
          <div class="field"><label>Nationality</label><input value="India — Confirmed" disabled><input type="hidden" name="nationality_confirmed" value="1"></div>
        </div>
        <div class="step-actions"><button class="btn" type="button" data-next>MAIN ROSTER →</button></div>
      </section>

      <section class="form-step">
        <h2>02 // Mandatory Main 4</h2>
        <div class="form-grid">
          <?php for($i=1;$i<=4;$i++): ?>
            <div class="field"><label><?= $i===1?'Captain / ':'' ?>IGN #<?= $i ?></label><input name="ign[]" data-validate="ign" required maxlength="40"><div class="field-error"></div></div>
            <div class="field"><label>UID #<?= $i ?></label><input name="uid[]" required maxlength="30"><div class="field-error"></div></div>
            <div class="field"><label>Level</label><input name="level[]" type="number" min="40" required><div class="field-error"></div></div>
            <div class="field"><label>Rank</label><select name="rank[]" required><option>Platinum I</option><option>Platinum II</option><option>Diamond I</option><option>Heroic</option><option>Grandmaster</option></select></div>
            <div class="field"><label>Age</label><input name="age[]" type="number" min="16" required><div class="field-error"></div></div>
            <?php if($i===1): ?><input type="hidden" name="captain_index" value="0"><?php endif; ?>
          <?php endfor; ?>
        </div>
        <div class="step-actions"><button class="btn secondary" type="button" data-prev>← TEAM</button><button class="btn" type="button" data-next>SUBSTITUTES →</button></div>
      </section>

      <section class="form-step">
        <h2>03 // Optional Substitutes</h2>
        <div class="form-grid">
          <?php for($i=5;$i<=6;$i++): ?>
            <div class="field"><label>Sub #<?= $i-4 ?> IGN</label><input name="sub_ign[]" data-validate="ign" maxlength="40"></div>
            <div class="field"><label>Sub #<?= $i-4 ?> UID</label><input name="sub_uid[]" maxlength="30"></div>
          <?php endfor; ?>
        </div>
        <div class="step-actions"><button class="btn secondary" type="button" data-prev>← PLAYERS</button><button class="btn" type="button" data-next>FAIR PLAY →</button></div>
      </section>

      <section class="form-step">
        <h2>04 // Fair Play & Eligibility</h2>
        <label class="check-row"><input type="checkbox" name="fair_play" value="1" required><span>I confirm all players meet the rules and no cheating, multi-accounting or ringing is used.</span></label>
        <label class="check-row"><input type="checkbox" name="age_confirm" value="1" required><span>All squad members are 16+ and India eligibility documents can be presented.</span></label>
        <div class="field"><label>Document Confirmation (No ID Number Stored)</label><select name="proof_type" required><option>Student ID Card</option><option>Passport</option><option>Driving License</option></select></div>
        <div class="step-actions"><button class="btn secondary" type="button" data-prev>← SUBS</button><button class="btn" type="submit">REGISTER SQUAD</button></div>
      </section>
    </form>
  </div>
</div>
<?php require __DIR__.'/includes/footer.php'; ?>
