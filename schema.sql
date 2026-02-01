-- CREATE DATABASE IF NOT EXISTS movie_db;
-- USE movie_db;

-- -- Genres Table
-- CREATE TABLE IF NOT EXISTS genres (
--     id INT AUTO_INCREMENT PRIMARY KEY,
--     name VARCHAR(100) NOT NULL UNIQUE
-- );

-- -- Cast Table
-- CREATE TABLE IF NOT EXISTS cast (
--     id INT AUTO_INCREMENT PRIMARY KEY,
--     name VARCHAR(255) NOT NULL,
--     bio TEXT
-- );

-- -- Movies Table
-- CREATE TABLE IF NOT EXISTS movies (
--     id INT AUTO_INCREMENT PRIMARY KEY,
--     title VARCHAR(255) NOT NULL,
--     release_year INT,
--     rating DECIMAL(3,1),
--     genre_id INT,
--     description TEXT,
--     poster_image VARCHAR(255),
--     created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
--     FOREIGN KEY (genre_id) REFERENCES genres(id) ON DELETE SET NULL
-- );

-- -- Movie_Cast Junction Table
-- CREATE TABLE IF NOT EXISTS movie_cast (
--     movie_id INT,
--     cast_id INT,
--     role VARCHAR(255),
--     PRIMARY KEY (movie_id, cast_id),
--     FOREIGN KEY (movie_id) REFERENCES movies(id) ON DELETE CASCADE,
--     FOREIGN KEY (cast_id) REFERENCES cast(id) ON DELETE CASCADE
-- );

-- -- Sample Data
-- INSERT INTO genres (name) VALUES ('Action'), ('Drama'), ('Comedy'), ('Sci-Fi'), ('Horror');

-- INSERT INTO cast (name, bio) VALUES 
-- ('Leonardo DiCaprio', 'American actor and producer.'),
-- ('Morgan Freeman', 'American actor, director, and narrator.'),
-- ('Keanu Reeves', 'Canadian actor.');

-- INSERT INTO movies (title, release_year, rating, genre_id, description, poster_image) VALUES
-- ('Inception', 2010, 8.8, 4, 'A thief who steals corporate secrets through the use of dream-sharing technology.', 'inception.jpg'),
-- ('The Dark Knight', 2008, 9.0, 1, 'When the menace known as the Joker wreaks havoc and chaos on the people of Gotham.', 'dark_knight.jpg');

-- INSERT INTO movie_cast (movie_id, cast_id, role) VALUES
-- (1, 1, 'Cobb'),
-- (2, 2, 'Lucius Fox');


CREATE DATABASE IF NOT EXISTS movie_db;
USE movie_db;

-- Genres Table
CREATE TABLE IF NOT EXISTS genres (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- Cast Table (RENAMED to cast_members to avoid keyword conflict)
CREATE TABLE IF NOT EXISTS cast_members (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    bio TEXT
) ENGINE=InnoDB;

-- Movies Table
CREATE TABLE IF NOT EXISTS movies (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    release_year INT NOT NULL,
    rating DECIMAL(3,1) NOT NULL,
    genre_id INT NULL,
    description TEXT,
    poster_image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_movies_genre
        FOREIGN KEY (genre_id) REFERENCES genres(id)
        ON DELETE SET NULL
) ENGINE=InnoDB;

-- Movie_Cast Junction Table (Many-to-Many)
CREATE TABLE IF NOT EXISTS movie_cast (
    movie_id INT NOT NULL,
    cast_id INT NOT NULL,
    role VARCHAR(255),

    PRIMARY KEY (movie_id, cast_id),

    CONSTRAINT fk_movie
        FOREIGN KEY (movie_id) REFERENCES movies(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_cast
        FOREIGN KEY (cast_id) REFERENCES cast_members(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

-- Sample Data
INSERT INTO genres (name) VALUES 
('Action'), ('Drama'), ('Comedy'), ('Sci-Fi'), ('Horror');

INSERT INTO cast_members (name, bio) VALUES 
('Leonardo DiCaprio', 'American actor and producer.'),
('Morgan Freeman', 'American actor, director, and narrator.'),
('Keanu Reeves', 'Canadian actor.');

INSERT INTO movies (title, release_year, rating, genre_id, description, poster_image) VALUES
('Inception', 2010, 8.8, 4, 'A thief who steals corporate secrets through dream-sharing technology.', 'inception.jpg'),
('The Dark Knight', 2008, 9.0, 1, 'Batman faces Joker in Gotham.', 'dark_knight.jpg');

INSERT INTO movie_cast (movie_id, cast_id, role) VALUES
(1, 1, 'Cobb'),
(2, 2, 'Lucius Fox');
