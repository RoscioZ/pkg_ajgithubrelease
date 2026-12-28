document.addEventListener('click', (event) => {
  const button = event.target.closest('.ajghr-copy-btn');
  if (!button) {
    return;
  }

  const hash = button.getAttribute('data-sha256') || '';
  if (!hash || !navigator.clipboard) {
    return;
  }

  const defaultLabel = button.getAttribute('data-label-copy') || 'Copy';
  const copiedLabel = button.getAttribute('data-label-copied') || 'Copied!';

  navigator.clipboard.writeText(hash).then(() => {
    button.textContent = copiedLabel;
    window.setTimeout(() => {
      button.textContent = defaultLabel;
    }, 2000);
  });
});
