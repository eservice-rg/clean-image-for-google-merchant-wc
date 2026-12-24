<?php
if ( ! defined('ABSPATH') ) { exit; }
$wcmai_chapters=array(
    'start'=>array(wcmai_t('Getting started','Da dove iniziare'), array(
        wcmai_t('Activate WooCommerce and this plugin. Open Clean Image → Dashboard to inspect the catalog.','Attiva WooCommerce e questo plugin. Apri Clean Image → Dashboard per controllare il catalogo.'),
        wcmai_t('Edit a product, select a dedicated image and save. For variable products, open the relevant variation and save the variation changes.','Modifica un prodotto, seleziona un’immagine dedicata e salva. Per i prodotti variabili apri la variazione interessata e salva le modifiche.'),
        wcmai_t('Check whether your exporter can map _gm_image_url to image_link. Test a sample of the generated feed before submitting.','Verifica se il tuo esportatore può associare _gm_image_url a image_link. Controlla un campione del feed prima di inviarlo.'))),
    'dashboard'=>array('Dashboard',array(
        wcmai_t('Results in catalog: matching products and variations for this search. Other cards count only editable records on the current page (25 per page), not the entire store.','Risultati nel catalogo: prodotti e variazioni corrispondenti alla ricerca. Le altre schede contano solo le voci modificabili della pagina corrente (25 per pagina), non tutto lo shop.'),
        wcmai_t('Dedicated: selected explicitly. Legacy: URL from a previous version or import. Fallback: WooCommerce product image. Missing: no usable URL.','Dedicate: selezionate esplicitamente. Preesistenti: URL da versioni precedenti o importazione. Fallback: immagine WooCommerce. Mancanti: nessun URL utilizzabile.'),
        wcmai_t('Technical review: missing image, unknown properties or a known format, size or resolution concern. This is not a Merchant Center verdict.','Verifica tecnica: immagine mancante, proprietà sconosciute o problema noto di formato, peso o risoluzione. Non è un verdetto di Merchant Center.'),
        wcmai_t('Search title and Type restrict the table. The product link opens its editor; variations link to their parent product.','Cerca titolo e Tipo restringono la tabella. Il collegamento apre l’editor del prodotto; le variazioni rimandano al prodotto padre.'))),
    'product'=>array(wcmai_t('Product and variation editor','Editor prodotto e variazioni'),array(
        wcmai_t('Select / upload image: opens the WordPress media library. Select an existing attachment or upload a new one.','Seleziona / carica immagine: apre la libreria media WordPress. Seleziona un allegato esistente o caricane uno nuovo.'),
        wcmai_t('Reset to fallback: removes the dedicated assignment after saving. It does not delete the file from the media library.','Ripristina fallback: rimuove l’assegnazione dedicata dopo il salvataggio. Non elimina il file dalla libreria media.'),
        wcmai_t('Source, URL and technical check describe the effective feed image. The preview of a pending change is not yet saved.','Origine, URL e verifica tecnica descrivono l’immagine feed effettiva. L’anteprima di una modifica in attesa non è ancora salvata.'),
        wcmai_t('Save the product or variation. The standard shop image and gallery remain unchanged.','Salva il prodotto o la variazione. L’immagine standard e la galleria dello shop rimangono invariate.'))),
    'feed'=>array(wcmai_t('Images ready? Now send them to Google Merchant Center','Hai preparato le immagini? Ora inviale a Google Merchant Center'),array(
        wcmai_t('Open a test copy of the feed that actually supplies Merchant Center. Choose a simple product, a variation with a dedicated image and a product with no override. Note their IDs and expected image URLs.', 'Apri una copia di prova del feed usato da Merchant Center. Scegli un prodotto semplice, una variante con immagine dedicata e un prodotto senza sostituzione. Annota ID e URL attesi.'),
        wcmai_t('Find image_link in the field mapping. If the exporter supports protected custom fields, choose _gm_image_url as the source, never as fixed text. Keep the original image as fallback. If either option is unavailable, leave the live mapping unchanged.', 'Cerca image_link nella mappatura. Se l’esportatore supporta i campi personalizzati protetti, scegli _gm_image_url come origine, mai come testo fisso. Mantieni l’immagine originale come fallback. Se manca una delle opzioni, lascia invariato il feed attivo.'),
        wcmai_t('Regenerate the test feed. Find each ID and open its image_link URL in a private window. Check that the variation shows its own image and the untouched product still has its original. A correct URL does not guarantee Merchant Center approval.', 'Rigenera il feed di prova. Cerca ogni ID e apri l’URL di image_link in una finestra privata. Verifica che la variante mostri la propria immagine e il prodotto intatto conservi l’originale. Un URL corretto non garantisce l’approvazione di Merchant Center.'),
        wcmai_t('For a large catalog, the PRO bulk editor lets you work on multiple products. Feed mapping is still required.', 'Per cataloghi ampi, l’editor in blocco della PRO permette di lavorare su più prodotti. La mappatura del feed resta necessaria.'),
        wcmai_t('For developers, wcmai_get_feed_image_url($product_id) resolves the current image from the assignment and product fallback. Raw metadata exporters receive a URL only after a dedicated assignment or an explicit Reset to fallback. An untouched product is resolved dynamically, without writing metadata; configure the exporter to fall back to the product image. Legacy URLs are preserved.','Per gli sviluppatori, wcmai_get_feed_image_url($product_id) risolve l’immagine usando assegnazione e fallback. Gli esportatori che leggono direttamente i metadati ricevono un URL solo dopo un’assegnazione dedicata o il comando esplicito Ripristina fallback. Un prodotto intatto viene risolto dinamicamente, senza scrivere metadati; configura l’esportatore per usare l’immagine prodotto in assenza del campo. Gli URL preesistenti sono preservati.'),
        wcmai_t('Google’s 500 × 500 px minimum applies from 31 January 2027; Google recommends larger images. Review the real product, text overlays, logos and other policy requirements manually, including crawl accessibility. External URLs are never fetched by this plugin.','Il minimo Google di 500 × 500 px si applica dal 31 gennaio 2027; Google consiglia immagini più grandi. Verifica manualmente prodotto reale, scritte, loghi e altri requisiti, inclusa l’accessibilità ai crawler. Il plugin non scarica gli URL esterni.'))),
    'language'=>array(wcmai_t('Language','Lingua'),array(
        wcmai_t('Automatic: Italian when the site locale is Italian, English otherwise. Select Italiano or English to override the automatic choice; save to apply.','Automatica: italiano se la lingua del sito è italiana, inglese altrimenti. Seleziona Italiano o English per forzare la scelta e salva.'),
        wcmai_t('This changes the plugin interface only; product data, image assignments and feed URLs stay the same. Freemius and WordPress native screens may follow their own language.','Cambia solo l’interfaccia del plugin; dati, assegnazioni e URL restano uguali. Le schermate native di Freemius e WordPress possono seguire la propria lingua.'))),
);
if ( ! empty( $wcmai_feed_only ) ) {
    echo '<ol>';
    foreach ( $wcmai_chapters['feed'][1] as $wcmai_entry ) {
        echo '<li>' . esc_html( $wcmai_entry ) . '</li>';
    }
    echo '</ol>';
    return;
}
?>
<nav aria-label="<?php echo esc_attr(wcmai_t('Chapters','Capitoli')); ?>"><ul>
<?php foreach($wcmai_chapters as $wcmai_id=>$wcmai_item): ?><li><a href="#<?php echo esc_attr($wcmai_id); ?>"><?php echo esc_html($wcmai_item[0]); ?></a></li><?php endforeach; ?>
</ul></nav>
<?php foreach($wcmai_chapters as $wcmai_id=>$wcmai_item): ?>
<section id="<?php echo esc_attr($wcmai_id); ?>"><h2><?php echo esc_html($wcmai_item[0]); ?></h2><ul>
<?php foreach($wcmai_item[1] as $wcmai_entry): ?><li><?php echo esc_html($wcmai_entry); ?></li><?php endforeach; ?></ul>
<?php if ( 'feed' === $wcmai_id ) :
    foreach ( $this->feed_examples() as $wcmai_example ) { $this->feed_example( $wcmai_example ); }
endif; ?>
<?php $wcmai_file='assets/guide/'.(wcmai_it()?'it':'en').'/'.$wcmai_id.'.png'; if (is_file(plugin_dir_path(WCMAI_FILE).$wcmai_file)): ?>
<figure><a href="<?php echo esc_url(plugins_url($wcmai_file,WCMAI_FILE)); ?>"><img src="<?php echo esc_url(plugins_url($wcmai_file,WCMAI_FILE)); ?>" alt="<?php echo esc_attr($wcmai_item[0]); ?>" loading="lazy"></a><figcaption><?php echo esc_html(wcmai_t('Screenshot from the test installation; click to enlarge.','Schermata dell’installazione di collaudo; fai clic per ingrandire.')); ?></figcaption></figure>
<?php endif; if ('feed'===$wcmai_id): ?><p><a href="https://support.google.com/merchants/answer/6324350" target="_blank" rel="noopener noreferrer"><?php echo esc_html(wcmai_t('Official Google image requirements','Requisiti ufficiali Google per le immagini')); ?></a></p><?php endif; ?>
</section>
<?php endforeach; ?>
