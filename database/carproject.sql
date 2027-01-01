-- Creates every table and ten sample cars. Import this into an empty database called carproject.
SET NAMES utf8mb4;

CREATE TABLE users (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name          VARCHAR(80)  NOT NULL,
  email         VARCHAR(190) NOT NULL UNIQUE,
  phone         VARCHAR(16)  NOT NULL,
  licence       VARCHAR(20)  NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  is_admin      TINYINT(1)   NOT NULL DEFAULT 0,
  created_at    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE cars (
  id      INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name    VARCHAR(40)  NOT NULL,
  body    ENUM('hatch','sedan','suv','jeep','van','sport') NOT NULL,
  colour  CHAR(7)      NOT NULL,
  fuel    ENUM('Petrol','Diesel','CNG','Electric') NOT NULL,
  gears   ENUM('Manual','Automatic') NOT NULL,
  seats   TINYINT UNSIGNED NOT NULL,
  price   INT UNSIGNED NOT NULL COMMENT 'rupees a day',
  active  TINYINT(1)   NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE bookings (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  car_id      INT UNSIGNED NOT NULL,
  user_id     INT UNSIGNED NOT NULL,
  start_date  DATE NOT NULL,
  end_date    DATE NOT NULL,
  pickup      VARCHAR(120) NOT NULL,
  destination VARCHAR(120) NOT NULL,
  total       INT UNSIGNED NOT NULL,
  status      ENUM('unpaid','waiting','approved','returned','cancelled') NOT NULL DEFAULT 'unpaid',
  created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY car_dates (car_id, start_date, end_date),
  CONSTRAINT booking_car  FOREIGN KEY (car_id)  REFERENCES cars (id)  ON DELETE CASCADE,
  CONSTRAINT booking_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE payments (
  booking_id INT UNSIGNED NOT NULL PRIMARY KEY,
  amount     INT UNSIGNED NOT NULL,
  paid_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT payment_booking FOREIGN KEY (booking_id) REFERENCES bookings (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE feedback (
  id         INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  user_id    INT UNSIGNED NOT NULL,
  comment    VARCHAR(1000) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT feedback_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Slows down anyone guessing passwords.
CREATE TABLE login_attempts (
  who CHAR(64) NOT NULL,
  at  INT UNSIGNED NOT NULL,
  KEY who_at (who, at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO cars (name, body, colour, fuel, gears, seats, price) VALUES
('Swift',       'hatch', '#e8354a', 'Petrol',   'Manual',    5, 1000),
('City',        'sedan', '#f4f1ea', 'Petrol',   'Automatic', 5, 1800),
('Creta',       'suv',   '#2f6fdb', 'Diesel',   'Automatic', 5, 2400),
('Thar',        'jeep',  '#2c7a52', 'Diesel',   'Manual',    4, 3200),
('Innova',      'van',   '#c9ced6', 'Diesel',   'Manual',    7, 2900),
('Nexon EV',    'suv',   '#16b0a4', 'Electric', 'Automatic', 5, 2200),
('Baleno',      'hatch', '#ffc928', 'CNG',      'Manual',    5, 1100),
('Porsche',     'sport', '#8d6be8', 'Petrol',   'Automatic', 2, 12000),
('Ferrari',     'sport', '#d81e2c', 'Petrol',   'Automatic', 2, 18000),
('Lamborghini', 'sport', '#9fd52b', 'Petrol',   'Automatic', 2, 20000);
