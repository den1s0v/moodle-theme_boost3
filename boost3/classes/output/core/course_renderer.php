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

/**
 * Theme override of the core course renderer.
 *
 * Picked up as theme_boost3\output\core\course_renderer for get_renderer('core', 'course').
 * Only render_activity_navigation() is customised, to fix the Russian jump-menu placeholder.
 *
 * @package    theme_boost3
 * @copyright  2026
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace theme_boost3\output\core;

defined('MOODLE_INTERNAL') || die();

/**
 * Course renderer with a Russian-only activity jump label tweak.
 */
class course_renderer extends \core_course_renderer {

    /**
     * Render activity prev/next navigation, rewriting the stock Russian
     * «Перейти на...» / «Перейти к активному элементу» placeholder to «Перейти к...».
     *
     * Other languages and any already-customised string are left untouched.
     *
     * @param \core_course\output\activity_navigation $page
     * @return string
     */
    public function render_activity_navigation(\core_course\output\activity_navigation $page) {
        $data = $page->export_for_template($this->output);
        $data = \theme_boost3\activity_navigation_label::rewrite_exported($data, current_language());
        return $this->output->render_from_template('core_course/activity_navigation', $data);
    }
}
