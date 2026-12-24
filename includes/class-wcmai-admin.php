<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

/** Site-local display language, independent of WooCommerce product translations. */
function wcmai_it() {
    $pref = get_option( 'wcmai_ui_language', 'auto' );
    return 'it' === $pref || ( ! in_array( $pref, array('it','en'), true ) && 0 === strpos( get_locale(), 'it' ) );
}
function wcmai_t( $en, $it ) { return wcmai_it() ? $it : $en; }

class WCMAI_Admin {
    const META_GM_IMAGE = WCMAI_Images::META_GM_IMAGE;

    public function __construct() {
        add_filter( 'removable_query_args', static function ( $args ) {
            $args[] = 'wcmai_saved';
            return $args;
        } );
        add_action( 'admin_notices', array( $this, 'feed_notice' ) );
        add_action( 'wp_ajax_wcmai_feed_notice', array( $this, 'variation_notice' ) );
        add_action( 'admin_notices', array( $this, 'pro_notice' ) );
        add_filter( 'plugin_action_links_' . plugin_basename( WCMAI_FILE ), array( $this, 'pro_action_link' ), 999 );
        add_action( 'admin_post_wcmai_dismiss_pro', array( $this, 'dismiss_pro' ) );
        add_action( 'add_meta_boxes_product', array( $this, 'add_product_metabox' ) );
        add_action( 'save_post_product', array( $this, 'save_product_meta' ), 30 );
        add_action( 'woocommerce_after_product_object_save', array( $this, 'sync_product' ), 50 );
        add_action( 'woocommerce_product_after_variable_attributes', array( $this, 'variation_fields' ), 20, 3 );
        add_action( 'woocommerce_save_product_variation', array( $this, 'save_variation' ), 20, 2 );
        add_action( 'admin_enqueue_scripts', array( $this, 'admin_assets' ) );
        add_action( 'admin_menu', array( $this, 'menus' ) );
        add_action( 'admin_post_wcmai_language', array( $this, 'save_language' ) );
        add_action( 'wp_ajax_wcmai_set_channel_image', array( $this, 'ajax_set_channel_image' ) );
        add_action( 'wp_ajax_wcmai_delete_channel_image', array( $this, 'ajax_delete_channel_image' ) );
    }
    private function show_pro_offer() {
        if ( ! current_user_can( 'manage_woocommerce' ) ) { return false; }
        if ( ! function_exists( 'wmcaim_fs' ) ) { return false; }
        $fs = wmcaim_fs();
        return is_object( $fs ) && method_exists( $fs, 'is_premium' ) && ! $fs->is_premium()
            && method_exists( $fs, 'can_use_premium_code' ) && ! $fs->can_use_premium_code();
    }
    private function pro_url() {
        return 'https://checkout.freemius.com/plugin/22267/plan/37252/';
    }
    public function pro_action_link( $links ) {
        if ( ! $this->show_pro_offer() ) { return $links; }
        // Freemius uses the 'upgrade' key. Keep one upgrade action, even when
        // its license/opt-in state prevents the SDK from adding its own link.
        if ( ! isset( $links['upgrade'] ) ) {
            $links['upgrade'] = '<a href="' . esc_url( $this->pro_url() ) . '" target="_blank" rel="noopener noreferrer">' . esc_html( wcmai_t( 'Upgrade to PRO', 'Passa a PRO' ) ) . '</a>';
        }
        return $links;
    }
    public function dismiss_pro() {
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_die( esc_html( wcmai_t( 'Permission denied', 'Permesso negato' ) ) );
        }
        check_admin_referer( 'wcmai_dismiss_pro' );
        update_user_meta( get_current_user_id(), 'wcmai_pro_notice_dismissed', '1' );
        wp_safe_redirect( admin_url( 'index.php' ) );
        exit;
    }
    public function pro_notice() {
        $screen = get_current_screen();
        if ( ! $screen || 'dashboard' !== $screen->id || ! current_user_can( 'manage_options' ) || ! $this->show_pro_offer() ) { return; }
        if ( get_user_meta( get_current_user_id(), 'wcmai_pro_notice_dismissed', true ) ) { return; }
        ?>
        <div class="notice notice-info">
            <p><strong><?php echo esc_html( wcmai_t( 'Clean Image: optional PRO tools', 'Clean Image: strumenti PRO facoltativi' ) ); ?></strong></p>
            <p><?php echo esc_html( wcmai_t( 'Manage images for more sales channels, bulk edit, export CSV and review optional AI drafts.', 'Gestisci immagini per più canali, modifica in blocco, esporta CSV e controlla le bozze AI facoltative.' ) ); ?></p>
            <p class="description"><?php echo esc_html( wcmai_t( 'AI requires your own OpenAI API key; API usage costs are separate from the PRO license.', 'L’AI richiede una chiave API OpenAI personale; i costi API sono separati dalla licenza PRO.' ) ); ?></p>
            <p>
                <a class="button button-primary" href="<?php echo esc_url( $this->pro_url() ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( wcmai_t( 'Explore PRO', 'Scopri PRO' ) ); ?></a>
                <a class="button" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=wcmai_dismiss_pro' ), 'wcmai_dismiss_pro' ) ); ?>"><?php echo esc_html( wcmai_t( 'Dismiss permanently', 'Nascondi definitivamente' ) ); ?></a>
            </p>
        </div>
        <?php
    }
    private function render_pro_offer() {
        if ( ! $this->show_pro_offer() ) { return; }
        ?>
        <section class="wcmai-pro-offer" aria-label="<?php echo esc_attr( wcmai_t( 'Optional PRO edition', 'Versione PRO facoltativa' ) ); ?>">
            <div class="wcmai-pro-offer__content">
                <p class="wcmai-pro-offer__eyebrow"><?php echo esc_html( wcmai_t( 'Optional upgrade', 'Upgrade facoltativo' ) ); ?></p>
                <h2><?php echo esc_html( wcmai_t( 'More control over product images with PRO', 'Più controllo sulle immagini prodotto con PRO' ) ); ?></h2>
                <p><?php echo esc_html( wcmai_t( 'Manage Google Merchant, Meta, Pinterest and TikTok Shop images with bulk tools, channel fallbacks and CSV export. Prepare optional AI drafts and review them before approval.', 'Gestisci le immagini per Google Merchant, Meta, Pinterest e TikTok Shop con strumenti massivi, fallback per canale ed esportazione CSV. Prepara bozze AI facoltative e controllale prima di approvarle.' ) ); ?></p>
                <p class="description"><?php echo esc_html( wcmai_t( 'AI requires your own OpenAI API key. OpenAI usage is billed separately from the PRO license. FREE features remain available.', 'L’AI richiede una chiave API OpenAI personale. L’utilizzo di OpenAI è fatturato separatamente dalla licenza PRO. Le funzionalità FREE rimangono disponibili.' ) ); ?></p>
            </div>
            <p class="wcmai-pro-offer__action"><a class="button button-primary" href="<?php echo esc_url( $this->pro_url() ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( wcmai_t( 'Explore PRO options', 'Scopri le opzioni PRO' ) ); ?> &rarr;</a></p>
        </section>
        <?php
    }
    protected function image_class() { return WCMAI_Images::class; }
    protected function channel_labels() { return array( 'gm'=>wcmai_t('Google Merchant image','Immagine Google Merchant') ); }
    protected function page_url( $page = 'wcmai-dashboard' ) { return admin_url( 'admin.php?page=' . $page ); }
    public function add_product_metabox() {
        add_meta_box( 'wcmai_feed_images', wcmai_t('Google Merchant – Clean image','Google Merchant – Immagine pulita'), array($this,'render_product_metabox'), 'product', 'side', 'default' );
    }
    public function render_product_metabox( $post ) {
        wp_nonce_field( 'wcmai_save_meta', 'wcmai_meta_nonce' );
        foreach ( $this->channel_labels() as $key=>$label ) { $this->render_field( $post->ID, $key, 'wcmai_fields[' . $key . ']', $label ); }
    }
    public function variation_fields( $loop, $variation_data, $variation ) {
        $id = absint( $variation->ID );
        if ( ! WCMAI_Images::can_edit( $id ) ) { return; }
        wp_nonce_field( 'wcmai_save_variation_' . $id, 'wcmai_variation_nonce[' . $id . ']', false );
        foreach ( $this->channel_labels() as $key=>$label ) { $this->render_field( $id, $key, 'wcmai_variations[' . $id . '][' . $key . ']', $label ); }
    }
    protected function render_field( $id, $channel, $field, $label ) {
        $class = $this->image_class();
        $image = $class::resolve( $id, $channel );
        $check = $class::check( $image );
        ?>
        <section class="wcmai-field" data-id="<?php echo esc_attr($id); ?>" data-channel="<?php echo esc_attr($channel); ?>">
            <h4><?php echo esc_html($label); ?></h4>
            <div class="wcmai-preview"><?php if ( $image['url'] ) : ?><img src="<?php echo esc_url($image['url']); ?>" alt="" loading="lazy"><?php endif; ?></div>
            <p class="wcmai-source"><?php echo esc_html($this->source_label($image['source'])); ?></p>
            <p class="wcmai-check"><?php echo esc_html($this->check_label($check)); ?></p>
            <input type="hidden" class="wcmai-image-id" name="<?php echo esc_attr($field . '[id]'); ?>" value="">
            <input type="hidden" class="wcmai-operation" name="<?php echo esc_attr($field . '[operation]'); ?>" value="keep">
            <p class="wcmai-url"><code><?php echo esc_html($image['url']); ?></code></p>
            <p><button type="button" class="button wcmai-select"><?php echo esc_html(wcmai_t('Select / upload image','Seleziona / carica immagine')); ?></button>
            <button type="button" class="button wcmai-reset"><?php echo esc_html(wcmai_t('Reset to fallback','Ripristina fallback')); ?></button></p>
            <p class="description"><?php echo esc_html(wcmai_t('Changes are saved with the product or variation. The storefront image is unchanged.','Le modifiche si salvano con il prodotto o la variazione. L’immagine del negozio rimane invariata.')); ?></p>
            <?php $this->extra_field_controls( $id, $channel ); ?>
        </section>
        <?php
    }
    protected function extra_field_controls( $id, $channel ) {}
    public function source_label( $source ) {
        $labels = array(
            'dedicated'=>wcmai_t('Dedicated image','Immagine dedicata'),
            'legacy'=>wcmai_t('Existing image URL (legacy/import)','URL esistente (versione precedente/importazione)'),
            'fallback'=>wcmai_t('Fallback image — review before exporting','Immagine di fallback — verifica prima di esportare'),
            'none'=>wcmai_t('No image','Nessuna immagine'),
        );
        return $labels[$source] ?? $labels['none'];
    }
    public function check_label( $data ) {
        $labels = array(
            'missing'=>wcmai_t('Missing image','Immagine mancante'),
            'unknown'=>wcmai_t('Technical properties unavailable','Proprietà tecniche non disponibili'),
            'format'=>wcmai_t('Review file format','Verifica formato file'),
            'small'=>wcmai_t('Below 500 × 500 px (new Google threshold)','Inferiore a 500 × 500 px (nuova soglia Google)'),
            'large'=>wcmai_t('Above Google file size or pixel limit','Oltre il limite Google di dimensioni o pixel'),
            'dimensions_ok'=>wcmai_t('Known dimensions within limits; visual review still required','Dimensioni note nei limiti; verifica visiva comunque necessaria'),
        );
        return ( $data['width'] && $data['height'] ? $data['width'].' × '.$data['height'].' px — ' : '' ) . ($labels[$data['status']] ?? $labels['unknown']);
    }
    protected function save_fields( $id, $fields ) {
        if ( ! WCMAI_Images::can_edit( $id ) || ! is_array( $fields ) ) { return; }
        $class = $this->image_class();
        foreach ( $this->channel_labels() as $key=>$label ) {
            $field = $fields[$key] ?? null;
            if ( ! is_array( $field ) || ! is_string($field['operation'] ?? null) ) { continue; }
            $op = sanitize_key( $field['operation'] );
            if ( 'reset' === $op ) { $class::reset($id,$key); }
            elseif ( 'select' === $op && is_scalar($field['id'] ?? null) ) {
                $before = get_post_meta( $id, '_gm_image_url', true );
                $saved = $class::assign( $id, $key, absint( $field['id'] ) );
                $after = get_post_meta( $id, '_gm_image_url', true );
                if ( 'gm' === $key && ! is_wp_error( $saved ) && $after && $before !== $after && $after === $saved['url'] ) {
                    $parent = 'product_variation' === get_post_type( $id ) ? wp_get_post_parent_id( $id ) : $id;
                    $ajax = wp_doing_ajax();
                    set_transient( $this->notice_key( $parent, $ajax ), 1, 60 );
                    if ( ! $ajax ) {
                        add_filter( 'redirect_post_location', static function ( $location ) {
                            return add_query_arg( 'wcmai_saved', '1', $location );
                        } );
                    }
                }
            }
        }
    }
    private function notice_key( $id, $ajax ) {
        return 'wcmai_feed_' . get_current_user_id() . '_' . absint( $id ) . '_' . (int) $ajax;
    }

    public function variation_notice() {
        check_ajax_referer( 'wcmai_ai_nonce', 'nonce' );
        $id = isset( $_POST['product'] ) ? absint( $_POST['product'] ) : 0;
        ob_start();
        $this->render_saved_notice( $id, true );
        wp_send_json_success( ob_get_clean() );
    }

    public function feed_notice() {
        global $post, $pagenow;
        if ( 'post.php' === $pagenow && $post instanceof WP_Post && isset( $_GET['wcmai_saved'] ) ) {
            $this->render_saved_notice( $post->ID, false );
        }
    }

    private function render_saved_notice( $id, $ajax ) {
        $key = $this->notice_key( $id, $ajax );
        if ( ! WCMAI_Images::can_edit( $id ) || ! get_transient( $key ) || ! delete_transient( $key ) ) {
            return;
        }
        $plugins = array(
            'webappick-product-feed-for-woocommerce/woo-feed.php' => 'CTX Feed',
            'woo-product-feed-pro/woocommerce-sea.php' => 'Product Feed PRO',
            'wp-all-export/wp-all-export.php' => 'WP All Export',
            'google-listings-and-ads/google-listings-and-ads.php' => 'Google for WooCommerce',
            'best-woocommerce-feed/rex-product-feed.php' => 'Product Feed Manager (RexTheme)',
            'wp-product-feed-manager/wp-product-feed-manager.php' => 'WP Feed Manager',
            'elex-woocommerce-google-product-feed-plugin-basic/elex-product-feed-basic.php' => 'ELEX Google Shopping Basic',
            'product-feed-manager-for-woocommerce/enhanced-ecommerce-google-analytics.php' => 'Conversios',
        );
        $active = array_filter( $plugins, 'is_plugin_active', ARRAY_FILTER_USE_KEY );
        ?>
        <div class="notice notice-success is-dismissible wcmai-feed-notice" role="status">
            <p><strong><?php echo esc_html( wcmai_t( 'Merchant image saved.', 'Immagine Merchant salvata.' ) ); ?></strong>
            <?php if ( $active ) { echo esc_html( wcmai_t( 'Detected plugins: ', 'Plugin rilevati: ' ) . implode( ', ', $active ) ); } ?></p>
            <p><?php echo esc_html( wcmai_t( 'Saving does not update your feed. If your exporter supports custom fields, map this key to image_link and keep the product image when empty.', 'Il salvataggio non aggiorna il feed. Se il tuo esportatore supporta i campi personalizzati, associa questa chiave a image_link e mantieni l’immagine prodotto quando il campo è vuoto.' ) ); ?>
            <label><?php echo esc_html( wcmai_t( 'Copy field name', 'Copia nome campo' ) ); ?>
            <input readonly type="text" value="_gm_image_url" size="16" dir="ltr"></label></p>
            <?php if ( array_diff_key( $active, $this->feed_examples() ) ) : ?>
            <p><?php echo esc_html( wcmai_t( 'For detected plugins without steps below, custom image mapping has not been verified.', 'Per i plugin rilevati senza istruzioni qui sotto la mappatura personalizzata non è verificata.' ) ); ?></p>
            <?php endif; ?>
            <?php foreach ( $this->feed_examples() as $plugin => $example ) :
                if ( isset( $active[ $plugin ] ) ) { $this->feed_example( $example ); }
            endforeach; ?>
            <p><?php echo esc_html( wcmai_t( 'Regenerate the feed and check the exported URL before submitting.', 'Rigenera il feed e controlla l’URL esportato prima dell’invio.' ) ); ?>
            <?php if ( current_user_can( 'manage_woocommerce' ) && function_exists( 'get_plugin_page_hook' ) && get_plugin_page_hook( 'wcmai-guide', 'wcmai-dashboard' ) ) : ?>
            <a href="<?php echo esc_url( $this->page_url( 'wcmai-guide' ) . '#feed' ); ?>"><?php echo esc_html( wcmai_t( 'Check your feed', 'Verifica il feed' ) ); ?></a>
            </p>
            <?php else : ?>
            </p>
            <details><summary><?php echo esc_html( wcmai_t( 'Check your feed', 'Verifica il feed' ) ); ?></summary>
                <?php $wcmai_feed_only = true; include __DIR__ . '/guide.php'; ?>
            </details>
            <?php endif; ?>
        </div>
        <?php
    }

    private function feed_examples() {
        return array(
            'wp-product-feed-manager/wp-product-feed-manager.php' => array(
                'WP Feed Manager', 'wppfm',
                wcmai_t( 'In Feed Manager → Settings → Third party attributes, append _gm_image_url to the comma-separated list without removing existing entries. Leave the field, then open Feed Editor → Google Merchant Centre. Next to image_link click edit beside Featured Image. Choose _gm_image_url, then Save & Generate Feed → View Feed.', 'In Feed Manager → Settings → Third party attributes aggiungi _gm_image_url alla lista separata da virgole senza eliminare le altre voci. Esci dal campo e apri Feed Editor → Google Merchant Centre. Sulla riga image_link fai clic su edit accanto a Featured Image. Scegli _gm_image_url, poi Save & Generate Feed → View Feed.' ),
            ),
            'elex-woocommerce-google-product-feed-plugin-basic/elex-product-feed-basic.php' => array(
                'ELEX Google Shopping Basic', 'elex',
                wcmai_t( 'For simple products, open Create Feed, select XML and map the category. Under Map Attributes → Main image link choose _gm_image_url. Select Save & Continue → Generate Feed → View Feed. Verify the item is present. Variation export was marked Premium in the tested edition.', 'Per prodotti semplici apri Create Feed, scegli XML e associa la categoria. In Map Attributes → Main image link scegli _gm_image_url. Seleziona Save & Continue → Generate Feed → View Feed. Verifica la presenza del prodotto. Nella versione provata le varianti richiedono Premium.' ),
            ),
            'best-woocommerce-feed/rex-product-feed.php' => array(
                'Product Feed Manager (RexTheme)', 'rex',
                wcmai_t( 'Choose Google Shopping. In Required Attributes find Main Image [image_link]. Set Attribute Type to Attribute and select Gm image url under Assigned Values. Check g:image_link in the generated XML.', 'Scegli Google Shopping. In Required Attributes cerca Main Image [image_link]. Imposta Attribute Type su Attribute e seleziona Gm image url in Assigned Values. Controlla g:image_link nel file XML generato.' ),
            ),
            'wp-all-export/wp-all-export.php' => array(
                'WP All Export', 'wpa',
                wcmai_t( 'With the WooCommerce Product Export Add-On active, open All Export → New Export → WooCommerce Products → Customize Export File. For a CSV export, drag Custom Fields → _gm_image_url into the columns. Click the new column, set Column name to image_link and save. Check Preview. This does not configure the Google Shopping template.', 'Con Product Export Add-On per WooCommerce attivo, apri All Export → New Export → WooCommerce Products → Customize Export File. Per il CSV trascina Custom Fields → _gm_image_url tra le colonne. Fai clic sulla nuova colonna, imposta Column name su image_link e salva. Controlla Preview. Questa operazione non configura il modello Google Shopping.' ),
            ),
            'woo-product-feed-pro/woocommerce-sea.php' => array(
                'Product Feed PRO', 'adt',
                wcmai_t( 'In the Google Shopping feed open Field Mapping. Find Main image URL (g:image_link). Open the Main image selector and choose Added Custom Attributes → Gm image url. Check the generated XML before using it.', 'Nel feed Google Shopping apri Field Mapping. Cerca Main image URL (g:image_link). Apri il selettore Main image e scegli Added Custom Attributes → Gm image url. Controlla il file XML generato prima di utilizzarlo.' ),
            ),
        );
    }

    private function feed_example( $example ) {
        list( $name, $slug, $steps ) = $example;
        ?>
        <details class="wcmai-feed-example">
            <summary><strong><?php echo esc_html( $name ); ?></strong> — <?php echo esc_html( wcmai_t( 'Steps and screenshot', 'Passaggi e schermata' ) ); ?></summary>
            <p><?php echo esc_html( $steps ); ?></p>
            <img loading="lazy" style="max-width:100%;height:auto" src="<?php echo esc_url( plugins_url( 'assets/guide/feed-' . $slug . '.png', WCMAI_FILE ) ); ?>" alt="<?php echo esc_attr( $name . ' — image_link / _gm_image_url' ); ?>">
        </details>
        <?php
    }

    public function save_product_meta( $id ) {
        if ( wp_is_post_revision( $id ) || wp_is_post_autosave( $id ) || ! WCMAI_Images::can_edit($id) ) { return; }
        $nonce = isset($_POST['wcmai_meta_nonce']) && is_string($_POST['wcmai_meta_nonce']) ? sanitize_text_field(wp_unslash($_POST['wcmai_meta_nonce'])) : '';
        if ( ! wp_verify_nonce($nonce,'wcmai_save_meta') ) { return; }
        // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Structured payload is validated field by field by save_fields.
        if ( isset($_POST['wcmai_fields']) && is_array($_POST['wcmai_fields']) ) { $this->save_fields($id,wp_unslash($_POST['wcmai_fields'])); }
    }
    public function save_variation( $id, $index ) {
        if ( ! WCMAI_Images::can_edit($id) ) { return; }
        $nonce = isset($_POST['wcmai_variation_nonce'][$id]) && is_string($_POST['wcmai_variation_nonce'][$id]) ? sanitize_text_field(wp_unslash($_POST['wcmai_variation_nonce'][$id])) : '';
        if ( ! wp_verify_nonce($nonce, 'wcmai_save_variation_'.$id) ) { return; }
        // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Structured payload is validated field by field by save_fields.
        if ( isset($_POST['wcmai_variations'][$id]) && is_array($_POST['wcmai_variations'][$id]) ) { $this->save_fields($id,wp_unslash($_POST['wcmai_variations'][$id])); }
    }
    public function sync_product( $product ) {
        if ( ! is_object($product) || ! is_a($product,'WC_Product') ) { return; }
        $class = $this->image_class();
        foreach ( $this->channel_labels() as $key=>$label ) { $class::sync_fallback($product->get_id(),$key); }
    }
    public function admin_assets( $hook ) {
        $screen = get_current_screen();
        if ( ! $screen || ( 'product' !== $screen->post_type && false === strpos($screen->id,'wcmai-') ) ) { return; }
        if ( ! in_array($hook,array('post.php','post-new.php'),true) && false === strpos($screen->id,'wcmai-') ) { return; }
        wp_enqueue_media();
        wp_enqueue_style('wcmai-admin',plugins_url('assets/admin.css',WCMAI_FILE),array(),WCMAI_VERSION);
        wp_enqueue_script('wcmai-admin',plugins_url('assets/js/wcmai-admin.js',WCMAI_FILE),array('jquery','wp-i18n'),WCMAI_VERSION,true);
        wp_localize_script('wcmai-admin','WCMai',array(
            'select'=>wcmai_t('Select image','Seleziona immagine'),
            'use'=>wcmai_t('Use this image','Usa questa immagine'),
            'pending'=>wcmai_t('Selected — save to apply','Selezionata — salva per applicare'),
            'reset'=>wcmai_t('Fallback — save to apply','Fallback — salva per applicare'),
            'review'=>wcmai_t('Technical check after saving','Verifica tecnica dopo il salvataggio'),
            'ajaxUrl'=>admin_url('admin-ajax.php'),
            'nonce'=>wp_create_nonce('wcmai_ai_nonce'),
        ));
    }
    private function ajax_request() {
        check_ajax_referer('wcmai_ai_nonce','nonce');
        $id = isset($_POST['product_id']) && is_scalar($_POST['product_id']) ? absint($_POST['product_id']) : 0;
        $channel = isset($_POST['channel']) && is_string($_POST['channel']) ? sanitize_key(wp_unslash($_POST['channel'])) : 'gm';
        if ( ! WCMAI_Images::can_edit($id) || ! isset($this->channel_labels()[$channel]) ) { wp_send_json_error(array('message'=>wcmai_t('Permission denied or invalid channel','Permesso negato o canale non valido')),403); }
        return array($id,$channel);
    }
    public function ajax_set_channel_image() {
        check_ajax_referer('wcmai_ai_nonce','nonce');
        list($id,$channel) = $this->ajax_request();
        $attachment = isset($_POST['image_id']) && is_scalar($_POST['image_id']) ? absint($_POST['image_id']) : 0;
        if ( ! $attachment && isset($_POST['image_url']) && is_string($_POST['image_url']) ) {
            $url=WCMAI_Images::http_url(esc_url_raw(wp_unslash($_POST['image_url']),array('http','https')));
            $attachment=$url ? attachment_url_to_postid($url) : 0;
        }
        $class=$this->image_class();
        $result=$class::assign($id,$channel,$attachment);
        if ( is_wp_error($result) ) { wp_send_json_error(array('message'=>wcmai_t('Select a permitted media library image','Seleziona un’immagine consentita della libreria media')),400); }
        wp_send_json_success($result);
    }
    public function ajax_delete_channel_image() {
        check_ajax_referer('wcmai_ai_nonce','nonce');
        list($id,$channel) = $this->ajax_request();
        $class=$this->image_class();
        $result=$class::reset($id,$channel);
        if ( is_wp_error($result) ) { wp_send_json_error(array('message'=>wcmai_t('Permission denied','Permesso negato')),403); }
        wp_send_json_success($result);
    }
    public function menus() {
        add_menu_page(wcmai_t('Clean Image','Clean Image'),'Clean Image','manage_woocommerce','wcmai-dashboard',array($this,'dashboard'),'dashicons-format-image',57);
        add_submenu_page('wcmai-dashboard','Dashboard','Dashboard','manage_woocommerce','wcmai-dashboard',array($this,'dashboard'));
        add_submenu_page('wcmai-dashboard',wcmai_t('Language','Lingua'),wcmai_t('Language','Lingua'),'manage_woocommerce','wcmai-language',array($this,'language_page'));
        add_submenu_page('wcmai-dashboard',wcmai_t('User guide','Guida'),wcmai_t('User guide','Guida'),'manage_woocommerce','wcmai-guide',array($this,'guide'));
    }
    public function save_language() {
        if ( ! current_user_can('manage_woocommerce') ) { wp_die(esc_html(wcmai_t('Permission denied','Permesso negato'))); }
        check_admin_referer('wcmai_language');
        $lang=isset($_POST['language']) && is_string($_POST['language']) ? sanitize_key(wp_unslash($_POST['language'])) : '';
        if ( ! in_array($lang,array('auto','it','en'),true) ) { wp_die(esc_html(wcmai_t('Invalid language','Lingua non valida'))); }
        update_option('wcmai_ui_language',$lang);
        wp_safe_redirect($this->page_url('wcmai-language')); exit;
    }
    public function language_page() {
        if ( ! current_user_can('manage_woocommerce') ) { return; }
        $lang=get_option('wcmai_ui_language','auto');
        ?>
        <div class="wrap"><h1><?php echo esc_html(wcmai_t('Interface language','Lingua dell’interfaccia')); ?></h1>
        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
        <?php wp_nonce_field('wcmai_language'); ?><input type="hidden" name="action" value="wcmai_language">
        <fieldset><legend><?php echo esc_html(wcmai_t('Choose the plugin language','Scegli la lingua del plugin')); ?></legend>
        <?php foreach ( array('auto'=>wcmai_t('Automatic (Italian if WordPress is Italian, otherwise English)','Automatica (italiano se WordPress è in italiano, altrimenti inglese)'),'it'=>'Italiano','en'=>'English') as $key=>$label ) : ?>
        <p><label><input type="radio" name="language" value="<?php echo esc_attr($key); ?>" <?php checked($lang,$key); ?>> <?php echo esc_html($label); ?></label></p>
        <?php endforeach; ?></fieldset>
        <button class="button button-primary"><?php echo esc_html(wcmai_t('Save','Salva')); ?></button></form></div>
        <?php
    }
    public function dashboard() {
        if ( ! current_user_can('manage_woocommerce') ) { return; }
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only search/pagination.
        $page=isset($_GET['paged']) && is_scalar($_GET['paged']) ? max(1,absint($_GET['paged'])) : 1;
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only search/pagination.
        $search=isset($_GET['s']) && is_string($_GET['s']) ? sanitize_text_field(wp_unslash($_GET['s'])) : '';
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only search/pagination.
        $type=isset($_GET['catalog_type']) && is_string($_GET['catalog_type']) ? sanitize_key(wp_unslash($_GET['catalog_type'])) : 'all';
        if ( ! in_array($type,array('all','product','product_variation'),true) ) { $type='all'; }
        $q=new WP_Query(array('post_type'=>'all'===$type ? array('product','product_variation') : $type,'post_status'=>array('publish','private','draft','pending'),'posts_per_page'=>25,'paged'=>$page,'s'=>$search,'orderby'=>'ID','order'=>'DESC'));
        $class=$this->image_class();
        $rows=array(); $counts=array('dedicated'=>0,'legacy'=>0,'fallback'=>0,'none'=>0,'review'=>0);
        foreach ( $q->posts as $post ) {
            if ( ! current_user_can('edit_post',$post->ID) ) { continue; }
            $image=$class::resolve($post->ID);
            $check=$class::check($image); $counts[$image['source']]++;
            if ('dimensions_ok'!==$check['status']) { $counts['review']++; }
            $rows[]=array($post,$image,$check);
        }
        ?>
        <div class="wrap wcmai-dashboard"><h1>Clean Image — Dashboard</h1>
        <?php $this->render_pro_offer(); ?>
        <p><?php echo esc_html(wcmai_t('Dedicated feed images for Google Merchant Center. Storefront images remain unchanged.','Immagini dedicate ai feed Google Merchant Center. Le immagini dello shop rimangono invariate.')); ?></p>
        <div class="wcmai-cards">
        <?php foreach(array(wcmai_t('Results in catalog','Risultati nel catalogo')=>$q->found_posts,wcmai_t('Dedicated on this page','Dedicate in questa pagina')=>$counts['dedicated'],wcmai_t('Legacy on this page','Preesistenti in questa pagina')=>$counts['legacy'],wcmai_t('Fallback on this page','Fallback in questa pagina')=>$counts['fallback'],wcmai_t('Missing on this page','Mancanti in questa pagina')=>$counts['none'],wcmai_t('Technical review on this page','Verifica tecnica in questa pagina')=>$counts['review']) as $label=>$value) : ?>
        <div><b><?php echo esc_html(number_format_i18n($value)); ?></b><span><?php echo esc_html($label); ?></span></div>
        <?php endforeach; ?></div>
        <p class="notice notice-info inline"><?php echo esc_html(wcmai_t('Google will enforce a 500 × 500 px minimum from 31 January 2027. Technical checks cannot confirm policy approval.','Google applicherà il minimo di 500 × 500 px dal 31 gennaio 2027. I controlli tecnici non garantiscono l’approvazione.')); ?></p>
        <form method="get" class="wcmai-filter"><input type="hidden" name="page" value="wcmai-dashboard">
        <label><?php echo esc_html(wcmai_t('Search title','Cerca titolo')); ?> <input name="s" value="<?php echo esc_attr($search); ?>"></label>
        <label><?php echo esc_html(wcmai_t('Type','Tipo')); ?> <select name="catalog_type"><?php foreach(array('all'=>wcmai_t('All','Tutti'),'product'=>wcmai_t('Products','Prodotti'),'product_variation'=>wcmai_t('Variations','Variazioni')) as $key=>$label): ?><option value="<?php echo esc_attr($key); ?>" <?php selected($type,$key); ?>><?php echo esc_html($label); ?></option><?php endforeach; ?></select></label>
        <button class="button"><?php echo esc_html(wcmai_t('Filter','Filtra')); ?></button></form>
        <div class="wcmai-table"><table class="widefat striped"><thead><tr><th><?php echo esc_html(wcmai_t('Product','Prodotto')); ?></th><th><?php echo esc_html(wcmai_t('Feed image','Immagine feed')); ?></th><th><?php echo esc_html(wcmai_t('Source','Origine')); ?></th><th><?php echo esc_html(wcmai_t('Technical check','Verifica tecnica')); ?></th></tr></thead><tbody>
        <?php foreach($rows as $row): list($post,$image,$check)=$row; $edit='product_variation'===$post->post_type ? $post->post_parent : $post->ID; ?>
        <tr><td><a href="<?php echo esc_url(get_edit_post_link($edit)); ?>"><?php echo esc_html($post->post_title); ?></a><br>#<?php echo esc_html($post->ID); ?></td><td><?php if($image['url']): ?><img src="<?php echo esc_url($image['url']); ?>" alt="" width="68" height="68" loading="lazy"><?php else: ?>—<?php endif; ?></td><td><?php echo esc_html($this->source_label($image['source'])); ?></td><td><?php echo esc_html($this->check_label($check)); ?></td></tr>
        <?php endforeach; if(!$rows): ?><tr><td colspan="4"><?php echo esc_html(wcmai_t('No editable products found','Nessun prodotto modificabile trovato')); ?></td></tr><?php endif; ?></tbody></table></div>
        <div class="tablenav"><div class="tablenav-pages"><?php echo wp_kses_post(paginate_links(array('base'=>add_query_arg('paged','%#%',$this->page_url()),'format'=>'','current'=>$page,'total'=>max(1,$q->max_num_pages),'add_args'=>array('s'=>$search,'catalog_type'=>$type)))); ?></div></div></div>
        <?php
    }
    public function guide() {
        if ( ! current_user_can('manage_woocommerce') ) { return; }
        ?>
        <div class="wrap wcmai-guide"><h1><?php echo esc_html(wcmai_t('User guide','Guida')); ?> — Clean Image</h1>
        <?php include __DIR__.'/guide.php'; ?></div>
        <?php
    }
}

// Preserve the legacy class alias for integrations using the old name.
if (!class_exists('WC_Multichannel_AI_Image_Manager',false)) { class_alias(WCMAI_Admin::class,'WC_Multichannel_AI_Image_Manager'); }
