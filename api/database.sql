-- SQL Schema for PriceHubble Form Clone
-- Run this on your IONOS MySQL database

-- Create dossiers table
CREATE TABLE IF NOT EXISTS dossiers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255),
  address VARCHAR(500) NOT NULL,
  latitude VARCHAR(50),
  longitude VARCHAR(50),
  propertyType ENUM('apartment', 'house', 'multiFamily') NOT NULL,
  subtype VARCHAR(100),
  dealType ENUM('sale', 'rent', 'saleAndRent') DEFAULT 'sale' NOT NULL,
  buildingYear INT,
  renovationYear INT,
  netLivingArea INT,
  energyLabel VARCHAR(50),
  floorNumber INT,
  numberOfFloors INT,
  numberOfRooms INT,
  numberOfBathrooms INT,
  balconyTerraceArea INT,
  gardenArea INT,
  garageSpaces INT,
  outdoorParkingSpaces INT,
  heatingType VARCHAR(100),
  isNewBuilding BOOLEAN DEFAULT FALSE,
  hasLift BOOLEAN DEFAULT FALSE,
  askingPrice INT,
  virtualTourLink VARCHAR(500),
  description TEXT,
  additionalFields JSON,
  createdAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL,
  updatedAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP NOT NULL,
  INDEX idx_propertyType (propertyType),
  INDEX idx_createdAt (createdAt)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create quality ratings table
CREATE TABLE IF NOT EXISTS dossierQualityRatings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  dossierId INT NOT NULL,
  category ENUM('kitchen', 'bathroom', 'floor', 'windows') NOT NULL,
  quality VARCHAR(50),
  `condition` VARCHAR(50),
  createdAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL,
  updatedAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP NOT NULL,
  FOREIGN KEY (dossierId) REFERENCES dossiers(id) ON DELETE CASCADE,
  INDEX idx_dossierId (dossierId)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create media table
CREATE TABLE IF NOT EXISTS dossierMedia (
  id INT AUTO_INCREMENT PRIMARY KEY,
  dossierId INT NOT NULL,
  type ENUM('photo', 'attachment') NOT NULL,
  fileName VARCHAR(255) NOT NULL,
  fileUrl VARCHAR(500) NOT NULL,
  fileSize INT,
  mimeType VARCHAR(100),
  displayOrder INT DEFAULT 0,
  createdAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL,
  FOREIGN KEY (dossierId) REFERENCES dossiers(id) ON DELETE CASCADE,
  INDEX idx_dossierId (dossierId),
  INDEX idx_displayOrder (displayOrder)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
