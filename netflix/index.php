<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>NETFLICK – Who's Watching?</title>
<meta name="description" content="Mood-based movie recommendation system. Select your profile to get started.">
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="hero-bg">
  <div class="hero-logo">NETFLICK</div>
  <p class="hero-subtitle">Who is watching tonight?</p>

  <div class="profiles-grid" id="profiles">
    <div class="loading">
      <div class="spinner"></div>
      <span class="loading-text">Loading profiles...</span>
    </div>
  </div>
</div>

<script>
fetch('api.php?action=get_users')
  .then(function(r) { return r.json(); })
  .then(function(data) {
    if (!data.users) return;
    var grid = document.getElementById('profiles');
    var html = '';
    for (var i = 0; i < data.users.length; i++) {
      var u = data.users[i];
      html += '<a class="profile-card" href="dashboard.php?user_id=' + u.id + '" id="pc-' + u.id + '">';
      html += '<div class="profile-avatar" style="background:' + u.avatar_color + '">' + u.avatar_letter + '</div>';
      html += '<span class="profile-name">' + u.name + '</span>';
      html += '</a>';
    }
    grid.innerHTML = html;
  })
  .catch(function() {
    document.getElementById('profiles').innerHTML =
      '<div class="empty-state">' +
        '<div class="empty-icon">&#9888;</div>' +
        '<div class="empty-title">Setup Required</div>' +
        '<div class="empty-desc">Please run <a href="setup_db.php">setup_db.php</a> first.</div>' +
      '</div>';
  });
</script>

</body>
</html>
