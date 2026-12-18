<?php
/**
 * Markdown 解析器正确性 / 安全边界 / 资源上限回归。
 *
 * @package Aurora Star
 */

$parser = new Mdp_Markdown();

$html = $parser->toHtml( '[`foo`](https://example.com)' );
aurora_test_contains( '<code>foo</code>', $html, 'inline code inside link label is restored (not a placeholder digit)' );
aurora_test_not_contains( '>0</a>', $html, 'link label does not turn into a placeholder number' );

$html = $parser->toHtml( '[<b>foo</b>](https://example.com)' );
aurora_test_contains( '<b>foo</b>', $html, 'raw HTML in a link label is restored' );
aurora_test_not_contains( '0foo1', $html, 'raw HTML label does not leak placeholder digits' );

$html = $parser->toHtml( '[a](foo\\(bar\\))' );
aurora_test_contains( 'href="foo(bar)"', $html, 'escaped parentheses in link destination survive' );

$html = $parser->toHtml( '[alert title="`T`"]body[/alert]' );
aurora_test_contains( '[alert title="`T`"]body[/alert]', $html, 'shortcode attributes keep literal text instead of placeholder digits' );
aurora_test_not_contains( 'title="0"', $html, 'shortcode attribute is not corrupted to 0' );

$html = ( new Mdp_Markdown( array( 'allow_html' => false ) ) )->toHtml( '[x <script>alert(1)</script>]' );
aurora_test_not_contains( '<script>', $html, 'explicit allow_html=false escapes raw script tags' );
aurora_test_contains( '&lt;script&gt;', $html, 'allow_html=false preserves escaped text' );

$html = ( new Mdp_Markdown( array( 'allow_html' => false ) ) )->toHtml( '[x <img src=x onerror=alert(1)>]' );
aurora_test_not_contains( '<img', $html, 'explicit allow_html=false escapes image-shaped HTML' );

$html = $parser->toHtml( '[x <img src=x onerror=alert(1)//]' );
aurora_test_not_contains( '<img', $html, 'unclosed image-shaped input is escaped even with allow_html=true' );

$html = $parser->toHtml( "```\n[markdown]\n**demo**\n[/markdown]\n```" );
aurora_test_contains( '[markdown]', $html, 'fenced code keeps shortcode-looking text literal' );
aurora_test_not_contains( '<div class="mdp-content', $html, 'fenced code does not execute shortcode-looking text' );

$html = $parser->toHtml( '[outer [inner](https://b.example)](https://a.example)' );
aurora_test_same( 1, substr_count( $html, '<a ' ), 'nested link syntax produces only one anchor element' );
aurora_test_contains( '[inner](https://b.example)', $html, 'disallowed nested link remains visible as text' );

$html = $parser->toHtml( '[![alt](https://example.com/a.png)](https://example.com/link)' );
aurora_test_same( 1, substr_count( $html, '<a ' ), 'image inside link produces one anchor' );
aurora_test_contains( '<img src="https://example.com/a.png"', $html, 'image inside link still renders' );

$html = $parser->toHtml( '[x](<img src=x onerror=alert(1)>)' );
aurora_test_not_contains( 'onerror', $html, 'raw HTML inside a link destination cannot become an event attribute' );
aurora_test_not_contains( '><img', $html, 'raw HTML placeholder is not restored inside an href attribute' );

$html = $parser->toHtml( '![`foo`](https://example.com/a.png)' );
aurora_test_contains( 'alt="foo"', $html, 'image alt text resolves nested inline-code placeholders' );

$html = $parser->toHtml( '![测试 \\[图片\\] (示例)](https://example.com/a%20b\\(1\\).png)' );
aurora_test_contains( 'src="https://example.com/a%20b(1).png"', $html, 'media-library generated image URL keeps parentheses and encoded spaces' );
aurora_test_contains( 'alt="测试 [图片] (示例)"', $html, 'media-library generated alt text is restored literally' );

$html = $parser->toHtml( '![x](data:image/svg+xml;base64,PHN2Zz4=)' );
aurora_test_contains( 'src="#"', $html, 'SVG data URLs are rejected' );
aurora_test_not_contains( 'svg+xml', $html, 'SVG data URL does not survive' );

$html = $parser->toHtml( '![x](data:image/png;base64,AAAA)' );
aurora_test_contains( 'data:image/png;base64,AAAA', $html, 'raster data images remain allowed' );

// 原实现：16 KB 未闭合方括号约 3 秒；修复后应保持线性。
$start = microtime( true );
$html  = $parser->toHtml( str_repeat( '[', 16000 ) );
$cost  = microtime( true ) - $start;
aurora_test_assert( $cost < 1.5, '16 KB unbalanced brackets parse in linear time (took ' . round( $cost, 3 ) . 's)' );
aurora_test_same( 16008, strlen( $html ), 'unbalanced bracket output length remains stable' );

// 原实现：32 KB 深引用可耗尽 512 MB 内存；现在必须在上限内完成。
$html = $parser->toHtml( str_repeat( '>', 32000 ) . ' x' );
aurora_test_assert( substr_count( $html, '<blockquote>' ) <= 32, 'blockquote nesting is capped at 32' );
aurora_test_assert( strlen( $html ) < 200000, 'deep blockquote output stays bounded' );

$limited = new Mdp_Markdown();
$threw   = false;
try {
	$limited->parse( str_repeat( 'a', 524289 ) );
} catch ( LengthException $e ) {
	$threw = true;
	aurora_test_contains( '解析上限', $e->getMessage(), 'oversized input reports a limit error' );
}
aurora_test_assert( $threw, 'oversized Markdown input is rejected before parsing' );
