# Feedbacksafe

Anonymes Feedback-Tool in PHP + SQLite für Vorträge, Workshops, Teams und Web-Apps. Ohne Anmeldung, ohne Cookies, ohne externes CSS- oder Icon-CDN.

## Funktionen

- **Schnell erstellt:** Beliebig viele Sterne- (1–5) und Textfragen anlegen und per Buttons oder Drag-and-Drop sortieren.
- **Direkt teilbar:** Öffentlicher Link, Kurzcode (28 Tage gültig) und QR-Code inkl. PNG-Download.
- **Klare Auswertung:** Permanenter privater Ergebnis-Code mit Durchschnitt, Sterne-Verteilung, Textantworten und CSV-Export.
- **Hell & Dunkel:** Automatisch über `prefers-color-scheme` oder manuell umschaltbar.

## Screenshots

### Startseite
![Startseite](docs/screenshots/home.png)

### Formular erstellen
![Formular erstellen](docs/screenshots/create.png)

### Feedback geben (Mobil)
<img src="docs/screenshots/feedback-mobile.png" alt="Feedback geben auf dem Smartphone" width="390">

### Auswertung & CSV-Export
![Auswertung](docs/screenshots/results.png)

## Lokal starten

```bash
php -S 127.0.0.1:8080
```

Voraussetzung: PHP 8+ mit SQLite-Erweiterung (`pdo_sqlite`). Die Datenbank wird beim ersten Aufruf automatisch unter `data/feedback.db` angelegt.

## Herkunft

Basiert ursprünglich auf [lgommans/presentation-feedback](https://github.com/lgommans/presentation-feedback).
