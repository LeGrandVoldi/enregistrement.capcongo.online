{{-- Version avec scroll infini horizontal --}}
<style>
    .recover-btn,
    .forgot-phone-btn {
        margin-top: 12px;
        width: 100%;
        padding: 10px 12px;
        color: #fff;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
        transition: 0.2s ease;
    }

    .recover-btn {
        background: #28a745;
    }

    .recover-btn:hover {
        background: #218838;
    }

    .forgot-phone-btn {
        background: #6c757d;
        margin-top: 10px;
    }

    .forgot-phone-btn:hover {
        background: #5a6268;
    }

    .recover-form {
        display: flex;
        flex-direction: column;
        gap: 12px;
        margin-top: 16px;
    }

    .recover-form input {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #ddd;
        border-radius: 8px;
        outline: none;
        font-size: 14px;
    }

    .recover-form input:focus {
        border-color: #0693e3;
    }

    .phone-prefix {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .phone-prefix span {
        padding: 10px 12px;
        background: #f0f0f0;
        border-radius: 8px;
        font-weight: 600;
        white-space: nowrap;
    }

    .phone-prefix input {
        flex: 1;
    }

    .recover-small {
        font-size: 12px;
        color: #666;
        margin-top: 4px;
    }

    .recover-result {
        margin-top: 16px;
        padding: 12px;
        border-radius: 10px;
        background: #f8f9fa;
        word-break: break-word;
        display: none;
    }

    .recover-result strong {
        display: block;
        margin-top: 8px;
        font-size: 18px;
    }

    .copy-btn {
        margin-top: 10px;
        padding: 8px 12px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        background: #007bff;
        color: white;
        font-weight: 600;
    }

    .copy-btn:hover {
        background: #0056b3;
    }

    .hint-box {
        margin-top: 16px;
        padding: 12px;
        border-radius: 10px;
        background: #f8f9fa;
        display: none;
    }

    .hint-box strong {
        display: block;
        margin-top: 8px;
        font-size: 18px;
    }
</style>
<style>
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

    * { box-sizing: border-box; }

    .header-section {
        background-color: var(--primary-blue);
        padding: 0;
    }

    .header-container { margin-bottom: 20px; }

    .header1 {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        border: 1px solid rgba(234, 236, 240, 0.27);
        border-radius: 5px;
        align-items: center;
        padding: 10px;
    }

    .HF { display: flex; flex-direction: column; gap: 2px; }

    .HF_ {
        display: flex;
        align-items: center;
        gap: 4px;
        font-size: 12px;
        color: white;
    }

    .HF_ svg { width: 1.3em; height: 1.3em; flex-shrink: 0; }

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

    /* Conteneur des cartes */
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
        position: relative;
    }

    .cards-wrapper::-webkit-scrollbar { height: 8px; }
    .cards-wrapper::-webkit-scrollbar-track { background: rgba(255,255,255,0.1); border-radius: 4px; }
    .cards-wrapper::-webkit-scrollbar-thumb { background: rgba(46,64,83,0.5); border-radius: 4px; }
    .cards-wrapper::-webkit-scrollbar-thumb:hover { background: rgba(46,64,83,0.7); }

    /* Carte utilisateur */
    .user-card {
        display: inline-flex;
        flex-direction: column;
        width: 150px;
        height: 300px;
        margin-right: 10px;
        background-color: var(--card-bg);
        border-radius: 8px;
        vertical-align: top;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        transition: transform 0.2s ease, box-shadow 0.2s ease, opacity 0.35s ease;
        will-change: transform;
    }

    /* Animation d'apparition des nouvelles cartes */
    .user-card.card-entering {
        opacity: 0;
        transform: translateY(12px) scale(0.97);
    }

    .user-card.card-visible {
        opacity: 1;
        transform: translateY(0) scale(1);
    }

    .user-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.15);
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
        scrollbar-color: rgba(46,64,83,0.3) transparent;
    }

    .info-text::-webkit-scrollbar { height: 2px; }
    .info-text::-webkit-scrollbar-thumb { background-color: rgba(46,64,83,0.3); border-radius: 1px; }
    .info-text.profession { font-size: 12px; font-style: italic; color: #666; }
    .info-text.pseudo { font-size: 12px; color: #333; }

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

    .btn-voir-plus:hover { background-color: var(--btn-hover); }

    /* Indicateur de chargement horizontal */
    .scroll-loader {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 80px;
        height: 300px;
        vertical-align: top;
        flex-shrink: 0;
    }

    .scroll-loader.hidden { display: none; }

    .loader-dots {
        display: flex;
        gap: 6px;
        align-items: center;
    }

    .loader-dots span {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: rgba(255,255,255,0.9);
        animation: dotBounce 1.2s infinite ease-in-out;
    }

    .loader-dots span:nth-child(1) { animation-delay: 0s; }
    .loader-dots span:nth-child(2) { animation-delay: 0.2s; }
    .loader-dots span:nth-child(3) { animation-delay: 0.4s; }

    @keyframes dotBounce {
        0%, 80%, 100% { transform: scale(0.6); opacity: 0.5; }
        40%            { transform: scale(1);   opacity: 1; }
    }

    /* Fin de liste */
    .end-of-list {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 100px;
        height: 300px;
        vertical-align: top;
        flex-shrink: 0;
    }

    .end-of-list.hidden { display: none; }

    .end-badge {
        writing-mode: vertical-rl;
        text-orientation: mixed;
        color: rgba(255,255,255,0.6);
        font-size: 11px;
        letter-spacing: 1px;
    }

    /* CTA social dans le popup */
    .popup-cta { margin-top: 18px; display: flex; justify-content: center; }

    .social-cta {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 12px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        border: none;
        cursor: pointer;
        background: #eee;
    }

    .social-cta svg { width: 18px; height: 18px; flex-shrink: 0; }

    /* Responsive */
    @media (max-width: 768px) {
        .NI { font-size: 18px; }
        .search-input { max-width: 100%; }
    }

    /* Message vide */
    .empty-state {
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100%;
        color: white;
        font-size: 16px;
        white-space: normal;
    }

    /* Popup */
    .popup-overlay {
        display: none;
        position: fixed;
        top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(0,0,0,0.7);
        justify-content: center;
        align-items: center;
        z-index: 1000000;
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
        top: 10px; right: 15px;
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

    #popup-nom-prenom { margin: 10px 0 5px; font-size: 20px; font-weight: bold; }
    #popup-pseudo { margin-bottom: 15px; font-style: italic; color: #555; }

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
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" style="opacity:0">
                        <path fill="white" d="M9.5 11c1.93 0 3.5 1.57 3.5 3.5S11.43 18 9.5 18S6 16.43 6 14.5S7.57 11 9.5 11"/>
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
        <div class="cards-wrapper" id="cards-container"
             data-offset="10"
             data-has-more="true"
             data-url="{{ route('users.loadMore') }}">

            @forelse ($users as $user)
                @php
                    $capUrl   = 'https://enregistrement.capcongo.online/';
                    $isSocial = \Illuminate\Support\Str::contains($user['voirPlus'], [
                        'facebook.com','instagram.com','tiktok.com',
                        'x.com','twitter.com','linkedin.com',
                        'youtube.com','youtu.be',
                    ]);
                    $network = '';
                    if ($isSocial) {
                        if (\Illuminate\Support\Str::contains($user['voirPlus'], 'facebook.com'))              $network = 'facebook';
                        elseif (\Illuminate\Support\Str::contains($user['voirPlus'], 'instagram.com'))         $network = 'instagram';
                        elseif (\Illuminate\Support\Str::contains($user['voirPlus'], 'tiktok.com'))            $network = 'tiktok';
                        elseif (\Illuminate\Support\Str::contains($user['voirPlus'], ['x.com','twitter.com'])) $network = 'x';
                        elseif (\Illuminate\Support\Str::contains($user['voirPlus'], 'linkedin.com'))          $network = 'linkedin';
                        elseif (\Illuminate\Support\Str::contains($user['voirPlus'], ['youtube.com','youtu.be'])) $network = 'youtube';
                        else $network = 'social';
                    }
                    $showCta = $isSocial;
                @endphp

                <div class="user-card card-visible">
                    <div class="card-photo">
                        <div class="profile-img" data-src="{{ asset($user['imgPovide']) }}"></div>
                    </div>
                    <div class="card-info">
                        <p class="info-text">{{ $user['prenom'] }} {{ $user['nom'] }}</p>
                        <p class="info-text pseudo">{{ $user['pseudo'] }}</p>
                        <p class="info-text profession">{{ Crypt::decrypt($user['metier']) }}</p>
                    </div>
                    <div class="card-action">
                        <button class="btn-voir-plus popup-btn"
                            data-img="{{ asset($user['imgPovide']) }}"
                            data-nom="{{ $user['nom'] }}"
                            data-prenom="{{ $user['prenom'] }}"
                            data-pseudo="{{ $user['pseudo'] }}"
                            data-profession="{{ htmlspecialchars(Crypt::decrypt($user['metier']), ENT_QUOTES) }}"
                            data-show-cta="{{ $showCta ? 'true' : 'false' }}"
                            @if($showCta)
                                data-url="{{ $user['voirPlus'] }}"
                                data-network="{{ $network }}"
                            @endif>
                            voir plus
                        </button>
                    </div>
                </div>
            @empty
                <div class="empty-state">
                    <p>Aucun nouvel inscrit pour le moment</p>
                </div>
            @endforelse

            {{-- Loader animé (affiché pendant le chargement) --}}
            <div class="scroll-loader hidden" id="scroll-loader">
                <div class="loader-dots">
                    <span></span><span></span><span></span>
                </div>
            </div>

            {{-- Indicateur fin de liste --}}
            <div class="end-of-list hidden" id="end-of-list">
                <span class="end-badge">fin de la liste</span>
            </div>

        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {

    /* ─────────────────────────────────────────────
       Utilitaires
    ───────────────────────────────────────────── */
    function debounce(fn, wait) {
        let t;
        return function (...args) {
            clearTimeout(t);
            t = setTimeout(() => fn.apply(this, args), wait);
        };
    }

    function escHtml(str) {
        return String(str || '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function getNetworkIcon(network) {
        const icons = {
            facebook:  '<svg viewBox="0 0 24 24"><path d="M22 12a10 10 0 10-11.5 9.9v-7h-2.6v-2.9h2.6V9.1c0-2.6 1.5-4 3.8-4 1.1 0 2.2.2 2.2.2v2.4h-1.2c-1.2 0-1.6.8-1.6 1.6v1.8h2.8l-.4 2.9h-2.4V22A10 10 0 0022 12z"/></svg>',
            instagram: '<svg viewBox="0 0 24 24"><path d="M7 2h10a5 5 0 015 5v10a5 5 0 01-5 5H7a5 5 0 01-5-5V7a5 5 0 015-5zm5 6.2A4.8 4.8 0 1016.8 13 4.8 4.8 0 0012 8.2zm6.4-2.6a1.12 1.12 0 11-1.12-1.12A1.12 1.12 0 0118.4 5.6z"/></svg>',
            tiktok:    '<svg viewBox="0 0 24 24"><path d="M9 3v8.5A4.5 4.5 0 009 16.5 4.5 4.5 0 0013.5 21 4.5 4.5 0 0018 16.5V9h2V6h-2V3H9z"/></svg>',
            x:         '<svg viewBox="0 0 24 24"><path d="M21 6.4l-1.4-1.4L13 11.6 7.4 6 6 7.4 11.6 13 6 18.6 7.4 20 13 14.4 18.6 20 20 18.6 14.4 13z"/></svg>',
            linkedin:  '<svg viewBox="0 0 24 24"><path d="M4.98 3.5a2.5 2.5 0 11.02 0zM3 8.98h4v12H3zM9 8.98h3.8v1.6h.1c.5-.9 1.6-1.8 3.4-1.8 3.6 0 4.3 2.4 4.3 5.6v6.6h-4v-5.8c0-1.4 0-3.2-2-3.2-2 0-2.2 1.5-2.2 3.1v5.9H9z"/></svg>',
            youtube:   '<svg viewBox="0 0 24 24"><path d="M23 7s-.2-1.6-.8-2.3c-.8-1-1.7-1-2.1-1.1C16.6 3 12 3 12 3s-4.6 0-7.1.6c-.4.1-1.3.1-2.1 1.1C2.2 5.4 2 7 2 7S1.9 9.1 1.9 11.2V12.8C1.9 14.9 2 17 2 17s.2 1.6.8 2.3c.8 1 1.9 1 2.4 1.1C7.4 21 12 21 12 21s4.6 0 7.1-.6c.4-.1 1.3-.1 2.1-1.1.6-.7.8-2.3.8-2.3s.1-2.1.1-4.2V11.2C23.1 9.1 23 7 23 7zM9.5 15.5V8.5L16 12l-6.5 3.5z"/></svg>',
        };
        return icons[network] || '';
    }

    /* ─────────────────────────────────────────────
       Références DOM
    ───────────────────────────────────────────── */
    const cardsContainer = document.getElementById('cards-container');
    let loader           = document.getElementById('scroll-loader');
    let endOfList        = document.getElementById('end-of-list');
    const searchInput    = document.getElementById('search-input');
    const loadMoreUrl    = cardsContainer ? cardsContainer.dataset.url : '';
    const searchUrl      = "{{ route('users.search') }}";

    if (!cardsContainer) return;

    const originalCardsHTML = cardsContainer.innerHTML;
    const initialOffset     = parseInt(cardsContainer.dataset.offset, 10) || 10;
    const initialHasMore    = cardsContainer.dataset.hasMore !== 'false';

    let offset     = initialOffset;
    let hasMore    = initialHasMore;
    let isLoading  = false;
    let searchMode = false;

    /* ─────────────────────────────────────────────
       Lazy loading des images
    ───────────────────────────────────────────── */
    function observeImages(container) {
        const images = container.querySelectorAll('.profile-img[data-src]');

        if ('IntersectionObserver' in window) {
            const io = new IntersectionObserver((entries, obs) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const el = entry.target;
                        el.style.backgroundImage = `url('${el.dataset.src}')`;
                        el.removeAttribute('data-src');
                        obs.unobserve(el);
                    }
                });
            }, { root: cardsContainer, rootMargin: '100px' });

            images.forEach(img => io.observe(img));
        } else {
            images.forEach(img => {
                img.style.backgroundImage = `url('${img.dataset.src}')`;
                img.removeAttribute('data-src');
            });
        }
    }

    /* ─────────────────────────────────────────────
       Construction d'une carte
    ───────────────────────────────────────────── */
    function buildCard(user) {
        const img         = escHtml(user.imgUrl || '');
        const nom         = escHtml(user.nom || '');
        const prenom      = escHtml(user.prenom || '');
        const pseudo      = escHtml(user.pseudo || '');
        const profession  = escHtml(user.metierDecrypted || '');
        const showCta     = user.showCta ? 'true' : 'false';
        const ctaAttrs    = user.showCta
            ? ` data-url="${escHtml(user.voirPlus || '')}" data-network="${escHtml(user.network || '')}"`
            : '';

        return `
            <div class="user-card card-entering">
                <div class="card-photo">
                    <div class="profile-img" data-src="${img}"></div>
                </div>
                <div class="card-info">
                    <p class="info-text">${prenom} ${nom}</p>
                    <p class="info-text pseudo">${pseudo}</p>
                    <p class="info-text profession">${profession}</p>
                </div>
                <div class="card-action">
                    <button class="btn-voir-plus popup-btn"
                        data-img="${img}"
                        data-nom="${nom}"
                        data-prenom="${prenom}"
                        data-pseudo="${pseudo}"
                        data-profession="${profession}"
                        data-show-cta="${showCta}"${ctaAttrs}>
                        voir plus
                    </button>
                </div>
            </div>`;
    }

    /* ─────────────────────────────────────────────
       Popup
    ───────────────────────────────────────────── */
    const popupOverlay      = document.getElementById('popup-overlay');
    const popupImg          = document.getElementById('popup-img');
    const popupNomPrenom    = document.getElementById('popup-nom-prenom');
    const popupPseudo       = document.getElementById('popup-pseudo');
    const popupProfessions  = document.getElementById('popup-professions');
    const popupClose        = document.getElementById('popup-close');
    const popupCtaContainer = document.getElementById('popup-cta');

    const recoverOverlay     = document.getElementById('recover-overlay');
    const recoverClose       = document.getElementById('recover-close');
    const openRecoverPopup   = document.getElementById('open-recover-popup');
    const recoverForm        = document.getElementById('recover-form');
    const recoverResult      = document.getElementById('recover-result');
    const recoverPhone       = document.getElementById('recover-phone');
    const recoverUrl         = "{{ route('users.recoverIdentifier') }}";

    const openForgotPhonePopup = document.getElementById('open-forgot-phone-popup');
    const forgotPhoneOverlay   = document.getElementById('forgot-phone-overlay');
    const forgotPhoneClose     = document.getElementById('forgot-phone-close');
    const forgotPhoneForm      = document.getElementById('forgot-phone-form');
    const forgotPhoneResult    = document.getElementById('forgot-phone-result');
    const forgotPhoneUrl       = "{{ route('users.recoverPhoneHint') }}";

    function closeMainPopup() {
    if (popupOverlay) {
        popupOverlay.style.display = 'none';
    }
}

function openRecoverModal() {
    closeMainPopup();

    if (recoverResult) {
        recoverResult.style.display = 'none';
        recoverResult.innerHTML = '';
    }

    if (recoverForm) {
        recoverForm.reset();
    }

    if (recoverOverlay) {
        recoverOverlay.style.display = 'flex';
    }
}

function closeRecoverModal() {
    if (recoverOverlay) {
        recoverOverlay.style.display = 'none';
    }
}

function openForgotPhoneModal() {
    closeRecoverModal();

    if (forgotPhoneResult) {
        forgotPhoneResult.style.display = 'none';
        forgotPhoneResult.innerHTML = '';
    }

    if (forgotPhoneForm) {
        forgotPhoneForm.reset();
    }

    if (forgotPhoneOverlay) {
        forgotPhoneOverlay.style.display = 'flex';
    }
}

function closeForgotPhoneModal() {
    if (forgotPhoneOverlay) {
        forgotPhoneOverlay.style.display = 'none';
    }
}

if (openRecoverPopup) {
    openRecoverPopup.addEventListener('click', openRecoverModal);
}

if (recoverClose) {
    recoverClose.addEventListener('click', closeRecoverModal);
}

if (recoverOverlay) {
    recoverOverlay.addEventListener('click', function (e) {
        if (e.target === recoverOverlay) {
            closeRecoverModal();
        }
    });
}

if (openForgotPhonePopup) {
    openForgotPhonePopup.addEventListener('click', openForgotPhoneModal);
}

if (forgotPhoneClose) {
    forgotPhoneClose.addEventListener('click', closeForgotPhoneModal);
}

if (forgotPhoneOverlay) {
    forgotPhoneOverlay.addEventListener('click', function (e) {
        if (e.target === forgotPhoneOverlay) {
            closeForgotPhoneModal();
        }
    });
}

if (recoverPhone) {
    recoverPhone.addEventListener('input', function () {
        this.value = this.value.replace(/\D/g, '').slice(0, 9);
    });
}
if (recoverForm) {
    recoverForm.addEventListener('submit', async function (e) {
        e.preventDefault();

        recoverResult.style.display = 'block';
        recoverResult.innerHTML = 'Vérification en cours...';

        const postnom = document.getElementById('recover-postnom').value.trim();
        const dateNaissance = document.getElementById('recover-date').value;
        const phone = document.getElementById('recover-phone').value.trim();

        try {
            const response = await fetch(recoverUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': "{{ csrf_token() }}"
                },
                body: JSON.stringify({
                    postnom: postnom,
                    date_naissance: dateNaissance,
                    phone: '+243' + phone
                })
            });

            const data = await response.json();

            if (!response.ok || !data.found) {
                throw new Error(data.message || 'Aucun compte trouvé.');
            }

            recoverResult.innerHTML = `
                <div>Identifiant retrouvé :</div>
                <strong id="found-identifier">${escHtml(data.identifiant || '')}</strong>
                <button type="button" class="copy-btn" id="copy-identifier-btn">Copier</button>
            `;

            document.getElementById('copy-identifier-btn').addEventListener('click', async function () {
                
            const identifiant = data.identifiant || '';
                const btn = this;

                try {
                    await navigator.clipboard.writeText(identifiant);

                    // Si bouton déjà "copié" (gris) → on remet bleu
                    if (btn.classList.contains('copied')) {
                        btn.classList.remove('copied');
                        btn.innerText = 'Copier';
                        btn.style.background = '#007bff';
                        btn.style.cursor = 'pointer';
                    }
                    // Sinon → on met en "copié"
                    else {
                        btn.classList.add('copied');
                        btn.innerText = 'Copié';
                        btn.style.background = '#b0b0b0';
                        btn.style.cursor = 'pointer';
                    }
                    
                } catch (err) {
                    const temp = document.createElement('textarea');
                    temp.value = identifiant;
                    document.body.appendChild(temp);
                    temp.select();
                    document.execCommand('copy');
                    temp.remove();
                    
                }
            });

        } catch (error) {
            recoverResult.innerHTML = `<span style="color:#b00020;">${escHtml(error.message)}</span>`;
        }
    });
}if (forgotPhoneForm) {
    forgotPhoneForm.addEventListener('submit', async function (e) {
        e.preventDefault();

        forgotPhoneResult.style.display = 'block';
        forgotPhoneResult.innerHTML = 'Recherche en cours...';

        const postnom = document.getElementById('forgot-phone-postnom').value.trim();
        const dateNaissance = document.getElementById('forgot-phone-date').value;

        try {
            const response = await fetch(forgotPhoneUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': "{{ csrf_token() }}"
                },
                body: JSON.stringify({
                    postnom: postnom,
                    date_naissance: dateNaissance
                })
            });

            const data = await response.json();

            if (!response.ok || !data.found) {
                throw new Error(data.message || 'Aucun numéro trouvé.');
            }

            forgotPhoneResult.innerHTML = `
                <div>Indice du numéro :</div>
                <strong>${escHtml(data.phone_hint || '')}</strong>
            `;

        } catch (error) {
            forgotPhoneResult.innerHTML = `<span style="color:#b00020;">${escHtml(error.message)}</span>`;
        }
    });
}

    function openPopup(btn) {
        popupImg.src = btn.dataset.img || '';
        popupNomPrenom.textContent = (btn.dataset.prenom || '') + ' ' + (btn.dataset.nom || '');
        popupPseudo.textContent = "Nom d'Artiste : " + (btn.dataset.pseudo || '');

        popupProfessions.innerHTML = '';
        (btn.dataset.profession || '')
            .split('||')
            .map(m => m.trim())
            .filter(Boolean)
            .forEach(m => {
                const span = document.createElement('span');
                span.className = 'profession-badge';
                span.textContent = m;
                popupProfessions.appendChild(span);
            });

        popupCtaContainer.innerHTML = '';

        if (btn.dataset.showCta === 'true' && btn.dataset.url) {
            const ctaBtn = document.createElement('button');
            ctaBtn.className = 'social-cta';
            ctaBtn.type = 'button';

            const net = btn.dataset.network || '';
            ctaBtn.innerHTML =
                getNetworkIcon(net) +
                '<span>Ouvrir sur ' + (net ? net.charAt(0).toUpperCase() + net.slice(1) : 'le profil') + '</span>';

            ctaBtn.addEventListener('click', () => {
                popupOverlay.style.display = 'none';
                try {
                    window.open(btn.dataset.url, '_blank', 'noopener,noreferrer');
                } catch (e) {
                    window.location.href = btn.dataset.url;
                }
            });

            popupCtaContainer.appendChild(ctaBtn);
        }

        popupOverlay.style.display = 'flex';
    }

    function bindPopupButtons(container) {
        container.querySelectorAll('.popup-btn:not([data-bound])').forEach(btn => {
            btn.setAttribute('data-bound', '1');
            btn.addEventListener('click', () => openPopup(btn));
        });
    }

    if (popupClose) {
        popupClose.addEventListener('click', () => {
            popupOverlay.style.display = 'none';
        });
    }

    if (popupOverlay) {
        popupOverlay.addEventListener('click', e => {
            if (e.target === popupOverlay) popupOverlay.style.display = 'none';
        });
    }

    /* ─────────────────────────────────────────────
       Recharger les références après reset
    ───────────────────────────────────────────── */
    function refreshStaticRefs() {
        loader    = document.getElementById('scroll-loader');
        endOfList = document.getElementById('end-of-list');
    }

    function resetToInitialState() {
        cardsContainer.innerHTML = originalCardsHTML;
        refreshStaticRefs();
        offset     = initialOffset;
        hasMore    = initialHasMore;
        isLoading  = false;
        searchMode = false;

        observeImages(cardsContainer);
        bindPopupButtons(cardsContainer);

        const restoredCards = cardsContainer.querySelectorAll('.user-card');
        restoredCards.forEach(card => {
            card.classList.remove('card-entering');
            card.classList.add('card-visible');
        });
    }

    /* ─────────────────────────────────────────────
       Charger plus
    ───────────────────────────────────────────── */
    async function loadMore() {
        if (isLoading || !hasMore || searchMode) return;
        isLoading = true;
        if (loader) loader.classList.remove('hidden');

        try {
            const res = await fetch(`${loadMoreUrl}?offset=${offset}`);
            if (!res.ok) throw new Error('Erreur réseau');

            const data = await res.json();

            if (data.users && data.users.length > 0) {
                const fragment = document.createDocumentFragment();
                const tempDiv = document.createElement('div');

                data.users.forEach(user => {
                    tempDiv.innerHTML = buildCard(user);
                    fragment.appendChild(tempDiv.firstElementChild);
                });

                cardsContainer.insertBefore(fragment, loader);

                observeImages(cardsContainer);
                bindPopupButtons(cardsContainer);

                const newCards = cardsContainer.querySelectorAll('.card-entering');
                newCards.forEach((card, i) => {
                    setTimeout(() => {
                        card.classList.remove('card-entering');
                        card.classList.add('card-visible');
                    }, i * 60);
                });

                offset  = data.nextOffset;
                hasMore = data.hasMore;
            } else {
                hasMore = false;
            }

            if (!hasMore && endOfList) {
                endOfList.classList.remove('hidden');
            }
        } catch (err) {
            console.error('Chargement échoué :', err);
        } finally {
            if (loader) loader.classList.add('hidden');
            isLoading = false;
        }
    }

    /* ─────────────────────────────────────────────
       Scroll horizontal infini
    ───────────────────────────────────────────── */
    cardsContainer.addEventListener('scroll', debounce(function () {
        if (searchMode) return;

        const { scrollLeft, scrollWidth, clientWidth } = cardsContainer;
        if (scrollWidth - scrollLeft - clientWidth < 250) {
            loadMore();
        }
    }, 200));

    /* ─────────────────────────────────────────────
       Recherche serveur sur toute la base
    ───────────────────────────────────────────── */
    async function doSearch(term) {
        searchMode = true;
        hasMore = false;
        isLoading = false;

        if (loader) loader.classList.add('hidden');
        if (endOfList) endOfList.classList.add('hidden');

        cardsContainer.querySelectorAll('.user-card').forEach(card => card.remove());
        cardsContainer.querySelectorAll('.empty-state').forEach(el => el.remove());

        try {
            const res = await fetch(`${searchUrl}?q=${encodeURIComponent(term)}`);
            if (!res.ok) throw new Error('Erreur réseau');

            const data = await res.json();

            if (data.users && data.users.length > 0) {
                const fragment = document.createDocumentFragment();
                const tempDiv = document.createElement('div');

                data.users.forEach(user => {
                    tempDiv.innerHTML = buildCard(user);
                    fragment.appendChild(tempDiv.firstElementChild);
                });

                cardsContainer.insertBefore(fragment, loader);

                observeImages(cardsContainer);
                bindPopupButtons(cardsContainer);

                const newCards = cardsContainer.querySelectorAll('.card-entering');
                newCards.forEach((card, i) => {
                    setTimeout(() => {
                        card.classList.remove('card-entering');
                        card.classList.add('card-visible');
                    }, i * 60);
                });
            } else {
                const empty = document.createElement('div');
                empty.className = 'empty-state';
                empty.innerHTML = '<p>Aucun artiste trouvé</p>';
                cardsContainer.insertBefore(empty, loader);
            }
        } catch (err) {
            console.error('Recherche échouée :', err);
        }
    }

    if (searchInput) {
        searchInput.addEventListener('input', debounce(function (e) {
            const term = e.target.value.trim().toLowerCase();

            if (term === '') {
                resetToInitialState();
                return;
            }

            doSearch(term);
        }, 400));
    }

    /* ─────────────────────────────────────────────
       Initialisation
    ───────────────────────────────────────────── */
    observeImages(cardsContainer);
    bindPopupButtons(cardsContainer);
});
</script>

{{-- Popup --}}
<div class="popup-overlay" id="popup-overlay">
    <div class="popup-content">
        <button class="popup-close" id="popup-close">&times;</button>
        <img src="" alt="Profil" id="popup-img">
        <h3 id="popup-nom-prenom"></h3>
        <p id="popup-pseudo"></p>
        <div id="popup-professions"></div>
        <div id="popup-cta" class="popup-cta"></div>
        <button type="button" class="recover-btn" id="open-recover-popup">
            Récupérer mon identifiant
        </button>
    </div>
</div>
<div class="popup-overlay" id="recover-overlay">
    <div class="popup-content">
        <button class="popup-close" id="recover-close">&times;</button>

        <h3>Récupérer mon identifiant</h3>
        <p class="recover-small">
            Saisis ton postnom, ta date de naissance et ton numéro de téléphone.
        </p>

        <form id="recover-form" class="recover-form">
            <input type="text" id="recover-postnom" placeholder="Postnom" required>

            <input type="date" id="recover-date" required>

            <div class="phone-prefix">
                <span>+243</span>
                <input type="tel" id="recover-phone" placeholder="857752123" maxlength="9" inputmode="numeric" required>
            </div>

            <button type="submit" class="social-cta">Vérifier</button>
        </form>

        <div id="recover-result" class="recover-result"></div>

        <button type="button" class="forgot-phone-btn" id="open-forgot-phone-popup">
            J’ai oublié mon numéro
        </button>
    </div>
</div>
<div class="popup-overlay" id="forgot-phone-overlay">
    <div class="popup-content">
        <button class="popup-close" id="forgot-phone-close">&times;</button>

        <h3>J’ai oublié mon numéro</h3>
        <p class="recover-small">
            Entre ton postnom et ta date de naissance pour obtenir un indice.
        </p>

        <form id="forgot-phone-form" class="recover-form">
            <input type="text" id="forgot-phone-postnom" placeholder="Postnom" required>

            <input type="date" id="forgot-phone-date" required>

            <button type="submit" class="social-cta">Afficher l’indice</button>
        </form>

        <div id="forgot-phone-result" class="hint-box"></div>
    </div>
</div>