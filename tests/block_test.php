<?php
// This file is part of Moodle - http://moodle.org/

namespace block_catalogoselecao;

defined('MOODLE_INTERNAL') || die();

/** Tests the independent selection catalogue showcase block. */
final class block_test extends \advanced_testcase {
    /** The block class is available and exposes the native configuration UI. */
    public function test_block_is_available(): void {
        $this->assertTrue(class_exists('\block_catalogoselecao'));

        $block = new \block_catalogoselecao();
        $this->assertTrue($block->has_config());
    }
}
