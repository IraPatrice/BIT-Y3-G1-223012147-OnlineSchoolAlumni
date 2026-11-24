
USE alumni_management;

-- Sample alumni
INSERT INTO alumni (full_name, graduation_year, course, phone, email)
VALUES
('Jean Claude Mugisha', 2020, 'Business Information Technology', '0788123456', 'jean@example.com'),
('Marie Claire Uwase', 2021, 'Finance', '0788234567', 'marie@example.com'),
('Emmanuel Niyonzima', 2022, 'Computer Science', '0788345678', 'emmanuel@example.com');

-- Sample events
INSERT INTO events (title, event_date, venue, description)
VALUES
('Alumni Annual Reunion', '2026-12-20', 'Kigali Campus', 'Annual gathering of former students'),
('Career Development Workshop', '2027-01-15', 'University Hall', 'Career guidance and networking event');

-- Sample donations
INSERT INTO donations (alumni_id, event_id, amount)
VALUES
(1, 1, 50000.00),
(2, 1, 30000.00),
(3, NULL, 20000.00);
