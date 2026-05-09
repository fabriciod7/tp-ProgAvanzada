class ValidacionLogin {
  constructor() {
    this.formulario = document.getElementById("formulario");
    this.errorDiv = document.getElementById("login-error");
    this.init();
  }

  checkearPassword(inputPassword) {
    if (inputPassword.value.trim() === "" || inputPassword.value.length < 3) {
      inputPassword.classList.add("border-red-500");
      const error = document.createElement("p");
      error.id = "password-error";
      error.className = "text-red-500 text-lg mt-1 flex items-center gap-1";
      error.innerHTML = `
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        La contrasena es obligatoria y debe tener al menos 3 caracteres
      `;
      inputPassword.parentNode.appendChild(error);
      return false;
    }
    return true;
  }

  checkearUsuario(inputUsuario) {
    if (inputUsuario.value.trim() === "") {
      inputUsuario.classList.add("border-red-500");
      const error = document.createElement("p");
      error.id = "usuario-error";
      error.className = "text-red-500 text-lg mt-1 flex items-center gap-1";
      error.innerHTML = `
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        El usuario es obligatorio
      `;
      inputUsuario.parentNode.appendChild(error);
      return false;
    }
    return true;
  }

  checkFormulario() {
    const inputUsuario = document.getElementById("inputUsuario");
    const inputPassword = document.getElementById("password");
    inputUsuario.classList.remove("border-red-500");
    inputPassword.classList.remove("border-red-500");
    const usuarioError = document.getElementById("usuario-error");
    const passwordError = document.getElementById("password-error");
    if (usuarioError) usuarioError.remove();
    if (passwordError) passwordError.remove();
    return (
      this.checkearUsuario(inputUsuario) && this.checkearPassword(inputPassword)
    );
  }

  async manejarSubmit(e) {

    e.preventDefault();
    if (this.errorDiv) {
      this.errorDiv.textContent = "";
    }
    if (!this.checkFormulario()) return;
    

    const captcha = window.CaptchaClient;
    if (!captcha) {
      if (this.errorDiv) {
        this.errorDiv.innerHTML = `<div class="text-red-500 mt-2">No se pudo inicializar reCAPTCHA.</div>`;
      }
      console.log("En captcha")
      return;
    }


    const action = captcha.action || "login";
    let token;
    try {
      token = await captcha.resolveToken(action);
      captcha.assignHiddenInputs(this.formulario, token, action);
    } catch (err) {
      if (this.errorDiv) {
        const message =
          err && err.message
            ? err.message
            : "No se pudo generar el token reCAPTCHA.";
        this.errorDiv.innerHTML = `<div class="text-red-500 mt-2">${message}</div>`;
        console.log("En captcha2")
      }
      return;
    }

    const formData = new FormData(this.formulario);

    
    const response = await fetch(this.formulario.action, {
      method: "POST",
      body: formData,
    });


    const text = await response.text();
    if (response.status === 401) {
      const inputUsuario = document.getElementById("inputUsuario");
      const inputPassword = document.getElementById("password");
      inputUsuario.classList.add("border-red-500");
      inputPassword.classList.add("border-red-500");
      if (this.errorDiv) {
        this.errorDiv.innerHTML = `
            <div class="flex items-center text-red-500 text-lg gap-2 mt-2">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
              Usuario o contrasena incorrectos
            </div>
          `;
      }
    } else if (response.ok) {
      window.location.href = "include/bienvenida.php";
    }
  }

  init() {
    this.formulario.addEventListener("submit", (e) => this.manejarSubmit(e));
  }
}

window.addEventListener("DOMContentLoaded", () => {
  new ValidacionLogin();
});
