// Admin Sidebar Collapse Logic
$(document).ready(function () {

    $('.section-header').on('click', function () {

        const $header = $(this);
        const $content = $header.next('.section-content');

        // Optional: accordion behavior (close others)
        $('.section-content').not($content).slideUp(300).addClass('collapsed');
        $('.section-header').not($header).addClass('collapsed');

        if ($content.hasClass('collapsed')) {
            // Expand
            $content
                .removeClass('collapsed')
                .slideDown(300);

            $header.removeClass('collapsed');
        } else {
            // Collapse
            $content
                .addClass('collapsed')
                .slideUp(300);

            $header.addClass('collapsed');
        }
    });

});
