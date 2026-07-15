document.addEventListener('DOMContentLoaded', function () {
    initToggleSidebar();
    initToggleNavPublique();
    initHorloge();
    initBoutonsPointage();
    initPollingDashboard();
    initToggleMotDePasse();
});

function csrfToken() {
    return document.querySelector('meta[name="csrf-token"]').getAttribute('content');
}

function initToggleSidebar() {
    var bouton = document.querySelector('.btn-icone-menu');
    var sidebar = document.querySelector('.sidebar');

    if (!bouton || !sidebar) return;

    bouton.addEventListener('click', function () {
        sidebar.classList.toggle('ouvert');
    });
}

function initToggleNavPublique() {
    var bouton = document.querySelector('.btn-menu-public');
    var nav = document.querySelector('.nav-publique');

    if (!bouton || !nav) return;

    bouton.addEventListener('click', function () {
        nav.classList.toggle('ouvert');
    });

    nav.querySelectorAll('a').forEach(function (lien) {
        lien.addEventListener('click', function () {
            nav.classList.remove('ouvert');
        });
    });
}

function initHorloge() {
    var horloge = document.querySelector('[data-horloge]');
    if (!horloge) return;

    function mettreAJour() {
        horloge.textContent = new Date().toLocaleTimeString('fr-FR');
    }

    mettreAJour();
    setInterval(mettreAJour, 1000);
}

function initBoutonsPointage() {
    var boutonArrivee = document.querySelector('[data-action="pointer-arrivee"]');
    var boutonDepart = document.querySelector('[data-action="pointer-depart"]');

    if (boutonArrivee) {
        boutonArrivee.addEventListener('click', function () {
            envoyerPointage('/pointage/arrivee', boutonArrivee);
        });
    }

    if (boutonDepart) {
        boutonDepart.addEventListener('click', function () {
            envoyerPointage('/pointage/depart', boutonDepart);
        });
    }
}

function envoyerPointage(url, bouton) {
    bouton.disabled = true;

    fetch(url, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': csrfToken(),
            'Accept': 'application/json',
        },
    })
        .then(function (reponse) {
            return reponse.json().then(function (data) {
                return { ok: reponse.ok, data: data };
            });
        })
        .then(function (resultat) {
            afficherMessagePointage(resultat.data.message, resultat.ok);
            if (resultat.ok) {
                setTimeout(function () {
                    window.location.reload();
                }, 700);
            } else {
                bouton.disabled = false;
            }
        })
        .catch(function () {
            afficherMessagePointage("Une erreur est survenue, veuillez réessayer.", false);
            bouton.disabled = false;
        });
}

function afficherMessagePointage(message, succes) {
    var zone = document.querySelector('[data-message-pointage]');
    if (!zone) return;

    zone.textContent = message;
    zone.className = succes ? 'alerte alerte-succes' : 'alerte alerte-danger';
    zone.style.display = 'flex';
}

function initToggleMotDePasse() {
    document.querySelectorAll('.btn-oeil').forEach(function (bouton) {
        bouton.addEventListener('click', function () {
            var champ = document.getElementById(bouton.dataset.cible);
            if (!champ) return;

            var icone = bouton.querySelector('i');
            var visible = champ.type === 'text';

            champ.type = visible ? 'password' : 'text';
            icone.classList.toggle('fa-eye', visible);
            icone.classList.toggle('fa-eye-slash', !visible);
        });
    });
}

function initPollingDashboard() {
    var zone = document.querySelector('[data-stats-dashboard]');
    if (!zone) return;

    function rafraichir() {
        fetch('/api/dashboard-stats', { headers: { 'Accept': 'application/json' } })
            .then(function (reponse) { return reponse.json(); })
            .then(function (stats) {
                setTexte('[data-stat="presents"]', stats.presents);
                setTexte('[data-stat="retards"]', stats.retards);
                setTexte('[data-stat="absents"]', stats.absents);
                setTexte('[data-stat="total"]', stats.total);
            })
            .catch(function () {});
    }

    function setTexte(selecteur, valeur) {
        var el = document.querySelector(selecteur);
        if (el) el.textContent = valeur;
    }

    setInterval(rafraichir, 20000);
}
