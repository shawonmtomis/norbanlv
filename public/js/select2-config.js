function initSelect2() {
    if ($('.select2-tags').length) {
        $('.select2-tags').select2({
            tags: true,
        });
    }
    if ($('.select2-single').length) {
        $('.select2-single').select2({
            theme: 'bootstrap-5',
        });
    }
}

initSelect2();
