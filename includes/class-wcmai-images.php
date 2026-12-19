<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

/**
 * Shared image assignment and resolution. Keeps old feed meta keys intact.
 * No frontend image filters. No server requests to remote image URLs.
 */
class WCMAI_Images {
    const META_GM_IMAGE = '_gm_image_url';
    const META_GM_ID = '_gm_image_id';
    const META_SOURCE = '_wcmai_gm_source';

    public static function channels() {
        return array( 'gm' => array( 'url' => self::META_GM_IMAGE, 'id' => self::META_GM_ID, 'source' => self::META_SOURCE, 'managed' => '_wcmai_gm_managed_url' ) );
    }
    public static function valid_product( $id ) {
        return function_exists('wc_get_product') && in_array( get_post_type( $id ), array( 'product', 'product_variation' ), true ) && (bool) wc_get_product( $id );
    }
    public static function can_edit( $id ) {
        return self::valid_product( $id ) && current_user_can( 'edit_post', $id );
    }
    public static function http_url( $url ) {
        if ( ! is_string( $url ) || strlen( $url ) > 2000 ) { return ''; }
        $url = esc_url_raw( $url, array( 'http', 'https' ) );
        $parts = wp_parse_url( $url );
        if ( empty( $parts['host'] ) || empty( $parts['scheme'] ) || ! in_array( strtolower( $parts['scheme'] ), array( 'http','https' ), true ) || isset( $parts['user'] ) || isset( $parts['pass'] ) ) { return ''; }
        return $url;
    }
    public static function image_url( $id ) {
        if ( ! $id || 'attachment' !== get_post_type( $id ) || ! wp_attachment_is_image( $id ) ) { return ''; }
        return self::http_url( wp_get_attachment_url( $id ) );
    }
    public static function featured( $id ) {
        $p = wc_get_product( $id );
        if ( ! $p ) { return array( 'id'=>0, 'url'=>'' ); }
        $image = absint( $p->get_image_id() );
        return array( 'id'=>$image, 'url'=>self::image_url( $image ) );
    }
    public static function resolve( $id, $channel = 'gm' ) {
        $channels = static::channels();
        $empty = array( 'id'=>0, 'url'=>'', 'source'=>'none' );
        if ( ! isset( $channels[$channel] ) || ! self::valid_product( $id ) ) { return $empty; }
        $keys = $channels[$channel];
        $source = get_post_meta( $id, $keys['source'], true );
        $saved_id = absint( get_post_meta( $id, $keys['id'], true ) );
        $saved_url = self::http_url( get_post_meta( $id, $keys['url'], true ) );
        $managed = self::http_url( get_post_meta( $id, $keys['managed'], true ) );
        // Export/import tools may directly change the old URL without updating our marker.
        if ( $source && $managed !== $saved_url ) { $source = ''; $saved_id = 0; }
        // A marked fallback is recalculated instead of masquerading as a manual choice.
        // Old URL-only metadata are preserved, including URLs registered on a CDN.
        if ( 'fallback' !== $source ) {
            if ( $saved_id && self::image_url( $saved_id ) ) {
                return array( 'id'=>$saved_id, 'url'=>self::image_url( $saved_id ), 'source'=>'dedicated' );
            }
            if ( $saved_url ) {
                $known_id = attachment_url_to_postid( $saved_url );
                $known_id = self::image_url( $known_id ) ? $known_id : 0;
                return array( 'id'=>$known_id, 'url'=>$saved_url, 'source'=>$source === 'dedicated' ? 'dedicated' : 'legacy' );
            }
        }
        $fallback = static::fallback( $id, $channel );
        $fallback['source'] = $fallback['url'] ? 'fallback' : 'none';
        return $fallback;
    }
    protected static function fallback( $id, $channel ) {
        return self::featured( $id );
    }
    public static function assign( $id, $channel, $attachment ) {
        $channels = static::channels();
        if ( ! isset( $channels[$channel] ) || ! self::can_edit( $id ) ) { return new WP_Error( 'wcmai_permission' ); }
        $url = self::image_url( $attachment );
        if ( ! $url || ! current_user_can( 'read_post', $attachment ) ) { return new WP_Error( 'wcmai_image' ); }
        $keys = $channels[$channel];
        update_post_meta( $id, $keys['url'], $url );
        update_post_meta( $id, $keys['id'], $attachment );
        update_post_meta( $id, $keys['source'], 'dedicated' );
        delete_post_meta( $id, $keys['source'] . '_explicit' );
        update_post_meta( $id, $keys['managed'], $url );
        return static::resolve( $id, $channel );
    }
    public static function reset( $id, $channel ) {
        $channels = static::channels();
        if ( ! isset( $channels[$channel] ) || ! self::can_edit( $id ) ) { return new WP_Error( 'wcmai_permission' ); }
        $keys = $channels[$channel];
        delete_post_meta( $id, $keys['id'] );
        delete_post_meta( $id, $keys['url'] );
        delete_post_meta( $id, $keys['managed'] );
        update_post_meta( $id, $keys['source'], 'fallback' );
        update_post_meta( $id, $keys['source'] . '_explicit', '1' );
        static::sync_fallback( $id, $channel );
        return static::resolve( $id, $channel );
    }
    // Called after WooCommerce save and when a reset is requested. Physical URL retained for exporters using raw SQL.
    public static function sync_fallback( $id, $channel = 'gm' ) {
        $channels = static::channels();
        if ( ! isset( $channels[$channel] ) || ! self::valid_product( $id ) ) { return; }
        $keys = $channels[$channel];
        $source = get_post_meta( $id, $keys['source'], true );
        // Materialize only a fallback explicitly selected by the administrator.
        if ( 'fallback' !== $source || '1' !== get_post_meta( $id, $keys['source'] . '_explicit', true ) ) { return; }
        $raw = self::http_url( get_post_meta( $id, $keys['url'], true ) );
        $managed = self::http_url( get_post_meta( $id, $keys['managed'], true ) );
        if ( $raw && ( 'fallback' !== $source || $raw !== $managed ) ) { return; }
        if ( 'fallback' !== $source && get_post_meta( $id, $keys['id'], true ) ) { return; }
        $image = static::fallback( $id, $channel );
        if ( $image['url'] ) {
            update_post_meta( $id, $keys['url'], $image['url'] );
            update_post_meta( $id, $keys['source'], 'fallback' );
            update_post_meta( $id, $keys['managed'], $image['url'] );
        } else {
            delete_post_meta( $id, $keys['url'] );
            delete_post_meta( $id, $keys['managed'] );
        }
    }
    public static function check( $image ) {
        if ( empty( $image['url'] ) ) { return array( 'status'=>'missing', 'width'=>0, 'height'=>0, 'bytes'=>0 ); }
        $id = absint( $image['id'] );
        $meta = $id ? wp_get_attachment_metadata( $id ) : false;
        $w = absint( $meta['width'] ?? 0 );
        $h = absint( $meta['height'] ?? 0 );
        $bytes = absint( $meta['filesize'] ?? 0 );
        $mime = $id ? get_post_mime_type( $id ) : '';
        $status = 'unknown';
        if ( $id && $mime && ! in_array( $mime, array('image/jpeg','image/webp','image/png','image/gif','image/bmp','image/tiff'), true ) ) { $status = 'format'; }
        elseif ( $w && $h ) {
            $status = ( $w < 500 || $h < 500 ) ? 'small' : ( $w * $h > 64000000 || $bytes > 16000000 ? 'large' : 'dimensions_ok' );
        }
        return array( 'status'=>$status, 'width'=>$w, 'height'=>$h, 'bytes'=>$bytes );
    }
}

/** Resolve without altering WooCommerce's displayed image or other feed plugins. */
function wcmai_get_feed_image_url( $product_id, $channel = 'gm' ) {
    $image = WCMAI_Images::resolve( $product_id, $channel );
    return $image['url'];
}
