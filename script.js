let menu = document.getElementById("menu");
let result = document.getElementById("result");
let clicked = 0;

menu.addEventListener("change", () => {
    if (clicked === 0) {
        menu.remove(0);
        clicked++;
    }

    if (menu.value === "") return;

    fetch(`ajax.php?action=${encodeURIComponent(menu.value)}`)
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP ${response.status}`);
            }

            return response.json();
        })
        .then(responseData => {
            const data = responseData.data;
            const bestAverages = responseData.bestAverages ?? {};
            const subjectAverages = responseData.subjectAverages ?? {};
            const bestOverallStudent = responseData.bestOverallStudent;
            const formatClass = classroom => {
                const studentsText = classroom.students
                    .map(student => {
                        const subjectsText = Object.entries(student.subjects)
                            .map(([subject, details]) => {
                                const grades = Array.isArray(details.grades)
                                    ? details.grades.join(", ")
                                    : "";

                                const average = Number(details.average).toFixed(2);

                                return `${subject}: ${grades} (átlag: ${average})`;
                            })
                            .join(", ");

                        return `${student.name} — ${subjectsText}`;
                    })
                    .join("\n");

                return `${classroom.class}:\n${studentsText}`;
            };
            const bestBySubjectText = Object.entries(bestAverages)
                .map(([subject, details]) => {
                    const classText =
                        menu.value === "Iskola" && details.class
                            ? ` — ${details.class}`
                            : "";

                    return `${subject}: ${Number(details.average).toFixed(2)} (${details.student}${classText})`;
                })
                .join("\n");
            const subjectAveragesText = Object.entries(subjectAverages)
                .map(([subject, average]) =>
                    `${subject}: ${Number(average).toFixed(2)}`
                )
                .join("\n");
            let bestOverallStudentText = "Nincs adat.";
            if (bestOverallStudent) {
                const classText =
                    menu.value === "Iskola" && bestOverallStudent.class
                        ? ` — ${bestOverallStudent.class}`
                        : "";

                bestOverallStudentText =
                    `${bestOverallStudent.student} ` +
                    `(${Number(bestOverallStudent.average).toFixed(2)}${classText})`;
            }

            const classText = Array.isArray(data)
                ? data.map(formatClass).join("\n\n")
                : data
                    ? formatClass(data)
                    : "Nem található ilyen osztály.";
            result.textContent =
                `${classText}\n\n` +
                `Tantárgyankénti átlagok:\n${subjectAveragesText || "Nincs adat."}\n\n` +
                `Tantárgyankénti legjobb tanulók:\n${bestBySubjectText || "Nincs adat."}\n\n` +
                `Legmagasabb összátlagú tanuló:\n${bestOverallStudentText}`;
        })
        .catch(error => {
            console.error(error);
            result.textContent = "Nem sikerült betölteni";
        });
});
