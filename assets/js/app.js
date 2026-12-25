(function () {
  'use strict';

  window.showToast = function (message, isError) {
    var stack = document.getElementById('toast-stack');
    if (!stack) return;
    var toast = document.createElement('div');
    toast.className = 'toast' + (isError ? ' error' : '');
    toast.textContent = message;
    stack.appendChild(toast);
    setTimeout(function () { toast.remove(); }, 4200);
  };

  document.querySelector('.menu-toggle')?.addEventListener('click', function () {
    var links = document.querySelector('.nav-links');
    links?.classList.toggle('open');
    this.setAttribute('aria-expanded', links?.classList.contains('open') ? 'true' : 'false');
  });

  document.querySelectorAll('.rule-trigger').forEach(function (trigger) {
    trigger.addEventListener('click', function () {
      if (window.jQuery) {
        $(this).toggleClass('open').next('.rule-content').slideToggle(220);
      } else {
        this.classList.toggle('open');
        var content = this.nextElementSibling;
        content.style.display = content.style.display === 'block' ? 'none' : 'block';
      }
    });
  });

  // AJAX tournament filtering
  document.querySelectorAll('.status-filter button').forEach(function (button) {
    button.addEventListener('click', function () {
      document.querySelectorAll('.status-filter button').forEach(function (item) { item.classList.remove('active'); });
      this.classList.add('active');
      fetch('api/get_tournaments.php?status=' + encodeURIComponent(this.dataset.status))
        .then(function (response) { return response.json(); })
        .then(function (data) {
          var target = document.getElementById('tournament-list');
          if (!target) return;
          target.innerHTML = data.success ? data.tournaments.map(function (item) {
            return '<article class="glass-card tourney-card"><header><span class="live-dot"><i></i>' + item.status + '</span><span>' + item.prize_pool + '</span></header><h3>' + escapeHtml(item.name) + '</h3><p>' + item.start_date + ' // ' + item.slot_limit + ' slots</p></article>';
          }).join('') : '<p>No tournaments in this status.</p>';
        })
        .catch(function () { showToast('TOURNAMENT LINK FAILED', true); });
    });
  });

  function escapeHtml(value) {
    var div = document.createElement('div');
    div.textContent = String(value);
    return div.innerHTML;
  }

  // Registration step navigation and validation
  var registerForm = document.getElementById('registration-form');
  if (registerForm) {
    var steps = Array.from(registerForm.querySelectorAll('.form-step'));
    var stepper = Array.from(document.querySelectorAll('.stepper span'));
    var currentStep = 0;

    function showStep(index) {
      steps.forEach(function (step, i) { step.classList.toggle('active', i === index); });
      stepper.forEach(function (step, i) { step.classList.toggle('active', i <= index); });
      currentStep = index;
    }
    registerForm.querySelectorAll('[data-next]').forEach(function (button) {
      button.addEventListener('click', function () {
        if (validateStep(currentStep)) showStep(currentStep + 1);
      });
    });
    registerForm.querySelectorAll('[data-prev]').forEach(function (button) {
      button.addEventListener('click', function () { showStep(currentStep - 1); });
    });

    function validateStep(index) {
      var valid = true;
      var step = steps[index];
      step.querySelectorAll('[required]').forEach(function (field) {
        var ok = field.checkValidity();
        if (field.type === 'text' && field.dataset.validate === 'ign') ok = ok && !/\b(admin|hacker|bitch|fuck)\b/i.test(field.value);
        if (field.name === 'age' || field.name?.startsWith('age_')) ok = ok && Number(field.value) >= 16;
        field.classList.toggle('invalid', !ok);
        var error = field.parentElement.querySelector('.field-error');
        if (error) error.textContent = ok ? '' : 'Invalid or required';
        if (!ok) valid = false;
      });
      if (!valid) showToast('SYSTEM CHECK FAILED // REVIEW HIGHLIGHTED FIELD', true);
      return valid;
    }

    registerForm.addEventListener('submit', function (event) {
      event.preventDefault();
      if (!validateStep(currentStep)) return;
      var formData = new FormData(registerForm);
      fetch('api/register_team.php', { method: 'POST', body: formData })
        .then(function (response) { return response.json(); })
        .then(function (data) {
          if (!data.success) throw new Error(data.error || 'REGISTRATION FAILED');
          registerForm.reset();
          showToast('SQUAD REGISTERED // DISCORD SYNC REQUIRED');
          showStep(0);
        })
        .catch(function (error) { showToast(String(error.message || error).replace(/^Error: /, ''), true); });
    });
  }

  // Leaderboard jQuery live search and roster modal
  if (window.jQuery) {
    $('#leaderboard-search').on('input', function () {
      var term = $(this).val().toLowerCase();
      $('#leaderboard-body tr').each(function () {
        var match = $(this).text().toLowerCase().indexOf(term) >= 0;
        $(this).toggle(match).toggleClass('search-hit', !!term && match);
      });
    });
    $(document).on('click', '.roster-open', function () {
      var teamId = $(this).data('team');
      $('#roster-modal').addClass('open');
      var apiRoot = window.location.pathname.indexOf('/admin/') >= 0 ? '../api/' : 'api/';
      $.ajax({
        url: apiRoot + 'get_team_roster.php',
        data: { team_id: teamId },
        dataType: 'json',
        success: function (data) {
          if (!data.success) return;
          $('#roster-title').text(data.team.team_name);
          $('#roster-content').html(data.players.map(function (p) {
            return '<div class="roster-row"><span>' + escapeHtml(p.ign) + '</span><span>' + escapeHtml(p.uid) + '</span><span>LVL ' + p.level + '</span><span>' + escapeHtml(p.role) + '</span></div>';
          }).join(''));
        }
      });
    });
    if (window.location.pathname.endsWith('/leaderboard.php') || window.location.pathname.endsWith('/leaderboard')) {
      setInterval(function () {
        $.ajax({
          url: 'api/get_leaderboard.php',
          dataType: 'json',
          success: function (data) {
            if (!data.success) return;
            var $body = $('#leaderboard-body');
            var html = data.standings.map(function (team, index) {
              return '<tr><td><span class="rank-badge ' + (index < 3 ? 'top' : '') + '">' + (index + 1) + '</span></td>' +
                '<td><strong>' + escapeHtml(team.team_name) + '</strong></td>' +
                '<td>' + team.matches_played + '</td><td>' + team.booyahs + '</td>' +
                '<td>' + team.placement_points + '</td><td>' + team.kill_points + '</td>' +
                '<td><strong>' + team.total_points + '</strong></td>' +
                '<td><button class="btn secondary roster-open" data-team="' + team.id + '">ROSTER</button></td></tr>';
            }).join('');
            $body.fadeOut(160, function () {
              $body.html(html).fadeIn(160);
            });
          }
        });
      }, 15000);
    }
    $(document).on('click', '.modal-close,.modal-backdrop', function (event) {
      if (event.target === this) $('#roster-modal').removeClass('open');
    });
  }

  // Single match points calculator
  var calcPlacement = document.getElementById('calc-placement');
  var calcKills = document.getElementById('calc-kills');
  if (calcPlacement && calcKills) {
    fetch('config/rulebook_config.json').then(function (r) { return r.json(); }).then(function (rules) {
      function updateQuick() {
        var placement = calcPlacement.value;
        var kills = Math.max(0, parseInt(calcKills.value || '0', 10));
        var placementPoints = rules.punch_table[placement] || 0;
        var total = placementPoints + kills;
        document.getElementById('placement-points').textContent = placementPoints;
        document.getElementById('kill-points').textContent = kills;
        document.getElementById('total-points').textContent = total;
        document.querySelector('.progress i').style.width = Math.min(100, total * 3.5) + '%';
        document.querySelector('.booyah').classList.toggle('show', placement === '1');
      }
      calcPlacement.addEventListener('change', updateQuick);
      calcKills.addEventListener('input', updateQuick);
      updateQuick();
    });
  }

  // 12-team lobby batch scorer
  var lobbyBody = document.getElementById('lobby-body');
  if (lobbyBody) {
    var lobbyRules = null;
    fetch('config/rulebook_config.json').then(function (r) { return r.json(); }).then(function (rules) {
      lobbyRules = rules;
      lobbyBody.querySelectorAll('tr').forEach(function (row) { updateLobbyRow(row); });
    });
    lobbyBody.addEventListener('input', function (event) {
      var row = event.target.closest('tr');
      if (row) updateLobbyRow(row);
    });
    lobbyBody.addEventListener('change', function (event) {
      var row = event.target.closest('tr');
      if (row) updateLobbyRow(row);
    });
    function updateLobbyRow(row) {
      if (!lobbyRules) return;
      var placement = row.querySelector('.placement').value;
      var kills = Math.max(0, parseInt(row.querySelector('.kills').value || '0', 10));
      row.querySelector('.total').textContent = (lobbyRules.punch_table[placement] || 0) + kills;
    }
    document.getElementById('rank-lobby')?.addEventListener('click', function () {
      var rows = Array.from(lobbyBody.querySelectorAll('tr'));
      rows.sort(function (a, b) {
        var at = parseInt(a.querySelector('.total').textContent, 10);
        var bt = parseInt(b.querySelector('.total').textContent, 10);
        if (bt !== at) return bt - at;
        var ab = a.querySelector('.placement').value === '1' ? 1 : 0;
        var bb = b.querySelector('.placement').value === '1' ? 1 : 0;
        if (bb !== ab) return bb - ab;
        return parseInt(b.querySelector('.kills').value || '0', 10) - parseInt(a.querySelector('.kills').value || '0', 10);
      });
      rows.forEach(function (row) { lobbyBody.appendChild(row); });
      rows.forEach(function (row, index) { row.querySelector('.rank').textContent = '#' + (index + 1); });
      showToast('LOBBY RANKING UPDATED');
    });
    document.getElementById('export-lobby')?.addEventListener('click', function () {
      var csv = ['Rank,Team Name,Placement,Kills,Total Points'];
      lobbyBody.querySelectorAll('tr').forEach(function (row) {
        csv.push([
          row.querySelector('.rank').textContent.replace('#',''),
          row.querySelector('.team-name').value,
          row.querySelector('.placement').value,
          row.querySelector('.kills').value,
          row.querySelector('.total').textContent
        ].map(function (v) { return '"' + String(v).replace(/"/g,'""') + '"'; }).join(','));
      });
      downloadCsv(csv.join('\n'), 'ffws-india-2027-match-lobby.csv');
    });
    document.getElementById('reset-lobby')?.addEventListener('click', function () {
      lobbyBody.querySelectorAll('tr').forEach(function (row, i) {
        row.querySelector('.team-name').value = 'Squad ' + (i + 1);
        row.querySelector('.placement').value = String(i + 1);
        row.querySelector('.kills').value = '0';
        row.querySelector('.rank').textContent = '-' ;
        updateLobbyRow(row);
      });
    });
  }

  function downloadCsv(csv, filename) {
    var blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
    var link = document.createElement('a');
    link.href = URL.createObjectURL(blob);
    link.download = filename;
    link.click();
    URL.revokeObjectURL(link.href);
  }
})();
