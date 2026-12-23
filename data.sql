
-- Insertion des utilisateurs
INSERT INTO users (name, email, password, type) VALUES
('Ahmed', 'ahmed@gmail.com', 'hash_demo_01', 'conducteur'),
('Youssef', 'youssef@gmail.com', 'hash_demo_02', 'conducteur'),
('Omar', 'omar@gmail.com', 'hash_demo_03', 'conducteur'),
('Sara', 'sara@gmail.com', 'hash_demo_04', 'passager'),
('Salma', 'salma@gmail.com', 'hash_demo_05', 'passager'),
('Amine', 'amine@gmail.com', 'hash_demo_06', 'passager'),
('Nour', 'nour@gmail.com', 'hash_demo_07', 'passager');

-- Insertion des trajets
INSERT INTO trips
(id_conducteur, depart_city, arrival_city, hour, date, price, dispo_seats, status)
VALUES
(1, 'Marrakech', 'Casablanca', '08:00:00', '2026-12-01', 80.00, 5, 'terminé'),
(2, 'Rabat', 'Tanger', '09:30:00', '2026-12-02', 120.00, 7, 'terminé'),
(3, 'Marrakech', 'Agadir', '10:00:00', '2026-12-03', 70.00, 3, 'terminé'),
(1, 'Casablanca', 'Rabat', '14:00:00', '2026-12-04', 60.00, 2, 'terminé'),
(2, 'Fes', 'Meknes', '11:00:00', '2026-12-05', 40.00, 1, 'terminé'),
(3, 'Agadir', 'Marrakech', '16:00:00', '2026-12-06', 75.00, 5, 'terminé'),
(1, 'Casablanca', 'Marrakech', '08:30:00', '2026-12-28', 100.00, 3, 'planifié');

-- Insertion des réservations
INSERT INTO Reservations
(id_passager, id_trip, nombre_seats, date, status)
VALUES
(4, 1, 1, '2026-11-25', 'confirmée'),
(5, 2, 2, '2026-11-26', 'confirmée'),
(6, 3, 1, '2026-11-27', 'confirmée'),
(7, 4, 2, '2026-11-28', 'confirmée'),
(4, 5, 1, '2026-11-29', 'confirmée'),
(5, 6, 1, '2026-11-30', 'confirmée'),
(6, 7, 2, '2026-12-20', 'en_attente');

-- Insertion des avis
INSERT INTO Reviews
(id_reservation, avis, date)
VALUES
(1, 'Conducteur ponctuel et trajet agréable.', '2026-12-01'),
(2, 'Très bonne expérience, je recommande.', '2026-12-02'),
(3, 'Voyage confortable et sécurisé.', '2026-12-03'),
(4, 'Conducteur professionnel et sympathique.', '2026-12-04'),
(5, 'Trajet rapide et très agréable.', '2026-12-05'),
(6, 'Bonne communication et respect des horaires.', '2026-12-06');
