<?php

/**
 * XMB eXtreme Message Board
 *
 * Copyright (c) The XMB Group
 * https://www.xmbforum2.com/
 *
 * XMB is free software: you can redistribute it and/or modify it under the terms
 * of the GNU General Public License as published by the Free Software Foundation,
 * either version 3 of the License, or (at your option) any later version.
 *
 * XMB is distributed in the hope that it will be useful, but WITHOUT ANY WARRANTY;
 * without even the implied warranty of MERCHANTABILITY or FITNESS FOR A PARTICULAR
 * PURPOSE. See the GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License along with XMB.
 * If not, see https://www.gnu.org/licenses/
 */

declare(strict_types=1);

namespace XMB;

require './header.php';

$services = Services\container();
$sql = $services->get('sql');
$template = $services->get('template');
$themeMgr = $services->get('theme');
$vars = $services->get('vars');

$vars->theme = $sql->getThemeByID(getInt('id'));
if (empty($vars->theme)) {
    header('HTTP/1.0 404 Not Found');
    exit($vars->lang['generic_missing']);
}
$themeMgr->more_theme_vars();
$template->addRefs();

// Check if this theme has a theme-css.php override.  This is a custom template opportunity.  The default CSS template will not be used when the override exists. 
if ($vars->theme['css-template-enabled']) {
    // Use the custom CSS template.
    $filename = ROOT . $vars->theme['imgdir'] . '/theme-css.php';
} else {
    // Use the default CSS template.
    $filename = 'css.php';
}

header("Content-type: text/css");
header("Content-Description: XMB Stylesheet");
header("Cache-Control: public, max-age=604800");
header("Expires: " . gmdate('D, d M Y H:i:s', time() + 604800) . " GMT");

$template->process('css_variables.php', echo: true, language: 'css');
echo "\n";
$template->process($filename, echo: true, language: 'css');
if ($vars->theme['link-icons-enabled']) {
    echo "\n";
    readfile(ROOT . $vars->theme['imgdir'] . '/text-icons.css');
}
