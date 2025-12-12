-- 0. 데이터베이스 만들기
CREATE DATABASE IF NOT EXISTS music_shop
    DEFAULT CHARACTER SET utf8mb4
    DEFAULT COLLATE utf8mb4_general_ci;

USE music_shop;

-- 1. 고객 정보 테이블
CREATE TABLE customer (
    CusNum   INT AUTO_INCREMENT PRIMARY KEY,
    CusName  VARCHAR(50)  NOT NULL,
    CusID    VARCHAR(50)  NOT NULL UNIQUE,
    CusPW    VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

-- 2. 음반 정보 테이블
CREATE TABLE musicinfo (
    MuNum      INT AUTO_INCREMENT PRIMARY KEY,
    MuName     VARCHAR(100) NOT NULL,
    Artist     VARCHAR(100) NOT NULL,
    Price      INT NOT NULL,
    MuCompany  VARCHAR(100)
) ENGINE=InnoDB;

-- 3. 배송 정보 테이블
CREATE TABLE shipping (
    ShipNum      INT AUTO_INCREMENT PRIMARY KEY,
    ShipCompany  VARCHAR(100) NOT NULL,
    Status       VARCHAR(50) NOT NULL
) ENGINE=InnoDB;

-- 4. 주문 정보 테이블
CREATE TABLE sales (
    SaleNum  INT AUTO_INCREMENT PRIMARY KEY,
    CusNum   INT NOT NULL,
    MuNum    INT NOT NULL,
    Date     DATE NOT NULL,
    ShipNum  INT NOT NULL,
    CONSTRAINT fk_sales_customer
        FOREIGN KEY (CusNum) REFERENCES customer(CusNum),
    CONSTRAINT fk_sales_music
        FOREIGN KEY (MuNum) REFERENCES musicinfo(MuNum),
    CONSTRAINT fk_sales_shipping
        FOREIGN KEY (ShipNum) REFERENCES shipping(ShipNum)
) ENGINE=InnoDB;
