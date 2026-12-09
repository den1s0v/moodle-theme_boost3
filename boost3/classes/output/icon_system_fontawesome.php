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
 * Theme Boost3 - FontAwesome icon system with theme-level icon overrides.
 *
 * The callback get_fontawesome_icon_map() cannot replace icons that core already maps
 * (the plugin map is merged with "+="), so the theme uses its own icon system class
 * that extends the core one and changes only the entries listed below.
 *
 * @package    theme_boost3
 * @copyright  2026
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace theme_boost3\output;

defined('MOODLE_INTERNAL') || die();

/**
 * Core FontAwesome icon system plus Boost3 overrides.
 */
class icon_system_fontawesome extends \core\output\icon_system_fontawesome {

    /**
     * Core icon map with Boost3 overrides applied.
     *
     * @return array
     */
    public function get_core_icon_map() {
        $map = parent::get_core_icon_map();
        // Question bank (course navigation, gear menu, left drawer): core uses a bare fa-question glyph,
        // which looks like a missing icon. Use the same circled question mark that core uses for help.
        $map['core:i/questions'] = 'fa-circle-question';
        return $map;
    }
}
