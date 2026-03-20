<?php
require_once __DIR__ . '/db_config.php';

// Mood → search keywords for OMDB
function getMoodSearchTerms($mood) {
    $map = [
        'happy'    => ['comedy', 'funny', 'animated', 'lighthearted', 'feel-good'],
        'sad'      => ['drama', 'romance', 'emotional', 'heartbreak', 'melancholy'],
        'excited'  => ['action', 'adventure', 'superhero', 'blockbuster', 'epic'],
        'relaxed'  => ['nature', 'family', 'peaceful', 'documentary', 'animated'],
        'thrilled' => ['thriller', 'horror', 'suspense', 'mystery', 'crime'],
    ];
    return $map[strtolower($mood)] ?? ['popular', 'movie'];
}

// Famous movies per mood as fallback seed queries
function getMoodSeedTitles($mood) {
    $seeds = [
        'happy'    => ['The Mask', 'Yes Man', 'Home Alone', 'Elf', 'Superbad', 'The Proposal', 'Crazy Stupid Love', 'Bridesmaids', 'Toy Story', 'Shrek', 'Despicable Me', 'Ratatouille'],
        'sad'      => ['Titanic', 'The Notebook', 'Forrest Gump', 'Schindler\'s List', 'La La Land', 'A Walk to Remember', 'The Pursuit of Happyness', 'Grave of the Fireflies', 'Requiem for a Dream', 'Brokeback Mountain', 'Blue Valentine', 'Manchester by the Sea'],
        'excited'  => ['Avengers Endgame', 'The Dark Knight', 'Mad Max Fury Road', 'John Wick', 'Speed', 'Die Hard', 'Top Gun Maverick', 'Guardians of the Galaxy', 'Mission Impossible Fallout', 'Fast Furious', 'Black Panther', 'Spider-Man No Way Home'],
        'relaxed'  => ['The Secret Life of Walter Mitty', 'Chef', 'Julie Julia', 'Eat Pray Love', 'Into the Wild', 'The Grand Budapest Hotel', 'About Time', 'Big Fish', 'Amelie', 'My Neighbor Totoro', 'Spirited Away', 'Princess Mononoke'],
        'thrilled' => ['Parasite', 'Gone Girl', 'Seven', 'Silence of the Lambs', 'Get Out', 'Hereditary', 'A Quiet Place', 'The Conjuring', 'Bird Box', 'Knives Out', 'Oldboy', 'The Girl with the Dragon Tattoo'],
    ];
    return $seeds[strtolower($mood)] ?? ['The Avengers', 'Inception', 'Interstellar'];
}

function fetchOMDB($params) {
    $url = 'https://www.omdbapi.com/?' . http_build_query(array_merge(['apikey' => OMDB_API_KEY], $params));

    // Use cURL (always available in XAMPP)
    if (function_exists('curl_init')) {
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL            => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 10,
            CURLOPT_CONNECTTIMEOUT => 6,
            CURLOPT_SSL_VERIFYPEER => false,   // bypass SSL on localhost
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_USERAGENT      => 'Mozilla/5.0 (NetflickApp/1.0)',
            CURLOPT_FOLLOWLOCATION => true,
        ]);
        $resp  = curl_exec($ch);
        $errno = curl_errno($ch);
        curl_close($ch);
        if ($errno || !$resp) return null;
    } else {
        // Fallback to file_get_contents if cURL unavailable
        $ctx  = stream_context_create(['http' => ['timeout' => 10]]);
        $resp = @file_get_contents($url, false, $ctx);
        if (!$resp) return null;
    }

    $data = json_decode($resp, true);
    return ($data && isset($data['Response']) && $data['Response'] === 'True') ? $data : null;
}

function getMoviesByMood($mood, $excludeImdbIds = []) {
    $titles = getMoodSeedTitles($mood);
    shuffle($titles);

    $movies = [];
    $seen   = array_flip($excludeImdbIds);

    foreach ($titles as $title) {
        if (count($movies) >= 12) break;

        // Search by title
        $data = fetchOMDB(['t' => $title, 'type' => 'movie']);
        if (!$data) {
            // Try search endpoint
            $search = fetchOMDB(['s' => $title, 'type' => 'movie']);
            if ($search && !empty($search['Search'])) {
                foreach ($search['Search'] as $item) {
                    if (count($movies) >= 12) break;
                    if (isset($seen[$item['imdbID']])) continue;
                    $full = fetchOMDB(['i' => $item['imdbID']]);
                    if (!$full) continue;
                    if ($full['Poster'] === 'N/A' || empty($full['Poster'])) continue;
                    $seen[$full['imdbID']] = true;
                    $movies[] = formatMovie($full, $mood);
                }
            }
            continue;
        }

        if (isset($seen[$data['imdbID']])) continue;
        if ($data['Poster'] === 'N/A' || empty($data['Poster'])) continue;
        $seen[$data['imdbID']] = true;
        $movies[] = formatMovie($data, $mood);
    }

    return $movies;
}

function formatMovie($data, $mood) {
    return [
        'imdb_id'     => $data['imdbID'],
        'title'       => $data['Title'],
        'year'        => $data['Year'],
        'genre'       => $data['Genre'] ?? '',
        'rating'      => $data['imdbRating'] ?? 'N/A',
        'poster'      => $data['Poster'],
        'plot'        => $data['Plot'] ?? '',
        'director'    => $data['Director'] ?? '',
        'runtime'     => $data['Runtime'] ?? '',
        'rated'       => $data['Rated'] ?? '',
        'mood'        => $mood,
    ];
}
?>
