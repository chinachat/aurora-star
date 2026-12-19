/* global jQuery, wp */
( function ( $ ) {
	'use strict';

	$( function () {
		// 拖拽排序 + ↑↓ 按钮：侧栏模块与滑块幻灯片共用同一套。
		function initSortable( $list ) {
			if ( ! $list.length ) {
				return;
			}

			if ( $.fn.sortable ) {
				$list.sortable( {
					items: '> .ash-admin-module',
					handle: '.ash-admin-module__handle',
					axis: 'y',
					tolerance: 'pointer',
					cursor: 'move',
					placeholder: 'ash-admin-module-placeholder',
					forcePlaceholderSize: true,
					update: function () {
						$list.addClass( 'is-reordered' );
					}
				} );
			}

			// ↑ ↓ 按钮：不用鼠标也能调整顺序。
			$list.on( 'click', '.ash-admin-move', function () {
				var $button = $( this );
				var $item   = $button.closest( '.ash-admin-module' );

				if ( 'up' === $button.data( 'dir' ) ) {
					$item.prev( '.ash-admin-module' ).before( $item );
				} else {
					$item.next( '.ash-admin-module' ).after( $item );
				}

				$list.addClass( 'is-reordered' );
				$button.trigger( 'focus' );
			} );
		}

		initSortable( $( '#ash-admin-modules' ) );
		initSortable( $( '#ash-admin-slides' ) );

		// 全栏滑块推荐：添加 / 删除 / 媒体库选图。
		var $slides = $( '#ash-admin-slides' );

		if ( ! $slides.length ) {
			return;
		}

		var template = document.getElementById( 'ash-admin-slide-template' );
		var nextIndex = parseInt( $slides.attr( 'data-next-index' ), 10 ) || 0;

		$( '#ash-admin-add-slide' ).on( 'click', function () {
			if ( ! template ) {
				return;
			}

			var html  = template.innerHTML.replace( /__INDEX__/g, String( nextIndex ) );
			var $item = $( html );

			nextIndex++;
			$slides.append( $item );
			$slides.addClass( 'is-reordered' );

			$item.find( 'input[type="text"]' ).first().trigger( 'focus' );
		} );

		$slides.on( 'click', '.ash-admin-slide-remove', function () {
			$( this ).closest( '.ash-admin-module' ).remove();
			$slides.addClass( 'is-reordered' );
		} );

		$slides.on( 'click', '.ash-admin-media', function ( event ) {
			event.preventDefault();

			if ( ! window.wp || ! wp.media ) {
				return;
			}

			var $input = $( this ).closest( '.ash-field' ).find( 'input[type="text"]' );
			var frame  = wp.media( {
				title: '选择图片',
				button: { text: '使用这张图片' },
				multiple: false,
				library: { type: 'image' }
			} );

			frame.on( 'select', function () {
				var attachment = frame.state().get( 'selection' ).first().toJSON();

				if ( attachment && attachment.url ) {
					$input.val( attachment.url );
				}
			} );

			frame.open();
		} );
	} );
} )( jQuery );
