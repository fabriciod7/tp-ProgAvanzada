class ValidacionSignUp {
  constructor() {
    this.formulario = document.getElementById("formulario");
    this.errorDiv = document.getElementById("signup-error");
    this.init();
  }
  #clearErrors(arrayInputs){
    for (let element of arrayInputs){
        if (element) element.remove();
    }
  }

  #setError(input, errormsg , id){
    input.classList.add("border-red-500");
    const error = document.createElement("p");
    error.id = id;
    error.className = "text-red-500 text-lg mt-1 flex items-center gap-1";
    error.innerHTML = `
      <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
      </svg>
      ${errormsg}
    `;
    input.parentNode.appendChild(error);
  }

  #validarUsuario(inputUsuario) {
    if (inputUsuario.value.trim() === "") {
        const errormsg = 'El usuario no puede estar vacio';
        const id = 'usuario-error';
        this.#setError(inputUsuario,errormsg,id)
        return false;
    }
    return true;
  }
  
  #validarPasswords(inputPassword, inputRepeatPassword){
    if (inputPassword.value.trim() === "" || inputPassword.value.length < 3){
        const errormsg = 'La contrasena es obligatoria y debe tener al menos 3 caracteres'
        const id = 'password-error';
        this.#setError(inputPassword,errormsg,id);
        return false;
    }
    if (inputRepeatPassword.value.trim() === "" || inputRepeatPassword.value.length < 3){
        const id = 'repeatPassword-error';
        const errormsg = 'La contrasena es obligatoria y debe tener al menos 3 caracteres'
        this.#setError(inputRepeatPassword, errormsg,id);
        return false;
    }

    if (inputPassword.value.trim() !== inputRepeatPassword.value.trim()){
        const errormsg = 'Las contrasenas no coinciden';
        const idPassword = 'repeatPassword-error';
        const idRepeatPassword = 'password-error';
        this.#setError(inputPassword,errormsg,idPassword);
        this.#setError(inputRepeatPassword,errormsg,idRepeatPassword);
        return false;
    }
    return true;
  }

  #checkSignUp() {
    const inputUsuario = document.getElementById("inputUsuario");
    const inputPassword = document.getElementById("password");
    const inputRepeatPassword = document.getElementById("repeatPassword");
    inputUsuario.classList.remove("border-red-500");
    inputPassword.classList.remove("border-red-500");
    inputRepeatPassword.classList.remove("border-red-500");
    const usuarioError = document.getElementById("usuario-error");
    const passwordError = document.getElementById("password-error");
    const repeatPasswordError = document.getElementById("repeatPassword-error");
    this.#clearErrors([usuarioError,passwordError,repeatPasswordError]);
    return (this.#validarUsuario(inputUsuario) && this.#validarPasswords(inputPassword,inputRepeatPassword) );
  }

  async #manejarSubmit(e) {
    e.preventDefault();
    if (this.errorDiv) {
      this.errorDiv.innerHTML = "";
    }

    if  (!this.#checkSignUp()) return;

    const captcha = window.CaptchaClient;
    if (!captcha) {
      if (this.errorDiv) {
        this.errorDiv.innerHTML = `<div class="text-red-500 mt-2">No se pudo inicializar reCAPTCHA.</div>`;
      }
      console.log("En captcha")
      return;
    }

    const action = captcha.action || "signup";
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
    const formData =  new FormData(this.formulario);
    const response = await fetch(this.formulario.action, {
        method: 'POST',
        body: formData,
    })

    if (response.status === 409){
        const inputUsuario = document.getElementById("inputUsuario");
        inputUsuario.classList.add("border-red-500");
        if (this.errorDiv){
            this.errorDiv.innerHTML = `
            <div class="flex items-center text-red-500 text-lg gap-2 mt-2">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
              El usuario ${inputUsuario.value.trim()} ya existe!
            </div>
          `;
        }
    } else if (response.ok){
        window.location.href = 'include/bienvenida.php';
    }
  }

  init() {
    this.formulario.addEventListener("submit", (e) => {
      this.#manejarSubmit(e);
    });
  }
}

window.addEventListener("DOMContentLoaded", () => {
    new ValidacionSignUp();
});
