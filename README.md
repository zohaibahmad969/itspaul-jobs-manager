# Jobs Manager

A child theme for **Hello Elementor** that provides workhours, quotes and PDF generation features for a site.

## Summary

- **Purpose:** Provides backend pages, AJAX endpoints and PDF generation (via TCPDF) for managing jobs, operator workhours, quotes and time tracking.
- **Stack:** PHP (WordPress child theme), TCPDF vendor bundle, JavaScript for admin/child UI, ACF (plugin) + WP SMS (plugin), ACF JSON export included.

## Installation (as a child theme)

1. Ensure the parent theme **Hello Elementor** is installed and active.
2. Copy the `jobs-manager` folder into `wp-content/themes/` on your WordPress site.
3. In the WordPress admin, go to **Appearance → Themes** and activate the *Jobs Manager* child theme.
4. Install and activate the required plugins: **Advanced Custom Fields (ACF)** and **WP SMS**.
5. Ensure required PHP extensions are available (typical for TCPDF: GD or imagick optional) and PHP 7.4+ is recommended.

## Development / Usage notes

- The theme contains AJAX endpoints under `inc/ajax/` for PDF generation and data fetching.
- Requires the **ACF** plugin and **WP SMS** plugin to be active for full functionality.
- PDF generation uses the bundled `vendor/tcpdf/` library; review `vendor/tcpdf/examples/` for examples.
- Custom admin pages and logic are in `inc/admin-pages/`.
-- ACF (Advanced Custom Fields) JSON export is present as `acf-json-exported.json` — when ACF is active this file can be used to import or will be detected by ACF's local JSON feature.

## File Structure (high level)

- `functions.php` — plugin bootstrap and core hooks.
- `inc/` — supporting PHP code, admin pages, and AJAX handlers.
- `assets/` — frontend and admin CSS/JS assets.
- `vendor/tcpdf/` — bundled TCPDF library for PDF creation.
- `acf-json-exported.json` — exported ACF field groups used by the plugin.

## Common Tasks

- To regenerate PDFs: use the plugin UI or call the AJAX endpoints in `inc/ajax/generate-pdf.php` or `inc/ajax/generate-pdf-quotes.php`.
- To add or modify admin screens: edit files in `inc/admin-pages/`.

## Contributing

If you'd like to contribute:

1. Open an issue describing the change or bug.
2. Submit a pull request with focused commits and a clear description.

## License

No license file is included in this repository. Add a `LICENSE` file or check with the project owner for licensing terms.

## Contact

For questions, contact the repository owner or maintainer.
