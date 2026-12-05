<?php
// Relaunch v01 – Startseite. Inhalte aus /index.php, /about/index.php und /courses/index.php, Layout aus dem Entwurf.
// Reihenfolge nach Lisa (03.12./05.12.2026): Text mit Porträt, Publikationen, Lehre, Vorträge, Medien, Projekte, Aktuelles, „Brücken bauen“.
$metaTitle = 'Prof. Dr. Lisa Yashodhara Haller – Sozialpolitik, Soziale Dienste, Elternschaft';
$metaDesc  = 'Professorin für Sozialpolitik, Ökonomie sozialer Einrichtungen und sozialer Dienste an der Hochschule Neubrandenburg. Forschung, Lehre und Beratung zu Sozialpolitik, Familien- und Geschlechterverhältnissen.';
$navActive = '';
require __DIR__ . '/includes/header.php';

$e = static fn(string $s): string => htmlspecialchars($s, ENT_QUOTES, 'UTF-8');

// Ausgewählte Bücher (wie im Abschnitt „Publikationen“ auf /about/)
$buecher = [
    ['2026', 'Familie, Sorge und Recht', 'Theoretische und empirische Verhältnisbestimmungen', 'transcript', 'https://doi.org/10.14361/9783839473696'],
    ['2024', 'Materialistischer Feminismus', 'Gegenwartsanalysen zu Geschlecht im Kapitalismus', 'Campus', 'https://www.campus.de/e-books/wissenschaft/soziologie/materialistischer_feminismus-18348.html'],
    ['2023', 'materializing feminism', 'Positionierungen zu Ökonomie, Staat und Identität', 'Unrast', 'https://unrast-verlag.de/produkt/materializing-feminism/'],
    ['2022', 'Handbuch Feministische Perspektiven auf Elternschaft', '', 'Barbara Budrich', 'https://shop.budrich.de/produkt/handbuch-feministische-perspektiven-auf-elternschaft/'],
    ['2018', 'Elternschaft im Kapitalismus', 'Staatliche Einflussfaktoren auf die Arbeitsteilung junger Eltern', 'Campus', 'https://www.campus.de/buecher-campus-verlag/wissenschaft/soziologie/elternschaft_im_kapitalismus-14263.html'],
    ['2012', 'Wechselverhältnisse im Wohlfahrtsstaat', 'Dynamiken gesellschaftlicher Justierungsprozesse', 'Westfälisches Dampfboot', 'https://www.dampfboot-verlag.de/shop/artikel/wechselverhaeltnisse-im-wohlfahrtsstaat'],
];
// Cover und Sprungadresse aus v01/data/publications.php (über den Verlagslink zugeordnet).
// Die Bücher verlinken auf ihren Eintrag auf /publications/ (wird dort aufgeklappt); ohne 'id' weiter direkt zum Verlag.
$bookCovers = [];
$bookIds = [];
foreach (require __DIR__ . '/data/publications.php' as $p) {
    if ($p['type'] !== 'buch') { continue; }
    if (!empty($p['cover'])) { $bookCovers[$p['href']] = '/images/v01/publications/' . $p['cover'] . '.webp'; }
    if (!empty($p['id'])) { $bookIds[$p['href']] = $p['id']; }
}

// Aktuelle Lehre, derzeit WiSe 2026/27 (Titel ohne Gruppenangabe, Reihenfolge wie auf /courses/, Lisa 03.12.2026).
// Im Abschnitt selbst keine Jahreszahlen nennen (Nutzer, 05.12.2026).
$lehre = [
    ['Vorlesung', 'Grundlagen der Sozialpolitik'],
    ['Seminar', 'Forschungswerkstatt: Sozialarbeiter als Akteure der Familienpolitik'],
    ['Seminar', 'Projektwerkstatt: Gewerkschaftliche Organisierung in der Sozialen Arbeit'],
    ['Übung', 'Kapitalismus, Sozialpolitik und die Mandate Sozialer Arbeit'],
    ['Übung', 'Soziale Arbeit als Sprachrohr sozialer Bewegungen'],
];

// Vorträge: die vier neuesten Einträge aus v01/data/events.php (dort neueste zuerst)
$events = require __DIR__ . '/data/events.php';
$eventsLatest = array_slice($events, 0, 4);
$evIcons = [
    'vortrag'  => '<path d="M9 2m0 3a3 3 0 0 1 3 -3h0a3 3 0 0 1 3 3v5a3 3 0 0 1 -3 3h0a3 3 0 0 1 -3 -3z"></path><path d="M5 10a7 7 0 0 0 14 0"></path><path d="M8 21l8 0"></path><path d="M12 17l0 4"></path>',
    'workshop' => '<path d="M9 7m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0"></path><path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path><path d="M21 21v-2a4 4 0 0 0 -3 -3.85"></path>',
];

// Projekte: Themen-Kästen wie auf /projects/, hier nur der erste Satz
$schwerpunkte = require __DIR__ . '/data/focus.php';
$firstSentence = static fn(string $s): string => preg_split('/(?<=[?.!])\s+/u', $s, 2)[0];

// Aktuelles (Meldungen wie auf der alten Startseite; neueste zuerst). 'tone': 'red' oder 'petrol'
$meldungen = [
    [
        'tone' => 'red', 'label' => 'Publikation', 'date' => '2026-11-15', 'dateText' => '15.11.2026',
        'title' => 'Geld, Geschlecht und soziale Sicherung',
        'text'  => 'Schwerpunktheft des Deutschen Vereins: wie familienpolitische Entscheidungen seit 2006 Sorgearbeit und finanzielle Absicherung prägen.',
        'link'  => 'Zur Veröffentlichung',
        'href'  => 'https://www.deutscher-verein.de/shop/produktdetail/archiv-42026-20-jahre-siebter-familienbericht-familienpolitik-auf-dem-pruefstand/',
    ],
    [
        'tone' => 'red', 'label' => 'Fachartikel', 'date' => '2026-07-22', 'dateText' => '22.07.2026',
        'title' => 'Wenn Recht Mütter adressiert',
        'text'  => 'In Sozial Extra: wie geschlechtsneutral formuliertes Recht in der Elternberatung geschlechtsspezifisch umgesetzt wird.',
        'link'  => 'Zum Beitrag',
        'href'  => 'https://doi.org/10.1007/s12054-026-00890-9',
    ],
    [
        'tone' => 'petrol', 'label' => 'Medien · Radio', 'date' => '2026-05-26', 'dateText' => '26.05.2026',
        'title' => 'Familienpolitik und sinkende Geburtenzahlen',
        'text'  => 'SWR Kultur Forum „Babyflaute statt Kindersegen“, mit Matthias Dantlgraber und Katharina Spieß.',
        'link'  => 'Zum Radiogespräch',
        'href'  => 'https://www.ardsounds.de/episode/urn:ard:episode:d8086fa3e4980ca7/',
    ],
    [
        'tone' => 'red', 'label' => 'Buch · Open Access', 'date' => '2026-03-11', 'dateText' => '11.03.2026',
        'title' => 'Familie, Sorge und Recht',
        'text'  => 'Sammelband zu den Wechselverhältnissen von familialen Lebensformen, Sorge und Recht. Frei zugänglich bei transcript.',
        'link'  => 'Zum Buch',
        'href'  => 'https://doi.org/10.14361/9783839473696',
    ],
];
?>
<section class="v01-hero">
    <div class="v01-container v01-hero__inner">
        <div class="v01-hero__text">
            <p class="v01-eyebrow">Sozialpolitik · Soziale Dienste · Elternschaft</p>
            <h1 class="v01-h1 v01-name">Prof. Dr. Lisa Yashodhara Haller</h1>
            <p class="v01-lead">Professorin für Sozialpolitik, Ökonomie sozialer Einrichtungen und sozialer Dienste. Sie forscht, lehrt und berät zu Sozialpolitik, der Ökonomie sozialer Dienste sowie zu Familien- und Geschlechterverhältnissen.</p>
            <div class="v01-hero__actions">
                <a class="v01-btn v01-btn--primary" href="<?= v01_url('publikationen') ?>">Publikationen <?= v01_arrow() ?></a>
            </div>
        </div>
        <figure class="v01-hero__figure">
            <picture>
                <source type="image/webp" srcset="/images/v01/hero-lisa-haller.webp">
                <img src="/images/v01/hero-lisa-haller.jpg" width="1313" height="1641" alt="Porträt von Lisa Yashodhara Haller" fetchpriority="high">
            </picture>
        </figure>
    </div>
</section>

<section class="v01-section v01-section--beige v01-section--lined">
    <div class="v01-container v01-stack v01-stack--m">
        <div class="v01-section__head">
            <h2 class="v01-h2">Ausgewählte Bücher</h2>
            <a class="v01-link" href="<?= v01_url('publikationen') ?>">Alle Publikationen <?= v01_arrow() ?></a>
        </div>
        <ul class="v01-books">
            <?php foreach ($buecher as $b) : $bookId = $bookIds[$b[4]] ?? null; ?>
            <li>
                <a class="v01-books__row v01-books__row--cover" href="<?= $e($bookId !== null ? v01_url('publikationen') . '#' . $bookId : $b[4]) ?>"<?= $bookId === null ? ' target="_blank" rel="noopener noreferrer"' : '' ?>>
                    <img class="v01-books__cover" src="<?= $e($bookCovers[$b[4]] ?? '/images/v01/publications/default.svg') ?>" width="48" height="68" alt="" loading="lazy">
                    <span class="v01-books__year"><?= $b[0] ?></span>
                    <span class="v01-books__main">
                        <span class="v01-books__title"><?= $e($b[1]) ?></span>
                        <?php if ($b[2] !== '') : ?><span class="v01-books__sub"><?= $e($b[2]) ?></span><?php endif; ?>
                    </span>
                    <span class="v01-books__publisher"><?= $e($b[3]) ?><?php if ($bookId === null) : ?><span class="v01-sr"> (öffnet in neuem Tab)</span><?php endif; ?></span>
                </a>
            </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>

<section class="v01-section v01-section--gold">
    <div class="v01-container v01-teaching">
        <div class="v01-teaching__text">
            <p class="v01-eyebrow v01-eyebrow--gold">Lehre · Für Studierende</p>
            <h2 class="v01-h2">Aktuelle Lehre</h2>
            <p class="v01-teaching__lead">An der Hochschule Neubrandenburg lehrt Lisa Yashodhara Haller Sozialpolitik und Ökonomie sozialer Dienste, in Vorlesungen, Übungen sowie Forschungs- und Projektwerkstätten. Dazu kommen Gastvorträge und Ringvorlesungen an anderen Hochschulen. Auf der Seite Lehre finden Sie alle aktuellen Lehrveranstaltungen, die Gastvorträge und Ringvorlesungen sowie ihre frühere Lehre.</p>
            <div class="v01-teaching__links">
                <a class="v01-link" href="<?= v01_url('lehre') ?>">Zur Lehre <?= v01_arrow() ?></a>
            </div>
        </div>
        <ul class="v01-courses">
            <?php foreach ($lehre as $l) : ?>
            <li class="v01-courses__item">
                <span class="v01-courses__type"><?= $e($l[0]) ?></span>
                <span class="v01-courses__title"><?= $e($l[1]) ?></span>
            </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>

<section class="v01-section">
    <div class="v01-container v01-stack v01-stack--m">
        <div class="v01-section__head">
            <h2 class="v01-h2">Vorträge und Workshops</h2>
            <a class="v01-link" href="<?= v01_url('vortraege') ?>">Alle <?= count($events) ?> Veranstaltungen <?= v01_arrow() ?></a>
        </div>
        <ol class="v01-evlist v01-evlist--home">
            <?php foreach ($eventsLatest as $ev) : ?>
            <li class="v01-ev">
                <span class="v01-ev__icon"><svg aria-hidden="true" focusable="false" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><?= $evIcons[$ev['type']] ?></svg></span>
                <div class="v01-ev__body">
                    <p class="v01-ev__meta"><span class="v01-ev__type"><?= $ev['type'] === 'workshop' ? 'Workshop' : 'Vortrag' ?></span><time datetime="<?= $e(substr($ev['d'], 3) . '-' . substr($ev['d'], 0, 2)) ?>"><?= $e($ev['d']) ?></time></p>
                    <p class="v01-ev__title"><?= $e($ev['title']) ?></p>
                    <p class="v01-ev__org"><?= $e($ev['org']) ?></p>
                </div>
            </li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>

<?php require __DIR__ . '/includes/media-teaser.php'; ?>

<section class="v01-section v01-section--beige v01-section--lined">
    <div class="v01-container v01-stack v01-stack--xl">
        <div class="v01-section__head">
            <h2 class="v01-h2 v01-h2--wide">Von theoriegeleiteter Grundlagenforschung bis zur Praxisforschung</h2>
            <a class="v01-link" href="<?= v01_url('forschung') ?>">Alle Projekte <?= v01_arrow() ?></a>
        </div>
        <ol class="v01-focus">
            <?php foreach ($schwerpunkte as $i => $s) : ?>
            <li class="v01-focus__item">
                <span class="v01-focus__no" aria-hidden="true"><?= sprintf('%02d', $i + 1) ?></span>
                <h3 class="v01-h3"><?= $e($s[0]) ?></h3>
                <p><?= $e($firstSentence($s[1])) ?></p>
            </li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>

<section class="v01-section">
    <div class="v01-container v01-stack v01-stack--l">
        <div class="v01-section__head">
            <h2 class="v01-h2">Aktuelles</h2>
        </div>
        <div class="v01-news">
            <?php foreach ($meldungen as $m) : ?>
            <article class="v01-news__item v01-news__item--<?= $m['tone'] ?>">
                <p class="v01-news__meta"><span class="v01-news__label"><?= $e($m['label']) ?></span> <time datetime="<?= $m['date'] ?>"><?= $m['dateText'] ?></time></p>
                <h3 class="v01-h3 v01-h3--serif"><?= $e($m['title']) ?></h3>
                <p class="v01-news__text"><?= $e($m['text']) ?></p>
                <a class="v01-news__link" href="<?= $e($m['href']) ?>" target="_blank" rel="noopener noreferrer"><?= $e($m['link']) ?><span class="v01-sr"> (öffnet in neuem Tab)</span></a>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="v01-section v01-section--petrol">
    <div class="v01-container v01-profile">
        <div class="v01-profile__media">
            <h2 class="v01-h2 v01-profile__slogan">Brücken bauen</h2>
            <img class="v01-profile__img" src="/images/v01/profil-lisa-haller.webp" width="500" height="620" loading="lazy" alt="Lisa Yashodhara Haller zwischen zwei Säulen">
        </div>
        <div class="v01-profile__text">
            <p class="v01-eyebrow v01-eyebrow--light">About</p>
            <blockquote class="v01-quote">„Eigentlich können wir leben, wie wir wollen! Und dennoch unterliegen unsere Entscheidungen einer sozialstaatlichen Steuerung.“</blockquote>
            <p class="v01-profile__lead">Seit März 2025 ist Lisa Yashodhara Haller Professorin am Fachbereich Soziale Arbeit, Bildung und Erziehung der Hochschule Neubrandenburg. Sie forscht seit 2007 im Bereich der Grundlagen-, Praxis- und Transferforschung.</p>
            <a class="v01-link v01-link--light" href="<?= v01_url('profil') ?>">Mehr über mich <?= v01_arrow() ?></a>
        </div>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
