const nome = document.querySelector("#nome");
const email = document.querySelector("#email");
const senha = document.querySelector("#senha");
const botoesGravar = document.querySelectorAll("button[name=bGravar]");
const validaForm = ({ nome, email, senha }) => {
    let error = [];
    if (nome.trim() === "" || nome.trim().length < 3) {
        error.push({
            field: "nome",
            message: "O nome completo é obrigatório (mínimo de 3 caracteres).",
        });
    }
    if (email.trim() === "") {
        error.push({ field: "email", message: "Informe um e-mail válido!" });
    }
    else {
        let posArroba = email.indexOf("@");
        let posPonto = email.indexOf(".", posArroba);
        if (posArroba === -1 || posPonto === -1) {
            error.push({ field: "email", message: "Informe um e-mail válido!" });
        }
    }
    if (senha.trim() === "") {
        error.push({ field: "senha", message: "A senha é obrigatória." });
    }
    else if (senha.length < 6) {
        error.push({
            field: "senha",
            message: "A senha deve ter no mínimo 6 caracteres.",
        });
    }
    else {
        let temLetra = false;
        let temNumero = false;
        for (let c of senha) {
            if (c.toLowerCase() !== c.toUpperCase())
                temLetra = true;
            if (c >= "0" && c <= "9")
                temNumero = true;
        }
        if (!temLetra || !temNumero) {
            error.push({
                field: "senha",
                message: "A senha deve conter letras e números.",
            });
        }
    }
    return error;
};
const exibirMensagem = (validou) => {
    // remover mensagens anteriores
    document.querySelectorAll(".error").forEach((msg) => msg.remove());
    // percorrer os erros encontrados
    validou.map((m) => {
        const campo = document.querySelector("#" + m.field);
        if (campo) {
            // criar mensagem
            const msg = document.createElement("div");
            msg.classList.add("error");
            msg.textContent = m.message;
            // inserir mensagem abaixo do campo
            campo.insertAdjacentElement("afterend", msg);
        }
    });
};
botoesGravar.forEach((btn) => btn.addEventListener("click", (e) => {
    e.preventDefault();
    let validou = validaForm({
        nome: nome.value,
        email: email.value,
        senha: senha.value,
    });
    if (validou.length > 0) {
        exibirMensagem(validou);
    }
    else {
        document.querySelector("#mensagem")?.remove();
        document.forms[0]?.requestSubmit(btn);
    }
}));
export {};
//# sourceMappingURL=usuarios.js.map