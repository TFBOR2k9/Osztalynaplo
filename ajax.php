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

echo json_encode($data, JSON_UNESCAPED_UNICODE);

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
    while (Count($subjects) != 5) {
        $subject = $subjectsArray[array_rand($subjectsArray)];
        if (! in_array($subject ,$subjects)) {
            $avg = 0;
            for ($i=0; $i < 5; $i++) { 
                $grade = rand(1, 5);
                $subjects[$subject][] = $grade;
                $avg += $grade;    
            }
            $avg /= 5;
            $subjects[$subject][] = $avg;
        }
    }

    return $subjects;
}
//proba