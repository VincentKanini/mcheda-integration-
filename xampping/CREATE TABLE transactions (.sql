CREATE TABLE transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    transaction_number VARCHAR(50) NOT NULL UNIQUE,
    customer_name VARCHAR(100),
    amount DECIMAL(10,2),
    status ENUM('complete','incomplete','canceled','reversed') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
