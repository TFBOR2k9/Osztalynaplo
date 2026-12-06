let menu = document.getElementById("menu");
let result = document.getElementById("result");
let clicked = 0;

menu.addEventListener("change", () => {
    if (clicked === 0) menu.remove(0), clicked++;
    if (menu.value === "") return;
    fetch(`ajax.php?action=${encodeURIComponent(menu.value)}`)
        .then(response => {
            if (!response.ok) throw new Error(`HTTP ${response.status}`);
            return response.json();
        })
        .then(data => {
            const formatClass = classroom =>
                `${classroom.class}:\n${classroom.students
                    .map(student => {
                        const subjects = Object.entries(student.subjects)
                            .map(([subject, grade]) => `${subject}: ${grade}`)
                            .join(", ");
                        return `${student.name} — ${subjects}`;
                    })
                    .join("\n")}`;
        
            result.textContent = menu.value === "Iskola"
                ? data.map(formatClass).join("\n\n")
                : formatClass(data);
        })
        .catch(error => {
            console.error(error);
            result.textContent = "Nem sikerült betölteni";
        });
});
