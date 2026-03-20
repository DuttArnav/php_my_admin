<?php
session_start();
header('Content-Type: application/json');
require_once __DIR__ . '/db_config.php';
require_once __DIR__ . '/omdb_helper.php';

$action = $_REQUEST['action'] ?? '';

switch ($action) {

    // --- Login ---
    case 'login':
        $data = json_decode(file_get_contents('php://input'), true);
        $email = trim($data['email'] ?? '');
        $pass  = $data['password'] ?? '';
        if (!$email || !$pass) { echo json_encode(['error' => 'Email and password required']); break; }

        $con = getDB();
        $e = mysqli_real_escape_string($con, $email);
        $res = mysqli_query($con, "SELECT id, password FROM users WHERE email='$e' LIMIT 1");
        if ($row = mysqli_fetch_assoc($res)) {
            // Check password (handles seeded hashes or plain fallback if seeded wrong, but password_verify handles proper hashes)
            if (password_verify($pass, $row['password'])) {
                $_SESSION['user_id'] = $row['id'];
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['error' => 'Invalid password']);
            }
        } else {
            echo json_encode(['error' => 'User not found']);
        }
        mysqli_close($con);
        break;

    // --- Register ---
    case 'register':
        $data = json_decode(file_get_contents('php://input'), true);
        $name  = trim($data['name'] ?? '');
        $email = trim($data['email'] ?? '');
        $pass  = $data['password'] ?? '';
        if (!$name || !$email || !$pass) { echo json_encode(['error' => 'All fields required']); break; }

        $con = getDB();
        $e = mysqli_real_escape_string($con, $email);
        $res = mysqli_query($con, "SELECT id FROM users WHERE email='$e' LIMIT 1");
        if (mysqli_num_rows($res) > 0) {
            echo json_encode(['error' => 'Email already registered']);
            mysqli_close($con);
            break;
        }

        $n = mysqli_real_escape_string($con, $name);
        $p = mysqli_real_escape_string($con, password_hash($pass, PASSWORD_DEFAULT));
        $colors = ['#E50914', '#0080FF', '#00C873', '#FF8C00', '#9B59B6'];
        $c = $colors[array_rand($colors)];
        $l = strtoupper(substr($name, 0, 1));

        mysqli_query($con, "INSERT INTO users (name, email, password, avatar_color, avatar_letter) VALUES ('$n', '$e', '$p', '$c', '$l')");
        $_SESSION['user_id'] = mysqli_insert_id($con);
        
        echo json_encode(['success' => true]);
        mysqli_close($con);
        break;

    // --- Logout ---
    case 'logout':
        session_destroy();
        echo json_encode(['success' => true]);
        break;

    // --- Get mood-based recommendations (excluding watched) ---
    case 'get_recommendations':
        $user_id = (int)($_REQUEST['user_id'] ?? 0);
        $mood    = trim($_REQUEST['mood'] ?? '');
        if (!$user_id || !$mood) { echo json_encode(['error' => 'Missing user_id or mood']); break; }

        $con = getDB();

        // Log mood session
        $m = mysqli_real_escape_string($con, $mood);
        mysqli_query($con, "INSERT INTO mood_sessions (user_id, mood) VALUES ($user_id, '$m')");

        // Get already-watched IMDb IDs for this user
        $watched = [];
        $res = mysqli_query($con, "SELECT imdb_id FROM watch_history WHERE user_id=$user_id");
        while ($row = mysqli_fetch_assoc($res)) $watched[] = $row['imdb_id'];
        mysqli_close($con);

        $movies = getMoviesByMood($mood, $watched);
        echo json_encode(['success' => true, 'movies' => $movies, 'mood' => $mood]);
        break;

    // --- Log a watched movie ---
    case 'log_watch':
        $user_id = (int)($_REQUEST['user_id'] ?? 0);
        $movie   = json_decode(file_get_contents('php://input') ?: '{}', true);
        if (!$user_id && isset($_POST['user_id'])) $user_id = (int)$_POST['user_id'];
        if (!$user_id && isset($movie['user_id'])) $user_id = (int)$movie['user_id'];

        $imdb_id = isset($movie['imdb_id']) ? mysqli_real_escape_string(getDB(), $movie['imdb_id']) : '';
        if (!$user_id || !$imdb_id) { echo json_encode(['error' => 'Missing data']); break; }

        $con = getDB();
        $title   = mysqli_real_escape_string($con, $movie['title']   ?? '');
        $poster  = mysqli_real_escape_string($con, $movie['poster']  ?? '');
        $genre   = mysqli_real_escape_string($con, $movie['genre']   ?? '');
        $mood    = mysqli_real_escape_string($con, $movie['mood']    ?? '');
        $rating  = mysqli_real_escape_string($con, $movie['rating']  ?? '');
        $year    = mysqli_real_escape_string($con, $movie['year']    ?? '');

        $sql = "INSERT IGNORE INTO watch_history (user_id, imdb_id, title, poster, genre, mood, imdb_rating, year)
                VALUES ($user_id, '$imdb_id', '$title', '$poster', '$genre', '$mood', '$rating', '$year')";
        $ok = mysqli_query($con, $sql);
        $affected = mysqli_affected_rows($con);
        mysqli_close($con);

        echo json_encode(['success' => (bool)$ok, 'new' => $affected > 0]);
        break;

  
    case 'get_history':
        $user_id = (int)($_REQUEST['user_id'] ?? 0);
        if (!$user_id) { echo json_encode(['error' => 'Missing user_id']); break; }

        $con = getDB();
        $res = mysqli_query($con, "SELECT * FROM watch_history WHERE user_id=$user_id ORDER BY watched_at DESC LIMIT 24");
        $history = [];
        while ($row = mysqli_fetch_assoc($res)) $history[] = $row;
        mysqli_close($con);

        echo json_encode(['success' => true, 'history' => $history]);
        break;

    // --- Get user info ---
    case 'get_user':
        $user_id = (int)($_REQUEST['user_id'] ?? 0);
        if (!$user_id) { echo json_encode(['error' => 'Missing user_id']); break; }
        $con = getDB();
        $res = mysqli_query($con, "SELECT id, name, avatar_color, avatar_letter FROM users WHERE id=$user_id LIMIT 1");
        $user = mysqli_fetch_assoc($res);
        mysqli_close($con);
        echo json_encode(['success' => true, 'user' => $user]);
        break;

    default:
        echo json_encode(['error' => "Unknown action: $action"]);
}
?>
