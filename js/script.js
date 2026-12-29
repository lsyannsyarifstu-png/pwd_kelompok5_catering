// Validasi form menu (form_menu.php dan edit_menu.php)
const forms = document.querySelectorAll(".form-validasi");

for (let i = 0; i < forms.length; i++) {
    forms[i].addEventListener("submit", function (e) {
        const inputs = forms[i].querySelectorAll("input[required], select[required], textarea[required]");
        for (let j = 0; j < inputs.length; j++) {
            if (inputs[j].value === "") {
                alert("Semua kolom wajib harus diisi.");
                inputs[j].focus();
                e.preventDefault();
                return;
            }
        }
    });
}
