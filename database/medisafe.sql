CREATE DATABASE IF NOT EXISTS if0_42582099_medisafe CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE if0_42582099_medisafe;

DROP TABLE IF EXISTS notifications;
DROP TABLE IF EXISTS prescriptions;
DROP TABLE IF EXISTS reviews;
DROP TABLE IF EXISTS payments;
DROP TABLE IF EXISTS order_items;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS coupons;
DROP TABLE IF EXISTS drug_interactions;
DROP TABLE IF EXISTS medicines;
DROP TABLE IF EXISTS brands;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(160) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('user','admin','pharmacist','rider') NOT NULL DEFAULT 'user',
    phone VARCHAR(30),
    address TEXT,
    is_blocked TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT
);

CREATE TABLE brands (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    manufacturer VARCHAR(160)
);

CREATE TABLE medicines (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT,
    brand_id INT,
    name VARCHAR(140) NOT NULL,
    generic_name VARCHAR(140),
    disease VARCHAR(140),
    description TEXT,
    dosage VARCHAR(120),
    side_effects TEXT,
    price DECIMAL(10,2) NOT NULL DEFAULT 0,
    stock INT NOT NULL DEFAULT 0,
    expiry_date DATE,
    image_url VARCHAR(500),
    prescription_required TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
    FOREIGN KEY (brand_id) REFERENCES brands(id) ON DELETE SET NULL
);

CREATE TABLE drug_interactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    medicine_a_id INT NOT NULL,
    medicine_b_id INT NOT NULL,
    severity ENUM('Severe','Moderate','Mild','Safe') NOT NULL,
    warning VARCHAR(255) NOT NULL,
    side_effects TEXT,
    recommendation TEXT,
    alternatives TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (medicine_a_id) REFERENCES medicines(id) ON DELETE CASCADE,
    FOREIGN KEY (medicine_b_id) REFERENCES medicines(id) ON DELETE CASCADE
);

CREATE TABLE coupons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(40) NOT NULL UNIQUE,
    discount_percent DECIMAL(5,2) NOT NULL DEFAULT 0,
    expires_at DATE,
    is_active TINYINT(1) NOT NULL DEFAULT 1
);

CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    status ENUM('Pending','Confirmed','Shipped','Delivered','Cancelled') NOT NULL DEFAULT 'Pending',
    payment_method ENUM('COD','Online') NOT NULL DEFAULT 'COD',
    address TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    medicine_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (medicine_id) REFERENCES medicines(id) ON DELETE CASCADE
);

CREATE TABLE payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    status ENUM('Pending','Paid','Failed') NOT NULL DEFAULT 'Pending',
    transaction_ref VARCHAR(120),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
);

CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    medicine_id INT NOT NULL,
    rating INT NOT NULL,
    comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (medicine_id) REFERENCES medicines(id) ON DELETE CASCADE
);

CREATE TABLE prescriptions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    file_path VARCHAR(255) NOT NULL,
    status ENUM('Pending','Approved','Rejected') NOT NULL DEFAULT 'Pending',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    message VARCHAR(255) NOT NULL,
    is_read TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

INSERT INTO users (name, email, password, role, phone, address) VALUES
('Admin User', 'admin@medisafe.test', '$2y$10$JvEmhdssckOOfQwMsAivhe7nNGCi39gZQVn7PqsYADqnEid.GmPmG', 'admin', '03000000000', 'MediSafe HQ'),
('Demo User', 'user@medisafe.test', '$2y$10$JvEmhdssckOOfQwMsAivhe7nNGCi39gZQVn7PqsYADqnEid.GmPmG', 'user', '03111111111', 'Lahore, Pakistan');

INSERT INTO categories (name, description) VALUES
('Pain Relief', 'Pain and inflammation medicines'),
('Antibiotics', 'Prescription antimicrobial medicines'),
('Diabetes Care', 'Medicines for diabetes management'),
('Heart Health', 'Cardiovascular medicines'),
('Allergy', 'Allergy and cold relief');

INSERT INTO brands (name, manufacturer) VALUES
('HealthPlus', 'HealthPlus Pharma'),
('MediCore', 'MediCore Labs'),
('CareWell', 'CareWell Pharmaceuticals'),
('LifeNova', 'LifeNova Healthcare');

INSERT INTO medicines (category_id, brand_id, name, generic_name, disease, description, dosage, side_effects, price, stock, expiry_date, image_url, prescription_required) VALUES
(1, 1, 'Aspirin', 'Acetylsalicylic Acid', 'Pain, heart protection', 'Used for pain relief, fever reduction, and blood thinning under medical advice.', '75mg to 325mg as advised', 'Stomach irritation, bleeding risk', 120, 55, '2027-04-30', 'https://images.unsplash.com/photo-1587854692152-cbe660dbde88?auto=format&fit=crop&w=800&q=80', 0),
(1, 2, 'Ibuprofen', 'Ibuprofen', 'Pain, inflammation', 'Non-steroidal anti-inflammatory medicine for pain and swelling.', '200mg to 400mg as advised', 'Stomach pain, nausea, dizziness', 180, 70, '2027-02-15', 'https://images.unsplash.com/photo-1471864190281-a93a3070b6de?auto=format&fit=crop&w=800&q=80', 0),
(4, 3, 'Warfarin', 'Warfarin Sodium', 'Blood clot prevention', 'Anticoagulant medicine used to prevent blood clots.', 'Dose adjusted by doctor', 'Bleeding, bruising', 450, 24, '2026-11-20', 'https://images.unsplash.com/photo-1550572017-edd951aa8f72?auto=format&fit=crop&w=800&q=80', 1),
(2, 2, 'Amoxicillin', 'Amoxicillin', 'Bacterial infection', 'Antibiotic used for selected bacterial infections.', '500mg every 8 hours as prescribed', 'Diarrhea, rash, nausea', 320, 42, '2027-01-10', 'https://images.unsplash.com/photo-1579154204601-01588f351e67?auto=format&fit=crop&w=800&q=80', 1),
(3, 4, 'Metformin', 'Metformin HCl', 'Type 2 diabetes', 'Helps control blood sugar in type 2 diabetes.', '500mg to 1000mg as prescribed', 'Nausea, stomach upset', 260, 60, '2027-06-01', 'https://images.unsplash.com/photo-1585435557343-3b092031a831?auto=format&fit=crop&w=800&q=80', 1),
(5, 1, 'Cetirizine', 'Cetirizine HCl', 'Allergy', 'Antihistamine used for allergies and itching.', '10mg once daily', 'Drowsiness, dry mouth', 90, 100, '2028-03-18', 'https://images.unsplash.com/photo-1587854680352-936b22b91030?auto=format&fit=crop&w=800&q=80', 0),
(5, 3, 'Diphenhydramine', 'Diphenhydramine HCl', 'Allergy, sleep aid', 'Antihistamine that may cause strong drowsiness.', '25mg to 50mg as advised', 'Drowsiness, dry mouth, confusion', 110, 35, '2027-12-05', 'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?auto=format&fit=crop&w=800&q=80', 0);

INSERT INTO drug_interactions (medicine_a_id, medicine_b_id, severity, warning, side_effects, recommendation, alternatives) VALUES
(1, 2, 'Severe', 'Risk of stomach bleeding', 'Stomach bleeding, abdominal pain, dizziness', 'Avoid taking together without doctor consultation.', 'Paracetamol may be considered for pain if suitable.'),
(1, 3, 'Severe', 'High bleeding risk', 'Unusual bruising, blood in stool, prolonged bleeding', 'Use only under strict medical supervision.', 'Doctor may adjust anticoagulant plan.'),
(2, 3, 'Moderate', 'Increased bleeding and kidney risk', 'Bleeding, kidney strain, stomach irritation', 'Ask a pharmacist or doctor before combining.', 'Use non-NSAID pain relief if approved.'),
(5, 3, 'Moderate', 'Metformin effect may need monitoring during illness or treatment changes', 'Blood sugar changes, weakness', 'Monitor blood sugar and consult doctor if symptoms occur.', 'Doctor may adjust diabetes medicine.'),
(6, 7, 'Mild', 'Increased drowsiness', 'Sleepiness, slow reaction time, dry mouth', 'Avoid driving and alcohol when taking together.', 'Use one antihistamine at a time unless advised.'),
(4, 6, 'Safe', 'No major interaction in the local database', 'No specific combined side effects recorded', 'Use as directed and report unexpected symptoms.', 'Not required.');

INSERT INTO orders (id, user_id, total, status, payment_method, address) VALUES
(1001, 2, 210.00, 'Shipped', 'COD', 'Lahore, Pakistan');

INSERT INTO order_items (order_id, medicine_id, quantity, price) VALUES
(1001, 1, 1, 120.00),
(1001, 6, 1, 90.00);
