/**
 * Real Google reviews for Moksha walks — edit this file to add/update reviews.
 * mapsUrl: open your Google Business listing → Share → copy link
 */
const GOOGLE_REVIEWS_CONFIG = {
    rating: 5.0,
    totalCount: 4,
    mapsUrl: 'https://www.google.com/maps/search/Moksha+walks+B.1%2F250+Assi+Varanasi',
    writeReviewUrl: 'https://www.google.com/maps/search/Moksha+walks+B.1%2F250+Assi+Varanasi?entry=tts'
};

const GOOGLE_REVIEWS = [
    {
        name: 'Maria Luisa Gomez Gomez',
        initials: 'MG',
        stars: 5,
        date: { en: '7 months ago', es: 'hace 7 meses', it: '7 mesi fa' },
        text: {
            en: 'To walk around Varanasi in the hands of an experienced guide is one thing... but to be so well taken care of by a devoted historian, in love with his city, who listens to you and provides the EXACT kind of experience you are looking for, is something else entirely.',
            es: 'Recorrer Varanasi con un guía experimentado es una cosa... pero estar tan bien atendido por un historiador dedicado, enamorado de su ciudad, que te escucha y ofrece EXACTAMENTE la experiencia que buscas, es otra cosa.',
            it: 'Visitare Varanasi con una guida esperta è una cosa... ma essere così ben accolti da uno storico devoto, innamorato della sua città, che ascolta e offre ESATTAMENTE l\'esperienza che cerchi, è tutt\'altra cosa.'
        }
    },
    {
        name: 'Arturo Orlandi',
        initials: 'AO',
        stars: 5,
        date: { en: 'Verified on Google', es: 'Verificado en Google', it: 'Verificato su Google' },
        text: null
    }
];

function getReviewLang() {
    if (document.body.classList.contains('spanish')) return 'es';
    if (document.body.classList.contains('italiano')) return 'it';
    return 'en';
}

function renderGoogleReviews() {
    const grid = document.getElementById('google-reviews-grid');
    const countEl = document.getElementById('google-review-count');
    const scoreEl = document.querySelector('#reviews .g-score');
    const mapsLink = document.getElementById('google-reviews-all-link');
    if (!grid) return;

    const lang = getReviewLang();
    if (countEl) countEl.textContent = GOOGLE_REVIEWS_CONFIG.totalCount;
    if (scoreEl) scoreEl.textContent = GOOGLE_REVIEWS_CONFIG.rating.toFixed(1);
    if (mapsLink) mapsLink.href = GOOGLE_REVIEWS_CONFIG.mapsUrl;

    const readMore = {
        en: 'Read full review on Google →',
        es: 'Leer reseña completa en Google →',
        it: 'Leggi la recensione completa su Google →'
    }[lang];

    grid.innerHTML = GOOGLE_REVIEWS.map((review) => {
        const date = review.date[lang] || review.date.en;
        const stars = '★'.repeat(review.stars);
        const text = review.text ? (review.text[lang] || review.text.en) : null;
        const body = text
            ? `<p class="review-text" itemprop="reviewBody">"${text}"</p>`
            : `<p class="review-text review-text--link"><a href="${GOOGLE_REVIEWS_CONFIG.mapsUrl}" target="_blank" rel="noopener noreferrer">${readMore}</a></p>`;

        return `
            <article class="review-card gsap-stagger-card" itemscope itemtype="https://schema.org/Review">
                <div class="review-stars" aria-label="${review.stars} out of 5">${stars}</div>
                ${body}
                <div class="review-author">
                    <div class="review-avatar" aria-hidden="true">${review.initials}</div>
                    <div>
                        <div class="review-name" itemprop="author">${review.name}</div>
                        <div class="review-date">${date} · <a href="${GOOGLE_REVIEWS_CONFIG.mapsUrl}" target="_blank" rel="noopener noreferrer" class="review-google-link">Google</a></div>
                    </div>
                </div>
            </article>`;
    }).join('');

    const viewAll = document.getElementById('google-reviews-view-all-text');
    if (viewAll) {
        const labels = {
            en: `View all ${GOOGLE_REVIEWS_CONFIG.totalCount} reviews on Google →`,
            es: `Ver las ${GOOGLE_REVIEWS_CONFIG.totalCount} reseñas en Google →`,
            it: `Visualizza tutte le ${GOOGLE_REVIEWS_CONFIG.totalCount} recensioni su Google →`
        };
        viewAll.textContent = labels[lang];
    }
}

document.addEventListener('DOMContentLoaded', renderGoogleReviews);
window.renderGoogleReviews = renderGoogleReviews;
