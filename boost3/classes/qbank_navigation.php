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
 * Pure helpers for the question bank UI (no Moodle API calls, unit-testable offline).
 *
 * @package    theme_boost3
 * @copyright  2026
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace theme_boost3;

defined('MOODLE_INTERNAL') || die();

/**
 * Question bank navigation helpers.
 */
class qbank_navigation {

    /** @var string Entry page of the question bank. */
    public const EDIT_PATH = '/question/edit.php';

    /**
     * Capabilities of which at least one opens a question bank tab (mirrors
     * core_question\local\bank\question_edit_contexts::$caps: questions, categories, import, export).
     *
     * @return string[]
     */
    public static function capabilities(): array {
        return [
            'moodle/question:add',
            'moodle/question:editmine',
            'moodle/question:editall',
            'moodle/question:viewmine',
            'moodle/question:viewall',
            'moodle/question:movemine',
            'moodle/question:moveall',
            'moodle/question:managecategory',
        ];
    }

    /**
     * Whether any gear item already links to the question bank entry page.
     *
     * @param array $items Gear items (arrays with an optional 'url').
     * @return bool
     */
    public static function items_contain_questionbank(array $items): bool {
        foreach ($items as $item) {
            if (!is_array($item) || empty($item['url'])) {
                continue;
            }
            $path = parse_url((string) $item['url'], PHP_URL_PATH);
            if (is_string($path) && substr($path, -strlen(self::EDIT_PATH)) === self::EDIT_PATH) {
                return true;
            }
        }
        return false;
    }

    /**
     * Insert the question bank item before "Content bank" (Moodle 4.5 secondary order), else append.
     *
     * @param array $items Gear items.
     * @param array $newitem The question bank item.
     * @return array
     */
    public static function insert_gear_item(array $items, array $newitem): array {
        foreach (array_values($items) as $index => $item) {
            if (is_array($item) && !empty($item['url']) && strpos((string) $item['url'], '/contentbank/') !== false) {
                array_splice($items, $index, 0, [$newitem]);
                return $items;
            }
        }
        $items[] = $newitem;
        return $items;
    }

    /**
     * Rank of a question bank tab by its (wwwroot-relative or absolute) URL: Moodle 3.9 order
     * Questions, Categories, Import, Export; unknown (third-party) tabs after them.
     *
     * @param string $value
     * @return int
     */
    public static function tab_rank(string $value): int {
        $path = (string) parse_url($value, PHP_URL_PATH);
        $map = [
            '/question/edit.php' => 10,
            '/managecategories/' => 20,
            '/importquestions/' => 30,
            '/exportquestions/' => 40,
        ];
        foreach ($map as $needle => $rank) {
            if ($needle === self::EDIT_PATH) {
                if (substr($path, -strlen($needle)) === $needle) {
                    return $rank;
                }
            } else if (strpos($path, $needle) !== false) {
                return $rank;
            }
        }
        return 90;
    }

    /**
     * Stable sort of url_select options into the Moodle 3.9 tab order.
     *
     * @param array $options url_select export options (arrays with 'value').
     * @return array Same options, re-ordered.
     */
    public static function sort_tab_options(array $options): array {
        $indexed = [];
        foreach (array_values($options) as $index => $option) {
            $value = '';
            if (is_array($option) && isset($option['value'])) {
                $value = (string) $option['value'];
            } else if (is_object($option) && isset($option->value)) {
                $value = (string) $option->value;
            }
            $indexed[] = [self::tab_rank($value), $index, $option];
        }
        usort($indexed, static function (array $a, array $b): int {
            return [$a[0], $a[1]] <=> [$b[0], $b[1]];
        });
        return array_map(static function (array $row) {
            return $row[2];
        }, $indexed);
    }

    /**
     * Re-order the options inside the qbank_action_menu template context.
     *
     * @param array $context Context from core_question\output\qbank_action_menu::export_for_template().
     * @return array Context (unchanged when it has an unexpected shape).
     */
    public static function sort_action_menu_context(array $context): array {
        if (!isset($context['questionbankselect'])) {
            return $context;
        }
        $select = $context['questionbankselect'];
        if (is_object($select) && isset($select->options) && is_array($select->options)) {
            $select->options = self::sort_tab_options($select->options);
        } else if (is_array($select) && isset($select['options']) && is_array($select['options'])) {
            $select['options'] = self::sort_tab_options($select['options']);
            $context['questionbankselect'] = $select;
        }
        return $context;
    }
}
