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
 * Rewrite the activity jump-menu placeholder in Russian, at render time.
 *
 * @package    theme_boost3
 * @copyright  2026
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace theme_boost3;

defined('MOODLE_INTERNAL') || die();

/**
 * Pure helpers for the activity navigation jump-menu label.
 *
 * Moodle 4.5 core puts get_string('activitynavigation:jumptoactivity', 'course')
 * into url_select's "nothing" option (and the sr-only label). Older code and
 * some sites still use get_string('jumpto') = «Перейти на...». We only rewrite
 * those stock Russian strings, and only in this exported activity-nav context.
 */
class activity_navigation_label {

    /** Official AMOS/ru string for moodle/jumpto. */
    public const STOCK_RU_JUMPTO = 'Перейти на...';

    /** Official AMOS/ru string for course/activitynavigation:jumptoactivity. */
    public const STOCK_RU_JUMPTOACTIVITY = 'Перейти к активному элементу';

    /** Preferred Russian placeholder. */
    public const WANTED_RU = 'Перейти к...';

    /**
     * Replace a stock Russian jump placeholder, otherwise leave the text alone.
     *
     * @param string $text
     * @return string
     */
    public static function rewrite_if_stock(string $text): string {
        if ($text === self::STOCK_RU_JUMPTO || $text === self::STOCK_RU_JUMPTOACTIVITY) {
            return self::WANTED_RU;
        }
        return $text;
    }

    /**
     * Rewrite the placeholder in the exported core_course/activity_navigation context.
     *
     * Touches only the url_select label and the first option whose value is empty
     * (the "nothing" placeholder). Activity names and other languages are left as is.
     *
     * @param object $data export_for_template() result
     * @param string $lang current_language()
     * @return object Same object, possibly updated
     */
    public static function rewrite_exported(object $data, string $lang): object {
        if ($lang !== 'ru' || empty($data->activitylist) || !is_object($data->activitylist)) {
            return $data;
        }

        $list = $data->activitylist;
        if (isset($list->label) && is_string($list->label)) {
            $list->label = self::rewrite_if_stock($list->label);
        }

        if (empty($list->options) || !is_array($list->options)) {
            return $data;
        }

        foreach ($list->options as $index => $option) {
            if (is_array($option)) {
                $value = $option['value'] ?? null;
                $name = $option['name'] ?? null;
                if ((string) $value === '' && is_string($name)) {
                    $list->options[$index]['name'] = self::rewrite_if_stock($name);
                }
            } else if (is_object($option)) {
                $value = $option->value ?? null;
                $name = $option->name ?? null;
                if ((string) $value === '' && is_string($name)) {
                    $list->options[$index]->name = self::rewrite_if_stock($name);
                }
            }
        }

        return $data;
    }
}
