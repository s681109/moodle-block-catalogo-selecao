<?php
// This file is part of Moodle - http://moodle.org/

defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig) {
    $settings = new admin_settingpage('blocksettingcatalogoselecao',
        get_string('pluginname', 'block_catalogoselecao'));
    $settings->add(new admin_setting_configcheckbox(
        'block_catalogoselecao/showtitle',
        get_string('showblocktitle', 'block_catalogoselecao'),
        get_string('showblocktitle_desc', 'block_catalogoselecao'),
        1
    ));
    $settings->add(new admin_setting_configtext(
        'block_catalogoselecao/title',
        get_string('blocktitle', 'block_catalogoselecao'),
        get_string('blocktitle_desc', 'block_catalogoselecao'),
        get_string('pluginname', 'block_catalogoselecao'),
        PARAM_TEXT
    ));
}