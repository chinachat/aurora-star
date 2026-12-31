/**
 * Aurora Star —— 全栏滑块推荐（首页顶部轮播）
 *
 * - 上一张 / 下一张按钮
 * - 圆点切换
 * - 自动轮播（data-interval 秒；0 = 不自动播）
 * - 悬停 / 聚焦时暂停；prefers-reduced-motion 时不自动播
 * - 触屏左右滑动、键盘 ← →
 */
( function () {
	'use strict';

	var sliders = document.querySelectorAll( '.ash-slider' );

	if ( ! sliders.length ) {
		return;
	}

	Array.prototype.forEach.call( sliders, function ( root ) {
		var slides = root.querySelectorAll( '.ash-slide' );
		var dots   = root.querySelectorAll( '.ash-slider__dot' );
		var count  = root.querySelector( '.ash-slider__count' );
		var prev   = root.querySelector( '.ash-slider__arrow--prev' );
		var next   = root.querySelector( '.ash-slider__arrow--next' );

		// 按第一张有图的幻灯片的原始比例撑高（图片完整显示、上下不裁剪）。
		// 注意：要在「只有一张就提前 return」之前——只有 1 张时也要自适应。
		var autoHeight = '1' === root.getAttribute( 'data-auto-height' );
		var firstImage = root.getAttribute( 'data-image' );
		var viewport   = root.querySelector( '.ash-slider__viewport' );
		var ratio      = 0;

		function applyHeight() {
			if ( ! ratio || ! viewport ) {
				return;
			}

			var width  = viewport.clientWidth || root.clientWidth;
			var height = Math.round( width / ratio );

			height = Math.max( 280, Math.min( height, 640 ) );
			viewport.style.height = height + 'px';
		}

		if ( autoHeight && firstImage && viewport ) {
			var probe = new Image();

			probe.onload = function () {
				if ( probe.naturalWidth > 0 && probe.naturalHeight > 0 ) {
					ratio = probe.naturalWidth / probe.naturalHeight;
					applyHeight();
				}
			};

			probe.src = firstImage;
			window.addEventListener( 'resize', applyHeight );
		}

		if ( slides.length < 2 ) {
			return;
		}

		var current  = 0;
		var interval = parseInt( root.getAttribute( 'data-interval' ), 10 ) || 0;
		var timer    = null;
		var reduce   = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

		function pad( n ) {
			return ( n < 10 ? '0' : '' ) + n;
		}

		function go( index ) {
			current = ( index + slides.length ) % slides.length;

			Array.prototype.forEach.call( slides, function ( slide, i ) {
				var active = i === current;
				slide.classList.toggle( 'is-active', active );
				slide.setAttribute( 'aria-hidden', active ? 'false' : 'true' );
			} );

			Array.prototype.forEach.call( dots, function ( dot, i ) {
				dot.classList.toggle( 'is-active', i === current );
			} );

			if ( count ) {
				count.textContent = pad( current + 1 ) + ' / ' + pad( slides.length );
			}
		}

		function stop() {
			if ( timer ) {
				window.clearInterval( timer );
				timer = null;
			}
		}

		function start() {
			if ( reduce || interval <= 0 || timer ) {
				return;
			}

			timer = window.setInterval( function () {
				go( current + 1 );
			}, interval * 1000 );
		}

		Array.prototype.forEach.call( dots, function ( dot, i ) {
			dot.addEventListener( 'click', function () {
				go( i );
				start();
			} );
		} );

		if ( prev ) {
			prev.addEventListener( 'click', function () {
				go( current - 1 );
				start();
			} );
		}

		if ( next ) {
			next.addEventListener( 'click', function () {
				go( current + 1 );
				start();
			} );
		}

		root.addEventListener( 'mouseenter', stop );
		root.addEventListener( 'mouseleave', start );
		root.addEventListener( 'focusin', stop );
		root.addEventListener( 'focusout', start );

		// 键盘 ← →（焦点在滑块里时）。
		root.addEventListener( 'keydown', function ( event ) {
			if ( 'ArrowLeft' === event.key ) {
				event.preventDefault();
				go( current - 1 );
				start();
			} else if ( 'ArrowRight' === event.key ) {
				event.preventDefault();
				go( current + 1 );
				start();
			}
		} );

		// 触屏左右滑动。
		var startX = null;

		root.addEventListener( 'touchstart', function ( event ) {
			if ( 1 === event.touches.length ) {
				startX = event.touches[0].clientX;
			}
		}, { passive: true } );

		root.addEventListener( 'touchend', function ( event ) {
			if ( null === startX ) {
				return;
			}

			var dx = event.changedTouches[0].clientX - startX;
			startX = null;

			if ( Math.abs( dx ) < 40 ) {
				return;
			}

			go( current + ( dx < 0 ? 1 : -1 ) );
			start();
		}, { passive: true } );

		start();
	} );
} )();
