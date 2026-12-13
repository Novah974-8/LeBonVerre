<nav class="menu" aria-label="Navigation principale">
    <a class="marque" href="index.php">
        <img class="logo" src="img/logo.png" alt="" width="48" height="48">
        <span>Le Bon Verre</span>
    </a>
    <button type="button" class="menu-toggle" aria-controls="liens" aria-expanded="false" hidden>
        Menu
    </button>
    <div id="liens">
        <a href="index.php">Accueil</a>
        <a href="ajout_boisson.php">Ajouter une boisson</a>
        <a href="ajout_plat.php">Ajouter un plat</a>
        <a href="ajout_accord.php">Ajouter un accord</a>
        <a href="ajout_note_boisson.php">Noter une boisson</a>
        <a href="ajout_note_accord.php">Noter un accord</a>
    </div>
</nav>
<script>
(() => {
    const bouton = document.querySelector('.menu-toggle');
    const menu = bouton.closest('nav');
    const mobile = window.matchMedia('(max-width: 1050px)');
    const fermer = () => bouton.setAttribute('aria-expanded', 'false');
    bouton.hidden = false;
    bouton.addEventListener('click', () => {
        const ouvert = bouton.getAttribute('aria-expanded') === 'true';
        bouton.setAttribute('aria-expanded', String(!ouvert));
    });
    menu.addEventListener('keydown', event => {
        if (event.key === 'Escape' && mobile.matches) {
            fermer();
            bouton.focus();
        }
    });
    document.addEventListener('click', event => {
        if (!menu.contains(event.target)) fermer();
    });
    mobile.addEventListener('change', fermer);
})();
</script>
