# Changelog

All notable changes to `tiptap_office` are documented here. The format follows
[Keep a Changelog](https://keepachangelog.com/en/1.1.0/) and the project uses [SemVer](https://semver.org/).

## 2.2.0 - 2026-12-18

### Changed

- mammoth updated from 1.13.0 to 1.13.1 (clearer error for documents without a root element; HTML escaping
  in its Markdown writer, which this plugin does not use).
- The URL of mammoth is built from the folder where the plugin is installed, instead of a fixed path.

### Added

- PHPUnit tests of `plugininfo` and Behat scenarios for the Import from Word button (shown with
  `tiptap/office:use`, hidden without it or when the plugin is disabled).
- Documentation in English and Brazilian Portuguese, published at
  <https://moodle-by-kelsoncm.github.io/moodle-tiptap_office/>.

## 2.1.0 - 2026-11-24

### Changed

- Published as a separate plugin. Until `editor_tiptap` 2.0.0 it was bundled with the editor; from 2.0.1
  each site decides whether to install it, because it matches a third-party TinyMCE plugin.
- Sites that installed it with `editor_tiptap` 2.0.0 upgrade in place (same component, higher version).

## 2.0.0 - 2026-11-23

### Added

- Import from Word (`.docx`) in the TipTap editor, converted in the browser by `mammoth` 1.13.0. The
  document never leaves the browser.
