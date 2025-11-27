<?php
// Seed faculties and courses for Kabale University

require __DIR__ . '/includes/db.php';

$faculties_data = [
    [
        'name' => 'Faculty of Agriculture and Environmental Sciences',
        'description' => 'Offers programmes related to agriculture, land-use, agribusiness, environment and natural resources.',
        'courses' => [
            ['code' => 'KSA', 'name' => 'Bachelor of Science in Agriculture'],
            ['code' => 'BAL', 'name' => 'Bachelor of Agriculture and Land Use Management'],
            ['code' => 'KAM', 'name' => 'Bachelor of Agribusiness Management'],
            ['code' => 'KES', 'name' => 'Bachelor of Environmental Science'],
            ['code' => 'ESK', 'name' => 'Diploma in Environmental Science'],
            ['code' => 'MEN', 'name' => 'Master of Science in Environment and Natural Resources'],
            ['code' => 'MAS', 'name' => 'Master of Science in Agricultural Sciences'],
            ['code' => 'PHDEN', 'name' => 'Doctor of Philosophy (PhD) in Environmental Science'],
        ]
    ],
    [
        'name' => 'Faculty of Economics and Management Science',
        'description' => 'Focuses on business, economics, management, supply chain, procurement, tourism & hospitality, etc.',
        'courses' => [
            ['code' => 'KBA', 'name' => 'Bachelor of Business Administration'],
            ['code' => 'KPL', 'name' => 'Bachelor of Procurement and Logistics Management'],
            ['code' => 'KEC', 'name' => 'Bachelor of Arts in Economics'],
            ['code' => 'KQE', 'name' => 'Bachelor of Science in Quantitative Economics'],
            ['code' => 'KSD', 'name' => 'Bachelor of Science in Statistics & Data Science'],
            ['code' => 'KAF', 'name' => 'Bachelor of Science in Accounting and Finance'],
            ['code' => 'KHR', 'name' => 'Bachelor of Human Resource Management'],
            ['code' => 'BAK', 'name' => 'Diploma in Business Administration and Management'],
            ['code' => 'PSK', 'name' => 'Diploma in Procurement & Supply Chain Management'],
            ['code' => 'MBA', 'name' => 'Master of Business Administration'],
            ['code' => 'MAPPM', 'name' => 'Master of Project Planning & Management'],
            ['code' => 'MAHR', 'name' => 'Master of Human Resource Management'],
            ['code' => 'MPS', 'name' => 'Master of Science in Procurement & Supply Chain Management'],
            ['code' => 'MEC', 'name' => 'Master of Economics'],
            ['code' => 'PHDBA', 'name' => 'PhD in Business Administration'],
        ]
    ],
    [
        'name' => 'Faculty of Social Sciences',
        'description' => 'Covers social work, governance, sociology, heritage and public administration-oriented studies.',
        'courses' => [
            ['code' => 'KSW', 'name' => 'Bachelor of Social Work'],
            ['code' => 'KPA', 'name' => 'Bachelor of Public Administration & Management'],
            ['code' => 'BSS', 'name' => 'Bachelor of Arts in Social Sciences'],
            ['code' => 'PAK', 'name' => 'Diploma in Public Administration and Management'],
            ['code' => 'SWK', 'name' => 'Diploma in Social Work'],
            ['code' => 'MAPAM', 'name' => 'Master of Public Administration & Management'],
            ['code' => 'MME', 'name' => 'Master of Monitoring & Evaluation'],
            ['code' => 'MIGL', 'name' => 'Master of Institutional Governance & Leadership'],
            ['code' => 'MSW', 'name' => 'Master of Social Work'],
            ['code' => 'PHDAM', 'name' => 'PhD in Public Administration & Management'],
        ]
    ],
    [
        'name' => 'Faculty of Science',
        'description' => 'Provides programmes in pure & applied sciences — chemistry, physics, biotechnology, industrial physics, etc.',
        'courses' => [
            ['code' => 'KIC', 'name' => 'Bachelor of Science in Industrial Chemistry'],
            ['code' => 'KIB', 'name' => 'Bachelor of Science in Biotechnology'],
            ['code' => 'IAP', 'name' => 'Bachelor of Science in Industrial & Applied Physics'],
            ['code' => 'HEBC', 'name' => 'Higher Education Bridging Certificate'],
            ['code' => 'MSM', 'name' => 'Master of Science in Mathematics'],
            ['code' => 'MSC', 'name' => 'Master of Science in Chemistry'],
            ['code' => 'MSP', 'name' => 'Master of Science in Physics'],
        ]
    ],
    [
        'name' => 'Faculty of Computing, Library and Information Science (FOCLIS)',
        'description' => 'Focuses on computing, IT, library & records management.',
        'courses' => [
            ['code' => 'KCS', 'name' => 'Bachelor of Computer Science'],
            ['code' => 'KIT', 'name' => 'Bachelor of Information Technology'],
            ['code' => 'KLS', 'name' => 'Bachelor of Library and Information Science'],
            ['code' => 'KRM', 'name' => 'Bachelor of Records and Information Management'],
            ['code' => 'CSK', 'name' => 'Diploma in Computer Science'],
            ['code' => 'ITK', 'name' => 'Diploma in Information Technology'],
            ['code' => 'LSK', 'name' => 'Diploma in Library and Information Science'],
            ['code' => 'RMK', 'name' => 'Diploma in Records Management'],
            ['code' => 'MCS', 'name' => 'Master of Computer Science'],
            ['code' => 'MIT', 'name' => 'Master of Information Technology'],
            ['code' => 'MIS', 'name' => 'Master of Information Science'],
        ]
    ],
    [
        'name' => 'Faculty of Engineering, Technology, Applied Design & Fine Art',
        'description' => 'Offers engineering, technical, design & fine-art courses.',
        'courses' => [
            ['code' => 'KCE', 'name' => 'Bachelor of Civil Engineering'],
            ['code' => 'KEE', 'name' => 'Bachelor of Electrical Engineering'],
            ['code' => 'KME', 'name' => 'Bachelor of Mechanical Engineering'],
            ['code' => 'KDA', 'name' => 'Bachelor of Applied Design and Fine Art'],
            ['code' => 'CEK', 'name' => 'National Diploma in Civil Engineering'],
            ['code' => 'EEK', 'name' => 'National Diploma in Electrical Engineering'],
            ['code' => 'MEK', 'name' => 'National Diploma in Mechanical Engineering'],
            ['code' => 'MCE', 'name' => 'Master of Science in Civil Engineering'],
            ['code' => 'ADM', 'name' => 'Master of Applied Design and Fine Art'],
            ['code' => 'PCM', 'name' => 'Postgraduate Diploma in Construction Management'],
            ['code' => 'PHDENG', 'name' => 'Doctor of Philosophy (PhD) in Engineering'],
        ]
    ],
    [
        'name' => 'Faculty of Education',
        'description' => 'Trains teachers and education professionals.',
        'courses' => [
            ['code' => 'BSED', 'name' => 'Bachelor of Science with Education'],
            ['code' => 'BAED', 'name' => 'Bachelor of Arts with Education'],
            ['code' => 'BES', 'name' => 'Bachelor of Education – Secondary'],
            ['code' => 'BEP', 'name' => 'Bachelor of Education – Primary'],
            ['code' => 'BED', 'name' => 'Bachelor of Education – Early Childhood'],
            ['code' => 'EDK', 'name' => 'Diploma in Education – Primary'],
            ['code' => 'EDM', 'name' => 'Master of Educational Management and Administration'],
            ['code' => 'MEP', 'name' => 'Master of Educational Psychology'],
            ['code' => 'PDE', 'name' => 'Postgraduate Diploma in Education'],
            ['code' => 'PHDED', 'name' => 'PhD in Education'],
        ]
    ],
    [
        'name' => 'School of Medicine',
        'description' => 'Offers health-science / medical programmes (undergraduate, diplomas, postgraduate).',
        'courses' => [
            ['code' => 'KMS', 'name' => 'Bachelor of Medicine and Bachelor of Surgery'],
            ['code' => 'KNS', 'name' => 'Bachelor of Nursing Science'],
            ['code' => 'KND', 'name' => 'Bachelor of Nursing Science (Completion Entry)'],
            ['code' => 'KHS', 'name' => 'Bachelor of Environmental Health Science'],
            ['code' => 'KAN', 'name' => 'Bachelor of Anaesthesia and Critical Care Medicine'],
            ['code' => 'KANC', 'name' => 'Bachelor of Anaesthesia and Critical Care Medicine (Diploma Entry)'],
            ['code' => 'ANK', 'name' => 'Diploma in Anaesthesia'],
            ['code' => 'EHK', 'name' => 'Diploma in Environmental Health Science'],
            ['code' => 'MRK', 'name' => 'Diploma in Medical Records Management'],
            ['code' => 'HSK', 'name' => 'Diploma in Health Services Management'],
            ['code' => 'MPH', 'name' => 'Master of Public Health'],
            ['code' => 'PHS', 'name' => 'PhD in Health Sciences'],
        ]
    ],
];

try {
    $faculty_stmt = $pdo->prepare('INSERT INTO faculties (name, description) VALUES (?, ?)');
    $course_stmt = $pdo->prepare('INSERT INTO courses (course_code, course_name, semester, faculty_id) VALUES (?, ?, ?, ?)');
    
    foreach ($faculties_data as $faculty_data) {
        // Check if faculty exists
        $check = $pdo->prepare('SELECT faculty_id FROM faculties WHERE name = ?');
        $check->execute([$faculty_data['name']]);
        $faculty = $check->fetch();
        
        if (!$faculty) {
            $faculty_stmt->execute([$faculty_data['name'], $faculty_data['description']]);
            $faculty_id = $pdo->lastInsertId();
            echo "✓ Created faculty: {$faculty_data['name']}\n";
        } else {
            $faculty_id = $faculty['faculty_id'];
            echo "✗ Faculty already exists: {$faculty_data['name']}\n";
        }
        
        // Add courses for this faculty
        foreach ($faculty_data['courses'] as $course) {
            $check_course = $pdo->prepare('SELECT course_id FROM courses WHERE course_code = ?');
            $check_course->execute([$course['code']]);
            if (!$check_course->fetch()) {
                $course_stmt->execute([
                    $course['code'],
                    $course['name'],
                    'Fall 2024',
                    $faculty_id
                ]);
                echo "  ✓ Added: {$course['code']} - {$course['name']}\n";
            }
        }
    }
    
    echo "\n✅ All faculties and courses seeded successfully!\n";
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    exit(1);
}
