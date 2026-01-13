import Swal from 'sweetalert2';
let selectedChatUserIds = [];
let selectedChatContactIds = [];
let selectedChatUsersName = [];
let totalUnreadMessage = 0;

const $newChatUserListModal = $('#newChatUserModal');
const $addUserConfirmBtn = $('.add-user-confirm-btn');
const $selectedUsersBox = $('.nchat-new-selected-users');
const $groupChatName = $('#newGroupChatName');
const $confirmChatBtnError = $('#confirmNewChatBtnError');
const $forwardChatMessageUserModal = $('#forwardChatMessageUserModal');


function initNChat()
{

    $confirmChatBtnError.text(''); // reset show error
    $('.nchat-message-sending-error').text('');

    // ========== Modal Hide Reset Selected User ================
    $(document).on('hide.bs.modal', function () {
        selectedChatUserIds = [];
        selectedChatUsersName = [];
        selectedChatContactIds = [];
        $('#newChatList').empty();
        $('#newChatUserListForAddToGroup').empty();
        $('.nchat-name-form-error').text('');
        $selectedUsersBox.text('');
        $addUserConfirmBtn.prop('disabled', true);
        $groupChatName.hide();
        $('#nchatMessageEditModal').find('form').attr('action', '');
    });


    // ======== Get User List For Start Chatting ===============
    $(document).on('click', '.start-new-chat', function () {
        const url = $(this).data('url');
        $addUserConfirmBtn.prop('disabled', true);
        fetch(url, {headers: {'Accept': 'application/json'}})
            .then(res => res.json())
            .then(users => {
                $('#newChatList').html(users.view);
                $('#confirmNewChatBtnError').text('');
                bootstrap.Modal.getOrCreateInstance(
                    document.getElementById('newChatUserModal')
                ).show();
            });
    });


    // ===== Select User for Chatting =============
    $(document).on('change', '.nchat-new-user-selector', function () {
        const id = Number($(this).val());
        const name = $(this).data('user-name');

        $addUserConfirmBtn.prop('disabled', true);
        $confirmChatBtnError.text(''); // reset show error

        if (this.checked) {
            if (!selectedChatUserIds.includes(id)) {
                selectedChatUserIds.push(id);
                selectedChatUsersName.push({id, name});
            }
        } else {
            selectedChatUserIds = selectedChatUserIds.filter(i => i !== id);
            selectedChatUsersName = selectedChatUsersName.filter(u => u.id !== id);
        }

        if (selectedChatUsersName.length > 0) {
            const names = selectedChatUsersName.map(u => u.name);


            $selectedUsersBox.html(
                '<strong class="me-1 text-nowrap">Chat with: </strong>' +
                names.join(', ')
            );

            // $addUserConfirmBtn.prop('disabled', false);

            if (selectedChatUsersName.length > 1) {
                $groupChatName.show();
            } else {
                $groupChatName.hide();
            }
        } else {
            $selectedUsersBox.text('');
            $groupChatName.hide();
        }

        // selectedChatUserIds
        // selectedChatContactIds

        if ($(this).closest($forwardChatMessageUserModal).length) {
            let concatCount = parseInt(selectedChatUserIds.length) + parseInt(selectedChatContactIds.length);

            if (concatCount > 0) {
                $addUserConfirmBtn.prop('disabled', false);
            }
        } else {
            if (parseInt(selectedChatUserIds.length) > 0) {
                $addUserConfirmBtn.prop('disabled', false);
            } else {
                $addUserConfirmBtn.prop('disabled', true);
            }

        }
    });



    // =========== Confirm Selected User and Start Chat ==============
    $(document).on('click', '#confirmNewChatBtn', async function () {
        $('#confirmNewChatBtnError').text('');

        let url = $(this).data('url');

        try {
            let newChatName = null;
            if (selectedChatUserIds.length > 1) {
                newChatName = $('#newGroupChatName').val();
            }
            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({user_id: selectedChatUserIds, chat_name: newChatName})
            });

            if (!response.ok) {
                if (response.status === 422 || response.status === 400) {
                    const errorData = await response.json();
                    throw new Error(errorData.message);
                }
                if (response.status === 401) {
                    throw new Error('You are not authorized. Please login.');
                }
                if (response.status === 419) {
                    throw new Error('Session expired or csrf mismatch. Please Refresh the page.');
                }
                if (response.status === 404) {
                    throw new Error('Data not found');
                }
                // ❌ Hide server/developer errors
                throw new Error('Something went wrong. Please contact your support.');
            }

            const data = await response.json(); // ✅ wait here

            if (!$('.nchat-contact-list').find('[data-chat-id="' + data.data.id + '"]').length) {
                let contactHtml = $(data.chatContact);
                $('.nchat-contact-item').removeClass('active');
                contactHtml.addClass('active')
                $('.nchat-contact-list').prepend(contactHtml);
            }
            // data.data.id
            if ($('.nchat-popup').length) {
                openPopupChat(data.data.id, data.view);
            } else {
                $('.nchat-body').html(data.view);
            }
            bootstrap.Modal.getOrCreateInstance(
                document.getElementById('newChatUserModal')
            ).hide();

            scrollToBottom();
            // ======== Recall / Establish ===============
            // initNChat();
        } catch (error) {
            $('#confirmNewChatBtnError').html(
                `<i class="ti-alert text-danger"></i> ${error.message}`
            );
            console.error('ERROR:', error);
        }
    });


    // ========= Open A Chat ==============
    $(document).on('click', '.nchat-opener', async function (e) {
        e.preventDefault();
        let self = this;
        let openedChatId = $(this).attr('data-chat-id');
        let countUnreadMessage = $(self).closest('.nchat-contact-item').find('.unread-chat-count').attr('data-unread-count');
        decrementTotalUnreadMessage(countUnreadMessage);
        $(self).closest('.nchat-contact-item').find('.unread-chat-count').attr('data-unread-count', 0).text('');
        // ==== Prevent Same Opened Chat On Popup =========
        if ($(self).closest('.nchat-popup').length) {
            let alreadyOpened = $(self).closest('.nchat-popup').find('#nchatPopupId'+openedChatId);
            if (alreadyOpened.length) {
                alreadyOpened.addClass('chat-item-focus').delay(1000).queue(function () {
                    $(this).removeClass('chat-item-focus').dequeue();
                });
                scrollToBottom();
                return false;
            }
        }
        // ======= Request For Open Chat =========
        showPreloader();
        let url = $(self).data('url');
        try {
            const response = await fetch(url, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            });
            if (!response.ok) {
                if (response.status === 422 || response.status === 400) {
                    const errorData = await response.json();
                    throw new Error(errorData.message);
                }
                if (response.status === 401) {
                    throw new Error('You are not authorized. Please login.');
                }
                if (response.status === 419) {
                    throw new Error('Session expired or csrf mismatch. Please Refresh the page.');
                }
                if (response.status === 404) {
                    const errorData = await response.json();
                    throw new Error(errorData.message);
                }
                // ❌ Hide server/developer errors
                throw new Error('Something went wrong. Please contact your support.');
            }

            const data = await response.json(); // ✅ wait here

            if ($(self).closest('.nchat-popup').length) {

                // ============ remove one item if over 3 ===========
                if ($(self).closest('.nchat-popup').find('.nchat-popup-item').length >= 3) {
                    let selectToRemove = $(self).closest('.nchat-popup').find('.nchat-popup-list').find('.nchat-popup-item').first();
                    let closableSocketChatId = selectToRemove.find('.nchat-history').data('chat-id');
                    let closableSocketChatType = selectToRemove.find('.nchat-history').data('chat-type');
                    closeChatSocket(closableSocketChatId, closableSocketChatType);
                    selectToRemove.remove();
                }


                // ====== Add New =======
                $(self).closest('.nchat-popup').find('.nchat-popup-init').removeClass('open').dequeue();
                openPopupChat(data.chat_id, data.view);
            } else {
                if ($('.nchat-body').find('.nchat-history').length) {
                    let prevChatId = $('.nchat-body').find('.nchat-history').attr('data-chat-id');
                    let prevChatType = $('.nchat-body').find('.nchat-history').attr('data-chat-type');
                    closeChatSocket(prevChatId, prevChatType);
                }
                $('.nchat-body').html(data.view);
                $('.nchat-contact-item').removeClass('active');
                $(self).closest('.nchat-contact-item').addClass('active');
                $(self).closest('.nchat-contact-item').find('.unread-chat-count').html(data.countUnread > 0 ? `<span>${data.countUnread}</span>` : '');
                $(self).closest('.nchat-contact-item').find('.unread-chat-count').attr('data-unread-count', data.countUnread > 0 ? `${data.countUnread}` : '');
            }
            hidePreloader();
            initChatChannel(openedChatId);
            callChatRead(openedChatId)
            scrollToBottom();
            enableHistoryBodyScrollEngine();

        } catch (error) {
            Swal.fire({
                title: 'Error!',
                text: error.message,
                icon: 'error',
                confirmButtonText: 'Close'
            });
            hidePreloader();
        }
    });
    function openPopupChat(chatId, view) {
        let html = `
                    <div class="nchat-popup-item" id="nchatPopupId${chatId}">
                        <div class="nchat-popup-frame">
                            ${view}
                        </div>
                    </div>
                `;
        $('.nchat-popup-list').append(html);
    }

    $(document).on('click', '.nchat-history', function () {
        if ($(this).hasClass('chat-history-unread')) {
            callChatRead($(this).data('chat-id'));
        }
        $(this).removeClass('chat-history-unread');
    });

    function callChatRead(chatId) {
        fetch('/nchat/read/'+chatId, {headers: {'Accept': 'application/json'}})
            .then(res => res.json())
            .then(status => {
                //
            });
    }


    // ========================= Group Info =========================
    $(document).on('click', '.nchat-group-info', async function (e) {
        e.preventDefault();
        let url = $(this).data('url');
        try {
            const response = await fetch(url, {headers: {'Accept': 'application/json'}});
            if (!response.ok) {
                if (response.status === 422 || response.status === 400) {
                    const errorData = await response.json();
                    throw new Error(errorData.message);
                }
                if (response.status === 401) {
                    throw new Error('You are not authorized. Please login.');
                }
                if (response.status === 419) {
                    throw new Error('Session expired or csrf mismatch. Please Refresh the page.');
                }
                if (response.status === 404) {
                    throw new Error('Data not found');
                }
                // ❌ Hide server/developer errors
                throw new Error('Something went wrong. Try again after sometimes.');
            }
            const data = await response.json(); // ✅ wait here
            $('#nchatGroupInfoModal').find('.modal-body').html(data.view);

            bootstrap.Modal.getOrCreateInstance(
                document.getElementById('nchatGroupInfoModal')
            ).show();

        } catch (error) {
            Swal.fire({
                title: 'Error!',
                text: error.message,
                icon: 'error',
                confirmButtonText: 'Close'
            });
        }
    });


    $(document).on('submit', '.nchat-update-chat-info', async function (e) {
        e.preventDefault();
        $('.nchat-name-form-error').text('');
        let form = this;
        let url = $(form).attr('action');
        let formData = new FormData(form);
        try {
            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: formData
            });

            if (!response.ok) {
                const errorData = await response.json();
                throw new Error(errorData.message);
            }
            let responseJson = await response.json();
            const {data} = responseJson;
            let $targetItem = $('.nchat-contact-item[data-chat-id="'+data.id+'"]');
            $targetItem.find('.nchat-contact-name').text(data.chat_name);
            let $targetOpenedItem = $('.nchat-history[data-chat-id="'+data.id+'"]');
            $targetOpenedItem.find('.nchat-contact-name').text(data.chat_name);
            $('.nchat-name-form-error').html(`<i class="ti-alert success"></i> Save successfully`);
            $(form).closest('.nchat-group-details').find('.nchat-group-name').text(data.chat_name);
        } catch (error) {
            $('.nchat-name-form-error').html(`<i class="ti-alert text-danger"></i> Something went wrong. Try after sometimes.`);
        }
    });


    $(document).on('change', '.upload-chat-image', async function (e) {
        e.preventDefault();
        let form = $(this).closest('form');
        let url = $(form).attr('action');
        let formData = new FormData(form[0]);
        try {
            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: formData
            });
            let responseJson = await response.json();
            $('.nchat-contact-item[data-chat-id="'+responseJson.chat_id+'"]').find('.nchat-avatar-group').html(`
                <img src="${responseJson.image}" alt="Avatar" class="nchat-avatar nchat-avatar-md">
            `);
            $('.nchat-history[data-chat-id="'+responseJson.chat_id+'"]').find('.nchat-avatar-group').html(`
                <img src="${responseJson.image}" alt="Avatar" class="nchat-avatar nchat-avatar-md">
            `);
        } catch (error) {
            Swal.fire({
                title: 'Error!',
                text: 'Something went wrong',
                icon: 'error',
                confirmButtonText: 'Close'
            });
        }
    });


    // ======== Get User For Add To Group ===============
    $(document).on('click', '.add-nchat-group-user', function (e) {
        e.preventDefault();

        // ======== Initially Close All Opened Modal =============
        closeAllOpenedModal();

        $addUserConfirmBtn.prop('disabled', true);
        const chatId = $(this).data('chat-id');
        const url = `${$(this).data('url')}?filter_by_chat_id=${chatId}`;
        fetch(url, {headers: {'Accept': 'application/json'}})
            .then(res => res.json())
            .then(users => {
                $('#newChatUserListForAddToGroup').html(users.view);
                $('#confirmAddUserToGroup').data('chat-id', chatId);
                $('#confirmAddUserToGroupError').text('');
                bootstrap.Modal.getOrCreateInstance(
                    document.getElementById('newChatUserAddToGroupModal')
                ).show();
            });
    });

    $(document).on('click', '#confirmAddUserToGroup', async function () {
        $('#confirmAddUserToGroupError').text('');

        let url = $(this).data('url');
        let chat_id = $(this).data('chat-id');

        try {
            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({user_id: selectedChatUserIds, chat_id: chat_id})
            });

            if (!response.ok) {
                if (response.status === 422 || response.status === 400) {
                    const errorData = await response.json();
                    throw new Error(errorData.message);
                }
                if (response.status === 401) {
                    throw new Error('You are not authorized. Please login.');
                }
                if (response.status === 419) {
                    throw new Error('Session expired or csrf mismatch. Please Refresh the page.');
                }
                if (response.status === 404) {
                    throw new Error('Data not found');
                }
                // ❌ Hide server/developer errors
                throw new Error('Something went wrong. Please contact your support.');
            }

            const data = await response.json(); // ✅ wait here

            let targetChatContact = $('.nchat-contact-item[data-chat-id="'+chat_id+'"]');
            targetChatContact.find('.nchat-group-user-count').text(data.totalUsers);

            let $targetHistory = $('.nchat-history[data-chat-id="'+chat_id+'"]');
            $targetHistory.find('.nchat-group-user-count').text(data.totalUsers);

            $targetHistory.find('.nchat-history-body').append(`<div class="py-4 text-center">You added ${data.usersNameList} to the group</div>`);
            // scrollToBottom();
            bootstrap.Modal.getOrCreateInstance(
                document.getElementById('newChatUserAddToGroupModal')
            ).hide();

        } catch (error) {
            $('#confirmAddUserToGroupError').html(
                `<i class="ti-alert text-danger"></i> ${error.message}`
            );
            console.error('ERROR:', error);
        }
    });


// ============== Attach File ====================
    $(document).on('change', '.nchat-message-file-input', function () {

        const $form = $(this).closest('form');
        const $container = $form.find('.nchat-input-attachment-appear');

        Array.from(this.files).forEach(file => {
            const fileExt = file.name.split('.').pop().toLowerCase();
            const dt = new DataTransfer();
            dt.items.add(file);

            const $hiddenInput = $('<input type="file" name="chat_message_files[]" hidden>');
            $hiddenInput[0].files = dt.files;

            const fileSize = formatFileSize(file.size);


            // ============ Preview Prepare ================
            const $preview = $('<div class="nchat-file-preview"></div>');
            if (file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    $preview.html(`<img src="${e.target.result}" alt="${file.name}">`);
                };
                reader.readAsDataURL(file);
            } else {
                // Show icon based on file type
                const iconClass = getFileIcon(fileExt);
                $preview.html(`<i class="bi ${iconClass.icon} file-icon ${iconClass.class}"></i>`);
            }

            // ========== Appear To Content =============
            const $item = $(`
            <div class="nchat-attached-input">
                <div class="preview-holder ratio ratio-4x3"></div>
                <div class="py-1 text-ellipsis" title="${file.name}">${file.name}</div>
                <div>
                    <span class="file-size"></span>
                </div>
                <button type="button" class="remove-file">✕</button>
            </div>
        `);
            $item.find('.preview-holder').append($preview);
            $item.find('.file-size').append('Size: ' + fileSize);

            $item.append($hiddenInput);
            $container.append($item);
        });

        // allow selecting same file again
        this.value = '';
    });

    $(document).on('click', '.remove-file', function () {
        $(this).closest('.nchat-attached-input').remove();
    });

    function getFileIcon(ext) {
        const icons = {
            'pdf': {icon: 'bi-file-pdf-fill', class: 'pdf'},
            'doc': {icon: 'bi-file-word-fill', class: 'doc'},
            'docx': {icon: 'bi-file-word-fill', class: 'doc'},
            'xls': {icon: 'bi-file-excel-fill', class: 'xls'},
            'xlsx': {icon: 'bi-file-excel-fill', class: 'xls'},
            'ppt': {icon: 'bi-file-ppt-fill', class: 'ppt'},
            'pptx': {icon: 'bi-file-ppt-fill', class: 'ppt'},
            'txt': {icon: 'bi-file-text-fill', class: 'txt'},
            'csv': {icon: 'bi-file-spreadsheet-fill', class: 'xls'},
            'zip': {icon: 'bi-file-zip-fill', class: 'zip'},
            'rar': {icon: 'bi-file-zip-fill', class: 'zip'},
            '7z': {icon: 'bi-file-zip-fill', class: 'zip'}
        };

        return icons[ext] || {icon: 'bi-file-earmark-fill', class: 'default'};
    }

    function formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
    }
}

initNChat();


// ============= Send New Message ==================
$(document).on('submit', '.nchat-message-form', function (e) {
    e.preventDefault();
    let form = this;
    let $area = $(form).closest('.nchat-history');
    let url = $(form).attr('action');
    let formData = new FormData(form);

    $('.nchat-message-sending-error').text('');

    const xhr = new XMLHttpRequest();
    xhr.open('POST', url, true);
    xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
    xhr.setRequestHeader('Accept', 'application/json');
    const socketId = Echo.socketId?.();
    if (socketId) {
        xhr.setRequestHeader('X-Socket-Id', socketId);
    }

    xhr.upload.onprogress = function (e) {
        if (e.lengthComputable) {
            const percent = Math.round((e.loaded / e.total) * 100);
            $area.find('.nchat-upload-progress').removeClass('d-none');
            $area.find('.nchat-upload-progress .progress-bar')
                .css('width', percent + '%')
                .text(percent + '%');
        }
    };
    xhr.onload = function () {
        if (xhr.status === 200) {
            const data = JSON.parse(xhr.responseText);
            form.reset();
            resetTextarea();
            $(form).find('.nchat-input-attachment-appear').text('');
            $(form).closest('.nchat-history').find('.nchat-history-body').append(data.view);
            $(form).find('.replayable-alert-content').remove();
            resetProgress();
            window.refreshChatListThrottled();
            // scrollToBottom();
            return;
        }
        let message = 'Something went wrong. Please contact your support.';
        if (xhr.status === 400 || xhr.status === 422) {
            message = JSON.parse(xhr.responseText).message;
        }
        if (xhr.status === 401) message = 'You are not authorized. Please login.';
        if (xhr.status === 419) message = 'Session expired or csrf mismatch. Please Refresh the page.';
        if (xhr.status === 404) message = 'Chat not found';
        if (xhr.status === 413) message = 'Content Too Large';
        $area.find('.nchat-message-sending-error').html(`<i class="ti-alert text-danger"></i> ${message}`);
        resetProgress();
    };

    xhr.onerror = function () {
        $area.find('.nchat-message-sending-error').html(`<i class="ti-alert text-danger"></i> Something went wrong. Please contact your support.`);
        resetProgress();
    };
    xhr.send(formData);
});

$(document).on('click', '.edit-message', async function (e) {
    e.preventDefault();
    let self = this;
    let url = $(self).data('url');

    try {
        let response = await fetch(url, {headers: {'Accept': 'application/json'}});
        if (!response.ok) {
            const errorData = await response.json();
            throw new Error(errorData.message);
        }
        let data = await response.json();
        $('body').find('#nchatMessageEditModal').remove();
        let html = $(data.viewContent);
        $('body').append(html);
        let textarea = html.find('.nchat-message-input');
        bootstrap.Modal.getOrCreateInstance(
            document.getElementById('nchatMessageEditModal')
        ).show();

        $(document).on('shown.bs.modal', function () {
            autoResizeTextarea(textarea[0]);
        });

    } catch(error) {
        Swal.fire({
            title: 'Error!',
            text: error.message,
            icon: 'error',
            confirmButtonText: 'Close'
        });
    }
});

$(document).on('submit', '.edit-message-form', async function (e) {
    e.preventDefault();
    let form = this;
    let action = $(form).attr('action');
    let formData = new FormData(form);
    $('.edit-message-error').text('');
    try {
        const response = await fetch(action, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: formData
        });

        if (!response.ok) {
            const errorData = await response.json();
            throw new Error(errorData.message);
        }

        let responseData = await response.json();
        let textWithBreaks = responseData.message.replace(/\n/g, '<br>');

        $('.nchat-message[data-message-id="'+responseData.message_id+'"]').find('.nchat-message-text').html(textWithBreaks);
        let text = responseData.message.slice(0, 60);
        let ellipsis = responseData.message.length  > 60 ? '...': '';
        $('.pined-message[data-message-id="'+responseData.message_id+'"]').text(text + ellipsis);
        $('.edit-message-error').text('');
        bootstrap.Modal.getOrCreateInstance(
            document.getElementById('nchatMessageEditModal')
        ).hide();

    } catch(error) {
        $('.edit-message-error').text(error);
    }
});


function resetProgress() {
    const $wrap = $('.nchat-upload-progress');
    const $bar = $wrap.find('.progress-bar');
    $bar.css('width', '0%').text('');
    $wrap.addClass('d-none');
}

// function scrollToBottom() {
//     $('.nchat-history-body').each(function () {
//         const $chatBody = $(this);
//         const scroll = () => {
//             $chatBody.scrollTop($chatBody[0].scrollHeight);
//         };
//         // Initial scroll
//         scroll();
//         // Resize observer for content changes
//         const resizeObserver = new ResizeObserver(scroll);
//         resizeObserver.observe($chatBody[0]);
//         // Mutation observer for DOM changes (new messages)
//         const mutationObserver = new MutationObserver((mutations) => {
//             scroll();
//             // Check for newly added images
//             mutations.forEach((mutation) => {
//                 mutation.addedNodes.forEach((node) => {
//                     if (node.nodeType === 1) { // Element node
//                         // Find all images in the added content
//                         const $images = $(node).find('img').addBack('img');
//                         $images.each(function() {
//                             const img = this;
//                             // If image is already loaded
//                             if (img.complete) {
//                                 scroll();
//                             } else {
//                                 // Wait for image to load
//                                 $(img).on('load', scroll);
//                             }
//                         });
//                     }
//                 });
//             });
//         });
//         mutationObserver.observe($chatBody[0], {
//             childList: true,
//             subtree: true
//         });
//     });
// }
function scrollToBottom() {
    $('.nchat-history-body').each(function () {
        const $chatBody = $(this);

        const scroll = () => {
            $chatBody.scrollTop($chatBody[0].scrollHeight);
        };

        // Initial scroll
        scroll();

        // =========== Observe Scroll When Resize ==================
        // Keep scroll correct when layout changes (images, fonts, emoji, etc)
        // const resizeObserver = new ResizeObserver(scroll);
        // resizeObserver.observe($chatBody[0]);

        // Observe only new chat messages
        const mutationObserver = new MutationObserver((mutations) => {
            let shouldScroll = false;

            mutations.forEach(mutation => {
                mutation.addedNodes.forEach(node => {
                    if (node.nodeType === 1) {
                        // Check if a real message was added
                        if (
                            node.classList.contains('nchat-message') ||
                            node.querySelector?.('.nchat-message')
                        ) {
                            shouldScroll = true;

                            // Handle images inside new message
                            const images = node.querySelectorAll('img');
                            images.forEach(img => {
                                if (!img.complete) {
                                    img.addEventListener('load', scroll, { once: true });
                                }
                            });
                        }
                    }
                });
            });

            if (shouldScroll) {
                scroll();
            }
        });

        mutationObserver.observe($chatBody[0], {
            childList: true,
            subtree: true
        });
    });
}

scrollToBottom();

function enableHistoryBodyScrollEngine() {
    const chatHistoryBodies = document.querySelectorAll('.nchat-history-body');
    chatHistoryBodies.forEach(scrollableItem => {
        let startScrollTop = null;
        let isWheelActive = false;
        scrollableItem.addEventListener('wheel', () => {
            // capture position when wheel starts
            if (!isWheelActive) {
                startScrollTop = scrollableItem.scrollTop;
                isWheelActive = true;
            }
            const diff = Math.abs(scrollableItem.scrollTop - startScrollTop);
            if (diff < 50) return;
            // reset after trigger
            isWheelActive = false;
            startScrollTop = null;

            const activeToggles = scrollableItem.querySelectorAll(
                '[data-bs-toggle="dropdown"].show'
            );

            activeToggles.forEach(toggleEl => {
                const instance = bootstrap.Dropdown.getInstance(toggleEl);
                if (instance) instance.hide();
            });
        });

        // reset when wheel ends (important!)
        scrollableItem.addEventListener('mouseleave', () => {
            isWheelActive = false;
            startScrollTop = null;
        });

        // ⌨️ Keyboard arrow scroll
        scrollableItem.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowUp' || e.key === 'ArrowDown') {
                const activeToggles = scrollableItem.querySelectorAll(
                    '[data-bs-toggle="dropdown"].show'
                );

                activeToggles.forEach(toggleEl => {
                    const instance = bootstrap.Dropdown.getInstance(toggleEl);
                    if (instance) instance.hide();
                });
            }
        });
    });
}
enableHistoryBodyScrollEngine();

// ============== Send Reaction On Message ==================
$(document).on('click', '.message-reaction-btn', async function (e) {
    e.stopPropagation();
    const reaction = $(this).data('reaction');
    const messageId = $(this).data('message-id');
    const socketId = Echo.socketId?.();
    let response = await fetch(`/nchat/toggle-message-reaction/${messageId}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            'X-Socket-Id' : socketId
        },
        body: JSON.stringify({ reaction }),
    });
    if (!response.ok) {
        throw new Error('Something went wrong. Try again after sometimes.');
    }
    const data = await response.json();
    const userId = data.user_id;
    let target = $('.nchat-message[data-message-id="'+messageId+'"]').find('.nchat-message-reactions');
    let $existItem = target.find('.message-reacted[data-user-id="'+userId+'"]');
    let $reaction = data.reaction;
    if (typeof $reaction != "undefined" && $reaction != null && $reaction != '') {
        if ($existItem.length) {
            $existItem.text($reaction.reaction);
        } else {
            target.append(`<span class="message-reacted" data-user-id="${userId}">${$reaction.reaction}</span>`);
        }
    } else {
        $existItem.remove();
    }
});

$(document).on('click', '.toggle-message-pin', async function (e) {
    e.preventDefault();
    let self = this;
    let messageId = $(this).data('message-id');
    let url = $(this).data('url');
    const response = await fetch(url, {headers: {'Accept': 'application/json'}});
    if (!response.ok) {
        const errorData = await response.json();
        throw new Error(errorData.message);
    }
    const data = await response.json();
    let targetTo = $(self).closest('.nchat-history').find('.pined-messages-group');
    let targetToList = targetTo.find('.pined-message-list');
    let targetItems = targetToList.find('.pined-message');
    let counter = targetTo.find('.pined-message-counter');
    let count = targetItems.length;
    count = parseInt(count);
    if (data.pined) {
        count = count +  1;
        counter.attr('data-count', count).text(count);
        targetItems.removeClass('active');
        let appendablePinedMessage = $(data.viewContent);
        appendablePinedMessage = appendablePinedMessage.addClass('active');
        targetToList.append(appendablePinedMessage);
        targetTo.removeClass('collapsed');
        $('.toggle-message-pin[data-message-id="'+data.pined_message_id+'"]').addClass('pined').text('Unpin message');
    } else {
        count = count -  1;
        counter.attr('data-count', count).text(count);
        let removablePinedMessage = targetTo.find('.pined-message[data-message-id="'+data.pined_message_id+'"]');
        let hasActive = removablePinedMessage.hasClass('active');
        removablePinedMessage.remove();
        if (hasActive) {
            targetToList.find('.pined-message').last().addClass('active');
        }
        if (count <= 0) {
            targetTo.addClass('collapsed');
        }
        $('.toggle-message-pin[data-message-id="'+data.pined_message_id+'"]').removeClass('pined').text('Pin message');
    }
    let updatedItems = targetToList.find('.pined-message');
    if (updatedItems.length > 5) {
        let items = targetItems.slice(0, updatedItems.length - 5);
        $(items).each(function () {
            let removableId = $(this).data('message-id');
            $(self).closest('.nchat-history').find('.nchat-message[data-message-id="'+removableId+'"]').find('.toggle-message-pin').removeClass('pined').text('Pin message');
        });
        targetItems.slice(0, updatedItems.length - 5).remove();
    }
    counter.attr('data-count', targetToList.find('.pined-message').length).text(targetToList.find('.pined-message').length);
});
$(document).on('click', '.pined-message', function (e) {
    e.preventDefault();
    let messageId = $(this).data('message-id');
    let targetTo = $(this).closest('.pined-message-list');
    let targetItems = targetTo.find('.pined-message');
    let index = $(this).index();
    targetItems.removeClass('active');
    let activeTo;
    if (index < targetItems.length - 1)
    {
        activeTo = $(targetItems[index + 1]);
    } else {
        activeTo = $(targetItems[0]);
    }
    $(activeTo).addClass('active');
    let targetParent = $(this).closest('.nchat-history').find('.nchat-history-body');
    let scrollTo = targetParent.find('.nchat-message[data-message-id="'+messageId+'"]');
    // Calculate relative position
    let containerTop = targetParent.offset().top;
    let elementTop = scrollTo.offset().top;
    let currentScroll = targetParent.scrollTop();
    let targetScroll = currentScroll + (elementTop - containerTop);
    targetParent.animate({
        scrollTop: targetScroll - 50
    }, 200);
    scrollTo.addClass('focus-message').delay(1000).queue(function () {
        $(this).removeClass('focus-message').dequeue();
    });
});




// =========== NChat Textarea Behavior ==================
// ================== Chat Textarea Behavior ==================
const $chatTextarea = $('.nchat-message-input');
const $chatForm = $('.nchat-message-form');
// Auto height textarea
function autoResizeTextarea(el) {
    el.style.height = 'auto';
    el.style.height = el.scrollHeight + 'px';
}

// Resize on input
$(document).on('input', '.nchat-message-input', function () {
    autoResizeTextarea(this);
});

// Enter / Shift+Enter handling
$(document).on('keydown', '.nchat-message-input', function (e) {
    if (e.key === 'Enter' && !e.shiftKey) {
        e.preventDefault();
        const message = $(this).val().trim();
        if (message === '') return; // prevent empty send
        $(this).closest('form').trigger('submit');
    }
});

// Reset textarea after submit success
function resetTextarea() {
    const textarea = document.querySelector('.nchat-message-input');
    if (!textarea) return;

    textarea.value = '';
    textarea.style.height = 'auto';
}



// ============== Chat Image Gallery =================
let galleryImages = [];
let currentIndex = 0;

// Click image
$(document).on('click', '.nchat-message-image', function () {

    galleryImages = $('.nchat-message-image').map(function () {
        return $(this).attr('src');
    }).get();

    currentIndex = galleryImages.indexOf($(this).attr('src'));

    openGallery();
});

function openGallery() {
    $('#nchatImageGallery').removeClass('d-none');
    updateGalleryImage();
}

function closeGallery() {
    $('#nchatImageGallery').addClass('d-none');
}

function updateGalleryImage() {
    const total = galleryImages.length;

    $('.nchat-gallery-image').attr('src', galleryImages[currentIndex]);

    // Hide / Show Prev button
    if (currentIndex === 0) {
        $('.nchat-gallery-prev').addClass('d-none');
    } else {
        $('.nchat-gallery-prev').removeClass('d-none');
    }

    // Hide / Show Next button
    if (currentIndex === total - 1) {
        $('.nchat-gallery-next').addClass('d-none');
    } else {
        $('.nchat-gallery-next').removeClass('d-none');
    }
}

// Next
$('.nchat-gallery-next').on('click', function () {
    if (currentIndex < galleryImages.length - 1) {
        currentIndex++;
        updateGalleryImage();
    }
});

// Previous
$('.nchat-gallery-prev').on('click', function () {
    if (currentIndex > 0) {
        currentIndex--;
        updateGalleryImage();
    }
});

// Close
$('.nchat-gallery-close').on('click', closeGallery);
// Keyboard support
$(document).on('keydown', function (e) {
    if ($('#nchatImageGallery').hasClass('d-none')) return;
    if (e.key === 'ArrowRight' && currentIndex < galleryImages.length - 1) {
        $('.nchat-gallery-next').click();
    }
    if (e.key === 'ArrowLeft' && currentIndex > 0) {
        $('.nchat-gallery-prev').click();
    }
    if (e.key === 'Escape') closeGallery();
});




// ========= New Chat Activated Notify to Other user activated chat contact ==================
window.Echo.private('new-chat-activated.' + authUserId)
    .listen('.new.chat.activated', e => {
        // If current chat is open, ignore
        // if (e.chat_id === activeChatId) return;
        let target = $('.nchat-contact-list');
        if (target.find('.nchat-contact-item[data-chat-id="'+e.chat_id+'"]').length) {
            window.refreshChatListThrottled();
            return;
        }
        fetch(`/nchat/contact/${e.chat_id}`, {
            headers: {
                'Accept': 'application/json'
            }
        }).then(res => res.json()) // ✅ parse JSON here
            .then(data => {
                let html = $(data.viewContent);
                html.find('.unread-chat-count').html('<span>1</span>');
                target.prepend(html);
                localStorage.removeItem('chat_list_last_refresh');
                window.refreshChatListThrottled();
            });
    });
// ============= Opened Chat Init Channel ==============
function initChatChannel(chatId = null) {
    if (chatId) {
        let targetChat = $('.nchat-history[data-chat-id="' + chatId + '"]');
        let chatType = targetChat.data('chat-type');


        // ============== Private =================
        if (chatType === 'private') {
            window.Echo.private('private-chat.' + chatId)
                .listen('.nchat.sent', (e) => {
                    const $view = $(e.viewContent);
                    $view.removeClass('outgoing');
                    $view.find('.edit-message').remove();
                    $view.find('.delete-message').remove();
                    $view.find('.nchat-message-read-status').remove();
                    targetChat.find('.nchat-history-body').append($view);
                    // scrollToBottom();
                    focusOpenedChatHistory(chatId);
                    window.refreshChatListThrottled();
                });
        }

        // ============= reacted ================
        window.Echo.private('nchat-reaction.' + chatId)
            .listen('.nchat.reacted', e => {
                setReactionToMessage(e.chat_id, e.message_id, e.reaction, e.reacted_by, e.reacted_user_name);
                window.refreshChatListThrottled();
            });

        // ========== Presence ==============
        if (chatType === 'presence') {
            window.Echo.join(`presence-chat.${chatId}`)
                // 🔵 When self successfully join
                .here(users => {
                    // console.log('Online users:', users);
                })

                // 🟢 When SOMEONE joins
                // .joining(user => {
                //     showAlert(`${user.name} joined the chat`);
                // })

                // 🔴 When SOMEONE leaves
                // .leaving(user => {
                //     showAlert(`${user.name} left the chat`);
                // })
                .listen('.nchat.sent', e => {
                    const $message = $(e.viewContent);
                    $message.removeClass('outgoing');
                    $message.find('.edit-message').remove();
                    $message.find('.delete-message').remove();
                    $message.find('.nchat-message-read-status').remove();
                    targetChat.find('.nchat-history-body').append($message);
                    focusOpenedChatHistory(chatId);
                    // scrollToBottom();
                    window.refreshChatListThrottled();
                });

            function showAlert(text) {
                const alert = $(`
                    <div class="alert alert-success chat-alert">
                        ${text}
                    </div>
                `);

                $('.nchat-history-footer').append(alert);
                setTimeout(() => {
                    alert.fadeOut(300, () => alert.remove());
                }, 3000);
            }
        }
    } else {
        console.log('No chat id found');
    }
}

// ======= Notification for chat globally activated =========
window.Echo.private('chat-notification-user.' + authUserId)
    .listen('.nchat.notification', e => {
        let notificationType = e.notification_type;
        if (notificationType == 'updateMessage') {
            $('.nchat-message[data-message-id="'+e.message_id+'"]').find('.nchat-message-text').text(e.message);
        } else if (notificationType == 'deleteMessage') {
            $('.nchat-message[data-message-id="'+e.message_id+'"]').remove();
        } else if(notificationType == 'readMessage') {
            let chatHistory = document.querySelectorAll('.nchat-history[data-chat-id="'+e.chat_id+'"]');
            $(chatHistory).find('.nchat-history-body').find('.nchat-message').addClass('message-read');
        } else {
            setChatContactUnreadCount(e.chat_id);
            if ($('.nchat-history[data-chat-id="'+e.chat_id+'"]').length == 0) {
                incrementTotalUnreadMessage(1);
            }
            window.refreshChatListThrottled();
        }
    });
// =============== Reset / Stop A Close Chat Socket ====================
function closeChatSocket(chatId, chatType) {
    // 1️⃣ Leave channel
    if (chatId && chatType) {
        if (chatType === 'private') {
            window.Echo.leave(`private-chat.${chatId}`);
        }
        if (chatType === 'presence') {
            window.Echo.leave(`presence-chat.${chatId}`);
        }
    }
    if (chatId) {
        window.Echo.leave('nchat-reaction.' + chatId);
    }
    // setTimeout(() => {
    //     console.log(window.Echo.connector.channels);
    // }, 0);
}


// ===============
function setReactionToMessage(chat_id, message_id, reaction, reacted_by, reacted_user_name) {
    let parent = $('.nchat-message[data-message-id="'+message_id+'"]').find('.nchat-message-reactions');
    let targetChild = parent.find('.message-reacted[data-user-id="'+reacted_by+'"]');
    if (targetChild.length) {
        targetChild.html(reaction);
    } else {
        parent.append(`<span class="message-reacted" data-user-id="${reacted_by}" title="${reacted_user_name}">${reaction}</span>`);
    }
}

function setChatContactUnreadCount(chatId) {
    let $targetUnreadCounter = $('.nchat-contact-item[data-chat-id="'+chatId+'"]').find('.unread-chat-count');
    let openedItem = $('.nchat-history[data-chat-id="'+chatId+'"]');
    if (openedItem.length) {
        $targetUnreadCounter.attr('data-unread-count', 0);
        $targetUnreadCounter.text('');
        focusOpenedChatHistory(chatId);
    } else {
        let $current = parseInt($targetUnreadCounter.attr('data-unread-count'));
        $current = Number.isFinite($current) ? $current : 0;
        let $total = parseInt($current) + 1;
        $targetUnreadCounter.attr('data-unread-count', $total);
        $targetUnreadCounter.html(`<span>${$total}</span>`);
    }

    let totalCount = 0;
    $('.total-unread-count').html('<span>'+totalCount+'</span>');
}
function focusOpenedChatHistory(chatId) {
    let openedItem = $('.nchat-history[data-chat-id="'+chatId+'"]');
    openedItem.addClass('chat-history-unread');
}


// ============== NChat =================
$(document).on('click', '.reply-message', function (e) {
   e.preventDefault();
    let messageId = $(this).data('message-id');
    let replayableText = $(this).closest('.nchat-message').find('.nchat-message-text').text();
    replayableText = replayableText.trim();
    if (typeof replayableText == 'undefined' || replayableText == '' || replayableText == null) {
        let attachmentFile = $(this).closest('.nchat-message').find('[data-attachment-name]');
        let namesConcat = '';
        attachmentFile.each(function () {
            namesConcat += $(this).data('attachment-name') + ', ';
        });

        replayableText = namesConcat;

    }

   let html =`
    <div class="alert alert-secondary alert-dismissible fade show replayable-alert-content" role="alert">
    <input type="hidden" name="reply_to_message_id" value="${messageId}">
      ${replayableText}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
   `;
   let targetToPaste = $(this).closest('.nchat-history').find('.nchat-message-form-group');
   targetToPaste.find('.replayable-alert-content').remove();
   targetToPaste.prepend(html);
});

$(document).on('click', '.reply-to-message-content-text', function (e) {
    e.preventDefault();
    let targetId = $(this).data('reply-to-message-id');
    let scrollTo = $('.nchat-message[data-message-id="'+targetId+'"]');
    let targetParent = $(this).closest('.nchat-history-body');
    // Calculate relative position
    let containerTop = targetParent.offset().top;
    let elementTop = scrollTo.offset().top;
    let currentScroll = targetParent.scrollTop();
    let targetScroll = currentScroll + (elementTop - containerTop);
    targetParent.animate({
        scrollTop: targetScroll - 50
    }, 200);

    scrollTo.addClass('focus-message').delay(1000).queue(function () {
       $(this).removeClass('focus-message').dequeue();
    });
});

$(document).on('click', '.replied-attachment-item', function (e) {
    e.preventDefault();
    let targetId = $(this).data('reply-to-attachment-id');
    let scrollTo = $('.nchat-attachment-item[data-attachment-id="'+targetId+'"]');
    let targetParent = $(this).closest('.nchat-history-body');
    // Calculate relative position
    let containerTop = targetParent.offset().top;
    let elementTop = scrollTo.offset().top;
    let currentScroll = targetParent.scrollTop();
    let targetScroll = currentScroll + (elementTop - containerTop);
    targetParent.animate({
        scrollTop: targetScroll - 50
    }, 200);
    scrollTo.closest('.nchat-message').addClass('focus-message').delay(1000).queue(function () {
        $(this).removeClass('focus-message').dequeue();
    });
});

// ============== Filter Chat, User, Group =================
$(document).on('input', '.nchat-user-filter', function () {
    const targetItems = $(this).data('target');
    const contentSelector = $(this).data('filterable-content');
    const value = $(this).val().toLowerCase().trim();

    $(targetItems).find(contentSelector).each(function () {
        const text = $(this).text().toLowerCase();
        // split text into words
        const words = text.split(/\s+/);
        // match if ANY word contains value
        const match = words.some(word => word.includes(value));
        $(this).toggle(match);
    });
});
$(document).on('input blur paste', '.nchat-user-filter', function () {
    let self = $(this);
    const value = self.val().toLowerCase().trim();
    self.closest('.chat-user-filter-group').find('.nchat-user-item').each(function () {
        if (value === '') {
            $(this).show();
            return;
        }
        const text = $(this).find('.nchat-user-info').text().toLowerCase();
        // split text into words
        const words = text.split(/\s+/);
        // match if ANY word contains value
        const match = words.some(word => word.includes(value));
        $(this).toggle(match);
    });
});

// ============= Chat Message Filter ================
$(document).on('input blur paste', '.nchat-filter', function () {
    const $input = $(this);
    const value = $input.val().toLowerCase().trim();

    $input.closest('.nchat-history').find('.nchat-message').each(function () {

        if (value === '') {
            $(this).show();
            return;
        }

        const text = $(this)
            .find('.nchat-message-content')
            .text()
            .toLowerCase();

        // ✅ FULL PHRASE MATCH
        const match = text.includes(value);

        $(this).toggle(match);
    });
});
$(document).on('click', '.reset-filter', function (e) {
    e.preventDefault(); // prevent form reset side-effects
    const $dropdown = $(this).closest('.dropdown');
    const $input = $dropdown.find('.nchat-filter');
    // reset input + re-filter
    $input.val('').trigger('input');
    // 🔥 close Bootstrap dropdown properly
    const toggleEl = $dropdown.find('[data-bs-toggle="dropdown"]')[0];
    if (toggleEl) {
        bootstrap.Dropdown.getOrCreateInstance(toggleEl).hide();
    }
});


// ============== Close All Opened Modal =============
function closeAllOpenedModal() {
    let allModals = document.querySelectorAll('.modal');
    allModals.forEach(function (item) {
        bootstrap.Modal.getOrCreateInstance(item).hide();
    });
}

// =========== Preloader =============
function showPreloader(target = null) {
    let selector = target ? $(target) : $('.preloader');
    selector.addClass('show');
}
function hidePreloader(target = null) {
    let selector = target ? $(target) : $('.preloader');
    selector.removeClass('show');
}


// ============== Popup =======================
async function initNchatPopup() {
    let url = window.chatJsonListUrl;
    try {
        const response = await fetch(url, {
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
            }
        });
        if (!response.ok) {
            throw new Error(response.message);
        }
        const data = await response.json(); // wait here
        $('.nchat-popup-init').html(data.viewContent);

        incrementTotalUnreadMessage(data.totalUnreadChatCount);


    } catch (error) {
        console.error('ERROR Retrieve Chat: ', error);
    }
}
initNchatPopup();

function incrementTotalUnreadMessage(value = 0) {
    value = parseInt(value);
    if (Number.isInteger(value)) {
        totalUnreadMessage = totalUnreadMessage + value;
        setUnreadMessageValueToCounter(totalUnreadMessage);
    }
}

function decrementTotalUnreadMessage(value = 0) {
    value = parseInt(value);
    if (Number.isInteger(value)) {
        totalUnreadMessage = totalUnreadMessage - value;
        setUnreadMessageValueToCounter(totalUnreadMessage);
    }
}

function setUnreadMessageValueToCounter(value) {
    $('.total-unread-message').html('<span>'+ value+'</span>');
    if (value === 0) {
        $('.total-unread-message').html('');
    }
}


$(document).on('click', '.nchat-popup-toggler', function (e) {
    e.preventDefault();
    $('.nchat-popup-init').stop().toggleClass('open');
});

$(document).on('click', '.nchat-chat-closer', function (e) {
    e.preventDefault();
    let chatId = $(this).data('chat-id');
    let chatType = $(this).data('chat-type');

    // =========== Close / Leave Socket ===========
    closeChatSocket(chatId, chatType);

    $(this).closest('.nchat-body').html(`
        <div class="nchat-history">
            <div class="h-100 d-flex flex-column justify-content-center align-items-center">
                <div class="text-center">
                    <h3>Welcome to Norban Chat</h3>
                    <p>Select a message or start <a href="javascript:void(0)" data-url="{{route('nchat.users')}}" class="start-new-chat" data-bs-toggle="tooltip" title="New chat">new chat</a></p>
                </div>
            </div>
        </div>
    `);
    $(this).closest('.nchat-popup-item').remove();
});


// ============= Right Click Context Menu ==================


$(document).on('contextmenu', '.nchat-attachment-file', function (e) {
    e.preventDefault();
    let self  = this;
    let attachmentId = $(self).data('attachment-id');
    let target = $(this).closest('.nchat-history');
    $('.nchat-popup-dropdown-menu').remove();
    let html = `
        <div class="nchat-popup-dropdown-menu show">
            <div class="nchat-popup-menu-content">
                 <a href="#" data-attachment-id="${attachmentId}" class="nchat-popup-menu-item select-attachment">Select</a>
            </div>
        </div>
    `
    $(target).append(html);
});
$(document).on('click', '.select-attachment', function (e) {
    e.preventDefault();
    let self  = this;
    let targetChatHistory = $(self).closest('.nchat-history');
    let target = $('.attachment-selector-input[data-attachment-id="'+$(self).data('attachment-id')+'"]');
    target.prop('checked', true);
    targetChatHistory.find('.attachment-selector-input').addClass('show');
    countSelectedAttachment(targetChatHistory);
});

$(document).on('click', function (e) {
   $('.nchat-popup-dropdown-menu').removeClass('show');
});

function countSelectedAttachment(targetParents) {
    const $parent = $(targetParents);
    const $checked = $parent.find('.attachment-selector-input:checked');
    // remove old area
    $parent.find('.area-of-selected-attachment-for-reply').remove();
    const count = $checked.length;
    if (count === 0) {
        $parent.find('.attachment-selector-input').prop('checked', false).removeClass('show');
    }
    if (!count) return;
    // build hidden inputs
    const inputsHtml = $checked.map(function () {
        return `<input type="hidden" name="reply_to_attachment_id[]" value="${this.value}">`;
    }).get().join('');
    const html = `
        <div class="area-of-selected-attachment-for-reply my-2">
            <button type="button" class="remove-selected-attachment-from-reply"><i class="bi bi-x-lg"></i></button>
            <div class="selected-attachment-counter">${count} Reply to Attachment selected ${inputsHtml}</div>
        </div>
    `;
    $parent.find('form').prepend(html);
}

$(document).on('change', '.attachment-selector-input', function () {
    countSelectedAttachment($(this).closest('.nchat-history'));
});
$(document).on('click', '.remove-selected-attachment-from-reply', function (e) {
   e.preventDefault();
    $(this).closest('.nchat-history').find('.attachment-selector-input').prop('checked', false).removeClass('show');
    $(this).closest('.area-of-selected-attachment-for-reply').remove();
});


// ======== Get User List For Forward Message ===============
$(document).on('click', '.forward-message', function (e) {
    e.preventDefault();
    const url = $(this).data('url');
    let messageId = $(this).data('message-id');
    $('#confirmForwardChatMessageUser').attr('data-message-id', messageId).prop('disabled', true);
    fetch(url, {headers: {'Accept': 'application/json'}})
        .then(res => res.json())
        .then(response => {
            $('#forwardMessageChatList').html(response.chatListView);
            $('#forwardMessageUserList').html(response.userListView);
            $('#forwardChatMessageUserError').text('');
            bootstrap.Modal.getOrCreateInstance(
                document.getElementById('forwardChatMessageUserModal')
            ).show();
        });
});

$(document).on('change', '.nchat-new-contact-selector', function (e) {
   let id = $(this).val();
    $addUserConfirmBtn.prop('disabled', true);
    if (this.checked) {
        if (!selectedChatContactIds.includes(id)) {
            selectedChatContactIds.push(id);
        }
    } else {
        selectedChatContactIds = selectedChatContactIds.filter(i => i !== id);
    }

    if ($(this).closest($forwardChatMessageUserModal).length) {
        let concatCount = parseInt(selectedChatUserIds.length) + parseInt(selectedChatContactIds.length);
        if (concatCount > 0) {
            $addUserConfirmBtn.prop('disabled', false);
        }
    } else {
        if (parseInt(selectedChatContactIds.length) > 0) {
            $addUserConfirmBtn.prop('disabled', false);
        } else {
            $addUserConfirmBtn.prop('disabled', true);
        }

    }
});

$(document).on('click', '#confirmForwardChatMessageUser', async function (e) {
    e.preventDefault();
    $('#forwardChatMessageUserError').text('');
    let url = $(this).data('url');
    let messageId = $(this).data('message-id');
    try {
        const response = await fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({user_id: selectedChatUserIds, chat_id: selectedChatContactIds,  message_id: messageId})
        });

        if (!response.ok) {
            if (response.status === 422 || response.status === 400) {
                const errorData = await response.json();
                throw new Error(errorData.message);
            }
            if (response.status === 401) {
                throw new Error('You are not authorized. Please login.');
            }
            if (response.status === 419) {
                throw new Error('Session expired or csrf mismatch. Please Refresh the page.');
            }
            // ❌ Hide server/developer errors
            throw new Error('Something went wrong. Please contact your support.');
        }

        const data = await response.json(); // ✅ wait here

        let responseView = data.renderableChats;


        responseView.forEach(function ($chat, $index) {
            if (!$('.nchat-contact-list').find('.nchat-contact-item[data-chat-id="' + $chat.chat_id + '"]').length) {
                let contactHtml = $($chat.chatContact);
                $('.nchat-contact-item').removeClass('active');
                contactHtml.addClass('active')
                $('.nchat-contact-list').prepend(contactHtml);
            }
            // data.data.id
            // if ($index == (parseInt(responseView.length) - 1)) {
            //     if ($('.nchat-popup').length) {
            //         openPopupChat($chat.id, $chat.chatHistory);
            //     } else {
            //         $('.nchat-body').html($chat.chatHistory);
            //     }
            // }
        });

        bootstrap.Modal.getOrCreateInstance(
            document.getElementById('forwardChatMessageUserModal')
        ).hide();

        window.refreshChatListThrottled();
        scrollToBottom();
    } catch (error) {
        $('#forwardChatMessageUserError').html(
            `<i class="ti-alert text-danger"></i> ${error.message}`
        );
    }
});

// =========== Delete Chat Message ================
$(document).on('click', '.delete-message', function (e) {
    e.preventDefault();
    let self = this;
    let url = $(self).data('url');

    Swal.fire({
        title: 'Are you sure?',
        text: "This data will be permanently deleted!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it',
        cancelButtonText: 'Cancel'
    }).then(async (result) => {

        if (!result.isConfirmed) return;   // user clicked cancel

        try {
            const response = await fetch(url, {   // 🔥 THIS WAS MISSING
                headers: { 'Accept': 'application/json' }
            });
            if (!response.ok) {
                let errorData;
                try {
                    errorData = await response.json();
                } catch {
                    errorData = { message: await response.text() };
                }
                throw new Error(errorData.message || 'Server error');
            }
            const data = await response.json();

            let targetPined = $('.pined-message[data-message-id="'+data.message_id+'"]');

            targetPined.each(function (index, targetPinedItem) {
                console.log(targetPinedItem);
                let targetPinedGroup = $(targetPinedItem).closest('.pined-messages-group');
                let pinCounter = $(targetPinedItem).closest('.pined-messages-group').find('.pined-message-counter');
                let pinCount = pinCounter.attr('data-count');
                pinCount = parseInt(pinCount) - 1;
                pinCounter.attr('data-count', pinCount).text(pinCount);
                if ($(targetPinedItem).hasClass('active')) {
                    if ($(targetPinedItem).next().length) {
                        $(targetPinedItem).next().addClass('active');
                    } else {
                        $(targetPinedItem).prev().addClass('active');
                    }
                }
                $(targetPinedItem).remove();
                if (targetPinedGroup.find('.pined-message').length == 0) {
                    targetPinedGroup.addClass('collapsed');
                }
            });

            if (data.status === 'success') {
                $(self).closest('.nchat-message').remove();
            } else {
                throw new Error('Something went wrong');
            }
        } catch (error) {
            Swal.fire({
                title: 'Error!',
                text: error.message,
                icon: 'error',
                confirmButtonText: 'Close'
            });
        }

    });
});

$(document).on('click', '.check-read-by', async function (e) {
    e.preventDefault();
    let self = this;
    let url = $(self).data('url');
    $('#messageReadByUserModal').remove();
    try {
        const response = await fetch(url, {   // 🔥 THIS WAS MISSING
            headers: { 'Accept': 'application/json' }
        });
        if (!response.ok) {
            let errorData;
            try {
                errorData = await response.json();
            } catch {
                errorData = { message: await response.text() };
            }
            throw new Error(errorData.message || 'Server error');
        }
        const data = await response.json();

        $('body').append(data.viewContent);
        bootstrap.Modal.getOrCreateInstance(
            document.getElementById('messageReadByUserModal')
        ).show();
    } catch (error) {
        Swal.fire({
            title: 'Error!',
            text: error.message,
            icon: 'error',
            confirmButtonText: 'Close'
        });
    }
});


// ============== Chat Message Observer For remove edit, delete button after some times ===================
(function () {
    function initAutoExpire(el) {
        if (el.__expireInit) return; // prevent double init
        el.__expireInit = true;

        const expireAt = new Date(el.dataset.expireAt).getTime();
        const now = Date.now();
        let delay = expireAt - now;

        if (delay <= 0) {
            el.remove();
            return;
        }

        // Remove exactly at expire time
        setTimeout(() => {
            el.remove();
        }, delay);

        // Optional live countdown (if element has data-countdown)
        // if (el.dataset.countdown !== undefined) {
        //     const originalText = el.innerText;
        //
        //     const timer = setInterval(() => {
        //         const remaining = expireAt - Date.now();
        //
        //         if (remaining <= 0) {
        //             clearInterval(timer);
        //             return;
        //         }
        //
        //         const sec = Math.ceil(remaining / 1000);
        //         el.innerText = originalText + " (" + sec + "s)";
        //     }, 1000);
        // }
    }

    // Init existing
    document.querySelectorAll('.auto-expire').forEach(initAutoExpire);

    // Observe future added elements (AJAX / Echo / jQuery)
    const observer = new MutationObserver(mutations => {
        mutations.forEach(m => {
            m.addedNodes.forEach(node => {
                if (node.nodeType !== 1) return;

                if (node.matches('.auto-expire')) {
                    initAutoExpire(node);
                }

                node.querySelectorAll?.('.auto-expire').forEach(initAutoExpire);
            });
        });
    });

    observer.observe(document.body, {
        childList: true,
        subtree: true
    });

})();
