-- Migration: Enhance Course Management and User Registration
-- Date: 2025-01-15
-- Description: Add course and year fields to users, create comprehensive course catalog, and enhance coordinator controls

-- Add new columns to users table
ALTER TABLE `users` 
ADD COLUMN `course_id` INT NULL AFTER `role`,
ADD COLUMN `year_of_study` INT NULL AFTER `course_id`,
ADD COLUMN `coordinator_course_id` INT NULL AFTER `year_of_study`,
ADD COLUMN `coordinator_year` INT NULL AFTER `coordinator_course_id`;

-- Add foreign key constraints
ALTER TABLE `users` 
ADD CONSTRAINT `fk_user_course` FOREIGN KEY (`course_id`) REFERENCES `courses`(`course_id`) ON DELETE SET NULL,
ADD CONSTRAINT `fk_user_coordinator_course` FOREIGN KEY (`coordinator_course_id`) REFERENCES `courses`(`course_id`) ON DELETE SET NULL;

-- Create comprehensive course catalog for Kabale University
-- Faculty of Computing, Library and Information Science
INSERT INTO `courses` (`course_code`, `course_name`, `lecturer_id`, `semester`) VALUES
-- Bachelor of Computer Science
('CS101', 'Introduction to Computer Science', NULL, 'Semester 1'),
('CS102', 'Programming Fundamentals', NULL, 'Semester 1'),
('CS201', 'Data Structures and Algorithms', NULL, 'Semester 2'),
('CS202', 'Database Systems', NULL, 'Semester 2'),
('CS301', 'Software Engineering', NULL, 'Semester 3'),
('CS302', 'Computer Networks', NULL, 'Semester 3'),
('CS401', 'Artificial Intelligence', NULL, 'Semester 4'),
('CS402', 'Machine Learning', NULL, 'Semester 4'),
('CS501', 'Advanced Database Systems', NULL, 'Semester 5'),
('CS502', 'Web Development', NULL, 'Semester 5'),
('CS601', 'Project Management', NULL, 'Semester 6'),
('CS602', 'Final Year Project', NULL, 'Semester 6'),

-- Bachelor of Information Technology
('IT101', 'Introduction to Information Technology', NULL, 'Semester 1'),
('IT102', 'Computer Hardware and Software', NULL, 'Semester 1'),
('IT201', 'System Analysis and Design', NULL, 'Semester 2'),
('IT202', 'Network Administration', NULL, 'Semester 2'),
('IT301', 'Information Security', NULL, 'Semester 3'),
('IT302', 'Mobile Application Development', NULL, 'Semester 3'),
('IT401', 'Cloud Computing', NULL, 'Semester 4'),
('IT402', 'IT Project Management', NULL, 'Semester 4'),
('IT501', 'Enterprise Systems', NULL, 'Semester 5'),
('IT502', 'Digital Forensics', NULL, 'Semester 5'),
('IT601', 'IT Strategy and Governance', NULL, 'Semester 6'),
('IT602', 'Capstone Project', NULL, 'Semester 6'),

-- Bachelor of Library and Information Science
('LIS101', 'Introduction to Library Science', NULL, 'Semester 1'),
('LIS102', 'Information Organization', NULL, 'Semester 1'),
('LIS201', 'Cataloging and Classification', NULL, 'Semester 2'),
('LIS202', 'Reference Services', NULL, 'Semester 2'),
('LIS301', 'Digital Libraries', NULL, 'Semester 3'),
('LIS302', 'Information Retrieval', NULL, 'Semester 3'),
('LIS401', 'Library Management', NULL, 'Semester 4'),
('LIS402', 'Research Methods', NULL, 'Semester 4'),
('LIS501', 'Information Literacy', NULL, 'Semester 5'),
('LIS502', 'Archives and Records Management', NULL, 'Semester 5'),
('LIS601', 'Library Automation', NULL, 'Semester 6'),
('LIS602', 'Research Project', NULL, 'Semester 6'),

-- Faculty of Business and Management Sciences
-- Bachelor of Business Administration
('BBA101', 'Introduction to Business', NULL, 'Semester 1'),
('BBA102', 'Principles of Management', NULL, 'Semester 1'),
('BBA201', 'Financial Accounting', NULL, 'Semester 2'),
('BBA202', 'Marketing Principles', NULL, 'Semester 2'),
('BBA301', 'Human Resource Management', NULL, 'Semester 3'),
('BBA302', 'Operations Management', NULL, 'Semester 3'),
('BBA401', 'Strategic Management', NULL, 'Semester 4'),
('BBA402', 'Business Ethics', NULL, 'Semester 4'),
('BBA501', 'International Business', NULL, 'Semester 5'),
('BBA502', 'Entrepreneurship', NULL, 'Semester 5'),
('BBA601', 'Business Research Methods', NULL, 'Semester 6'),
('BBA602', 'Business Plan Development', NULL, 'Semester 6'),

-- Bachelor of Commerce
('COM101', 'Introduction to Commerce', NULL, 'Semester 1'),
('COM102', 'Business Mathematics', NULL, 'Semester 1'),
('COM201', 'Cost Accounting', NULL, 'Semester 2'),
('COM202', 'Business Law', NULL, 'Semester 2'),
('COM301', 'Taxation', NULL, 'Semester 3'),
('COM302', 'Auditing', NULL, 'Semester 3'),
('COM401', 'Financial Management', NULL, 'Semester 4'),
('COM402', 'Investment Analysis', NULL, 'Semester 4'),
('COM501', 'Corporate Finance', NULL, 'Semester 5'),
('COM502', 'Banking and Insurance', NULL, 'Semester 5'),
('COM601', 'Advanced Accounting', NULL, 'Semester 6'),
('COM602', 'Professional Practice', NULL, 'Semester 6'),

-- Faculty of Education
-- Bachelor of Education (Primary)
('EDU101', 'Foundations of Education', NULL, 'Semester 1'),
('EDU102', 'Educational Psychology', NULL, 'Semester 1'),
('EDU201', 'Curriculum Development', NULL, 'Semester 2'),
('EDU202', 'Teaching Methods', NULL, 'Semester 2'),
('EDU301', 'Classroom Management', NULL, 'Semester 3'),
('EDU302', 'Educational Assessment', NULL, 'Semester 3'),
('EDU401', 'Special Needs Education', NULL, 'Semester 4'),
('EDU402', 'Educational Technology', NULL, 'Semester 4'),
('EDU501', 'Research in Education', NULL, 'Semester 5'),
('EDU502', 'School Administration', NULL, 'Semester 5'),
('EDU601', 'Teaching Practice', NULL, 'Semester 6'),
('EDU602', 'Educational Research Project', NULL, 'Semester 6'),

-- Faculty of Agriculture and Environmental Sciences
-- Bachelor of Agriculture
('AGR101', 'Introduction to Agriculture', NULL, 'Semester 1'),
('AGR102', 'Soil Science', NULL, 'Semester 1'),
('AGR201', 'Crop Production', NULL, 'Semester 2'),
('AGR202', 'Animal Production', NULL, 'Semester 2'),
('AGR301', 'Agricultural Economics', NULL, 'Semester 3'),
('AGR302', 'Agricultural Extension', NULL, 'Semester 3'),
('AGR401', 'Farm Management', NULL, 'Semester 4'),
('AGR402', 'Agricultural Marketing', NULL, 'Semester 4'),
('AGR501', 'Sustainable Agriculture', NULL, 'Semester 5'),
('AGR502', 'Agricultural Policy', NULL, 'Semester 5'),
('AGR601', 'Agricultural Research', NULL, 'Semester 6'),
('AGR602', 'Farm Project', NULL, 'Semester 6'),

-- Bachelor of Environmental Science
('ENV101', 'Introduction to Environmental Science', NULL, 'Semester 1'),
('ENV102', 'Ecology', NULL, 'Semester 1'),
('ENV201', 'Environmental Chemistry', NULL, 'Semester 2'),
('ENV202', 'Environmental Biology', NULL, 'Semester 2'),
('ENV301', 'Environmental Policy', NULL, 'Semester 3'),
('ENV302', 'Climate Change', NULL, 'Semester 3'),
('ENV401', 'Environmental Impact Assessment', NULL, 'Semester 4'),
('ENV402', 'Waste Management', NULL, 'Semester 4'),
('ENV501', 'Renewable Energy', NULL, 'Semester 5'),
('ENV502', 'Environmental Monitoring', NULL, 'Semester 5'),
('ENV601', 'Environmental Research', NULL, 'Semester 6'),
('ENV602', 'Environmental Project', NULL, 'Semester 6'),

-- Faculty of Science
-- Bachelor of Science in Mathematics
('MTH101', 'Calculus I', NULL, 'Semester 1'),
('MTH102', 'Linear Algebra', NULL, 'Semester 1'),
('MTH201', 'Calculus II', NULL, 'Semester 2'),
('MTH202', 'Statistics', NULL, 'Semester 2'),
('MTH301', 'Differential Equations', NULL, 'Semester 3'),
('MTH302', 'Numerical Analysis', NULL, 'Semester 3'),
('MTH401', 'Abstract Algebra', NULL, 'Semester 4'),
('MTH402', 'Real Analysis', NULL, 'Semester 4'),
('MTH501', 'Complex Analysis', NULL, 'Semester 5'),
('MTH502', 'Mathematical Modeling', NULL, 'Semester 5'),
('MTH601', 'Mathematical Research', NULL, 'Semester 6'),
('MTH602', 'Mathematics Project', NULL, 'Semester 6'),

-- Bachelor of Science in Physics
('PHY101', 'General Physics I', NULL, 'Semester 1'),
('PHY102', 'General Physics II', NULL, 'Semester 1'),
('PHY201', 'Mechanics', NULL, 'Semester 2'),
('PHY202', 'Thermodynamics', NULL, 'Semester 2'),
('PHY301', 'Electromagnetism', NULL, 'Semester 3'),
('PHY302', 'Quantum Mechanics', NULL, 'Semester 3'),
('PHY401', 'Modern Physics', NULL, 'Semester 4'),
('PHY402', 'Nuclear Physics', NULL, 'Semester 4'),
('PHY501', 'Solid State Physics', NULL, 'Semester 5'),
('PHY502', 'Astrophysics', NULL, 'Semester 5'),
('PHY601', 'Physics Research', NULL, 'Semester 6'),
('PHY602', 'Physics Project', NULL, 'Semester 6'),

-- Bachelor of Science in Chemistry
('CHE101', 'General Chemistry I', NULL, 'Semester 1'),
('CHE102', 'General Chemistry II', NULL, 'Semester 1'),
('CHE201', 'Organic Chemistry', NULL, 'Semester 2'),
('CHE202', 'Inorganic Chemistry', NULL, 'Semester 2'),
('CHE301', 'Physical Chemistry', NULL, 'Semester 3'),
('CHE302', 'Analytical Chemistry', NULL, 'Semester 3'),
('CHE401', 'Biochemistry', NULL, 'Semester 4'),
('CHE402', 'Industrial Chemistry', NULL, 'Semester 4'),
('CHE501', 'Environmental Chemistry', NULL, 'Semester 5'),
('CHE502', 'Medicinal Chemistry', NULL, 'Semester 5'),
('CHE601', 'Chemistry Research', NULL, 'Semester 6'),
('CHE602', 'Chemistry Project', NULL, 'Semester 6'),

-- Faculty of Arts and Social Sciences
-- Bachelor of Arts in Social Work
('SWK101', 'Introduction to Social Work', NULL, 'Semester 1'),
('SWK102', 'Social Work Theory', NULL, 'Semester 1'),
('SWK201', 'Social Policy', NULL, 'Semester 2'),
('SWK202', 'Community Development', NULL, 'Semester 2'),
('SWK301', 'Counseling Skills', NULL, 'Semester 3'),
('SWK302', 'Social Work Practice', NULL, 'Semester 3'),
('SWK401', 'Research Methods in Social Work', NULL, 'Semester 4'),
('SWK402', 'Social Work Administration', NULL, 'Semester 4'),
('SWK501', 'Child and Family Welfare', NULL, 'Semester 5'),
('SWK502', 'Mental Health Social Work', NULL, 'Semester 5'),
('SWK601', 'Social Work Research', NULL, 'Semester 6'),
('SWK602', 'Social Work Practicum', NULL, 'Semester 6'),

-- Bachelor of Arts in Development Studies
('DEV101', 'Introduction to Development Studies', NULL, 'Semester 1'),
('DEV102', 'Development Theory', NULL, 'Semester 1'),
('DEV201', 'Rural Development', NULL, 'Semester 2'),
('DEV202', 'Urban Development', NULL, 'Semester 2'),
('DEV301', 'Gender and Development', NULL, 'Semester 3'),
('DEV302', 'Sustainable Development', NULL, 'Semester 3'),
('DEV401', 'Development Planning', NULL, 'Semester 4'),
('DEV402', 'Development Economics', NULL, 'Semester 4'),
('DEV501', 'Project Management', NULL, 'Semester 5'),
('DEV502', 'Development Communication', NULL, 'Semester 5'),
('DEV601', 'Development Research', NULL, 'Semester 6'),
('DEV602', 'Development Project', NULL, 'Semester 6'),

-- Faculty of Health Sciences
-- Bachelor of Nursing
('NUR101', 'Introduction to Nursing', NULL, 'Semester 1'),
('NUR102', 'Anatomy and Physiology', NULL, 'Semester 1'),
('NUR201', 'Fundamentals of Nursing', NULL, 'Semester 2'),
('NUR202', 'Medical-Surgical Nursing', NULL, 'Semester 2'),
('NUR301', 'Maternal and Child Health', NULL, 'Semester 3'),
('NUR302', 'Community Health Nursing', NULL, 'Semester 3'),
('NUR401', 'Mental Health Nursing', NULL, 'Semester 4'),
('NUR402', 'Nursing Research', NULL, 'Semester 4'),
('NUR501', 'Nursing Leadership', NULL, 'Semester 5'),
('NUR502', 'Nursing Ethics', NULL, 'Semester 5'),
('NUR601', 'Clinical Practice', NULL, 'Semester 6'),
('NUR602', 'Nursing Capstone', NULL, 'Semester 6'),

-- Bachelor of Public Health
('PH101', 'Introduction to Public Health', NULL, 'Semester 1'),
('PH102', 'Epidemiology', NULL, 'Semester 1'),
('PH201', 'Health Promotion', NULL, 'Semester 2'),
('PH202', 'Health Policy', NULL, 'Semester 2'),
('PH301', 'Environmental Health', NULL, 'Semester 3'),
('PH302', 'Health Education', NULL, 'Semester 3'),
('PH401', 'Health Systems', NULL, 'Semester 4'),
('PH402', 'Global Health', NULL, 'Semester 4'),
('PH501', 'Health Research', NULL, 'Semester 5'),
('PH502', 'Health Management', NULL, 'Semester 5'),
('PH601', 'Public Health Practice', NULL, 'Semester 6'),
('PH602', 'Public Health Project', NULL, 'Semester 6');

-- Create indexes for better performance
CREATE INDEX `idx_users_course` ON `users`(`course_id`);
CREATE INDEX `idx_users_coordinator_course` ON `users`(`coordinator_course_id`);
CREATE INDEX `idx_users_year` ON `users`(`year_of_study`);
CREATE INDEX `idx_courses_code` ON `courses`(`course_code`);
CREATE INDEX `idx_courses_name` ON `courses`(`course_name`);
