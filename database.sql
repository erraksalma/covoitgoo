
CREATE DATABASE IF NOT EXISTS covoitgo;
USE covoitgo;


CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    password VARCHAR(255) NOT NULL
);


CREATE TABLE trips (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ville_depart VARCHAR(100) NOT NULL,
    ville_arrive VARCHAR(100) NOT NULL,
    heure TIME NOT NULL,
    date DATE NOT NULL,
    prix DECIMAL(8,2) NOT NULL,
    places_disponibles INT NOT NULL
);


CREATE TABLE reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    trip_id INT NOT NULL,
    status VARCHAR(30) NOT NULL DEFAULT 'pending',

    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (trip_id) REFERENCES trips(id)
);


CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    reservation_id INT NOT NULL,
    date_publication DATE NOT NULL,

    FOREIGN KEY (reservation_id) REFERENCES reservations(id)
);


mysql> USE covoitgoo;
Database changed
mysql> 
mysql> ALTER TABLE trips
    -> ADD COLUMN driver_id INT NULL AFTER id,
    -> ADD CONSTRAINT fk_trips_driver
    -> FOREIGN KEY (driver_id) REFERENCES users(id);
Query OK, 6 rows affected (0.05 sec)
Records: 6  Duplicates: 0  Warnings: 0

mysql> 



USE covoitgo;


INSERT INTO users (nom, email, phone, password) VALUES
('Ahmed', 'ahmed@gmail.com', '0611111111', 'test_hash_1'),
('Sara', 'sara@gmail.com', '0622222222', 'test_hash_2'),
('Youssef', 'youssef@gmail.com', '0633333333', 'test_hash_3'),
('Meriem', 'meriem@gmail.com', '0644444444', 'test_hash_4'),
('Omar', 'omar@gmail.com', '0655555555', 'test_hash_5');



INSERT INTO trips
(ville_depart, ville_arrive, heure, date, prix, places_disponibles)
VALUES
('Safi', 'Marrakech', '09:00:00', '2026-12-28', 80, 3),
('Casablanca', 'Rabat', '10:30:00', '2026-12-29', 50, 2),
('Marrakech', 'Agadir', '08:00:00', '2026-12-30', 100, 4),
('Rabat', 'Tanger', '14:00:00', '2026-12-31', 120, 3),
('Safi', 'Casablanca', '11:00:00', '2027-01-01', 90, 2),
('Agadir', 'Marrakech', '16:00:00', '2027-01-02', 110, 4);



INSERT INTO reservations (user_id, trip_id, status) VALUES
(1, 1, 'confirmed'),
(2, 1, 'confirmed'),
(3, 2, 'pending'),
(4, 2, 'confirmed'),
(5, 3, 'confirmed'),
(1, 4, 'pending'),
(2, 5, 'confirmed'),
(3, 6, 'confirmed');



INSERT INTO reviews (reservation_id, date_publication) VALUES
(1, '2026-12-28'),
(2, '2026-12-29'),
(3, '2026-12-30');

SELECT * FROM trips;
+----+--------------+--------------+----------+------------+--------+--------------------+
| id | ville_depart | ville_arrive | heure    | date       | prix   | places_disponibles |
+----+--------------+--------------+----------+------------+--------+--------------------+
|  1 | Safi         | Marrakech    | 09:00:00 | 2026-12-28 |  80.00 |                  3 |
|  2 | Casablanca   | Rabat        | 10:30:00 | 2026-12-29 |  50.00 |                  2 |
|  3 | Marrakech    | Agadir       | 08:00:00 | 2026-12-30 | 100.00 |                  4 |
|  4 | Rabat        | Tanger       | 14:00:00 | 2026-12-31 | 120.00 |                  3 |
|  5 | Safi         | Casablanca   | 11:00:00 | 2027-01-01 |  90.00 |                  2 |
|  6 | Agadir       | Marrakech    | 16:00:00 | 2027-01-02 | 110.00 |                  4 |
+----+--------------+--------------+----------+------------+--------+--------------------+
6 rows in set (0.00 sec)

mysql> 


SELECT
    ->     users.nom,
    ->     COUNT(reservations.id) AS nombre_reservations
    -> FROM users
    -> LEFT JOIN reservations
    ->     ON users.id = reservations.user_id
    -> GROUP BY users.id, users.nom;
+---------+---------------------+
| nom     | nombre_reservations |
+---------+---------------------+
| Ahmed   |                   2 |
| Sara    |                   2 |
| Youssef |                   2 |
| Meriem  |                   1 |
| Omar    |                   1 |
+---------+---------------------+
5 rows in set (0.01 sec)

mysql> 

SELECT
    ->     trips.ville_depart,
    ->     trips.ville_arrive,
    ->     COUNT(reservations.id) AS nombre_reservations
    -> FROM trips
    -> LEFT JOIN reservations
    ->     ON trips.id = reservations.trip_id
    -> GROUP BY trips.id, trips.ville_depart, trips.ville_arrive;
+--------------+--------------+---------------------+
| ville_depart | ville_arrive | nombre_reservations |
+--------------+--------------+---------------------+
| Safi         | Marrakech    |                   2 |
| Casablanca   | Rabat        |                   2 |
| Marrakech    | Agadir       |                   1 |
| Rabat        | Tanger       |                   1 |
| Safi         | Casablanca   |                   1 |
| Agadir       | Marrakech    |                   1 |
+--------------+--------------+---------------------+
6 rows in set (0.00 sec)

mysql> 

 UPDATE trips
    -> SET prix = 95
    -> WHERE id = 1;
Query OK, 1 row affected (0.01 sec)
Rows matched: 1  Changed: 1  Warnings: 0

mysql> 

DELETE FROM reviews
WHERE id = 3;