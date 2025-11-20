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