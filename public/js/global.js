$(document).on('change', '.file-selector-input', function () {
    const file = this.files[0];
    if (!file) return;
    const $container = $(this).closest('.file-preview-area');
    const $preview = $container.find('.file-preview-area-image');
    if (!$preview.length) return;
    $preview.attr('src', URL.createObjectURL(file));
    $container.addClass('uploaded');
});
