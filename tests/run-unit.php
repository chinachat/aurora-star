<?php
/**
 * 运行不依赖 WordPress 的解析器 / front matter 单元测试。
 *
 * 用法：php tests/run-unit.php
 */

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/unit/parser.php';
require_once __DIR__ . '/unit/front-matter.php';

aurora_test_summary();
