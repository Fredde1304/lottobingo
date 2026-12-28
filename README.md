# Lotto-Bingo

Web-App für die Tippgemeinschaft, live unter https://lottobingo.xkhlr.de

Der Ordner `data/` (Spieler, Tipps, Passwörter) liegt nur auf dem Server und ist bewusst nicht im Repository.

## Sicherheit (ab Branch `sicherheit-update`)

- Daten gibt es nur noch für angemeldete Spieler; ohne Anmeldung antwortet `api.php` mit `{}`.
- Änderungen nur mit gültigem Schlüssel: Spieler dürfen ihren eigenen Tipp, ihr Profil und Zahlungen an sich selbst abhaken – alles andere nur Admins.
- Passwörter werden auf dem Server geprüft und zusätzlich mit `password_hash` gespeichert (`ph2`). Der alte Hash (`ph`) bleibt, damit ein Zurücksetzen auf die alte Version weiter funktioniert.
- Klartext-Passwörter werden nicht mehr gespeichert oder angezeigt. Eine alte `data/passwords.json` kann gelöscht werden, sobald alles läuft.
- Anmeldungen laufen ab, wenn die Seite 14 Tage nicht geöffnet wurde (je nach Uhrzeit bis zu einen Tag später). Jeder Besuch startet die Frist neu.
