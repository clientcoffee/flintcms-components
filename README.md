# Flint Components

A curated collection of optional Flint components. This repo is intentionally separate from the core CMS so the main build stays lean.

## Structure

```
flint-components/
  components/
    <ComponentName>/
      <ComponentName>.php
      config.php (optional)
      README.md (optional)
  packages/
    <component-slug>.zip
  manifest.json
```

## Installing a component

1. Download the component ZIP from `manifest.json`.
2. Extract it into `site/components/`.

Example:

```
unzip accordion.zip -d /path/to/flint/site/components
```

## Publishing new components

- Add a new folder under `components/`.
- Build a ZIP into `packages/` that contains only the component folder.
- Update `manifest.json` with the new component metadata + SHA256.

## Manifest format

`manifest.json` is consumed by the Flint admin UI. It expects:

- `name`
- `slug`
- `version`
- `author`
- `description`
- `type` (`render` or `lifecycle`)
- `requires` (Flint version range)
- `download_url`
- `sha256`
- `homepage`

## License

Same license as Flint (see main repo).
