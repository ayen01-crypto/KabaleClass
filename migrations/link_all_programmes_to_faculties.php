<?php
// Complete migration: Link all 92 programmes to their correct faculties
// Using the exact structure from seed_faculties_and_courses.php

require __DIR__ . '/../includes/db.php';

$faculty_programmes_mapping = [
    'Faculty of Agriculture and Environmental Sciences' => [
        'KSA', 'BAL', 'KAM', 'KES', 'ESK', 'MEN', 'MAS', 'PHDEN'
    ],
    'Faculty of Economics and Management Science' => [
        'KBA', 'KPL', 'KEC', 'KQE', 'KSD', 'KAF', 'KHR', 'BAK', 'PSK', 
        'MBA', 'MAPPM', 'MAHR', 'MPS', 'MEC', 'PHDBA'
    ],
    'Faculty of Social Sciences' => [
        'KSW', 'KPA', 'BSS', 'PAK', 'SWK', 'MAPAM', 'MME', 'MIGL', 'MSW', 'PHDAM'
    ],
    'Faculty of Science' => [
        'KIC', 'KIB', 'IAP', 'HEBC', 'MSM', 'MSC', 'MSP'
    ],
    'Faculty of Computing, Library and Information Science (FOCLIS)' => [
        'KCS', 'KIT', 'KLS', 'KRM', 'CSK', 'ITK', 'LSK', 'RMK', 'MCS', 'MIT', 'MIS'
    ],
    'Faculty of Engineering, Technology, Applied Design & Fine Art' => [
        'KCE', 'KEE', 'KME', 'KDA', 'CEK', 'EEK', 'MEK', 'MCE', 'ADM', 'PCM', 'PHDENG'
    ],
    'Faculty of Education' => [
        'BSED', 'BAED', 'BES', 'BEP', 'BED', 'EDK', 'EDM', 'MEP', 'PDE', 'PHDED'
    ],
    'School of Medicine' => [
        'KMS', 'KNS', 'KND', 'KHS', 'KAN', 'KANC', 'ANK', 'EHK', 'MRK', 'HSK', 'MPH', 'PHS'
    ]
];

try {
    $total_linked = 0;
    
    foreach ($faculty_programmes_mapping as $faculty_name => $course_codes) {
        // Get faculty ID
        $stmt = $pdo->prepare('SELECT faculty_id FROM faculties WHERE name = ?');
        $stmt->execute([$faculty_name]);
        $faculty = $stmt->fetch();
        
        if (!$faculty) {
            echo "⚠ Faculty not found: {$faculty_name}\n";
            continue;
        }
        
        $faculty_id = $faculty['faculty_id'];
        echo "\n📁 {$faculty_name} (ID: {$faculty_id}):\n";
        
        // Link all programmes for this faculty
        foreach ($course_codes as $code) {
            $update = $pdo->prepare('UPDATE courses SET faculty_id = ? WHERE course_code = ?');
            $update->execute([$faculty_id, $code]);
            $rows = $update->rowCount();
            
            if ($rows > 0) {
                echo "  ✓ {$code}\n";
                $total_linked++;
            } else {
                echo "  ✗ {$code} (not found in courses table)\n";
            }
        }
    }
    
    echo "\n✅ Successfully linked {$total_linked} programmes to faculties!\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    exit(1);
}
