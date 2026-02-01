<?php
require_once 'includes/db.php';
set_time_limit(300); // 5 minutes

// Turn off foreign key checks to truncate
$pdo->exec("SET FOREIGN_KEY_CHECKS = 0");
$pdo->exec("TRUNCATE TABLE movies");
$pdo->exec("TRUNCATE TABLE genres");
$pdo->exec("TRUNCATE TABLE cast_members");
$pdo->exec("TRUNCATE TABLE movie_cast");
$pdo->exec("SET FOREIGN_KEY_CHECKS = 1");

echo "<h2>Database Cleared! Starting Fresh with 100% Valid Posters...</h2>";

// Helper to get or create genre
function get_genre_id($pdo, $name) {
    static $cache = [];
    if (isset($cache[$name])) return $cache[$name];

    $stmt = $pdo->prepare("SELECT id FROM genres WHERE name = ?");
    $stmt->execute([$name]);
    $genre = $stmt->fetch();
    if ($genre) {
        $id = $genre['id'];
    } else {
        $stmt = $pdo->prepare("INSERT INTO genres (name) VALUES (?)");
        $stmt->execute([$name]);
        $id = $pdo->lastInsertId();
    }
    $cache[$name] = $id;
    return $id;
}

// Function to download a real image
function download_image($url, $title) {
    if (!is_dir('assets/uploads')) mkdir('assets/uploads', 0777, true);
    
    // Determine extension from URL
    $ext = pathinfo(parse_url($url, PHP_URL_PATH), PATHINFO_EXTENSION);
    if(empty($ext) || strlen($ext) > 4) $ext = 'jpg'; // Fallback
    
    $filename = strtolower(preg_replace('/[^a-zA-Z0-9]/', '_', $title)) . '.' . $ext;
    $path = 'assets/uploads/' . $filename;
    
    // Use a user-agent to avoid being blocked by Wikimedia/etc
    $options = [
        'http' => [
            'method' => 'GET',
            'header' => "User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36\r\n"
        ]
    ];
    $context = stream_context_create($options);
    
    $content = @file_get_contents($url, false, $context);
    if ($content) {
        file_put_contents($path, $content);
        return $filename;
    }
    return null; 
}

$movies = [
    // Hollywood - Replaced Dark Knight & Matrix
    ['The Shawshank Redemption', 1994, 9.3, 'Drama', 'Two imprisoned men bond over a number of years.', 'https://upload.wikimedia.org/wikipedia/en/8/81/ShawshankRedemptionMoviePoster.jpg', ['Tim Robbins', 'Morgan Freeman']],
    ['The Godfather', 1972, 9.2, 'Crime', 'The aging patriarch of an organized crime dynasty transfers control.', 'https://upload.wikimedia.org/wikipedia/en/1/1c/Godfather_ver1.jpg', ['Marlon Brando', 'Al Pacino']],
    ['Titanic', 1997, 7.8, 'Romance', 'A seventeen-year-old aristocrat falls in love with a kind but poor artist.', 'https://upload.wikimedia.org/wikipedia/en/1/18/Titanic_%281997_film%29_poster.png', ['Leonardo DiCaprio', 'Kate Winslet']], // REPLACEMENT
    ['12 Angry Men', 1957, 9.0, 'Drama', 'A jury holdout attempts to prevent a miscarriage of justice.', 'https://upload.wikimedia.org/wikipedia/commons/b/b5/12_Angry_Men_%281957_film_poster%29.jpg', ['Henry Fonda', 'Lee J. Cobb']],
    ['Schindler\'s List', 1993, 8.9, 'Biography', 'In German-occupied Poland during World War II, industrialist Oskar Schindler saves Jewish refugees.', 'https://upload.wikimedia.org/wikipedia/en/3/38/Schindler%27s_List_movie.jpg', ['Liam Neeson', 'Ben Kingsley']],
    ['Pulp Fiction', 1994, 8.9, 'Crime', 'The lives of two mob hitmen, a boxer, a gangster and his wife intertwine.', 'https://upload.wikimedia.org/wikipedia/en/3/3b/Pulp_Fiction_%281994%29_poster.jpg', ['John Travolta', 'Uma Thurman']],
    ['Fight Club', 1999, 8.8, 'Drama', 'An insomniac office worker and a devil-may-care soapmaker form an underground fight club.', 'https://upload.wikimedia.org/wikipedia/en/f/fc/Fight_Club_poster.jpg', ['Brad Pitt', 'Edward Norton']],
    ['Forrest Gump', 1994, 8.8, 'Romance', 'The presidencies of Kennedy and Johnson, the events of Vietnam, Watergate and other historical events unfold.', 'https://upload.wikimedia.org/wikipedia/en/6/67/Forrest_Gump_poster.jpg', ['Tom Hanks', 'Robin Wright']],
    ['Inception', 2010, 8.8, 'Sci-Fi', 'A thief who steals corporate secrets through the use of dream-sharing technology.', 'https://upload.wikimedia.org/wikipedia/en/2/2e/Inception_%282010%29_theatrical_poster.jpg', ['Leonardo DiCaprio', 'Joseph Gordon-Levitt']],
    ['Jurassic Park', 1993, 8.1, 'Sci-Fi', 'A pragmatic paleontologist visiting an almost complete theme park is tasked with protecting a couple of kids.', 'https://upload.wikimedia.org/wikipedia/en/e/e7/Jurassic_Park_poster.jpg', ['Sam Neill', 'Laura Dern']], // REPLACEMENT

    // Bollywood - Replaced Taare Zameen Par & Drishyam
    ['3 Idiots', 2009, 8.4, 'Comedy', 'Two friends are searching for their long lost companion.', 'https://upload.wikimedia.org/wikipedia/en/d/df/3_idiots_poster.jpg', ['Aamir Khan', 'Kareena Kapoor']],
    ['Dangal', 2016, 8.4, 'Biography', 'Former wrestler Mahavir Singh Phogat and his two wrestler daughters struggle towards glory.', 'https://upload.wikimedia.org/wikipedia/en/9/99/Dangal_Poster.jpg', ['Aamir Khan', 'Sakshi Tanwar']],
    ['Sholay', 1975, 8.2, 'Action', 'After his family is murdered by a notorious and ruthless bandit, a former police officer enlists the services of two outlaws.', 'https://upload.wikimedia.org/wikipedia/en/5/52/Sholay-poster.jpg', ['Amitabh Bachchan', 'Dharmendra']],
    ['PK', 2014, 8.1, 'Comedy', 'A stranger in the city asks questions no one has asked before.', 'https://upload.wikimedia.org/wikipedia/en/c/c3/PK_poster.jpg', ['Aamir Khan', 'Anushka Sharma']], // REPLACEMENT
    ['Lagaan', 2001, 8.1, 'Sport', 'The people of a small village in Victorian India stake their future on a game of cricket.', 'https://upload.wikimedia.org/wikipedia/en/b/b6/Lagaan.jpg', ['Aamir Khan', 'Gracy Singh']],
    ['Gully Boy', 2019, 8.0, 'Music', 'A coming-of-age story based on the lives of street rappers in Mumbai.', 'https://upload.wikimedia.org/wikipedia/en/0/07/Gully_Boy_poster.jpg', ['Ranveer Singh', 'Alia Bhatt']],
    ['Swades', 2004, 8.2, 'Drama', 'A successful Indian scientist returns to an Indian village to take his nanny to America with him.', 'https://upload.wikimedia.org/wikipedia/en/8/85/Swades_poster.jpg', ['Shah Rukh Khan', 'Gayatri Joshi']],
    ['Chak De! India', 2007, 8.2, 'Sport', 'Kabir Khan, the coach of the Indian Women\'s National Hockey Team, dreams of making his all girls team emerge victorious.', 'https://upload.wikimedia.org/wikipedia/en/0/0c/Chak_De%21_India.jpg', ['Shah Rukh Khan', 'Vidya Malvade']],
    ['Baahubali: The Beginning', 2015, 8.0, 'Action', 'In the kingdom of Mahishmati, a daring man becomes involved in a decades old feud.', 'https://upload.wikimedia.org/wikipedia/en/5/5f/Baahubali_The_Beginning_poster.jpg', ['Prabhas', 'Tamannaah']], // REPLACEMENT
    ['Queen', 2013, 8.2, 'Comedy', 'A Delhi girl from a traditional family sets out on a solo honeymoon after her marriage gets cancelled.', 'https://upload.wikimedia.org/wikipedia/en/4/45/QueenMoviePoster7thMarch.jpg', ['Kangana Ranaut', 'Rajkummar Rao']]
];

foreach ($movies as $movie) {
    list($title, $year, $rating, $genre_name, $desc, $url, $cast) = $movie;
    
    $genre_id = get_genre_id($pdo, $genre_name);
    
    // Download real image
    $image_file = download_image($url, $title);
    
    if (!$image_file) {
         echo "<p style='color:red'>FAILED: $title (URL: $url)</p>";
         // Fallback to placeholder if real download fails
         $image_file = strtolower(preg_replace('/[^a-zA-Z0-9]/', '_', $title)) . '.svg';
         if (!file_exists('assets/uploads/' . $image_file)) {
             $formatted_title = urlencode($title);
             $ph_url = "https://placehold.co/600x900/000000/FFFFFF?text={$formatted_title}";
             file_put_contents('assets/uploads/' . $image_file, file_get_contents($ph_url));
         }
    }
    
    $stmt = $pdo->prepare("INSERT INTO movies (title, release_year, rating, genre_id, description, poster_image) VALUES (?, ?, ?, ?, ?, ?)");
    if ($stmt->execute([$title, $year, $rating, $genre_id, $desc, $image_file])) {
        $movie_id = $pdo->lastInsertId();
        echo "<p>Added Movie: <strong>$title</strong></p>";
        
        // Add Cast
        foreach ($cast as $actor_name) {
            $stmt_c = $pdo->prepare("SELECT id FROM cast_members WHERE name = ?");
            $stmt_c->execute([$actor_name]);
            $actor = $stmt_c->fetch();
            
            if ($actor) {
                $cast_id = $actor['id'];
            } else {
                $stmt_i = $pdo->prepare("INSERT INTO cast_members (name) VALUES (?)");
                $stmt_i->execute([$actor_name]);
                $cast_id = $pdo->lastInsertId();
            }
            
            $stmt_L = $pdo->prepare("INSERT INTO movie_cast (movie_id, cast_id, role) VALUES (?, ?, 'Lead')");
            $stmt_L->execute([$movie_id, $cast_id]);
        }
    } else {
        echo "<p style='color:red'>Failed to add: $title</p>";
    }
}

echo "<h3>Seeding Complete! Check index.php</h3>";
