-- HEDSS Project Database Setup
-- Run this file to create the database and tables

CREATE SCHEMA IF NOT EXISTS `hedss_project` DEFAULT CHARACTER SET utf8mb4 ;
USE `hedss_project` ;

-- 1. Tablo: Kullanıcılar (Users)
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `first_name` VARCHAR(50) NOT NULL,
  `last_name` VARCHAR(50) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `password` VARCHAR(255) NOT NULL COMMENT 'Hashed Password',
  `is_admin` TINYINT(1) DEFAULT 0 COMMENT '1 = Admin, 0 = Regular User',
  `is_banned` TINYINT(1) DEFAULT 0 COMMENT '1 = Banned, 0 = Active',
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE INDEX `email_UNIQUE` (`email` ASC)
) ENGINE = InnoDB;

-- 2. Tablo: Üniversiteler (Universities)
CREATE TABLE IF NOT EXISTS `universities` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(150) NOT NULL,
  `city` VARCHAR(50) NOT NULL,
  `rating` DECIMAL(3,1) NULL DEFAULT 0 COMMENT 'Average Rating (1.0 - 5.0)',
  `description` TEXT NULL,
  `image_url` VARCHAR(255) NULL,
  `type` VARCHAR(20) NULL COMMENT 'Devlet or Vakıf',
  PRIMARY KEY (`id`)
) ENGINE = InnoDB;

-- 3. Tablo: Değerlendirmeler (Reviews)
CREATE TABLE IF NOT EXISTS `reviews` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `user_id` INT NOT NULL,
  `university_id` INT NOT NULL,
  `rating` INT NOT NULL COMMENT 'User score: 1-5',
  `content` TEXT NULL,
  `status` ENUM('pending', 'approved', 'rejected') DEFAULT 'pending' COMMENT 'Moderation status',
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX `fk_reviews_users_idx` (`user_id` ASC),
  INDEX `fk_reviews_universities1_idx` (`university_id` ASC),
  CONSTRAINT `fk_reviews_users`
    FOREIGN KEY (`user_id`)
    REFERENCES `users` (`id`)
    ON DELETE CASCADE
    ON UPDATE NO ACTION,
  CONSTRAINT `fk_reviews_universities1`
    FOREIGN KEY (`university_id`)
    REFERENCES `universities` (`id`)
    ON DELETE CASCADE
    ON UPDATE NO ACTION
) ENGINE = InnoDB;

-- Örnek Üniversiteler Ekleyelim
INSERT INTO `universities` (`name`, `city`, `rating`, `description`, `image_url`, `type`) VALUES
('Boğaziçi Üniversitesi', 'İstanbul', 5.0, 'Türkiye\'nin en prestijli üniversitelerinden biri. Mühendislik, İşletme ve Sosyal Bilimler alanlarında güçlü programlar sunar.', '/images/bogazici.jpg', 'Devlet'),
('Orta Doğu Teknik Üniversitesi', 'Ankara', 5.0, 'ODTÜ, mühendislik ve fen bilimleri alanında dünya çapında tanınan bir üniversitedir. Kampüsü ve araştırma olanakları ile öne çıkar.', '/images/odtu.jpg', 'Devlet'),
('İstanbul Teknik Üniversitesi', 'İstanbul', 4.5, 'Türkiye\'nin en köklü teknik üniversitesi. Mühendislik ve mimarlık alanlarında öncü programlar sunar.', '/images/itu.jpg', 'Devlet'),
('Koç Üniversitesi', 'İstanbul', 5.0, 'Vakıf üniversitesi olarak kaliteli eğitim ve güçlü uluslararası bağlantıları ile tanınır.', '/images/koc.jpg', 'Vakıf'),
('Sabancı Üniversitesi', 'İstanbul', 4.5, 'Modern kampüsü ve disiplinler arası eğitim anlayışı ile öne çıkan vakıf üniversitesi.', '/images/sabanci.jpg', 'Vakıf'),
('Hacettepe Üniversitesi', 'Ankara', 4.5, 'Özellikle tıp ve sağlık bilimleri alanında güçlü bir üniversite.', '/images/hacettepe.jpg', 'Devlet');
