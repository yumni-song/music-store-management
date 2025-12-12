INSERT INTO customer (CusName, CusID, CusPW) VALUES
('박윤수', 'yspark', 'pw_yspark123'),
('한채아', 'hchan', 'pw_hchan123'),
('송유민', 'ymsong', 'pw_ymsong123'),
('제니', 'jennie', 'pw_jennie123'),
('척', 'chuck', 'pw_chuck123'),
('블레어', 'blair', 'pw_blair123'),
('세레나', 'serena', 'pw_serena123'),
('네이트', 'nate', 'pw_nate123'),
('댄', 'dan', 'pw_dan123'),
('바네사', 'vanessa', 'pw_vanessa123');

INSERT INTO musicinfo (MuName, Artist, Price, MuCompany) VALUES
('thank u, next', 'Ariana Grande', 18000, 'Republic Records'),
('Positions',  'Ariana Grande', 19000, 'Republic Records'),
('Sweetener', 'Ariana Grande', 17000, 'Republic Records'),
('THE ALBUM', 'BLACKPINK', 21000, 'YG Entertainment'),
('BORN PINK', 'BLACKPINK', 22000, 'YG Entertainment'),
('SQUARE UP', 'BLACKPINK', 16000, 'YG Entertainment'),
('1989 (Taylors Version)', 'Taylor Swift',  23000, 'Republic Records'),
('Midnights', 'Taylor Swift', 24000, 'Republic Records'),
('Lover', 'Taylor Swift', 20000, 'Republic Records'),
('Wicked Original Broadway Cast Recording', 'Wicked Cast', 25000, 'Decca Broadway');

INSERT INTO shipping (ShipCompany, Status) VALUES
('DHL', '배송준비'),
('CJ대한통운', '배송중'),
('롯데택배', '배송완료'),
('DHL', '배송중'),
('CJ대한통운', '배송완료'),
('롯데택배', '배송지연'),
('DHL', '배송지연'),
('CJ대한통운', '배송준비'),
('롯데택배', '배송중'),
('DHL', '배송완료');

INSERT INTO sales (CusNum, MuNum, Date, ShipNum) VALUES
(1,  1, '2025-11-01', 1), 
(2,  4, '2025-11-02', 2), 
(3,  7, '2025-11-03', 3), 
(4,  2, '2025-11-04', 4),
(5,  5, '2025-11-05', 5),
(6,  8, '2025-11-06', 6),
(7,  3, '2025-11-07', 7),
(8,  6, '2025-11-08', 8),
(9,  9, '2025-11-09', 9),
(10, 10, '2025-11-10', 10);