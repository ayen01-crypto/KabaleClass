<?php
// Link courses to their faculties based on the seeding order
// The seed_faculties_and_courses.php creates courses for each faculty in sequence

require __DIR__ . '/../includes/db.php';

$faculties_data = [
    ['name' => 'Faculty of Agriculture and Environmental Sciences', 'codes' => ['KSA', 'BAL', 'KAM', 'KES', 'ESK', 'MEN', 'MAS', 'PHDEN']],
    ['name' => 'Faculty of Economics and Management Science', 'codes' => ['KBA', 'KPL', 'KEC', 'KQE', 'KSD', 'KAF', 'KHR', 'BAK', 'PSK', 'MBA', 'MAPPM', 'MAHR', 'MPS', 'MEC', 'PHDBA']],
    ['name' => 'Faculty of Social Sciences', 'codes' => ['KSW', 'KPA', 'BSS', 'PAK', 'SWK', 'MAPAM', 'MME', 'MIGL', 'MSW', 'PHDAM']],
    ['name' => 'Faculty of Science', 'codes' => ['KIC', 'KIB', 'IAP', 'HEBC', 'MSM', 'MSC', 'MSP']],
    ['name' => 'Faculty of Computing, Library and Information Science (FOCLIS)', 'codes' => ['KCS', 'KIT', 'KLS', 'KRM', 'CSK', 'ITK', 'LSK', 'RMK', 'MCS', 'MIT', 'MIS', 'PHDIT']],
    ['name' => 'Faculty of Engineering', 'codes' => ['KCE', 'KBE', 'KEE', 'KME', 'KACE', 'CEK', 'BEK', 'EEK', 'MEK', 'MCE', 'MBE', 'MEE', 'PHDENG']],
    ['name' => 'Faculty of Education', 'codes' => ['KED', 'BED', 'EDK', 'PDE', 'MEP', 'EDM', 'PDE', 'PHDED']],
    ['name' => 'School of Medicine', 'codes' => ['KMS', 'KNS', 'KND', 'KHS', 'KAN', 'KANC', 'ANK', 'EHK', 'MRK', 'HSK', 'MPH', 'PHS']],
];

try {
    foreach ($faculties_data as $fac_data) {
        // Get faculty ID
        $stmt = $pdo->prepare('SELECT faculty_id FROM faculties WHERE name = ?');
        $stmt->execute([$fac_data['name']]);
        $faculty = $stmt->fetch();
        
        if (!$faculty) {
            echo "⚠ Faculty not found: {$fac_data['name']}\n";
            continue;
        }
        
        $faculty_id = $faculty['faculty_id'];
        
        // Update all courses with these codes to have this faculty_id
        foreach ($fac_data['codes'] as $code) {
            $update = $pdo->prepare('UPDATE courses SET faculty_id = ? WHERE course_code = ?');
            $update->execute([$faculty_id, $code]);
            $rows = $update->rowCount();
            if ($rows > 0) {
                echo "✓ Linked {$code} to {$fac_data['name']}\n";
            }
        }
    }
    
    echo "\n✅ All courses linked to faculties successfully!\n";
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    exit(1);
}
