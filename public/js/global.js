$(document).on('change', '.file-selector-input', function () {
    const file = this.files[0];
    if (!file) return;
    const $container = $(this).closest('.file-preview-area');
    const $preview = $container.find('.file-preview-area-image');
    if (!$preview.length) return;
    $preview.attr('src', URL.createObjectURL(file));
    $container.addClass('uploaded');
});


// =============== Js Filter ================
$(document).on('input blur paste', '[data-input="filter"]', function () {
    let self = $(this);
    let target = self.data('target');
    let filterContent = self.data('filter-content');

    const value = self.val().toLowerCase().trim();

    $(target).each(function () {
        if (value === '') {
            $(this).show();
            return;
        }
        let text = '';
        if (typeof filterContent != 'undefined' && filterContent !== '' && filterContent !== null) {
            text = $(this).find(filterContent).text().toLowerCase();
        } else {
            text = $(this).text().toLowerCase();
        }
        // split text into words
        const words = text.split(/\s+/);
        // match if ANY word contains value
        const match = words.some(word => word.includes(value));
        $(this).toggle(match);
    });
});
