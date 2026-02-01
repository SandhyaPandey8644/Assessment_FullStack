<?php
require_once 'includes/db.php';

// disable foreign key checks to avoid issues during truncation (optional, but good for full reset)
// $pdo->exec("SET FOREIGN_KEY_CHECKS = 0");
// $pdo->exec("TRUNCATE TABLE movies"); 
// $pdo->exec("TRUNCATE TABLE genres");
// $pdo->exec("SET FOREIGN_KEY_CHECKS = 1");

// Helper to get or create genre
function get_genre_id($pdo, $name) {
    $stmt = $pdo->prepare("SELECT id FROM genres WHERE name = ?");
    $stmt->execute([$name]);
    $genre = $stmt->fetch();
    if ($genre) {
        return $genre['id'];
    } else {
        $stmt = $pdo->prepare("INSERT INTO genres (name) VALUES (?)");
        $stmt->execute([$name]);
        return $pdo->lastInsertId();
    }
}

$movies = [
    // Hollywood
    ['Interstellar', 2014, 8.6, 'Sci-Fi', 'A team of explorers travel through a wormhole in space in an attempt to ensure humanity\'s survival.', 'interstellar.jpg'],
    ['The Godfather', 1972, 9.2, 'Drama', 'The aging patriarch of an organized crime dynasty transfers control of his clandestine empire to his reluctant son.', 'godfather.jpg'],
    ['Pulp Fiction', 1994, 8.9, 'Drama', 'The lives of two mob hitmen, a boxer, a gangster and his wife, and a pair of diner bandits intertwine in four tales of violence and redemption.', 'pulp_fiction.jpg'],
    ['The Matrix', 1999, 8.7, 'Sci-Fi', 'When a beautiful stranger leads computer hacker Neo to a forbidding underworld, he discovers the shocking truth--the life he knows is the elaborate deception of an evil cyber-intelligence.', 'matrix.jpg'],
    ['Forrest Gump', 1994, 8.8, 'Drama', 'The presidencies of Kennedy and Johnson, the events of Vietnam, Watergate and other historical events unfold from the perspective of an Alabama man with an IQ of 75.', 'forrest_gump.jpg'],
    ['Gladiator', 2000, 8.5, 'Action', 'A former Roman General sets out to exact vengeance against the corrupt emperor who murdered his family and sent him into slavery.', 'gladiator.jpg'],
    ['Titanic', 1997, 7.8, 'Romance', 'A seventeen-year-old aristocrat falls in love with a kind but poor artist aboard the luxurious, ill-fated R.M.S. Titanic.', 'titanic.jpg'],
    ['Avengers: Endgame', 2019, 8.4, 'Action', 'After the devastating events of Infinity War, the universe is in ruins. With the help of remaining allies, the Avengers assemble once more in order to reverse Thanos\' actions and restore balance to the universe.', 'endgame.jpg'],
    ['The Shawshank Redemption', 1994, 9.3, 'Drama', 'Two imprisoned men bond over a number of years, finding solace and eventual redemption through acts of common decency.', 'shawshank.jpg'],
    ['Jurassic Park', 1993, 8.1, 'Sci-Fi', 'A pragmatic paleontologist visiting an almost complete theme park is tasked with protecting a couple of kids after a power failure causes the park\'s cloned dinosaurs to run loose.', 'jurassic_park.jpg'],

    // Bollywood
    ['3 Idiots', 2009, 8.4, 'Comedy', 'Two friends are searching for their long lost companion. They revisit their college days and recall the memories of their friend who inspired them to think differently, even as the rest of the world called them "idiots".', '3_idiots.jpg'],
    ['Dangal', 2016, 8.4, 'Drama', 'Former wrestler Mahavir Singh Phogat and his two wrestler daughters struggle towards glory at the Commonwealth Games in the face of societal oppression.', 'dangal.jpg'],
    ['Sholay', 1975, 8.2, 'Action', 'After his family is murdered by a notorious and ruthless bandit, a former police officer enlists the services of two outlaws to capture him.', 'sholay.jpg'],
    ['Dilwale Dulhania Le Jayenge', 1995, 8.1, 'Romance', 'When Raj meets Simran in Europe, it isn\'t love at first sight but when Simran moves to India for an arranged marriage, love makes its presence felt.', 'ddlj.jpg'],
    ['Lagaan', 2001, 8.1, 'Drama', 'The people of a small village in Victorian India stake their future on a game of cricket against their ruthless British rulers.', 'lagaan.jpg'],
    ['Zindagi Na Milegi Dobara', 2011, 8.2, 'Drama', 'Three friends decide to turn their fantasy vacation into reality after one of their number becomes engaged.', 'znmd.jpg'],
    ['PK', 2014, 8.1, 'Comedy', 'A stranger in the city asks questions no one has asked before. Known only by his initials, P.K.\'s innocent questions and childlike curiosity will take him on a journey of love, laughter and letting go.', 'pk.jpg'],
    ['Baahubali: The Beginning', 2015, 8.0, 'Action', 'In ancient India, an adventurous and daring man becomes involved in a decades old feud between two warring people.', 'baahubali.jpg'],
    ['Gully Boy', 2019, 8.0, 'Drama', 'A coming-of-age story based on the lives of street rappers in Mumbai.', 'gully_boy.jpg'],
    ['Kabhi Khushi Kabhie Gham', 2001, 7.4, 'Drama', 'Yashvardhan Raichand is a rich man who breaks ties with his elder son Rahul after he marries a middle-class girl.', 'k3g.jpg']
];

echo "<h2>Seeding Movies...</h2>";

foreach ($movies as $movie) {
    list($title, $year, $rating, $genre_name, $desc, $image) = $movie;
    
    // Get/Create Genre ID
    $genre_id = get_genre_id($pdo, $genre_name);
    
    // List of available images (guaranteed to exist)
    $available_images = [
        'inception.jpg', 
        'dark_knight.jpg', 
        'interstellar.jpg', 
        'godfather.jpg', 
        'pulp_fiction.jpg', 
        'matrix.jpg'
    ];

    // Check if the specific image exists, if not, use random available one
    if (!file_exists('assets/uploads/' . $image)) {
        // Use a deterministic hash of the title to pick an image, so it stays consistent
        $index = abs(crc32($title)) % count($available_images);
        $image = $available_images[$index];
    }

    // Check if movie exists
    $stmt = $pdo->prepare("SELECT id FROM movies WHERE title = ?");
    $stmt->execute([$title]);
    if (!$stmt->fetch()) {
        $stmt = $pdo->prepare("INSERT INTO movies (title, release_year, rating, genre_id, description, poster_image) VALUES (?, ?, ?, ?, ?, ?)");
        if ($stmt->execute([$title, $year, $rating, $genre_id, $desc, $image])) {
            echo "<p>Added: $title</p>";
        } else {
            echo "<p style='color:red'>Failed to add: $title</p>";
        }
    } else {
        echo "<p style='color:gray'>Skipped (Exists): $title</p>";
    }
}

echo "<h3>Done!</h3>";
