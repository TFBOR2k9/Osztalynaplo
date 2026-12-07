<?php
session_start();
header('Content-Type: application/json');

require __DIR__ . '/classroom-data.php';

$action = $_GET['action'] ?? '';


if (!isset($_SESSION['school'])) {
    $_SESSION['school'] = generateSchool();
}
if ($action === 'Iskola') {
    $data = $_SESSION['school'];
} else {
    $data = null;
    foreach ($_SESSION['school'] as $classroom) {
        if ($classroom['class'] === $action) {
            $data = $classroom;
            break;
        }
    }
}
$classrooms = $action === 'Iskola'
    ? $data
    : ($data !== null ? [$data] : []);

echo json_encode([
    'data' => $data,
    'bestAverages' => bestSubjectAverages($classrooms),
    'subjectAverages' => subjectAverages($classrooms),
    'bestOverallStudent' => bestStudent($classrooms),
], JSON_UNESCAPED_UNICODE);

class Tanulo {
    public $name;
    public $gender;
    public $subjects;
    public function __construct($name, $gender, $subjects) {
        $this->name = $name;
        $this->gender = $gender;
        $this->subjects = $subjects;
    }
}

function generateStudent(): array {
    $gender = rand(0, 1) === 0 ? 'men' : 'women';
    $lnames = DATA['lastnames'];
    $name = $lnames[array_rand($lnames)];
    $names = DATA['firstnames'][$gender];
    $name .= ' '. $names[array_rand($names)];
    $subjects = generateSubjects();
    /*$subjectsArray = ["matek", "programozás", "rajz", "biológia", "kémia", "történelem", "irodalom", "testnevelés", "angol", "német", "fizika"]; 
    while (Count($subjects) != 5) {
        $subject = $subjectsArray[array_rand($subjectsArray)];
        if (! in_array($subject ,$subjects)) {
            $grade = rand(1, 5);
            $subjects[$subject] = $grade;
        }
    }
    */
    $diak = new Tanulo($name, $gender, $subjects); // nem szükséges csak, hogy kipróbáljam a class-t
    return [
        'name' => $diak->name,
        'gender' => $diak->gender === 'men' ? 'Man' : 'Woman',
        'subjects' => $diak->subjects,
    ];
}

function generateClass(?string $className = null): array {
    $count = rand(10, 15);
    $students = [];
    for ($i = 0; $i < $count; $i++) {
        $students[] = generateStudent();
    }
    return [
        'class' => $className,
        'students' => $students,
    ];
}

function generateSchool(): array {
    $school = [];
    foreach (DATA['classes'] as $className) {
        $school[] = generateClass($className);
    }
    return $school;
}

function generateSubjects(): array {
    $subjects = [];
    $subjectsArray = ["matek", "programozás", "rajz", "biológia", "kémia", "történelem", "irodalom", "testnevelés", "angol", "német", "fizika"]; 
    while (count($subjects) < 5) {
        $subject = $subjectsArray[array_rand($subjectsArray)];
        if (!isset($subjects[$subject])) {
            $grades = [];
            for ($i = 0; $i < 5; $i++) {
                $grades[] = rand(1, 5);
            }
            $subjects[$subject] = [
                'grades' => $grades,
                'average' => array_sum($grades) / count($grades),
            ];
        }
    }
    return $subjects;
}

function bestSubjectAverages(array $classrooms): array
{
    $best = [];
    foreach ($classrooms as $classroom) {
        foreach ($classroom['students'] as $student) {
            foreach ($student['subjects'] as $subject => $result) {
                $average = $result['average'];
                if (!isset($best[$subject]) || $average > $best[$subject]['average']) {
                    $best[$subject] = [
                        'average' => $average,
                        'student' => $student['name'],
                        'class' => $classroom['class'],
                    ];
                }
            }
        }
    }
    return $best;
}

function subjectAverages(array $classrooms): array
{
    $totals = [];
    $counts = [];
    foreach ($classrooms as $classroom) {
        foreach ($classroom['students'] as $student) {
            foreach ($student['subjects'] as $subject => $result) {
                $totals[$subject] = ($totals[$subject] ?? 0) + $result['average'];
                $counts[$subject] = ($counts[$subject] ?? 0) + 1;
            }
        }
    }
    $averages = [];
    foreach ($totals as $subject => $total) {
        $averages[$subject] = $total / $counts[$subject];
    }
    return $averages;
}

function bestStudent(array $classrooms): ?array
{
    $bestStudent = null;
    foreach ($classrooms as $classroom) {
        foreach ($classroom['students'] as $student) {
            $subjectAverages = [];

            foreach ($student['subjects'] as $result) {
                $subjectAverages[] = $result['average'];
            }

            if (count($subjectAverages) === 0) {
                continue;
            }

            $overallAverage = array_sum($subjectAverages) / count($subjectAverages);

            if (
                $bestStudent === null ||
                $overallAverage > $bestStudent['average']
            ) {
                $bestStudent = [
                    'student' => $student['name'],
                    'class' => $classroom['class'],
                    'average' => $overallAverage,
                ];
            }
        }
    }
    return $bestStudent;
}