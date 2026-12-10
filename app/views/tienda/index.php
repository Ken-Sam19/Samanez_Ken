<?php
require __DIR__ . '/../layouts/header.php';

$productosDestacados = [1, 7, 2];
?>

<style>
    .storefront {
        --store-blue: #1d5fd0;
        --store-ink: #17243b;
        --store-muted: #748198;
        --store-line: #e8edf4;
        padding: 12px 0 48px;
    }

    .storefront-showcase {
        position: relative;
        margin-bottom: 30px;
        overflow: hidden;
        border-radius: 20px;
        background: #102d62;
        box-shadow: 0 15px 34px rgba(17, 45, 93, .16);
    }

    .storefront-showcase-slide {
        display: none;
        min-height: 390px;
        grid-template-columns: minmax(0, .9fr) minmax(0, 1.1fr);
        align-items: center;
        gap: 42px;
        padding: 44px 7% 72px;
        background:
            radial-gradient(circle at 78% 18%, rgba(84, 162, 255, .34), transparent 32%),
            linear-gradient(115deg, #102d62, #1753a9 65%, #2676d2);
        color: #fff;
    }

    .storefront-showcase-slide.is-active {
        display: grid;
    }

    .storefront-showcase-copy {
        position: relative;
        z-index: 1;
        max-width: 520px;
    }

    .storefront-showcase-kicker {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 16px;
        color: #b7d7ff;
        font-size: .78rem;
        font-weight: 700;
        letter-spacing: .13em;
        text-transform: uppercase;
    }

    .storefront-showcase-kicker i {
        color: #ffd36a;
    }

    .storefront-showcase h1 {
        margin-bottom: 12px;
        color: #fff;
        font-size: clamp(1.8rem, 3vw, 2.65rem);
        font-weight: 700;
        line-height: 1.12;
    }

    .storefront-showcase-description {
        max-width: 440px;
        margin-bottom: 20px;
        color: rgba(255, 255, 255, .82);
        font-size: 1rem;
        line-height: 1.65;
    }

    .storefront-showcase-price {
        margin-bottom: 20px;
    }

    .storefront-showcase-price small {
        display: block;
        margin-bottom: 3px;
        color: #c5dcff;
        font-size: .82rem;
    }

    .storefront-showcase-price strong {
        color: #fff;
        font-size: 1.7rem;
        font-weight: 700;
    }

    .storefront-showcase-cta {
        display: inline-flex;
        align-items: center;
        padding: 11px 18px;
        border-radius: 7px;
        background: #fff;
        color: #174e9e;
        font-weight: 700;
        text-decoration: none;
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .storefront-showcase-cta:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(4, 20, 54, .2);
        color: #123d7d;
        text-decoration: none;
    }

    .storefront-showcase-photo {
        position: relative;
        height: 285px;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, .2);
        border-radius: 16px;
        background: rgba(255, 255, 255, .08);
        box-shadow: 0 18px 38px rgba(2, 15, 42, .28);
    }

    .storefront-showcase-photo img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .storefront-showcase-photo span {
        position: absolute;
        right: 14px;
        bottom: 14px;
        padding: 7px 12px;
        border: 1px solid rgba(255, 255, 255, .25);
        border-radius: 20px;
        background: rgba(12, 32, 68, .75);
        color: #fff;
        font-size: .75rem;
        font-weight: 600;
        backdrop-filter: blur(6px);
    }

    .storefront-showcase-controls {
        position: absolute;
        right: 7%;
        bottom: 20px;
        left: 7%;
        display: flex;
        align-items: center;
        gap: 9px;
        color: rgba(255, 255, 255, .84);
    }

    .storefront-showcase-arrow,
    .storefront-showcase-dot {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0;
        border: 1px solid rgba(255, 255, 255, .4);
        background: transparent;
        color: #fff;
        cursor: pointer;
    }

    .storefront-showcase-arrow {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        transition: background .2s ease;
    }

    .storefront-showcase-arrow:hover,
    .storefront-showcase-arrow:focus {
        background: rgba(255, 255, 255, .18);
    }

    .storefront-showcase-dot {
        width: 8px;
        height: 8px;
        border: 0;
        border-radius: 50%;
        background: rgba(255, 255, 255, .45);
        transition: all .2s ease;
    }

    .storefront-showcase-dot.is-active {
        width: 22px;
        border-radius: 8px;
        background: #fff;
    }

    .storefront-showcase-position {
        margin-left: 4px;
        font-size: .8rem;
        font-variant-numeric: tabular-nums;
    }

    .storefront-section-heading {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 18px;
        margin-bottom: 18px;
    }

    .storefront-section-heading h2 {
        margin-bottom: 5px;
        color: var(--store-ink);
        font-size: 1.55rem;
        font-weight: 700;
    }

    .storefront-section-heading p {
        margin-bottom: 0;
        color: var(--store-muted);
        font-size: .9rem;
    }

    .storefront-count {
        flex: 0 0 auto;
        color: var(--store-muted);
        font-size: .86rem;
    }

    .storefront-tools {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 22px;
    }

    .storefront-filters {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .storefront-filter {
        padding: 8px 14px;
        border: 1px solid var(--store-line);
        border-radius: 20px;
        background: #fff;
        color: #58667d;
        font-size: .85rem;
        font-weight: 600;
        cursor: pointer;
        transition: all .18s ease;
    }

    .storefront-filter:hover,
    .storefront-filter.is-active {
        border-color: var(--store-blue);
        background: var(--store-blue);
        color: #fff;
    }

    .storefront-search {
        flex: 0 1 270px;
        min-width: 190px;
    }

    .storefront-search .form-control {
        height: 40px;
        border-color: var(--store-line);
        border-radius: 7px;
        box-shadow: none;
    }

    .storefront-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 20px;
    }

    .store-product {
        min-width: 0;
        overflow: hidden;
        border: 1px solid var(--store-line);
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 3px 14px rgba(23, 36, 59, .035);
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .store-product:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 28px rgba(23, 36, 59, .1);
    }

    .store-product[hidden] {
        display: none;
    }

    .store-product-image {
        position: relative;
        height: 188px;
        overflow: hidden;
        background: #f0f4fa;
    }

    .store-product-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .35s ease;
    }

    .store-product:hover .store-product-image img {
        transform: scale(1.045);
    }

    .store-product-tag {
        position: absolute;
        top: 12px;
        left: 12px;
        padding: 5px 9px;
        border-radius: 20px;
        background: rgba(255, 255, 255, .94);
        color: #31527e;
        font-size: .7rem;
        font-weight: 700;
    }

    .store-product-body {
        padding: 16px;
    }

    .store-product-category {
        margin-bottom: 6px;
        color: var(--store-blue);
        font-size: .72rem;
        font-weight: 700;
        letter-spacing: .06em;
        text-transform: uppercase;
    }

    .store-product h3 {
        min-height: 44px;
        margin-bottom: 7px;
        color: var(--store-ink);
        font-size: 1rem;
        font-weight: 700;
        line-height: 1.4;
    }

    .store-product-description {
        min-height: 40px;
        margin-bottom: 14px;
        color: var(--store-muted);
        font-size: .82rem;
        line-height: 1.5;
    }

    .store-product-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        padding-top: 12px;
        border-top: 1px solid #f0f2f6;
    }

    .store-product-price small {
        display: block;
        margin-bottom: 2px;
        color: #8995a8;
        font-size: .7rem;
    }

    .store-product-price strong {
        color: #173d79;
        font-size: 1.15rem;
        font-weight: 700;
    }

    .store-product-stock {
        color: #7a879a;
        font-size: .73rem;
        font-weight: 600;
        white-space: nowrap;
    }

    .store-product-stock i {
        margin-right: 4px;
    }

    .storefront-empty {
        padding: 36px 16px;
        color: var(--store-muted);
        text-align: center;
    }

    .storefront-disclaimer {
        margin: 20px 0 0;
        color: #8995a8;
        font-size: .78rem;
        text-align: right;
    }

    @media (max-width: 1199.98px) {
        .storefront-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (max-width: 767.98px) {
        .storefront-showcase-slide {
            min-height: 0;
            grid-template-columns: 1fr;
            gap: 22px;
            padding: 30px 26px 72px;
        }

        .storefront-showcase-photo {
            height: 220px;
        }

        .storefront-showcase-controls {
            right: 26px;
            bottom: 20px;
            left: 26px;
        }

        .storefront-tools {
            align-items: stretch;
            flex-direction: column-reverse;
        }

        .storefront-search {
            flex: 1 1 auto;
            width: 100%;
        }

        .storefront-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }

        .store-product-image {
            height: 160px;
        }
    }

    @media (max-width: 479.98px) {
        .storefront {
            padding-top: 4px;
        }

        .storefront-showcase {
            margin-bottom: 24px;
            border-radius: 12px;
        }

        .storefront-showcase-slide {
            gap: 18px;
            padding: 24px 20px 68px;
        }

        .storefront-showcase h1 {
            font-size: 1.75rem;
        }

        .storefront-showcase-photo {
            height: 180px;
        }

        .storefront-showcase-controls {
            right: 20px;
            left: 20px;
        }

        .storefront-section-heading {
            align-items: flex-start;
            flex-direction: column;
            gap: 5px;
        }

        .storefront-grid {
            grid-template-columns: 1fr;
        }

        .store-product-image {
            height: 210px;
        }
    }
</style>

<main class="storefront">
    <section class="storefront-showcase" aria-label="Productos destacados">
        <div id="storefront-showcase-slides" aria-live="polite">
            <?php foreach ($productosDestacados as $indice => $productoIndice):
                $productoDestacado = $productosCatalogo[$productoIndice];
            ?>
                <article class="storefront-showcase-slide<?= $indice === 0 ? ' is-active' : '' ?>"
                    <?= $indice === 0 ? '' : 'hidden' ?>
                    aria-hidden="<?= $indice === 0 ? 'false' : 'true' ?>">
                    <div class="storefront-showcase-copy">
                        <div class="storefront-showcase-kicker"><i class="fas fa-star" aria-hidden="true"></i> Selección destacada</div>
                        <h1><?= htmlspecialchars($productoDestacado['nombre'], ENT_QUOTES, 'UTF-8') ?></h1>
                        <p class="storefront-showcase-description"><?= htmlspecialchars($productoDestacado['descripcion'], ENT_QUOTES, 'UTF-8') ?></p>
                        <div class="storefront-showcase-price">
                            <small>Precio referencial</small>
                            <strong>S/ <?= number_format($productoDestacado['precio'], 2, '.', ',') ?></strong>
                        </div>
                        <a class="storefront-showcase-cta" href="#productos">Ver catálogo <i class="fas fa-arrow-right ml-2" aria-hidden="true"></i></a>
                    </div>
                    <div class="storefront-showcase-photo">
                        <img
                            src="https://images.unsplash.com/<?= htmlspecialchars($productoDestacado['imagen'], ENT_QUOTES, 'UTF-8') ?>?auto=format&amp;fit=crop&amp;w=1200&amp;q=85"
                            alt="<?= htmlspecialchars($productoDestacado['nombre'], ENT_QUOTES, 'UTF-8') ?>">
                        <span><?= htmlspecialchars($productoDestacado['etiqueta'], ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
        <div class="storefront-showcase-controls" aria-label="Controles de productos destacados">
            <button type="button" class="storefront-showcase-arrow" id="showcase-previous" aria-label="Producto destacado anterior">
                <i class="fas fa-chevron-left" aria-hidden="true"></i>
            </button>
            <?php foreach ($productosDestacados as $indice => $productoIndice): ?>
                <button type="button"
                    class="storefront-showcase-dot<?= $indice === 0 ? ' is-active' : '' ?>"
                    data-showcase-index="<?= $indice ?>"
                    aria-label="Mostrar producto destacado <?= $indice + 1 ?>"
                    aria-pressed="<?= $indice === 0 ? 'true' : 'false' ?>"></button>
            <?php endforeach; ?>
            <button type="button" class="storefront-showcase-arrow" id="showcase-next" aria-label="Siguiente producto destacado">
                <i class="fas fa-chevron-right" aria-hidden="true"></i>
            </button>
            <span class="storefront-showcase-position"><span id="showcase-current">01</span> / <?= count($productosDestacados) ?></span>
        </div>
    </section>

    <section id="productos" aria-labelledby="products-title">
        <div class="storefront-section-heading">
            <div>
                <h2 id="products-title">Productos destacados</h2>
                <p>Una selección para actualizar tu equipo o armar tu próximo proyecto.</p>
            </div>
            <span class="storefront-count"><strong id="product-count"><?= count($productosCatalogo) ?></strong> productos</span>
        </div>

        <div class="storefront-tools">
            <div class="storefront-filters" role="group" aria-label="Filtrar productos por categoría">
                <button class="storefront-filter is-active" type="button" data-category="todos" aria-pressed="true">Todos</button>
                <button class="storefront-filter" type="button" data-category="computadoras" aria-pressed="false">Computadoras</button>
                <button class="storefront-filter" type="button" data-category="componentes" aria-pressed="false">Componentes</button>
                <button class="storefront-filter" type="button" data-category="perifericos" aria-pressed="false">Periféricos</button>
                <button class="storefront-filter" type="button" data-category="software" aria-pressed="false">Software</button>
            </div>
            <div class="storefront-search">
                <label class="sr-only" for="storefront-search">Buscar productos</label>
                <input class="form-control" id="storefront-search" type="search" placeholder="Buscar en el catálogo..." autocomplete="off">
            </div>
        </div>

        <div class="storefront-grid" id="storefront-grid">
            <?php foreach ($productosCatalogo as $producto): ?>
                <article class="store-product"
                    data-category="<?= htmlspecialchars($producto['categoria'], ENT_QUOTES, 'UTF-8') ?>"
                    data-name="<?= htmlspecialchars(mb_strtolower($producto['nombre'] . ' ' . $producto['descripcion'], 'UTF-8'), ENT_QUOTES, 'UTF-8') ?>">
                    <div class="store-product-image">
                        <img
                            src="https://images.unsplash.com/<?= htmlspecialchars($producto['imagen'], ENT_QUOTES, 'UTF-8') ?>?auto=format&amp;fit=crop&amp;w=800&amp;q=80"
                            alt="<?= htmlspecialchars($producto['nombre'], ENT_QUOTES, 'UTF-8') ?>"
                            loading="lazy"
                            decoding="async">
                        <span class="store-product-tag"><?= htmlspecialchars($producto['etiqueta'], ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                    <div class="store-product-body">
                        <div class="store-product-category"><?= htmlspecialchars($producto['categoria'] === 'perifericos' ? 'Periféricos' : ucfirst($producto['categoria']), ENT_QUOTES, 'UTF-8') ?></div>
                        <h3><?= htmlspecialchars($producto['nombre'], ENT_QUOTES, 'UTF-8') ?></h3>
                        <p class="store-product-description"><?= htmlspecialchars($producto['descripcion'], ENT_QUOTES, 'UTF-8') ?></p>
                        <div class="store-product-footer">
                            <div class="store-product-price">
                                <small>Precio referencial</small>
                                <strong>S/ <?= number_format($producto['precio'], 2, '.', ',') ?></strong>
                            </div>
                            <span class="store-product-stock"><i class="fas fa-info-circle" aria-hidden="true"></i>Referencia</span>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
        <p class="storefront-empty" id="storefront-empty" hidden>No encontramos productos con esa búsqueda.</p>
        <p class="storefront-disclaimer">Precios e imágenes referenciales; confirmar disponibilidad antes de comprar.</p>
    </section>
</main>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const search = document.querySelector('#storefront-search');
        const filters = document.querySelectorAll('.storefront-filter');
        const products = document.querySelectorAll('.store-product');
        const count = document.querySelector('#product-count');
        const emptyState = document.querySelector('#storefront-empty');
        const showcaseSlides = document.querySelectorAll('.storefront-showcase-slide');
        const showcaseDots = document.querySelectorAll('.storefront-showcase-dot');
        const showcaseCurrent = document.querySelector('#showcase-current');
        let activeCategory = 'todos';
        let activeShowcase = 0;

        function showShowcaseSlide(index) {
            activeShowcase = (index + showcaseSlides.length) % showcaseSlides.length;
            showcaseSlides.forEach(function(slide, slideIndex) {
                const isActive = slideIndex === activeShowcase;
                slide.hidden = !isActive;
                slide.classList.toggle('is-active', isActive);
                slide.setAttribute('aria-hidden', isActive ? 'false' : 'true');
            });
            showcaseDots.forEach(function(dot, dotIndex) {
                const isActive = dotIndex === activeShowcase;
                dot.classList.toggle('is-active', isActive);
                dot.setAttribute('aria-pressed', isActive ? 'true' : 'false');
            });
            showcaseCurrent.textContent = String(activeShowcase + 1).padStart(2, '0');
        }

        function filterProducts() {
            const query = search.value.trim().toLocaleLowerCase('es');
            let visibleCount = 0;

            products.forEach(function(product) {
                const matchesCategory = activeCategory === 'todos' || product.dataset.category === activeCategory;
                const matchesSearch = product.dataset.name.includes(query);
                const isVisible = matchesCategory && matchesSearch;

                product.hidden = !isVisible;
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
                filterProducts();
            });
        });

        search.addEventListener('input', filterProducts);
        document.querySelector('#showcase-previous').addEventListener('click', function() {
            showShowcaseSlide(activeShowcase - 1);
        });
        document.querySelector('#showcase-next').addEventListener('click', function() {
            showShowcaseSlide(activeShowcase + 1);
        });
        showcaseDots.forEach(function(dot) {
            dot.addEventListener('click', function() {
                showShowcaseSlide(Number(dot.dataset.showcaseIndex));
            });
        });
    });
</script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
