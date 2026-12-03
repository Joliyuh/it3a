
-- Table #2: tanom
CREATE TABLE IF NOT EXISTS tanom (
    -- Primary key for the books table
    tanom_id INT AUTO_INCREMENT PRIMARY KEY,

    tanom_name VARCHAR(100) NOT NULL,
    tanom_category VARCHAR(50) NOT NULL,

    -- Book created at timestamp
    tanom_created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP

) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;



-- Table #3: Orders
CREATE TABLE IF NOT EXISTS orders (
    order_id INT AUTO_INCREMENT PRIMARY KEY,

    tanom_id INT NOT NULL,
    user_id INT NOT NULL,

    order_date TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    delivery_date TIMESTAMP NULL DEFAULT NULL,

    CONSTRAINT fk_orders_users
        FOREIGN KEY (user_id)
        REFERENCES users(user_id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,

    CONSTRAINT fk_orders_tanom
        FOREIGN KEY (tanom_id)
        REFERENCES tanom(tanom_id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT

) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;



-- Insert statement #2: Insert tanom

INSERT INTO tanom
(tanom_name, tanom_category, tanom_created_at)
VALUES
('Mayana', 'Foliage Ornamental', '2026-08-22 13:15:50'),
('Aglaonema', 'Foliage Ornamental', '2026-08-22 13:15:50'),
('Caladium', 'Foliage Ornamental', '2026-08-22 13:15:50'),
('Santan', 'Flowering Plant', '2026-08-22 13:15:50'),
('Gumamela', 'Flowering Plant', '2026-08-22 13:15:50'),
('Bougainvillea', 'Flowering Plant', '2026-08-22 13:15:50'),
('Adenium', 'Flowering Succulent', '2026-08-22 13:15:50'),
('Lucky Bamboo', 'Ornamental Plant', '2026-08-22 13:15:50'),
('Monstera', 'Foliage Ornamental', '2026-08-22 13:15:50'),
('Pink Princess', 'Foliage Ornamental', '2026-08-22 13:15:50'),
('Golden Pothos', 'Hanging Plant', '2026-08-22 13:15:50'),
('Spider Plant', 'Hanging Plant', '2026-08-22 13:15:50'),
('Echeveria', 'Succulent', '2026-08-22 13:15:50'),
('Jade Plant', 'Succulent', '2026-08-22 13:15:50'),
('Kalanchoe', 'Flowering Succulent', '2026-08-22 13:15:50'),
('Peace Lily', 'Indoor Ornamental', '2026-08-22 13:15:50'),
('Snake Plant', 'Indoor Ornamental', '2026-08-22 13:15:50'),
('Boston Fern', 'Foliage Ornamental', '2026-08-22 13:15:50'),
('Orchid', 'Flowering Plant', '2026-08-22 13:15:50'),
('Rosal', 'Flowering Plant', '2026-08-22 13:15:50');

-- Insert statement #3: Insert Order Transactions


INSERT INTO orders
(tanom_id, user_id, order_date, delivery_date)
VALUES
(1, 2, '2026-08-22 13:15:50', NULL),
(2, 1, '2026-08-22 13:15:50', NULL),
(3, 2, '2026-08-22 13:15:50', NULL);
