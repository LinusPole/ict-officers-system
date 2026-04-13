document.addEventListener("DOMContentLoaded", function () {

    // ===============================
    // 1. Smooth focus scrolling
    // ===============================
    const fields = document.querySelectorAll("input, select, textarea");

    fields.forEach(field => {
        field.addEventListener("focus", () => {
            field.scrollIntoView({
                behavior: "smooth",
                block: "center"
            });
        });
    });

    // ===============================
    // 2. Auto-uppercase important fields
    // (Government forms usually use this)
    // ===============================
    const upperFields = [
        "surname",
        "firstname",
        "othernames",
        "designation",
        "ministry",
        "directorate",
        "division",
        "section_unit",
        "duty_station",
        "supervisor_name",
        "supervisor_designation"
    ];

    upperFields.forEach(name => {
        const input = document.querySelector(`[name="${name}"]`);
        if (input) {
            input.addEventListener("input", function () {
                this.value = this.value.toUpperCase();
            });
        }
    });

    // ===============================
    // 3. Basic form validation highlight
    // ===============================
    const form = document.querySelector("form");

    if (form) {
        form.addEventListener("submit", function (e) {

            let inputs = form.querySelectorAll("input[required], select[required], textarea[required]");
            let valid = true;

            inputs.forEach(input => {
                if (!input.value.trim()) {
                    input.style.border = "2px solid red";
                    valid = false;
                } else {
                    input.style.border = "1px solid #cfd8dc";
                }
            });

            if (!valid) {
                e.preventDefault();
                alert("Please fill all required fields before submitting.");
            }

        });
    }

    // ===============================
    // 4. Section highlight on scroll (nice UX)
    // ===============================
    const sections = document.querySelectorAll("h3");

    window.addEventListener("scroll", () => {
        let scrollPos = window.scrollY + 100;

        sections.forEach(section => {
            if (section.offsetTop <= scrollPos) {
                section.style.color = "#0d3b66";
            }
        });
    });

});

