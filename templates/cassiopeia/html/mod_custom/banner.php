<?php

/**
 * @package     Joomla.Site
 * @subpackage  mod_custom
 *
 * @copyright   (C) 2020 Open Source Matters, Inc. <https://www.joomla.org>
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Uri\Uri;

$modId = 'mod-custom' . $module->id;

if ($params->get('backgroundimage')) {
    /** @var Joomla\CMS\WebAsset\WebAssetManager $wa */
    $wa = $app->getDocument()->getWebAssetManager();
    $imageUrl  = HTMLHelper::_('cleanImageURL', $params->get('backgroundimage'))->url;
    $imagePath = JPATH_ROOT . '/' . urldecode(parse_url($imageUrl, PHP_URL_PATH));
    $imageCss  = Uri::root(true) . '/' . $imageUrl;

    // Inline the banner image as a data URI: it is usually the largest contentful
    // paint of the page, and a CSS background image is otherwise discovered late.
    if (is_file($imagePath)) {
        $mime = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp', 'avif' => 'image/avif', 'gif' => 'image/gif'][strtolower(pathinfo($imagePath, PATHINFO_EXTENSION))] ?? null;

        if ($mime !== null) {
            $imageCss = 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($imagePath));
        }
    }

    $wa->addInlineStyle('
#' . $modId . '{background-image: url("' . $imageCss . '");}
', ['name' => $modId]);
}
?>

<div class="mod-custom custom banner-overlay" id="<?php echo $modId; ?>">
    <div class="overlay">
        <?php echo $module->content; ?>
    </div>
</div>
