<picture>
  <source media="(prefers-color-scheme: dark)" srcset=".github/assets/banner-dark.png">
  <img alt="Bottega — Elementor themes and plugins, made the same way" src=".github/assets/banner-light.png">
</picture>

<p align="center">
  <a href="https://github.com/frascella-dev/bottega/releases"><img alt="Release 1.1.2" src="https://img.shields.io/badge/release-1.1.2-b45309"></a>
  <img alt="WordPress 6.6+" src="https://img.shields.io/badge/WordPress-6.6%2B-b45309">
  <img alt="PHP 8.2+" src="https://img.shields.io/badge/PHP-8.2%2B-b45309">
  <img alt="Elementor" src="https://img.shields.io/badge/Elementor-3%2B%20%C2%B7%20Pro%20optional-b45309">
  <img alt="License GPL-2.0-or-later" src="https://img.shields.io/badge/license-GPL--2.0--or--later-b45309">
</p>

A template for WordPress sites built with **Elementor** and **Polylang**. It gives you the
method, the tools and a skeleton that already works:
- **the guidelines:** how a theme and a plugin divide the work;
- **the Claude Code skills and agents** that follow those guidelines;
- **a skeleton that runs:** a theme, a plugin, a local site with its email caught, and
  end-to-end tests.

**Where it comes from.** Every rule here was learnt on a real site, the one for a tattoo
studio in Taranto. That includes the ones written as "pitfalls": a slug that becomes `-2`,
an `hreflang` that points at the wrong language, analytics that Safari refused. Bottega is
that way of working, with the studio taken out.

## Features

- **Native first.**
  - Words and pictures are Elementor's own widgets, in containers that carry the theme's
    classes, so the site's editors write, replace and move them in the editor.
  - A plugin widget exists only where there is data or behaviour. Its texts are still
    fields, and each field starts from the site's words in the page's language.
  - One stylesheet takes Elementor's layout back off, at the weight of a single class.
- **The theme draws, the plugin remembers.** The facts (name, address, phone…), the
  widgets, the dynamic tags and the Kit are the plugin's. The look is the theme's. Every
  call across the line is guarded, so either survives without the other.
- **Two languages from the first minute.**
  - Polylang with the default language on the root.
  - The same slug in every language, resolved to the right one.
  - The words per language in one place.
  - Theme Builder documents with one copy per language.
  - Alt text per language, and `hreflang` that is right on every page.
- **One source for colours and type.** `tokens.json` becomes the CSS custom properties,
  Elementor's Kit and the email look of every plugin that sends mail.
- **Vite, one bundle per kind of page.** The manifest is read by PHP, with no silent
  fallback. A widget declares the bundle its page needs.
- **SEO from what the page shows.** Title, description, canonical, `hreflang`, Open Graph,
  a JSON-LD graph from the facts, and WordPress's own sitemap told what is not a document.
- **Accessible.**
  - axe clean on every page, desktop and phone, in both languages.
  - Motion only when the reader wants it.
  - Everything visible in Elementor's editor.
- **No real email from your machine.** Mailpit catches everything, and the project's own
  addresses are rewritten to a test one.
- **Tested.** Playwright and axe against the local site: widgets and their fields, the
  editor's preview, the Theme Builder per language, accessibility.

## Use this template

1. On GitHub, press **Use this template** (or `gh repo create my-site --template frascella-dev/bottega --private --clone`).
2. Rename the placeholder, and bring the site up:
   ```sh
   bin/init "Studio Rossi" rossi --domain studiorossi.it
   bin/setup                        # WordPress, Elementor, Polylang (it + en), the demo → http://localhost:8100
   cd wp-content/plugins/rossi && npm install && npm test
   ```
3. Fill in the **Project** section of `CLAUDE.md`, and start building.

   With Claude Code, the whole thing is one sentence: *"start a new project from Bottega"*.
   The `bottega-new-project` skill runs it.

Requirements:
- Docker, Node 20+ and Python 3 on your machine;
- WordPress 6.6+ and PHP 8.2+ on the server.

More in [`docs/getting-started.md`](docs/getting-started.md).

## The guidelines

| | |
|---|---|
| [01 · Principles](docs/guidelines/01-principles.md) | the rules everything else follows from |
| [02 · The plugin](docs/guidelines/02-plugin.md) | facts, post types, integrations, WP-CLI, migrations |
| [03 · The theme](docs/guidelines/03-theme.md) | Vite, tokens, two surfaces, templates, motion, drawing another plugin |
| [04 · Elementor](docs/guidelines/04-elementor.md) | native or widget, the classes, `--acme-max`/`--acme-margin`, widgets from a spec, tags, Kit |
| [05 · Words and languages](docs/guidelines/05-words-and-languages.md) | the content tree, Polylang, same slugs, Theme Builder copies, the pitfalls |
| [06 · SEO](docs/guidelines/06-seo.md) | head, robots, sitemap, structured data |
| [07 · Accessibility](docs/guidelines/07-accessibility.md) | the rules that caught real bugs, forms, motion |
| [08 · Privacy](docs/guidelines/08-privacy.md) | the notice says what the code does; analytics; handling data |
| [09 · Testing](docs/guidelines/09-testing.md) | the harness, driving Elementor's editor, email that never leaves |
| [10 · Release and deploy](docs/guidelines/10-release-and-deploy.md) | versions, zips, GitHub releases, WP-CLI over SSH, read-only checks |
| [11 · Code style](docs/guidelines/11-code-style.md) | comments that say why, prefixes, CSS, TypeScript, commits |

## The skills and agents

In `.claude/`, picked up by Claude Code in any project made from Bottega:

| Skill | For |
|---|---|
| `bottega-new-project` | from the template to a running site |
| `elementor-section` | a section of native widgets, and the CSS its classes need |
| `elementor-widget` | a plugin widget with data or behaviour: spec, class, part, words, tests |
| `site-words` | the words the theme says, in every language; adding a language |
| `theme-builder-languages` | header, footer, single documents and their copies per language |
| `plugin-in-theme` | making another plugin (booking, reviews, newsletter…) look like the site |
| `seo-head` | titles, canonical, hreflang, JSON-LD, sitemap, after a launch |
| `privacy-notice` | the notice and cookie list, from the code and the production settings |
| `verify` | tests, screenshots, Mailpit, read-only checks on production |
| `release-deploy` | versions, zips, GitHub release, deploy over SSH |

The agents are `architect`, `frontend`, `seo`, `legal` and `copywriter`. The `/ship`
command commits, and pushes with `--push`.

## Design

The banner and the icon are a decoration, not a mark: a **Cosmatesque quincunx**, the
geometric floors the marble workshops of medieval Rome laid, a disc and four smaller ones
on a square band. The sources are SVGs in [`design/`](design/), exported with
`node bin/export-assets.mjs`; the notes are in [`docs/icon.md`](docs/icon.md).

<p align="center"><img alt="The decoration" src=".github/assets/icon-512.png" width="160"></p>

## Layout

```
CLAUDE.md                     the rules Claude follows, and the project's facts
.claude/                      skills, agents, the /ship command
docs/guidelines/              the method, eleven files
docker-compose.yml            WordPress + MariaDB + WP-CLI + Mailpit (:8100, mail :8125)
bin/  init · setup · wp · build-zips
tools/  setup-languages.php · demo.php
wp-content/
  plugins/acme/               facts, widgets from a spec, dynamic tags, Kit, languages, e2e tests
  themes/acme/                tokens.json, Vite entries, content tree, head, schema, sitemap, templates
  mu-plugins/local-mail.php   every email to Mailpit, locally only
.github/workflows/ci.yml      PHP lint on 8.2–8.4, theme build and typecheck, packages
```

## Develop Bottega itself

The skeleton is a working site, so Bottega is developed by running it:
1. `bin/setup`.
2. Change it.
3. Run `npm test` in the plugin.
4. `bin/test-init` must pass: it makes a project from a copy and checks that every `acme` is
   gone and every line ends with LF (on Windows too: `python bin/test-init`).

Changes to the guidelines and skills go in the same commit as the code that shows them.
[`CHANGELOG.md`](CHANGELOG.md) says what changed between versions.
