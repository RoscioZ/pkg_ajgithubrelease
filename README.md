# Pacchetto Release GitHub (`pkg_ajgithubrelease`) — GitHub Release Embed Package for Joomla! 6

[![CI Watch](https://img.shields.io/github/actions/workflow/status/RoscioZ/pkg_ajgithubrelease/compatibility-watch.yml?branch=main&label=CI%20Watch&logo=github)](https://github.com/RoscioZ/pkg_ajgithubrelease/actions)
[![Release](https://img.shields.io/github/v/release/RoscioZ/pkg_ajgithubrelease?label=releases&color=blue)](https://github.com/RoscioZ/pkg_ajgithubrelease/releases)
![Joomla! 6](https://img.shields.io/badge/Joomla!-6.x-5091CD?logo=joomla&logoColor=white)
![PHP 8.1 - 8.5](https://img.shields.io/badge/PHP-8.1%20--%208.5-777BB4?logo=php&logoColor=white)
![License GPL-2.0](https://img.shields.io/badge/License-GPL--2.0-green)

## 🇮🇹 Italiano

Pacchetto nativo per **Joomla! 6** composto dal plugin di contenuto **`plg_content_ajgithubrelease`** e dal pulsante editor **`plg_editors-xtd_ajgithubrelease`** per incorporare schede di download dinamiche delle release GitHub tramite shortcode `{ajghrelease owner/repo}`.

### Caratteristiche principali
- **Shortcode semplice e flessibile:** Inserisci `{ajghrelease owner/repo}` (oppure usa il pulsante dedicato nell'editor di Joomla! 6) per mostrare automaticamente ultima versione, data di rilascio, dimensione file, pulsante di download diretto, checksum **SHA256** con copia in 1 clic e note di rilascio espandibili.
- **Cache intelligente e fallback sicuro:** Memorizza i dati delle API di GitHub tramite la cache nativa di Joomla! per garantire prestazioni massime e zero rallentamenti.
- **Accessibilità e semantica cura:** Struttura HTML conforme alle linee guida **WCAG / Lighthouse** con gerarchia corretta delle intestazioni (`<h3>`) e layout responsive compatibile con Cassiopeia.
- **Aggiornamenti nativi Joomla! 6:** Integrato con il server di aggiornamento su GitHub e verifica crittografica **SHA256**.

### Requisiti
- **Joomla! CMS:** `6.0` o superiore
- **PHP:** `8.1` – `8.5` (testato su PHP 8.4 e PHP 8.5)

---

## 🇬🇧 English

Native **Joomla! 6** package bundling the **`plg_content_ajgithubrelease`** content plugin and **`plg_editors-xtd_ajgithubrelease`** editor button to embed dynamic GitHub release download cards via the `{ajghrelease owner/repo}` shortcode.

### Key Features
- **Simple & flexible shortcode:** Use `{ajghrelease owner/repo}` (or the dedicated Joomla! 6 editor button) to automatically display the latest version, release date, file size, direct download button, one-click copyable **SHA256** checksum, and expandable release notes.
- **Smart caching & safe fallback:** Caches GitHub API responses using Joomla!'s native cache controller for maximum speed and zero page slowdowns.
- **Accessible semantic markup:** **WCAG / Lighthouse** compliant HTML with proper heading hierarchy (`<h3>`) and responsive styling tailored for Cassiopeia.
- **Native Joomla! 6 updates:** Powered by GitHub update servers with **SHA256** checksum verification.

### Requirements
- **Joomla! CMS:** `6.0` or higher
- **PHP:** `8.1` – `8.5` (tested on PHP 8.4 and PHP 8.5)

### License
Released under **GNU General Public License v2.0 or later** (`GPL-2.0`).

## Licenza / License
Rilasciato sotto licenza **GNU General Public License v2.0 o successiva** (`GPL-2.0`).
