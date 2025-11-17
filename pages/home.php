<div class="columns is-centered">
    <div class="column is-8">
        <div class="box">
            <h2 class="title is-4">Willkommen!</h2>
            <p class="mb-4">
                Erstelle schnell und einfach anonyme Feedback-Formulare. Keine Anmeldung, kein Schnick-Schnack.
            </p>

            <div class="buttons">
                <a href="?create" class="button is-primary is-medium">
                    <span class="icon">
                        <i class="fas fa-plus"></i>
                    </span>
                    <span>Neues Formular erstellen</span>
                </a>
            </div>
        </div>

        <div class="columns">
            <div class="column">
                <div class="box has-background-light">
                    <h3 class="subtitle is-5">
                        <span class="icon has-text-info">
                            <i class="fas fa-users"></i>
                        </span>
                        Feedback geben
                    </h3>
                    <p class="mb-3">Hast du einen Code erhalten? Gib hier Feedback:</p>
                    <form method="GET">
                        <div class="field has-addons">
                            <div class="control is-expanded">
                                <input class="input" type="text" name="code" placeholder="Code eingeben" required>
                            </div>
                            <div class="control">
                                <button type="submit" class="button is-info">
                                    <span class="icon">
                                        <i class="fas fa-arrow-right"></i>
                                    </span>
                                    <span>Los</span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="column">
                <div class="box has-background-light">
                    <h3 class="subtitle is-5">
                        <span class="icon has-text-success">
                            <i class="fas fa-chart-bar"></i>
                        </span>
                        Ergebnisse ansehen
                    </h3>
                    <p class="mb-3">Hast du einen privaten Code? Sieh dir die Ergebnisse an:</p>
                    <form method="GET">
                        <div class="field has-addons">
                            <div class="control is-expanded">
                                <input class="input" type="text" name="secret" placeholder="Privaten Code eingeben" required>
                            </div>
                            <div class="control">
                                <button type="submit" class="button is-success">
                                    <span class="icon">
                                        <i class="fas fa-arrow-right"></i>
                                    </span>
                                    <span>Los</span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="content mt-5">
            <h3 class="title is-5">So funktioniert's:</h3>
            <ol>
                <li><strong>Erstellen:</strong> Erstelle ein neues Feedback-Formular mit deinen Fragen - nutze beliebig viele Bewertungsfragen und/oder Textfragen.</li>
                <li><strong>Teilen:</strong> Teile den öffentlichen Code mit deinen Teilnehmern - ein QR Code wird direkt erzeugt!</li>
                <li><strong>Sammeln:</strong> Deine Teilnehmer geben ihr Feedback ab</li>
                <li><strong>Auswerten:</strong> Nutze den privaten Code, um die Ergebnisse aufbereitet anzusehen und als CSV herunterzuladen</li>
            </ol>
            <div class="notification is-info is-light">
                <span class="icon">
                    <i class="fas fa-info-circle"></i>
                </span>
                Öffentliche Codes sind <?= CODE_VALIDITY_DAYS ?> Tage lang gültig. Private Codes bleiben dauerhaft gültig.
            </div>
        </div>
    </div>
</div>
