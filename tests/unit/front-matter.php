<?php
/**
 * Front matter 子集解析回归。
 *
 * @package Aurora Star
 */

$split = Mdp_Front_Matter::split( "---\ntitle: Hello, world\n---\nbody" );
aurora_test_same( 'Hello, world', $split['meta']['title'], 'comma in title stays a scalar' );

$split = Mdp_Front_Matter::split( "---\ntitle: Test\ncategories: [on, no, yes, 1]\n---\nbody" );
aurora_test_same( array( 'on', 'no', 'yes', '1' ), $split['meta']['categories'], 'list values on/no/yes stay strings for taxonomy fields' );

$split = Mdp_Front_Matter::split( "---\ntitle: Test\ncategories: [\"a,b\", c]\n---\nbody" );
aurora_test_same( array( 'a,b', 'c' ), $split['meta']['categories'], 'quoted comma inside inline list is preserved' );

$split = Mdp_Front_Matter::split( "---\nnote: |\n  first\n  ---\n  last\ntitle: After\n---\nbody" );
aurora_test_same( "first\n---\nlast", $split['meta']['note'], 'indented --- inside block scalar is not a front matter terminator' );
aurora_test_same( 'After', $split['meta']['title'], 'front matter fields after block scalar still parse' );
aurora_test_same( 'body', $split['body'], 'body begins after the real closing delimiter' );

$split = Mdp_Front_Matter::split( "---\ntitle: Draft test\ndraft: yes\n---\nbody" );
aurora_test_same( true, $split['meta']['draft'], 'draft boolean keeps its special meaning' );

$split = Mdp_Front_Matter::split( "no front matter\n---\nbody" );
aurora_test_same( false, $split['has'], 'a later --- line is not mistaken for front matter' );
