-- =====================================================
-- نظام التصنيف الذكي لأحياء منطقة حائل (مؤشر جودة الحياة)
-- Database Schema
-- =====================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- إنشاء قاعدة البيانات
CREATE DATABASE IF NOT EXISTS hail_quality_index
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE hail_quality_index;

-- =====================================================
-- جدول الأحياء (neighborhoods)
-- =====================================================
DROP TABLE IF EXISTS neighborhoods;
CREATE TABLE neighborhoods (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    name_en VARCHAR(100),
    area_km2 DECIMAL(8,2),
    population INT,
    latitude DECIMAL(10,8),
    longitude DECIMAL(11,8),
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- جدول البلاغات (reports)
-- =====================================================
DROP TABLE IF EXISTS reports;
CREATE TABLE reports (
    id INT PRIMARY KEY AUTO_INCREMENT,
    neighborhood_id INT,
    report_type VARCHAR(50) NOT NULL,
    description TEXT,
    status ENUM('pending', 'in_progress', 'completed') DEFAULT 'pending',
    priority ENUM('low', 'medium', 'high') DEFAULT 'medium',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    completed_at TIMESTAMP NULL,
    FOREIGN KEY (neighborhood_id) REFERENCES neighborhoods(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- جدول الحدائق (parks)
-- =====================================================
DROP TABLE IF EXISTS parks;
CREATE TABLE parks (
    id INT PRIMARY KEY AUTO_INCREMENT,
    neighborhood_id INT,
    name VARCHAR(100) NOT NULL,
    area_m2 DECIMAL(10,2),
    status ENUM('active', 'maintenance', 'closed') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (neighborhood_id) REFERENCES neighborhoods(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- جدول البنية التحتية (infrastructure)
-- =====================================================
DROP TABLE IF EXISTS infrastructure;
CREATE TABLE infrastructure (
    id INT PRIMARY KEY AUTO_INCREMENT,
    neighborhood_id INT,
    total_poles INT DEFAULT 0,
    working_poles INT DEFAULT 0,
    total_roads_km DECIMAL(8,2) DEFAULT 0,
    paved_roads_km DECIMAL(8,2) DEFAULT 0,
    last_updated TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (neighborhood_id) REFERENCES neighborhoods(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- جدول المؤشرات المحسوبة (quality_index)
-- =====================================================
DROP TABLE IF EXISTS quality_index;
CREATE TABLE quality_index (
    id INT PRIMARY KEY AUTO_INCREMENT,
    neighborhood_id INT UNIQUE,
    reports_score DECIMAL(5,2) DEFAULT 0,
    parks_score DECIMAL(5,2) DEFAULT 0,
    infrastructure_score DECIMAL(5,2) DEFAULT 0,
    total_score DECIMAL(5,2) DEFAULT 0,
    calculated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (neighborhood_id) REFERENCES neighborhoods(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- جدول المستخدمين (users)
-- =====================================================
DROP TABLE IF EXISTS users;
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100),
    role ENUM('admin', 'editor', 'viewer') DEFAULT 'viewer',
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- بيانات تجريبية - الأحياء
-- =====================================================
INSERT INTO neighborhoods (name, name_en, area_km2, population, latitude, longitude, description) VALUES
('حي البغدادية الغربية', 'Al-Baghdadiyah West', 2.5, 15000, 27.5118, 41.7253, 'حي سكني تاريخي في غرب حائل'),
('حي النقرة', 'Al-Naqrah', 3.2, 12000, 27.5234, 41.7456, 'حي سكني والتجاري في وسط حائل'),
('حي السلام', 'Al-Salam', 2.8, 18000, 27.4892, 41.7234, 'حي سكني حديث في شمال حائل'),
('حي المنتزه', 'Al-Muntazar', 4.1, 22000, 27.5345, 41.7567, 'حي سكني راقٍ مع مساحات خضراء'),
('حي الفيصلية', 'Al-Faisaliyah', 3.5, 25000, 27.5567, 41.7890, 'حي سكني وتجاري رئيسي'),
('حي الشفا', 'Al-Shifa', 2.2, 8000, 27.4789, 41.7123, 'حي سكني في جنوب حائل');

-- =====================================================
-- بيانات تجريبية - البلاغات
-- =====================================================
INSERT INTO reports (neighborhood_id, report_type, description, status, priority) VALUES
-- حي البغدادية الغربية
(1, 'إنارة', 'عطل في أعمدة الإنارة', 'completed', 'high'),
(1, 'نظافة', 'تراكم نفايات', 'in_progress', 'medium'),
(1, 'حفر', 'حفرة في الشارع', 'pending', 'high'),
(1, 'إنارة', 'عمود إنارة معطل', 'completed', 'medium'),
(1, 'نظافة', 'حاويات ممتلئة', 'completed', 'low'),
-- حي النقرة
(2, 'إنارة', 'أعمدة إنارة غير مضاءة', 'completed', 'high'),
(2, 'حفر', 'حفرة خطيرة', 'in_progress', 'high'),
(2, 'نظافة', 'موقع بناء مهمل', 'pending', 'medium'),
(2, 'حدائق', 'مطلوب صيانة', 'completed', 'low'),
(2, 'إنارة', 'كابل مكشوف', 'completed', 'high'),
-- حي السلام
(3, 'نظافة', 'موقع صحي', 'completed', 'medium'),
(3, 'إنارة', 'إضاءة ضعيفة', 'in_progress', 'medium'),
(3, 'حفر', 'حفرة في مدخل الحي', 'completed', 'high'),
(3, 'حدائق', 'طلب زراعة أشجار', 'pending', 'low'),
-- حي المنتزه
(4, 'إنارة', 'إضاءة ممتازة', 'completed', 'low'),
(4, 'حدائق', 'مطلوب مزيد من المقاعد', 'completed', 'low'),
(4, 'نظافة', 'حي نظيف', 'completed', 'low'),
(4, 'حفر', 'لا توجد', 'completed', 'low'),
-- حي الفيصلية
(5, 'إنارة', 'عطل متكرر', 'in_progress', 'medium'),
(5, 'نظافة', 'منطقة تجارية', 'completed', 'medium'),
(5, 'حفر', 'حفرة صغيرة', 'pending', 'low'),
(5, 'حدائق', 'صيانة دورية', 'completed', 'medium'),
-- حي الشفا
(6, 'إنارة', 'أعمدة كثيرة معطلة', 'pending', 'high'),
(6, 'حفر', 'حفرة كبيرة', 'in_progress', 'high'),
(6, 'نظافة', 'تراكم نفايات', 'pending', 'medium'),
(6, 'حدائق', 'لا توجد حدائق', 'pending', 'high');

-- =====================================================
-- بيانات تجريبية - الحدائق
-- =====================================================
INSERT INTO parks (neighborhood_id, name, area_m2, status) VALUES
-- حي البغدادية الغربية
(1, 'حديقة البغدادية', 2500, 'active'),
(1, 'حديقة حيوية', 1200, 'maintenance'),
-- حي النقرة
(2, 'منتزه النقرة', 3500, 'active'),
(2, 'حديقة.children', 800, 'active'),
-- حي السلام
(3, 'حديقة السلام الرئيسية', 4500, 'active'),
(3, 'حديقة المنورة', 1500, 'active'),
(3, 'ملعب حي', 2000, 'maintenance'),
-- حي المنتزه
(4, 'منتزه حائل', 8000, 'active'),
(4, 'حديقة الورود', 3000, 'active'),
(4, 'حديقة العائلات', 2500, 'active'),
(4, 'ملعب كرة قدم', 4000, 'active'),
-- حي الفيصلية
(5, 'حديقة الفيصلية', 5000, 'active'),
(5, 'حديقة الواحة', 2000, 'active'),
-- حي الشفا
(6, 'حديقة صغيرة', 500, 'closed');

-- =====================================================
-- بيانات تجريبية - البنية التحتية
-- =====================================================
INSERT INTO infrastructure (neighborhood_id, total_poles, working_poles, total_roads_km, paved_roads_km) VALUES
(1, 45, 35, 5.2, 4.8),
(2, 60, 52, 6.5, 6.0),
(3, 80, 75, 7.8, 7.5),
(4, 100, 95, 9.2, 9.0),
(5, 85, 70, 8.0, 7.5),
(6, 30, 15, 3.5, 2.5);

-- =====================================================
-- بيانات تجريبية - المستخدم الإداري
-- Password: admin123 (hashed with bcrypt)
-- =====================================================
INSERT INTO users (username, email, password, full_name, role) VALUES
('admin', 'admin@hail.gov.sa', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'مدير النظام', 'admin'),
('editor', 'editor@hail.gov.sa', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'محرر البيانات', 'editor');

SET FOREIGN_KEY_CHECKS = 1;
