
CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(80) NOT NULL,
    description VARCHAR(255),
    price INT NOT NULL
);

CREATE TABLE projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    category VARCHAR(30) NOT NULL,
    description TEXT NOT NULL
);

CREATE TABLE requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code CHAR(10) UNIQUE NOT NULL,
    name VARCHAR(80) NOT NULL,
    email VARCHAR(120) NOT NULL,
    service_id INT NOT NULL,
    details TEXT NOT NULL,
    status ENUM('Received','In progress','Review','Completed') DEFAULT 'Received',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY(service_id) REFERENCES services(id)
);

CREATE TABLE messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(80),
    email VARCHAR(120),
    message TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO services(name,description,price)
VALUES
('Business website','A fast, responsive site for your company.',40000),
('Online store','Product catalogue and order management.',90000),
('UI/UX design','Wireframes and clickable prototypes.',25000);

INSERT INTO projects(title,category,description)
VALUES
('GreenCart','Store','Sample project: a grocery store with category search.'),
('MediSlot','Web app','Sample project: appointment booking for a clinic.'),
('Chai House','Website','Sample project: menu and table reservations for a cafe.');
