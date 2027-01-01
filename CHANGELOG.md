# Changelog

All notable changes to Bottega. Versions follow [Semantic Versioning](https://semver.org).

## [Unreleased]

## [1.1.2] — 2027-01-02

Starting a project on Windows.

- **`bin/init` always writes LF.** On Windows it rewrote every file it renamed with CRLF line
  endings, and a script that ends its lines so does not start, in Git Bash or in the containers. A
  copy that already has CRLF comes out with LF too.
- **`.gitattributes`**: LF on every system, for the template and for the projects made from it. Git
  on Windows checked everything out with CRLF, `bin/` included.
- **`bin/init` prints on any console**: `--dry-run` stopped on the arrow between two names, and a
  name with letters the console does not have stopped it after the work was done.
- **`bin/wp`** keeps Git Bash from turning `/var/www/…` into a Windows path, which `bin/setup` also
  needs. `bin/build-zips` reads the version from a file with CRLF.
- **The e2e tests run on Windows**: `bin/wp` goes through Git Bash, with the code on stdin, and the
  end of one test no longer stops the next (Node 24 could abort there).
- **`bin/test-init`** makes a project from a copy and checks it (names, line endings, what is left
  out); CI runs it on Linux and on Windows. Bottega's own: `bin/init` removes it from a project.
- **`bin/setup` no longer ends with the theme and the plugin switched off.** On an empty install
  Polylang and Elementor, just activated, want to open their own welcome page: for up to 30
  seconds every `wp plugin` and `wp theme` command ended there, silently and with success. The
  setup now clears that, and at the end it checks that both are active, or fails saying so.

## [1.1.1] — 2026-12-14

- **Banco 0.3.0** for Acme's facts screen: `assets/banco.css` copied from the new kit, which
  styles every kind of field on a Settings-API page (menus, dates, times, numbers, read-only and
  invalid fields). A screen with menus or dates can also load the kit's `dist/banco.js` (handle
  dependency `wp-element`) to open them in Banco's own list and calendar.

## [1.1.0] — 2026-12-06

- **The facts screen in Banco's look.** Settings → Acme wears the look of the workspace's
  plugins (Banco, `@frascella-dev/banco-wp-ui-kit` 0.2.0): a header with the plugin's icon
  (when `assets/icon.svg` exists), one card, the fields in two columns, the button in the
  brand's colour. Still the Settings API: the same option, the same fields, the same saving.
- **`npm run banco`** (in the plugin) copies the kit's stylesheet to `assets/banco.css`; a new
  project sets its brand (`--banco-brand`) in `inc/facts.php`.

## [1.0.0] — 2026-09-22

The first release: the method of a real WordPress + Elementor site, without the site.

- **Guidelines**, eleven files:
  - principles
  - plugin
  - theme
  - Elementor
  - words and languages
  - SEO
  - accessibility
  - privacy
  - testing
  - release and deploy
  - code style
- **Claude Code**:
  - ten skills: new project, native section, widget, words, Theme Builder per language,
    another plugin in the theme, SEO, privacy notice, verify, release and deploy;
  - five agents: architect, frontend, SEO, legal, copywriter;
  - the `/ship` command;
  - a `CLAUDE.md` with the rules that are never bent.
- **The skeleton**:
  - **The plugin:** the facts in one option, widgets from a spec whose texts are fields in
    every language, dynamic tags, the Kit from `tokens.json`, Theme Builder copies per
    language, alt text per language, the same slug in every language.
  - **The theme:** Vite with one bundle per kind of page, the content tree, head, JSON-LD,
    sitemap and cleanup, and two-surface controls.
  - **Local:** Docker with Mailpit and a mail barrier, and `bin/init`, `bin/setup` and
    `bin/build-zips`.
  - **Checks:** a demo home in two languages, e2e tests (widgets, editor preview,
    languages, axe), and CI.
- **The decoration**: a Cosmatesque quincunx, icon and banners, with their SVG sources.
