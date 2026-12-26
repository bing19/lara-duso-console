(function ($) {
    'use strict';

    var editorButtons = [
        ['viewHTML'],
        ['undo', 'redo'],
        ['formatting'],
        ['strong', 'em', 'del'],
        ['link'],
        ['unorderedList', 'orderedList'],
        ['removeformat']
    ];

    function initializeEditors(container) {
        if (!$.fn.trumbowyg) {
            return;
        }

        $(container).find('.faq-answer').each(function () {
            if (!$(this).data('trumbowyg')) {
                $(this).trumbowyg({ btns: editorButtons });
            }
        });
    }

    function refreshTitles(container) {
        var locale = $(container).attr('id').replace('faq-list-', '');

        $(container).find('.faq-item-row').each(function (index) {
            $(this).find('strong').first().text('Вопрос #' + (index + 1));
            $(this).find('input[name*="[question]"]').attr('name', 'faq[' + locale + '][question][' + index + ']');
            $(this).find('textarea[name*="[answer]"]').attr('name', 'faq[' + locale + '][answer][' + index + ']');
            $(this).find('input[name*="[is_active]"]').attr('name', 'faq[' + locale + '][is_active][' + index + ']');
            $(this).find('input[type="checkbox"]').attr('id', 'faq-active-' + locale + '-' + index);
            $(this).find('label[for^="faq-active-"]').attr('for', 'faq-active-' + locale + '-' + index);
        });
    }

    window.addFaqRow = function (locale) {
        var list = $('#faq-list-' + locale);
        var index = parseInt(list.attr('data-next-index'), 10) || 0;
        list.attr('data-next-index', index + 1);

        var row = $('<div class="faq-item-row border rounded p-3 mb-3"></div>');
        row.html(
            '<div class="d-flex justify-content-between align-items-center mb-2">' +
                '<strong>Вопрос</strong>' +
                '<div>' +
                    '<button type="button" class="btn btn-sm btn-light" onclick="moveFaqRow(this, \'up\')" title="Вверх">↑</button> ' +
                    '<button type="button" class="btn btn-sm btn-light" onclick="moveFaqRow(this, \'down\')" title="Вниз">↓</button> ' +
                    '<button type="button" class="btn btn-sm btn-danger" onclick="removeFaqRow(this)" title="Удалить">&times;</button>' +
                '</div>' +
            '</div>' +
            '<div class="form-group">' +
                '<label>Вопрос</label>' +
                '<input type="text" class="form-control" name="faq[' + locale + '][question][' + index + ']" maxlength="500">' +
            '</div>' +
            '<div class="form-group mb-2">' +
                '<label>Ответ</label>' +
                '<textarea class="form-control faq-answer" name="faq[' + locale + '][answer][' + index + ']" rows="5"></textarea>' +
            '</div>' +
            '<div class="custom-control custom-switch">' +
                '<input type="hidden" name="faq[' + locale + '][is_active][' + index + ']" value="0">' +
                '<input type="checkbox" class="custom-control-input" id="faq-active-' + locale + '-' + index + '" name="faq[' + locale + '][is_active][' + index + ']" value="1" checked>' +
                '<label class="custom-control-label" for="faq-active-' + locale + '-' + index + '">Активен</label>' +
            '</div>'
        );

        list.append(row);
        initializeEditors(row);
        refreshTitles(list);
    };

    window.removeFaqRow = function (button) {
        var list = $(button).closest('.faq-locale-list');
        $(button).closest('.faq-item-row').remove();
        refreshTitles(list);
    };

    window.moveFaqRow = function (button, direction) {
        var row = $(button).closest('.faq-item-row');
        var sibling = direction === 'up' ? row.prev('.faq-item-row') : row.next('.faq-item-row');

        if (sibling.length) {
            if (direction === 'up') {
                row.insertBefore(sibling);
            } else {
                row.insertAfter(sibling);
            }
            refreshTitles(row.closest('.faq-locale-list'));
        }
    };

    $(function () {
        initializeEditors(document);
    });
}(jQuery));
