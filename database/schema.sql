CREATE DATABASE IF NOT EXISTS automach CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE automach;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(160) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE vehicles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(180) NOT NULL,
    brand VARCHAR(80) NOT NULL,
    model VARCHAR(80) NOT NULL,
    year INT NOT NULL,
    price DECIMAL(12, 2) NOT NULL,
    mileage INT NOT NULL DEFAULT 0,
    image_url VARCHAR(255) NOT NULL DEFAULT 'https://images.unsplash.com/photo-1494976388531-d1058494cdd8?auto=format&fit=crop&w=900&q=80',
    description TEXT NOT NULL,
    status ENUM('disponible', 'reservado', 'vendido') NOT NULL DEFAULT 'disponible',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_brand (brand),
    INDEX idx_year (year),
    INDEX idx_price (price),
    INDEX idx_status (status),
    CONSTRAINT fk_vehicles_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    vehicle_id INT NOT NULL,
    sender_id INT NOT NULL,
    receiver_id INT NOT NULL,
    body TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_thread (vehicle_id, sender_id, receiver_id),
    CONSTRAINT fk_msg_vehicle FOREIGN KEY (vehicle_id) REFERENCES vehicles(id) ON DELETE CASCADE,
    CONSTRAINT fk_msg_sender FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_msg_receiver FOREIGN KEY (receiver_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    vehicle_id INT NOT NULL,
    buyer_id INT NOT NULL,
    order_type ENUM('reserva', 'compra') NOT NULL,
    amount DECIMAL(12, 2) NOT NULL,
    status ENUM('confirmada', 'cancelada') NOT NULL DEFAULT 'confirmada',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_orders_vehicle FOREIGN KEY (vehicle_id) REFERENCES vehicles(id) ON DELETE CASCADE,
    CONSTRAINT fk_orders_buyer FOREIGN KEY (buyer_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Usuarios de prueba (password para ambos: AutoMach2026!)
INSERT INTO users (id, name, email, password_hash) VALUES
(1, 'Lucas Mendoza', 'lucas@automach.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
(2, 'Camila Herrera', 'camila@automach.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

INSERT INTO vehicles (user_id, title, brand, model, year, price, mileage, description, status) VALUES
(1, 'Toyota Corolla 2.0 SEG CVT', 'Toyota', 'Corolla', 2022, 23500.00, 34000, 'Único dueño, service oficial completo, cubiertas nuevas.', 'disponible'),
(1, 'Volkswagen Golf GTI 2.0 TSI', 'Volkswagen', 'Golf GTI', 2020, 29800.00, 48500, 'Impecable estado, transmisión DSG, sin modificaciones.', 'disponible'),
(2, 'Ford Ranger Limited 3.2 4x4', 'Ford', 'Ranger Limited', 2023, 36900.00, 19000, 'Lista para viajar, cobertor de caja y lona marítima.', 'disponible'),
(2, 'Chevrolet Cruze Premier 1.4T', 'Chevrolet', 'Cruze Premier', 2019, 16200.00, 67000, 'Excelente andar en ruta y ciudad, papeles al día.', 'disponible'),
(1, 'Honda Civic EXL 1.5 Turbo', 'Honda', 'Civic', 2021, 25400.00, 41000, 'Muy cuidado, tapizado de cuero, mantenimiento al día.', 'disponible'),
(2, 'Nissan Frontier PRO-4X 4x4', 'Nissan', 'Frontier', 2024, 39500.00, 12000, 'Prácticamente nueva, cámara 360, tracción 4x4.', 'disponible'),
(1, 'Peugeot 2008 Allure 1.6', 'Peugeot', '2008', 2020, 17800.00, 53000, 'Ideal para ciudad y viajes, techo panorámico.', 'disponible');
