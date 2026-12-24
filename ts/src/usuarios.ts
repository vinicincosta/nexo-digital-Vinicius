const nome = document.querySelector("#nome") as HTMLInputElement;
const email = document.querySelector("#email") as HTMLInputElement;
const senha = document.querySelector("#senha") as HTMLInputElement;

const botoesGravar = document.querySelectorAll<HTMLButtonElement>(
  "button[name=bGravar]",
);

interface DadosProps {
  nome: string;
  email: string;
  senha: string;
}

interface ValidaProps {
  field: string;
  message: string;
}

const validaForm = ({ nome, email, senha }: DadosProps) => {
  let error = [] as ValidaProps[];

  if (nome.trim() === "" || nome.trim().length < 3) {
    error.push({
      field: "nome",
      message: "O nome completo é obrigatório (mínimo de 3 caracteres).",
    });
  }

  if (email.trim() === "") {
    error.push({ field: "email", message: "Informe um e-mail válido!" });
  } else {
    let posArroba = email.indexOf("@");
    let posPonto = email.indexOf(".", posArroba);

    if (posArroba === -1 || posPonto === -1) {
      error.push({ field: "email", message: "Informe um e-mail válido!" });
    }
  }
  if (senha.trim() === "") {
    error.push({ field: "senha", message: "A senha é obrigatória." });
  } else if (senha.length < 6) {
    error.push({
      field: "senha",
      message: "A senha deve ter no mínimo 6 caracteres.",
    });
  } else {
    // lista dos caracteres aceitos como letra e como número
    const letras = "abcdefghijklmnopqrstuvwxyz";
    const numeros = "0123456789";

    // começam falsas e viram true se encontrarmos o tipo de caractere
    let temLetra = false;
    let temNumero = false;

    // percorre a senha caractere por caractere
    for (let c of senha) {
      // letra: converte para minúscula ("A" -> "a"). Por isso usar toLowerCase
      // includes devolve true se o caractere aparece dentro da string
      if (letras.includes(c.toLowerCase())) temLetra = true;

      // número: confere se o caractere está na lista de números ("0" até "9")
      if (numeros.includes(c)) temNumero = true;
    }

    // se faltou letra OU faltou número, a senha é inválida
    if (!temLetra || !temNumero) {
      error.push({
        field: "senha",
        message: "A senha deve conter letras e números.",
      });
    }
  }

  return error;
};

const exibirMensagem = (validou: Array<ValidaProps>) => {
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

botoesGravar.forEach((btn) =>
  btn.addEventListener("click", (e) => {
    e.preventDefault();

    let validou = validaForm({
      nome: nome.value,
      email: email.value,
      senha: senha.value,
    });

    if (validou.length > 0) {
      exibirMensagem(validou);
    } else {
      document.querySelector("#mensagem")?.remove();
      document.forms[0]?.requestSubmit(btn);
    }
  }),
);

export {};
