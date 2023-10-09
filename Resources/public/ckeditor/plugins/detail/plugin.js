/**
 * Detail Widget
 *
 * This file is a compilation of the following sources:
 *   - https://ckeditor.com/cke4/addon/detail (https://github.com/akilli/ckeditor4-detail)
 *   - https://www.drupal.org/project/ckeditor_details/releases/2.0.3
 *
 * @author Ayhan Akilli
 */
'use strict';

(function (CKEDITOR) {
    /**
     * DTD
     */
    CKEDITOR.dtd['$block']['summary'] = 1;
    CKEDITOR.dtd['$editable']['summary'] = 1;

    /**
     * Plugin
     */
    CKEDITOR.plugins.add('detail', {
        requires: 'widget',
        icons: 'detail',
        hidpi: true,
        lang: 'de,en,uk,ru',
        init: function (editor) {
            /**
             * Widget
             */
            editor.widgets.add('detail', {
                button: editor.lang.detail.title,
                template: '<details><summary>' + editor.lang.detail.title +'</summary><div class="details-wrapper"></div></details>',
                editables: {
                    summary: {
                        selector: 'summary',
                        allowedContent: 'abbr b br strong em i small span strong sub sup time'
                    },
                    content: {
                        selector: '.details-wrapper'
                    }
                },
                allowedContent: {
                    details: true,
                    summary: true,
                    div: {
                        attributes: '!class',
                        classes: 'details-wrapper'
                    }
                },
                requiredContent: new CKEDITOR.style({
                    element: 'div',
                    attributes: '!class',
                    classes: 'details-wrapper'
                }),
                upcast: function (el) {
                    if (el.name !== 'details') {
                        return false;
                    }

                    var summary = el.getFirst('summary');

                    if (!summary) {
                        el.add(new CKEDITOR.htmlParser.element('summary'), 0);
                    }

                    var content = el.getFirst('div');
                    if (!content || !content.hasClass('details-wrapper')) {
                        content = new CKEDITOR.htmlParser.element('div', {'class': 'details-wrapper'});
                        el.add(content, 1);
                    }

                    if (el.children.length > 2) {
                        content.children = el.children.slice(2);
                        el.children = el.children.slice(0, 2);
                    }

                    return true;
                },
                downcast: function (el) {
                    el.attributes = [];
                    el.children[0].attributes = [];

                    // Content
                    el.children[1].setHtml(this.editables.content.getData());
                    el.children[1].children.forEach(function (item) {
                        el.add(item);
                    });
                    el.children[1].remove();

                    return el.children.length > 1 ? el : new CKEDITOR.htmlParser.text('');
                },
                init: function () {
                    var summary = this.element.getChild(0);

                    summary.on('blur', function () {
                        if (!summary.getText().trim()) {
                            summary.setText(editor.lang.detail.title);
                        }
                        // Delete any zero-width spaces.
                        var markup = summary.getHtml();
                        if (markup.indexOf('\u200B') !== -1) {
                            markup = String(markup).replace(/\u200B/gi, '');
                            summary.setHtml(markup);
                        }
                    });
                    // Commented because it causes blur event in Firefox
                    // summary.on('keyup', function (ev) {
                    //     if (ev.data['$'].keyCode === 8 && summary.getText().trim() === '') {
                    //         editor.insertText('');
                    //     }
                    // });
                    summary.on('keydown', function (ev) {
                        // Allow to print spaces
                        if (ev.data['$'].key === ' ' || ev.data['$'].code === 'Space' || ev.data['$'].keyCode === 32) {
                            ev.data['$'].preventDefault();
                            // Direct insertion of a space as HTML will be ignored at the end of the summary.
                            editor.document.$.execCommand('inserttext', false, ' ');
                        }
                    });
                }
            });
        },
        onLoad: function () {
            CKEDITOR.addCss(
                'details {line-height: 1.5rem;padding: 0.75rem;background: #eee;border: 0.0625rem solid #ddd;border-radius: 0.5rem;}' +
                'details > * {padding: 0.375rem;background: #fff;}' +
                'details[open] > :not(:last-child) {margin-bottom: 0.75rem;}' +
                'details .cke_widget_editable {outline: none !important;}'
            );
        }
    });
})(CKEDITOR);
