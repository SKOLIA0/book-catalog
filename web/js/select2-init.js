(function ($) {
    $(function () {
        var $selects = $('.js-author-select');
        if (!$selects.length) return;

        if (typeof $.fn.select2 !== 'function') {
            console.error('Select2 is not loaded');
            return;
        }

        $selects.select2({
            theme: 'bootstrap-5',
            width: '100%',
            closeOnSelect: false,
            placeholder: function () {
                return $(this).data('placeholder') || '';
            }
        });
    });
})(jQuery);
