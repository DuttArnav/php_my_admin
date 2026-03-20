<?php
session_start();
// Protect dashboard - force login
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}
$user_id = (int)$_SESSION['user_id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>NETFLICK - Recommendations</title>
<meta name="description" content="Mood-based movie recommendations.">
<link rel="stylesheet" href="style.css">
</head>
<body>

<!-- Top navbar -->
<nav class="navbar" id="navbar">
  <a class="navbar-logo" href="index.php">NETFLICK</a>
  <div class="navbar-right">
    <div class="nav-avatar" id="nav-avatar" style="background:#555">?</div>
    <span class="nav-name" id="nav-name">Loading...</span>
    <button class="nav-back" onclick="logout()">Logout</button>
  </div>
</nav>

<!-- Main dashboard area -->
<div class="dashboard">

  <!-- Step 1: Pick a mood -->
  <section class="mood-section">
    <div class="section-label">Step 1</div>
    <h1 class="section-title" id="greeting">How are you feeling tonight?</h1>
    <div class="mood-grid">
      <button class="mood-btn" id="mood-happy" onclick="selectMood('happy')">
        <span class="mood-emoji">&#128516;</span>
        <span class="mood-label">Happy</span>
        <span class="mood-desc">Comedy &amp; Fun</span>
      </button>
      <button class="mood-btn" id="mood-sad" onclick="selectMood('sad')">
        <span class="mood-emoji">&#128546;</span>
        <span class="mood-label">Sad</span>
        <span class="mood-desc">Drama &amp; Romance</span>
      </button>
      <button class="mood-btn" id="mood-excited" onclick="selectMood('excited')">
        <span class="mood-emoji">&#129321;</span>
        <span class="mood-label">Excited</span>
        <span class="mood-desc">Action &amp; Sci-Fi</span>
      </button>
      <button class="mood-btn" id="mood-relaxed" onclick="selectMood('relaxed')">
        <span class="mood-emoji">&#128524;</span>
        <span class="mood-label">Relaxed</span>
        <span class="mood-desc">Family &amp; Docs</span>
      </button>
      <button class="mood-btn" id="mood-thrilled" onclick="selectMood('thrilled')">
        <span class="mood-emoji">&#128560;</span>
        <span class="mood-label">Thrilled</span>
        <span class="mood-desc">Horror &amp; Mystery</span>
      </button>
    </div>
  </section>

  <!-- Step 2: Movie recommendations -->
  <section class="movies-section" id="recs-section" style="display:none">
    <div class="section-label">Step 2 – Pick a Movie</div>
    <h2 class="section-title" id="recs-title">
      Recommendations
      <span class="mood-active-badge" id="mood-badge"></span>
    </h2>
    <div id="movies-container">
      <div class="loading"><div class="spinner"></div><span class="loading-text">Fetching movies...</span></div>
    </div>
  </section>

  <!-- Watch history -->
  <section class="history-section" id="history-section" style="display:none">
    <div class="section-label">Your Watch History</div>
    <h2 class="section-title">Continue Watching</h2>
    <div class="history-scroll" id="history-container"></div>
  </section>

</div>

<!-- Toast notification -->
<div class="toast" id="toast"></div>

<script>
// User ID passed from PHP
var USER_ID = <?= $user_id ?>;
var currentMood = null;
var watchedSet = {};  // stores imdb_ids that are already watched

var MOOD_EMOJI = { happy:'Happy', sad:'Sad', excited:'Excited', relaxed:'Relaxed', thrilled:'Thrilled' };

// Logout function
function logout() {
    fetch('api.php?action=logout')
    .then(function(r) { return r.json(); })
    .then(function() {
        window.location.href = 'index.php';
    });
}

// Load user info and watch history when page loads
window.onload = function() {
    loadUser();
    loadHistory();
};

// Fetch user info (name, avatar)
function loadUser() {
    fetch('api.php?action=get_user&user_id=' + USER_ID)
    .then(function(r) { return r.json(); })
    .then(function(d) {
        if (!d.user) return;
        var u = d.user;
        document.getElementById('nav-avatar').textContent = u.avatar_letter;
        document.getElementById('nav-avatar').style.background = u.avatar_color;
        document.getElementById('nav-name').textContent = u.name;
        document.getElementById('greeting').textContent = 'Hey ' + u.name + ', how are you feeling tonight?';
        document.title = 'NETFLICK - ' + u.name;
    });
}

// Fetch watch history for this user
function loadHistory() {
    fetch('api.php?action=get_history&user_id=' + USER_ID)
    .then(function(r) { return r.json(); })
    .then(function(d) {
        if (!d.history || d.history.length === 0) return;

        // Mark these movies as already watched
        for (var i = 0; i < d.history.length; i++) {
            watchedSet[d.history[i].imdb_id] = true;
        }

        var hist = document.getElementById('history-section');
        var cont = document.getElementById('history-container');
        hist.style.display = 'block';

        var html = '';
        for (var i = 0; i < d.history.length; i++) {
            var m = d.history[i];
            html += '<div class="history-card" title="' + escHtml(m.title) + ' (' + escHtml(m.year) + ')">';
            if (m.poster && m.poster !== 'N/A') {
                html += '<img src="' + escHtml(m.poster) + '" alt="' + escHtml(m.title) + '" loading="lazy">';
            } else {
                html += '<div class="movie-poster-placeholder">' + escHtml(m.title) + '</div>';
            }
            html += '<span class="history-badge">Watched</span>';
            html += '<div class="history-card-title">' + escHtml(m.title) + '</div>';
            html += '</div>';
        }
        cont.innerHTML = html;
    });
}

// When user clicks a mood button
function selectMood(mood) {
    if (currentMood === mood) return;
    currentMood = mood;

    // Remove active class from all mood buttons
    var btns = document.querySelectorAll('.mood-btn');
    for (var i = 0; i < btns.length; i++) {
        btns[i].classList.remove('active');
    }
    document.getElementById('mood-' + mood).classList.add('active');

    // Show the recommendations section
    var recsSection = document.getElementById('recs-section');
    recsSection.style.display = 'block';
    recsSection.scrollIntoView({ behavior: 'smooth', block: 'start' });

    document.getElementById('movies-container').innerHTML =
        '<div class="loading"><div class="spinner"></div><span class="loading-text">Finding movies...</span></div>';

    document.getElementById('mood-badge').textContent = MOOD_EMOJI[mood];

    // Fetch recommendations from API
    fetch('api.php?action=get_recommendations&user_id=' + USER_ID + '&mood=' + encodeURIComponent(mood))
    .then(function(r) { return r.json(); })
    .then(renderMovies)
    .catch(function() {
        showError('Could not fetch recommendations. Check your OMDB API key or internet connection.');
    });
}

// Render movie cards
function renderMovies(data) {
    var cont = document.getElementById('movies-container');

    if (!data.movies || data.movies.length === 0) {
        cont.innerHTML =
            '<div class="empty-state">' +
            '<div class="empty-icon">&#127916;</div>' +
            '<div class="empty-title">No New Recommendations</div>' +
            '<div class="empty-desc">You have watched everything in this mood! Try a different mood.</div>' +
            '</div>';
        return;
    }

    var html = '<div class="movies-grid">';
    for (var i = 0; i < data.movies.length; i++) {
        html += buildCard(data.movies[i]);
    }
    html += '</div>';
    cont.innerHTML = html;
}

// Build a single movie card HTML
function buildCard(m) {
    var alreadyWatched = watchedSet[m.imdb_id] ? true : false;
    var safeId = 'mv_' + m.imdb_id.replace(/[^a-zA-Z0-9]/g, '_');
    var movieJson = encodeURIComponent(JSON.stringify(m));

    var posterHtml = '';
    if (m.poster && m.poster !== 'N/A') {
        posterHtml = '<img class="movie-poster" src="' + escHtml(m.poster) + '" alt="' + escHtml(m.title) + '" loading="lazy">';
    } else {
        posterHtml = '<div class="movie-poster-placeholder">No Image</div>';
    }

    var watchBtnClass = 'watch-btn' + (alreadyWatched ? ' watched' : '');
    var watchBtnText = alreadyWatched ? 'Watched' : 'Watch';
    var disabledAttr = alreadyWatched ? 'disabled' : '';

    var html = '<div class="movie-card" id="card-' + safeId + '">';
    html += '<div class="movie-poster-wrap">' + posterHtml + '</div>';
    html += '<div class="movie-footer">';
    html += '<div class="movie-title">' + escHtml(m.title) + '</div>';
    html += '<div class="movie-meta">';
    html += '<span class="movie-year">' + escHtml(m.year) + '</span> ';
    if (m.rating && m.rating !== 'N/A') {
        html += '<span class="movie-rating">&#9733; ' + escHtml(m.rating) + '</span>';
    }
    html += '</div>';
    html += '<button class="' + watchBtnClass + '" id="btn-' + safeId + '" data-movie="' + escHtml(movieJson) + '" onclick="watchMovieFromBtn(this)" ' + disabledAttr + '>';
    html += watchBtnText;
    html += '</button>';
    html += '</div></div>';

    return html;
}

// Called when Watch button is clicked
function watchMovieFromBtn(btn) {
    var movie = JSON.parse(decodeURIComponent(btn.dataset.movie));
    watchMovie(movie, btn);
}

// Send watch event to server
function watchMovie(movie, btn) {
    if (!btn || btn.disabled) return;

    btn.textContent = 'Adding...';
    btn.disabled = true;

    fetch('api.php?action=log_watch', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ imdb_id: movie.imdb_id, title: movie.title, poster: movie.poster,
                               genre: movie.genre, mood: movie.mood, rating: movie.rating,
                               year: movie.year, user_id: USER_ID })
    })
    .then(function(r) { return r.json(); })
    .then(function(d) {
        if (d.success) {
            btn.textContent = 'Watched';
            btn.classList.add('watched');
            watchedSet[movie.imdb_id] = true;
            showToast('Added "' + escHtml(movie.title) + '" to your history!', 'success');
            appendToHistory(movie);
        } else {
            btn.textContent = 'Watch';
            btn.disabled = false;
            showToast('Could not save. Try again.', 'error');
        }
    })
    .catch(function() {
        btn.textContent = 'Watch';
        btn.disabled = false;
        showToast('Network error. Check server.', 'error');
    });
}

// Add new watched movie to history row at top
function appendToHistory(m) {
    var hist = document.getElementById('history-section');
    var cont = document.getElementById('history-container');
    hist.style.display = 'block';

    var div = document.createElement('div');
    div.className = 'history-card';
    div.title = m.title + ' (' + m.year + ')';

    var inner = '';
    if (m.poster && m.poster !== 'N/A') {
        inner += '<img src="' + escHtml(m.poster) + '" alt="' + escHtml(m.title) + '" loading="lazy">';
    } else {
        inner += '<div class="movie-poster-placeholder">' + escHtml(m.title) + '</div>';
    }
    inner += '<span class="history-badge">Watched</span>';
    inner += '<div class="history-card-title">' + escHtml(m.title) + '</div>';

    div.innerHTML = inner;
    cont.prepend(div);
}

// Show a toast message
function showToast(msg, type) {
    var t = document.getElementById('toast');
    t.textContent = msg;
    t.className = 'toast ' + type + ' show';
    clearTimeout(t._timer);
    t._timer = setTimeout(function() { t.classList.remove('show'); }, 3500);
}

// Show error message in movie area
function showError(msg) {
    document.getElementById('movies-container').innerHTML =
        '<div class="empty-state">' +
        '<div class="empty-icon">&#9888;</div>' +
        '<div class="empty-title">Oops!</div>' +
        '<div class="empty-desc">' + msg + '</div>' +
        '</div>';
}

// Escape HTML special characters (prevent XSS)
function escHtml(str) {
    str = String(str || '');
    str = str.replace(/&/g, '&amp;');
    str = str.replace(/</g, '&lt;');
    str = str.replace(/>/g, '&gt;');
    str = str.replace(/"/g, '&quot;');
    return str;
}
</script>

</body>
</html>
