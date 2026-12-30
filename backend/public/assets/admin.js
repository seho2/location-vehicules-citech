/* =========================================================
   CITECH Location - Administration : interactions et animations
   ========================================================= */
(function () {
    'use strict';

    var body = document.body;
    var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* ---------- Sidebar (reduction sur bureau, tiroir sur mobile) ---------- */
    var btnSidebar = document.getElementById('btn-sidebar');
    var overlay = document.getElementById('sidebar-overlay');

    function fermerTiroir() {
        body.classList.remove('sidebar-open');
    }

    if (btnSidebar) {
        btnSidebar.addEventListener('click', function () {
            if (window.innerWidth < 1024) {
                body.classList.toggle('sidebar-open');
            } else {
                body.classList.toggle('sidebar-collapsed');
                try {
                    localStorage.setItem('citech-sidebar', body.classList.contains('sidebar-collapsed') ? '1' : '0');
                } catch (e) { /* stockage indisponible */ }
            }
        });
    }
    if (overlay) {
        overlay.addEventListener('click', fermerTiroir);
    }
    try {
        if (window.innerWidth >= 1024 && localStorage.getItem('citech-sidebar') === '1') {
            body.classList.add('sidebar-collapsed');
        }
    } catch (e) { /* stockage indisponible */ }

    /* ---------- Menu utilisateur ---------- */
    var userMenu = document.getElementById('user-menu');
    var userBtn = document.getElementById('user-menu-btn');
    if (userBtn && userMenu) {
        userBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            userMenu.classList.toggle('open');
        });
        document.addEventListener('click', function (e) {
            if (!userMenu.contains(e.target)) {
                userMenu.classList.remove('open');
            }
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                userMenu.classList.remove('open');
                fermerTiroir();
            }
        });
    }

    /* ---------- Horloge en direct ---------- */
    var clock = document.getElementById('clock');
    function majHorloge() {
        if (!clock) { return; }
        var d = new Date();
        var date = d.toLocaleDateString('fr-FR', { weekday: 'long', day: 'numeric', month: 'long' });
        var heure = d.toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
        clock.innerHTML = '<i class="fa-regular fa-clock"></i>' + date + ' · ' + heure;
    }
    if (clock) {
        majHorloge();
        setInterval(majHorloge, 1000);
    }

    /* ---------- Effet d'onde au clic sur les boutons et liens du menu ---------- */
    if (!reduceMotion) {
        document.addEventListener('click', function (e) {
            var cible = e.target.closest('.btn, .sidebar-link, .btn-login, .icon-btn');
            if (!cible) { return; }
            var rect = cible.getBoundingClientRect();
            var taille = Math.max(rect.width, rect.height);
            var onde = document.createElement('span');
            onde.className = 'ripple';
            onde.style.width = taille + 'px';
            onde.style.height = taille + 'px';
            onde.style.left = (e.clientX - rect.left - taille / 2) + 'px';
            onde.style.top = (e.clientY - rect.top - taille / 2) + 'px';
            cible.appendChild(onde);
            setTimeout(function () { onde.remove(); }, 650);
        });
    }

    /* ---------- Apparition progressive des blocs (.reveal) ---------- */
    var reveals = document.querySelectorAll('.reveal');
    if ('IntersectionObserver' in window && !reduceMotion) {
        var obsReveal = new IntersectionObserver(function (entrees) {
            entrees.forEach(function (entree) {
                if (entree.isIntersecting) {
                    entree.target.classList.add('is-visible');
                    obsReveal.unobserve(entree.target);
                }
            });
        }, { threshold: 0.1 });
        reveals.forEach(function (el, i) {
            el.style.transitionDelay = (el.dataset.delay || (i * 70)) + 'ms';
            obsReveal.observe(el);
        });
    } else {
        reveals.forEach(function (el) { el.classList.add('is-visible'); });
    }
    // Filet de securite : si l'observateur ne se declenche pas, tout s'affiche quand meme.
    setTimeout(function () {
        reveals.forEach(function (el) { el.classList.add('is-visible'); });
    }, 1800);

    /* ---------- Compteurs animes ([data-counter]) ---------- */
    function formater(valeur, decimales) {
        try {
            return valeur.toLocaleString('fr-FR', { minimumFractionDigits: decimales, maximumFractionDigits: decimales });
        } catch (e) {
            return String(Math.round(valeur));
        }
    }
    function animerCompteur(el) {
        if (el.dataset.done === '1') { return; }
        el.dataset.done = '1';
        var cible = parseFloat(el.dataset.counter) || 0;
        var decimales = parseInt(el.dataset.decimals || '0', 10);
        if (reduceMotion) {
            el.textContent = formater(cible, decimales);
            return;
        }
        var duree = 1300;
        var debut = performance.now();
        function etape(maintenant) {
            var p = Math.min((maintenant - debut) / duree, 1);
            var doux = 1 - Math.pow(1 - p, 3);
            el.textContent = formater(Math.round(cible * doux), decimales);
            if (p < 1) { requestAnimationFrame(etape); }
            else { el.textContent = formater(cible, decimales); }
        }
        requestAnimationFrame(etape);
    }
    var compteurs = document.querySelectorAll('[data-counter]');
    if ('IntersectionObserver' in window) {
        var obsCompteur = new IntersectionObserver(function (entrees) {
            entrees.forEach(function (entree) {
                if (entree.isIntersecting) {
                    animerCompteur(entree.target);
                    obsCompteur.unobserve(entree.target);
                }
            });
        }, { threshold: 0.4 });
        compteurs.forEach(function (el) { obsCompteur.observe(el); });
    } else {
        compteurs.forEach(animerCompteur);
    }
    // Filet de securite : les compteurs s'animent meme si l'observateur ne repond pas.
    setTimeout(function () {
        compteurs.forEach(animerCompteur);
    }, 1800);

    /* ---------- Barres de progression ([data-progress] = pourcentage) ---------- */
    var barres = document.querySelectorAll('[data-progress]');
    barres.forEach(function (barre) {
        var valeur = Math.max(0, Math.min(100, parseFloat(barre.dataset.progress) || 0));
        setTimeout(function () { barre.style.width = valeur + '%'; }, 250);
    });

    /* ---------- Toasts : fermeture auto apres 6 secondes ---------- */
    document.querySelectorAll('.toast').forEach(function (toast) {
        var fermer = function () {
            if (toast.classList.contains('hide')) { return; }
            toast.classList.add('hide');
            setTimeout(function () { toast.remove(); }, 340);
        };
        var minuterie = setTimeout(fermer, 6000);
        var bouton = toast.querySelector('.toast-close');
        if (bouton) {
            bouton.addEventListener('click', function () {
                clearTimeout(minuterie);
                fermer();
            });
        }
    });
})();
