=== A.I. Listing Assistant for WooCommerce ===
Contributors: brandonrevering
Tags: woocommerce, ai, product descriptions, openai 
Requires at least: 6.4
Tested up to: 6.9
Requires PHP: 7.4
Stable tag: 0.1.14
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Generate WooCommerce product draft content from a product image and optional seller notes.

== Description ==

A.I. Product Listing Assistant for WooCommerce helps store admins create a reviewable product draft from a product image and optional notes.

The free version focuses on a simple workflow:
- choose a product image or a custom generation image
- optionally add notes like brand, condition, size, or cost
- generate a draft title
- generate a short description
- generate a long description
- generate a suggested price range
- review everything before applying it to the product editor

Important behavior:
- nothing is auto-published
- the plugin does not overwrite the live product price fields
- suggested price is stored as plugin meta only
- the user still saves or updates the product normally
- the OpenAI API key is stored server-side only 

== Installation ==

1. Upload the plugin folder to `/wp-content/plugins/ai-listing-assistant`.
2. Activate the plugin through the WordPress Plugins screen.
3. Go to **WooCommerce → A.I. Listing Assistant**.
4. Enter your OpenAI API key and save settings.
5. Open a WooCommerce product and use the **A.I. Listing Assistant** box.

== Frequently Asked Questions ==

= Does this change my live WooCommerce price automatically? =

No. The suggested price range is saved only as plugin meta for review.

= Can I use it before the product is saved? =

Yes. On a brand-new product, choose a custom generation image inside the metabox.

= Does the API key get exposed in frontend JavaScript? =

No. Requests are sent server-side only.

== Screenshots ==

1. WooCommerce product edit screen with the A.I. Listing Assistant metabox.
2. Draft preview showing title, short description, long description, and suggested price range.
3. Settings page for OpenAI API key and plugin defaults.

== Changelog ==

= 0.1.13 =
* Updated the plugin text domain and submission metadata for WordPress.org readiness.
* Added GPL license headers to the main plugin file.
* Hardened request sanitization and simplified uninstall cleanup.

= 0.1.12 =
* Added a subtle branded banner treatment to the settings-page hero area.
* Added a Planned Pro Version card to preview future marketplace and advanced features.
* Added spacing polish between settings-side cards for a cleaner layout.

= 0.1.11 =
* Added a more polished WooCommerce settings page layout with a clearer header and cleaner card-based sections.
* Prepared a matching WordPress.org asset bundle with icon and banner sizes for submission.

= 0.1.10 =
* Updated the WooCommerce submenu label to A.I. Listing Assistant for consistent branding.
* Removed the price-range apply checkbox and clarified that price suggestions are informational only.
* Improved apply-state messaging and added a safer empty-preview check.
* Added uninstall cleanup for plugin settings and plugin-owned product meta.
* Tightened the readme for a cleaner submission-ready free version.

= 0.1.9 =
* Updated the metabox title to A.I. Listing Assistant for clearer readability.
* Removed the Pro features coming later box from the free-version UI.
* Tightened the metabox helper copy for a cleaner edit-screen experience.

= 0.1.8 =
* Refocused the free version on title, short description, long description, and suggested price range.
* Reserved tags, bullet highlights, attributes, category suggestions, SEO meta descriptions, and SKU ideas for a future Pro version.

= 0.1.7 =
* Added SEO meta description suggestions to generation, preview, and save flow.
* Added SKU ideas to generation, preview, and save flow.
* Made Apply able to fill the WooCommerce SKU field with the first suggested SKU when the SKU field is empty.

= 0.1.6 =
* Added bullet highlights to draft generation, preview, and apply flow.
* Added attribute suggestions to draft generation and preview.
* Added attribute suggestion saving into plugin meta and WooCommerce product attributes on product save when applied.

= 0.1.4 =
* Fixed the product title apply behavior so the placeholder prompt no longer sits on top of generated titles after applying.
* Polished the draft preview UI with clearer sections, helper text, and quick preview actions.
* Added a clear preview action so it is easier to reset the metabox before generating again.

= 0.1.3 =
* Fixed short description application so the generated short description fills the WooCommerce short description editor more reliably.
* Added an optional setting in the metabox to also set the chosen custom generation image as the product image when applying.
* Repositioned the AI metabox so it loads just below Publish and above Product image.

= 0.1.2 =
* Added a custom generation image picker so drafts can be generated before the product is fully saved.
* Kept the normal WooCommerce save flow intact.

= 0.1.1 =
* Moved the AI metabox lower in the sidebar and made Apply Draft fill the product editor fields client-side instead of writing directly to the database.
* Reduced the chance of edit-screen save conflicts by avoiding background product updates during apply.

= 0.1.0 =
* Initial foundation patch.
