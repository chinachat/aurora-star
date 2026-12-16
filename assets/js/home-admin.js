/* global jQuery */
( function ( $ ) {
	'use strict';

	$( function () {
		var $list = $( '#ash-admin-modules' );

		if ( ! $list.length ) {
			return;
		}

		// 拖拽排序（jQuery UI sortable，WordPress 后台自带）。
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
	} );
} )( jQuery );
