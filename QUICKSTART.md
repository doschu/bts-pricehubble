# 🚀 Schnellstart - Deployment auf IONOS

## Was wurde gebaut?

Eine PHP + React-basierte Immobilien-Dossier-Verwaltung, die auf **IONOS Webhosting Plus** läuft:

- ✅ **Kein Node.js** nötig (läuft mit PHP 8.4)
- ✅ **Keine Authentifizierung** (direkter Zugriff)
- ✅ **Alle Features** (Erstellen, Ansehen, Löschen von Dossiers)
- ✅ **MySQL Datenbank** (bereits konfiguriert)

---

## In 3 Schritten deployen

### 1️⃣ Datenbank einrichten (2 Minuten)

1. Gehe zu phpMyAdmin in deinem IONOS Control Panel
2. Wähle Datenbank `Immoeinwertung`
3. Öffne SQL-Tab
4. Kopiere Inhalt aus `api/database.sql` und führe aus

### 2️⃣ Build erstellen (1 Minute)

```bash
cd /home/doshu/workbench/pricehubble_form_clone
pnpm build
```

### 3️⃣ Per SFTP hochladen (5 Minuten)

**Mit FileZilla:**

1. Verbinde zu deinem IONOS FTP
2. Lade hoch:
   - `dist/public/*` → Root-Verzeichnis `/`
   - `api/*` → `/api/` Ordner

**Fertig!** Öffne `https://deine-domain.de` 🎉

---

## Dateistruktur auf dem Server

```
/                          (deine Domain)
├── index.html            ← React App Einstiegspunkt
├── assets/               ← CSS & JavaScript
│   ├── index-xxx.css
│   └── index-xxx.js
├── .htaccess            ← React Routing
└── api/                  ← PHP Backend
    ├── config.php        ← Datenbank-Verbindung
    ├── dossiers.php      ← API-Endpunkte
    └── .htaccess         ← CORS-Einstellungen
```

---

## Was kannst du tun?

### ✨ Dossier erstellen

1. Gehe auf deine Website
2. Klicke "Dossier erstellen"
3. Fülle Formular aus (Adresse, Immobilientyp, Details, etc.)
4. Speichern

### 👀 Dossiers ansehen

- Liste aller Dossiers auf der Startseite
- Klicke auf "Ansehen" für Details

### 🗑️ Dossiers löschen

- Klicke auf "Löschen" Button
- Bestätigen

---

## Technische Details

### Frontend

- **React 19** mit TypeScript
- **Vite** Build-Tool
- **TailwindCSS** für Styling
- **shadcn/ui** Komponenten
- Kompiliert zu statischen HTML/CSS/JS Dateien

### Backend

- **PHP 8.4** REST-API
- **MySQL** Datenbank
- **PDO** für sichere Datenbankabfragen
- **JSON** API-Responses

### Features

- ✅ CRUD-Operationen (Create, Read, Update, Delete)
- ✅ Formular-Validierung
- ✅ Responsive Design
- ✅ Fehlerbehandlung
- ✅ Toast-Benachrichtigungen

---

## Wichtige Dateien

| Datei                 | Zweck                      |
| --------------------- | -------------------------- |
| `api/config.php`      | Datenbank-Credentials      |
| `api/dossiers.php`    | API-Endpunkte für Dossiers |
| `api/database.sql`    | Datenbank-Schema           |
| `DEPLOYMENT_IONOS.md` | Ausführliche Anleitung     |
| `.env.production`     | Build-Konfiguration        |

---

## Troubleshooting

### Website lädt nicht?

- Prüfe ob `index.html` im Root liegt
- Browser-Cache leeren (STRG + SHIFT + R)

### API funktioniert nicht?

```bash
# Teste direkt:
https://deine-domain.de/api/dossiers.php

# Sollte zeigen: [] (leeres Array)
```

### Detaillierte Hilfe

→ Siehe `DEPLOYMENT_IONOS.md`

---

## Lokale Entwicklung (optional)

Falls du lokal entwickeln möchtest:

```bash
# Dependencies installieren
pnpm install

# Dev-Server starten
pnpm dev

# Öffne: http://localhost:5173
```

**Hinweis:** Lokal funktioniert die alte Node.js-Version mit tRPC. Für Production nutze die PHP-Version.

---

## Support

Bei Problemen:

1. Siehe `DEPLOYMENT_IONOS.md` für detaillierte Troubleshooting-Schritte
2. IONOS Support: 0721 170 4988

---

**Viel Erfolg! 🚀**
