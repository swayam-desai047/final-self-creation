    -- Music Management System Database
    -- Database: self_creation
    -- Tables: tbl_artist, tbl_album, tbl_song

    -- Create database
    CREATE DATABASE IF NOT EXISTS self_creation;
    USE self_creation;

    -- Create Artist table (Parent table 1)
    CREATE TABLE IF NOT EXISTS tbl_artist (
        artist_id INT AUTO_INCREMENT PRIMARY KEY,
        fname VARCHAR(50) NOT NULL,
        lname VARCHAR(50) NOT NULL,
        email VARCHAR(100) NOT NULL,
        contact VARCHAR(15) NOT NULL
    );

    -- Create Album table (Parent table 2)
    CREATE TABLE IF NOT EXISTS tbl_album (
        album_id INT AUTO_INCREMENT PRIMARY KEY,
        album_name VARCHAR(100) NOT NULL,
        genre VARCHAR(50) NOT NULL,
        release_year INT NOT NULL
    );

    -- Create Song table (Child table)
    CREATE TABLE IF NOT EXISTS tbl_song (
        song_id INT AUTO_INCREMENT PRIMARY KEY,
        album_id INT NOT NULL,
        artist_id INT NOT NULL,
        song VARCHAR(100) NOT NULL,
        FOREIGN KEY (album_id) REFERENCES tbl_album(album_id) ON DELETE CASCADE,
        FOREIGN KEY (artist_id) REFERENCES tbl_artist(artist_id) ON DELETE CASCADE
    );

    -- Insert sample data for testing

    -- Sample Artists
    INSERT INTO tbl_artist (fname, lname, email, contact) VALUES
    ('John', 'Lennon', 'john.lennon@music.com', '1234567890'),
    ('Paul', 'McCartney', 'paul.mccartney@music.com', '1234567891'),
    ('Michael', 'Jackson', 'michael.jackson@music.com', '1234567892'),
    ('Taylor', 'Swift', 'taylor.swift@music.com', '1234567893'),
    ('Ed', 'Sheeran', 'ed.sheeran@music.com', '1234567894');

    -- Sample Albums
    INSERT INTO tbl_album (album_name, genre, release_year) VALUES
    ('Abbey Road', 'Rock', 1969),
    ('Thriller', 'Pop', 1982),
    ('1989', 'Pop', 2014),
    ('Divide', 'Pop', 2017),
    ('Imagine', 'Rock', 1971);

    -- Sample Songs
    INSERT INTO tbl_song (album_id, artist_id, song) VALUES
    (1, 1, 'Come Together'),
    (1, 2, 'Something'),
    (2, 3, 'Billie Jean'),
    (2, 3, 'Beat It'),
    (3, 4, 'Shake It Off'),
    (3, 4, 'Blank Space'),
    (4, 5, 'Shape of You'),
    (4, 5, 'Perfect'),
    (5, 1, 'Imagine'),
    (1, 1, 'Here Comes the Sun');