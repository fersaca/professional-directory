document.addEventListener("DOMContentLoaded", function () {
    console.log("contact-button.js cargado correctamente");

    // Manejo del botón "Contactar"
    document.querySelectorAll(".contact-button").forEach(button => {
        button.addEventListener("click", function () {
            console.log("Botón Contactar presionado");

            const professionalId = this.dataset.professionalId;
            const formContainer = document.getElementById(`contact-form-container-${professionalId}`);

            if (formContainer) {
                formContainer.style.display = (formContainer.style.display === "none" || formContainer.style.display === "") ? "block" : "none";
                console.log("Formulario mostrado");
            } else {
                console.error("No se encontró el contenedor del formulario.");
            }
        });
    });

    // Manejo del botón "Enviar"
    document.querySelectorAll(".send-contact-btn").forEach(button => {
        button.addEventListener("click", function (event) {
            event.preventDefault();

            const professionalId = this.dataset.professionalId;
            const name = document.getElementById(`contact-name-${professionalId}`).value.trim();
            const email = document.getElementById(`contact-email-${professionalId}`).value.trim();
            const phone = document.getElementById(`contact-phone-${professionalId}`).value.trim();

            if (!name || !email || !phone) {
                alert("Todos los campos son obligatorios.");
                return;
            }

            console.log("Datos validados, enviando...");

            const formData = {
                professional_id: professionalId,
                contact_name: name,
                contact_email: email,
                contact_phone: phone
            };

            fetch(this.dataset.sendEmailUrl, {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify(formData)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    if (emailData.success && emailData.redirect_url) {
    window.location.href = emailData.redirect_url;
} else {
    alert(`Error al enviar el correo: ${emailData.message || "Intenta nuevamente."}`);
}
                    document.getElementById(`contact-form-container-${professionalId}`).style.display = "none";
                } else {
                    alert("Error al enviar el correo: " + data.message);
                }
            })
            .catch(error => console.error("Error al enviar el correo:", error));
        });
    });
});
