<?php
/**
 * 菜单 Walker：支持图标与描述。
 *
 * @package Aurora Star
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 自定义菜单 Walker，输出图标与描述。
 */
class Aurora_Walker_Nav_Menu extends Walker_Nav_Menu {

	/**
	 * 开始输出一个顶层/子菜单项。
	 *
	 * @param string   $output 引用输出。
	 * @param WP_Post  $item   菜单项。
	 * @param int      $depth  深度。
	 * @param stdClass $args   参数。
	 */
	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		if ( isset( $args->item_spacing ) && 'discard' === $args->item_spacing ) {
			$t = '';
			$n = '';
		} else {
			$t = "\t";
			$n = "\n";
		}
		$indent = ( $depth ) ? str_repeat( $t, $depth ) : '';

		$classes   = empty( $item->classes ) ? array() : (array) $item->classes;
		$classes[] = 'menu-item-' . $item->ID;

		if ( in_array( 'menu-item-has-children', $classes, true ) && 0 === $depth ) {
			$classes[] = 'has-children';
		}

		$args = apply_filters( 'nav_menu_item_args', $args, $item, $depth );

		$class_names = implode( ' ', apply_filters( 'nav_menu_css_class', array_filter( $classes ), $item, $args, $depth ) );
		$class_names = $class_names ? ' class="' . esc_attr( $class_names ) . '"' : '';

		$id_attr = apply_filters( 'nav_menu_item_id', 'menu-item-' . $item->ID, $item, $args, $depth );
		$id_attr = $id_attr ? ' id="' . esc_attr( $id_attr ) . '"' : '';

		$output .= $indent . '<li' . $id_attr . $class_names . '>';

		$atts           = array();
		$atts['title']  = ( ! empty( $item->attr_title ) && trim( strtolower( $item->attr_title ) ) !== trim( strtolower( $item->title ) ) ) ? $item->attr_title : '';
		$atts['target'] = ! empty( $item->target ) ? $item->target : '';
		$atts['rel']    = ! empty( $item->xfn ) ? $item->xfn : '';
		$atts['href']   = ! empty( $item->url ) ? $item->url : '';
		$atts['class']  = '';
		$atts['aria-current'] = ! empty( $item->current ) ? 'page' : '';

		$privacy_url = get_privacy_policy_url();
		if ( ! empty( $item->url ) && $privacy_url && untrailingslashit( $item->url ) === untrailingslashit( $privacy_url ) ) {
			$atts['rel'] = empty( $atts['rel'] ) ? 'privacy-policy' : $atts['rel'] . ' privacy-policy';
		}

		$atts = apply_filters( 'nav_menu_link_attributes', $atts, $item, $args, $depth );

		$attributes = '';
		foreach ( $atts as $attr => $value ) {
			if ( ! empty( $value ) ) {
				$value       = ( 'href' === $attr ) ? esc_url( $value ) : esc_attr( $value );
				$attributes .= ' ' . $attr . '="' . $value . '"';
			}
		}

		$icon      = get_post_meta( $item->ID, '_aurora_star_menu_icon', true );
		$icon_html = '';
		if ( $icon ) {
			$icon_html = '<i class="menu-item-icon ' . esc_attr( $icon ) . '" aria-hidden="true"></i>';
		}

		$title = apply_filters( 'the_title', $item->title, $item->ID );
		$title = apply_filters( 'nav_menu_item_title', $title, $item, $args, $depth );

		$item_output  = $args->before;
		$item_output .= '<a' . $attributes . '>';
		$item_output .= $icon_html;
		$item_output .= $args->link_before . '<span class="menu-item-title">' . $title . '</span>' . $args->link_after;

		if ( in_array( 'menu-item-has-children', $classes, true ) ) {
			$item_output .= '</a>';
			// 独立 button 才能被键盘聚焦与读屏识别；图标仅作装饰。
			$item_output .= '<button type="button" class="aurora-star-submenu-toggle" aria-expanded="false" aria-label="' . esc_attr__( '展开子菜单', 'aurora-star' ) . '">'
				. '<i class="fa-solid fa-chevron-down menu-item-caret" aria-hidden="true"></i></button>';
		} else {
			$item_output .= '</a>';
		}

		$item_output .= $args->after;

		$output .= apply_filters( 'walker_nav_menu_start_el', $item_output, $item, $depth, $args );
	}

	/**
	 * 子菜单容器。
	 *
	 * @param string   $output 引用输出。
	 * @param int      $depth  深度。
	 * @param stdClass $args   参数。
	 */
	public function start_lvl( &$output, $depth = 0, $args = null ) {
		if ( isset( $args->item_spacing ) && 'discard' === $args->item_spacing ) {
			$t = '';
			$n = '';
		} else {
			$t = "\t";
			$n = "\n";
		}
		$indent  = str_repeat( $t, $depth );
		$output .= "{$n}{$indent}<ul class=\"sub-menu\">{$n}";
	}
}

/**
 * 菜单项表单：图标字段。
 *
 * @param string $item_output 表单 HTML。
 * @param object $item        菜单项。
 * @param int    $depth       深度。
 * @param array  $args        参数。
 * @param int    $id          菜单 ID。
 * @return string
 */
function aurora_star_menu_item_icon_field( $item_output, $item, $depth, $args, $id ) {
	$icon = get_post_meta( $item->ID, '_aurora_star_menu_icon', true );

	$field  = '<p class="field-aurora-star-icon description description-wide">';
	$field .= '<label for="edit-menu-item-aurora-star-icon-' . $item->ID . '">';
	$field .= __( '图标（Font Awesome 类名，如：fa-solid fa-home）', 'aurora-star' );
	$field .= '<br><input type="text" id="edit-menu-item-aurora-star-icon-' . $item->ID . '" class="widefat edit-menu-item-aurora-star-icon" name="aurora_star_menu_icon[' . $item->ID . ']" value="' . esc_attr( $icon ) . '" placeholder="fa-solid fa-home" />';
	$field .= '</label></p>';

	$item_output .= $field;

	return $item_output;
}
add_filter( 'wp_nav_menu_item_custom_fields', 'aurora_star_menu_item_icon_field', 10, 5 );

/**
 * 保存菜单图标。
 *
 * @param int   $menu_id         菜单 ID。
 * @param array $menu_item_db_id 菜单项 ID 列表。
 */
function aurora_star_menu_item_icon_save( $menu_id, $menu_item_db_id ) {
	// AJAX「添加菜单项」与自定义器保存菜单时并不会提交本主题的图标字段，
	// 此时直接 return，避免静默清除已配置的图标。
	if ( ! isset( $_POST['aurora_star_menu_icon'] ) || ! is_array( $_POST['aurora_star_menu_icon'] ) ) {
		return;
	}

	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}

	$icons = wp_unslash( $_POST['aurora_star_menu_icon'] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized

	if ( isset( $icons[ $menu_item_db_id ] ) ) {
		$icon = sanitize_text_field( $icons[ $menu_item_db_id ] );
		if ( '' === $icon ) {
			delete_post_meta( $menu_item_db_id, '_aurora_star_menu_icon' );
		} else {
			update_post_meta( $menu_item_db_id, '_aurora_star_menu_icon', $icon );
		}
	}
}
add_action( 'wp_update_nav_menu_item', 'aurora_star_menu_item_icon_save', 10, 2 );

/**
 * 页脚导航与友情链接一律新标签页打开。
 *
 * 仅作用于分配给「页脚导航」「友情链接」位置的菜单，不影响主导航。
 *
 * @param array    $atts  链接属性。
 * @param WP_Post  $item  菜单项。
 * @param stdClass $args  参数。
 * @param int      $depth 深度。
 * @return array
 */
function aurora_star_footer_menu_new_tab( $atts, $item, $args, $depth ) {
	$locations = array( 'footer', 'friends' );

	if ( ! isset( $args->theme_location ) || ! in_array( $args->theme_location, $locations, true ) ) {
		return $atts;
	}

	/**
	 * 是否让页脚菜单链接在新标签页打开。
	 *
	 * @param bool   $new_tab 默认 true。
	 * @param string $location 菜单位置。
	 */
	if ( ! apply_filters( 'aurora_star_footer_links_new_tab', true, $args->theme_location ) ) {
		return $atts;
	}

	$atts['target'] = '_blank';

	$rel         = isset( $atts['rel'] ) ? trim( (string) $atts['rel'] ) : '';
	$atts['rel'] = trim( $rel . ' noopener noreferrer' );

	return $atts;
}
add_filter( 'nav_menu_link_attributes', 'aurora_star_footer_menu_new_tab', 10, 4 );
