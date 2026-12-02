CREATE DATABASE IF NOT EXISTS medina_lgu CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE medina_lgu;

CREATE TABLE IF NOT EXISTS lgu_users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(60) NOT NULL UNIQUE,
  full_name VARCHAR(120) NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','editor') NOT NULL DEFAULT 'editor',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS lgu_settings (
  k VARCHAR(60) PRIMARY KEY,
  v TEXT
);

CREATE TABLE IF NOT EXISTS lgu_announcements (
  id INT AUTO_INCREMENT PRIMARY KEY,
  message VARCHAR(255) NOT NULL,
  level ENUM('info','warning','urgent') NOT NULL DEFAULT 'info',
  status ENUM('active','inactive') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS lgu_news (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(200) NOT NULL,
  category VARCHAR(60) NOT NULL DEFAULT 'General',
  summary VARCHAR(300),
  body MEDIUMTEXT NOT NULL,
  image VARCHAR(255),
  views INT NOT NULL DEFAULT 0,
  status ENUM('published','draft') NOT NULL DEFAULT 'published',
  published_at DATE NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX (status, published_at)
);

CREATE TABLE IF NOT EXISTS lgu_events (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(200) NOT NULL,
  description TEXT,
  venue VARCHAR(160),
  event_date DATETIME NOT NULL,
  image VARCHAR(255),
  status ENUM('published','draft') NOT NULL DEFAULT 'published',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX (event_date)
);

CREATE TABLE IF NOT EXISTS lgu_tourism (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(160) NOT NULL,
  category VARCHAR(60) NOT NULL DEFAULT 'Nature',
  description TEXT,
  location VARCHAR(200),
  tips VARCHAR(300),
  image VARCHAR(255),
  status ENUM('published','draft') NOT NULL DEFAULT 'published',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS lgu_charter_services (
  id INT AUTO_INCREMENT PRIMARY KEY,
  office VARCHAR(120) NOT NULL,
  service VARCHAR(200) NOT NULL,
  description TEXT,
  requirements TEXT,
  steps TEXT,
  fees VARCHAR(120) DEFAULT 'None',
  processing_time VARCHAR(80),
  person_responsible VARCHAR(120),
  status ENUM('published','draft') NOT NULL DEFAULT 'published',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX (office)
);

CREATE TABLE IF NOT EXISTS lgu_officials (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  position VARCHAR(120) NOT NULL,
  sort_order INT NOT NULL DEFAULT 0,
  photo VARCHAR(255)
);

CREATE TABLE IF NOT EXISTS lgu_ihealyou_programs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(160) NOT NULL,
  description TEXT,
  schedule VARCHAR(160),
  venue VARCHAR(160),
  status ENUM('active','inactive') NOT NULL DEFAULT 'active'
);

CREATE TABLE IF NOT EXISTS lgu_ihealyou_appointments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ref_code VARCHAR(20) NOT NULL UNIQUE,
  program_id INT NOT NULL,
  full_name VARCHAR(120) NOT NULL,
  contact VARCHAR(60) NOT NULL,
  barangay VARCHAR(100),
  preferred_date DATE NOT NULL,
  notes TEXT,
  status ENUM('pending','confirmed','completed','cancelled') NOT NULL DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (program_id) REFERENCES lgu_ihealyou_programs(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS lgu_feedback (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120),
  email VARCHAR(160),
  category ENUM('Suggestion','Complaint','Compliment','Inquiry') NOT NULL DEFAULT 'Suggestion',
  rating TINYINT NOT NULL DEFAULT 5,
  message TEXT NOT NULL,
  status ENUM('new','reviewed','resolved') NOT NULL DEFAULT 'new',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT IGNORE INTO lgu_settings (k, v) VALUES
('site_name','Local Government Unit of Medina'),
('tagline','Your official digital hub for news, services, events and health programs.'),
('mission','To deliver transparent, responsive and people-centered public service to every Medinahon.'),
('vision','A progressive, healthy, safe and resilient municipality where every citizen thrives.'),
('about','The Local Government Unit of Medina is committed to good governance, inclusive development and quality public service.'),
('address','Municipal Hall, Medina'),
('phone','(000) 000-0000'),
('email','info@medina.gov.example'),
('facebook','#'),
('population','0'),
('barangays','0'),
('land_area','0 sq km');

INSERT INTO lgu_announcements (message, level) VALUES
('Welcome to the new LGU Medina digital hub. SAMPLE announcement - edit in Admin.', 'info');

INSERT INTO lgu_news (title, category, summary, body, published_at) VALUES
('SAMPLE: LGU launches new digital portal','Announcement','The municipality introduces a new online hub for services and updates.','This is sample content. Replace it from the admin panel with your real news article.\n\nParagraphs are separated by blank lines.', CURDATE()),
('SAMPLE: Community health mission this month','Health','Free check-ups under the IHEALYOU program.','Sample article body. Edit or delete me in the admin panel.', CURDATE());

INSERT INTO lgu_events (title, description, venue, event_date) VALUES
('SAMPLE: Town Hall Dialogue','Open dialogue between citizens and local officials.','Municipal Hall', DATE_ADD(NOW(), INTERVAL 14 DAY)),
('SAMPLE: IHEALYOU Medical Mission','Free consultations, vitamins and screening.','Municipal Gymnasium', DATE_ADD(NOW(), INTERVAL 30 DAY));

INSERT INTO lgu_tourism (name, category, description, location, tips) VALUES
('SAMPLE: Scenic Viewpoint','Nature','Replace with a real tourist spot description.','Medina','Best visited early morning.'),
('SAMPLE: Heritage Plaza','Culture','Replace with a real cultural or heritage site.','Poblacion','Bring a camera.');

INSERT INTO lgu_charter_services (office, service, description, requirements, steps, fees, processing_time, person_responsible) VALUES
('Municipal Civil Registrar','SAMPLE: Issuance of Birth Certificate Copy','Request a certified copy of a birth record.','Valid ID\nCompleted request form','Fill out request form\nSubmit requirements\nPay fees\nReceive document','Per ordinance','15 minutes','Civil Registrar Staff'),
('Business Permits and Licensing Office','SAMPLE: Business Permit Application','Apply for or renew a business permit.','Barangay clearance\nDTI/SEC registration\nCedula','Submit application\nAssessment\nPayment\nRelease of permit','Assessed','1 to 3 days','BPLO Staff');

INSERT INTO lgu_officials (name, position, sort_order) VALUES
('Hon. Mayor Name','Municipal Mayor',1),
('Hon. Vice Mayor Name','Municipal Vice Mayor',2);

INSERT INTO lgu_ihealyou_programs (name, description, schedule, venue) VALUES
('General Check-up','Free basic consultation and vital signs monitoring.','Mon - Fri, 8:00 AM - 4:00 PM','Rural Health Unit'),
('Maternal & Child Care','Prenatal checkups, immunization and nutrition counseling.','Tue and Thu, 8:00 AM - 12:00 NN','Rural Health Unit'),
('Dental Services','Free tooth extraction and oral health education.','Wednesday, 8:00 AM - 3:00 PM','Rural Health Unit');
