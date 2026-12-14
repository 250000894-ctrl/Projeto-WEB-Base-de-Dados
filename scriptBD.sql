CREATE DATABASE supermarket_sales;

USE supermarket_sales;

CREATE TABLE supermarket (
    id_supermarket INT PRIMARY KEY AUTO_INCREMENT,
    branch_name VARCHAR(255) NOT NULL,
    supermarket_city VARCHAR(255) NOT NULL
);

CREATE TABLE customer (
    id_customer INT PRIMARY KEY AUTO_INCREMENT,
    customer_type VARCHAR(255) NOT NULL,
    customer_gender VARCHAR(255) NOT NULL
);

CREATE TABLE product (
    id_product INT PRIMARY KEY AUTO_INCREMENT,
    product_line VARCHAR(255) NOT NULL,
    product_price DECIMAL(6,2) NOT NULL
);

CREATE TABLE transactions (
    id_transactions INT PRIMARY KEY AUTO_INCREMENT,
    customer_id INT NOT NULL,
    product_id INT NOT NULL,
    product_quantity INT NOT NULL,
    product_tax DECIMAL(7,4) NOT NULL,
    product_sales DECIMAL(9,4) NOT NULL,
    FOREIGN KEY (customer_id) REFERENCES customer(id_customer),
    FOREIGN KEY (product_id) REFERENCES product(id_product)
);

CREATE TABLE supermarket_product (
    supermarket_id INT NOT NULL,
    product_id INT NOT NULL,
    PRIMARY KEY (supermarket_id, product_id),
    FOREIGN KEY (supermarket_id) REFERENCES supermarket(id_supermarket),
    FOREIGN KEY (product_id) REFERENCES product(id_product)
);

CREATE TABLE users (
    id_user INT PRIMARY KEY AUTO_INCREMENT,
    user_name VARCHAR(255) NOT NULL,
    user_email VARCHAR(255) NOT NULL UNIQUE,
    user_password VARCHAR(255) NOT NULL
);