# 📁 Projekt-Struktur

## Bereinigtes Repository

Das Repository wurde für IONOS Webhosting Plus optimiert und alle unnötigen Node.js/tRPC-Dateien wurden entfernt.

## Verzeichnisstruktur

```
pricehubble_form_clone/
│
├── api/                          # 🔧 PHP Backend (für IONOS)
│   ├── config.php               # Datenbank-Konfiguration
│   ├── dossiers.php            # REST-API Endpunkte
│   ├── database.sql            # SQL-Schema
│   └── .htaccess               # Apache CORS-Einstellungen
│
├── client/src/                   # ⚛️ React Frontend
│   ├── components/              # UI-Komponenten
│   │   ├── ui/                 # shadcn/ui Komponenten
│   │   └── ErrorBoundary.tsx   # Fehlerbehandlung
│   │
│   ├── contexts/               # React Contexts
│   │   └── ThemeContext.tsx   # Theme-Provider
│   │
│   ├── hooks/                  # Custom Hooks
│   │   └── useComposition.ts  # IME Composition Hook
│   │
│   ├── lib/                    # Utilities
│   │   ├── api.ts             # PHP-API Client
│   │   └── utils.ts           # Helper-Funktionen
│   │
│   ├── pages/                  # Seiten-Komponenten
│   │   ├── DossierForm.tsx    # Formular zum Erstellen
│   │   ├── DossierList.tsx    # Übersicht aller Dossiers
│   │   ├── DossierDetail.tsx  # Detailansicht
│   │   └── NotFound.tsx       # 404-Seite
│   │
│   ├── App.tsx                # Haupt-App-Komponente
│   ├── main.tsx               # React Entry Point
│   └── index.css              # Globale Styles
│
├── dist/public/               # 📦 Build-Output (nach pnpm build)
│   ├── index.html            # Kompilierte HTML
│   ├── assets/               # CSS & JavaScript Bundle
│   └── .htaccess             # React-Routing Config
│
├── public/                    # 🎨 Statische Assets
│   └── .htaccess             # Apache-Konfiguration
│
├── .env.example              # Umgebungsvariablen Template
├── .env.production           # Production-Konfiguration
├── package.json              # Dependencies
├── tsconfig.json             # TypeScript-Konfiguration
├── vite.config.ts            # Vite Build-Config
│
├── README.md                 # Haupt-Dokumentation
├── QUICKSTART.md             # Schnellstart-Anleitung
├── DEPLOYMENT_IONOS.md       # Deployment-Guide
└── STRUCTURE.md              # Diese Datei
```

## Entfernte Dateien

Die folgenden Dateien/Ordner wurden entfernt, da sie für IONOS Webhosting Plus nicht benötigt werden:

### ❌ Node.js Backend

- `server/` - Express + tRPC Server
- `drizzle/` - Drizzle ORM Migrations
- `shared/` - Gemeinsame Types
- `patches/` - pnpm Patches

### ❌ Alte Frontend-Komponenten

- Alle Login/Auth-Komponenten
- Dashboard-Layout
- AI-ChatBox
- Map-Komponenten

### ❌ Konfigurationsdateien

- `drizzle.config.ts`
- `vitest.config.ts`
- `LOCAL_SETUP_GUIDE.md`
- Old `.env` mit Credentials

## Wichtige Dateien

### Für Deployment

1. **`api/`** - Komplett hochladen nach `/api/`
2. **`dist/public/`** - Komplett hochladen nach `/` (Root)

### Für Entwicklung

1. **`client/src/`** - Source Code
2. **`package.json`** - Dependencies
3. **`vite.config.ts`** - Build-Config

### Dokumentation

1. **`README.md`** - Projekt-Übersicht
2. **`QUICKSTART.md`** - 3-Schritte Deployment
3. **`DEPLOYMENT_IONOS.md`** - Detaillierte Anleitung

## Build-Prozess

```bash
# 1. Dependencies installieren
pnpm install

# 2. Production Build
pnpm build

# Output:
# → dist/public/index.html
# → dist/public/assets/*.css
# → dist/public/assets/*.js
```

## Deployment-Dateien

Nach `pnpm build` hochladen:

**Root-Verzeichnis (`/`):**

- `dist/public/index.html`
- `dist/public/assets/` (kompletter Ordner)
- `dist/public/.htaccess`

**API-Verzeichnis (`/api/`):**

- `api/config.php`
- `api/dossiers.php`
- `api/.htaccess`

## Dateigrössen

- **Frontend Build:** ~500 KB (komprimiert ~125 KB)
- **API:** ~10 KB
- **Gesamt für Upload:** ~510 KB

## Scripts

```json
{
  "dev": "vite", // Development Server
  "build": "vite build", // Production Build
  "preview": "vite preview", // Preview Build lokal
  "check": "tsc --noEmit", // Type Check
  "format": "prettier --write ." // Code formatieren
}
```

## Browser-Kompatibilität

- Chrome/Edge: ✅ Latest
- Firefox: ✅ Latest
- Safari: ✅ 14+
- Mobile: ✅ iOS 12+, Android 5+

## Server-Anforderungen

- Apache 2.4+
- PHP 8.0+ (optimal: 8.4)
- MySQL 5.7+ / MariaDB 10.2+
- mod_rewrite enabled

## Nächste Schritte

1. Lies `QUICKSTART.md` für Deployment
2. Folge `DEPLOYMENT_IONOS.md` Schritt-für-Schritt
3. Bei Problemen: Troubleshooting-Sektion in DEPLOYMENT_IONOS.md

---

**Stand:** November 2025
**Version:** 1.0.0 (PHP Edition)
