<?php require __DIR__ . '/../../layouts/header.php'; ?>

<style>
    .store-offers {
        --offer-ink: #17243b;
        --offer-muted: #748198;
        --offer-line: #e8edf4;
        --offer-blue: #1d5fd0;
        padding: 12px 0 48px;
    }

    .offers-hero {
        position: relative;
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(320px, .82fr);
        align-items: center;
        gap: 34px;
        min-height: 340px;
        margin-bottom: 30px;
        padding: 38px 5%;
        overflow: hidden;
        border-radius: 18px;
        background:
            radial-gradient(circle at 76% 10%, rgba(80, 148, 255, .33), transparent 30%),
            linear-gradient(115deg, #102247, #174a95 64%, #1c68bd);
        color: #fff;
    }

    .offers-hero::before {
        position: absolute;
        right: 36%;
        bottom: -180px;
        width: 360px;
        height: 360px;
        border: 1px solid rgba(255, 255, 255, .13);
        border-radius: 50%;
        content: "";
        box-shadow: 0 0 0 30px rgba(255, 255, 255, .035), 0 0 0 65px rgba(255, 255, 255, .025);
        pointer-events: none;
    }

    .offers-hero-copy,
    .offers-hero-feature {
        position: relative;
        z-index: 1;
    }

    .offers-kicker {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 13px;
        color: #ffd789;
        font-size: .77rem;
        font-weight: 700;
        letter-spacing: .12em;
        text-transform: uppercase;
    }

    .offers-hero h1 {
        max-width: 620px;
        margin-bottom: 13px;
        color: #fff;
        font-size: clamp(2rem, 3.5vw, 3rem);
        font-weight: 750;
        line-height: 1.08;
    }

    .offers-hero-copy p {
        max-width: 530px;
        margin-bottom: 22px;
        color: rgba(255, 255, 255, .82);
        font-size: .98rem;
        line-height: 1.6;
    }

    .offers-hero-stats {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
        margin-bottom: 22px;
    }

    .offers-hero-stats span {
        padding: 7px 11px;
        border: 1px solid rgba(255, 255, 255, .23);
        border-radius: 20px;
        background: rgba(255, 255, 255, .09);
        color: #fff;
        font-size: .8rem;
        font-weight: 600;
    }

    .offers-hero-stats .offers-max-discount {
        border-color: #ffce6c;
        background: #ffce6c;
        color: #382600;
    }

    .offers-hero-link {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        padding: 11px 17px;
        border-radius: 7px;
        background: #fff;
        color: #174e9e;
        font-size: .88rem;
        font-weight: 700;
        text-decoration: none;
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .offers-hero-link:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(4, 20, 54, .24);
        color: #123d7d;
        text-decoration: none;
    }

    .offers-hero-feature {
        padding: 12px;
        border: 1px solid rgba(255, 255, 255, .2);
        border-radius: 16px;
        background: rgba(255, 255, 255, .1);
        box-shadow: 0 15px 34px rgba(2, 15, 42, .22);
        backdrop-filter: blur(7px);
    }

    .offers-hero-image {
        position: relative;
        height: 205px;
        overflow: hidden;
        border-radius: 11px;
        background: rgba(255, 255, 255, .1);
    }

    .offers-hero-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .offers-hero-image span {
        position: absolute;
        top: 12px;
        left: 12px;
        padding: 6px 10px;
        border-radius: 20px;
        background: #ffce6c;
        color: #382600;
        font-size: .73rem;
        font-weight: 800;
    }

    .offers-hero-product {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 13px 4px 3px;
    }

    .offers-hero-product strong {
        display: block;
        color: #fff;
        font-size: .92rem;
    }

    .offers-hero-product small {
        display: block;
        margin-top: 4px;
        color: rgba(255, 255, 255, .72);
        font-size: .75rem;
    }

    .offers-hero-price {
        flex: 0 0 auto;
        color: #fff;
        font-size: 1.1rem;
        font-weight: 800;
        text-align: right;
    }

    .offers-hero-price del {
        display: block;
        color: rgba(255, 255, 255, .62);
        font-size: .72rem;
        font-weight: 400;
    }

    .offers-section-heading {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 18px;
        margin-bottom: 18px;
    }

    .offers-section-heading h2 {
        margin-bottom: 5px;
        color: var(--offer-ink);
        font-size: 1.55rem;
        font-weight: 700;
    }

    .offers-section-heading p {
        margin-bottom: 0;
        color: var(--offer-muted);
        font-size: .9rem;
    }

    .offers-count {
        flex: 0 0 auto;
        color: var(--offer-muted);
        font-size: .86rem;
    }

    .offers-tools {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 22px;
    }

    .offers-filters {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .offers-filter {
        padding: 8px 14px;
        border: 1px solid var(--offer-line);
        border-radius: 20px;
        background: #fff;
        color: #58667d;
        font-size: .84rem;
        font-weight: 600;
        cursor: pointer;
        transition: all .18s ease;
    }

    .offers-filter:hover,
    .offers-filter.is-active {
        border-color: var(--offer-blue);
        background: var(--offer-blue);
        color: #fff;
    }

    .offers-search {
        flex: 0 1 270px;
        min-width: 190px;
    }

    .offers-search .form-control {
        height: 40px;
        border-color: var(--offer-line);
        border-radius: 7px;
        box-shadow: none;
    }

    .offers-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 20px;
    }

    .offer-card {
        min-width: 0;
        overflow: hidden;
        border: 1px solid var(--offer-line);
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 3px 14px rgba(23, 36, 59, .04);
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .offer-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 28px rgba(23, 36, 59, .1);
    }

    .offer-card[hidden] {
        display: none;
    }

    .offer-image {
        position: relative;
        height: 188px;
        overflow: hidden;
        background: #f0f4fa;
    }

    .offer-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .35s ease;
    }

    .offer-card:hover .offer-image img {
        transform: scale(1.045);
    }

    .offer-discount {
        position: absolute;
        top: 12px;
        left: 12px;
        padding: 6px 10px;
        border-radius: 7px;
        background: #e34e58;
        color: #fff;
        font-size: .82rem;
        font-weight: 800;
        box-shadow: 0 4px 12px rgba(125, 22, 32, .2);
    }

    .offer-category {
        position: absolute;
        right: 12px;
        bottom: 12px;
        padding: 5px 9px;
        border-radius: 20px;
        background: rgba(255, 255, 255, .95);
        color: #34425a;
        font-size: .7rem;
        font-weight: 700;
    }

    .offer-card-body {
        padding: 16px;
    }

    .offer-card h3 {
        min-height: 44px;
        margin-bottom: 7px;
        color: var(--offer-ink);
        font-size: 1rem;
        font-weight: 700;
        line-height: 1.4;
    }

    .offer-description {
        min-height: 40px;
        margin-bottom: 14px;
        color: var(--offer-muted);
        font-size: .82rem;
        line-height: 1.5;
    }

    .offer-price-row {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 8px;
        padding-top: 12px;
        border-top: 1px solid #f0f2f6;
    }

    .offer-price-label {
        display: block;
        margin-bottom: 3px;
        color: #8995a8;
        font-size: .7rem;
    }

    .offer-price-old {
        display: block;
        color: #8995a8;
        font-size: .83rem;
    }

    .offer-price-new {
        color: #173d79;
        font-size: 1.22rem;
        font-weight: 800;
    }

    .offer-savings {
        flex: 0 0 auto;
        padding: 6px 8px;
        border-radius: 7px;
        background: #fff4e6;
        color: #aa5a04;
        font-size: .7rem;
        font-weight: 700;
        text-align: center;
    }

    .offers-empty {
        padding: 36px 16px;
        color: var(--offer-muted);
        text-align: center;
    }

    .offers-disclaimer {
        margin: 20px 0 0;
        color: #8995a8;
        font-size: .78rem;
        text-align: right;
    }

    @media (max-width: 1199.98px) {
        .offers-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (max-width: 767.98px) {
        .offers-hero {
            grid-template-columns: 1fr;
            gap: 24px;
            padding: 30px 26px;
        }

        .offers-hero-feature {
            max-width: 520px;
        }

        .offers-tools {
            align-items: stretch;
            flex-direction: column-reverse;
        }

        .offers-search {
            flex: 1 1 auto;
            width: 100%;
        }

        .offers-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }

        .offer-image {
            height: 160px;
        }
    }

    @media (max-width: 479.98px) {
        .offers-hero {
            gap: 20px;
            padding: 26px 20px;
            border-radius: 12px;
        }

        .offers-hero-image {
            height: 175px;
        }

        .offers-section-heading {
            align-items: flex-start;
            flex-direction: column;
            gap: 5px;
        }

        .offers-grid {
            grid-template-columns: 1fr;
        }

        .offer-image {
            height: 210px;
        }
    }
</style>

<main class="store-offers">
    <section class="offers-hero" aria-labelledby="offers-title">
        <div class="offers-hero-copy">
            <div class="offers-kicker"><i class="fas fa-bolt" aria-hidden="true"></i> Promociones destacadas</div>
            <h1 id="offers-title">Grandes ofertas<br>para tu próximo upgrade</h1>
            <p>Aprovecha precios especiales en computadoras, componentes y software seleccionados.</p>
            <div class="offers-hero-stats">
                <span class="offers-max-discount">Hasta <?= (int)$descuentoMaximo ?>% OFF</span>
                <span><?= count($ofertas) ?> productos en oferta</span>
            </div>
            <a class="offers-hero-link" href="#ofertas-disponibles">Descubrir ofertas <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
        </div>

        <?php if (!empty($ofertaDestacada)): ?>
            <div class="offers-hero-feature">
                <div class="offers-hero-image">
                    <img
                        src="https://images.unsplash.com/<?= htmlspecialchars($ofertaDestacada['imagen'], ENT_QUOTES, 'UTF-8') ?>?auto=format&amp;fit=crop&amp;w=1000&amp;q=85"
                        alt="<?= htmlspecialchars($ofertaDestacada['nombre'], ENT_QUOTES, 'UTF-8') ?>">
                    <span>-<?= (int)$ofertaDestacada['descuento'] ?>% DE DESCUENTO</span>
                </div>
                <div class="offers-hero-product">
                    <div>
                        <strong><?= htmlspecialchars($ofertaDestacada['nombre'], ENT_QUOTES, 'UTF-8') ?></strong>
                        <small>Oferta destacada</small>
                    </div>
                    <div class="offers-hero-price">
                        <del>S/ <?= number_format($ofertaDestacada['precio'], 2, '.', ',') ?></del>
                        S/ <?= number_format($ofertaDestacada['precio_oferta'], 2, '.', ',') ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </section>

    <section id="ofertas-disponibles" aria-labelledby="offers-list-title">
        <div class="offers-section-heading">
            <div>
                <h2 id="offers-list-title">Ofertas para aprovechar</h2>
                <p>Compara el precio regular con el precio especial de cada producto.</p>
            </div>
            <span class="offers-count"><strong id="offers-count"><?= count($ofertas) ?></strong> ofertas</span>
        </div>

        <div class="offers-tools">
            <div class="offers-filters" role="group" aria-label="Filtrar ofertas por categoría">
                <button class="offers-filter is-active" type="button" data-category="todos" aria-pressed="true">Todas</button>
                <button class="offers-filter" type="button" data-category="computadoras" aria-pressed="false">Computadoras</button>
                <button class="offers-filter" type="button" data-category="componentes" aria-pressed="false">Componentes</button>
                <button class="offers-filter" type="button" data-category="perifericos" aria-pressed="false">Periféricos</button>
                <button class="offers-filter" type="button" data-category="software" aria-pressed="false">Software</button>
            </div>
            <div class="offers-search">
                <label class="sr-only" for="offers-search">Buscar ofertas</label>
                <input class="form-control" id="offers-search" type="search" placeholder="Buscar ofertas..." autocomplete="off">
            </div>
        </div>

        <?php if (!empty($ofertas)): ?>
            <div class="offers-grid" id="offers-grid">
                <?php foreach ($ofertas as $oferta): ?>
                    <?php
                    $categoria = $oferta['categoria'] === 'perifericos'
                        ? 'Periféricos'
                        : ucfirst($oferta['categoria']);
                    ?>
                    <article class="offer-card"
                        data-category="<?= htmlspecialchars($oferta['categoria'], ENT_QUOTES, 'UTF-8') ?>"
                        data-name="<?= htmlspecialchars(mb_strtolower($oferta['nombre'] . ' ' . $oferta['descripcion'], 'UTF-8'), ENT_QUOTES, 'UTF-8') ?>">
                        <div class="offer-image">
                            <img
                                src="https://images.unsplash.com/<?= htmlspecialchars($oferta['imagen'], ENT_QUOTES, 'UTF-8') ?>?auto=format&amp;fit=crop&amp;w=800&amp;q=80"
                                alt="<?= htmlspecialchars($oferta['nombre'], ENT_QUOTES, 'UTF-8') ?>"
                                loading="lazy"
                                decoding="async">
                            <span class="offer-discount">-<?= (int)$oferta['descuento'] ?>%</span>
                            <span class="offer-category"><?= htmlspecialchars($categoria, ENT_QUOTES, 'UTF-8') ?></span>
                        </div>
                        <div class="offer-card-body">
                            <h3><?= htmlspecialchars($oferta['nombre'], ENT_QUOTES, 'UTF-8') ?></h3>
                            <p class="offer-description"><?= htmlspecialchars($oferta['descripcion'], ENT_QUOTES, 'UTF-8') ?></p>
                            <div class="offer-price-row">
                                <div>
                                    <span class="offer-price-label">Precio de oferta</span>
                                    <del class="offer-price-old">S/ <?= number_format($oferta['precio'], 2, '.', ',') ?></del>
                                    <strong class="offer-price-new">S/ <?= number_format($oferta['precio_oferta'], 2, '.', ',') ?></strong>
                                </div>
                                <span class="offer-savings">Ahorras<br>S/ <?= number_format($oferta['ahorro'], 2, '.', ',') ?></span>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
            <p class="offers-empty" id="offers-empty" hidden>No encontramos ofertas con esa búsqueda.</p>
        <?php else: ?>
            <p class="offers-empty" role="status">Por el momento no hay ofertas publicadas.</p>
        <?php endif; ?>
        <p class="offers-disclaimer">Precios y descuentos referenciales; confirmar disponibilidad y vigencia antes de comprar.</p>
    </section>
</main>

<?php if (!empty($ofertas)): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const search = document.querySelector('#offers-search');
            const filters = document.querySelectorAll('.offers-filter');
            const offers = document.querySelectorAll('.offer-card');
            const count = document.querySelector('#offers-count');
            const emptyState = document.querySelector('#offers-empty');
            let activeCategory = 'todos';

            function filterOffers() {
                const query = search.value.trim().toLocaleLowerCase('es');
                let visibleCount = 0;

                offers.forEach(function(offer) {
                    const matchesCategory = activeCategory === 'todos' || offer.dataset.category === activeCategory;
                    const matchesSearch = offer.dataset.name.includes(query);
                    const isVisible = matchesCategory && matchesSearch;

                    offer.hidden = !isVisible;
                    if (isVisible) visibleCount++;
                });

                count.textContent = visibleCount;
                emptyState.hidden = visibleCount > 0;
            }

            filters.forEach(function(filter) {
                filter.addEventListener('click', function() {
                    activeCategory = filter.dataset.category;
                    filters.forEach(function(button) {
                        const isActive = button === filter;
                        button.classList.toggle('is-active', isActive);
                        button.setAttribute('aria-pressed', isActive ? 'true' : 'false');
                    });
                    filterOffers();
                });
            });

            search.addEventListener('input', filterOffers);
        });
    </script>
<?php endif; ?>

<?php require __DIR__ . '/../../layouts/footer.php'; ?>
