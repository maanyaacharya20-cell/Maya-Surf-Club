-- Maya Surf Club DB schema
-- Database: maya_surf_club

CREATE DATABASE IF NOT EXISTS maya_surf_club
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE maya_surf_club;

CREATE TABLE IF NOT EXISTS bookings (
  booking_id   INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name         VARCHAR(120) NOT NULL,
  email        VARCHAR(190) NOT NULL,
  phone        VARCHAR(40)  NOT NULL,
  activity     VARCHAR(80)  NOT NULL,
  course_type  VARCHAR(160) NULL,
  date         DATE         NOT NULL,
  participants INT          NOT NULL DEFAULT 1,
  status       ENUM('pending','confirmed','cancelled') NOT NULL DEFAULT 'pending',
  created_at   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (booking_id),
  KEY idx_bookings_email (email),
  KEY idx_bookings_date (date),
  KEY idx_bookings_status (status)
);

CREATE TABLE IF NOT EXISTS career (
  id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name       VARCHAR(120) NOT NULL,
  email      VARCHAR(190) NOT NULL,
  phone      VARCHAR(40)  NOT NULL,
  role       VARCHAR(80)  NOT NULL,
  message    TEXT         NULL,
  resume     VARCHAR(255) NOT NULL,
  status     ENUM('new','reviewed','shortlisted','rejected') NOT NULL DEFAULT 'new',
  created_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_career_email (email),
  KEY idx_career_status (status)
);

CREATE TABLE IF NOT EXISTS blog_posts (
  post_id    INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name       VARCHAR(120) NOT NULL,
  email      VARCHAR(190) NULL,
  title      VARCHAR(160) NOT NULL,
  content    TEXT         NOT NULL,
  created_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  status     ENUM('published','hidden') NOT NULL DEFAULT 'published',
  PRIMARY KEY (post_id),
  KEY idx_blog_status (status),
  KEY idx_blog_created (created_at)
);

