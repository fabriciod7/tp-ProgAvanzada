// ESTAS SON LAS OPCIONES DE TOASTR (NOTIFICACIONES) SE PUEDE RETOCAR PARA QUE DURE MAS O MENOS, O TENGA OTRA ANIMACION Y MAS COSAS
toastr.options = {
  closeButton: false,
  progressBar: true,
  newestOnTop: true,
  positionClass: "toast-top-center",
  timeOut: "3000",
  showDuration: 0,
  hideDuration: 300,
  toastClass: "toast animate__animated animate__bounceIn",
  showMethod: "show",
  hideMethod: "fadeOut"
};


function mostrarToast(tipo, mensaje, titulo = "") {
  if (toastr && typeof toastr[tipo] === "function") {
    toastr[tipo](mensaje, titulo);
  } else {
    toastr.info(mensaje, titulo);
  }
}

(function () {
  var attr = document.body && document.body.getAttribute("data-toast");
  if (!attr){
    console.log('NO se encontro el atributo');
    return;
  } 

  try {
    var payload = JSON.parse(attr);
    var type = payload.type || "success";
    var title = payload.title || "";
    var msg = payload.msg || "";
    mostrarToast(type, msg, title);
    document.body.removeAttribute("data-toast");
  } catch (e) {
    
  }
})();
