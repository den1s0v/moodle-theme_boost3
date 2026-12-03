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
 * Question bank renderer: tertiary navigation (Questions / Categories / Import / Export) in Moodle 3.9 tab order.
 *
 * Picked up by the theme renderer factory as theme_boost3\output\core_question\bank_renderer (component core_question,
 * subtype bank). Only qbank_action_menu is touched; everything else is inherited from core_question_bank_renderer.
 *
 * @package    theme_boost3
 * @copyright  2026
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace theme_boost3\output\core_question;

defined('MOODLE_INTERNAL') || die();

/**
 * Theme override of core_question_bank_renderer.
 */
class bank_renderer extends \core_question_bank_renderer {

    /**
     * Render the question bank tertiary navigation, with the tabs in Moodle 3.9 order.
     *
     * @param \core_question\output\qbank_action_menu $menu
     * @return string
     */
    public function render_qbank_action_menu(\core_question\output\qbank_action_menu $menu) {
        $context = $menu->export_for_template($this);
        try {
            $context = \theme_boost3\qbank_navigation::sort_action_menu_context($context);
        } catch (\Throwable $e) {
            // Keep core order rather than break the page.
            $context = $menu->export_for_template($this);
        }
        return $this->render_from_template('core_question/qbank_action_menu', $context);
    }
}
