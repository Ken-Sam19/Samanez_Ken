<?php require __DIR__ . '/../../layouts/header.php'; ?>

<style>
    .shop-categories {
        --category-ink: #17243b;
        --category-muted: #748198;
        --category-line: #e8edf4;
        padding: 12px 0 48px;
    }

    .shop-categories-hero {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        margin-bottom: 30px;
        padding: 38px 44px;
        border-radius: 16px;
        background:
            radial-gradient(circle at 88% 18%, rgba(84, 162, 255, .33), transparent 30%),
            linear-gradient(115deg, #102d62, #1753a9 65%, #2676d2);
        color: #fff;
    }

    .shop-categories-kicker {
        margin-bottom: 10px;
        color: #b7d7ff;
        font-size: .76rem;
        font-weight: 700;
        letter-spacing: .13em;
        text-transform: uppercase;
    }

    .shop-categories-hero h1 {
        margin-bottom: 10px;
        color: #fff;
        font-size: clamp(1.8rem, 3vw, 2.5rem);
        font-weight: 700;
    }

    .shop-categories-hero p {
        max-width: 620px;
        margin-bottom: 0;
        color: rgba(255, 255, 255, .82);
        line-height: 1.6;
    }

    .shop-categories-total {
        display: flex;
        flex: 0 0 150px;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        min-height: 120px;
        border: 1px solid rgba(255, 255, 255, .22);
        border-radius: 14px;
        background: rgba(255, 255, 255, .1);
        text-align: center;
        backdrop-filter: blur(8px);
    }

    .shop-categories-total strong {
        color: #fff;
        font-size: 2rem;
        line-height: 1;
    }

    .shop-categories-total span {
        margin-top: 8px;
        color: rgba(255, 255, 255, .8);
        font-size: .82rem;
    }

    .shop-categories-toolbar {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 18px;
        margin-bottom: 20px;
    }

    .shop-categories-toolbar h2 {
        margin-bottom: 5px;
        color: var(--category-ink);
        font-size: 1.45rem;
        font-weight: 700;
    }

    .shop-categories-toolbar p {
        margin-bottom: 0;
        color: var(--category-muted);
        font-size: .9rem;
    }

    .shop-categories-search {
        flex: 0 1 300px;
        min-width: 220px;
    }

    .shop-categories-search .form-control {
        height: 42px;
        border-color: var(--category-line);
        border-radius: 8px;
        box-shadow: none;
    }

    .shop-categories-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
    }

    .shop-category-card {
        position: relative;
        min-width: 0;
        padding: 22px;
        overflow: hidden;
        border: 1px solid var(--category-line);
        border-radius: 13px;
        background: #fff;
        box-shadow: 0 3px 14px rgba(23, 36, 59, .035);
        transition: border-color .2s ease, box-shadow .2s ease, transform .2s ease;
    }

    .shop-category-card:hover {
        transform: translateY(-3px);
        border-color: #cfdbed;
        box-shadow: 0 12px 28px rgba(23, 36, 59, .09);
    }

    .shop-category-card[hidden] {
        display: none;
    }

    .shop-category-card::after {
        position: absolute;
        top: -35px;
        right: -35px;
        width: 110px;
        height: 110px;
        border-radius: 50%;
        background: var(--category-tint);
        content: "";
    }

    .shop-category-top {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        margin-bottom: 22px;
    }

    .shop-category-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 52px;
        height: 52px;
        border-radius: 13px;
        background: var(--category-tint);
        color: var(--category-accent);
        font-size: 1.25rem;
    }

    .shop-category-state {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 9px;
        border-radius: 20px;
        background: #eef8f3;
        color: #328264;
        font-size: .72rem;
        font-weight: 600;
    }

    .shop-category-state i {
        font-size: .55rem;
    }

    .shop-category-card h3 {
        margin-bottom: 8px;
        color: var(--category-ink);
        font-size: 1.1rem;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    .shop-category-card p {
        min-height: 42px;
        margin-bottom: 18px;
        color: var(--category-muted);
        font-size: .87rem;
        line-height: 1.55;
    }

    .shop-categories-empty {
        padding: 36px 16px;
        border: 1px dashed #d7dfeb;
        border-radius: 12px;
        color: var(--category-muted);
        text-align: center;
    }

    .shop-categories-cta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        margin-top: 28px;
        padding: 22px 26px;
        border-radius: 12px;
        background: #f0f5fc;
    }

    .shop-categories-cta p {
        margin: 0;
        color: #40506a;
        font-weight: 600;
    }

    .shop-categories-cta a {
        flex: 0 0 auto;
        padding: 10px 15px;
        border-radius: 7px;
        background: #1d5fd0;
        color: #fff;
        font-size: .85rem;
        font-weight: 600;
        text-decoration: none;
    }

    .shop-categories-cta a:hover {
        background: #174eae;
    }

    @media (max-width: 991.98px) {
        .shop-categories-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 767.98px) {
        .shop-categories-hero {
            align-items: flex-start;
            padding: 30px 26px;
        }

        .shop-categories-total {
            flex-basis: 110px;
            min-height: 100px;
        }

        .shop-categories-toolbar {
            align-items: stretch;
            flex-direction: column;
            gap: 14px;
        }

        .shop-categories-search {
            flex: 1 1 auto;
            width: 100%;
        }
    }

    @media (max-width: 575.98px) {
        .shop-categories-hero {
            flex-direction: column;
            gap: 18px;
            padding: 26px 20px;
            border-radius: 12px;
        }

        .shop-categories-total {
            flex-basis: auto;
            flex-direction: row;
            justify-content: flex-start;
            gap: 10px;
            width: 100%;
            min-height: 0;
            padding: 12px 15px;
        }

        .shop-categories-total span {
            margin-top: 0;
        }

        .shop-categories-grid {
            grid-template-columns: 1fr;
            gap: 12px;
        }

        .shop-category-card {
            padding: 18px;
        }

        .shop-category-top {
            margin-bottom: 16px;
        }

        .shop-categories-cta {
            align-items: flex-start;
            flex-direction: column;
            padding: 20px;
        }
    }
</style>

<main class="shop-categories">
    <section class="shop-categories-hero" aria-labelledby="shop-categories-title">
        <div>
            <div class="shop-categories-kicker">Catálogo SIGI</div>
            <h1 id="shop-categories-title">Explora por categoría</h1>
            <p>Encuentra rápidamente los productos que buscas y descubre las categorías disponibles en nuestra tienda.</p>
        </div>
        <div class="shop-categories-total" aria-label="<?= count($categorias) ?> categorías activas">
            <strong><?= count($categorias) ?></strong>
            <span>Categorías activas</span>
        </div>
    </section>

    <section aria-labelledby="all-categories-title">
        <div class="shop-categories-toolbar">
            <div>
                <h2 id="all-categories-title">Todas las categorías</h2>
                <p>La lista se actualiza con las categorías activas del administrador.</p>
            </div>
            <?php if (!empty($categorias)): ?>
                <div class="shop-categories-search">
                    <label class="sr-only" for="shop-category-search">Buscar categorías</label>
                    <input class="form-control" id="shop-category-search" type="search" placeholder="Buscar categoría..." autocomplete="off">
                </div>
            <?php endif; ?>
        </div>

        <?php if (!empty($categorias)): ?>
            <?php
            $paletaCategorias = [
                ['accent' => '#1d5fd0', 'tint' => '#eaf2ff'],
                ['accent' => '#0c8b78', 'tint' => '#e7f7f3'],
                ['accent' => '#7354c9', 'tint' => '#f0ebff'],
                ['accent' => '#d17b19', 'tint' => '#fff3e3'],
                ['accent' => '#d24f6a', 'tint' => '#fff0f3'],
            ];
            ?>
            <div class="shop-categories-grid" id="shop-categories-grid">
                <?php foreach ($categorias as $indice => $categoria):
                    $nombre = (string)($categoria['nombre'] ?? '');
                    $descripcion = trim((string)($categoria['descripcion'] ?? ''));
                    $nombreNormalizado = mb_strtolower($nombre, 'UTF-8');
                    $icono = 'fas fa-layer-group';

                    if (strpos($nombreNormalizado, 'comput') !== false || strpos($nombreNormalizado, 'laptop') !== false || strpos($nombreNormalizado, 'tecnolog') !== false) {
                        $icono = 'fas fa-laptop';
                    } elseif (strpos($nombreNormalizado, 'component') !== false || strpos($nombreNormalizado, 'hardware') !== false) {
                        $icono = 'fas fa-microchip';
                    } elseif (strpos($nombreNormalizado, 'perif') !== false || strpos($nombreNormalizado, 'accesor') !== false) {
                        $icono = 'fas fa-keyboard';
                    } elseif (strpos($nombreNormalizado, 'software') !== false || strpos($nombreNormalizado, 'sistema') !== false) {
                        $icono = 'fas fa-code';
                    } elseif (strpos($nombreNormalizado, 'red') !== false || strpos($nombreNormalizado, 'conect') !== false) {
                        $icono = 'fas fa-network-wired';
                    } elseif (strpos($nombreNormalizado, 'hogar') !== false || strpos($nombreNormalizado, 'casa') !== false) {
                        $icono = 'fas fa-home';
                    } elseif (strpos($nombreNormalizado, 'mascot') !== false) {
                        $icono = 'fas fa-paw';
                    } elseif (strpos($nombreNormalizado, 'contenedor') !== false) {
                        $icono = 'fas fa-boxes';
                    }

                    $colores = $paletaCategorias[$indice % count($paletaCategorias)];
                    $textoCategoria = $descripcion !== '' ? $descripcion : 'Encuentra equipos y soluciones disponibles en esta categoría.';
                ?>
                    <article class="shop-category-card"
                        style="--category-accent: <?= $colores['accent'] ?>; --category-tint: <?= $colores['tint'] ?>;"
                        data-name="<?= htmlspecialchars(mb_strtolower($nombre . ' ' . $textoCategoria, 'UTF-8'), ENT_QUOTES, 'UTF-8') ?>">
                        <div class="shop-category-top">
                            <span class="shop-category-icon"><i class="<?= htmlspecialchars($icono, ENT_QUOTES, 'UTF-8') ?>" aria-hidden="true"></i></span>
                            <span class="shop-category-state"><i class="fas fa-circle" aria-hidden="true"></i> Activa</span>
                        </div>
                        <h3><?= htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8') ?></h3>
                        <p><?= htmlspecialchars($textoCategoria, ENT_QUOTES, 'UTF-8') ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
            <p class="shop-categories-empty" id="shop-categories-empty" hidden>No encontramos categorías con esa búsqueda.</p>
        <?php else: ?>
            <div class="shop-categories-empty" role="status">
                Aún no hay categorías activas. Cuando agregues o actives categorías en el administrador, aparecerán aquí.
            </div>
        <?php endif; ?>
    </section>

    <div class="shop-categories-cta">
        <p>¿Buscas algo para tu equipo? Explora todos los productos de la tienda.</p>
        <a href="<?= BASE_URL ?>/tienda">Ir al catálogo <i class="fas fa-arrow-right ml-1" aria-hidden="true"></i></a>
    </div>
</main>

<?php if (!empty($categorias)): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const search = document.querySelector('#shop-category-search');
            const categories = document.querySelectorAll('.shop-category-card');
            const emptyState = document.querySelector('#shop-categories-empty');

            search.addEventListener('input', function() {
                const query = search.value.trim().toLocaleLowerCase('es');
                let visibleCount = 0;

                categories.forEach(function(category) {
                    const isVisible = category.dataset.name.includes(query);
                    category.hidden = !isVisible;
                    if (isVisible) visibleCount++;
                });

                emptyState.hidden = visibleCount > 0;
            });
        });
    </script>
<?php endif; ?>

<?php require __DIR__ . '/../../layouts/footer.php'; ?>
