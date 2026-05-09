
(function(){
  const SITE_KEY = "6LcRX90rAAAAAO_IJKeBOJd3sMtYdjFvjNBET_hT";
  const DEFAULT_ACTION = "login";
  let readyPromise = null;

  function createScript(siteKey){
    return new Promise((resolve, reject) => {
      if (window.grecaptcha && typeof window.grecaptcha.ready === "function") {
        window.grecaptcha.ready(resolve);
        return;
      }
      const script = document.createElement("script");
      script.src = "https://www.google.com/recaptcha/api.js?render=" + encodeURIComponent(siteKey);
      script.async = true;
      script.defer = true;
      script.onload = () => {
        if (window.grecaptcha && typeof window.grecaptcha.ready === "function") {
          window.grecaptcha.ready(resolve);
        } else {
          reject(new Error("grecaptcha no disponible"));
        }
      };
      script.onerror = () => reject(new Error("No se pudo cargar reCAPTCHA"));
      document.head.appendChild(script);
    });
  }

  function ensureReady(){
    if (!readyPromise) {
      readyPromise = createScript(SITE_KEY);
    }
    return readyPromise;
  }

  async function getToken(action = DEFAULT_ACTION){
    await ensureReady();
    const token = await window.grecaptcha.execute(SITE_KEY, { action });
    return token;
  }

  window.CaptchaClient = {
    action: DEFAULT_ACTION,
    ensureReady,
    async resolveToken(action = DEFAULT_ACTION){
      return getToken(action);
    },
    assignHiddenInputs(form, token, action = DEFAULT_ACTION){
      if (!form) return;
      let tokenInput = form.querySelector("input[name='recaptcha_token']");
      if (!tokenInput) {
        tokenInput = document.createElement("input");
        tokenInput.type = "hidden";
        tokenInput.name = "recaptcha_token";
        form.appendChild(tokenInput);
      }
      tokenInput.value = token;

      let actionInput = form.querySelector("input[name='recaptcha_action']");
      if (!actionInput) {
        actionInput = document.createElement("input");
        actionInput.type = "hidden";
        actionInput.name = "recaptcha_action";
        form.appendChild(actionInput);
      }
      actionInput.value = action;
    }
  };

})();
