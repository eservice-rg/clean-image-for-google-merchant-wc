# Clean Image for Google Merchant — FREE 2.0.2

![Clean Image for Google Merchant](.github/assets/banner-772x250.png)

Separate your WooCommerce storefront photography from the images used in your Google Merchant Center product feed. Keep your original images, product galleries and storefront design unchanged.

**[Install from WordPress.org](https://wordpress.org/plugins/clean-image-for-google-merchant-wc/)** · **[Explore PRO](https://checkout.freemius.com/plugin/22267/plan/37252/)**

## FREE features

- Dedicated images for products and variations; existing storefront images remain intact.
- Paginated dashboard, search, filters, source labels and local technical checks.
- Safe fallback handling and compatibility with the established `_gm_image_url` metadata.
- English and Italian interface and illustrated guide.
- No paid license or OpenAI key is required for the FREE image-management features.

![Dashboard](.github/assets/screenshot-1.png)

## PRO is available separately

Prepare feed images from existing product photography with optional AI-assisted editing through OpenAI, review the result before assigning it and manage Google Merchant, Facebook / Meta, Pinterest and TikTok Shop in one place. PRO also adds bulk operations, channel defaults and CSV export. The OpenAI API key and usage charges are your responsibility; AI is optional. [View PRO pricing and licensing](https://checkout.freemius.com/plugin/22267/plan/37252/).

This repository contains **only the FREE edition**. Premium runtime and licensing distribution remain separate via Freemius.

## Install and configure

1. Install and activate WooCommerce, then install Clean Image from WordPress.org or the installable ZIP in Releases.
2. Open Clean Image > Dashboard; assign a dedicated image in a product or variation.
3. Configure your compatible feed exporter to use `_gm_image_url` as `image_link`, using the actual product image for empty fields. Verify a sample feed before submitting. Developers can call `wcmai_get_feed_image_url($product_id)`.

Requires WordPress 6.2+, PHP 7.4+ and active WooCommerce. Clean Image does not submit shopping feeds or guarantee approval by advertising platforms.

## Source and licenses

The installable plugin source lives at the repository root; [readme.txt](readme.txt) includes the changelog, FAQs and external-service notices. The optional Freemius SDK retains its own bundled license. This repository is GPL-2.0-or-later; third-party components retain their respective licenses.

## Italiano

Gestisci immagini separate per Google Merchant Center senza modificare il catalogo WooCommerce. La FREE include prodotti, variazioni, dashboard, controlli tecnici e guida bilingue. La PRO, distribuita separatamente, include AI facoltativa con revisione, canali aggiuntivi, editor massivo, fallback ed export CSV. L'uso di OpenAI è a carico dell'utente.

## Support

[WordPress.org support forum](https://wordpress.org/support/plugin/clean-image-for-google-merchant-wc/) · [e-Service](https://www.e-service-online.com)

Copyright Davide Puzzo — e-Service.
