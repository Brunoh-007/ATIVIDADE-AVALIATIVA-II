const senha = document.getElementById("senha");
const toggle = document.getElementById("toggleSenha");

toggle.addEventListener("click", () => {
    if (senha.type === "password") {
        senha.type = "text";
        toggle.classList.remove("fa-eye");
        toggle.classList.add("fa-eye-slash");
    } else {
        senha.type = "password";
        toggle.classList.remove("fa-eye-slash");
        toggle.classList.add("fa-eye");
    }
});


document.querySelectorAll(".btn-like").forEach(button => {

    button.addEventListener("click", function () {

        const icone = this.querySelector(".icone");
        const contador = this.querySelector(".like-count");

        let count = parseInt(contador.textContent);

        // se já foi curtido
        if (this.classList.contains("liked")) {
            this.classList.remove("liked");
            icone.textContent = "🤍";
            contador.textContent = count - 1;
        } 
        // se não foi curtido
        else {
            this.classList.add("liked");
            icone.textContent = "❤️";
            contador.textContent = count + 1;
        }

    });

});