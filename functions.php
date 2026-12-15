<?php

require_once __DIR__ . '/inc/page-blocks.php';
require_once __DIR__ . '/inc/home-content.php';
require_once __DIR__ . '/inc/home-editor.php';
require_once __DIR__ . '/inc/legal-content.php';
require_once __DIR__ . '/inc/post-editor.php';
require_once __DIR__ . '/inc/about-content.php';
require_once __DIR__ . '/inc/contact-content.php';

if (! function_exists('cafe_zum_feldblick_setup_theme')) {
	/**
	 * General Theme Settings.
	 *
	 * @since v1.0
	 *
	 * @return void
	 */
	function cafe_zum_feldblick_setup_theme()
	{
		// Make theme available for translation: Translations can be filed in the /languages/ directory.
		load_theme_textdomain('cafe-zum-feldblick', __DIR__ . '/languages');

		/**
		 * Set the content width based on the theme's design and stylesheet.
		 *
		 * @since v1.0
		 */
		global $content_width;
		if (! isset($content_width)) {
			$content_width = 800;
		}

		// Theme Support.
		add_theme_support('title-tag');
		add_theme_support('automatic-feed-links');
		add_theme_support('post-thumbnails');
		add_theme_support(
			'html5',
			array(
				'search-form',
				'comment-form',
				'comment-list',
				'gallery',
				'caption',
				'script',
				'style',
				'navigation-widgets',
			)
		);

		// Add support for Block Styles.
		add_theme_support('wp-block-styles');
		// Add support for full and wide alignment.
		add_theme_support('align-wide');
		// Add support for Editor Styles.
		add_theme_support('editor-styles');
		// Enqueue Editor Styles.
		add_editor_style('style-editor.css');

		// Default attachment display settings.
		update_option('image_default_align', 'none');
		update_option('image_default_link_type', 'none');
		update_option('image_default_size', 'large');

		// Custom CSS styles of WorPress gallery.
		add_filter('use_default_gallery_style', '__return_false');
	}
	add_action('after_setup_theme', 'cafe_zum_feldblick_setup_theme');

	/**
	 * Enqueue editor stylesheet (for iframed Post Editor):
	 * https://make.wordpress.org/core/2023/07/18/miscellaneous-editor-changes-in-wordpress-6-3/#post-editor-iframed
	 *
	 * @since v3.5.1
	 *
	 * @return void
	 */
	function cafe_zum_feldblick_load_editor_styles()
	{
		if (is_admin()) {
			wp_enqueue_style('editor-style', get_theme_file_uri('style-editor.css'));
		}
	}
	add_action('enqueue_block_assets', 'cafe_zum_feldblick_load_editor_styles');

	// Disable Block Directory: https://github.com/WordPress/gutenberg/blob/trunk/docs/reference-guides/filters/editor-filters.md#block-directory
	remove_action('enqueue_block_editor_assets', 'wp_enqueue_editor_block_directory_assets');
	remove_action('enqueue_block_editor_assets', 'gutenberg_enqueue_block_editor_assets_block_directory');
}

if (! function_exists('wp_body_open')) {
	/**
	 * Fire the wp_body_open action.
	 *
	 * Added for backwards compatibility to support pre 5.2.0 WordPress versions.
	 *
	 * @since v2.2
	 *
	 * @return void
	 */
	function wp_body_open()
	{
		do_action('wp_body_open');
	}
}

/**
 * Disable comments for Media (Image-Post, Jetpack-Carousel, etc.)
 *
 * @since v1.0
 *
 * @param bool $open    Comments open/closed.
 * @param int  $post_id Post ID.
 *
 * @return bool
 */
function cafe_zum_feldblick_filter_media_comment_status($open, $post_id = null)
{
	$media_post = get_post($post_id);

	if ('attachment' === $media_post->post_type) {
		return false;
	}

	return $open;
}
add_filter('comments_open', 'cafe_zum_feldblick_filter_media_comment_status', 10, 2);

/**
 * Style Edit buttons as badges: https://getbootstrap.com/docs/5.0/components/badge
 *
 * @since v1.0
 *
 * @param string $link Post Edit Link.
 *
 * @return string
 */
function cafe_zum_feldblick_custom_edit_post_link($link)
{
	return str_replace('class="post-edit-link"', 'class="post-edit-link badge bg-primary"', $link);
}
add_filter('edit_post_link', 'cafe_zum_feldblick_custom_edit_post_link');

/**
 * Style Edit buttons as badges: https://getbootstrap.com/docs/5.0/components/badge
 *
 * @since v1.0
 *
 * @param string $link Comment Edit Link.
 */
function cafe_zum_feldblick_custom_edit_comment_link($link)
{
	return str_replace('class="comment-edit-link"', 'class="comment-edit-link badge bg-primary"', $link);
}
add_filter('edit_comment_link', 'cafe_zum_feldblick_custom_edit_comment_link');

/**
 * Responsive oEmbed filter: https://getbootstrap.com/docs/5.0/helpers/ratio
 *
 * @since v1.0
 *
 * @param string $html Inner HTML.
 *
 * @return string
 */
function cafe_zum_feldblick_oembed_filter($html)
{
	return '<div class="ratio ratio-16x9">' . $html . '</div>';
}
add_filter('embed_oembed_html', 'cafe_zum_feldblick_oembed_filter', 10);

/**
 * Template for Password protected post form.
 *
 * @since v1.0
 *
 * @global WP_Post $post Global post object.
 *
 * @return string
 */
function cafe_zum_feldblick_password_form()
{
	global $post;
	$label = 'pwbox-' . (empty($post->ID) ? wp_rand() : $post->ID);

	$output                  = '<div class="row">';
	$output             .= '<form action="' . esc_url(site_url('wp-login.php?action=postpass', 'login_post')) . '" method="post">';
	$output             .= '<h4 class="col-md-12 alert alert-warning">' . esc_html__('This content is password protected. To view it please enter your password below.', 'cafe-zum-feldblick') . '</h4>';
	$output         .= '<div class="col-md-6">';
	$output     .= '<div class="input-group">';
	$output .= '<input type="password" name="post_password" id="' . esc_attr($label) . '" placeholder="' . esc_attr__('Password', 'cafe-zum-feldblick') . '" class="form-control" />';
	$output .= '<div class="input-group-append"><input type="submit" name="submit" class="btn btn-primary" value="' . esc_attr__('Submit', 'cafe-zum-feldblick') . '" /></div>';
	$output     .= '</div><!-- /.input-group -->';
	$output         .= '</div><!-- /.col -->';
	$output             .= '</form>';
	$output                 .= '</div><!-- /.row -->';

	return $output;
}
add_filter('the_password_form', 'cafe_zum_feldblick_password_form');


if (! function_exists('cafe_zum_feldblick_comment')) {
	/**
	 * Style Reply link.
	 *
	 * @since v1.0
	 *
	 * @param string $link Link output.
	 *
	 * @return string
	 */
	function cafe_zum_feldblick_replace_reply_link_class($link)
	{
		return str_replace("class='comment-reply-link", "class='comment-reply-link btn btn-outline-secondary", $link);
	}
	add_filter('comment_reply_link', 'cafe_zum_feldblick_replace_reply_link_class');

	/**
	 * Template for comments and pingbacks:
	 * add function to comments.php ... wp_list_comments( array( 'callback' => 'cafe_zum_feldblick_comment' ) );
	 *
	 * @since v1.0
	 *
	 * @param object $comment Comment object.
	 * @param array  $args    Comment args.
	 * @param int    $depth   Comment depth.
	 */
	function cafe_zum_feldblick_comment($comment, $args, $depth)
	{
		$GLOBALS['comment'] = $comment;
		switch ($comment->comment_type):
			case 'pingback':
			case 'trackback':
			?>
				<li class="post pingback">
					<p>
						<?php
						esc_html_e('Pingback:', 'cafe-zum-feldblick');
						comment_author_link();
						edit_comment_link(esc_html__('Edit', 'cafe-zum-feldblick'), '<span class="edit-link">', '</span>');
						?>
					</p>
				</li>
			<?php
				break;
			default:
			?>
				<li <?php comment_class(); ?> id="li-comment-<?php comment_ID(); ?>">
					<article id="comment-<?php comment_ID(); ?>" class="comment mb-3">

						<div class="comment-meta">
							<div class="comment-author vcard THOMAS">
								<?php
								$avatar_size = ('36' !== $comment->comment_parent ? 36 : 36);
								echo get_avatar($comment, $avatar_size);

								/* Translators: 1: Comment author, 2: Date and time */
								printf(
									wp_kses_post(__('%1$s, %2$s', 'cafe-zum-feldblick')),
									sprintf('<span class="fn ps-1">%s</span>', get_comment_author_link()),
									sprintf(
										'<time datetime="%2$s">%3$s</time>',
										esc_url(get_comment_link($comment->comment_ID)),
										get_comment_time('c'),
										/* Translators: 1: Date, 2: Time */
										sprintf(esc_html__('%1$s ago', 'cafe-zum-feldblick'), human_time_diff((int) get_comment_time('U'), current_time('timestamp')))
									)
								);

								edit_comment_link(esc_html__('Edit', 'cafe-zum-feldblick'), '<span class="edit-link ps-2">', '</span>');
								?>
							</div><!-- .comment-author .vcard -->

							<?php if ('0' === $comment->comment_approved) { ?>
								<em class="comment-awaiting-moderation">
									<?php esc_html_e('Your comment is awaiting moderation.', 'cafe-zum-feldblick'); ?>
								</em>
								<br />
							<?php } ?>
						</div>
						<div class="comment-content mt-3"><?php comment_text(); ?></div>


						<div class="reply">
							<?php
							comment_reply_link(
								array_merge(
									$args,
									array(
										'reply_text' => esc_html__('Reply', 'cafe-zum-feldblick') . '',
										'depth'      => $depth,
										'max_depth'  => $args['max_depth'],
									)
								)
							);
							?>
						</div><!-- /.reply -->
					</article><!-- /#comment-## -->
				</li>
	<?php
				break;
		endswitch;
	}

	/**
	 * Custom Comment form.
	 *
	 * @since v1.0
	 * @since v1.1: Added 'submit_button' and 'submit_field'
	 * @since v2.0.2: Added '$consent' and 'cookies'
	 *
	 * @param array $args    Form args.
	 * @param int   $post_id Post ID.
	 *
	 * @return array
	 */
	function cafe_zum_feldblick_custom_commentform($args = array(), $post_id = null)
	{
		if (null === $post_id) {
			$post_id = get_the_ID();
		}

		$commenter     = wp_get_current_commenter();
		$user          = wp_get_current_user();
		$user_identity = $user->exists() ? $user->display_name : '';

		$args = wp_parse_args($args);

		$req      = get_option('require_name_email');
		$aria_req = ($req ? " aria-required='true' required" : '');
		$consent  = (empty($commenter['comment_author_email']) ? '' : ' checked="checked"');
		$fields   = array(
			'author'  => '<div class="col-12 mb-3">
											<input type="text" id="author" name="author" class="input" value="' . esc_attr($commenter['comment_author']) . '" placeholder="' . esc_html__('Name', 'cafe-zum-feldblick') . ($req ? '*' : '') . '"' . $aria_req . ' />
										</div>',
			'email'   => '<div class="col-12 mb-3">
											<input type="email" id="email" name="email" class="input" value="' . esc_attr($commenter['comment_author_email']) . '" placeholder="' . esc_html__('Email', 'cafe-zum-feldblick') . ($req ? '*' : '') . '"' . $aria_req . ' />
										</div>',
			'url'     => '',
			'cookies' => '<p class="form-check mb-3 comment-form-cookies-consent">
							<input id="wp-comment-cookies-consent" name="wp-comment-cookies-consent" class="form-check-input" type="checkbox" value="yes"' . $consent . ' />
							<label class="form-check-label" for="wp-comment-cookies-consent">' . esc_html__('Save my name, email, and website in this browser for the next time I comment.', 'cafe-zum-feldblick') . '</label>
						</p>',
		);

		$defaults = array(
			'fields'               => apply_filters('comment_form_default_fields', $fields),
			'comment_field'        => '<div class="mb-3 col-12">
																	<textarea id="comment" name="comment" class="input" aria-required="true" required placeholder="' . esc_attr__('Comment', 'cafe-zum-feldblick') . ($req ? '*' : '') . '"></textarea>
																</div>',
			/** This filter is documented in wp-includes/link-template.php */
			'must_log_in'          => '<p class="must-log-in">' . sprintf(wp_kses_post(__('You must be <a href="%s">logged in</a> to post a comment.', 'cafe-zum-feldblick')), wp_login_url(esc_url(get_the_permalink(get_the_ID())))) . '</p>',
			/** This filter is documented in wp-includes/link-template.php */
			'logged_in_as'         => '<p class="logged-in-as">' . sprintf(wp_kses_post(__('Logged in as <a href="%1$s">%2$s</a>. <a href="%3$s" title="Log out of this account">Log out?</a>', 'cafe-zum-feldblick')), get_edit_user_link(), $user->display_name, wp_logout_url(apply_filters('the_permalink', esc_url(get_the_permalink(get_the_ID()))))) . '</p>',
			'comment_notes_before' => '<p class="small comment-notes">' . esc_html__('Your Email address will not be published.', 'cafe-zum-feldblick') . '</p>',
			'comment_notes_after'  => '',
			'id_form'              => 'commentform',
			'id_submit'            => 'submit',
			'class_submit'         => 'col-6 btn btn-outline-primary btn-block',
			'name_submit'          => 'submit',
			'title_reply'          => '',
			'title_reply_to'       => esc_html__('Leave a Reply to %s', 'cafe-zum-feldblick'),
			'cancel_reply_link'    => '<span class="float-end fs-5"> ' . esc_html__('Cancel reply', 'cafe-zum-feldblick') . '</span>',
			'label_submit'         => esc_html__('Post Comment', 'cafe-zum-feldblick'),
			'submit_button'        => '<div class="row justify-content-center">
																	<input class="%3$s" type="submit" id="%2$s" name="%1$s" value="%4$s">
																	</p>
																</div>',
			'submit_field'         => '<div class="form-submit">%1$s %2$s</div>',
			'format'               => 'html5',
		);

		return $defaults;
	}
	add_filter('comment_form_defaults', 'cafe_zum_feldblick_custom_commentform');
}

/**
 * Loading All CSS Stylesheets and Javascript Files.
 *
 * @since v1.0
 *
 * @return void
 */
function cafe_zum_feldblick_scripts_loader()
{
	// File modification time as version: a deploy changes the URL, so browsers drop their cached copy.
	$version = function ($file) {
		return (string) @filemtime(get_theme_file_path($file));
	};

	// 1. Styles.
	wp_enqueue_style('style', get_theme_file_uri('style.css'), array(), $version('style.css'), 'all');
	wp_enqueue_style('main', get_theme_file_uri('build/main.css'), array(), $version('build/main.css'), 'all'); // main.scss: Compiled Framework source + custom styles.

	if (is_rtl()) {
		wp_enqueue_style('rtl', get_theme_file_uri('build/rtl.css'), array(), $version('build/rtl.css'), 'all');
	}

	// 2. Scripts.
	wp_enqueue_script('mainjs', get_theme_file_uri('build/main.js'), array(), $version('build/main.js'), true);

	if (is_singular() && comments_open() && get_option('thread_comments')) {
		wp_enqueue_script('comment-reply');
	}
}
add_action('wp_enqueue_scripts', 'cafe_zum_feldblick_scripts_loader');


function mod_contact7_form_content($template, $prop)
{
	if ('form' == $prop) {
		return implode('', array(
			'<div class="container">
	<div class="row">
		<div class="col-12 col-lg-6">
			<div class="row">
				<div class="col-12">
					[text* text-32 autocomplete:name maxlength:200 placeholder "Name*"]
				</div>
				<div class="col-12">
					[email* email-921 autocomplete:email maxlength:200 placeholder "E-Mail*"]
				</div>
				<div class="col-12">
					[tel tel-390 autocomplete:tel maxlength:30 placeholder "Telefonnummer"]
				</div>
			</div>
		</div>
		<div class="col-12 col-lg-6">
			<div class="row">
				<div class="col-12">
					[textarea* textarea-43 placeholder] Deine Anfrage* [/textarea*]
				</div>
			</div>
		</div>
	</div>
<div class="row">
[response]
</div>
	<div class="row justify-content-center">
		[submit class:col-6 class:btn class:btn-outline-primary class:btn-block "Abschicken"]
	</div>
</div>'
		));
	} else {
		return $template;
	}
}
add_filter(
	'wpcf7_default_template',
	'mod_contact7_form_content',
	10,
	2
);

function mod_contact7_form_title($template)
{
	$template->set_title('Kontakt');
	return $template;
}
add_filter(
	'wpcf7_contact_form_default_pack',
	'mod_contact7_form_title'
);

function my_excerpt_length($length)
{
	return 30;
}
add_filter('excerpt_length', 'my_excerpt_length');

function enqueue_hls_video_script()
{
	// Only the homepage has #hero-video.
	if (! is_front_page()) {
		return;
	}
	// Pinned: @latest would change the player without a deploy.
	wp_enqueue_script(
		'hls-js',
		'https://cdn.jsdelivr.net/npm/hls.js@1.7.5',
		array(),
		null,
		true
	);

	// Custom Script zum Initialisieren des Videos
	wp_add_inline_script('hls-js', "
        document.addEventListener('DOMContentLoaded', function () {
            var video = document.getElementById('hero-video');
            var hlsSource = '" . get_template_directory_uri() . "/assets/hls_multi/master.m3u8';

            if (Hls.isSupported()) {
                var hls = new Hls();
                hls.loadSource(hlsSource);
                hls.attachMedia(video);
            } else if (video.canPlayType('application/vnd.apple.mpegurl')) {
                video.src = hlsSource;
            }
        });
    ");
}
add_action('wp_enqueue_scripts', 'enqueue_hls_video_script');

add_action('admin_enqueue_scripts', function () {
	wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css');
});

add_action('admin_head', function () {
	?>
	<style>
		#adminmenu .menu-icon-alkoholfreie_getraen div.wp-menu-image:before {
			font-family: "Font Awesome 6 Free" !important;
			content: "\e4f4";
			font-weight: 900;
		}

		#adminmenu .menu-icon-alkoholische_getrank div.wp-menu-image:before {
			font-family: "Font Awesome 6 Free" !important;
			content: "\f0fc";
			font-weight: 900;
		}

		#adminmenu .menu-icon-herzhaftes div.wp-menu-image:before {
			font-family: "Font Awesome 6 Free" !important;
			content: "\f80f";
			font-weight: 900;
		}

		#adminmenu .menu-icon-kuchen_und_susses div.wp-menu-image:before {
			font-family: "Font Awesome 6 Free" !important;
			content: "\f810";
			font-weight: 900;
		}

		#adminmenu .menu-icon-spezialitaten_aus_de div.wp-menu-image:before {
			font-family: "Font Awesome 6 Free" !important;
			content: "\f005";
			font-weight: 900;
		}

		#adminmenu .menu-icon-heissgetranke div.wp-menu-image:before {
			font-family: "Font Awesome 6 Free" !important;
			content: "\f7b6";
			font-weight: 900;
		}

		#adminmenu .menu-icon-oeffnungszeit div.wp-menu-image:before {
			font-family: "Font Awesome 6 Free" !important;
			content: "\f017";
			font-weight: 900;
		}
	</style>
<?php
});

// Gemeinsame Funktion zur Registrierung der custom columns und deren Inhalte für einen gegebenen Post-Type.
function custom_register_columns_for_pods($post_type)
{
	add_filter("manage_{$post_type}_posts_columns", function ($columns) use ($post_type) {
		$new_columns = [];
		foreach ($columns as $key => $value) {
			if ('title' === $key) {
				unset($columns['title']);
				continue;
			}
			$new_columns[$key] = $value;
			if ('cb' === $key) {
				$new_columns['bezeichnung'] = 'Bezeichnung';
				$new_columns['beschreibung'] = 'Beschreibung';
				if ($post_type === 'spezialitaten_aus_de') {
					$new_columns['beschreibung2'] = 'Beschreibung 2';
				}
				$new_columns['preis1'] = 'Preis';
				$new_columns['preis2'] = 'Preis 2';
				$new_columns['in_auszug_aus_der_speisekarte_zeigen'] = 'Als Auszug anzeigen?';
			}
		}
		return $new_columns;
	});

	add_action("manage_{$post_type}_posts_custom_column", function ($column, $post_id) use ($post_type) {
		$pod = pods($post_type, $post_id);

		switch ($column) {
			case 'bezeichnung':
				$bezeichnung = $pod->field('bezeichnung');
				$edit_link   = get_edit_post_link($post_id);
				echo '<strong><a href="' . esc_url($edit_link) . '">' . esc_html($bezeichnung ?: '') . '</a></strong>';
				break;

			case 'beschreibung':
				$beschreibung = $pod->field('beschreibung');
				echo '<p>' . esc_html($beschreibung ?: '') . '</p>';
				break;

			case 'beschreibung2':
				$beschreibung2 = $pod->field('beschreibung2');
				echo '<p>' . esc_html($beschreibung2 ?: '') . '</p>';
				break;

			case 'preis1':
				$preis1 = $pod->field('preis1');
				echo $preis1 !== '' && $preis1 !== null ? number_format(floatval($preis1), 2, ',', '.') . ' €' : '';
				break;

			case 'preis2':
				$preis2 = $pod->field('preis2');
				echo $preis2 !== '' && $preis2 !== null ? number_format(floatval($preis2), 2, ',', '.') . ' €' : '';
				break;

			case 'in_auszug_aus_der_speisekarte_zeigen':
				$auszug = $pod->field('in_auszug_aus_der_speisekarte_zeigen');
				echo '<p><span style="font-size: 18px;">' . ($auszug ? '✓' : '✗') . '</span> - ' . ($auszug ? 'Ja' : 'Nein') . '</p>';
				break;
		}
	}, 10, 2);
}

$custom_post_types = [
	'spezialitaten_aus_de',
	'kuchen_und_susses',
	'herzhaftes',
	'alkoholische_getrank',
	'alkoholfreie_getraen',
	'heissgetranke'
];


foreach ($custom_post_types as $post_type) {
	custom_register_columns_for_pods($post_type);
}

//Öffnungszeiten
add_filter('manage_oeffnungszeit_posts_columns', 'custom_columns_oeffnungszeit');
function custom_columns_oeffnungszeit($columns)
{
	$new_columns = [];

	foreach ($columns as $key => $value) {
		$new_columns[$key] = $value;
		if ($key === 'title') {
			$new_columns['text'] = 'Text';
			$new_columns['info'] = 'Info';
		}
	}

	return $new_columns;
}

add_action('manage_oeffnungszeit_posts_custom_column', 'custom_columns_content_oeffnungszeit', 10, 2);
function custom_columns_content_oeffnungszeit($column, $post_id)
{
	$pod = pods('oeffnungszeit', $post_id);

	if ($column === 'text') {
		$text = $pod->field('text');

		// Nur bestimmte HTML-Tags erlauben (z. B. <strong>, <em>, <br>, <ul>, <li>)
		$allowed_tags = [
			'strong' => [],
			'em'     => [],
			'br'     => [],
			'ul'     => [],
			'ol'     => [],
			'li'     => [],
			'p'      => [],
			'span'   => ['class' => true],
		];

		echo '<div>' . nl2br(wp_kses($text, $allowed_tags)) . '</div>';
	}
	if ($column === 'info') {
		$info = $pod->field('info');
		echo '<p><strong>' . esc_html($info ?: '') . '</strong></p>';
	}
}

function useNonBreakingSpace($text)
{
	// Liste der Einheiten
	$einheiten = ['ml', 'g', 'gr', 'l', 'kg', 'cl', '€'];

	// Leerzeichen vor einer Einheit (z. B. " 250 ml", "3,50 €") durch ein geschütztes Leerzeichen ersetzen.
	// Kein \b: nach "€" steht kein Wortzeichen, \b würde dort nie greifen.
	foreach ($einheiten as $einheit) {
		$text = preg_replace('/\s(?=' . preg_quote($einheit, '/') . '(?![\p{L}\p{N}]))/iu', '&nbsp;', (string) $text) ?? $text;
	}

	return $text;
}
