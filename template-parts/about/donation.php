<?php
defined( 'ABSPATH' ) || exit;
$widget_url = 'https://www.gofundme.com/f/neueroffnung-fahrradcafe-zum-feldblick/widget/large?sharesheet=fundraiserstory&attribution_id=sl:66956685-2e1c-490c-8a8e-61ad8962480f';
if ( ! empty( $args['editor'] ) ) : ?>
    <iframe class="gfm-embed-iframe feldblick-donation-preview" title="GoFundMe-Spendenaktion" src="<?php echo esc_url( $widget_url ); ?>" width="100%" height="500" loading="lazy"></iframe>
<?php else : ?>
    <script defer src="<?php echo esc_url( get_template_directory_uri() . '/assets/gofundme.js' ); ?>"></script>
    <div class="gfm-embed" data-url="<?php echo esc_url( $widget_url ); ?>"></div>
<?php endif;
