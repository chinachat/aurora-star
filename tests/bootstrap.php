<?php
/**
 * 轻量测试引导：不依赖 Composer / PHPUnit，可直接用系统 PHP 运行。
 *
 * @package Aurora Star
 */

error_reporting( E_ALL );
ini_set( 'display_errors', '1' );

if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', dirname( __DIR__ ) . '/' );
}

require_once dirname( __DIR__ ) . '/inc/markdown/class-markdown.php';
require_once dirname( __DIR__ ) . '/inc/markdown/class-front-matter.php';

$GLOBALS['aurora_test_count']    = 0;
$GLOBALS['aurora_test_failures'] = 0;

/**
 * 当前测试是否由失败后继续执行。
 *
 * @param bool   $condition 条件。
 * @param string $message   描述。
 * @return void
 */
function aurora_test_assert( $condition, $message ) {
	$GLOBALS['aurora_test_count']++;
	if ( ! $condition ) {
		$GLOBALS['aurora_test_failures']++;
		throw new RuntimeException( 'Assertion failed: ' . $message );
	}
}

/**
 * 断言全等。
 *
 * @param mixed  $expected 期望值。
 * @param mixed  $actual   实际值。
 * @param string $message  描述。
 * @return void
 */
function aurora_test_same( $expected, $actual, $message ) {
	aurora_test_assert( $expected === $actual, $message . ' (expected ' . var_export( $expected, true ) . ', got ' . var_export( $actual, true ) . ')' );
}

/**
 * 断言包含。
 *
 * @param string $needle   子串。
 * @param string $haystack 文本。
 * @param string $message  描述。
 * @return void
 */
function aurora_test_contains( $needle, $haystack, $message ) {
	aurora_test_assert( false !== strpos( (string) $haystack, (string) $needle ), $message . ' (missing ' . $needle . ')' );
}

/**
 * 断言不包含。
 *
 * @param string $needle   子串。
 * @param string $haystack 文本。
 * @param string $message  描述。
 * @return void
 */
function aurora_test_not_contains( $needle, $haystack, $message ) {
	aurora_test_assert( false === strpos( (string) $haystack, (string) $needle ), $message . ' (unexpected ' . $needle . ')' );
}

/**
 * 输出单元测试汇总；有失败时以非零码退出。
 *
 * @return void
 */
function aurora_test_summary() {
	$count    = (int) $GLOBALS['aurora_test_count'];
	$failures = (int) $GLOBALS['aurora_test_failures'];
	echo "\nUnit tests: {$count} assertions, {$failures} failures\n";
	exit( $failures > 0 ? 1 : 0 );
}
