// noinspection JSAnnotator

var phpconsole;

class Phpconsole {

    #component;
    #filesList;
    #discardedBxceIds;
    #editorPanels;
    #descriptionPanels;
    #BXCodeEditors;

    constructor() {
        this.#component = 'wl:phpconsole';
        this.#discardedBxceIds = [];
        this.#BXCodeEditors = {};

        this.#filesList = BX.create({
            tag: 'div',
            props: {
                className: "adm-detail-files-content",
            },
        });

        $('#editTab_tabs').prepend(
            BX.create('div', {
                props: {
                    className: "adm-detail-tab",
                },
                children: [
                    BX.create('div', {
                        props: {
                            className: "adm-detail-files",
                        },
                        events: {
                            click: BX.proxy(this.#showFilesPanel, this),
                        },
                        children: [
                            BX.create({
                                tag: 'i',
                                props: {
                                    className: "fa fa-files-o",
                                },
                            }),
                        ]
                    }),
                    BX.create('div', {
                        props: {
                            className: "adm-detail-files-wrapper",
                            id: "tab_files",
                            style: "display:none;",
                        },
                        children: [
                            BX.create({
                                tag: 'div',
                                props: {
                                    className: "files-panel-title ui-ctl ui-ctl-after-icon",
                                },
                                children: [
                                    BX.create({
                                        tag: 'h3',
                                        text: BX.message('SELECT_FILE_HEADER')
                                    }),
                                    BX.create({
                                        tag: 'a',
                                        props: {
                                            className: 'files-panel-icon-close ui-ctl-after ui-ctl-icon-clear',
                                        },
                                        events: {
                                            click: BX.proxy(this.#hideFilesPanel, this),
                                        },
                                    }),
                                ],
                            }),
                            this.#filesList,
                        ],
                    }),
                ]
            })
        );

        this.afterTabUpdate();
        this.#refreshPanels();

        $('.adm-info-message-wrap').hide();
    }

    #getEditorContent(bxceId) {
        return this.#BXCodeEditors[bxceId].GetValue();
    }

    #setEditorContent(bxceId, content) {
        this.#BXCodeEditors[bxceId].SetValue(content);
        this.#BXCodeEditors[bxceId].UpdateDisplay(true);
    }

    #getContentVars(content) {
        let title = '';
        let fileId = '';
        let arContent = content.split("\n");
        let titleRegex = /^\s*\/\/title:\s*(.*)\s*$/;
        let arTitle = arContent[0].match(titleRegex);
        if (arTitle) {
            title = arTitle[1].trim();
            arContent.shift();
        }
        let fileIdRegex = /^\s*\/\/fileId:\s*(.*)\s*$/;
        let arFileId = arContent[0].match(fileIdRegex);
        if (arFileId) {
            fileId = arFileId[1].trim();
            arContent.shift();
        }
        return {
            'TITLE': title,
            'FILE_ID': fileId,
            'CONTENT': arContent.join('\n')
        };
    }

    #setContentVars(content, title, fileId) {
        let obContent = this.#getContentVars(content);
        let arParts = [];
        if (title.trim())
            arParts.push('//title: ' + title.trim());
        if (fileId.trim())
            arParts.push('//fileId: ' + fileId.trim());
        arParts.push(obContent.CONTENT);
        return arParts.join('\n');
    }

    #refreshPanels() {
        this.#editorPanels = {};
        this.#descriptionPanels = {};
        $('.adm-detail-content-wrap .adm-detail-content:not(#tab_plus) .adm-detail-content-item-block').each((e, elm) => {
            this.#createItemBlockToolbar(elm);
        });
    }


    #fileLoaded(newContent) {
        return;
        /*setTimeout(() => {
            this.#refreshPanels();

            let obNewContent = this.#getContentVars(newContent);
            let contentFound = false;

            for (const bxceId in this.#editorPanels) {
                console.log(bxceId);
                /!*
                let content = this.#getEditorContent(bxceId);
                let obContent = this.#getContentVars(content);
                if (obContent.FILE_ID === obNewContent.FILE_ID) {
                    this.#setEditorContent(bxceId, newContent);
                    contentFound = true;
                    break;
                }*!/
            }

            if (!contentFound) {
                $('#tab_cont_tab_plus').click();
                setTimeout(() => {
                    this.#refreshPanels();

                    let bxceId = this.#getEditorId(elm);
                    console.log(bxceId);
                    this.#setEditorContent(bxceId, newContent);
                }, 200);
            }

        }, 200);*/
    }


    async #showFilesPanel() {
        try {
            let response = await BX.ajax.runComponentAction(
                this.#component,
                'loadIndex', {
                    mode: 'class',
                }
            );
            $(this.#filesList).html(response.data.html);
        } catch (e) {
            console.error(e);
            alert(e.errors[0].message);
        } finally {
            $('#tab_files').show();
        }
    }

    #hideFilesPanel() {
        $('#tab_files').hide();
    }

    async loadFile(fileId) {
        try {
            let editorContent = await this.#loadFile(fileId);
            console.log(editorContent);
            this.#fileLoaded(editorContent);
        } catch (e) {
            console.error(e);
            alert(e.errors[0].message);
        } finally {
            $('#tab_files').hide();
        }
    }

    async #loadFile(fileId) {
        try {
            let response = await BX.ajax.runComponentAction(
                this.#component,
                'loadFile', {
                    mode: 'class',
                    data: {
                        FILE_ID: fileId
                    },
                }
            );
            return response.data;
        } catch (e) {
            console.error(e);
            alert(e.errors[0].message);
        }
    }

    async #fileReload() {
        let bxceId = this.#getEditorId(BX.proxy_context);
        let content = this.#getEditorContent(bxceId);
        let obContent = this.#getContentVars(content);
        if (obContent.FILE_ID) {
            let editorContent = await this.#loadFile(obContent.FILE_ID);
            this.#setEditorContent(bxceId, editorContent);
        }
    }

    async #fileSave() {
        let bxceId = this.#getEditorId(BX.proxy_context);
        let content = this.#getEditorContent(bxceId);
        let obContent = this.#getContentVars(content);
        if (!obContent.TITLE) {
            let newTitle = prompt(BX.message("SET_NAME_PROMPT") + ":", obContent.TITLE);
            if (newTitle) {
                content = this.#setContentVars(obContent.CONTENT, newTitle, obContent.FILE_ID)
            } else {
                alert(BX.message('SAVE_FILE_ERROR_NO_FILE_NAME'));
                return;
            }
        }
        try {
            let response = await BX.ajax.runComponentAction(
                this.#component,
                'saveFile', {
                    mode: 'class',
                    data: {
                        FILE_DATA: content
                    },
                }
            );
            content = response.data;
        } catch (e) {
            console.error(e);
            let code = e.errors[0].code;
            if (code === 5) {
                if (confirm(e.errors[0].message + '. ' + BX.message('SAVE_AS_NEW_FILE_PROMPT'))) {
                    obContent = this.#getContentVars(content);
                    content = this.#setContentVars(obContent.CONTENT, obContent.TITLE, '');
                    try {
                        let response = await BX.ajax.runComponentAction(
                            this.#component,
                            'saveFile', {
                                mode: 'class',
                                data: {
                                    FILE_DATA: content
                                },
                            }
                        );
                        content = response.data;
                    } catch (e) {
                        console.error(e);
                        alert(e.errors[0].message);
                    } finally {
                        this.#setEditorContent(bxceId, content);
                    }
                }
            } else {
                alert(e.errors[0].message);
            }
        } finally {
            this.#setEditorContent(bxceId, content);
        }
    }

    async #fileDelete() {
        let bxceId = this.#getEditorId(BX.proxy_context);
        let content = this.#getEditorContent(bxceId);
        let obContent = this.#getContentVars(content);
        if (obContent.FILE_ID) {
            try {
                let response = await BX.ajax.runComponentAction(
                    this.#component,
                    'unlink', {
                        mode: 'class',
                        data: {
                            FILE_ID: obContent.FILE_ID
                        },
                    }
                );
            } catch (e) {
                console.error(e);
                alert(e.errors[0].message);
            } finally {
                let content = this.#setContentVars(obContent.CONTENT, obContent.TITLE, '');
                this.#setEditorContent(bxceId, content);
            }
        }
    }

    async #descriptionSave() {
        let bxceId = this.#getEditorId(BX.proxy_context);
        let content = this.#getEditorContent(bxceId);
        let obContent = this.#getContentVars(content);
        try {
            await BX.ajax.runComponentAction(
                this.#component,
                'saveMeta', {
                    mode: 'class',
                    data: {
                        FILE_ID: obContent.FILE_ID,
                        DESCRIPTION: $(this.#descriptionPanels[bxceId]).find('.adm-detail-file-description-content').val(),
                    },
                }
            );
        } catch (e) {
            console.error(e);
            alert(e.errors[0].message);
        } finally {
            $(this.#descriptionPanels[bxceId]).hide();
        }
    }

    #descriptionCancel() {
        let bxceId = this.#getEditorId(BX.proxy_context);
        $(this.#descriptionPanels[bxceId]).hide();
    }


    afterTabUpdate() {
        let bxceId = '';
        let discarded = [];
        this.#BXCodeEditors = {};
        for (bxceId in top.BXCodeEditors) {
            if (!this.#discardedBxceIds.includes(bxceId)) {
                this.#BXCodeEditors[bxceId] = top.BXCodeEditors[bxceId];
            }
            discarded.push(bxceId);
        }
        this.#discardedBxceIds = discarded;
    }


    #getEditorId2(element) {
        let $parentElement = $(element);
        if (!$parentElement.hasClass('adm-detail-content'))
            $parentElement = $parentElement.parents('.adm-detail-content');
        let tabId = $parentElement.attr('id');
        let idRegex = /tab(\d+)/;
        tabId = tabId.match(idRegex)[1];
        console.log(tabId);
    }


    #getEditorId(element) {
        this.#getEditorId2(element);


        let $parentElement = $(element);
        if (!$parentElement.hasClass('adm-detail-content-item-block'))
            $parentElement = $parentElement.parents('.adm-detail-content-item-block');
        console.log($parentElement);
        let res = $parentElement.find('.edit-table > tbody > tr > td > script')[0].innerText;
        let bxceIdRegex = /JCCodeEditor\(\{'id':'(bxce-\d+)'/m;
        return res.match(bxceIdRegex)[1];
    }


    #fileRename() {
        let bxceId = this.#getEditorId(BX.proxy_context);
        let content = this.#getEditorContent(bxceId);
        let obContent = this.#getContentVars(content);
        let newTitle = prompt(BX.message("SET_NAME_PROMPT") + ":", obContent.TITLE);
        if (newTitle) {
            content = this.#setContentVars(obContent.CONTENT, newTitle, obContent.FILE_ID);
            this.#setEditorContent(bxceId, content);
        }
    }

    async #fileDescription() {
        let bxceId = this.#getEditorId(BX.proxy_context);
        let content = this.#getEditorContent(bxceId);
        let obContent = this.#getContentVars(content);
        if ($(this.#descriptionPanels[bxceId]).css('display') === 'none') {
            try {
                let response = await BX.ajax.runComponentAction(
                    this.#component,
                    'loadMeta', {
                        mode: 'class',
                        data: {
                            FILE_ID: obContent.FILE_ID
                        },
                    }
                );
                let meta = JSON.parse(response.data);
                $(this.#descriptionPanels[bxceId]).find('.adm-detail-file-description-content').val(meta.DESCRIPTION);
            } catch (e) {
                console.error(e);
                alert(e.errors[0].message);
            }
        }
        $(this.#descriptionPanels[bxceId]).toggle();
    }

    #createItemBlockToolbar(itemBlock) {
        let actions = BX.create('p', {
            props: {
                className: "adm-detail-file-actions",
            },
            children: [
                BX.create('a', {
                    props: {
                        className: "adm-detail-file-action adm-detail-file-action-reload",

                    },
                    attrs: {
                        href: "#",
                    },
                    events: {
                        click: BX.proxy(this.#fileReload, this),
                    },
                    children: [
                        BX.create({
                            tag: 'i',
                            props: {
                                className: "fa fa-repeat",
                            },
                        }),
                        BX.create({
                            tag: 'span',
                            text: ' ' + BX.message("CONTENT_LOAD"),
                        }),
                    ]
                }),
                BX.create('a', {
                    props: {
                        className: "adm-detail-file-action adm-detail-file-action-save",
                    },
                    events: {
                        click: BX.proxy(this.#fileSave, this),
                    },
                    children: [
                        BX.create({
                            tag: 'i',
                            props: {
                                className: "fa fa-upload",
                            },
                        }),
                        BX.create({
                            tag: 'span',
                            text: ' ' + BX.message("CONTENT_SAVE"),
                        }),
                    ]
                }),
                BX.create('a', {
                    props: {
                        className: "adm-detail-file-action adm-detail-file-action-rename",
                    },
                    events: {
                        click: BX.proxy(this.#fileRename, this),
                    },
                    children: [
                        BX.create({
                            tag: 'i',
                            props: {
                                className: "fa fa-edit",
                            },
                        }),
                        BX.create({
                            tag: 'span',
                            text: ' ' + BX.message("FILE_NAME"),
                        }),
                    ]
                }),
                BX.create('a', {
                    props: {
                        className: "adm-detail-file-action adm-detail-file-action-description",
                    },
                    events: {
                        click: BX.proxy(this.#fileDescription, this),
                    },
                    children: [
                        BX.create({
                            tag: 'i',
                            props: {
                                className: "fa fa-file-text-o",
                            },
                        }),
                        BX.create({
                            tag: 'span',
                            text: ' ' + BX.message("FILE_DESCRIPTION"),
                        }),
                    ]
                }),
                BX.create('a', {
                    props: {
                        className: "adm-detail-file-action adm-detail-file-action-delete",
                    },
                    events: {
                        click: BX.proxy(this.#fileDelete, this),
                    },
                    children: [
                        BX.create({
                            tag: 'i',
                            props: {
                                className: "fa fa-unlink",
                            },
                        }),
                        BX.create({
                            tag: 'span',
                            text: ' ' + BX.message("FILE_DELETE"),
                        }),
                    ]
                }),
            ]
        });
        itemBlock.prepend(actions);

        let descriptionPanel = BX.create('div', {
            props: {
                className: "adm-detail-file-description",
                style: "display: none;",
            },
            children: [
                BX.create('textarea', {
                    props: {
                        className: "adm-detail-file-description-content",
                    },
                }),
                BX.create('p', {
                    props: {
                        className: "adm-detail-file-description-panel",
                    },
                    children: [
                        BX.create('a', {
                            props: {
                                className: "adm-detail-file-description-action adm-detail-file-description-action-save",
                            },
                            events: {
                                click: BX.proxy(this.#descriptionSave, this),
                            },
                            children: [
                                BX.create({
                                    tag: 'i',
                                    props: {
                                        className: "fa fa-check",
                                    },
                                }),
                                BX.create({
                                    tag: 'span',
                                    text: ' ' + BX.message('DESCRIPTION_SAVE'),
                                }),
                            ]
                        }),
                        BX.create('a', {
                            props: {
                                className: "adm-detail-file-description-action adm-detail-file-description-action-cancel",
                            },
                            events: {
                                click: BX.proxy(this.#descriptionCancel, this),
                            },
                            children: [
                                BX.create({
                                    tag: 'i',
                                    props: {
                                        className: "fa fa-ban",
                                    },
                                }),
                                BX.create({
                                    tag: 'span',
                                    text: ' ' + BX.message('DESCRIPTION_CANCEL'),
                                }),
                            ]
                        }),
                    ],
                }),
            ]
        });
        itemBlock.prepend(descriptionPanel);

        let editorId = this.#getEditorId(itemBlock);
        this.#editorPanels[editorId] = actions;
        this.#descriptionPanels[editorId] = descriptionPanel;
    }
}

$(() => {
    phpconsole = new Phpconsole();

    $(document).on('click', '.adm-detail-tab-close', () => {
        setTimeout(() => {
            phpconsole.afterTabUpdate();
        }, 100);
    });

    $(document).on('click', '.adm-detail-tab-plus', () => {
        setTimeout(() => {
            phpconsole.afterTabUpdate();
        }, 100);
    });
});
