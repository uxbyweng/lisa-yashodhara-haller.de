<?php
/**
 * Relaunch v01 – Petrol-Abschnitt „Zum Anschauen und Reinhören“ (je vier Videos und Audios).
 * Eingebunden auf der Startseite und auf About. Lisa liefert bald neuen Stoff (Mail 03.12.2026): dann hier tauschen.
 * [Titel, Meta, URL] – YouTube-Links mit Startzeit wie im bisherigen Einbettungscode.
 */
$mediaTeaser = [
    ['Video', 'play', [
        ['Reformpläne zum Unterhaltsrecht: „Rechtssystematisch hoch problematisch“', '08/2023 · phoenix', 'https://www.youtube.com/watch?v=xYONhjKnKkU&t=1s'],
        ['Debatte: Was ist materialistischer Feminismus?', '05/2023 · IfS Institut für Sozialforschung Frankfurt am Main', 'https://www.youtube.com/watch?v=OfS2OH6KJjI&t=1s'],
        ['Streitgespräch: Ökonomie. Subjektivierung. Geschlecht.', '04/2022 · FkW Forum kritischer Wissenschaften', 'https://www.youtube.com/watch?v=nvlMCDxAWWs&t=1s'],
        ['Rabenmütter oder Super Moms? Teil 2', '05/2021 · Doku ZDFneo', 'https://www.youtube.com/watch?v=Bt0fevR0NT0&t=19s'],
    ]],
    ['Audio', 'audio', [
        ['Kinder haben im Kapitalismus', '11/2023 · mosaik-blog.at', 'https://mosaik-blog.at/kinder-haben-im-kapitalismus/'],
        ['„Es ist eine einfache Rechnung“ – Elternschaft im Kapitalismus', '11/2023 · grossvater.hypotheses.org', 'https://grossvater.hypotheses.org/400'],
        ['Burning Down the House. Elternschaft im Kapitalismus', '10/2023 · freie-radios.net', 'https://www.freie-radios.net/124752'],
        ['Elternschaft im Kapitalismus – Die Bedeutung der Fürsorge für unsere Wirtschaft', '10/2019 · mixcloud.com', 'https://www.mixcloud.com/evibes/elternschaft-im-kapitalismus-lisa-yashodhara-haller/'],
    ]],
];
$mediaIcons = [
    'play'  => '<path d="M7 4v16l13 -8z"></path>',
    'audio' => '<path d="M4 15a2 2 0 0 1 2 -2h1a2 2 0 0 1 2 2v3a2 2 0 0 1 -2 2h-1a2 2 0 0 1 -2 -2v-3z"></path><path d="M15 15a2 2 0 0 1 2 -2h1a2 2 0 0 1 2 2v3a2 2 0 0 1 -2 2h-1a2 2 0 0 1 -2 -2v-3z"></path><path d="M4 15v-3a8 8 0 0 1 16 0v3"></path>',
];
?>
<section class="v01-section v01-section--petrol v01-section--media">
    <div class="v01-container v01-stack v01-stack--l">
        <div class="v01-section__head">
            <div class="v01-stack v01-stack--xs">
                <p class="v01-eyebrow v01-eyebrow--light">Medien</p>
                <h2 class="v01-h2">Zum Anschauen und Reinhören</h2>
            </div>
            <a class="v01-link v01-link--light" href="<?= v01_url('medien') ?>">Alle Medienbeiträge <?= v01_arrow() ?></a>
        </div>
        <div class="v01-media">
            <?php foreach ($mediaTeaser as [$heading, $icon, $items]) : ?>
            <div class="v01-media__col">
                <h3 class="v01-media__heading"><?= $heading ?></h3>
                <ul class="v01-media__list">
                    <?php foreach ($items as $m) : ?>
                    <li>
                        <a class="v01-media__row" href="<?= htmlspecialchars($m[2], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer">
                            <svg class="v01-media__icon" aria-hidden="true" focusable="false" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><?= $mediaIcons[$icon] ?></svg>
                            <span class="v01-media__body">
                                <span class="v01-media__title"><?= htmlspecialchars($m[0], ENT_QUOTES, 'UTF-8') ?><span class="v01-sr"> (öffnet in neuem Tab)</span></span>
                                <span class="v01-media__meta"><?= htmlspecialchars($m[1], ENT_QUOTES, 'UTF-8') ?></span>
                            </span>
                        </a>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
