CREATE DATABASE IF NOT EXISTS volunteer_assignment_db;
USE volunteer_assignment_db;

CREATE TABLE assignments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    volunteer_number VARCHAR(30) NOT NULL,
    volunteer_name VARCHAR(100) NOT NULL,
    assignment_name VARCHAR(100) NOT NULL,
    service_period VARCHAR(50) NOT NULL,
    status VARCHAR(20) NOT NULL
);

INSERT INTO assignments (volunteer_number, volunteer_name, assignment_name, service_period, status) VALUES
    ('VOL-001', 'Riley Mendoza', 'Community Cleanup', 'November 2026', 'Assigned'),
    ('VOL-002', 'Sam Villanueva', 'Feeding Program', 'November 2026', 'Assigned'),
    ('VOL-003', 'Alex Ramos', 'Tree Planting', 'October 2026', 'Released'),
    ('VOL-004', 'Jess Ocampo', 'Reading Tutor', 'November - December 2026', 'Assigned'),
    ('VOL-005', 'Kai Dela Pena', 'Disaster Relief Packing', 'September 2026', 'Released'),
    ('VOL-006', 'Robin Aquino', 'Medical Mission Support', 'December 2026', 'Assigned');
