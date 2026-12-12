# Versioning

Current release: **0.1.0**

This project uses Semantic Versioning:

- **MAJOR**: incompatible changes to the plugin or stored data.
- **MINOR**: backwards-compatible functionality.
- **PATCH**: backwards-compatible fixes and maintenance.

## Where the version is recorded

- `VERSION` is the canonical version string.
- `composer.json` mirrors the release version for package metadata.
- PHP source files include an `@version` annotation.
- `CHANGELOG.md` records user-visible changes for each release.

When preparing a release, update all version annotations and metadata together, add a changelog entry, and create a Git tag matching the version with a `v` prefix (for example, `v0.1.0`).
