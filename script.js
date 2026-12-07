const menu = document.getElementById("menu");
const studentMenu = document.getElementById("studentMenu");
const subjectMenu = document.getElementById("subjectMenu");
const result = document.getElementById("result");

let selectedData = null;

menu.addEventListener("change", loadData);
studentMenu.addEventListener("change", showSelectedStudent);
subjectMenu.addEventListener("change", showSubjectStatistics);

function loadData() {
    selectedData = null;
    result.textContent = "";

    studentMenu.disabled = true;
    studentMenu.innerHTML = '<option value="">Először válasszon osztályt</option>';

    subjectMenu.disabled = true;
    subjectMenu.innerHTML = '<option value="">Betöltés...</option>';

    if (menu.value === "") {
        subjectMenu.innerHTML = '<option value="">Először válasszon osztályt vagy iskolát</option>';
        return;
    }

    fetch(`ajax.php?action=${encodeURIComponent(menu.value)}`)
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP ${response.status}`);
            }

            return response.json();
        })
        .then(responseData => {
            selectedData = responseData.data;

            if (!selectedData) {
                throw new Error("Nem érkezett adat.");
            }

            setupStudentMenu();
            setupSubjectMenu();
            showSelectedStudent();
            showSubjectStatistics();
        })
        .catch(error => {
            console.error(error);
            result.textContent = "Nem sikerült betölteni az adatokat.";

            studentMenu.disabled = true;
            subjectMenu.disabled = true;
        });
}

function getClassrooms() {
    if (!selectedData) {
        return [];
    }

    return Array.isArray(selectedData)
        ? selectedData
        : [selectedData];
}

function setupStudentMenu() {
    studentMenu.innerHTML = "";
    if (menu.value === "Iskola" || !selectedData) {
        studentMenu.disabled = true;
        studentMenu.innerHTML = '<option value="">Válasszon tanulót</option>';
        return;
    }
    const classroom = selectedData;
    studentMenu.disabled = false;
    studentMenu.innerHTML = '<option value="all">Teljes osztály</option>';
    classroom.students.forEach((student, index) => {
        const option = document.createElement("option");
        option.value = String(index);
        option.textContent = student.name;
        studentMenu.appendChild(option);
    });
}

function setupSubjectMenu() {
    const classrooms = getClassrooms();
    const subjects = new Set();

    classrooms.forEach(classroom => {
        classroom.students.forEach(student => {
            Object.keys(student.subjects).forEach(subject => {
                subjects.add(subject);
            });
        });
    });

    subjectMenu.innerHTML = '<option value="">Válasszon tantárgyat</option>';

    [...subjects].sort((a, b) => a.localeCompare(b, "hu")).forEach(subject => {
        const option = document.createElement("option");
        option.value = subject;
        option.textContent = subject;
        subjectMenu.appendChild(option);
    });
    subjectMenu.disabled = subjects.size === 0;
}

function formatStudent(student) {
    const subjectLines = Object.entries(student.subjects)
        .map(([subject, details]) => {
            const grades = Array.isArray(details.grades)
                ? details.grades.join(", ")
                : "";

            const average = Number(details.average).toFixed(2);

            return `${subject}: ${grades} (átlag: ${average})`;
        })
        .join("\n");

    return `${student.name}\n${subjectLines}`;
}

function showSelectedStudent() {
    if (!selectedData) {
        return;
    }
    if (menu.value === "Iskola") {
        const classrooms = getClassrooms();
        result.textContent = classrooms
            .map(classroom =>
                `${classroom.class}:\n${classroom.students
                    .map(formatStudent)
                    .join("\n\n")}`
            )
            .join("\n\n");

        return;
    }
    const studentIndex = studentMenu.value;
if (studentIndex === "all") {
    result.textContent =
        `${selectedData.class}:\n` +
        selectedData.students.map(formatStudent).join("\n\n");
    return;
}
if (studentIndex === "") {
    result.textContent = "Válasszon egy tanulót vagy a teljes osztályt.";
    return;
}
const student = selectedData.students[Number(studentIndex)];
result.textContent = student
    ? `${selectedData.class}\n${formatStudent(student)}`
    : "Nem található a tanuló.";

}

function showSubjectStatistics() {
    if (!selectedData || subjectMenu.value === "") {
        return;
    }
    const selectedSubject = subjectMenu.value;
    const classrooms = getClassrooms();
    let totalAverage = 0;
    let studentCount = 0;
    let bestStudent = null;
    classrooms.forEach(classroom => {
        classroom.students.forEach(student => {
            const subjectResult = student.subjects[selectedSubject];
            if (!subjectResult) {
                return;
            }

            const average = Number(subjectResult.average);
            totalAverage += average;
            studentCount++;

            if (bestStudent === null || average > bestStudent.average) {
                bestStudent = {
                    name: student.name,
                    className: classroom.class,
                    average
                };
            }
        });
    });

    if (studentCount === 0) {
        result.textContent = `Nincs adat ehhez a tantárgyhoz: ${selectedSubject}`;
        return;
    }

    const averageForSubject = totalAverage / studentCount;

    const classText =
        menu.value === "Iskola" && bestStudent
            ? ` — ${bestStudent.className}`
            : "";
    const statisticsText =
        `Tantárgy: ${selectedSubject}\n` +
        `Átlag: ${averageForSubject.toFixed(2)}\n` +
        `Legmagasabb átlag: ${bestStudent.average.toFixed(2)} ` +
        `(${bestStudent.name}${classText})`;
    if (menu.value === "Iskola") {
        result.textContent = statisticsText;
    } else {
        showSelectedStudent();
        result.textContent += `\n\n${statisticsText}`;
    }
}
