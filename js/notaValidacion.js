class NotaValidacion {
  constructor() {
    this.formulario  = document.getElementById("formAddNotas");
    this.tituloInput = document.getElementById("titulo");
    this.cuerpoInput = document.getElementById("cuerpo");

    this.MAX_TITULO = 50;
    this.MAX_CUERPO = 500;

    this.init();
  }

  #validarTitulo() {
    const v = this.tituloInput.value.trim();
    return v !== "" && v.length <= this.MAX_TITULO;
  }

  #validarCuerpo() {
    const v = this.cuerpoInput.value.trim();
    return v !== "" && v.length <= this.MAX_CUERPO;
  }

  #validarNota(e) {
    const okTitulo = this.#validarTitulo();
    const okCuerpo = this.#validarCuerpo();

    if (!okTitulo || !okCuerpo) {
      e.preventDefault();
      alert(`Respetá los límites: Título ≤ ${this.MAX_TITULO}, Contenido ≤ ${this.MAX_CUERPO}, y no dejes campos vacíos.`);
    }
  }

  #actualizarContador(input, contador, max) {
    const longitud = input.value.length;
    contador.textContent = `(${longitud} / ${max})`;

    contador.classList.remove("text-yellow-500", "text-red-500");
    if (longitud >= max) {
      contador.classList.add("text-red-500");
    } else if (longitud >= Math.floor(max * 0.8)) {
      contador.classList.add("text-yellow-500");
    }
  }

  init() {
    const labelTitulo = document.querySelector('label[for="titulo"]');
    const labelCuerpo = document.querySelector('label[for="cuerpo"]');

    this.contadorTitulo = document.createElement("span");
    this.contadorTitulo.id = "contador-titulo";
    this.contadorTitulo.className = "text-gray-500 text-xs ml-1";
    labelTitulo.appendChild(this.contadorTitulo);

    this.contadorCuerpo = document.createElement("span");
    this.contadorCuerpo.id = "contador-cuerpo";
    this.contadorCuerpo.className = "text-gray-500 text-xs ml-1";
    labelCuerpo.appendChild(this.contadorCuerpo);

    this.tituloInput.addEventListener("input", () =>
      this.#actualizarContador(this.tituloInput, this.contadorTitulo, this.MAX_TITULO)
    );
    this.cuerpoInput.addEventListener("input", () =>
      this.#actualizarContador(this.cuerpoInput, this.contadorCuerpo, this.MAX_CUERPO)
    );
    this.#actualizarContador(this.tituloInput, this.contadorTitulo, this.MAX_TITULO);
    this.#actualizarContador(this.cuerpoInput, this.contadorCuerpo, this.MAX_CUERPO);

    this.formulario.addEventListener("submit", (e) => this.#validarNota(e));
  }
}

window.addEventListener("DOMContentLoaded", () => new NotaValidacion());
