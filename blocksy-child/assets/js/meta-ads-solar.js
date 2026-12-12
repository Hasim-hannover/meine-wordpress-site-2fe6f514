/**
 * Meta-Ads-Betreuung für PV-Betriebe: kleine Ergänzungen ohne Pflichtteil.
 *
 * - Übergabeprotokoll: Zählzeile und Druckknopf erscheinen erst mit JS.
 *   Die Haken bleiben im Browser: kein Speicher, kein Netzwerkaufruf.
 * - Laufende Kapitelnummer: markiert den Abschnitt im Blick als aktiv.
 *
 * Ohne JavaScript bleiben alle Inhalte lesbar, die Checkboxen bedienbar und
 * der Browserdruck verfügbar.
 */
(() => {
  const protocol = document.querySelector('[data-mas-protokoll]');

  if (protocol) {
    const boxes = Array.from(protocol.querySelectorAll('input[type="checkbox"]'));
    const footer = protocol.querySelector('[data-mas-fuss]');
    const status = protocol.querySelector('[data-mas-stand]');
    const printButton = protocol.querySelector('[data-mas-drucken]');

    const update = () => {
      if (!status) return;
      const done = boxes.filter((box) => box.checked).length;
      status.textContent = done === boxes.length
        ? 'Alle ' + boxes.length + ' Punkte geklärt'
        : done + ' von ' + boxes.length + ' geklärt';
    };

    if (footer && boxes.length) {
      footer.hidden = false;
      update();
      protocol.addEventListener('change', update);
    }

    if (printButton && typeof window.print === 'function') {
      const reset = () => document.body.classList.remove('mas-druck');

      printButton.addEventListener('click', () => {
        document.body.classList.add('mas-druck');
        window.print();
      });

      window.addEventListener('afterprint', reset);
    } else if (printButton) {
      printButton.hidden = true;
    }
  }

  const sections = Array.from(document.querySelectorAll('.mas section[id]')).filter((section) => section.querySelector('.kapitel'));
  if (!sections.length || !('IntersectionObserver' in window)) return;

  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        sections.forEach((section) => section.classList.toggle('aktiv', section === entry.target));
      }
    });
  }, { rootMargin: '-35% 0px -55% 0px' });

  sections.forEach((section) => observer.observe(section));
})();
