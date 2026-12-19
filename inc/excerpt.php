<?php
/**
 * 自动摘要：文章没有手写「摘要」时，从正文自动提取一段纯文本。
 *
 * WordPress 自带的 wp_trim_excerpt() 按「空格分词」计数 —— 中文整段没有空格，
 * 会被当成 1 个词，几乎不会被截断。这里改成按「字符」截断：
 * 默认 120 字，优先在句末标点处断开，并先剥掉短码 / 区块注释 / HTML。
 *
 * 设置在「外观 → 自定义 → Aurora Star 主题设置 → 文章」里：
 *   - 自动摘要（开关，默认开）
 *   - 自动摘要字数（20–400，默认 120）
 *
 * @package Aurora Star
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** 自动摘要的默认字数。 */
define( 'AURORA_STAR_EXCERPT_LENGTH', 120 );

/**
 * 是否启用自动摘要。
 *
 * @return bool
 */
function aurora_star_auto_excerpt_enabled() {
	return (bool) get_theme_mod( 'aurora_star_auto_excerpt', true );
}

/**
 * 自动摘要字数上限（20–400）。
 *
 * @return int
 */
function aurora_star_auto_excerpt_length() {
	$length = (int) get_theme_mod( 'aurora_star_auto_excerpt_length', AURORA_STAR_EXCERPT_LENGTH );

	return max( 20, min( 400, $length ) );
}

/**
 * 把正文清成一段纯文本：去 HTML 注释、短码、标签，压缩空白。
 *
 * @param string $content 原始正文。
 * @return string
 */
function aurora_star_excerpt_plain_text( $content ) {
	$content = (string) $content;

	// HTML 注释：区块注释、<!--more-->、条件注释等。
	$content = preg_replace( '/<!--.*?-->/s', ' ', $content );
	$content = strip_shortcodes( (string) $content );
	$content = wp_strip_all_tags( (string) $content );
	$content = preg_replace( '/\s+/u', ' ', (string) $content );

	return trim( (string) $content );
}

/**
 * 按字符截断摘要：优先在「后半段」的句末标点处断开，避免半句话。
 *
 * @param string $text   纯文本。
 * @param int    $length 字数上限；0 表示用设置里的值。
 * @return string
 */
function aurora_star_trim_excerpt_text( $text, $length = 0 ) {
	$text = trim( (string) $text );

	if ( '' === $text ) {
		return '';
	}

	$length = (int) $length;
	if ( $length < 1 ) {
		$length = aurora_star_auto_excerpt_length();
	}

	$has_mb = function_exists( 'mb_strlen' ) && function_exists( 'mb_substr' );

	$total = $has_mb ? mb_strlen( $text, 'UTF-8' ) : strlen( $text );

	if ( $total <= $length ) {
		return $text;
	}

	$part = $has_mb ? mb_substr( $text, 0, $length, 'UTF-8' ) : substr( $text, 0, $length );

	// 在「后半段」找最后一个句末标点，找到就在那里断。
	$min = (int) floor( $length / 2 );
	$cut = 0;

	if ( preg_match_all( '/[。！？；…!?;.]/u', $part, $matches, PREG_OFFSET_CAPTURE ) ) {
		foreach ( $matches[0] as $hit ) {
			$bytes = $hit[1] + strlen( $hit[0] );
			$chars = $has_mb ? mb_strlen( substr( $part, 0, $bytes ), 'UTF-8' ) : $bytes;

			if ( $chars > $cut ) {
				$cut = $chars;
			}
		}
	}

	if ( $cut >= $min && $cut > 0 ) {
		$part = $has_mb ? mb_substr( $part, 0, $cut, 'UTF-8' ) : substr( $part, 0, $cut );
	}

	// 去掉尾部的空白和停顿标点。
	$part = (string) preg_replace( '/[\s,，、:：]+$/u', '', $part );

	// 截在英文单词中间时，退到上一个空格。
	if ( preg_match( '/[A-Za-z0-9]$/', $part ) && false !== strpos( $part, ' ' ) ) {
		$last = strrpos( $part, ' ' );

		if ( false !== $last && $last > ( strlen( $part ) / 2 ) ) {
			$part = substr( $part, 0, $last );
		}
	}

	return $part . '…';
}

/**
 * 取文章摘要：手写摘要优先；没有则按「自动摘要」设置从正文生成。
 *
 * @param int|WP_Post|null $post   文章。
 * @param int              $length 字数上限；0 表示用设置里的值。
 * @return string 纯文本（未转义，输出时请 esc_html）。
 */
function aurora_star_get_excerpt( $post = null, $length = 0 ) {
	$post = get_post( $post );

	if ( ! $post ) {
		return '';
	}

	$manual = trim( (string) $post->post_excerpt );

	if ( '' !== $manual ) {
		return trim( wp_strip_all_tags( $manual ) );
	}

	if ( ! aurora_star_auto_excerpt_enabled() ) {
		return '';
	}

	$text = aurora_star_excerpt_plain_text( $post->post_content );
	$len  = ( (int) $length > 0 ) ? (int) $length : aurora_star_auto_excerpt_length();

	return aurora_star_trim_excerpt_text( $text, $len );
}
