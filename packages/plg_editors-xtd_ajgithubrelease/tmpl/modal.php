<?php

/**
 * @package     Joomla.Plugin
 * @subpackage  EditorsXtd.Ajgithubrelease
 *
 * @copyright   (C) 2026 AlterJoomla!. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;

/** @var string $editorName */
/** @var string $defaultOwner */
$prefill = $defaultOwner !== '' ? $defaultOwner . '/' : '';
?>
<div class="container-fluid p-3">
    <div id="ajghr_modal_error" class="alert alert-danger d-none" role="alert">
        <?php echo Text::_('PLG_EDITORS-XTD_AJGITHUBRELEASE_INVALID_REPO'); ?>
    </div>

    <div class="mb-3">
        <label for="ajghr_modal_repo" class="form-label fw-semibold">
            <?php echo Text::_('PLG_EDITORS-XTD_AJGITHUBRELEASE_REPO_LABEL'); ?>
        </label>
        <input
            type="text"
            id="ajghr_modal_repo"
            class="form-control"
            value="<?php echo htmlspecialchars($prefill, ENT_QUOTES, 'UTF-8'); ?>"
            placeholder="<?php echo htmlspecialchars(Text::_('PLG_EDITORS-XTD_AJGITHUBRELEASE_REPO_PLACEHOLDER'), ENT_QUOTES, 'UTF-8'); ?>"
            autocomplete="off"
        >
    </div>

    <div class="mb-3">
        <label for="ajghr_modal_style" class="form-label fw-semibold">
            <?php echo Text::_('PLG_EDITORS-XTD_AJGITHUBRELEASE_STYLE_LABEL'); ?>
        </label>
        <select id="ajghr_modal_style" class="form-select">
            <option value=""><?php echo Text::_('PLG_EDITORS-XTD_AJGITHUBRELEASE_STYLE_DEFAULT'); ?></option>
            <option value="card"><?php echo Text::_('PLG_EDITORS-XTD_AJGITHUBRELEASE_STYLE_CARD'); ?></option>
            <option value="compact"><?php echo Text::_('PLG_EDITORS-XTD_AJGITHUBRELEASE_STYLE_COMPACT'); ?></option>
        </select>
    </div>

    <div class="mb-3">
        <label for="ajghr_modal_asset" class="form-label fw-semibold">
            <?php echo Text::_('PLG_EDITORS-XTD_AJGITHUBRELEASE_ASSET_LABEL'); ?>
        </label>
        <input
            type="text"
            id="ajghr_modal_asset"
            class="form-control"
            placeholder="<?php echo htmlspecialchars(Text::_('PLG_EDITORS-XTD_AJGITHUBRELEASE_ASSET_PLACEHOLDER'), ENT_QUOTES, 'UTF-8'); ?>"
            autocomplete="off"
        >
    </div>

    <div class="d-flex justify-content-end mt-4">
        <button
            type="button"
            class="btn btn-primary"
            onclick="window.ajInsertGithubReleaseShortcode('<?php echo htmlspecialchars($editorName, ENT_QUOTES, 'UTF-8'); ?>');"
        >
            <?php echo Text::_('PLG_EDITORS-XTD_AJGITHUBRELEASE_INSERT_BTN'); ?>
        </button>
    </div>
</div>
