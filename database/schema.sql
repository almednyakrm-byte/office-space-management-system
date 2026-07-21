CREATE TABLE users (
  id INT AUTO_INCREMENT,
  username VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('guest', 'user', 'admin') NOT NULL DEFAULT 'guest',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY (email)
);

CREATE TABLE offices (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  capacity INT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE rooms (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  capacity INT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE employees (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY (email)
);

CREATE TABLE office_users (
  id INT AUTO_INCREMENT,
  office_id INT NOT NULL,
  user_id INT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY (office_id),
  KEY (user_id),
  CONSTRAINT fk_office_users_office FOREIGN KEY (office_id) REFERENCES offices (id),
  CONSTRAINT fk_office_users_user FOREIGN KEY (user_id) REFERENCES users (id)
);

CREATE TABLE room_users (
  id INT AUTO_INCREMENT,
  room_id INT NOT NULL,
  user_id INT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY (room_id),
  KEY (user_id),
  CONSTRAINT fk_room_users_room FOREIGN KEY (room_id) REFERENCES rooms (id),
  CONSTRAINT fk_room_users_user FOREIGN KEY (user_id) REFERENCES users (id)
);

CREATE TABLE employee_users (
  id INT AUTO_INCREMENT,
  employee_id INT NOT NULL,
  user_id INT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY (employee_id),
  KEY (user_id),
  CONSTRAINT fk_employee_users_employee FOREIGN KEY (employee_id) REFERENCES employees (id),
  CONSTRAINT fk_employee_users_user FOREIGN KEY (user_id) REFERENCES users (id)
);

CREATE TABLE schedules (
  id INT AUTO_INCREMENT,
  user_id INT NOT NULL,
  office_id INT,
  room_id INT,
  start_time DATETIME NOT NULL,
  end_time DATETIME NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY (user_id),
  KEY (office_id),
  KEY (room_id),
  CONSTRAINT fk_schedules_user FOREIGN KEY (user_id) REFERENCES users (id),
  CONSTRAINT fk_schedules_office FOREIGN KEY (office_id) REFERENCES offices (id),
  CONSTRAINT fk_schedules_room FOREIGN KEY (room_id) REFERENCES rooms (id)
);

CREATE TABLE registrations (
  id INT AUTO_INCREMENT,
  user_id INT NOT NULL,
  office_id INT,
  room_id INT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY (user_id),
  KEY (office_id),
  KEY (room_id),
  CONSTRAINT fk_registrations_user FOREIGN KEY (user_id) REFERENCES users (id),
  CONSTRAINT fk_registrations_office FOREIGN KEY (office_id) REFERENCES offices (id),
  CONSTRAINT fk_registrations_room FOREIGN KEY (room_id) REFERENCES rooms (id)
);

INSERT INTO users (username, email, password, role)
VALUES ('admin', 'admin@example.com', '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm', 'admin');

INSERT INTO offices (name, capacity)
VALUES ('Office 1', 10), ('Office 2', 20);

INSERT INTO rooms (name, capacity)
VALUES ('Room 1', 10), ('Room 2', 20);

INSERT INTO employees (name, email)
VALUES ('Employee 1', 'employee1@example.com'), ('Employee 2', 'employee2@example.com');

INSERT INTO office_users (office_id, user_id)
VALUES (1, 1), (2, 1);

INSERT INTO room_users (room_id, user_id)
VALUES (1, 1), (2, 1);

INSERT INTO employee_users (employee_id, user_id)
VALUES (1, 1), (2, 1);

INSERT INTO schedules (user_id, office_id, room_id, start_time, end_time)
VALUES (1, 1, 1, '2022-01-01 09:00:00', '2022-01-01 10:00:00'), (1, 2, 2, '2022-01-01 11:00:00', '2022-01-01 12:00:00');

INSERT INTO registrations (user_id, office_id, room_id)
VALUES (1, 1, 1), (1, 2, 2);