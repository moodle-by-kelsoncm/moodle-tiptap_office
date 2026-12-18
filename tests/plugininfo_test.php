<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

namespace tiptap_office;

use editor_tiptap\manager;

/**
 * Tests for the Import from Word subplugin.
 *
 * @package    tiptap_office
 * @copyright  2026 Kelson da Costa Medeiros <kelsoncm@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \tiptap_office\plugininfo
 */
final class plugininfo_test extends \advanced_testcase {
    /**
     * Reset the settings after each test.
     */
    protected function setUp(): void {
        parent::setUp();
        $this->resetAfterTest();
    }

    /**
     * The URL of mammoth points to the file shipped in thirdparty/mammoth.
     */
    public function test_mammoth_url(): void {
        global $CFG;
        $config = plugininfo::get_config_for_context(\context_system::instance(), [], null);

        $dir = \core_component::get_component_directory('tiptap_office');
        $file = $dir . '/thirdparty/mammoth/mammoth.browser.min.js';
        $this->assertFileExists($file);
        $expected = $CFG->wwwroot . substr($file, strlen($CFG->dirroot));
        $this->assertSame($expected, $config['mammothUrl']);
        $suffix = '/lib/editor/tiptap/plugins/office/thirdparty/mammoth/mammoth.browser.min.js';
        $this->assertStringEndsWith($suffix, $config['mammothUrl']);
    }

    /**
     * The plugin adds the importWord button and uses the default AMD module.
     */
    public function test_toolbar_and_module(): void {
        $this->assertSame(['importWord'], plugininfo::get_toolbar_items());
        $this->assertSame('tiptap_office/plugin', plugininfo::get_amd_module());
        $this->assertSame('office', plugininfo::get_name());
    }

    /**
     * The editor gets the plugin only for users with tiptap/office:use and while it is enabled.
     */
    public function test_capability_and_enabled(): void {
        $course = $this->getDataGenerator()->create_course();
        $context = \context_course::instance($course->id);
        $user = $this->getDataGenerator()->create_and_enrol($course, 'editingteacher');
        $names = fn() => array_column(manager::get_plugins($context, [], null), 'name');

        $this->setUser($user);
        $this->assertTrue(plugininfo::is_enabled($context, []));
        $this->assertContains('office', $names());

        $plugins = array_column(manager::get_plugins($context, [], null), null, 'name');
        $plugin = $plugins['office'];
        $this->assertSame('tiptap_office/plugin', $plugin['module']);
        $this->assertSame(['importWord'], $plugin['toolbar']);
        $this->assertArrayHasKey('mammothUrl', $plugin['config']);

        $roleid = $this->getDataGenerator()->create_role();
        assign_capability('tiptap/office:use', CAP_PROHIBIT, $roleid, $context->id);
        role_assign($roleid, $user->id, $context->id);
        accesslib_clear_all_caches_for_unit_testing();
        $this->assertFalse(plugininfo::is_enabled($context, []));
        $this->assertNotContains('office', $names());

        role_unassign($roleid, $user->id, $context->id);
        accesslib_clear_all_caches_for_unit_testing();
        $this->assertContains('office', $names());
        \editor_tiptap\plugininfo\tiptap::enable_plugin('office', 0);
        $this->assertNotContains('office', $names());
    }
}
