CREATE TABLE IF NOT EXISTS events (
    id INT UNSIGNED NOT NULL PRIMARY KEY,
    title VARCHAR(160) NOT NULL,
    category VARCHAR(80) NOT NULL,
    event_date DATE NOT NULL,
    event_time TIME NOT NULL,
    location VARCHAR(160) NOT NULL,
    capacity INT UNSIGNED NOT NULL,
    summary VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    organizer VARCHAR(160) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS registrations (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    submitted_at DATETIME NOT NULL,
    name VARCHAR(160) NOT NULL,
    student_id VARCHAR(20) NOT NULL,
    email VARCHAR(180) NOT NULL,
    event_id INT UNSIGNED NOT NULL,
    event_title VARCHAR(160) NOT NULL,
    UNIQUE KEY unique_student_event (student_id, event_id),
    INDEX registrations_event_id_index (event_id),
    CONSTRAINT registrations_event_id_foreign
        FOREIGN KEY (event_id) REFERENCES events(id)
        ON UPDATE CASCADE
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO events (id, title, category, event_date, event_time, location, capacity, summary, description, organizer) VALUES
(1, 'Digital Skills Bootcamp', 'Workshop', '2026-08-03', '10:00:00', 'Innovation Lab 204', 40, 'A practical morning for students who want stronger web and productivity skills.', 'Students rotate through short stations for HTML structure, CSS page styling, file organization, and responsible AI use. The session ends with a mini challenge where students improve a small event page.', 'Student Engagement Department'),
(2, 'Research Seminar: Smart Campus Ideas', 'Seminar', '2026-08-08', '13:30:00', 'Conference Hall B', 90, 'A student-friendly seminar about technology ideas that improve campus life.', 'Faculty guests introduce smart campus examples such as booking systems, digital signage, and energy dashboards. Students discuss which ideas could be realistic for their own university.', 'IT Club'),
(3, 'Campus Innovation Challenge', 'Competition', '2026-08-15', '09:00:00', 'Main Auditorium', 120, 'A team competition where students design simple solutions for common campus problems.', 'Teams choose a real student problem, sketch a web solution, and pitch it to a judging panel. The event supports communication, design thinking, and prototype planning.', 'Entrepreneurship Unit'),
(4, 'Career Portfolio Studio', 'Workshop', '2026-08-20', '11:00:00', 'Learning Commons', 35, 'A guided studio for building a clean student portfolio and CV checklist.', 'Students prepare a simple portfolio plan, organize sample projects, and review how to present skills clearly. Peer review time is included so every attendee leaves with useful feedback.', 'Career Services'),
(5, 'Community Service Planning Trip', 'Trip', '2026-08-28', '08:30:00', 'North Gate Meeting Point', 50, 'A planning visit for students interested in volunteering projects outside campus.', 'Participants meet local community partners, identify possible service activities, and return with a small project plan for the semester. Transportation is arranged by the department.', 'Student Affairs'),
(6, 'Data Visualization Mini Lab', 'Workshop', '2026-09-02', '12:00:00', 'Computer Lab 3', 32, 'A hands-on lab about turning simple survey data into useful charts and tables.', 'Students clean a small CSV file, choose suitable chart types, and discuss how visual design affects understanding. No advanced programming experience is required.', 'IT Club')
ON DUPLICATE KEY UPDATE
    title = VALUES(title),
    category = VALUES(category),
    event_date = VALUES(event_date),
    event_time = VALUES(event_time),
    location = VALUES(location),
    capacity = VALUES(capacity),
    summary = VALUES(summary),
    description = VALUES(description),
    organizer = VALUES(organizer);
