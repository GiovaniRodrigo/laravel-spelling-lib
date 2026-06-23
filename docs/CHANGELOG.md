# Changelog

All notable changes to this project are documented in this file.
Format follows [Keep a Changelog](https://keepachangelog.com/en/1.0.0/).

---

## [2.0.0] - 2026-06-23

### Changed
- **README.md** fully rewritten for Packagist — badges, feature list, code examples for pt_BR and en_US, checkers table, and architecture diagram.
- **composer.json** — improved `description`, added `keywords`, `homepage`, `support`, `suggest`, `autoload-dev`, and `minimum-stability`.
- `ext-enchant` moved from `require` to `suggest` — the library works without it (`SpellingFactory` gracefully skips `EnchantChecker` when the extension is absent).

---

## [1.1.0] - 2026-04-24

### Added
- `PortugueseRulesChecker`: validates 2009 Spelling Reform rules (trema removal, open diphthong accents, hyphenation) and pt_BR conventions (months/days in lowercase).
- `AmericanEnglishRulesChecker`: validates US spelling (vs UK) and capitalization (pronoun `I`, capitalized months/days).
- `SpellingFactory::createDefault()` now includes `PortugueseRulesChecker` in the default pt_BR stack.

---

## [1.0.0] - 2026-04-24

### Added
- Initial project structure using the Composite design pattern.
- `SpellingCheckerInterface` contract with `isValid()` and `getSuggestions()`.
- `EnchantChecker` for system dictionary support via `ext-enchant`.
- `InflectorChecker` using Doctrine Inflector for word normalization.
- `CompositeSpellingChecker` for chaining checkers with unanimous AND logic.
- `SimpleSpellingChecker` for in-memory custom word allowlists.
- `SpellingFactory::createDefault()` for zero-config pt_BR setup.
- PHPUnit test suite (unit + integration).
