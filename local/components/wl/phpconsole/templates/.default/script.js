// noinspection JSAnnotator

async function loadLogViewerIndex(path) {
    try {
        return await BX.ajax.runComponentAction(
            'wlcomponents:logviewer',
            'loadIndex', {
                mode: 'class',
                data: {
                    PATH: path,
                },
            });
    } catch (e) {
        alert('Connection error');
        console.error(e);
    }
}

async function loadLogViewerFile(path, fileId) {
    try {
        return await BX.ajax.runComponentAction(
            'wlcomponents:logviewer',
            'loadLog', {
                mode: 'class',
                data: {
                    PATH: path,
                    FILE_ID: fileId
                },
            });
    } catch (e) {
        alert('Connection error');
        console.error(e);
    }
}

async function logViewerIndex(path) {
    let obIndex = await loadLogViewerIndex(path);
    let indexHtml = obIndex.data.html;
    $('#log_viewer').html(indexHtml);
}

async function logViewerGotoFile(path, fileId) {
    let obLog = await loadLogViewerFile(path, fileId);
    let logHtml = obLog.data.html;
    $('#log_viewer').html(logHtml);
}

function logViewerCheckAll () {
    $('.log_viewer__index_item_checkbox').prop('checked', true);
    return false;
}

function logViewerCheckNone () {
    $('.log_viewer__index_item_checkbox').prop('checked', false);
    return false;
}

async function logViewerDelete (path, arFileIds) {
    try {
        await BX.ajax.runComponentAction(
            'wlcomponents:logviewer',
            'deleteLog', {
                mode: 'class',
                data: {
                    PATH: path,
                    FILE_IDS: arFileIds
                },
            });
    } catch (e) {
        alert('Connection error');
        console.error(e);
    } finally {
        await logViewerIndex(path);
    }
}

function logViewerCheckDelete (path) {
    let arFileIds = [];
    $('.log_viewer__index_item_checkbox:checked').each ((index, listItem) => {
        arFileIds.push($(listItem).attr('data-file_id'));
    });
    if (arFileIds.length)
        logViewerDelete(path, arFileIds);
    return false;
}


var showFilesPanel = function () {
    // console.log(BX.proxy_context);
    $('#tab_files').show();
};

var hideFilesPanel = function () {
    // console.log(BX.proxy_context);
    console.log('clicked');
    $('#tab_files').hide();
};

var fileReload = function () {
    // console.log(BX.proxy_context);
    console.log('reload');
};

var fileSave = function () {
    // console.log(BX.proxy_context);
    console.log('save');
};

var fileDelete = function () {
    // console.log(BX.proxy_context);
    console.log('delete');
};

var getEditorId = function (toolbarElementObject) {
    let res = $(toolbarElementObject).parent().parent().find('.edit-table > tbody > tr > td > script')[0].innerText;
    let bxceIdRegex = /JCCodeEditor\(\{'id':'(bxce-\d+)'/m;
    return res.match(bxceIdRegex)[1];
}

var fileRename = function () {
    let bxceId = getEditorId(BX.proxy_context);
    let content = top.BXCodeEditors[bxceId].GetValue();
    let arContent = content.split("\n");
    let titleRegex = /^\s*\/\/title:\s*(.*)\s*$/;
    let arTitle = arContent[0].match(titleRegex);
    let hasTitle = false;
    let title = '';
    if (arTitle) {
        title = arTitle[1].trim();
        hasTitle = true;
    }
    let newTitle = prompt(BX.message("SET_NAME_PROMPT") + ":", title);
    if (newTitle) {
        title = '//title: ' + newTitle.trim();
        if (hasTitle) {
            arContent[0] = title;
        } else {
            arContent.unshift(title);
        }
        content = arContent.join('\n');
        top.BXCodeEditors[bxceId].SetValue(content);
        top.BXCodeEditors[bxceId].UpdateDisplay(true);
    }
};

var fileDescription = function () {
    console.log('description');
};

var createItemBlockToolbar = function (itemBlock) {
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
                    click: BX.proxy(fileReload, this),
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
                    click: BX.proxy(fileSave, this),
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
                    click: BX.proxy(fileRename, this),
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
                    click: BX.proxy(fileDescription, this),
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
                    click: BX.proxy(fileDelete, this),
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
}


BX.ready(() => {

    $('.adm-info-message-wrap').hide();

    let tab = BX.create('div', {
        props: {
            className: "adm-detail-tab",
        },
        children: [
            BX.create('div', {
                props: {
                    className: "adm-detail-files",
                },
                events: {
                    click: BX.proxy(showFilesPanel, this),
                    // click: BX.proxy({editTab.SelectTab('tab_files'); console.log(editTab);}),
                },
                children: [
                    BX.create({
                        tag: 'i',
                        props: {
                            className: "fa fa-files-o",
                        },
                        text: '',
                    }),
                    /*            BX.create({
                                    tag: 'input',
                                    props: {id: 'reviewName',type:'text',className:'form-control',placeholder:'Ваше имя',name:'reviewName'}
                                }),*/
                ]
            }),
            BX.create('div', {
                props: {
                    className: "adm-detail-files-wrapper",
                    id: "tab_files",
                    style: "display:none;",
                    // style: "display:none; height:" + files_panel_height.toString() + "px",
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
                                text: 'Выберите файл для редактирования:'
                            }),
                            BX.create({
                                tag: 'a',
                                props: {
                                    className: 'files-panel-icon-close ui-ctl-after ui-ctl-icon-clear',
                                },
                                events: {
                                    click: BX.proxy(hideFilesPanel, this),
                                },
                            }),
                        ],
                    }),
                    BX.create({
                        tag: 'div',
                        props: {
                            className: "adm-detail-files-content",
                        },
                    }),
                    /*BX.create({
                        tag: 'div',
                        props: {
                            className: "adm-detail-title",
                        },
                        text: 'Выберите сохраненный файл на сервере:',
                    }),
                    BX.create({
                        tag: 'div',
                        props: {
                            className: 'adm-detail-content-item-block',
                        },
                        children: [
                            BX.create({
                                tag: 'div',
                                props: {
                                    id: 'tab_files_content',
                                    className: 'adm-detail-content-table',
                                }
                            }),
                        ],
                    }),*/
                ],
            }),
        ]
    });
    $('#editTab_tabs').prepend(tab);

    $('.adm-detail-content-wrap .adm-detail-content:not(#tab_plus) .adm-detail-content-item-block').each((e, elm) => {
        createItemBlockToolbar(elm);
    });

});
