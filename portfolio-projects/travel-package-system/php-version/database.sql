CREATE DATABASE IF NOT EXISTS travel_package_db;
USE travel_package_db;

CREATE TABLE packages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    package_name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    available_seats INT NOT NULL
);

INSERT INTO packages (package_name, category, price, available_seats) VALUES
    ('Weekend City Tour', 'Local Tour', 750.50, 20),
    ('Island Hopping Adventure', 'Beach', 2499.00, 12),
    ('Mountain Trek Day Hike', 'Adventure', 1350.75, 0),
    ('Heritage Church Tour', 'Cultural', 600.00, 30),
    ('Sunset Cruise', 'Leisure', 1899.99, 8),
    ('Family Farm Visit', 'Local Tour', 550.25, 25);
