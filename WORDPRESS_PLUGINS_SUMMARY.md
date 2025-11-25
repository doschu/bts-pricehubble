# WordPress-Plugins Übersicht

## Installierte Plugins

### 1. REI Steuer Dossier (Backend/API)

**Datei:** `wordpress-plugin/rei-steuer-dossier.zip`  
**Größe:** 9.4 KB  
**Status:** ✅ Installiert und aktiviert

**Installation:**
1. WordPress-Admin → Plugins → Plugin hinzufügen → Plugin hochladen
2. `rei-steuer-dossier.zip` auswählen
3. "Jetzt installieren" klicken
4. "Plugin aktivieren" klicken

**Funktionen:**
- Custom Post Type "Dossier"
- REST API Endpoint: `/wp-json/rei-steuer/v1/dossier`
- E-Mail-Benachrichtigungen
- WordPress-Admin Meta-Boxen

---

### 2. REI Steuer Immobilienbewertung (Frontend/React App)

**Datei:** `wordpress-plugin/rei-steuer-app.zip`  
**Größe:** 238 KB  
**Status:** ✅ Installiert und aktiviert

**Installation:**
1. WordPress-Admin → Plugins → Plugin hinzufügen → Plugin hochladen
2. `rei-steuer-app.zip` auswählen
3. "Jetzt installieren" klicken
4. "Plugin aktivieren" klicken

**Shortcode:** `[rei_immobilienbewertung]`

**Verwendung:**
1. Neue Seite erstellen
2. Shortcode `[rei_immobilienbewertung]` einfügen
3. Seite veröffentlichen

---

## Verzeichnisstruktur

```
wordpress-plugin/
├── rei-steuer-dossier.zip          # Backend-Plugin (9.4 KB)
├── rei-steuer-app.zip              # Frontend-Plugin (238 KB)
├── rei-steuer-dossier/             # Entpacktes Backend-Plugin
│   ├── rei-steuer-dossier.php
│   └── includes/
│       ├── class-post-type.php
│       ├── class-rest-api.php
│       └── class-email.php
└── rei-steuer-app/                 # Entpacktes Frontend-Plugin
    ├── rei-steuer-app.php
    └── assets/
        ├── index.html
        └── assets/
            ├── index-5l5kt3SR.css
            └── index-CWbTPrfr.js
```

---

## Plugin-Update-Prozess

### Backend-Plugin aktualisieren:

1. Änderungen in `wordpress-plugin/rei-steuer-dossier/` vornehmen
2. ZIP neu erstellen:
   ```bash
   cd /home/ubuntu/bts-pricehubble/wordpress-plugin
   rm -f rei-steuer-dossier.zip
   zip -r rei-steuer-dossier.zip rei-steuer-dossier/
   ```
3. In WordPress hochladen und ersetzen

### Frontend-Plugin aktualisieren:

1. React-Code in `client/src/` bearbeiten
2. Neu builden:
   ```bash
   cd /home/ubuntu/bts-pricehubble
   pnpm build
   ```
3. Assets kopieren und ZIP erstellen:
   ```bash
   rm -rf wordpress-plugin/rei-steuer-app/assets/*
   cp -r dist/public/* wordpress-plugin/rei-steuer-app/assets/
   cd wordpress-plugin
   rm -f rei-steuer-app.zip
   zip -r rei-steuer-app.zip rei-steuer-app/
   ```
4. In WordPress hochladen und ersetzen

---

## Wichtige Hinweise

- **Beide Plugins müssen aktiviert sein** für die volle Funktionalität
- **Shortcode** muss auf einer WordPress-Seite eingefügt werden
- **REST API** muss erreichbar sein (Permalinks prüfen)
- **E-Mail-Versand** kann SMTP-Plugin erfordern

---

**Erstellt am:** 25. November 2025
