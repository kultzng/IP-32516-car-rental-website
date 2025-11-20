CREATE DATABASE chacationdb;

use chacationdb;
-- ----------------------------
-- Table structure for vehicles
-- ----------------------------
DROP TABLE IF EXISTS vehicles;
CREATE TABLE vehicles (
VIN BIGINT unsigned DEFAULT NULL,
types varchar(20) DEFAULT NULL,
brands varchar(20) DEFAULT NULL,
model varchar(20) DEFAULT NULL,
mileage int(10) DEFAULT NULL,
seats int(3) DEFAULT NULL,
power varchar(15) DEFAULT NULL,
availability int(3) DEFAULT NULL,
price_per_day float(8,2) DEFAULT NULL,
description varchar(50) DEFAULT NULL,
image_url VARCHAR(255) DEFAULT NULL
);
-- ----------------------------
-- Records of vehicles
-- ----------------------------
INSERT INTO vehicles (VIN, types, brands, model, mileage, seats, power, availability, price_per_day, description, image_url) VALUES
(10000000000000001, 'Sedan', 'BMW', '320i', 32000, 5, 'Gasoline', 1, 95.00, 'Comfortable German sedan', 'images/bmw_320i.png'),
(10000000000000002, 'SUV', 'Audi', 'Q5', 45000, 5, 'Diesel', 1, 110.00, 'Luxury SUV with AWD', 'images/audi_q5.jpg'),
(10000000000000003, 'Hatchback', 'Ford', 'Focus', 28000, 5, 'Gasoline', 1, 70.00, 'Efficient city car', 'images/ford_focus.jpg'),
(10000000000000004, 'Minivan', 'Toyota', 'Sienna', 60000, 7, 'Hybrid', 1, 85.00, 'Spacious family minivan', 'images/toyota_sienna.jpg'),
(10000000000000005, 'Sedan', 'Mercedes', 'C-Class', 39000, 5, 'Gasoline', 1, 105.00, 'Premium comfort sedan', 'images/mercedes_c_class.png'),
(10000000000000006, 'SUV', 'Toyota', 'RAV4', 34000, 5, 'Hybrid', 1, 90.00, 'Reliable hybrid SUV', 'images/toyota_rav4.jpg'),
(10000000000000007, 'Hatchback', 'Audi', 'A3', 23000, 5, 'Gasoline', 1, 88.00, 'Compact luxury hatchback', 'images/audi_a3.png'),
(10000000000000008, 'Minivan', 'Ford', 'Galaxy', 72000, 7, 'Diesel', 1, 80.00, 'Spacious and practical', 'images/ford_galaxy.jpg'),
(10000000000000009, 'Sedan', 'Toyota', 'Camry', 31000, 5, 'Hybrid', 1, 75.00, 'Fuel-efficient sedan', 'images/toyota_camry.jpg'),
(10000000000000010, 'SUV', 'Mercedes', 'GLC', 47000, 5, 'Diesel', 1, 115.00, 'Powerful and elegant', 'images/mercedes_glc.jpg'),
(10000000000000011, 'Hatchback', 'BMW', '1 Series', 22000, 5, 'Gasoline', 1, 85.00, 'Sporty compact car', 'images/bmw_1serie.jpg'),
(10000000000000012, 'Minivan', 'Audi', 'Q7', 53000, 7, 'Diesel', 1, 120.00, 'Luxury 7-seater', 'images/audi_q7.jpg'),
(10000000000000013, 'Sedan', 'Ford', 'Mondeo', 29000, 5, 'Gasoline', 1, 78.00, 'Spacious and reliable', 'images/ford_mondeo.jpg'),
(10000000000000014, 'SUV', 'BMW', 'X3', 36000, 5, 'Diesel', 1, 108.00, 'Versatile premium SUV', 'images/bmw_x3.jpg'),
(10000000000000015, 'Hatchback', 'Toyota', 'Yaris', 18000, 5, 'Hybrid', 1, 68.00, 'Great for daily driving', 'images/toyota_yaris.jpg'),
(10000000000000016, 'Minivan', 'Mercedes', 'V-Class', 58000, 7, 'Diesel', 1, 125.00, 'Luxury people mover', 'images/mercedes_v_class.jpg'),
(10000000000000017, 'Sedan', 'Audi', 'A4', 33000, 5, 'Gasoline', 1, 100.00, 'Refined and agile', 'images/audi_a4.jpg'),
(10000000000000018, 'SUV', 'Ford', 'Edge', 49000, 5, 'Gasoline', 1, 95.00, 'Powerful and safe', 'images/ford_edge.jpg'),
(10000000000000019, 'Hatchback', 'Mercedes', 'A-Class', 27000, 5, 'Gasoline', 1, 92.00, 'Stylish compact hatch', 'images/mercedes_a_class.jpg'),
(10000000000000020, 'Minivan', 'Toyota', 'Estima', 62000, 7, 'Hybrid', 1, 82.00, 'Efficient and roomy', 'images/toyota_estima.jpg'),
(10000000000000021, 'Sedan', 'Ford', 'Fusion', 30000, 5, 'Gasoline', 1, 77.00, 'Balanced mid-size sedan', 'images/ford_fusion.jpg'),
(10000000000000022, 'SUV', 'Mercedes', 'GLE', 55000, 5, 'Diesel', 1, 118.00, 'Advanced SUV comfort', 'images/mercedes_gle.jpg'),
(10000000000000023, 'Hatchback', 'BMW', 'i3', 25000, 4, 'Electric', 1, 99.00, 'Eco-friendly urban car', 'images/bmw_i3.jpg'),
(10000000000000024, 'Minivan', 'Audi', 'RS Q8', 58000, 5, 'Gasoline', 1, 130.00, 'High performance SUV-minivan', 'images/audi_rsq8.jpg'),
(10000000000000025, 'Sedan', 'Toyota', 'Corolla', 20000, 5, 'Hybrid', 1, 72.00, 'Dependable daily car', 'images/toyota_corolla.jpg');



use chacationdb;
DROP TABLE IF EXISTS orders;
CREATE TABLE orders (
    orderID INT PRIMARY KEY AUTO_INCREMENT,
    userName VARCHAR(100) NOT NULL,
    phoneNumber VARCHAR(20) NOT NULL,
    email VARCHAR(100) NOT NULL,
    driversLicense VARCHAR(50) NOT NULL,
    VIN VARCHAR(17) NOT NULL,
    startDate DATE NOT NULL,
    endDate DATE NOT NULL,
    totalPrice DECIMAL(10,2) NOT NULL,
    quantity INT NOT NULL,
    orderStatus ENUM('pending', 'confirmed') DEFAULT 'pending',
    confirmationToken VARCHAR(64) NOT NULL,
    createdAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP   
); 

