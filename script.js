const toggle = document.querySelector(".menu-toggle");
const nav = document.querySelector("nav");
const overlay = document.querySelector(".overlay");
function toggleMenu() {
  nav.classList.toggle("ativo");
  overlay.classList.toggle("ativo");
}
toggle.addEventListener("click", toggleMenu);
overlay.addEventListener("click", toggleMenu);

// Validação em tempo real
const form = document.getElementById("cotacaoForm");
form.addEventListener("submit", function (e) {
  let valido = true;
  const campos = form.querySelectorAll("input[required]");
  campos.forEach((campo) => {
    const erro = campo.parentElement.querySelector(".erro");
    if (!campo.checkValidity()) {
      erro.textContent = "Preencha corretamente este campo.";
      campo.classList.add("invalido");
      valido = false;
    } else {
      erro.textContent = "";
      campo.classList.remove("invalido");
    }
  });
  if (!valido) {
    e.preventDefault(); // Impede envio
  }
});

const inputValor = document.getElementById("valor");

inputValor.addEventListener("input", (e) => {
  let valor = e.target.value.replace(/\D/g, "");

  if (!valor) {
    e.target.value = "";
    return;
  }

  e.target.value = new Intl.NumberFormat("pt-PT", {
    style: "currency",
    currency: "EUR",
  }).format(valor / 100);
});

const telefoneInput = document.getElementById("telefone");

telefoneInput.addEventListener("input", function (e) {
  let valor = e.target.value.replace(/\D/g, "");

  // Limite: 12 dígitos
  if (valor.length > 12) {
    valor = valor.slice(0, 12);
  }

  // (xxx) xxx xxx xxx
  let formatado = "";

  if (valor.length > 0) {
    formatado = "(" + valor.substring(0, 3);
  }
  if (valor.length >= 4) {
    formatado += ") " + valor.substring(3, 6);
  }
  if (valor.length >= 7) {
    formatado += " " + valor.substring(6, 9);
  }
  if (valor.length >= 10) {
    formatado += " " + valor.substring(9, 12);
  }

  e.target.value = formatado;
});
// MODAL FORÇADO

window.onload = function () {
  const modal = document.getElementById("leadModal");
  const form = document.getElementById("modalForm");

  if (!modal || !form) {
    console.log("Modal não encontrado");
    return;
  }

  // Se já preencheu, esconde
  if (localStorage.getItem("leadOK")) {
    modal.style.display = "none";
    return;
  }

  document.body.style.overflow = "hidden";

  form.addEventListener("submit", function (e) {
    e.preventDefault();

    const nome = document.getElementById("mNome").value;
    const email = document.getElementById("mEmail").value;

    if (!nome || !email) {
      alert("Preencha tudo");
      return;
    }

    localStorage.setItem("leadOK", "1");

    modal.style.display = "none";
    document.body.style.overflow = "auto";
  });
};
