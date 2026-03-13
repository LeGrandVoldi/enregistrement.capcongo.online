{{-- Version optimisée pour Blade/Laravel --}}

<style>
    /* Variables CSS pour réutilisation */
    :root {
        --primary-blue: #0693e3;
        --gradient-start: #3a7bd5;
        --gradient-end: #00d2ff;
        --text-shadow: 4px 4px 5px #154360;
        --card-bg: #fbfcfc;
        --profile-bg: #34495e;
        --btn-primary: #007bff;
        --btn-hover: #0056b3;
    }

    * {
        box-sizing: border-box;
    }

    /* Header optimisé */
    .header-section {
        background-color: var(--primary-blue);
        padding: 0;
    }

    .header-container {
        margin-bottom: 20px;
    }

    .header1 {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        border: 1px solid rgba(234, 236, 240, 0.27);
        border-radius: 5px;
        align-items: center;
        padding: 10px;
    }

    .HF {
        display: flex;
        flex-direction: column;
        gap: 2px;
    }

    .HF_ {
        display: flex;
        align-items: center;
        gap: 4px;
        font-size: 12px;
        color: white;
    }

    .HF_ svg {
        width: 1.3em;
        height: 1.3em;
        flex-shrink: 0;
    }

    .NI {
        text-align: center;
        font-weight: bold;
        font-size: 20px;
        font-family: Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;
        text-shadow: var(--text-shadow);
        color: white;
    }

    .search-container {
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 0 10px;
    }

    .search-input {
        width: 100%;
        max-width: 250px;
        padding: 8px 12px;
        border: 1px solid rgba(255, 255, 255, 0.3);
        border-radius: 4px;
        background: rgba(255, 255, 255, 0.9);
        font-size: 14px;
    }

    .search-input:focus {
        outline: none;
        border-color: white;
        background: white;
    }

    /* Conteneur des cartes optimisé */
    .cards-wrapper {
        background: linear-gradient(to right, var(--gradient-start), rgba(0, 210, 255, 0.13));
        height: 320px;
        overflow-x: auto;
        overflow-y: hidden;
        padding: 10px;
        white-space: nowrap;
        -webkit-overflow-scrolling: touch;
        scroll-behavior: smooth;
        contain: layout style paint;
    }

    .cards-wrapper::-webkit-scrollbar {
        height: 8px;
    }

    .cards-wrapper::-webkit-scrollbar-track {
        background: rgba(255, 255, 255, 0.1);
        border-radius: 4px;
    }

    .cards-wrapper::-webkit-scrollbar-thumb {
        background: rgba(46, 64, 83, 0.5);
        border-radius: 4px;
    }

    .cards-wrapper::-webkit-scrollbar-thumb:hover {
        background: rgba(46, 64, 83, 0.7);
    }

    /* Carte utilisateur optimisée */
    .user-card {
        display: inline-flex;
        flex-direction: column;
        width: 150px;
        height: 300px;
        margin-right: 10px;
        background-color: var(--card-bg);
        border-radius: 8px;
        vertical-align: top;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        will-change: transform;
    }

    .user-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
    }

    .card-photo {
        flex: 2;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 20px 10px 10px;
    }

    .profile-img {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background-color: var(--profile-bg);
        background-position: center;
        background-size: cover;
        background-repeat: no-repeat;
        object-fit: cover;
    }

    /* Lazy loading placeholder */
    .profile-img[data-src] {
        background-color: var(--profile-bg);
        background-image: none;
    }

    .card-info {
        flex: 1;
        padding: 5px 10px;
        display: flex;
        flex-direction: column;
        gap: 2px;
    }

    .info-text {
        width: 130px;
        overflow-x: auto;
        white-space: nowrap;
        padding: 2px;
        font-size: 14px;
        margin: 0;
        scrollbar-width: thin;
        scrollbar-color: rgba(46, 64, 83, 0.3) transparent;
    }

    .info-text::-webkit-scrollbar {
        height: 2px;
    }

    .info-text::-webkit-scrollbar-thumb {
        background-color: rgba(46, 64, 83, 0.3);
        border-radius: 1px;
    }

    .info-text.profession {
        font-size: 12px;
        font-style: italic;
        color: #666;
    }

    .info-text.pseudo {
        font-size: 12px;
        color: #333;
    }

    .card-action {
        flex: 0;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 10px;
    }

    .btn-voir-plus {
        padding: 8px 16px;
        background-color: var(--btn-primary);
        color: white;
        border: none;
        border-radius: 5px;
        font-size: 13px;
        text-decoration: none;
        display: inline-block;
        cursor: pointer;
        transition: background-color 0.2s ease;
        will-change: transform;
    }

    .btn-voir-plus:hover {
        background-color: var(--btn-hover);
    }

    /* Responsive */
    @media (max-width: 768px) {


        .NI {
            font-size: 18px;
        }

        .search-input {
            max-width: 100%;
        }
    }

    /* Message vide optimisé */
    .empty-state {
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100%;
        color: white;
        font-size: 16px;
        white-space: normal;
    }
</style>

<section class="header-section">
    <div class="header-container">
        {{-- Header avec stats --}}
        <div class="header1">
            <div class="HF">
                <div class="HF_">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                        <path fill="white" d="M9.5 11c1.93 0 3.5 1.57 3.5 3.5S11.43 18 9.5 18S6 16.43 6 14.5S7.57 11 9.5 11m0-2C6.46 9 4 11.46 4 14.5S6.46 20 9.5 20s5.5-2.46 5.5-5.5c0-1.16-.36-2.23-.97-3.12L18 7.42V10h2V4h-6v2h2.58l-3.97 3.97C11.73 9.36 10.66 9 9.5 9"/>
                    </svg>
                    <span>homme</span>
                    <span>{{ $homme }}%</span>
                </div>
                <div class="HF_">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                        <path fill="white" d="M11 21v-2H9v-2h2v-2.1q-1.975-.35-3.238-1.888T6.5 9.45q0-2.275 1.613-3.862T12 4t3.888 1.588T17.5 9.45q0 2.025-1.263 3.563T13 14.9V17h2v2h-2v2zm1-8q1.45 0 2.475-1.025T15.5 9.5t-1.025-2.475T12 6T9.525 7.025T8.5 9.5t1.025 2.475T12 13"/>
                    </svg>
                    <span>femme</span>
                    <span style="margin-left: 7px">{{ $femme }}%</span>
                </div>
                <div class="HF_">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" style="opacity: 0">
                        <path fill="white" d="M9.5 11c1.93 0 3.5 1.57 3.5 3.5S11.43 18 9.5 18S6 16.43 6 14.5S7.57 11 9.5 11m0-2C6.46 9 4 11.46 4 14.5S6.46 20 9.5 20s5.5-2.46 5.5-5.5c0-1.16-.36-2.23-.97-3.12L18 7.42V10h2V4h-6v2h2.58l-3.97 3.97C11.73 9.36 10.66 9 9.5 9"/>
                    </svg>
                    <span>inscrits : <strong>{{ $nbrArtFaux }}</strong></span>
                </div>
            </div>
            <div class="NI">Nouveaux inscrits</div>
            <div class="search-container">
                <input type="text" class="search-input" placeholder="recherche" id="search-input">
            </div>
        </div>

        {{-- Conteneur des cartes --}}
        <div class="cards-wrapper" id="cards-container">
            @forelse ($users as $user)
                <div class="user-card">
                    <div class="card-photo">
                        <div class="profile-img" data-src="{{ asset($user['imgPovide']) }}"></div>
                    </div>
                    <div class="card-info">
                        <p class="info-text">{{ $user['prenom'] }} {{ $user['nom'] }}</p>
                        <p class="info-text pseudo"> {{ $user['pseudo'] }}</p>
                        <p class="info-text profession">{{  Crypt::decrypt($user['metier']) }}</p>

                    </div>
                    <div class="card-action">
                        @if($user['voirPlus'] === 'https://enregistrement.capcongo.online/')
                            <button class="btn-voir-plus popup-btn"
                                data-img="{{ asset($user['imgPovide']) }}"
                                data-nom="{{ $user['nom'] }}"
                                data-prenom="{{ $user['prenom'] }}"
                                data-pseudo="{{ $user['pseudo'] }}"
                                data-profession="{{ htmlspecialchars(Crypt::decrypt($user['metier']), ENT_QUOTES) }}">
                                voir plus
                            </button>
                        @else
                            <a href="{{ $user['voirPlus'] }}" class="btn-voir-plus" target="_blank" rel="noopener noreferrer">voir plus</a>
                        @endif
                    </div>
                </div>
            @empty
                <div class="empty-state">
                    <p>Aucun nouvel inscrit pour le moment</p>
                </div>
            @endforelse
        </div>

    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Optimisation: Lazy loading des images avec Intersection Observer
        const lazyLoadImages = () => {
            const images = document.querySelectorAll('.profile-img[data-src]');

            if ('IntersectionObserver' in window) {
                const imageObserver = new IntersectionObserver((entries, observer) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            const img = entry.target;
                            img.style.backgroundImage = `url('${img.dataset.src}')`;
                            img.removeAttribute('data-src');
                            observer.unobserve(img);
                        }
                    });
                }, {
                    rootMargin: '50px'
                });

                images.forEach(img => imageObserver.observe(img));
            } else {
                // Fallback pour les navigateurs plus anciens
                images.forEach(img => {
                    img.style.backgroundImage = `url('${img.dataset.src}')`;
                    img.removeAttribute('data-src');
                });
            }
        };

        // Fonction de debounce pour optimiser la recherche
        const debounce = (func, wait) => {
            let timeout;
            return function executedFunction(...args) {
                const later = () => {
                    clearTimeout(timeout);
                    func(...args);
                };
                clearTimeout(timeout);
                timeout = setTimeout(later, wait);
            };
        };

        // Fonction de recherche optimisée
        const filterUsers = (searchTerm) => {
            const cards = document.querySelectorAll('.user-card');
            const term = searchTerm.toLowerCase();

            cards.forEach(card => {
                const text = card.textContent.toLowerCase();
                card.style.display = text.includes(term) ? 'inline-flex' : 'none';
            });
        };

        // Initialiser le lazy loading
        lazyLoadImages();

        // Ajouter la recherche avec debounce (300ms)
        const searchInput = document.getElementById('search-input');
        if (searchInput) {
            searchInput.addEventListener('input', debounce((e) => {
                filterUsers(e.target.value);
            }, 300));
        }
    });
</script>



{{-- Popup Voir Plus --}}
<div class="popup-overlay" id="popup-overlay">
    <div class="popup-content">
        <button class="popup-close" id="popup-close">&times;</button>
        <img src="" alt="Profil" id="popup-img">
        <h3 id="popup-nom-prenom"></h3>
        <p id="popup-pseudo"></p>
        <div id="popup-professions"></div> <!-- on change <p> en <div> pour mieux styliser plusieurs métiers -->
    </div>
</div>

{{-- CSS Popup Voir Plus --}}
<style>
    .popup-overlay {
    display: none;
    position: fixed;
    top: 0; left: 0; right: 0; bottom: 0;
    background: rgba(0,0,0,0.7);
    justify-content: center;
    align-items: center;
    z-index: 1000;
}

.popup-content {
    background: #fff;
    padding: 25px;
    border-radius: 12px;
    text-align: center;
    max-width: 400px;
    width: 90%;
    position: relative;
    box-shadow: 0 0 20px rgba(0,0,0,0.3);
}

.popup-close {
    position: absolute;
    top: 10px;
    right: 15px;
    font-size: 25px;
    background: none;
    border: none;
    cursor: pointer;
}

#popup-img {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    object-fit: cover;
    margin-bottom: 15px;
}

#popup-nom-prenom {
    margin: 10px 0 5px;
    font-size: 20px;
    font-weight: bold;
}

#popup-pseudo {
    margin-bottom: 15px;
    font-style: italic;
    color: #555;
}

.profession-badge {
    display: inline-block;
    background: #f0f0f0;
    color: #333;
    padding: 6px 12px;
    border-radius: 20px;
    margin: 4px 3px;
    font-size: 14px;
}
</style>

{{-- JS Popup Voir Plus --}}
<script>
    const popupOverlay = document.getElementById('popup-overlay');
const popupImg = document.getElementById('popup-img');
const popupNomPrenom = document.getElementById('popup-nom-prenom');
const popupPseudo = document.getElementById('popup-pseudo');
const popupProfessions = document.getElementById('popup-professions');
const popupClose = document.getElementById('popup-close');

document.querySelectorAll('.popup-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        popupImg.src = btn.dataset.img;
        popupNomPrenom.textContent = btn.dataset.prenom + " " + btn.dataset.nom;
        popupPseudo.textContent = "Nom d'Artiste : " + btn.dataset.pseudo;

        // Gestion des métiers séparés par ||
        popupProfessions.innerHTML = ""; // réinitialiser
        const metiers = btn.dataset.profession.split("||").map(m => m.trim());
        metiers.forEach(metier => {
            const span = document.createElement('span');
            span.className = 'profession-badge';
            span.textContent = metier;
            popupProfessions.appendChild(span);
        });

        popupOverlay.style.display = 'flex';
    });
});

// Fermer le popup
popupClose.addEventListener('click', () => {
    popupOverlay.style.display = 'none';
});

popupOverlay.addEventListener('click', (e) => {
    if(e.target === popupOverlay) popupOverlay.style.display = 'none';
});
</script>



