<?php
require_once 'includes/db.php';

// Turn off foreign key checks to truncate
$pdo->exec("SET FOREIGN_KEY_CHECKS = 0");
$pdo->exec("TRUNCATE TABLE movies");
$pdo->exec("TRUNCATE TABLE genres");
$pdo->exec("TRUNCATE TABLE cast_members");
$pdo->exec("TRUNCATE TABLE movie_cast");
$pdo->exec("SET FOREIGN_KEY_CHECKS = 1");

echo "<h2>Database Cleared! Starting Fresh...</h2>";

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

// Function to download a unique placeholder image
function download_placeholder($title, $color) {
    if (!is_dir('assets/uploads')) mkdir('assets/uploads', 0777, true);
    
    $filename = strtolower(preg_replace('/[^a-zA-Z0-9]/', '_', $title)) . '.svg';
    $path = 'assets/uploads/' . $filename;
    
    // Create a simple image using GD library if available, or download from placeholder service
    // Using placeholder service for better text rendering
    $formatted_title = urlencode($title);
    $url = "https://placehold.co/600x900/{$color}/FFFFFF?text={$formatted_title}";
    
    $content = @file_get_contents($url);
    if ($content) {
        file_put_contents($path, $content);
        return $filename;
    }
    return null; 
}

$movies = [
    // Hollywood
    ['The Shawshank Redemption', 1994, 9.3, 'Drama', 'Two imprisoned men bond over a number of years.', '2c3e50', ['Tim Robbins', 'Morgan Freeman']],
    ['The Godfather', 1972, 9.2, 'Crime', 'The aging patriarch of an organized crime dynasty transfers control.', '8e44ad', ['Marlon Brando', 'Al Pacino']],
    ['The Dark Knight', 2008, 9.0, 'Action', 'When the menace known as the Joker wreaks havoc and chaos on the people of Gotham.', '27ae60', ['Christian Bale', 'Heath Ledger']],
    ['12 Angry Men', 1957, 9.0, 'Drama', 'A jury holdout attempts to prevent a miscarriage of justice.', 'c0392b', ['Henry Fonda', 'Lee J. Cobb']],
    ['Schindler\'s List', 1993, 8.9, 'Biography', 'In German-occupied Poland during World War II, industrialist Oskar Schindler saves Jewish refugees.', '7f8c8d', ['Liam Neeson', 'Ben Kingsley']],
    ['Pulp Fiction', 1994, 8.9, 'Crime', 'The lives of two mob hitmen, a boxer, a gangster and his wife intertwine.', 'd35400', ['John Travolta', 'Uma Thurman', 'Samuel L. Jackson']],
    ['Fight Club', 1999, 8.8, 'Drama', 'An insomniac office worker and a devil-may-care soapmaker form an underground fight club.', '2980b9', ['Brad Pitt', 'Edward Norton']],
    ['Forrest Gump', 1994, 8.8, 'Romance', 'The presidencies of Kennedy and Johnson, the events of Vietnam, Watergate and other historical events unfold.', '16a085', ['Tom Hanks', 'Robin Wright']],
    ['Inception', 2010, 8.8, 'Sci-Fi', 'A thief who steals corporate secrets through the use of dream-sharing technology.', '8e44ad', ['Leonardo DiCaprio', 'Joseph Gordon-Levitt']],
    ['The Matrix', 1999, 8.7, 'Sci-Fi', 'When a beautiful stranger leads computer hacker Neo to a forbidding underworld.', '27ae60', ['Keanu Reeves', 'Laurence Fishburne']],

    // Bollywood
    ['3 Idiots', 2009, 8.4, 'Comedy', 'Two friends are searching for their long lost companion.', 'f1c40f', ['Aamir Khan', 'Kareena Kapoor']],
    ['Dangal', 2016, 8.4, 'Biography', 'Former wrestler Mahavir Singh Phogat and his two wrestler daughters struggle towards glory.', 'e67e22', ['Aamir Khan', 'Sakshi Tanwar']],
    ['Sholay', 1975, 8.2, 'Action', 'After his family is murdered by a notorious and ruthless bandit, a former police officer enlists the services of two outlaws.', 'c0392b', ['Amitabh Bachchan', 'Dharmendra']],
    ['Taare Zameen Par', 2007, 8.4, 'Drama', 'An eight-year-old boy is thought to be a lazy trouble-maker until the new art teacher has the patience and compassion to discover the real problem.', '2980b9', ['Aamir Khan', 'Darsheel Safary']],
    ['Lagaan', 2001, 8.1, 'Sport', 'The people of a small village in Victorian India stake their future on a game of cricket.', 'd35400', ['Aamir Khan', 'Gracy Singh']],
    ['Gully Boy', 2019, 8.0, 'Music', 'A coming-of-age story based on the lives of street rappers in Mumbai.', '8e44ad', ['Ranveer Singh', 'Alia Bhatt']],
    ['Swades', 2004, 8.2, 'Drama', 'A successful Indian scientist returns to an Indian village to take his nanny to America with him and in the process rediscovers his roots.', '16a085', ['Shah Rukh Khan', 'Gayatri Joshi']],
    ['Chak De! India', 2007, 8.2, 'Sport', 'Kabir Khan, the coach of the Indian Women\'s National Hockey Team, dreams of making his all girls team emerge victorious against all odds.', '27ae60', ['Shah Rukh Khan', 'Vidya Malvade']],
    ['Drishyam', 2015, 8.2, 'Thriller', 'Desperate measures are taken by a man who tries to save his family from the dark side of the law.', '2c3e50', ['Ajay Devgn', 'Tabu']],
    ['Queen', 2013, 8.2, 'Comedy', 'A Delhi girl from a traditional family sets out on a solo honeymoon after her marriage gets cancelled.', 'e84393', ['Kangana Ranaut', 'Rajkummar Rao']]
];

foreach ($movies as $movie) {
    list($title, $year, $rating, $genre_name, $desc, $color, $cast) = $movie;
    
    $genre_id = get_genre_id($pdo, $genre_name);
    
    // Download unique image
    $image_file = download_placeholder($title, $color);
    
    $stmt = $pdo->prepare("INSERT INTO movies (title, release_year, rating, genre_id, description, poster_image) VALUES (?, ?, ?, ?, ?, ?)");
    if ($stmt->execute([$title, $year, $rating, $genre_id, $desc, $image_file])) {
        $movie_id = $pdo->lastInsertId();
        echo "<p>Added Movie: <strong>$title</strong></p>";
        
        // Add Cast
        foreach ($cast as $actor_name) {
            // Check if actor exists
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
            
            // Link movie and cast
            $stmt_L = $pdo->prepare("INSERT INTO movie_cast (movie_id, cast_id, role) VALUES (?, ?, 'Lead')");
            $stmt_L->execute([$movie_id, $cast_id]);
        }
    } else {
        echo "<p style='color:red'>Failed to add: $title</p>";
    }
}

echo "<h3>Seeding Complete with 20 Unique Movies!</h3>";
