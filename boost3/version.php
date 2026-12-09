<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY IMPLIED WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Theme Boost3 - Version file (grandchild of Boost Union, Moodle 4.5 only).
 *
 * @package    theme_boost3
 * @copyright  2026
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$plugin->version   = 2026120207;
$plugin->requires  = 2024100702;
$plugin->supported = [405, 405];
$plugin->component = 'theme_boost3';
$plugin->maturity  = MATURITY_ALPHA;
$plugin->release   = '0.1.11 (quiz nav block and footer links, bank picker modal table, question bank icon, bulk menu spacing)';
$plugin->dependencies = [
    'theme_boost_union' => 2024100700,
];
