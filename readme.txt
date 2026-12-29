=== Clean Image for Google Merchant ===
Contributors: merchantpure
Tags: woocommerce, google merchant, product image, feed image
Requires at least: 6.2
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 2.0.2
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Manage separate Google Merchant product feed images without modifying WooCommerce storefront images.

== Description ==

**Google Merchant rejecting your product images? Your store should not have to pay the price.**

A promotional badge, a SALE banner or text overlay may work perfectly on your WooCommerce storefront, but it can cause a product image to be disapproved in Google Merchant Center. Affected products can stop appearing in Shopping ads and free listings. If your catalog has hundreds or thousands of products, manually preparing replacement photos can take hours of work, while changing the original storefront images can compromise your promotions.

**Keep your storefront images. Send a clean image to your feed instead.**

Clean Image gives you a dedicated workspace for assigning separate Google Merchant images to WooCommerce products and variations without changing their storefront photos. Use FREE with a compatible feed exporter, or upgrade to PRO for bulk operations, optional AI-assisted image preparation and additional sales channels. Start with FREE, watch the tutorial below and verify a sample feed before updating your live catalog.

= FREE — control your Google Merchant images =

* Choose Media Library images for products and variations without changing your storefront.
* Search and filter the dashboard; review dedicated, legacy, fallback and missing images.
* Check known dimensions and formats; reset assignments without deleting media.
* Keep existing _gm_image_url metadata.
* English and Italian interface and illustrated guide.
* No paid license, account or AI key required.

= FREE video tutorial =

https://youtu.be/eFtYuqwIG3M

= PRO — let AI prepare your feed images =

**Already have a product photo? Skip preparing and uploading a second image by hand.** In PRO, click Prepare AI edit (review required), select Queue paid AI edit and confirm. OpenAI returns a draft saved in WordPress. Compare, approve and assign it to your channel, or reject it. Your storefront stays unchanged.

**Practical examples:**

* Shoes with a SALE banner: request removal of the added promotion, preserving actual product and branding.
* Handbag on a busy background: request a transparent PNG from the existing photo, without manually editing or uploading a new file.
* 500 products: select up to 25 rows per bulk action and queue AI edits by channel instead of preparing 500 separate uploads. Review each draft.

AI aims to preserve packaging, labels and product details; check results for errors. AI is optional. Your own OpenAI API key is required; API credits and usage costs are billed separately to you, not included in PRO.

= More reasons to upgrade to PRO =

* **Four channels:** Google Merchant, Facebook / Meta, Pinterest and TikTok Shop, with independent product and variation images.
* **Bulk editor:** assign media, reset or queue paid AI edits for selected rows.
* **Channel defaults:** fallback images if no dedicated or actual product image exists.
* **CSV export:** resolved URLs in batches with progress, cancellation and ID ranges.
* **AI review queue:** compare source and draft, inspect provenance indicators, approve or reject. Originals are preserved.

Download FREE today. Upgrade for AI and multi-channel management.

= PRO video tutorial =

https://youtu.be/j7zImnld8FE

**[Explore Clean Image Pro — view current pricing and license options](https://checkout.freemius.com/plugin/22267/plan/37252/)**

= How it works with your feed exporter =

1. Edit a WooCommerce product or variation, select a dedicated Google Merchant image and save.
2. Review its source and technical checks in Clean Image > Dashboard.
3. Map _gm_image_url to image_link in a compatible feed exporter, falling back to the product image for empty fields. Verify a sample feed.

Developers can use wcmai_get_feed_image_url($product_id) including fallback. Unconfigured products are not modified automatically. Clean Image manages images, not feed submission. FREE does not edit image contents. See [Google image requirements](https://support.google.com/merchants/answer/6324350); Google announced a 500 × 500 pixel minimum from January 31, 2027.

== External services ==

Freemius handles optional accounts, upgrades and licensing ([privacy](https://freemius.com/privacy/), [terms](https://freemius.com/terms/)). FREE does not require OpenAI.

PRO only: enabled and confirmed AI jobs send images to https://api.openai.com/v1/images/edits and are billed separately by OpenAI. See [API pricing](https://openai.com/api/pricing/) and [privacy](https://openai.com/policies/privacy-policy/). Review identity, policies and AI metadata before approval.

== Installation ==

1. Back up your database and plugin; test updates first.
2. Install and activate WooCommerce (required), then Clean Image.
3. Open Clean Image > Dashboard and assign an image on a product.
4. Save, map the field in your exporter and verify a sample feed.

== Frequently Asked Questions ==

= What problem does Clean Image solve? =

Use a product-only feed image while retaining storefront graphics.

= Do I need WooCommerce? =

Yes. Install and activate it first. Disabling WooCommerce suspends management but preserves assignments.

= Is FREE really usable without a subscription? =

Yes. Google Merchant image assignments, variations, dashboard, checks, fallbacks and both languages are free.

= Will it modify the storefront? =

No. The WooCommerce featured image, gallery and original files remain unchanged.

= Can I choose images for product variations? =

Yes. Each variation may have its own image. PRO supports independent variation assignments for all four channels.

= What if I have not chosen a dedicated feed image? =

The resolver uses the actual product image when available without writing metadata on ordinary saves. Set a fallback for empty fields in raw-metadata exporters.

= What happens to legacy URLs after updating? =

Existing _gm_image_url values are preserved. Imported/old URLs are labelled legacy.

= Does Reset to fallback delete the image? =

No. It changes the feed assignment to fallback and leaves the attachment intact.

= Can I use my existing feed exporter? =

The guide illustrates Product Feed PRO, Product Feed Manager (RexTheme), WP Feed Manager, ELEX Google Shopping Basic (simple products) and WP All Export with the WooCommerce Product Export Add-On (CSV). Detection alone does not guarantee mapping support. Test empty values and variations before using a live feed.

= Does it submit products to Google Merchant Center? =

No. Use your feed exporter. PRO exports a CSV of image URLs.

= What is checked locally? =

Known image dimensions and formats. Image contents, remote URL availability and policy compliance are not certified.

= Does it guarantee acceptance by Google? =

No. Review product accuracy, overlays, resolution, accessibility and [Google requirements](https://support.google.com/merchants/answer/6324350).

= Which languages are supported? =

English and Italian interfaces and guides. Automatic mode follows WordPress (Italian or otherwise English); you can override it.

= What is the difference between FREE and PRO? =

FREE assigns Google Merchant images; PRO adds AI-assisted preparation, three channels, bulk operations, defaults and CSV.

= Can I manage multiple products at once? =

Yes, in PRO. Select up to 25 rows per operation, a channel and action (assign, reset or paid AI edit); confirm and apply.

= How do channel defaults work in PRO? =

A channel default is used only when there is no dedicated or actual product image. Never submit generic placeholders as actual product photos.

= What can I export with PRO? =

Resolved URLs for four channels, published products and public variations by default. Choose ID ranges or include editable unpublished items for internal use. Keep the page open until download starts; cancelling leaves data unchanged.

= Can I create a feed image with AI instead of uploading one? =

Yes, in PRO. Open Prepare AI edit, select Queue paid AI edit, confirm and review in the AI queue. Approve only accurate product images. The source must be a supported local product image.

= Will AI automatically replace my original photo? =

No. Approve drafts before assignment. Originals are preserved; rejection does not delete media.

= Does the PRO license include OpenAI usage? =

No. Create your own [OpenAI API key](https://platform.openai.com/api-keys) and enable billing. You pay for API usage separately. Failed paid requests are not retried automatically. AI is optional; all other PRO tools work without it.

= Does PRO certify AI image provenance? =

No. It detects certain C2PA/IPTC PNG indicators without re-encoding results, not signature verification or compliance.

= How do I upgrade to PRO? =

Use the [official Pro checkout](https://checkout.freemius.com/plugin/22267/plan/37252/) or in-plugin upgrade. Back up, test and follow instructions; keep only the intended edition active. Existing Google Merchant metadata is retained.

== Screenshots ==

1. FREE — Dashboard with image sources and technical checks.
2. FREE — Google Merchant image selection in the WooCommerce product editor.
3. FREE and PRO — English, Italian or automatic interface language.
4. PRO — Google Merchant, Facebook / Meta, Pinterest and TikTok Shop image assignments (demo).
5. PRO — Bulk image editor with channel selection and actions (demo).
6. PRO — AI queue, source and draft previews (synthetic test images).
7. PRO — Channel defaults and optional AI configuration; API key hidden.
8. FREE — Feed reminder after saving a dedicated image, with the image_link field highlighted in Product Feed PRO.

== Changelog ==

= 2.0.2 =
* Show a dismissible feed reminder when the dedicated Merchant image URL changes.
* Explain how to check image_link, variation URLs and product-image fallback in English and Italian.

= 2.0.1 =
* Adds a bilingual PRO upgrade panel in the Clean Image dashboard and a WordPress dashboard-only notice with permanent per-user dismissal.
* Restores the plugin-list upgrade link without duplicating Freemius links. No promotion for the premium edition or enabled premium license.
* Clarifies that AI requires a personal OpenAI API key and separate usage charges.
* Keeps FREE image assignment, feed metadata, WooCommerce storefront imagery and existing exporter behavior unchanged.


= 2.0.0 =
* Enforces the WooCommerce dependency, including WordPress versions before native dependency management.
* Dedicated product and variation feed image selection and paginated dashboard.
* Local technical checks and clear dedicated, legacy and fallback source labels.
* Italian and English interfaces and an integrated guide.
* Existing feed metadata retained; ordinary product saves no longer write unconfigured assignments.
* FREE application runtime isolated from paid features.

= 2.0.0-rc.4 =
* Synchronized edition release; no change to FREE feed behavior.

= 2.0.0-rc.3 =
* Synchronized release with PRO; no change to FREE feed behavior.

= 2.0.0-rc.2 =
* Fixed writes on ordinary WooCommerce product and import saves. Untouched products now use a dynamic fallback; only explicit Reset to fallback persists and tracks the fallback URL.

= 2.0.0-rc.1 =
* Separate FREE runtime from the paid features.
* Added product variation image selection, dashboard, bilingual UI and guide.
* Added local technical information and object-level permissions.
* Retained legacy feed metadata and Freemius product identity.
* Pre-release build for isolated testing, not submitted to WordPress.org.
