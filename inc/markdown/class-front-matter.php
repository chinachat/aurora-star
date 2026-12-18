<?php
/**
 * Markdown 文件头部（front matter）解析。
 *
 * 支持常见的 YAML 子集：
 *
 *     ---
 *     title: 标题
 *     tags: [a, b]
 *     categories:
 *       - 教程
 *     ---
 *
 * @package Mdp
 */

defined( 'ABSPATH' ) || exit;

if ( class_exists( 'Mdp_Front_Matter', false ) ) {
	return;
}

/**
 * Front matter 工具类。
 */
class Mdp_Front_Matter {

	/**
	 * 拆分 front matter 与正文。
	 *
	 * @param string $raw 原文。
	 * @return array { has, meta, body }
	 */
	public static function split( $raw ) {
		$raw   = str_replace( array( "\r\n", "\r" ), "\n", (string) $raw );
		$raw   = preg_replace( '/^\xEF\xBB\xBF/', '', $raw );
		$lines = explode( "\n", $raw );

		$first = isset( $lines[0] ) ? trim( $lines[0] ) : '';
		if ( '---' !== $first && '+++' !== $first ) {
			return array(
				'has'  => false,
				'meta' => array(),
				'body' => $raw,
			);
		}

		$total = count( $lines );
		for ( $i = 1; $i < $total; $i++ ) {
			// YAML 文档结束标记必须位于行首；块标量内缩进的 `  ---`
			// 属于正文，不能因为 trim() 后相等就提前截断 front matter。
			if ( preg_match( '/^(?:---|\.\.\.)[ \t]*$/', $lines[ $i ] ) ) {
				$yaml = implode( "\n", array_slice( $lines, 1, $i - 1 ) );
				$body = implode( "\n", array_slice( $lines, $i + 1 ) );
				return array(
					'has'  => true,
					'meta' => self::parse_yaml( $yaml ),
					'body' => ltrim( $body, "\n" ),
				);
			}
		}

		return array(
			'has'  => false,
			'meta' => array(),
			'body' => $raw,
		);
	}

	/**
	 * 解析 YAML 子集。
	 *
	 * @param string $yaml 文本。
	 * @return array
	 */
	public static function parse_yaml( $yaml ) {
		$out   = array();
		$lines = explode( "\n", $yaml );
		$total = count( $lines );
		$i     = 0;

		while ( $i < $total ) {
			$line = $lines[ $i ];

			if ( '' === trim( $line ) || 0 === strpos( trim( $line ), '#' ) ) {
				$i++;
				continue;
			}

			if ( ! preg_match( '/^([A-Za-z0-9_.\-]+)[ \t]*:[ \t]*(.*)$/', $line, $m ) ) {
				$i++;
				continue;
			}

			$key = strtolower( $m[1] );
			$val = trim( $m[2] );

			// 块状标量。
			if ( '|' === $val || '>' === $val || '|-' === $val || '>-' === $val ) {
				$fold   = ( 0 === strpos( $val, '>' ) );
				$chunk  = array();
				$j      = $i + 1;
				while ( $j < $total && ( '' === trim( $lines[ $j ] ) || preg_match( '/^[ \t]+\S/', $lines[ $j ] ) ) ) {
					$chunk[] = preg_replace( '/^[ \t]{1,4}/', '', $lines[ $j ] );
					$j++;
				}
				$out[ $key ] = $fold ? trim( implode( ' ', $chunk ) ) : rtrim( implode( "\n", $chunk ) );
				$i           = $j;
				continue;
			}

			// 空值：可能是块状列表。
			if ( '' === $val ) {
				$items = array();
				$j     = $i + 1;
				while ( $j < $total && preg_match( '/^[ \t]*-[ \t]*(.*)$/', $lines[ $j ], $mm ) ) {
					$items[] = self::scalar( $mm[1], $key );
					$j++;
				}
				if ( ! empty( $items ) ) {
					$out[ $key ] = $items;
					$i           = $j;
					continue;
				}
				$out[ $key ] = '';
				$i++;
				continue;
			}

			// 行内列表。
			if ( preg_match( '/^\[(.*)\]$/', $val, $mm ) ) {
				$out[ $key ] = self::parse_inline_list( $mm[1] );
				$i++;
				continue;
			}

			// 逗号分隔（tags: a, b）。
			// 只有标签 / 分类等明确列表字段才按逗号拆分；title / excerpt
			// 等标量字段中的逗号必须原样保留。
			if ( self::is_list_key( $key ) && preg_match( '/^[^\'"\[\]]+,[^\'"\[\]]+$/', $val ) && ! preg_match( '#^https?://#i', $val ) ) {
				$out[ $key ] = self::parse_inline_list( $val );
				$i++;
				continue;
			}

			$out[ $key ] = self::scalar( $val, $key );
			$i++;
		}

		return $out;
	}

	/**
	 * 是否为已知的列表字段。
	 *
	 * @param string $key 字段名。
	 * @return bool
	 */
	protected static function is_list_key( $key ) {
		return in_array( $key, array( 'tags', 'tag', 'keywords', 'categories', 'category', 'cats', 'section' ), true );
	}

	/**
	 * 按引号外的逗号拆分列表，保留引号内逗号，并去掉每项引号。
	 *
	 * @param string $raw 列表内部文本。
	 * @return array
	 */
	protected static function parse_inline_list( $raw ) {
		$parts    = array();
		$current  = '';
		$quote    = '';
		$escaped  = false;
		$len      = strlen( $raw );
		for ( $i = 0; $i < $len; $i++ ) {
			$ch = $raw[ $i ];
			if ( '' !== $quote ) {
				$current .= $ch;
				if ( $escaped ) {
					$escaped = false;
				} elseif ( '\\' === $ch && '"' === $quote ) {
					$escaped = true;
				} elseif ( $ch === $quote ) {
					$quote = '';
				}
				continue;
			}
			if ( '"' === $ch || "'" === $ch ) {
				$quote   = $ch;
				$current .= $ch;
			} elseif ( ',' === $ch ) {
				$part = trim( $current );
				if ( '' !== $part ) {
					$parts[] = self::scalar( $part, '' );
				}
				$current = '';
			} else {
				$current .= $ch;
			}
		}
		$part = trim( $current );
		if ( '' !== $part ) {
			$parts[] = self::scalar( $part, '' );
		}
		return $parts;
	}

	/**
	 * 标量转换。
	 *
	 * @param string $value 值。
	 * @param string $key   字段名；仅明确布尔字段才把 yes/no/on 转换。
	 * @return mixed
	 */
	public static function scalar( $value, $key = '' ) {
		$value = trim( (string) $value );

		if ( strlen( $value ) >= 2 ) {
			$first = substr( $value, 0, 1 );
			$last  = substr( $value, -1 );
			if ( '"' === $first && '"' === $last ) {
				return preg_replace_callback(
					'/\\\\(["\\\\ntr])/',
					function ( $m ) {
						$map = array( '"' => '"', '\\' => '\\', 'n' => "\n", 't' => "\t", 'r' => "\r" );
						return $map[ $m[1] ];
					},
					substr( $value, 1, -1 )
				);
			}
			if ( "'" === $first && "'" === $last ) {
				return str_replace( "''", "'", substr( $value, 1, -1 ) );
			}
		}

		$lower = strtolower( $value );
		if ( in_array( $key, array( 'draft', 'published' ), true ) ) {
			if ( in_array( $lower, array( 'true', 'yes', 'on', '1' ), true ) ) {
				return true;
			}
			if ( in_array( $lower, array( 'false', 'no', 'off', '0' ), true ) ) {
				return false;
			}
		}

		return $value;
	}
}
