-- Comprehensive Kabale University Courses Update
-- Date: 2025-01-15
-- Description: Add all comprehensive courses from Kabale University

-- Clear existing courses and add comprehensive list
DELETE FROM `courses`;

-- Faculty of Medicine and Health Sciences
INSERT INTO `courses` (`course_code`, `course_name`, `lecturer_id`, `semester`) VALUES
-- Medicine
('MBChB', 'Bachelor of Medicine and Bachelor of Surgery', NULL, 'Semester 1'),
('BAN', 'Bachelor of Anaesthesia and Critical Care Medicine', NULL, 'Semester 1'),
('BNS', 'Bachelor of Nursing Science', NULL, 'Semester 1'),
('BEHS', 'Bachelor of Environmental Health Science', NULL, 'Semester 1'),
('DAN', 'Diploma in Anaesthesia', NULL, 'Semester 1'),
('DEHS', 'Diploma in Environmental Health Science', NULL, 'Semester 1'),
('DHSM', 'Diploma in Health Services Management', NULL, 'Semester 1'),

-- Faculty of Agriculture and Environmental Sciences
('BES', 'Bachelor of Environmental Science', NULL, 'Semester 1'),
('BSA', 'Bachelor of Science in Agriculture', NULL, 'Semester 1'),
('BALUM', 'Bachelor of Agriculture and Land Use Management', NULL, 'Semester 1'),
('BABM', 'Bachelor of Agribusiness Management', NULL, 'Semester 1'),
('DES', 'Diploma in Environmental Science', NULL, 'Semester 1'),
('DA', 'Diploma in Agriculture', NULL, 'Semester 1'),

-- Faculty of Engineering
('BCE', 'Bachelor of Civil Engineering', NULL, 'Semester 1'),
('BEE', 'Bachelor of Electrical Engineering', NULL, 'Semester 1'),
('BME', 'Bachelor of Mechanical Engineering', NULL, 'Semester 1'),
('BADFA', 'Bachelor of Applied Design and Fine Art', NULL, 'Semester 1'),
('DME', 'Diploma in Mechanical Engineering', NULL, 'Semester 1'),
('DCE', 'Diploma in Civil Engineering', NULL, 'Semester 1'),
('DEE', 'Diploma in Electrical Engineering', NULL, 'Semester 1'),

-- Faculty of Computing, Library and Information Science
('BCS', 'Bachelor of Computer Science', NULL, 'Semester 1'),
('BIT', 'Bachelor of Information Technology', NULL, 'Semester 1'),
('BLIS', 'Bachelor of Library and Information Science', NULL, 'Semester 1'),
('BRIM', 'Bachelor of Records and Information Management', NULL, 'Semester 1'),
('DCS', 'Diploma in Computer Science', NULL, 'Semester 1'),
('DIT', 'Diploma in Information Technology', NULL, 'Semester 1'),
('DLIS', 'Diploma in Library and Information Science', NULL, 'Semester 1'),
('DRM', 'Diploma in Records Management', NULL, 'Semester 1'),
('DMRM', 'Diploma in Medical Records Management', NULL, 'Semester 1'),

-- Faculty of Education
('BED-SEC', 'Bachelor of Education - Secondary', NULL, 'Semester 1'),
('BED-EC', 'Bachelor of Education (Early Childhood)', NULL, 'Semester 1'),
('BED-PRI', 'Bachelor of Education - Primary', NULL, 'Semester 1'),
('BSC-ED', 'Bachelor of Science with Education', NULL, 'Semester 1'),
('BA-ED', 'Bachelor of Arts with Education', NULL, 'Semester 1'),
('DED-PRI', 'Diploma in Education - Primary', NULL, 'Semester 1'),

-- Faculty of Economics and Management Sciences
('BBA', 'Bachelor of Business Administration', NULL, 'Semester 1'),
('BA-ECON', 'Bachelor of Arts in Economics', NULL, 'Semester 1'),
('BPLM', 'Bachelor of Procurement and Logistics Management', NULL, 'Semester 1'),
('BTHM', 'Bachelor of Tourism and Hospitality Management', NULL, 'Semester 1'),
('DBAM', 'Diploma in Business Administration and Management', NULL, 'Semester 1'),
('DTHM', 'Diploma in Tourism and Hospitality Management', NULL, 'Semester 1'),
('DHM', 'Diploma in Hotel Management', NULL, 'Semester 1'),

-- Faculty of Social Sciences
('BA-SS', 'Bachelor of Arts in Social Sciences', NULL, 'Semester 1'),
('BSWSA', 'Bachelor of Social Work and Social Administration', NULL, 'Semester 1'),
('BPAM', 'Bachelor of Public Administration and Management', NULL, 'Semester 1'),
('DPAM', 'Diploma in Public Administration and Management', NULL, 'Semester 1'),

-- Faculty of Law
('LLB', 'Bachelor of Laws', NULL, 'Semester 1'),

-- Faculty of Science
('BSC', 'Bachelor of Science', NULL, 'Semester 1'),
('BSC-ED-SCI', 'Bachelor of Science with Education', NULL, 'Semester 1'),
('BSEHS', 'Bachelor of Science in Environmental Health Science', NULL, 'Semester 1'),

-- Postgraduate Programmes - Master's Degrees
('MMED', 'Master of Medicine', NULL, 'Semester 1'),
('MPH', 'Master of Public Health', NULL, 'Semester 1'),
('MBA', 'Master of Business Administration', NULL, 'Semester 1'),
('MAPPM', 'Master of Project Planning and Management', NULL, 'Semester 1'),
('MSC-ENR', 'Master of Science in Environment and Natural Resources', NULL, 'Semester 1'),
('MIS', 'Master of Information Science', NULL, 'Semester 1'),
('MA-EMA', 'Master of Arts in Educational Management and Administration', NULL, 'Semester 1'),
('MSC-PSCM', 'Master of Science in Procurement and Supply Chain Management', NULL, 'Semester 1'),

-- Postgraduate Diplomas
('PGDBA', 'Postgraduate Diploma in Business Administration', NULL, 'Semester 1'),
('PGDME', 'Postgraduate Diploma in Monitoring and Evaluation', NULL, 'Semester 1'),
('PGDPAM', 'Postgraduate Diploma in Public Administration and Management', NULL, 'Semester 1'),
('PGDPPM', 'Postgraduate Diploma in Project Planning and Management', NULL, 'Semester 1'),
('PGDE', 'Postgraduate Diploma in Education', NULL, 'Semester 1'),
('PDLG', 'Postgraduate Diploma in Institutional Leadership and Governance', NULL, 'Semester 1'),
('PGDTHM', 'Postgraduate Diploma in Tourism and Hospitality Management', NULL, 'Semester 1');

-- Add new columns for enhanced lecturer information
ALTER TABLE `users` 
ADD COLUMN `faculty` VARCHAR(100) NULL AFTER `coordinator_year`,
ADD COLUMN `department` VARCHAR(100) NULL AFTER `faculty`,
ADD COLUMN `course_unit` VARCHAR(100) NULL AFTER `department`,
ADD COLUMN `handling_year` INT NULL AFTER `course_unit`;

-- Create indexes for new columns
CREATE INDEX `idx_users_faculty` ON `users`(`faculty`);
CREATE INDEX `idx_users_department` ON `users`(`department`);
CREATE INDEX `idx_users_course_unit` ON `users`(`course_unit`);
CREATE INDEX `idx_users_handling_year` ON `users`(`handling_year`);
