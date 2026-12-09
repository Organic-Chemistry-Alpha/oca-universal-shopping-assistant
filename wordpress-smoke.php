<?php
/** WP-CLI integration test for an empty, disposable WooCommerce installation. */
if ( ! defined( 'WP_CLI' ) || ! WP_CLI || '1' !== getenv( 'OCA_ASSISTANT_TEST' ) ) {
    throw new RuntimeException( 'Run only on a disposable shop with OCA_ASSISTANT_TEST=1.' );
}
$mode = $args[0] ?? 'standalone';
function oca_qa_check( $ok, string $message ): void {
    if ( is_wp_error( $ok ) ) {
        throw new RuntimeException( $message . ': ' . $ok->get_error_message() );
    }
    if ( ! $ok ) {
        throw new RuntimeException( $message );
    }
}
function oca_qa_ask( array $params ): array {
    $request = new WP_REST_Request( 'POST', '/oca-assistant/v1/ask' );
    $request->set_body_params( $params + array( 'lang' => 'en' ) );
    $response = rest_do_request( $request );
    oca_qa_check( 200 === $response->get_status(), 'REST status for ' . ( $params['intent'] ?? 'message' ) . ': ' . wp_json_encode( $response->get_data() ) );
    $answer = $response->get_data();
    oca_qa_check( is_string( $answer['text'] ) && '' !== $answer['text'], 'Expected a readable answer' );
    oca_qa_check( is_array( $answer['links'] ) && is_array( $answer['products'] ), 'Expected product/link arrays' );
    return $answer;
}

wp_set_current_user( 0 );
if ( 'profiles' === $mode ) {
    $profiles = OCA\Universal\profiles();
    oca_qa_check( count( $profiles ) === 18, 'The fixture needs all 18 engine profile plugins' );
    foreach ( $profiles as $id => $profile ) {
        // Use the official importer; catalogue queries must mirror the currently active profile.
        oca_qa_check( OCA\Universal\activate_profile( $id, true, true ), 'Activate ' . $id );
        $expected = array_map( 'intval', OCA\Universal\example_ids( $id ) );
        $answer   = oca_qa_ask( array( 'intent' => 'catalog', 'message' => 'Catalogue' ) );
        $found    = array_map( 'intval', array_column( $answer['products'], 'id' ) );
        sort( $found );
        sort( $expected );
        oca_qa_check( count( $expected ) === 4 && $found === $expected, 'Catalogue scope for ' . $id );
        oca_qa_check( $answer['profile'] === wp_strip_all_tags( $profile['label'] ), 'Profile label for ' . $id );
        foreach ( $answer['products'] as $card ) {
            $product = wc_get_product( $card['id'] );
            if ( $product->is_type( 'variable' ) || ! $product->is_purchasable() ) {
                oca_qa_check( empty( $card['addToCart'] ) && empty( $card['buyNow'] ), 'Product requires selection or is display-only' );
            }
        }
        WP_CLI::log( 'Confirmed profile ' . $id );
    }
    WP_CLI::success( 'Confirmed all 18 profiles and 72 sample products' );
    return;
}

$manifest_path = WP_PLUGIN_DIR . '/oca-universal-shopping-assistant/assets/skins/manifest.json';
$manifest = json_decode( file_get_contents( $manifest_path ), true, 512, JSON_THROW_ON_ERROR );
oca_qa_check( count( $manifest ) === 40, 'Expected 40 skin choices' );
oca_qa_check( 'drafts' === OCA\UniversalAssistant\studio_seed_pages(), 'Generate first set of policy drafts' );
$first = get_option( 'oca_ua_sources' );
oca_qa_check( count( $first ) === 4, 'Expected four policy drafts' );
oca_qa_check( 'drafts' === OCA\UniversalAssistant\studio_seed_pages() && $first === get_option( 'oca_ua_sources' ), 'Repeated draft setup must preserve page IDs' );
foreach ( $first as $role => $page ) {
    oca_qa_check( 'draft' === get_post_status( $page ) && null === OCA\UniversalAssistant\source_page( $role ), 'Draft sources must not be public' );
}
wp_update_post( array( 'ID' => $first['shipping'], 'post_status' => 'publish', 'post_content' => 'QA dispatches on Fridays.' ) );
$shipping = oca_qa_ask( array( 'message' => 'shipping' ) );
oca_qa_check( str_contains( $shipping['text'], 'QA dispatches on Fridays.' ), 'Published shipping policy is readable' );
wp_update_post( array( 'ID' => $first['shipping'], 'post_password' => 'local-fixture' ) );
$shipping = oca_qa_ask( array( 'message' => 'shipping' ) );
oca_qa_check( ! str_contains( $shipping['text'], 'QA dispatches on Fridays.' ), 'Password-protected shipping source is omitted' );
$product = new WC_Product_Simple();
$product->set_name( 'QA cotton tote' );
$product->set_status( 'publish' );
$product->set_regular_price( '42' );
$product->set_sku( 'QA-TOTE-1' );
$product->save();
$search = oca_qa_ask( array( 'message' => 'SKU QA-TOTE-1' ) );
oca_qa_check( in_array( $product->get_id(), array_column( $search['products'], 'id' ), true ), 'Published SKU available' );
$card = $search['products'][0];
oca_qa_check( ! empty( $card['addToCart'] ) && ! empty( $card['buyNow'] ), 'Purchasable simple product actions' );
$product->set_catalog_visibility( 'hidden' );
$product->save();
$hidden = oca_qa_ask( array( 'intent' => 'product', 'productId' => $product->get_id() ) );
oca_qa_check( empty( $hidden['products'] ), 'A hidden product must stay hidden even by ID' );
$product->set_status( 'draft' ); $product->save();
$private = oca_qa_ask( array( 'message' => 'QA-TOTE-1' ) );
oca_qa_check( empty( $private['products'] ), 'Draft products omitted from SKU lookup' );
$locales = OCA\UniversalAssistant\shop_copy();
oca_qa_check( count( $locales ) === 25, 'Expected 25 store locales' );
foreach ( $locales as $lang => $copy ) {
    $reply = oca_qa_ask( array( 'intent' => 'checkout', 'lang' => $lang ) );
    oca_qa_check( 'checkout' === $reply['intent'] && $reply['text'] === $copy[2], 'Checkout caption in ' . $lang );
    oca_qa_check( in_array( wc_get_checkout_url(), array_column( $reply['links'], 'url' ), true ), 'Uses actual checkout page' );
}
$pii = oca_qa_ask( array( 'message' => 'test@example.test' ) );
oca_qa_check( empty( $pii['products'] ) && 'privacy' === $pii['intent'], 'Private data must stay local' );
WP_CLI::success( 'Verified standalone shopping, visibility, policy publication, repeated setup and 40 skins' );
