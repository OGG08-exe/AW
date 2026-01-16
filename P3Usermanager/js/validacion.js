function validarFormulario() {

    let email = document.getElementById("email")?.value.trim();
    let password = document.getElementById("password")?.value;
    let edad = document.getElementById("edad");


    if (email === "" || !email.includes("@")) {
        alert("Introduce un email válido");
        return false;
    }


    if (password === "" || password.length < 6) {
        alert("La contraseña debe tener al menos 6 caracteres");
        return false;
    }


    if (edad && (edad.value === "" || isNaN(edad.value) || edad.value < 0)) {
        alert("La edad debe ser un número válido");
        return false;
    }

    return true;
}


function confirmarBorrado() {
    return confirm("¿Seguro que quieres borrar este usuario?");
}

function confirmarLogout() {
    return confirm("¿Quieres cerrar sesión?");
}

function togglePassword(id) {
    let input = document.getElementById(id);
    input.type = (input.type === "password") ? "text" : "password";
}

