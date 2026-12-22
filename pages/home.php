<section class="home-hero">
    <h1 class="home-hero__title">Anonymes Feedback in Sekunden sammeln</h1>
    <p class="home-hero__lead">
        Erstelle ein kurzes Formular für Vorträge, Workshops, Teams oder Web-Apps.
        Teile den Link oder QR-Code und werte Antworten direkt aus.
    </p>
    <div class="home-hero__actions">
        <a href="?create" class="btn btn--primary btn--lg">
            <?= svgIcon('plus', 18) ?>
            <span>Neues Formular erstellen</span>
        </a>
    </div>
</section>

<section class="code-entry-grid" aria-label="Direkteinstieg per Code">
    <div class="code-entry">
        <h2 class="code-entry__head">
            <span class="code-entry__icon"><?= svgIcon('users', 18) ?></span>
            <span>Feedback geben</span>
        </h2>
        <p class="code-entry__desc">Öffentlichen Code eingeben und direkt anonym antworten.</p>
        <form method="GET" class="field">
            <label for="public-code-input" class="sr-only">Öffentlicher Code</label>
            <div class="input-row">
                <input id="public-code-input"
                       class="input input--code"
                       type="text"
                       name="code"
                       placeholder="z. B. K7M9P2QR"
                       autocomplete="off"
                       autocapitalize="characters"
                       spellcheck="false"
                       required>
                <button type="submit" class="btn btn--secondary">
                    <span>Öffnen</span>
                    <?= svgIcon('arrow-right', 16) ?>
                </button>
            </div>
        </form>
    </div>

    <div class="code-entry">
        <h2 class="code-entry__head">
            <span class="code-entry__icon"><?= svgIcon('chart', 18) ?></span>
            <span>Ergebnisse ansehen</span>
        </h2>
        <p class="code-entry__desc">Privaten Code eingeben, um Auswertung und CSV abzurufen.</p>
        <form method="GET" class="field">
            <label for="private-code-input" class="sr-only">Privater Code</label>
            <div class="input-row">
                <input id="private-code-input"
                       class="input input--code"
                       type="text"
                       name="secret"
                       placeholder="Privater Code"
                       autocomplete="off"
                       autocapitalize="characters"
                       spellcheck="false"
                       required>
                <button type="submit" class="btn btn--secondary">
                    <span>Ansehen</span>
                    <?= svgIcon('arrow-right', 16) ?>
                </button>
            </div>
        </form>
    </div>
</section>

<section class="steps-section" aria-labelledby="how-it-works-heading">
    <h2 id="how-it-works-heading" class="section-title">So funktioniert's</h2>
    <ol class="steps-list">
        <li class="steps-list__item">
            <span class="steps-list__num">1</span>
            <div>
                <p class="steps-list__title">Erstellen</p>
                <p class="steps-list__text">Titel festlegen und beliebig viele Sterne- und Textfragen anlegen.</p>
            </div>
        </li>
        <li class="steps-list__item">
            <span class="steps-list__num">2</span>
            <div>
                <p class="steps-list__title">Teilen</p>
                <p class="steps-list__text">Öffentlichen Link, Kurzcode oder QR-Code direkt auf der letzten Folie zeigen.</p>
            </div>
        </li>
        <li class="steps-list__item">
            <span class="steps-list__num">3</span>
            <div>
                <p class="steps-list__title">Sammeln</p>
                <p class="steps-list__text">Teilnehmende scannen am Smartphone und senden in Sekunden anonym ab.</p>
            </div>
        </li>
        <li class="steps-list__item">
            <span class="steps-list__num">4</span>
            <div>
                <p class="steps-list__title">Auswerten</p>
                <p class="steps-list__text">Über den privaten Code Durchschnitte, Verteilung und CSV-Export abrufen.</p>
            </div>
        </li>
    </ol>
    <p class="validity-note">
        Öffentliche Codes sind <?= CODE_VALIDITY_DAYS ?> Tage gültig. Private Ergebnis-Codes bleiben dauerhaft gültig.
    </p>
</section>
