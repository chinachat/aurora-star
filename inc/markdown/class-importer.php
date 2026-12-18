<?php
/**
 * Markdown 文件导入器。
 *
 * @package Mdp
 */

defined( 'ABSPATH' ) || exit;

if ( class_exists( 'Mdp_Importer', false ) ) {
	return;
}

/**
 * 导入单个/批量 Markdown 文件并生成文章。
 */
class Mdp_Importer {

	/**
	 * 插件实例。
	 *
	 * @var Mdp_Plugin
	 */
	protected $plugin;

	/**
	 * 允许的扩展名。
	 *
	 * @var array
	 */
	protected static $extensions = array( 'md', 'markdown', 'mdown', 'mkd', 'txt' );

	/**
	 * 单文件大小上限（字节）。
	 *
	 * @var int
	 */
	protected $max_size = 524288;

	/**
	 * 构造。
	 *
	 * @param Mdp_Plugin $plugin 插件实例。
	 */
	public function __construct( $plugin ) {
		$this->plugin = $plugin;
	}

	/**
	 * 允许的扩展名。
	 *
	 * @return array
	 */
	public static function extensions() {
		return apply_filters( 'mdp_import_extensions', self::$extensions );
	}

	/**
	 * 判断文件名是否为 Markdown 文件。
	 *
	 * @param string $filename 文件名。
	 * @return bool
	 */
	public static function is_markdown_file( $filename ) {
		$ext = strtolower( pathinfo( $filename, PATHINFO_EXTENSION ) );
		return in_array( $ext, self::extensions(), true );
	}

	/**
	 * 导入磁盘上的路径（文件、目录或 zip）。
	 *
	 * @param string $path    路径。
	 * @param array  $options 选项。
	 * @return array 结果列表。
	 */
	public function import_path( $path, $options = array() ) {
		$path    = (string) $path;
		$results = array();

		if ( is_dir( $path ) ) {
			$files = array();
			foreach ( self::extensions() as $ext ) {
				$found = glob( rtrim( $path, '/\\' ) . DIRECTORY_SEPARATOR . '*.' . $ext );
				if ( $found ) {
					$files = array_merge( $files, $found );
				}
			}
			sort( $files );
			foreach ( $files as $file ) {
				$results[] = $this->import_file( file_get_contents( $file ), basename( $file ), $options );
			}
			return $results;
		}

		if ( ! is_file( $path ) ) {
			return array(
				array(
					'status'  => 'error',
					'file'    => $path,
					'message' => __( '文件不存在。', 'wp-markdown-publisher' ),
				),
			);
		}

		if ( 'zip' === strtolower( pathinfo( $path, PATHINFO_EXTENSION ) ) ) {
			return $this->import_zip( $path, $options );
		}

		return array( $this->import_file( file_get_contents( $path ), basename( $path ), $options ) );
	}

	/**
	 * 导入 ZIP。
	 *
	 * @param string $path    zip 路径。
	 * @param array  $options 选项。
	 * @return array
	 */
	public function import_zip( $path, $options = array() ) {
		$results = array();

		if ( ! class_exists( 'ZipArchive' ) ) {
			return array(
				array(
					'status'  => 'error',
					'file'    => basename( $path ),
					'message' => __( '服务器未启用 ZipArchive 扩展，无法解压 zip。', 'wp-markdown-publisher' ),
				),
			);
		}

		$zip = new ZipArchive();
		if ( true !== $zip->open( $path ) ) {
			return array(
				array(
					'status'  => 'error',
					'file'    => basename( $path ),
					'message' => __( '无法打开 zip 文件。', 'wp-markdown-publisher' ),
				),
			);
		}

		$max_entries = max( 1, (int) apply_filters( 'mdp_import_max_zip_entries', 500 ) );
		$max_total   = max( 1, (int) apply_filters( 'mdp_import_max_zip_bytes', 5 * 1024 * 1024 ) );
		$total_bytes = 0;

		if ( $zip->numFiles > $max_entries ) {
			$zip->close();
			return array(
				array(
					'status'  => 'error',
					'file'    => basename( $path ),
					'message' => __( '压缩包内文件数量超过允许上限。', 'wp-markdown-publisher' ),
				),
			);
		}

		for ( $i = 0; $i < $zip->numFiles; $i++ ) {
			$raw_name = $zip->getNameIndex( $i );
			if ( false === $raw_name ) {
				continue;
			}
			$name = $this->fix_encoding( $raw_name );

			if ( '/' === substr( $name, -1 ) || false !== strpos( $name, '__MACOSX' ) ) {
				continue;
			}
			if ( ! self::is_markdown_file( $name ) ) {
				continue;
			}

			// 流式读取并在读取过程中强制单个 / 累计解压上限，不能先
			// getFromIndex() 把任意大的条目整个读进内存再检查。
			$stream = $zip->getStream( $raw_name );
			if ( ! $stream ) {
				$results[] = array(
					'status'  => 'error',
					'file'    => $name,
					'message' => __( '读取压缩包内文件失败。', 'wp-markdown-publisher' ),
				);
				continue;
			}
			$content = '';
			$too_big = false;
			while ( ! feof( $stream ) ) {
				$chunk = fread( $stream, 8192 );
				if ( false === $chunk ) {
					break;
				}
				$content   .= $chunk;
				$total_bytes += strlen( $chunk );
				if ( strlen( $content ) > $this->max_size || $total_bytes > $max_total ) {
					$too_big = true;
					break;
				}
			}
			fclose( $stream );

			if ( $too_big ) {
				$results[] = $this->error( $name, __( '压缩包内文件解压后超过允许的大小上限。', 'wp-markdown-publisher' ) );
				break;
			}

			$results[] = $this->import_file( $content, basename( $name ), $options );
		}

		$zip->close();

		if ( empty( $results ) ) {
			$results[] = array(
				'status'  => 'error',
				'file'    => basename( $path ),
				'message' => __( '压缩包内没有找到 Markdown 文件。', 'wp-markdown-publisher' ),
			);
		}

		return $results;
	}

	/**
	 * 修正非 UTF-8 文件名（常见于 Windows 压缩的中文 zip）。
	 *
	 * @param string $name 文件名。
	 * @return string
	 */
	protected function fix_encoding( $name ) {
		if ( function_exists( 'mb_check_encoding' ) && ! mb_check_encoding( $name, 'UTF-8' ) ) {
			$converted = @mb_convert_encoding( $name, 'UTF-8', 'GBK' ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
			if ( is_string( $converted ) && '' !== $converted ) {
				return $converted;
			}
		}
		return $name;
	}

	/**
	 * 导入一段 Markdown 文本。
	 *
	 * @param string $content 内容。
	 * @param string $filename 文件名。
	 * @param array  $options 选项。
	 * @return array 结果。
	 */
	public function import_file( $content, $filename = '', $options = array() ) {
		$options = array_merge(
			array(
				'post_type'  => null,
				'status'     => null,
				'author'     => null,
				'duplicate'  => null,
				'taxonomy'   => null,
				'markdown'   => true,
			),
			$options
		);

		$content = (string) $content;

		if ( strlen( $content ) > $this->max_size ) {
			return $this->error( $filename, __( '文件过大（超过 512KB）。', 'wp-markdown-publisher' ) );
		}

		if ( '' === trim( $content ) ) {
			return $this->error( $filename, __( '文件内容为空。', 'wp-markdown-publisher' ) );
		}

		// GBK 等非 UTF-8 编码的文件统一转换，避免标题与正文乱码。
		$content = Mdp_Markdown::ensure_utf8( $content );
		$filename = Mdp_Markdown::ensure_utf8( $filename );

		$limit_error = $this->plugin->validate_markdown( $content );
		if ( '' !== $limit_error ) {
			return $this->error( $filename, $limit_error );
		}

		$split = Mdp_Front_Matter::split( $content );
		$meta  = $split['meta'];
		$body  = $split['body'];

		if ( '' === trim( $body ) ) {
			$body = $content;
		}

		// 文章类型。
		$post_type = $this->pick_post_type( $meta, $options );

		// 标题。
		$title = $this->pick_title( $meta, $body, $filename );

		// slug。
		$slug = '';
		foreach ( array( 'slug', 'permalink', 'url_name' ) as $key ) {
			if ( ! empty( $meta[ $key ] ) && is_string( $meta[ $key ] ) ) {
				$slug = sanitize_title( $meta[ $key ] );
				break;
			}
		}

		// 日期。
		$date = '';
		if ( ! empty( $this->plugin->option( 'import_date' ) ) ) {
			foreach ( array( 'date', 'published_at', 'updated', 'created' ) as $key ) {
				if ( ! empty( $meta[ $key ] ) && is_string( $meta[ $key ] ) ) {
					try {
						// 无时区输入按站点时区解析；带时区输入转换到站点时区。
						// 不能先按 UTC strtotime() 再手动加 gmt_offset，否则会重复偏移。
						$dt   = new DateTimeImmutable( $meta[ $key ], wp_timezone() );
						$date = $dt->setTimezone( wp_timezone() )->format( 'Y-m-d H:i:s' );
						break;
					} catch ( Exception $e ) {
						continue;
					}
				}
			}
		}

		// 摘要。
		$excerpt = '';
		if ( ! empty( $this->plugin->option( 'import_excerpt' ) ) ) {
			foreach ( array( 'excerpt', 'description', 'summary', 'abstract' ) as $key ) {
				if ( ! empty( $meta[ $key ] ) && is_string( $meta[ $key ] ) ) {
					$excerpt = $meta[ $key ];
					break;
				}
			}
		}

		// 重复处理：先定位目标文章，再检查对象级权限。
		$duplicate = $options['duplicate'] ? $options['duplicate'] : $this->plugin->option( 'import_duplicate', 'skip' );
		$existing  = null;
		if ( '' === $slug ) {
			$slug = sanitize_title( $title );
		}
		if ( '' !== $slug && 'new' !== $duplicate ) {
			$existing = get_page_by_path( $slug, OBJECT, $post_type );
			if ( ! $existing instanceof WP_Post ) {
				$existing = null;
			}
		}

		if ( $existing && 'update' === $duplicate && ! current_user_can( 'edit_post', $existing->ID ) ) {
			return $this->error( $filename, __( '你没有权限更新这篇已有文章。', 'wp-markdown-publisher' ) );
		}

		if ( $existing && 'skip' === $duplicate ) {
			$can_edit_existing = current_user_can( 'edit_post', $existing->ID );
			return array(
				'status'  => 'skipped',
				'file'    => $filename,
				'title'   => $can_edit_existing ? $existing->post_title : '',
				'post_id' => $can_edit_existing ? $existing->ID : 0,
				'message' => $can_edit_existing
					? sprintf(
						/* translators: %s: 文章标题 */
						__( '已存在同名文章「%s」，已跳过。', 'wp-markdown-publisher' ),
						$existing->post_title
					)
					: __( '已存在同名内容，已跳过。', 'wp-markdown-publisher' ),
			);
		}

		// 新建（或 duplicate=new）必须拥有目标文章类型的创建权限，不能只看 public。
		if ( ! $existing || 'update' !== $duplicate ) {
			$pto = get_post_type_object( $post_type );
			if ( ! $pto || ! current_user_can( $pto->cap->create_posts ) ) {
				return $this->error( $filename, __( '你没有权限创建该类型的内容。', 'wp-markdown-publisher' ) );
			}
		}

		// 状态：按目标文章类型的发布权限判断，不能在文章 / 页面能力之间做 OR。
		$status = $this->pick_status( $meta, $options, $post_type, $existing );

		// 作者：更新时默认保持原归属；显式指定其他作者需要相应权限。
		$author = $this->pick_author( $meta, $options, $post_type, $existing );
		if ( is_wp_error( $author ) ) {
			return $this->error( $filename, $author->get_error_message() );
		}

		$data = array(
			'post_title'   => $title,
			'post_content' => '',
			'post_status'  => $status,
			'post_type'    => $post_type,
			'post_excerpt' => $excerpt,
		);

		if ( '' !== $slug ) {
			$data['post_name'] = $slug;
		}
		if ( '' !== $date ) {
			$data['post_date'] = $date;
		}
		if ( $author ) {
			$data['post_author'] = $author;
		}

		$updated = false;

		if ( $existing && 'update' === $duplicate ) {
			$data['ID'] = $existing->ID;
			$post_id    = wp_update_post( wp_slash( $data ), true );
			$updated    = true;
		} else {
			$post_id = wp_insert_post( wp_slash( $data ), true );
		}

		if ( is_wp_error( $post_id ) ) {
			return $this->error( $filename, $post_id->get_error_message() );
		}

		$post_id = (int) $post_id;

		// 分类/标签。
		if ( $options['taxonomy'] ) {
			$this->apply_terms( $post_id, $options['taxonomy'] );
		} else {
			$this->apply_front_matter_terms( $post_id, $meta, $post_type );
		}

		// 特色图片。
		if ( ! empty( $meta['featured_image'] ) && is_string( $meta['featured_image'] ) ) {
			$this->apply_featured_image( $post_id, $meta['featured_image'] );
		} elseif ( ! empty( $meta['image'] ) && is_string( $meta['image'] ) && preg_match( '#^https?://#i', $meta['image'] ) ) {
			$this->apply_featured_image( $post_id, $meta['image'] );
		}

		// 渲染并写入正文。
		if ( ! empty( $options['markdown'] ) ) {
			update_post_meta( $post_id, MDP_META_ENABLED, '1' );
			$this->plugin->editor->render_post( $post_id, $body );
		}

		// 自定义字段（front matter 中的 meta_xxx 形式给出）。只允许公开、
		// 非受保护键；以下划线开头的键可能被核心或插件当成模板 / 权限 /
		// 缓存控制字段，不能由导入内容改写。
		foreach ( $meta as $key => $value ) {
			if ( 0 === strpos( $key, 'meta_' ) && is_scalar( $value ) ) {
				$meta_key = substr( $key, 5 );
				if ( ! preg_match( '/^[A-Za-z0-9][A-Za-z0-9_-]*$/', $meta_key ) || is_protected_meta( $meta_key, 'post' ) ) {
					continue;
				}
				update_post_meta( $post_id, $meta_key, wp_slash( sanitize_text_field( (string) $value ) ) );
			}
		}

		$message = $updated
			? __( '已更新文章。', 'wp-markdown-publisher' )
			: __( '已创建文章。', 'wp-markdown-publisher' );

		return array(
			'status'  => $updated ? 'updated' : 'created',
			'file'    => $filename,
			'title'   => get_the_title( $post_id ),
			'post_id' => $post_id,
			'message' => $message,
			'edit'    => get_edit_post_link( $post_id, 'raw' ),
			'view'    => get_permalink( $post_id ),
		);
	}

	/**
	 * 构造错误结果。
	 *
	 * @param string $filename 文件。
	 * @param string $message  信息。
	 * @return array
	 */
	protected function error( $filename, $message ) {
		return array(
			'status'  => 'error',
			'file'    => $filename,
			'message' => $message,
		);
	}

	/**
	 * 决定文章类型。
	 *
	 * @param array $meta    front matter。
	 * @param array $options 选项。
	 * @return string
	 */
	protected function pick_post_type( $meta, $options ) {
		$candidates = array();

		if ( ! empty( $options['post_type'] ) ) {
			$candidates[] = $options['post_type'];
		}
		foreach ( array( 'post_type', 'type' ) as $key ) {
			if ( ! empty( $meta[ $key ] ) && is_string( $meta[ $key ] ) ) {
				$candidates[] = $meta[ $key ];
			}
		}
		$candidates[] = $this->plugin->option( 'import_post_type', 'post' );

		foreach ( $candidates as $candidate ) {
			$candidate = sanitize_key( $candidate );
			$object    = get_post_type_object( $candidate );
			if ( $object && ! empty( $object->public ) ) {
				return $candidate;
			}
		}

		return 'post';
	}

	/**
	 * 决定文章状态。
	 *
	 * @param array        $meta      front matter。
	 * @param array        $options   选项。
	 * @param string       $post_type 目标文章类型。
	 * @param WP_Post|null $existing  被更新的已有文章。
	 * @return string
	 */
	protected function pick_status( $meta, $options, $post_type = 'post', $existing = null ) {
		$map = array(
			'publish'   => 'publish',
			'published' => 'publish',
			'public'    => 'publish',
			'draft'     => 'draft',
			'pending'   => 'pending',
			'review'    => 'pending',
			'private'   => 'private',
			'future'    => 'future',
			'scheduled' => 'future',
		);

		// draft: true 之类。
		if ( isset( $meta['draft'] ) && true === $meta['draft'] ) {
			return 'draft';
		}
		if ( isset( $meta['published'] ) && false === $meta['published'] ) {
			return 'draft';
		}

		$status = '';
		foreach ( array( 'status', 'state' ) as $key ) {
			if ( ! empty( $meta[ $key ] ) && is_string( $meta[ $key ] ) ) {
				$status = strtolower( trim( $meta[ $key ] ) );
				break;
			}
		}

		if ( '' !== $status && isset( $map[ $status ] ) ) {
			$requested = $map[ $status ];
		} elseif ( ! empty( $options['status'] ) ) {
			$requested = sanitize_key( $options['status'] );
		} else {
			$requested = sanitize_key( (string) $this->plugin->option( 'import_status', 'draft' ) );
		}

		if ( ! in_array( $requested, array( 'publish', 'draft', 'pending', 'private', 'future' ), true ) ) {
			$requested = 'draft';
		}

		// 没有目标文章类型的发布权限时降级为草稿。已有文章按对象级
		// publish_post 元能力判断；新文章按目标文章类型的 publish_posts 能力判断。
		if ( in_array( $requested, array( 'publish', 'private', 'future' ), true ) ) {
			$pto = get_post_type_object( $post_type );
			if ( $existing instanceof WP_Post ) {
				$can_publish = current_user_can( 'publish_post', $existing->ID );
			} else {
				$can_publish = $pto && current_user_can( $pto->cap->publish_posts );
			}
			if ( ! $can_publish ) {
				$requested = 'draft';
			}
		}

		return $requested;
	}

	/**
	 * 决定标题。
	 *
	 * @param array  $meta     front matter。
	 * @param string $body     正文。
	 * @param string $filename 文件名。
	 * @return string
	 */
	protected function pick_title( $meta, $body, $filename ) {
		foreach ( array( 'title', 'subject', 'name' ) as $key ) {
			if ( ! empty( $meta[ $key ] ) && is_string( $meta[ $key ] ) ) {
				$title = trim( $meta[ $key ] );
				if ( '' !== $title ) {
					return $title;
				}
			}
		}

		// 第一个 H1。
		if ( preg_match( '/^ {0,3}#[ \t]+(.+?)[ \t]*#*[ \t]*$/m', $body, $m ) ) {
			$title = trim( $m[1] );
			if ( '' !== $title ) {
				return $title;
			}
		}

		// 第一段非空文本。
		foreach ( preg_split( '/\n/', $body ) as $line ) {
			$line = trim( $line );
			if ( '' === $line || 0 === strpos( $line, '#' ) || 0 === strpos( $line, '>' ) ) {
				continue;
			}
			$line = preg_replace( '/[*_`\[\]()]/', '', $line );
			$line = trim( (string) $line );
			if ( '' !== $line ) {
				return mb_substr( $line, 0, 60 );
			}
		}

		$name = pathinfo( (string) $filename, PATHINFO_FILENAME );
		return ( '' !== $name ) ? $name : __( '未命名文章', 'wp-markdown-publisher' );
	}

	/**
	 * 决定作者。
	 *
	 * @param array        $meta      front matter。
	 * @param array        $options   选项。
	 * @param string       $post_type 目标文章类型。
	 * @param WP_Post|null $existing  被更新的已有文章。
	 * @return int|WP_Error
	 */
	protected function pick_author( $meta, $options, $post_type = 'post', $existing = null ) {
		$requested = 0;
		$explicit  = false;

		if ( ! empty( $options['author'] ) ) {
			$requested = (int) $options['author'];
			$explicit  = true;
		} else {
			foreach ( array( 'author', 'author_id' ) as $key ) {
				if ( empty( $meta[ $key ] ) ) {
					continue;
				}
				$value = $meta[ $key ];
				$user  = null;
				if ( is_numeric( $value ) ) {
					$user = get_user_by( 'id', (int) $value );
				} elseif ( is_string( $value ) ) {
					$user = get_user_by( 'login', $value );
					if ( ! $user ) {
						$user = get_user_by( 'email', $value );
					}
				}
				if ( $user ) {
					$requested = (int) $user->ID;
					$explicit  = true;
					break;
				}
			}
		}

		if ( ! $explicit ) {
			if ( $existing instanceof WP_Post ) {
				$requested = (int) $existing->post_author;
			} else {
				$requested = (int) $this->plugin->option( 'import_author', 0 );
			}
			if ( $requested <= 0 ) {
				$requested = get_current_user_id();
			}
		}

		if ( $requested <= 0 || ! get_userdata( $requested ) ) {
			if ( $explicit ) {
				return new WP_Error( 'mdp_invalid_author', __( '指定的作者不存在。', 'wp-markdown-publisher' ) );
			}
			$requested = get_current_user_id();
		}

		$current_id      = get_current_user_id();
		$existing_author = $existing instanceof WP_Post ? (int) $existing->post_author : 0;
		$pto             = get_post_type_object( $post_type );
		$can_assign      = ( $requested === $current_id )
			|| ( $existing_author > 0 && $requested === $existing_author )
			|| ( $pto && current_user_can( $pto->cap->edit_others_posts ) );

		if ( ! $can_assign ) {
			return new WP_Error( 'mdp_author_forbidden', __( '你没有权限把内容归属于其他作者。', 'wp-markdown-publisher' ) );
		}

		return (int) $requested;
	}

	/**
	 * 按 front matter 设置分类/标签。
	 *
	 * @param int    $post_id   文章 ID。
	 * @param array  $meta      front matter。
	 * @param string $post_type 类型。
	 * @return void
	 */
	protected function apply_front_matter_terms( $post_id, $meta, $post_type ) {
		if ( empty( $this->plugin->option( 'import_taxonomy' ) ) ) {
			return;
		}

		$groups = array(
			array( 'keys' => array( 'categories', 'category', 'cats', 'section' ), 'taxonomy' => 'category' ),
			array( 'keys' => array( 'tags', 'tag', 'keywords' ), 'taxonomy' => 'post_tag' ),
		);

		foreach ( $groups as $group ) {
			$terms = array();
			foreach ( $group['keys'] as $key ) {
				if ( ! empty( $meta[ $key ] ) ) {
					$terms = $meta[ $key ];
					break;
				}
			}
			if ( empty( $terms ) ) {
				continue;
			}
			if ( ! taxonomy_exists( $group['taxonomy'] ) || ! is_object_in_taxonomy( $post_type, $group['taxonomy'] ) ) {
				continue;
			}
			if ( ! current_user_can( get_taxonomy( $group['taxonomy'] )->cap->assign_terms ) ) {
				continue;
			}

			$terms = is_array( $terms ) ? $terms : array( $terms );
			$terms = array_filter( array_map( 'strval', $terms ) );
			if ( empty( $terms ) ) {
				continue;
			}

			wp_set_object_terms( $post_id, $terms, $group['taxonomy'], false );
		}

		// 其它自定义分类：terms: { taxonomy: [..] } 形式由 REST 层传入。
	}

	/**
	 * 应用 REST 传入的分类设置。
	 *
	 * @param int   $post_id 文章 ID。
	 * @param array $terms   taxonomy => terms。
	 * @return void
	 */
	protected function apply_terms( $post_id, $terms ) {
		if ( ! is_array( $terms ) ) {
			return;
		}
		foreach ( $terms as $taxonomy => $list ) {
			$taxonomy = sanitize_key( $taxonomy );
			if ( ! taxonomy_exists( $taxonomy ) ) {
				continue;
			}
			$list = is_array( $list ) ? $list : explode( ',', (string) $list );
			$list = array_filter( array_map( 'trim', array_map( 'strval', $list ) ) );
			if ( empty( $list ) ) {
				continue;
			}
			if ( ! current_user_can( get_taxonomy( $taxonomy )->cap->assign_terms ) ) {
				continue;
			}
			wp_set_object_terms( $post_id, $list, $taxonomy, false );
		}
	}

	/**
	 * 设置特色图片。
	 *
	 * @param int    $post_id 文章 ID。
	 * @param string $url     图片地址。
	 * @return void
	 */
	protected function apply_featured_image( $post_id, $url ) {
		if ( ! current_user_can( 'upload_files' ) ) {
			return;
		}
		if ( has_post_thumbnail( $post_id ) ) {
			return;
		}
		if ( ! preg_match( '#^https?://#i', $url ) ) {
			return;
		}

		if ( ! function_exists( 'media_sideload_image' ) ) {
			require_once ABSPATH . 'wp-admin/includes/media.php';
			require_once ABSPATH . 'wp-admin/includes/file.php';
			require_once ABSPATH . 'wp-admin/includes/image.php';
		}

		$attachment_id = media_sideload_image( $url, $post_id, null, 'id' );
		if ( ! is_wp_error( $attachment_id ) ) {
			set_post_thumbnail( $post_id, $attachment_id );
		}
	}
}
