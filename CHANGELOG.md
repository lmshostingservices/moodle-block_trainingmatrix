## [1.2.9] - 2026-12-07

- Code-quality release: passes Moodle's plugin checks (coding style, documentation comments, stylesheet). No changes to features or settings.

## [1.2.8] - 2026-11-02

Tested on Moodle 4.5, 5.0, 5.1, 5.2 and 5.3.

- Removed ~280 lines of unreachable legacy rendering (hard-coded English, inline <style>).
- Card styling is loaded through the plugin stylesheet rather than a <link> inside the page body.
- Requires Training Matrix 1.0.21; supported range 4.5–5.3.

## [1.2.7] - 2026-10-12

- Graduate the approved premium-light learner design with all enrolled courses, native expandable details, search and filters.
- Show only authorised stored Certificate Pro PDF downloads alongside matching courses.
- Require Training Matrix 1.0.19.

## [1.2.6] - 2026-10-12

- Connect the learner block to the integrated My Training view.
- Require the compatible Training Matrix parent release.
- Align the declared compatibility target with the training suite.

## [v1.2.2] - 2025-12-23

### Security
- Added Privacy API provider for GDPR compliance

# Changelog - My Training Progress Block

All notable changes to this plugin will be documented in this file.

## [1.2.1] - 2025-12-22

### Changed
- Added official Moodle 5.x compatibility declaration (`$plugin->supported = [400, 500]`)



## [1.2.0] - 2025-12-20

### Fixed
- Removed empty folders that caused Moodle plugin validation errors
- Corrected ZIP folder structure (trainingmatrix/ not block_trainingmatrix/)
- Aligned UI with lms-labs.com design system (Inter font)

### Changed
- Versioned ZIP filename (block_trainingmatrix_v1.2.0.zip)

## [1.1.0] - 2025-12-17

### Added
- Staff member view of training compliance status
- Visual progress indicators for required training
- Integration with local_trainingmatrix plugin

## [1.0.0] - 2025-12-15

### Added
- Initial release
- Dashboard block for staff training progress
- Moodle 4.0+ compatibility
