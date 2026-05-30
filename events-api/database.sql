CREATE DATABASE IF NOT EXISTS events_db;
USE events_db;

CREATE TABLE IF NOT EXISTS events (
    id          INT(11)      NOT NULL AUTO_INCREMENT,
    title       VARCHAR(150) NOT NULL,
    description VARCHAR(300) DEFAULT '',
    date        DATE         NOT NULL,
    time        TIME         NOT NULL,
    location    VARCHAR(150) NOT NULL,
    organizer   VARCHAR(100) NOT NULL,
    category    VARCHAR(50)  NOT NULL,
    status      VARCHAR(20)  NOT NULL DEFAULT 'Upcoming',
    created_at  TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
);

INSERT INTO events (title, description, date, time, location, organizer, category, status) VALUES
('Intramurals 2026',        'Annual sports festival for all students',        '2026-06-10', '08:00:00', 'School Gymnasium',    'SSG',            'Sports',    'Upcoming'),
('Tech Summit',             'Latest trends in technology and AI',             '2026-06-15', '09:00:00', 'Auditorium Hall',     'IT Department',  'Academic',  'Upcoming'),
('Foundation Day',          'Celebration of the school founding anniversary', '2026-06-20', '07:00:00', 'School Ground',       'Administration', 'Cultural',  'Upcoming'),
('Seminar on Cybersecurity','Workshop on online safety and data protection',  '2026-05-30', '13:00:00', 'Computer Laboratory', 'IT Club',        'Seminar',   'Completed'),
('Graduation Ceremony',     'Moving up ceremony for graduating students',     '2026-07-01', '14:00:00', 'Main Auditorium',     'Registrar',      'Ceremony',  'Upcoming');
