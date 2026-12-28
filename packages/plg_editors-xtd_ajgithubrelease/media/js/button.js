(() => {
  window.ajInsertGithubReleaseShortcode = (editorName) => {
    const repoInput = document.getElementById('ajghr_modal_repo');
    const styleSelect = document.getElementById('ajghr_modal_style');
    const assetInput = document.getElementById('ajghr_modal_asset');
    const errorBox = document.getElementById('ajghr_modal_error');

    if (!repoInput || !styleSelect || !assetInput) {
      return false;
    }

    const repo = repoInput.value.trim();
    if (!/^[a-zA-Z0-9_.-]+\/[a-zA-Z0-9_.-]+$/.test(repo)) {
      if (errorBox) {
        errorBox.classList.remove('d-none');
      }
      repoInput.focus();
      return false;
    }

    if (errorBox) {
      errorBox.classList.add('d-none');
    }

    const style = styleSelect.value.trim();
    const asset = assetInput.value.trim().replace(/"/g, '');

    let shortcode = '';
    if (style === '' && asset === '') {
      shortcode = `{ajghrelease ${repo}}`;
    } else {
      const parts = [`repo="${repo}"`];
      if (style !== '') {
        parts.push(`style="${style}"`);
      }
      if (asset !== '') {
        parts.push(`asset="${asset}"`);
      }
      shortcode = `{ajghrelease ${parts.join(' ')}}`;
    }

    if (window.parent && window.parent.Joomla && window.parent.Joomla.editors && window.parent.Joomla.editors.instances[editorName]) {
      window.parent.Joomla.editors.instances[editorName].replaceSelection(shortcode);
    } else if (window.Joomla && window.Joomla.editors && window.Joomla.editors.instances[editorName]) {
      window.Joomla.editors.instances[editorName].replaceSelection(shortcode);
    }

    if (window.parent && window.parent.Joomla && window.parent.Joomla.Modal) {
      const currentModal = window.parent.Joomla.Modal.getCurrent();
      if (currentModal) {
        currentModal.close();
      }
    }

    return true;
  };
})();
