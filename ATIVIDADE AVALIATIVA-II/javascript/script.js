
const senha = document.getElementById("senha");
const toggle = document.getElementById("toggleSenha");

if (senha && toggle) {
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
}



document.addEventListener("DOMContentLoaded", function () {

    const botoes = document.querySelectorAll(".btn-like");

    botoes.forEach(function (botao) {

        botao.addEventListener("click", function () {

            const icone = botao.querySelector(".icone");
            const contador = botao.querySelector(".like-count");

            let count = parseInt(contador.textContent);

            if (botao.classList.contains("liked")) {
                botao.classList.remove("liked");
                icone.textContent = "🤍";
                contador.textContent = count - 1;
            } else {
                botao.classList.add("liked");
                icone.textContent = "❤️";
                contador.textContent = count + 1;
            }

        });

    });

});