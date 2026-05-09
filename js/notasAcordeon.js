
(function () {
  function getCollapsedHeight(card) {
    const n = parseInt(card.getAttribute('data-collapsed-height') || '100', 10);
    return Number.isFinite(n) ? n : 100;
  }

  function isTitleTruncated(card) {
    const t = card.querySelector('.note-title');
    return !!t && t.scrollWidth > t.clientWidth;
  }

  function setSpan(card, makeWide) {
    if (card.dataset.origGridCol == null) {
      card.dataset.origGridCol = card.style.gridColumn || '';
    }
    if (makeWide) {
      card.style.gridColumn = (window.innerWidth < 1024) ? '1 / -1' : 'span 2 / span 2';
      card.style.zIndex = '10';
    } else {
      card.style.gridColumn = card.dataset.origGridCol;
      card.style.zIndex = '';
    }
  }

  // 🚫 Colapsa SIEMPRE cualquier tarjeta que no sea "card"
  function forceCollapseOthers(exceptCard) {
    document.querySelectorAll('.note-card').forEach(other => {
      if (other === exceptCard) return;
      const desc = other.querySelector('.nota-desc');
      if (desc) desc.style.maxHeight = getCollapsedHeight(other) + 'px';
      other.setAttribute('aria-expanded', 'false');
      other.classList.remove('ring-2', 'ring-black/10');
      setSpan(other, false);
      const ot = other.querySelector('.note-title');
      if (ot) {
        ot.classList.add('overflow-hidden', 'text-ellipsis', 'whitespace-nowrap');
        ot.classList.remove('whitespace-normal');
      }
    });
  }

  function expand(desc, card) {
    // 1) cerrar todo lo demás sí o sí
    forceCollapseOthers(card);

    // 2) expandir solo la actual
    const needWide = isTitleTruncated(card);

    desc.style.maxHeight = 'none';
    const full = desc.scrollHeight;
    const collapsed = getCollapsedHeight(card) + 'px';
    desc.style.maxHeight = collapsed;
    requestAnimationFrame(() => { desc.style.maxHeight = full + 'px'; });

    card.setAttribute('aria-expanded', 'true');
    card.classList.add('ring-2', 'ring-black/10');
    setSpan(card, needWide);

    const title = card.querySelector('.note-title');
    if (title) {
      title.classList.remove('overflow-hidden', 'text-ellipsis', 'whitespace-nowrap');
      title.classList.add('whitespace-normal');
    }
  }

  function collapse(desc, card) {
    desc.style.maxHeight = getCollapsedHeight(card) + 'px';
    card.setAttribute('aria-expanded', 'false');
    card.classList.remove('ring-2', 'ring-black/10');
    setSpan(card, false);
    const title = card.querySelector('.note-title');
    if (title) {
      title.classList.add('overflow-hidden', 'text-ellipsis', 'whitespace-nowrap');
      title.classList.remove('whitespace-normal');
    }
  }

  function toggleCard(card) {
    const desc = card.querySelector('.nota-desc');
    if (!desc) return;
    const expanded = card.getAttribute('aria-expanded') === 'true';
    expanded ? collapse(desc, card) : expand(desc, card);
  }

  function recalcOpenCards() {
    // Solo recalcular la que esté abierta (si hay)
    const card = document.querySelector('.note-card[aria-expanded="true"]');
    if (!card) return;
    const desc = card.querySelector('.nota-desc');
    if (!desc) return;
    desc.style.maxHeight = 'none';
    desc.style.maxHeight = desc.scrollHeight + 'px';
    setSpan(card, isTitleTruncated(card));
  }

  function onClick(e) {
    if (e.target.closest('a, button, input, label, textarea, select')) return;
    const card = e.target.closest('.note-card');
    if (card) toggleCard(card);
  }

  function onKeydown(e) {
    if (e.key !== 'Enter' && e.key !== ' ') return;
    const card = e.target.closest && e.target.closest('.note-card');
    if (!card) return;
    e.preventDefault();
    toggleCard(card);
  }

  document.addEventListener('DOMContentLoaded', function () {
    document.addEventListener('click', onClick);
    document.addEventListener('keydown', onKeydown);
    window.addEventListener('resize', recalcOpenCards);

    // Estado inicial seguro: todo colapsado y span restaurado
    document.querySelectorAll('.note-card').forEach(card => {
      const desc = card.querySelector('.nota-desc');
      if (desc) desc.style.maxHeight = getCollapsedHeight(card) + 'px';
      card.setAttribute('aria-expanded', 'false');
      setSpan(card, false);
      const title = card.querySelector('.note-title');
      if (title) {
        title.classList.add('overflow-hidden', 'text-ellipsis', 'whitespace-nowrap');
        title.classList.remove('whitespace-normal');
      }
    });
  });
})();
