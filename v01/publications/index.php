<?php
// Relaunch v01 – Publikationen. Daten: v01/data/publications.php (aus publications/index.php), Layout aus dem Entwurf.
// Alle Einträge stehen serverseitig im HTML; Suche und Filter (js/v01-publications.js) sind nur eine Ergänzung.
$metaTitle = 'Publikationen | Prof. Dr. Lisa Yashodhara Haller';
$metaDesc  = 'Veröffentlichungen, Bücher und Beiträge zum Thema Geschlechterpolitik von Prof. Dr. Lisa Yashodhara Haller.';
$ogImg     = 'og_publikationen.jpg';
$navActive = 'publikationen';
require dirname(__DIR__) . '/includes/header.php';

$pubs = require dirname(__DIR__) . '/data/publications.php';
$e = static fn(string $s): string => htmlspecialchars($s, ENT_QUOTES, 'UTF-8');

$typeLabel = ['buch' => 'Buch', 'beitrag' => 'Beitrag', 'transfer' => 'Transfer', 'rezension' => 'Rezension', 'bericht' => 'Tagungsbericht'];
$chips = ['alle' => 'Alle', 'buch' => 'Bücher', 'beitrag' => 'Beiträge', 'transfer' => 'Transfer', 'rezension' => 'Rezensionen', 'bericht' => 'Tagungsberichte'];

// Cover (images/v01/publications/<cover>.webp) oder Standardbild
$coverSrc = static fn(array $p): string => !empty($p['cover']) ? '/images/v01/publications/' . $p['cover'] . '.webp' : '/images/v01/publications/default.svg';

$counts = ['alle' => count($pubs)];
foreach ($pubs as $p) { $counts[$p['type']] = ($counts[$p['type']] ?? 0) + 1; }

// Bücher-Kacheln: Kurzangaben je Buch (Verlag · Jahr), Reihenfolge wie in den Daten
$buchMeta = [
    'https://doi.org/10.14361/9783839473696' => 'transcript',
    'https://www.campus.de/e-books/wissenschaft/soziologie/materialistischer_feminismus-18348.html' => 'Campus',
    'https://unrast-verlag.de/produkt/materializing-feminism/' => 'Unrast, 3. Auflage',
    'https://shop.budrich.de/produkt/handbuch-feministische-perspektiven-auf-elternschaft/' => 'Barbara Budrich',
    'https://www.campus.de/buecher-campus-verlag/wissenschaft/soziologie/elternschaft_im_kapitalismus-14263.html' => 'Campus',
    'https://www.dampfboot-verlag.de/shop/artikel/wechselverhaeltnisse-im-wohlfahrtsstaat' => 'Westfälisches Dampfboot',
];
$buecher = [];
foreach ($pubs as $p) {
    if ($p['type'] !== 'buch') { continue; }
    // Haupttitel und Untertitel trennen (erster ". " oder " – ")
    $parts = preg_split('/\.\s+|\s+–\s+/u', $p['title'], 2);
    $buecher[] = [
        'kind'   => str_contains($p['authors'], 'Hrsg') ? 'Herausgabe' : 'Monografie',
        'title'  => $parts[0],
        'sub'    => $parts[1] ?? '',
        'meta'   => ($buchMeta[$p['href']] ?? $p['source']) . ' · ' . $p['y'],
        'href'   => !empty($p['id']) ? '#' . $p['id'] : $p['href'], // Sprung zum Eintrag unten (wird dort aufgeklappt), sonst Verlag
        'ext'    => empty($p['id']),
        'oa'     => !empty($p['oa']),
        'cover'  => $coverSrc($p),
    ];
}

// Nach Jahr gruppieren (Reihenfolge der Daten bleibt erhalten)
$byYear = [];
foreach ($pubs as $p) { $byYear[$p['y']][] = $p; }
?>
<section class="v01-pagehead v01-pagehead--simple">
    <div class="v01-container v01-pagehead__inner v01-pagehead__inner--simple">
        <?= v01_breadcrumb([['Publikationen']]) ?>
        <p class="v01-eyebrow">Forschung</p>
        <h1 class="v01-h1 v01-h1--page">Publikationen</h1>
        <p class="v01-lead v01-lead--wide">Bücher, Beiträge in Fachzeitschriften und Sammelbänden, Policy Paper und Transfertexte, Rezensionen und Tagungsberichte seit 2009.</p>
    </div>
</section>

<section class="v01-section v01-section--beige v01-section--lined v01-section--compact">
    <div class="v01-container v01-stack v01-stack--m">
        <h2 class="v01-h2 v01-h2--md">Bücher</h2>
        <ul class="v01-bookcards">
            <?php foreach ($buecher as $b) : ?>
            <li>
                <a class="v01-bookcard v01-bookcard--cover" href="<?= $e($b['href']) ?>"<?= $b['ext'] ? ' target="_blank" rel="noopener noreferrer"' : '' ?>>
                    <img class="v01-bookcard__cover" src="<?= $e($b['cover']) ?>" width="104" height="147" alt="" loading="lazy">
                    <span class="v01-bookcard__text">
                        <span class="v01-bookcard__labels"><span class="v01-bookcard__kind"><?= $b['kind'] ?></span><?php if ($b['oa']) : ?><span class="v01-bookcard__oa">Open Access</span><?php endif; ?></span>
                        <span class="v01-bookcard__title"><?= $e($b['title']) ?><?php if ($b['ext']) : ?><span class="v01-sr"> (öffnet in neuem Tab)</span><?php endif; ?></span>
                        <?php if ($b['sub'] !== '') : ?><span class="v01-bookcard__sub"><?= $e($b['sub']) ?></span><?php endif; ?>
                        <span class="v01-bookcard__meta"><?= $e($b['meta']) ?></span>
                    </span>
                </a>
            </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>

<section class="v01-section v01-section--tall v01-pubs" id="alle-publikationen">
    <div class="v01-container v01-stack v01-stack--m">
        <div class="v01-section__head">
            <h2 class="v01-h2 v01-h2--md">Alle Publikationen</h2>
            <p class="v01-pubs__count" id="v01-pub-count" aria-live="polite"><?= $counts['alle'] ?> Einträge</p>
        </div>

        <div class="v01-pubtools v01-jsonly">
            <div class="v01-pubtools__search">
                <label for="v01-pub-search">Suche in Titel, Autor*innen und Quelle</label>
                <input id="v01-pub-search" type="search" placeholder="z. B. Unterhaltsrecht, Elterngeld, Campus" autocomplete="off">
            </div>
            <div class="v01-chips" role="group" aria-label="Nach Art filtern">
                <?php foreach ($chips as $key => $label) : ?>
                <button class="v01-chip" type="button" data-filter="<?= $key ?>" aria-pressed="<?= $key === 'alle' ? 'true' : 'false' ?>"><?= $label ?> <span class="v01-chip__n"><?= $counts[$key] ?? 0 ?></span></button>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="v01-pubyears">
            <?php foreach ($byYear as $year => $items) : ?>
            <div class="v01-pubyear">
                <h3 class="v01-pubyear__year"><?= $year ?></h3>
                <ol class="v01-publist">
                    <?php foreach ($items as $p) :
                        $line = $p['authors'] . ' (' . $p['y'] . ')' . ($p['source'] !== '' ? '. ' . $p['source'] : '');
                        $cite = $p['authors'] . ' (' . $p['y'] . '): ' . rtrim($p['title'], '.') . '.' . ($p['source'] !== '' ? ' ' . rtrim($p['source'], '.') . '.' : '');
                    ?>
                    <li class="v01-pub"<?= !empty($p['id']) ? ' id="' . $e($p['id']) . '"' : '' ?> data-type="<?= $p['type'] ?>" data-search="<?= $e(mb_strtolower($p['authors'] . ' ' . $p['title'] . ' ' . $p['source'] . ' ' . $p['y'] . ' ' . $typeLabel[$p['type']])) ?>">
                        <?php // Aufklappbar (details/summary, ohne JavaScript nutzbar): zu = kleines Cover, Art, Titel, Kurzangabe; offen = großes Cover, Literaturangabe, Link, Zitieren ?>
                        <details class="v01-pub__details">
                            <summary class="v01-pub__summary">
                                <img class="v01-pub__cover<?= empty($p['cover']) ? ' v01-pub__cover--default' : '' ?>" src="<?= $e($coverSrc($p)) ?>" width="48" height="68" alt="" loading="lazy">
                                <span class="v01-pub__body">
                                    <span class="v01-pub__labels"><span class="v01-pub__type v01-pub__type--<?= $p['type'] ?>"><?= $typeLabel[$p['type']] ?></span><?php if (!empty($p['oa'])) : ?><span class="v01-pub__oa">Open Access</span><?php endif; ?></span>
                                    <span class="v01-pub__title"><?= $e($p['title']) ?></span>
                                    <span class="v01-pub__cite"><?= $e($line) ?></span>
                                </span>
                                <span class="v01-pub__sign" aria-hidden="true"></span>
                            </summary>
                            <div class="v01-pub__more">
                                <img class="v01-pub__cover-large" src="<?= $e($coverSrc($p)) ?>" width="104" height="147" alt="" loading="lazy">
                                <div class="v01-pub__detail">
                                    <p class="v01-pub__reflabel">Literaturangabe</p>
                                    <p class="v01-pub__ref" data-cite="<?= $e($cite) ?>"><?= $e($cite) ?></p>
                                    <div class="v01-pub__actions">
                                        <?php if ($p['href'] !== '') : ?>
                                        <a class="v01-btn v01-btn--ghost v01-pub__btn" href="<?= $e($p['href']) ?>" target="_blank" rel="noopener noreferrer">Zur Publikation <?= v01_arrow('up-right') ?><span class="v01-sr"> (öffnet in neuem Tab): <?= $e($p['title']) ?></span></a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </details>
                    </li>
                    <?php endforeach; ?>
                </ol>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="v01-pubnone" id="v01-pub-none" hidden>
            <p class="v01-pubnone__title">Keine Publikationen gefunden.</p>
            <p>Versuchen Sie einen anderen Suchbegriff oder setzen Sie die Filter zurück.</p>
            <button class="v01-btn v01-btn--ghost" type="button" id="v01-pub-reset">Filter zurücksetzen</button>
        </div>
    </div>
</section>

<script src="<?= asset('/js/v01-publications.js') ?>" defer></script>
<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
