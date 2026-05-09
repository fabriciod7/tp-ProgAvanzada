document.addEventListener('DOMContentLoaded', () => {
  const modal = document.getElementById('quitar-modal');
  const texto = document.getElementById('quitar-modal-texto');
  const btnCancelar = document.getElementById('quitar-modal-cancelar');
  const btnConfirmar = document.getElementById('quitar-modal-confirmar');

  let formPorEliminar = null;

  const cerrarModal = () => {
    modal?.classList.remove('is-visible');
    document.body.classList.remove('quitar-modal-open');
    formPorEliminar = null;
  };

  document.querySelectorAll('.quitar-nota-boton').forEach((btn) => {
    btn.addEventListener('click', (event) => {
      event.preventDefault();

      formPorEliminar = btn.closest('form');
      const titulo =
        btn.dataset.notaTitulo?.trim() ||
        btn.closest('li')?.querySelector('.quitar-nota-texto h2')?.textContent?.trim() ||
        'esta nota';

      if (texto) {
        texto.textContent = `¿Seguro que querés eliminar "${titulo}"? Esta acción no se puede deshacer.`;
      }

      modal?.classList.add('is-visible');
      document.body.classList.add('quitar-modal-open');
      btnConfirmar?.focus();
    });
  });

  btnCancelar?.addEventListener('click', cerrarModal);

  modal?.addEventListener('click', (event) => {
    if (event.target === modal) {
      cerrarModal();
    }
  });

  window.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
      cerrarModal();
    }
  });

  btnConfirmar?.addEventListener('click', () => {
    if (formPorEliminar) {
      formPorEliminar.submit();
    }
  });
});
