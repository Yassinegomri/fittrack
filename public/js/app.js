(function () {
    'use strict';

    function initialiserMenu() {
        var bouton = document.querySelector('[data-menu-bouton]');
        var menu = document.querySelector('[data-menu]');

        if (!bouton || !menu) {
            return;
        }

        bouton.addEventListener('click', function () {
            var ouvert = menu.classList.toggle('navigation--ouvert');
            bouton.setAttribute('aria-expanded', ouvert ? 'true' : 'false');
        });
    }

    function dessinerGraphique(canvas, progression) {
        var libelles = [];
        var valeurs = [];

        try {
            libelles = JSON.parse(canvas.dataset.libelles || '[]');
            valeurs = JSON.parse(canvas.dataset.valeurs || '[]').map(Number);
        } catch (erreur) {
            return;
        }

        var contexte = canvas.getContext('2d');
        var ratio = window.devicePixelRatio || 1;
        var largeur = canvas.clientWidth || 600;
        var hauteur = canvas.clientHeight || 220;

        canvas.width = Math.round(largeur * ratio);
        canvas.height = Math.round(hauteur * ratio);
        contexte.setTransform(ratio, 0, 0, ratio, 0, 0);
        contexte.clearRect(0, 0, largeur, hauteur);

        if (!valeurs.length) {
            contexte.fillStyle = '#5a6b76';
            contexte.font = '13px "Segoe UI", Arial, sans-serif';
            contexte.textAlign = 'center';
            contexte.fillText('Aucune donnée à afficher', largeur / 2, hauteur / 2);
            return;
        }

        var margeGauche = 10;
        var margeDroite = 10;
        var margeHaute = 22;
        var margeBasse = 28;
        var zoneLargeur = largeur - margeGauche - margeDroite;
        var zoneHauteur = hauteur - margeHaute - margeBasse;
        var maximum = Math.max.apply(null, valeurs.concat([1]));
        var pas = Math.ceil(maximum / 4) || 1;
        maximum = pas * 4;

        // Grille horizontale
        contexte.strokeStyle = '#e6eeeb';
        contexte.lineWidth = 1;
        contexte.fillStyle = '#8a9aa3';
        contexte.font = '11px "Segoe UI", Arial, sans-serif';
        contexte.textAlign = 'right';

        for (var ligne = 0; ligne <= 4; ligne += 1) {
            var y = margeHaute + zoneHauteur - (zoneHauteur / 4) * ligne;
            contexte.beginPath();
            contexte.moveTo(margeGauche, y);
            contexte.lineTo(largeur - margeDroite, y);
            contexte.stroke();

            if (ligne > 0) {
                contexte.fillText(String(pas * ligne), largeur - margeDroite, y - 4);
            }
        }

        var nombre = valeurs.length;
        var largeurBande = zoneLargeur / nombre;
        var largeurBarre = Math.min(46, Math.max(10, largeurBande * 0.55));
        var espacementEtiquettes = Math.ceil(nombre / Math.max(1, Math.floor(zoneLargeur / 52)));

        valeurs.forEach(function (valeur, index) {
            var hauteurBarre = (valeur / maximum) * zoneHauteur * progression;
            var x = margeGauche + largeurBande * index + (largeurBande - largeurBarre) / 2;
            var y = margeHaute + zoneHauteur - hauteurBarre;

            var degrade = contexte.createLinearGradient(0, y, 0, margeHaute + zoneHauteur);
            degrade.addColorStop(0, '#14b8a6');
            degrade.addColorStop(1, '#0f766e');

            contexte.fillStyle = degrade;
            contexte.beginPath();

            if (typeof contexte.roundRect === 'function') {
                contexte.roundRect(x, y, largeurBarre, hauteurBarre, [5, 5, 0, 0]);
            } else {
                contexte.rect(x, y, largeurBarre, hauteurBarre);
            }

            contexte.fill();

            if (valeur > 0 && progression > 0.85) {
                contexte.fillStyle = '#115e59';
                contexte.font = '11px "Segoe UI", Arial, sans-serif';
                contexte.textAlign = 'center';
                contexte.fillText(String(valeur), x + largeurBarre / 2, y - 5);
            }

            if (index % espacementEtiquettes === 0) {
                contexte.fillStyle = '#5a6b76';
                contexte.font = '11px "Segoe UI", Arial, sans-serif';
                contexte.textAlign = 'center';
                contexte.fillText(
                    libelles[index] !== undefined ? String(libelles[index]) : '',
                    x + largeurBarre / 2,
                    hauteur - 8
                );
            }
        });
    }

    function animerGraphique(canvas) {
        var debut = null;

        function etape(horodatage) {
            if (debut === null) {
                debut = horodatage;
            }

            var ecoule = Math.min(1, (horodatage - debut) / 500);
            dessinerGraphique(canvas, 0.25 + 0.75 * ecoule);

            if (ecoule < 1) {
                window.requestAnimationFrame(etape);
            }
        }

        window.requestAnimationFrame(etape);
    }

    function initialiserGraphiques() {
        var graphiques = document.querySelectorAll('canvas[data-graphique]');

        graphiques.forEach(function (canvas) {
            animerGraphique(canvas);

            if ('ResizeObserver' in window) {
                var redessiner = function () {
                    dessinerGraphique(canvas, 1);
                };

                var observateur = new ResizeObserver(function () {
                    window.clearTimeout(canvas._minuteurRedessin);
                    canvas._minuteurRedessin = window.setTimeout(redessiner, 120);
                });

                observateur.observe(canvas.parentElement);
            }
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        initialiserMenu();
        initialiserGraphiques();
    });
})();
