import { useEffect, useRef } from 'react';
import mammoth from 'mammoth';

const TinyEditor = ({
    value,
    onChange,
    readOnly = false,
    id = "tinyEditor-default",
    reRenderKey = "value",
    template = false,
    variables = [],
    openTemplate,
    height = 400,
}) => {
    const editorRef = useRef(null);
    const onChangeRef = useRef(onChange);
    onChangeRef.current = onChange;

    const handleImportDocx = (editor) => {
        const input = document.createElement('input');
        input.type = 'file';
        input.accept = '.docx,application/vnd.openxmlformats-officedocument.wordprocessingml.document';
        input.onchange = (e) => {
            const file = e.target.files?.[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = (loadEvent) => {
                const arrayBuffer = loadEvent.target.result;
                mammoth.convertToHtml(
                    { arrayBuffer },
                    {
                        convertImage: mammoth.images.imgElement((image) => {
                            return image.read("base64").then((imageBuffer) => ({
                                src: `data:${image.contentType};base64,${imageBuffer}`
                            }));
                        })
                    }
                )
                .then((result) => {
                    if (result.value) {
                        let html = result.value;
                        // Normalize thead so tables do not cause mPDF page-break header crashes
                        html = html.replace(/<\/?thead\b[^>]*>/gi, '');
                        html = html.replace(/<th\b([^>]*)>/gi, '<td$1 style="font-weight:bold;">');
                        html = html.replace(/<\/th>/gi, '</td>');
                        editor.insertContent(html);
                    }
                })
                .catch((err) => {
                    console.error('Failed to import Word document:', err);
                    alert('Could not parse Word document. Please ensure it is a valid .docx file.');
                });
            };
            reader.readAsArrayBuffer(file);
        };
        input.click();
    };

    useEffect(() => {
        // Prevent modal/dialog focus trap from stealing focus when user interacts with TinyMCE dialogs/inputs
        const handleFocusIn = (e) => {
            if (e.target && e.target.closest && e.target.closest('.tox, .tox-tinymce-aux, .tox-dialog, .tox-silver-sink, [class*="tox-"]')) {
                e.stopImmediatePropagation();
            }
        };
        document.addEventListener('focusin', handleFocusIn, true);

        return () => {
            document.removeEventListener('focusin', handleFocusIn, true);
        };
    }, []);

    useEffect(() => {
        let initInterval;

        const initEditor = () => {
            if (!window.tinymce) return;
            if (initInterval) clearInterval(initInterval);

            const existing = window.tinymce.get(id);
            if (existing) {
                existing.remove();
            }

            window.tinymce.init({
                license_key: 'gpl',
                promotion: false,
                branding: false,
                selector: `#${id}`,
                base_url: '/assets/tinymce/js/tinymce',
                suffix: '.min',
                skin_url: '/assets/tinymce/js/tinymce/skins/ui/oxide',
                content_css: [
                    '/assets/tinymce/js/tinymce/skins/content/default/content.min.css',
                    '/assets/fonts/fonts.css',
                ],
                content_style: `
                    @font-face {
                        font-family: 'Kruti Dev 010';
                        src: url('/assets/fonts/krutidev-010.ttf') format('truetype');
                        font-weight: normal;
                        font-style: normal;
                    }
                    @font-face {
                        font-family: 'krutidev-010';
                        src: url('/assets/fonts/krutidev-010.ttf') format('truetype');
                        font-weight: normal;
                        font-style: normal;
                    }
                    body {
                        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
                        font-size: 14px;
                    }
                `,
                font_family_formats:
                    "Kruti Dev 010='Kruti Dev 010',krutidev-010,sans-serif;" +
                    "Mangal (Unicode Hindi)=Mangal,'Nirmala UI','Noto Sans Devanagari',sans-serif;" +
                    "Arial=arial,helvetica,sans-serif;" +
                    "Arial Black='arial black',sans-serif;" +
                    "Book Antiqua='book antiqua',palatino,serif;" +
                    "Comic Sans MS='comic sans ms',sans-serif;" +
                    "Courier New='courier new',courier,monospace;" +
                    "Georgia=georgia,palatino,serif;" +
                    "Helvetica=helvetica,arial,sans-serif;" +
                    "Impact=impact,sans-serif;" +
                    "Tahoma=tahoma,arial,helvetica,sans-serif;" +
                    "Times New Roman='times new roman',times,serif;" +
                    "Trebuchet MS='trebuchet ms',geneva,sans-serif;" +
                    "Verdana=verdana,geneva,sans-serif",
                font_size_formats: '8pt 10pt 12pt 14pt 16pt 18pt 24pt 36pt 48pt',
                toolbar_mode: 'wrap',
                editable_root: !readOnly,
                readonly: readOnly,
                height: height,
                min_height: 320,
                resize: true,
                elementpath: !readOnly,
                statusbar: !readOnly,
                browser_spellcheck: true,
                contextmenu: 'link image table',
                image_advtab: true,
                image_caption: true,
                image_dimensions: true,
                emoticons_database_url: '/assets/tinymce/js/tinymce/plugins/emoticons/js/emojis.min.js',
                menubar: !readOnly ? 'file edit view insert format tools table help' : false,
                menu: {
                    file: { title: 'File', items: 'newdocument | preview | wordcount' },
                    edit: { title: 'Edit', items: 'undo redo | cut copy paste pastetext | selectall | searchreplace' },
                    view: { title: 'View', items: 'code | visualaid visualchars visualblocks | preview | fullscreen' },
                    insert: { title: 'Insert', items: 'importword | image link media inserttable | accordion | charmap emoticons codesample hr pagebreak nonbreaking anchor | insertdatetime' },
                    format: { title: 'Format', items: 'bold italic underline strikethrough superscript subscript codeformat | fontfamily fontsize blocks align lineheight | forecolor backcolor | removeformat' },
                    tools: { title: 'Tools', items: 'code wordcount' },
                    table: { title: 'Table', items: 'inserttable | cell row column | tableprops deletetable' },
                    help: { title: 'Help', items: 'help' },
                },
                plugins: [
                    'accordion', 'advlist', 'anchor', 'autolink', 'autosave', 'charmap',
                    'code', 'codesample', 'directionality', 'emoticons', 'fullscreen',
                    'help', 'image', 'insertdatetime', 'link', 'lists',
                    'media', 'nonbreaking', 'pagebreak', 'preview',
                    'searchreplace', 'table', 'visualblocks', 'visualchars', 'wordcount'
                ],
                toolbar: !readOnly ? (
                    'undo redo | fontfamily fontsize krutidev | blocks | ' +
                    'bold italic underline strikethrough | forecolor backcolor | ' +
                    'alignleft aligncenter alignright alignjustify lineheight | ' +
                    'bullist numlist outdent indent | ' +
                    'link image media table | accordion pagebreak anchor | ' +
                    'charmap emoticons codesample | searchreplace visualblocks visualchars | ' +
                    'importword | removeformat | fullscreen preview code | ' +
                    (variables && variables.length > 0 ? 'variables | ' : '') +
                    (template ? 'template | ' : '') +
                    'help'
                ) : false,
                paste_data_images: true,
                image_title: true,
                file_picker_types: 'image',
                file_picker_callback: (callback, value, meta) => {
                    if (meta.filetype === 'image') {
                        const input = document.createElement('input');
                        input.setAttribute('type', 'file');
                        input.setAttribute('accept', 'image/*');
                        input.onchange = function () {
                            const file = this.files[0];
                            if (!file) return;
                            const reader = new FileReader();
                            reader.onload = function () {
                                const cacheId = 'blobid' + (new Date()).getTime();
                                const blobCache = window.tinymce.activeEditor.editorUpload.blobCache;
                                const base64 = reader.result.split(',')[1];
                                const blobInfo = blobCache.create(cacheId, file, base64);
                                blobCache.add(blobInfo);
                                callback(blobInfo.blobUri(), { title: file.name, alt: file.name });
                            };
                            reader.readAsDataURL(file);
                        };
                        input.click();
                    }
                },
                setup: function (editor) {
                    editorRef.current = editor;

                    // Register custom Kruti Dev quick font button
                    editor.ui.registry.addButton('krutidev', {
                        text: 'Kruti Dev',
                        tooltip: 'Apply Kruti Dev 010 Hindi font to selection',
                        onAction: () => {
                            editor.execCommand('FontName', false, "'Kruti Dev 010',krutidev-010,sans-serif");
                        },
                    });

                    // Register custom importword button and menu item powered by Mammoth
                    editor.ui.registry.addButton('importword', {
                        text: 'Import Word',
                        icon: 'document-properties',
                        tooltip: 'Import .docx Word Document (Mammoth)',
                        onAction: () => handleImportDocx(editor),
                    });

                    editor.ui.registry.addMenuItem('importword', {
                        text: 'Word Document (.docx)...',
                        icon: 'document-properties',
                        onAction: () => handleImportDocx(editor),
                    });

                    if (variables && variables.length > 0) {
                        editor.ui.registry.addMenuButton('variables', {
                            text: 'Variables',
                            tooltip: 'Insert Variable',
                            fetch: (callback) => {
                                const items = variables.map((v) => {
                                    const label = typeof v === 'string' ? `{{${v}}}` : (v.label || `{{${v.name}}}`);
                                    const val = typeof v === 'string' ? `{{${v}}}` : (v.value || `{{${v.name}}}`);
                                    return {
                                        type: 'menuitem',
                                        text: label,
                                        onAction: () => editor.insertContent(val),
                                    };
                                });
                                callback(items);
                            },
                        });
                    }

                    if (template && typeof openTemplate === 'function') {
                        editor.ui.registry.addButton('template', {
                            text: 'Templates',
                            tooltip: 'Insert Template',
                            onAction: () => openTemplate(),
                        });
                    }

                    editor.on('Change KeyUp Undo Redo', () => {
                        const content = editor.getContent();
                        if (onChangeRef.current) {
                            onChangeRef.current("message", content);
                        }
                    });

                    editor.on('init', () => {
                        editor.setContent(value || '');
                    });
                },
            });
        };

        if (window.tinymce) {
            initEditor();
        } else {
            initInterval = setInterval(initEditor, 100);
        }

        return () => {
            if (initInterval) clearInterval(initInterval);
            if (window.tinymce) {
                const existingEditor = window.tinymce.get(id);
                if (existingEditor) {
                    existingEditor.remove();
                }
            }
        };
    }, [id, readOnly, template, reRenderKey, JSON.stringify(variables)]);

    useEffect(() => {
        if (editorRef.current && editorRef.current.initialized) {
            const current = editorRef.current.getContent();
            if (value !== undefined && value !== null && value !== current) {
                editorRef.current.setContent(value);
            }
        }
    }, [value]);

    return (
        <textarea id={id} defaultValue={value}  />
    );
};

export default TinyEditor;