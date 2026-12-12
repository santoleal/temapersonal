<?php
/**
 * Plugin Name:       Dynamic Tag Cloud
 * Description:       Nube de etiquetas dinámica 3D en JS puro (sin jQuery ni canvas) que sigue el mouse. Reemplaza HTML5 Cumulus. Se va actualizando de forma periodica.
 * Version:           1.0.1
 * Requires at least: 5.0
 * Requires PHP:      7.4
 * Text Domain:       dynamic-tag-cloud
 * License:           GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'DYNAMIC_TAG_CLOUD_VERSION', '1.0.1' );
define( 'DYNAMIC_TAG_CLOUD_URL', plugin_dir_url( __FILE__ ) );

/**
 * Widget: nube de etiquetas dinámica.
 */
class Dynamic_Tag_Cloud_Widget extends WP_Widget {

	/**
	 * Whether the widget actually rendered on the current request.
	 *
	 * @var bool
	 */
	public static $rendered = false;

	/**
	 * Default instance values.
	 *
	 * @return array
	 */
	private function defaults() {
		return array(
			'title'     => 'Nube de etiquetas',
			'taxonomy'  => 'post_tag',
			'number'    => 20,
			'width'     => 300,
			'height'    => 200,
			'textSize'  => 20,
			'textColor' => '#000000',
		);
	}

	/**
	 * Register the widget.
	 */
	public function __construct() {
		parent::__construct(
			'dynamic_tag_cloud',
			esc_html__( 'Nube de etiquetas dinámica', 'dynamic-tag-cloud' ),
			array(
				'classname'   => 'dynamic_tag_cloud',
				'description' => esc_html__( 'Nube de etiquetas 3D que se mueve al pasar el mouse.', 'dynamic-tag-cloud' ),
			)
		);
	}

	/**
	 * Font size in pt for a given count, same 6-50pt scale as wp_tag_cloud().
	 *
	 * @param int $count Tag count.
	 * @param int $min   Minimum count.
	 * @param int $max   Maximum count.
	 * @return float
	 */
	private static function tag_size_pt( $count, $min, $max ) {
		$smallest = 6;
		$largest  = 50;
		$spread   = $max - $min;
		if ( $spread <= 0 ) {
			return (float) $smallest;
		}
		return round( $smallest + ( ( $count - $min ) / $spread ) * ( $largest - $smallest ), 1 );
	}

	/**
	 * Front-end output.
	 *
	 * @param array $args     Sidebar args.
	 * @param array $instance Instance settings.
	 */
	public function widget( $args, $instance ) {
		$instance = wp_parse_args( $instance, $this->defaults() );

		$tags = get_terms(
			array(
				'taxonomy'   => $instance['taxonomy'],
				'orderby'    => 'count',
				'order'      => 'DESC',
				'number'     => absint( $instance['number'] ),
				'hide_empty' => true,
			)
		);

		if ( is_wp_error( $tags ) || empty( $tags ) ) {
			return;
		}

		$counts = wp_list_pluck( $tags, 'count' );
		$min    = (int) min( $counts );
		$max    = (int) max( $counts );

		echo $args['before_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

		if ( ! empty( $instance['title'] ) ) {
			echo $args['before_title'] . apply_filters( 'widget_title', $instance['title'] ) . $args['after_title']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		?>
		<div class="dtc-widget"
			style="width: <?php echo absint( $instance['width'] ); ?>px; height: <?php echo absint( $instance['height'] ); ?>px; color: <?php echo esc_attr( $instance['textColor'] ); ?>;"
			data-text-size="<?php echo esc_attr( $instance['textSize'] ); ?>">
			<ul class="dtc-list" role="list">
				<?php foreach ( $tags as $tag ) : ?>
					<li>
						<a href="<?php echo esc_url( get_term_link( $tag ) ); ?>"
							class="dtc-tag-link"
							style="font-size: <?php echo esc_attr( self::tag_size_pt( (int) $tag->count, $min, $max ) ); ?>pt;"
							aria-label="<?php echo esc_attr( $tag->name . ' (' . $tag->count . ')' ); ?>">
							<?php echo esc_html( $tag->name ); ?>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
		<?php
		echo $args['after_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

		self::$rendered = true;
	}

	/**
	 * Widget settings form.
	 *
	 * @param array $instance Instance settings.
	 */
	public function form( $instance ) {
		$instance = wp_parse_args( $instance, $this->defaults() );
		?>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php esc_html_e( 'Título:', 'dynamic-tag-cloud' ); ?></label>
			<input class="widefat" type="text" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" value="<?php echo esc_attr( $instance['title'] ); ?>">
		</p>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'taxonomy' ) ); ?>"><?php esc_html_e( 'Taxonomía:', 'dynamic-tag-cloud' ); ?></label>
			<select class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'taxonomy' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'taxonomy' ) ); ?>">
				<?php
				foreach ( get_taxonomies( array(), 'objects' ) as $taxonomy ) {
					if ( empty( $taxonomy->show_tagcloud ) || empty( $taxonomy->labels->name ) ) {
						continue;
					}
					printf(
						'<option value="%s" %s>%s</option>',
						esc_attr( $taxonomy->name ),
						selected( $taxonomy->name, $instance['taxonomy'], false ),
						esc_html( $taxonomy->labels->name )
					);
				}
				?>
			</select>
		</p>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'number' ) ); ?>"><?php esc_html_e( 'Número de etiquetas (1-50):', 'dynamic-tag-cloud' ); ?></label>
			<input class="widefat" type="number" min="1" max="50" id="<?php echo esc_attr( $this->get_field_id( 'number' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'number' ) ); ?>" value="<?php echo esc_attr( $instance['number'] ); ?>">
		</p>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'width' ) ); ?>"><?php esc_html_e( 'Ancho (px):', 'dynamic-tag-cloud' ); ?></label>
			<input class="widefat" type="number" min="100" max="500" id="<?php echo esc_attr( $this->get_field_id( 'width' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'width' ) ); ?>" value="<?php echo esc_attr( $instance['width'] ); ?>">
		</p>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'height' ) ); ?>"><?php esc_html_e( 'Alto (px):', 'dynamic-tag-cloud' ); ?></label>
			<input class="widefat" type="number" min="100" max="500" id="<?php echo esc_attr( $this->get_field_id( 'height' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'height' ) ); ?>" value="<?php echo esc_attr( $instance['height'] ); ?>">
		</p>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'textSize' ) ); ?>"><?php esc_html_e( 'Tamaño de fuente (px):', 'dynamic-tag-cloud' ); ?></label>
			<input class="widefat" type="number" min="8" max="30" id="<?php echo esc_attr( $this->get_field_id( 'textSize' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'textSize' ) ); ?>" value="<?php echo esc_attr( $instance['textSize'] ); ?>">
		</p>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'textColor' ) ); ?>"><?php esc_html_e( 'Color del texto:', 'dynamic-tag-cloud' ); ?></label>
			<input class="widefat" type="color" id="<?php echo esc_attr( $this->get_field_id( 'textColor' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'textColor' ) ); ?>" value="<?php echo esc_attr( $instance['textColor'] ); ?>">
		</p>
		<?php
	}

	/**
	 * Sanitize instance settings on save.
	 *
	 * @param array $new_instance New values.
	 * @param array $old_instance Old values.
	 * @return array
	 */
	public function update( $new_instance, $old_instance ) {
		$instance = array();

		$instance['title'] = sanitize_text_field( $new_instance['title'] );

		$taxonomy = sanitize_key( $new_instance['taxonomy'] );
		$tax_obj  = taxonomy_exists( $taxonomy ) ? get_taxonomy( $taxonomy ) : null;
		if ( $tax_obj && $tax_obj->show_tagcloud ) {
			$instance['taxonomy'] = $taxonomy;
		} else {
			$instance['taxonomy'] = 'post_tag';
		}

		$instance['number'] = min( 50, max( 1, absint( $new_instance['number'] ) ) );
		$instance['width']  = min( 500, max( 100, absint( $new_instance['width'] ) ) );
		$instance['height'] = min( 500, max( 100, absint( $new_instance['height'] ) ) );
		$instance['textSize'] = min( 30, max( 8, absint( $new_instance['textSize'] ) ) );

		$color = sanitize_hex_color( $new_instance['textColor'] );
		$instance['textColor'] = $color ? $color : '#000000';

		return $instance;
	}
}

/**
 * Register the widget.
 */
function dynamic_tag_cloud_register_widget() {
	register_widget( 'Dynamic_Tag_Cloud_Widget' );
}
add_action( 'widgets_init', 'dynamic_tag_cloud_register_widget' );

/**
 * Whether any sidebar (except inactive) holds an instance of this widget.
 *
 * @return bool
 */
function dynamic_tag_cloud_has_widget() {
	static $has = null;
	if ( null !== $has ) {
		return $has;
	}

	$has     = false;
	$sidebars = function_exists( 'wp_get_sidebars_widgets' ) ? wp_get_sidebars_widgets() : get_option( 'sidebars_widgets', array() );

	if ( is_array( $sidebars ) ) {
		foreach ( $sidebars as $sidebar_id => $widgets ) {
			if ( 'wp_inactive_widgets' === $sidebar_id || ! is_array( $widgets ) ) {
				continue;
			}
			foreach ( $widgets as $widget_id ) {
				if ( 0 === strpos( (string) $widget_id, 'dynamic_tag_cloud-' ) ) {
					$has = true;
					break 2;
				}
			}
		}
	}

	return $has;
}

/**
 * Register/enqueue styles (header) only when the widget exists in a sidebar.
 */
function dynamic_tag_cloud_enqueue_styles() {
	if ( ! dynamic_tag_cloud_has_widget() ) {
		return;
	}
	wp_enqueue_style(
		'dynamic-tag-cloud',
		DYNAMIC_TAG_CLOUD_URL . 'assets/tag-cloud.css',
		array(),
		DYNAMIC_TAG_CLOUD_VERSION
	);
}
add_action( 'wp_enqueue_scripts', 'dynamic_tag_cloud_enqueue_styles' );

/**
 * Register the script (footer); it is enqueued only when the widget rendered.
 */
function dynamic_tag_cloud_register_script() {
	wp_register_script(
		'dynamic-tag-cloud',
		DYNAMIC_TAG_CLOUD_URL . 'assets/tag-cloud.js',
		array(),
		DYNAMIC_TAG_CLOUD_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'dynamic_tag_cloud_register_script' );

/**
 * Enqueue the script right before footer scripts print, only if the widget rendered.
 */
function dynamic_tag_cloud_maybe_enqueue_script() {
	if ( ! Dynamic_Tag_Cloud_Widget::$rendered ) {
		return;
	}
	if ( ! wp_script_is( 'dynamic-tag-cloud', 'enqueued' ) ) {
		wp_enqueue_script( 'dynamic-tag-cloud' );
	}
}
add_action( 'wp_footer', 'dynamic_tag_cloud_maybe_enqueue_script', 5 );

/**
 * Migrate instances from html5-cumulus to this widget.
 *
 * - Instance in sidebar-etiquetas (live): mapped in place to dynamic_tag_cloud-N.
 * - Instance in sidebar-1 (never rendered, dynamic_sidebar commented out in the
 *   theme): parked in wp_inactive_widgets as dynamic_tag_cloud-N.
 * Old options (widget_html5_cumulus, h5c_options) are left untouched.
 *
 * Idempotent via the dynamic_tag_cloud_migrated flag.
 */
function dynamic_tag_cloud_migrate() {
	if ( get_option( 'dynamic_tag_cloud_migrated' ) ) {
		return;
	}

	$old = get_option( 'widget_html5_cumulus' );
	if ( is_array( $old ) ) {
		$new = get_option( 'widget_dynamic_tag_cloud', array() );
		if ( ! is_array( $new ) ) {
			$new = array();
		}

		foreach ( $old as $key => $instance ) {
			if ( '_multiwidget' === $key || ! is_array( $instance ) ) {
				continue;
			}
			if ( isset( $new[ $key ] ) ) {
				continue;
			}
			$new[ $key ] = array(
				'title'     => isset( $instance['title'] ) && '' !== $instance['title'] ? $instance['title'] : 'Nube de etiquetas',
				'taxonomy'  => ! empty( $instance['taxonomy'] ) ? $instance['taxonomy'] : 'post_tag',
				'number'    => isset( $instance['number'] ) ? absint( $instance['number'] ) : 20,
				'width'     => isset( $instance['width'] ) ? absint( $instance['width'] ) : 300,
				'height'    => isset( $instance['height'] ) ? absint( $instance['height'] ) : 200,
				'textSize'  => isset( $instance['textHeight'] ) ? absint( $instance['textHeight'] ) : 20,
				'textColor' => ! empty( $instance['textColor'] ) ? $instance['textColor'] : '#000000',
			);
		}
		$new['_multiwidget'] = 1;
		update_option( 'widget_dynamic_tag_cloud', $new );
	}

	$sidebars = get_option( 'sidebars_widgets', array() );
	if ( is_array( $sidebars ) ) {
		if ( empty( $sidebars['wp_inactive_widgets'] ) || ! is_array( $sidebars['wp_inactive_widgets'] ) ) {
			$sidebars['wp_inactive_widgets'] = array();
		}

		foreach ( $sidebars as $sidebar_id => $widgets ) {
			if ( 'wp_inactive_widgets' === $sidebar_id || 'array_version' === $sidebar_id || ! is_array( $widgets ) ) {
				continue;
			}

			$changed = false;
			$mapped  = array();

			foreach ( $widgets as $widget_id ) {
				if ( 0 !== strpos( (string) $widget_id, 'html5_cumulus-' ) ) {
					$mapped[] = $widget_id;
					continue;
				}
				$changed = true;
				$new_id  = 'dynamic_tag_cloud-' . substr( (string) $widget_id, strlen( 'html5_cumulus-' ) );

				if ( 'sidebar-1' === $sidebar_id ) {
					if ( ! in_array( $new_id, $sidebars['wp_inactive_widgets'], true ) ) {
						$sidebars['wp_inactive_widgets'][] = $new_id;
					}
					continue;
				}

				$mapped[] = $new_id;
			}

			if ( $changed ) {
				$sidebars[ $sidebar_id ] = $mapped;
			}
		}

		update_option( 'sidebars_widgets', $sidebars );
	}

	update_option( 'dynamic_tag_cloud_migrated', 1 );
}
register_activation_hook( __FILE__, 'dynamic_tag_cloud_migrate' );

/**
 * Clean up on uninstall (not on deactivation).
 */
function dynamic_tag_cloud_uninstall() {
	delete_option( 'widget_dynamic_tag_cloud' );
	delete_option( 'dynamic_tag_cloud_migrated' );
}
register_uninstall_hook( __FILE__, 'dynamic_tag_cloud_uninstall' );
