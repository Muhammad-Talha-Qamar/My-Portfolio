# Editing the Talbyte portfolio (WordPress)

Public site: https://talbyte.com  
Admin: https://talbyte.com/wp-admin

## Plugin requirement

Install and activate **[Meta Box](https://wordpress.org/plugins/meta-box/)** or **[Meta Box Lite](https://metabox.io/lite/)** so homepage and project fields appear in the editor.

You can deactivate **Advanced Custom Fields** after Meta Box is active and the Front Page fields look correct (legacy ACF values are migrated once onto the Front Page).

## Reading settings

Settings → Reading must use a **static Front Page** (the theme creates/assigns a **Home** page if needed). All homepage copy lives as Meta Box fields on that page.

## What to edit where

| Want to change… | Go to… |
|---|---|
| SEO, brand, logo, email, socials, intro text | **Pages → Home** (Front Page) → Site & Brand |
| Hero role, name, subtitle, photo, CTAs, stats | **Pages → Home** → Hero |
| About tag, headline, slot words, paragraphs, facts | **Pages → Home** → About |
| Skills title, groups, tagline | **Pages → Home** → Skills |
| Services title & cards | **Pages → Home** → Services |
| Projects section title / lead | **Pages → Home** → Projects section |
| Contact copy & form labels | **Pages → Home** → Contact |
| Project cards in the carousel | **Projects** (left menu) |

### Skills groups format

Each “Add group” clone is one column:

```
01|LANGUAGES
HTML5
CSS
JavaScript
```

### Services format

Each clone:

```
01|FULL STACK DEVELOPMENT|Modern, responsive and scalable web apps.
```

### Stats / facts

Use Key/Value rows (Hero stats: key = number, value = label; About facts: key = label, value = text).

## Projects

1. Open **Projects → Add New**.
2. Set **title**, **Tag**, **Description**, **Project URL**, **GitHub repo URL**, **Tech pills**, **CTA label**, **Thumbnail alt**, and **Featured Image**.
3. Use **Order** (menu order) to control carousel order (lower = earlier).
4. Publish.

## Theme deploys

GitHub Actions deploys **only** `wordpress-theme/talbyte-portfolio/` into `wp-content/themes/talbyte-portfolio/`. It never wipes the WordPress root or subdomain project folders.

Content edits happen in `/wp-admin` — no git commit needed for copy/media changes.
