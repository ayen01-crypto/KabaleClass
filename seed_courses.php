<?php
// Seed sample courses for KabaleClass

require __DIR__ . '/includes/db.php';

$courses = [
    [
        'course_code' => 'CS101',
        'course_name' => 'Introduction to Computer Science',
        'semester' => 'Fall 2024',
        'lecturer_id' => null
    ],
    [
        'course_code' => 'CS201',
        'course_name' => 'Data Structures and Algorithms',
        'semester' => 'Fall 2024',
        'lecturer_id' => null
    ],
    [
        'course_code' => 'MATH101',
        'course_name' => 'Calculus I',
        'semester' => 'Fall 2024',
        'lecturer_id' => null
    ],
    [
        'course_code' => 'MATH201',
        'course_name' => 'Linear Algebra',
        'semester' => 'Fall 2024',
        'lecturer_id' => null
    ],
    [
        'course_code' => 'PHYS101',
        'course_name' => 'Physics I: Mechanics',
        'semester' => 'Fall 2024',
        'lecturer_id' => null
    ],
    [
        'course_code' => 'ENG101',
        'course_name' => 'English Composition',
        'semester' => 'Fall 2024',
        'lecturer_id' => null
    ],
    [
        'course_code' => 'BIO101',
        'course_name' => 'General Biology',
        'semester' => 'Fall 2024',
        'lecturer_id' => null
    ],
    [
        'course_code' => 'CHEM101',
        'course_name' => 'Chemistry I',
        'semester' => 'Fall 2024',
        'lecturer_id' => null
    ]
];

try {
    $stmt = $pdo->prepare('
        INSERT INTO courses (course_code, course_name, semester, lecturer_id)
        VALUES (?, ?, ?, ?)
    ');
    
    foreach ($courses as $course) {
        // Check if course already exists
        $check = $pdo->prepare('SELECT COUNT(*) FROM courses WHERE course_code = ?');
        $check->execute([$course['course_code']]);
        if ($check->fetchColumn() == 0) {
            $stmt->execute([
                $course['course_code'],
                $course['course_name'],
                $course['semester'],
                $course['lecturer_id']
            ]);
            echo "✓ Created course: {$course['course_code']} - {$course['course_name']}\n";
        } else {
            echo "✗ Course already exists: {$course['course_code']}\n";
        }
    }
    
    echo "\n✅ Course seeding completed!\n";
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    exit(1);
}
