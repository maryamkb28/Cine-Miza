CREATE DATABASE IF NOT EXISTS cinemiza CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE cinemiza;

CREATE TABLE users (
                       id INT AUTO_INCREMENT PRIMARY KEY,
                       username VARCHAR(50) UNIQUE NOT NULL,
                       email VARCHAR(100) UNIQUE NOT NULL,
                       password VARCHAR(255) NOT NULL,
                       role ENUM('user', 'admin') DEFAULT 'user',
                       created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE movies (
                        id INT PRIMARY KEY,
                        title VARCHAR(255) NOT NULL,
                        overview TEXT,
                        poster_path VARCHAR(255),
                        release_date DATE,
                        vote_average DECIMAL(3,1),
                        genres VARCHAR(255)
);

CREATE TABLE favorites (
                           id INT AUTO_INCREMENT PRIMARY KEY,
                           user_id INT NOT NULL,
                           movie_id INT NOT NULL,
                           created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                           FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
                           FOREIGN KEY (movie_id) REFERENCES movies(id) ON DELETE CASCADE,
                           UNIQUE KEY unique_fav (user_id, movie_id)
);

CREATE TABLE ratings (
                         id INT AUTO_INCREMENT PRIMARY KEY,
                         user_id INT NOT NULL,
                         movie_id INT NOT NULL,
                         rating TINYINT NOT NULL CHECK (rating BETWEEN 1 AND 5),
                         FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
                         FOREIGN KEY (movie_id) REFERENCES movies(id) ON DELETE CASCADE,
                         UNIQUE KEY unique_rating (user_id, movie_id)
);