-- Database: nt_spa_booking

DROP TABLE IF EXISTS package_logs;
DROP TABLE IF EXISTS appointments;
DROP TABLE IF EXISTS packages;
DROP TABLE IF EXISTS rooms;
DROP TABLE IF EXISTS services;
DROP TABLE IF EXISTS employees;
DROP TABLE IF EXISTS customers;

CREATE TABLE customers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(120) NOT NULL,
  phone VARCHAR(20) NOT NULL UNIQUE,
  gender ENUM('M','F','O') DEFAULT 'O',
  note TEXT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE employees (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(120) NOT NULL,
  phone VARCHAR(20) NULL,
  role ENUM('receptionist','technician','manager','admin') DEFAULT 'technician',
  level TINYINT DEFAULT 1,
  active TINYINT(1) DEFAULT 1,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE services (
  id INT AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(50) NOT NULL UNIQUE,
  name_vi VARCHAR(200) NOT NULL,
  duration_min INT NOT NULL DEFAULT 60,
  min_gap_days INT NOT NULL DEFAULT 10, -- khoảng cách khuyến nghị (triệt lông 10-15 ngày)
  room_type VARCHAR(50) NULL,
  price_default DECIMAL(12,2) DEFAULT 0,
  active TINYINT(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE rooms (
  id INT AUTO_INCREMENT PRIMARY KEY,
  floor VARCHAR(10) NULL,
  name VARCHAR(50) NOT NULL,
  bed_no VARCHAR(20) NULL,
  room_type VARCHAR(50) NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE packages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  customer_id INT NOT NULL,
  service_id INT NOT NULL,
  type ENUM('SESSIONS','ONE_YEAR','FOREVER') NOT NULL,
  total_sessions INT NULL,
  remaining_sessions INT NULL,
  start_date DATE DEFAULT (CURRENT_DATE),
  end_date DATE NULL,
  status ENUM('ACTIVE','PAUSED','EXPIRED') DEFAULT 'ACTIVE',
  CONSTRAINT fk_pkg_customer FOREIGN KEY (customer_id) REFERENCES customers(id),
  CONSTRAINT fk_pkg_service FOREIGN KEY (service_id) REFERENCES services(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE appointments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  customer_id INT NOT NULL,
  service_id INT NOT NULL,
  package_id INT NULL,
  date DATE NOT NULL,
  start_time TIME NOT NULL,
  end_time TIME NOT NULL,
  room_id INT NOT NULL,
  technician_id INT NOT NULL,
  status ENUM('BOOKED','CONFIRMED','IN_SERVICE','DONE','NO_SHOW','CANCELLED') DEFAULT 'BOOKED',
  channel ENUM('FB','IG','PHONE','WALKIN','OTHER') DEFAULT 'OTHER',
  notes TEXT NULL,
  deposit_amount DECIMAL(12,2) NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NULL,
  INDEX idx_date (date),
  INDEX idx_tech_date (technician_id, date),
  INDEX idx_room_date (room_id, date),
  CONSTRAINT fk_appt_customer FOREIGN KEY (customer_id) REFERENCES customers(id),
  CONSTRAINT fk_appt_service FOREIGN KEY (service_id) REFERENCES services(id),
  CONSTRAINT fk_appt_room FOREIGN KEY (room_id) REFERENCES rooms(id),
  CONSTRAINT fk_appt_tech FOREIGN KEY (technician_id) REFERENCES employees(id),
  CONSTRAINT fk_appt_package FOREIGN KEY (package_id) REFERENCES packages(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE package_logs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  package_id INT NOT NULL,
  appointment_id INT NULL,
  delta_sessions INT NULL, -- -1 khi DONE gói buổi
  note VARCHAR(255) NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_pkglog_pkg FOREIGN KEY (package_id) REFERENCES packages(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed mẫu
INSERT INTO services (code, name_vi, duration_min, min_gap_days, room_type, price_default) VALUES
('TRIET_FULL', 'Triệt lông toàn thân', 90, 12, 'laser', 1500000.00),
('TRIET_NACH', 'Triệt nách', 30, 12, 'laser', 200000.00),
('TRIET_TAY', 'Triệt lông tay', 45, 12, 'laser', 400000.00),
('TRIET_CHAN', 'Triệt lông chân', 60, 12, 'laser', 600000.00),
('CHAM_SOC_DA', 'Chăm sóc da mặt', 60, 7, 'facial', 800000.00),
('TAY_TE_BAO_CHET', 'Tẩy tế bào chết toàn thân', 45, 14, 'facial', 500000.00);

INSERT INTO employees (full_name, role, level) VALUES
('Nguyễn Thu Hà', 'technician', 3),
('Trần Minh Anh', 'technician', 2),
('Lê Thị Hương', 'technician', 2),
('Phạm Văn Đức', 'technician', 1),
('Hoàng Thị Mai', 'receptionist', 1);

INSERT INTO rooms (floor, name, bed_no, room_type) VALUES
('L1', 'Phòng Laser 1', 'G1', 'laser'),
('L1', 'Phòng Laser 2', 'G2', 'laser'),
('L1', 'Phòng Laser 3', 'G3', 'laser'),
('L2', 'Phòng Facial 1', 'F1', 'facial'),
('L2', 'Phòng Facial 2', 'F2', 'facial');
