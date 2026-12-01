<?php
// Relaunch v01 – Suche. Serverseitig per GET (?q=…), funktioniert ohne JavaScript; Logik in v01/includes/search.php.
// Ergebnisseiten nie indexieren: auch nach dem Livegang 'noindex' behalten (dann 'noindex,follow').
$metaTitle = 'Suche | Prof. Dr. Lisa Yashodhara Haller';
$metaDesc  = 'Die Website von Prof. Dr. Lisa Yashodhara Haller durchsuchen: Seiten, Forschungsprojekte, Publikationen, Lehre, Vorträge und Medienbeiträge.';
$navActive = 'suche';
$robots    = 'noindex,nofollow';

$q = isset($_GET['q']) && is_string($_GET['q']) ? trim(mb_substr(mb_scrub($_GET['q'], 'UTF-8'), 0, 100)) : '';
$navSearch = $q; // Suchfeld in der Navigation vorbelegen

require dirname(__DIR__) . '/includes/header.php';
require dirname(__DIR__) . '/includes/search.php';

$e = static fn(string $s): string => htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
$terms  = $q === '' ? [] : v01_search_terms($q);
$groups = $terms ? v01_search_run($terms) : [];
$total  = array_sum(array_map('count', $groups));
$maxPerGroup = 25;
?>
<section class="v01-pagehead v01-pagehead--simple v01-pagehead--legal">
    <div class="v01-container v01-pagehead__inner v01-pagehead__inner--simple">
        <?= v01_breadcrumb([['Suche']]) ?>
        <p class="v01-eyebrow">Suche</p>
        <h1 class="v01-h1 v01-h1--page">Website durchsuchen</h1>
        <form class="v01-searchform" role="search" aria-label="Suche" action="<?= v01_url('suche') ?>" method="get">
            <label class="v01-searchform__label" for="v01-search-q">Suchbegriff</label>
            <div class="v01-searchform__row">
                <input class="v01-searchform__input" id="v01-search-q" type="search" name="q" value="<?= $e($q) ?>" maxlength="100" autocomplete="off" enterkeyhint="search" aria-describedby="v01-search-hint"<?= $q === '' ? ' autofocus' : '' ?>>
                <button class="v01-btn v01-btn--primary v01-searchform__btn" type="submit">
                    <svg class="v01-icon" aria-hidden="true" focusable="false" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0"></path><path d="M21 21l-6 -6"></path></svg>
                    Suchen
                </button>
            </div>
            <p class="v01-searchform__hint" id="v01-search-hint">Durchsucht Seiten, Forschungsprojekte, Publikationen, Lehrveranstaltungen, Vorträge und Medienbeiträge. Bei mehreren Wörtern werden Einträge gezeigt, die alle Wörter enthalten.</p>
        </form>
    </div>
</section>

<?php if ($q !== '') : ?>
<section class="v01-section v01-section--lined-top v01-section--search">
    <div class="v01-container v01-stack v01-stack--l">
        <?php if (!$terms) : ?>
        <p class="v01-search__status">Bitte geben Sie mindestens zwei Buchstaben ein.</p>
        <?php elseif ($total === 0) : ?>
        <div class="v01-search__empty">
            <p class="v01-search__status">Keine Treffer für „<?= $e($q) ?>“.</p>
            <p>Versuchen Sie ein anderes oder kürzeres Wort, oder sehen Sie direkt auf den Seiten nach:</p>
            <ul class="v01-search__pages">
                <?php foreach (['profil' => 'Profil', 'forschung' => 'Forschung', 'publikationen' => 'Publikationen', 'lehre' => 'Lehre', 'vortraege' => 'Vorträge', 'medien' => 'Medien', 'kontakt' => 'Kontakt'] as $key => $label) : ?>
                <li><a class="v01-link" href="<?= v01_url($key) ?>"><?= $label ?> <?= v01_arrow() ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php else : ?>
        <p class="v01-search__status"><strong><?= $total ?> Treffer</strong> für „<?= $e($q) ?>“</p>
        <?php foreach ($groups as $key => $hits) : ?>
        <section class="v01-results" aria-labelledby="v01-results-<?= $key ?>">
            <h2 class="v01-h2 v01-h2--md" id="v01-results-<?= $key ?>"><?= $e(V01_SEARCH_GROUPS[$key]) ?> <span class="v01-results__n">(<?= count($hits) ?>)</span></h2>
            <ol class="v01-results__list">
                <?php foreach (array_slice($hits, 0, $maxPerGroup) as $h) : $snip = v01_search_snippet($h['text'], $terms); ?>
                <li class="v01-result">
                    <?php if ($h['meta'] !== '') : ?><p class="v01-result__meta"><?= $e($h['meta']) ?></p><?php endif; ?>
                    <h3 class="v01-result__title"><a href="<?= $e($h['url']) ?>"><?= v01_search_mark($h['title'], $terms) ?></a></h3>
                    <?php if ($snip !== '') : ?><p class="v01-result__text"><?= $snip ?></p><?php endif; ?>
                    <?php if ($h['ext'] !== '') : ?>
                    <a class="v01-result__ext" href="<?= $e($h['ext']) ?>" target="_blank" rel="noopener noreferrer">Zur Quelle <?= v01_arrow('up-right') ?><span class="v01-sr"> (öffnet in neuem Tab): <?= $e($h['title']) ?></span></a>
                    <?php endif; ?>
                </li>
                <?php endforeach; ?>
            </ol>
            <?php if (count($hits) > $maxPerGroup) : ?>
            <p class="v01-results__more">Weitere <?= count($hits) - $maxPerGroup ?> Treffer in diesem Bereich. Mit einem zusätzlichen Suchwort grenzen Sie die Ergebnisse ein.</p>
            <?php endif; ?>
        </section>
        <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>
<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
