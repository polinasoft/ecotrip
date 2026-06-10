;+(function ($) {
    "use strict";

    function isEditorJsData(obj) {
        return obj && typeof obj === 'object' && Array.isArray(obj.blocks)
    }

    function escapeHtml(str) {
        if ($.wn && $.wn.escapeHtmlString) {
            return $.wn.escapeHtmlString(str)
        }

        return ('' + str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#x27;')
            .replace(/\//g, '&#x2F;')
    }

    function MoreTool() {}

    MoreTool.prototype.render = function () {
        var $el = document.createElement('div')
        $el.className = 'blogeditorjs__more'
        $el.textContent = '--- Read more ---'
        return $el
    }

    MoreTool.prototype.save = function () {
        return {}
    }

    MoreTool.toolbox = {
        title: 'Read more',
        icon: '<svg width="16" height="16" viewBox="0 0 16 16"><path d="M2 4h12v2H2zM2 7h12v2H2zM2 10h12v2H2z"/></svg>'
    }

    function BlogEditorJs($root) {
        this.$root = $root
        this.$textarea = this.$root.find('textarea:first')
        this.$form = this.$root.closest('form')
        this.sessionKey = this.$root.data('session-key')
        this.holderId = this.$root.data('holder-id')
        this.editor = null
        this.saveTimer = null
    }

    BlogEditorJs.prototype.init = function () {
        if (typeof EditorJS === 'undefined') {
            return
        }

        var rawValue = this.$textarea.val() || ''
        var data = null

        try {
            var parsed = JSON.parse(rawValue)
            if (isEditorJsData(parsed)) {
                data = parsed
            }
        } catch (e) {}

        if (!data) {
            var text = rawValue.trim()
            data = {
                time: Date.now(),
                blocks: text.length
                    ? [{ type: 'paragraph', data: { text: escapeHtml(text).replace(/\n/g, '<br>') } }]
                    : [],
                version: ''
            }
        }

        var self = this
        var csrfToken = $('meta[name="csrf-token"]').attr('content')

        var tools = {
            header: {
                class: typeof Header !== 'undefined' ? Header : null,
                inlineToolbar: true,
                config: { levels: [2, 3, 4], defaultLevel: 2 }
            },
            list: {
                class: typeof NestedList !== 'undefined' ? NestedList : null,
                inlineToolbar: true,
                config: { defaultStyle: 'unordered' }
            },
            checklist: {
                class: typeof Checklist !== 'undefined' ? Checklist : null,
                inlineToolbar: true
            },
            quote: {
                class: typeof Quote !== 'undefined' ? Quote : null,
                inlineToolbar: true,
                config: { quotePlaceholder: 'Trích dẫn', captionPlaceholder: 'Nguồn' }
            },
            delimiter: {
                class: typeof Delimiter !== 'undefined' ? Delimiter : null
            },
            code: {
                class: typeof CodeTool !== 'undefined' ? CodeTool : null
            },
            table: {
                class: typeof Table !== 'undefined' ? Table : null,
                inlineToolbar: true
            },
            marker: {
                class: typeof Marker !== 'undefined' ? Marker : null
            },
            inlineCode: {
                class: typeof InlineCode !== 'undefined' ? InlineCode : null
            },
            embed: {
                class: typeof Embed !== 'undefined' ? Embed : null,
                config: { services: { youtube: true, vimeo: true } }
            },
            image: {
                class: typeof ImageTool !== 'undefined' ? ImageTool : null,
                config: {
                    field: 'image',
                    endpoints: {
                        byFile: this.$form.attr('action'),
                        byUrl: null
                    },
                    additionalRequestData: {
                        X_BLOG_EDITORJS_IMAGE_UPLOAD: 1,
                        _session_key: this.sessionKey
                    },
                    additionalRequestHeaders: csrfToken ? { 'X-CSRF-TOKEN': csrfToken } : {}
                }
            },
            more: MoreTool
        }

        Object.keys(tools).forEach(function (key) {
            var tool = tools[key]
            if (tool && tool.class === null) {
                delete tools[key]
            }
        })

        this.editor = new EditorJS({
            holder: this.holderId,
            data: data,
            tools: tools,
            placeholder: 'Bắt đầu viết…',
            autofocus: false,
            onChange: function () {
                self.scheduleSaveToTextarea()
            }
        })

        this.editor.isReady
            .then(function () {
                self.tryEnablePlugins()
                self.attachSaveInterceptors()
                self.scheduleSaveToTextarea()
            })
            .catch(function () {})
    }

    BlogEditorJs.prototype.tryEnablePlugins = function () {
        try {
            if (typeof DragDrop !== 'undefined') {
                new DragDrop(this.editor)
            }
        } catch (e) {}

        try {
            if (typeof Undo !== 'undefined') {
                new Undo({ editor: this.editor })
            }
        } catch (e) {}
    }

    BlogEditorJs.prototype.scheduleSaveToTextarea = function () {
        var self = this

        if (this.saveTimer) {
            clearTimeout(this.saveTimer)
        }

        this.saveTimer = setTimeout(function () {
            self.saveToTextarea()
        }, 800)
    }

    BlogEditorJs.prototype.saveToTextarea = function () {
        if (!this.editor) return Promise.resolve()

        var self = this
        return this.editor.save().then(function (data) {
            self.$textarea.val(JSON.stringify(data))
            self.$textarea.trigger('change')
            self.$textarea.closest('[data-field-name]').trigger('change.oc.formwidget')
        })
    }

    BlogEditorJs.prototype.attachSaveInterceptors = function () {
        var self = this

        this.$form.on('click', 'a[data-request="onSave"]', function (ev) {
            var $btn = $(this)

            if ($btn.data('editorjsBypass')) {
                $btn.data('editorjsBypass', false)
                return
            }

            if (!self.editor) {
                return
            }

            ev.preventDefault()
            ev.stopImmediatePropagation()

            self.saveToTextarea()
                .then(function () {
                    $btn.data('editorjsBypass', true)
                    $btn.trigger('click')
                })
                .catch(function (e) {
                    alert('Không thể lưu nội dung từ Editor.js: ' + (e && e.message ? e.message : e))
                })
        })
    }

    function init() {
        $('[data-control="blogeditorjs"]').each(function () {
            var $root = $(this)
            if ($root.data('blogeditorjsInited')) return
            $root.data('blogeditorjsInited', true)

            var widget = new BlogEditorJs($root)
            $root.data('blogeditorjsWidget', widget)
            widget.init()
        })
    }

    $(document).render(init)
    $(document).ready(init)
})(window.jQuery);

