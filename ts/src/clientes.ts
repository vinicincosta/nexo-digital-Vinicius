const nome = document.querySelector("#nome") as HTMLInputElement;
const empresa = document.querySelector("#empresa") as HTMLInputElement;
const cpf = document.querySelector("#cpf") as HTMLInputElement;
const email = document.querySelector("#email") as HTMLInputElement;
const telefone = document.querySelector("#telefone") as HTMLInputElement;
const tipo = document.querySelector("#tipo") as HTMLInputElement;
const endereco = document.querySelector("#endereco") as HTMLInputElement;
const numero = document.querySelector("#numero") as HTMLInputElement;
const bairro = document.querySelector("#bairro") as HTMLInputElement;
const cidade = document.querySelector("#cidade") as HTMLInputElement;
const estado = document.querySelector("#estado") as HTMLInputElement;
const botoesGravar = document.querySelectorAll<HTMLButtonElement>(
  "button[name=bGravar]",
);

interface DadosProps {
  nome: string;
  empresa: string;
  cpf: string;
  email: string;
  telefone: string;
  tipo: string;
  endereco: string;
  numero: string;
  bairro: string;
  cidade: string;
  estado: string;
}

interface ValidaProps {
  field: string;
  message: string;
}

const validaForm = ({
  nome,
  empresa,
  cpf,
  email,
  telefone,
  tipo,
  endereco,
  numero,
  bairro,
  cidade,
  estado,
}: DadosProps) => {
  let error = [] as ValidaProps[];

  if (nome.trim() === "" || nome.trim().length < 3) {
    error.push({
      field: "nome",
      message: "O nome completo é obrigatório (mínimo de 3 caracteres).",
    });
  }

  if (empresa.trim() !== "" && empresa.trim().length < 2) {
    error.push({
      field: "empresa",
      message: "O nome da empresa deve ter pelo menos 2 caracteres.",
    });
  }

  if (cpf.trim() === "") {
    error.push({ field: "cpf", message: "O CPF é obrigatório." });
  } else {
    const simbolosCpf = [".", "-", " "];

    for (let s of simbolosCpf) {
      cpf = cpf.replaceAll(s, "");
    }

    let soNumeros = true;

    for (let c of cpf) {
      if (c < "0" || c > "9") soNumeros = false;
    }

    if (!soNumeros) {
      error.push({
        field: "cpf",
        message: "O CPF deve conter apenas números.",
      });
    } else if (cpf.length !== 11) {
      error.push({
        field: "cpf",
        message: "O CPF deve ter exatamente 11 números.",
      });
    }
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

  if (telefone.trim() === "") {
    error.push({ field: "telefone", message: "O telefone é obrigatório." });
  }

  const simbolos = ["(", ")", "-", " "];

  for (let s of simbolos) {
    telefone = telefone.replaceAll(s, "");
  }

  if (telefone.length < 10 || telefone.length > 11) {
    error.push({
      field: "telefone",
      message: "O telefone deve possuir entre 10 e 11 dígitos!",
    });
  }

  if (tipo.trim() === "") {
    error.push({
      field: "tipo",
      message: "Informe o tipo de site desejado.",
    });
  }

  if (endereco.trim() === "") {
    error.push({ field: "endereco", message: "O endereço é obrigatório." });
  }

  if (numero.trim() === "") {
    error.push({ field: "numero", message: "O número é obrigatório." });
  }

  if (empresa.trim() === "") {
    error.push({
      field: "empresa",
      message: "O nome da empresa é obrigatório.",
    });
  }

  if (bairro.trim() === "") {
    error.push({ field: "bairro", message: "O bairro é obrigatório." });
  }

  if (cidade.trim() === "") {
    error.push({ field: "cidade", message: "A cidade é obrigatória." });
  }

  if (estado.trim() === "") {
    error.push({ field: "estado", message: "O estado é obrigatório." });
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
      empresa: empresa.value,
      cpf: cpf.value,
      email: email.value,
      telefone: telefone.value,
      tipo: tipo.value,
      endereco: endereco.value,
      numero: numero.value,
      bairro: bairro.value,
      cidade: cidade.value,
      estado: estado.value,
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
