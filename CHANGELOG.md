# Changelog

All notable changes to Bottega. Versions follow [Semantic Versioning](https://semver.org).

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
