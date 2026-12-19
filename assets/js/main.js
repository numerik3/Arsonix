(() => {
  const form = document.getElementById('formulaire');
  if (!form) return;
  const $ = id => document.getElementById(id);
  const bouton = form.querySelector('.envoyer');

  // Groupes de prestations : compteur, et repli sur mobile
  const groupes = [...form.querySelectorAll('details')];
  const compter = () => groupes.forEach(g => {
    const n = g.querySelectorAll('input:checked').length;
    g.querySelector('.compte').textContent = n ? `${n} choisi${n > 1 ? 's' : ''}` : '';
  });
  if (matchMedia('(max-width: 700px)').matches) {
    groupes.forEach((g, i) => {
      const choisi = groupes.some(x => 'choisi' in x.dataset) ? 'choisi' in g.dataset : i === 0;
      g.open = choisi || !!g.querySelector('input:checked');
    });
  }

  // Champ libre « Autres prestations »
  const autres = $('case-autres');
  const basculer = () => {
    form.querySelector('.champ-autres').hidden = !autres.checked;
    $('autres').required = autres.checked;
  };
  form.addEventListener('change', () => { compter(); basculer(); });
  compter();
  basculer();

  // La date de fin ne peut pas précéder la date de début
  const premierJour = $('debut').min;
  $('debut').addEventListener('change', () => { $('fin').min = $('debut').value || premierJour; });

  const erreur = (nom, texte) => {
    const p = $(`${nom}-erreur`) || $('general-erreur');
    p.textContent = texte;
    const champ = $(nom);
    if (champ) texte ? champ.setAttribute('aria-invalid', 'true') : champ.removeAttribute('aria-invalid');
  };
  form.addEventListener('input', ev => { if (ev.target.id && $(`${ev.target.id}-erreur`)) erreur(ev.target.id, ''); });

  const tailleMax = Number(form.dataset.max);
  $('fichier').addEventListener('change', ev => {
    const f = ev.target.files[0];
    erreur('fichier', f && f.size > tailleMax * 1048576 ? `Le fichier dépasse ${tailleMax} Mo.` : '');
  });

  form.addEventListener('submit', async ev => {
    ev.preventDefault();
    const f = $('fichier').files[0];
    if (f && f.size > tailleMax * 1048576) return $('fichier').focus();
    form.querySelectorAll('.erreur').forEach(p => { p.textContent = ''; });
    const libelle = bouton.textContent;
    bouton.disabled = true;
    bouton.textContent = 'Envoi en cours…';
    try {
      const r = await fetch('contact.php', { method: 'POST', body: new FormData(form), headers: { Accept: 'application/json' } });
      const res = await r.json();
      if (res.ok) {
        form.remove();
        $('merci').hidden = false;
        $('merci').focus();
        return;
      }
      if (res.jeton) form.elements.jeton.value = res.jeton;
      const noms = Object.keys(res.erreurs);
      noms.forEach(n => erreur(n, res.erreurs[n]));
      const premier = noms.map($).find(Boolean);
      if (premier) premier.focus();
      else $('general-erreur').scrollIntoView({ block: 'center' });
    } catch {
      erreur('general', 'La connexion a échoué. Vérifiez votre réseau, puis réessayez.');
      $('general-erreur').scrollIntoView({ block: 'center' });
    }
    bouton.disabled = false;
    bouton.textContent = libelle;
  });
})();
