CREATE DATABASE IF NOT EXISTS parking_permit_db;
USE parking_permit_db;

CREATE TABLE permits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    owner_name VARCHAR(100) NOT NULL,
    vehicle_plate VARCHAR(20) NOT NULL,
    valid_from DATE NOT NULL,
    valid_until DATE NOT NULL
);

INSERT INTO permits (owner_name, vehicle_plate, valid_from, valid_until) VALUES
    ('Quinn Navarro', 'GHI-2468', '2026-11-10', '2026-11-12'),
    ('Blake Torres', 'ABC-1234', '2026-11-15', '2026-11-20'),
    ('Reese Domingo', 'XYZ-7890', '2026-12-01', '2026-12-31'),
    ('Drew Salazar', 'DEF-3691', '2026-12-05', '2026-12-06'),
    ('Parker Villareal', 'MNO-1472', '2027-01-04', '2027-01-18'),
    ('Jules Abad', 'PQR-5820', '2027-02-01', '2027-02-28');
