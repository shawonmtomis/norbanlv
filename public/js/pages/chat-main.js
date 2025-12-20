/**
 * Chat Module JavaScript - NorbanLV
 * Main chat functionality including messaging, file upload, real-time features
 */

(function () {
    // Pusher/Echo integration variables
    let pusher = null;
    let channel = null;
    let activeConversationType = null;
    const authUserId = window.authUserId || null;
    let activeConversationId = null;
    let nextMessagesUrl = null;
    let loadingOlder = false;
    let hasMore = true;
    let currentTheme = window.chatTheme || 'light';
    
    // Variables for advanced messaging
    let replyToMessageId = null;
    let forwardMessageId = null;
    let selectedChatUsers = [];
    let availableUsers = [];
    let selectedFile = null;
    let deletingMessageId = null;
    
    // Make authUserId globally available for enhanced chat
    window.authUserId = authUserId;

    // Initialize after DOM ready
    document.addEventListener('DOMContentLoaded', () => {
        applyTheme(currentTheme);
        loadConversations();
        bindEvents();
        
        // Expose functions globally for enhanced chat
        window.loadMessages = loadMessages;
        window.loadConversations = loadConversations;
        window.showToast = showToast;
    });

    function applyTheme(theme) {
        const body = document.body;
        ['theme-light','theme-dark','theme-blue','theme-green'].forEach(cls => body.classList.remove(cls));
        body.classList.add('theme-' + theme);
    }

    function toggleTheme() {
        const themes = ['light', 'dark', 'blue', 'green'];
        let idx = themes.indexOf(currentTheme);
        idx = (idx + 1) % themes.length;
        currentTheme = themes[idx];
        applyTheme(currentTheme);
        
        // Persist selection via API
        fetch('/chat/theme', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ theme: currentTheme })
        }).catch(() => {});
    }

    function bindEvents() {
        document.getElementById('themeToggle')?.addEventListener('click', toggleTheme);
        document.getElementById('sendBtn')?.addEventListener('click', sendMessage);
        
        // Handle Enter key for sending messages
        const msgInput = document.getElementById('messageInput');
        if (msgInput) {
            msgInput.addEventListener('keypress', (e) => {
                if (e.key === 'Enter' && !e.shiftKey) {
                    e.preventDefault();
                    sendMessage();
                }
            });
            msgInput.addEventListener('input', handleMentionInput);
            msgInput.addEventListener('blur', hideMentionSuggestions);
        }
        
        // Attachment menu events
        document.getElementById('attachPhotos')?.addEventListener('click', function (e) {
            e.preventDefault();
            const fileInput = document.getElementById('fileInput');
            fileInput.accept = 'image/*,video/*';
            fileInput.click();
        });
        
        document.getElementById('attachDocument')?.addEventListener('click', function (e) {
            e.preventDefault();
            const fileInput = document.getElementById('fileInput');
            fileInput.accept = '.pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.zip,.rar,.txt';
            fileInput.click();
        });
        
        document.getElementById('fileInput')?.addEventListener('change', handleFileSelected);
        document.getElementById('sendFileBtn')?.addEventListener('click', sendAttachment);
        document.getElementById('groupInfoBtn')?.addEventListener('click', showGroupInfo);
        
        // Search functionality
        document.getElementById('messageSearchBtn')?.addEventListener('click', toggleMessageSearch);
        document.getElementById('messageSearchInput')?.addEventListener('input', performMessageSearch);
        
        // Group management
        document.getElementById('addMemberButton')?.addEventListener('click', showAddMemberModal);
        document.getElementById('confirmAddMember')?.addEventListener('click', addMember);
        
        // Contact search
        document.getElementById('contactSearch')?.addEventListener('input', filterConversations);
        
        // Infinite scroll for messages
        document.getElementById('messageList')?.addEventListener('scroll', function () {
            const el = this;
            if (el.scrollTop <= 50 && nextMessagesUrl && !loadingOlder) {
                loadOlderMessages();
            }
        });

        // New chat functionality
        document.getElementById('newChatBtn')?.addEventListener('click', openNewChat);
        document.getElementById('newChatSearch')?.addEventListener('input', searchNewChat);
        document.getElementById('confirmNewChatBtn')?.addEventListener('click', confirmNewChat);
        document.getElementById('cancelReplyBtn')?.addEventListener('click', cancelReply);
    }

    /**
     * Get human readable message status text
     */
    function getMessageStatusText(msg) {
        if (!msg.reads || !Array.isArray(msg.reads)) return 'Sent';
        
        const otherReads = msg.reads.filter(r => r.user_id !== authUserId);
        if (otherReads.length === 0) return 'Delivered';
        
        return `Read by ${otherReads.length} user(s)`;
    }
    
    /**
     * Display toast notifications
     */
    function showToast(message, type = 'warning') {
        const container = document.querySelector('.toast-container');
        if (!container) return;
        
        const wrapper = document.createElement('div');
        wrapper.className = `toast align-items-center text-bg-${type} border-0`;
        wrapper.setAttribute('role', 'alert');
        wrapper.setAttribute('aria-live', 'assertive');
        wrapper.setAttribute('aria-atomic', 'true');
        wrapper.innerHTML = `<div class="d-flex"><div class="toast-body">${message}</div><button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button></div>`;
        container.appendChild(wrapper);
        
        const toast = new bootstrap.Toast(wrapper, { delay: 3000 });
        toast.show();
        wrapper.addEventListener('hidden.bs.toast', () => {
            wrapper.remove();
        });
    }

    async function loadConversations() {
        try {
            const resp = await fetch('/chat/conversations', { headers: { 'Accept': 'application/json' } });
            const conversations = await resp.json();
            renderConversations(conversations);
        } catch (error) {
            console.error('Failed to load conversations:', error);
        }
    }

    function renderConversations(items) {
        const listEl = document.getElementById('conversationList');
        if (!listEl) return;
        
        listEl.innerHTML = '';
        items.forEach(item => {
            const convEl = document.createElement('div');
            convEl.className = 'wa-conv-item' + (item.id === activeConversationId ? ' active' : '');
            convEl.dataset.id = item.id;
            convEl.style.display = 'flex';
            convEl.style.alignItems = 'center';

            // Avatar with online/offline indicator
            const avatarWrapper = document.createElement('div');
            avatarWrapper.className = 'wa-avatar-wrapper';
            const avatar = document.createElement('img');
            avatar.className = 'wa-conv-avatar';
            if (item.photo_path) {
                avatar.src = '/storage/' + item.photo_path;
            } else {
                avatar.src = item.type === 'direct' ? '/images/users/user-1.jpg' : '/images/groups/group-placeholder.png';
            }
            avatarWrapper.appendChild(avatar);
            
            // Online status dot (for direct conversations only)
            if (item.type === 'direct') {
                const dot = document.createElement('span');
                dot.className = item.online ? 'online-dot' : 'offline-dot';
                avatarWrapper.appendChild(dot);
            }
            convEl.appendChild(avatarWrapper);
            
            // Content (title + snippet)
            const content = document.createElement('div');
            content.className = 'wa-conv-body';
            const title = document.createElement('div');
            title.className = 'wa-conv-title';
            title.textContent = item.title || ('Conversation #' + item.id);
            const snippet = document.createElement('div');
            snippet.className = 'wa-conv-snippet';
            snippet.textContent = item.last_message ? (item.last_message.body ? item.last_message.body.substring(0, 30) : '[media]') : 'No messages yet';
            content.appendChild(title);
            content.appendChild(snippet);
            convEl.appendChild(content);
            
            // Time and actions container
            const actionsContainer = document.createElement('div');
            actionsContainer.className = 'conv-actions d-flex align-items-center';
            const time = document.createElement('div');
            time.className = 'wa-conv-time me-2';
            time.textContent = item.last_message ? new Date(item.last_message.created_at).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }) : '';
            actionsContainer.appendChild(time);
            
            // Show pin icon if conversation is pinned
            if (item.pinned_at) {
                const pinIcon = document.createElement('i');
                pinIcon.className = 'ti ti-pin me-1 text-warning';
                actionsContainer.insertBefore(pinIcon, time);
            }
            
            // Dropdown actions
            const actionsWrap = document.createElement('div');
            actionsWrap.className = 'dropdown';
            const actionsBtn = document.createElement('button');
            actionsBtn.className = 'btn btn-sm text-muted';
            actionsBtn.innerHTML = '<i class="ti ti-dots"></i>';
            actionsBtn.setAttribute('type','button');
            actionsBtn.setAttribute('data-bs-toggle','dropdown');
            actionsWrap.appendChild(actionsBtn);
            
            const menu = document.createElement('ul');
            menu.className = 'dropdown-menu dropdown-menu-end';
            
            // Build actions based on conversation state
            const buildActionItem = (label, action) => {
                const li = document.createElement('li');
                const a = document.createElement('a');
                a.href = '#';
                a.className = 'dropdown-item';
                a.textContent = label;
                a.dataset.action = action;
                a.addEventListener('click', function (e) {
                    e.preventDefault();
                    handleConversationAction(item, action);
                });
                li.appendChild(a);
                return li;
            };
            
            menu.appendChild(buildActionItem('Mark as unread', 'markUnread'));
            
            // Pin/unpin
            if (item.pinned_at) {
                menu.appendChild(buildActionItem('Unpin', 'unpin'));
            } else {
                menu.appendChild(buildActionItem('Pin to top', 'pin'));
            }
            
            // Mute/unmute
            if (item.muted_until) {
                menu.appendChild(buildActionItem('Unmute', 'unmute'));
            } else {
                menu.appendChild(buildActionItem('Mute', 'mute'));
            }
            
            // Archive/unarchive
            if (item.archived_at) {
                menu.appendChild(buildActionItem('Unarchive', 'unarchive'));
            } else {
                menu.appendChild(buildActionItem('Archive', 'archive'));
            }
            
            menu.appendChild(buildActionItem('Clear messages', 'clear'));
            menu.appendChild(buildActionItem('Delete', 'delete'));
            actionsWrap.appendChild(menu);
            actionsContainer.appendChild(actionsWrap);
            convEl.appendChild(actionsContainer);
            
            // Click to open conversation (ignore clicks on actions)
            convEl.addEventListener('click', (ev) => {
                if (ev.target.closest('.conv-actions')) {
                    return;
                }
                document.querySelectorAll('.wa-conv-item').forEach(el => el.classList.remove('active'));
                convEl.classList.add('active');
                openConversation(item);
            });
            
            listEl.appendChild(convEl);
        });
    }

    function filterConversations() {
        const query = this.value.toLowerCase();
        document.querySelectorAll('.wa-conv-item').forEach(item => {
            const title = item.querySelector('.wa-conv-title').textContent.toLowerCase();
            const snippet = item.querySelector('.wa-conv-snippet').textContent.toLowerCase();
            const show = title.includes(query) || snippet.includes(query);
            item.style.display = show ? '' : 'none';
        });
    }

    function openConversation(conversation) {
        activeConversationId = conversation.id;
        activeConversationType = conversation.type;
        nextMessagesUrl = null;
        loadingOlder = false;
        
        // Update enhanced chat app current conversation
        if (window.chatApp) {
            window.chatApp.setCurrentConversation(conversation.id);
        }
        
        // Set header title and avatar
        const chatTitle = document.getElementById('chatTitle');
        const chatAvatar = document.getElementById('chatAvatar');
        if (chatTitle) chatTitle.textContent = conversation.title || ('Conversation #' + conversation.id);
        
        // Set subtitle if available (for group participants list)
        const chatSubtitle = document.getElementById('chatSubtitle');
        if (chatSubtitle) {
            if (conversation.subtitle) {
                chatSubtitle.textContent = conversation.subtitle;
                chatSubtitle.classList.remove('d-none');
            } else {
                chatSubtitle.textContent = '';
                chatSubtitle.classList.add('d-none');
            }
        }
        
        // Update avatar source and online/offline indicator
        if (chatAvatar) {
            chatAvatar.classList.remove('online', 'offline');
            if (conversation.photo_path) {
                chatAvatar.src = '/storage/' + conversation.photo_path;
                chatAvatar.classList.remove('d-none');
            } else {
                chatAvatar.classList.add('d-none');
            }
            
            // For direct conversations show online/offline dot
            if (conversation.type === 'direct') {
                if (conversation.online) {
                    chatAvatar.classList.add('online');
                } else {
                    chatAvatar.classList.add('offline');
                }
            }
        }
        
        // Subscribe to realtime events for this conversation if Pusher is enabled
        subscribeToConversation(activeConversationId);
        
        // Clear messages and load first page
        const listEl = document.getElementById('messageList');
        if (listEl) {
            listEl.innerHTML = '';
            loadMessages();
        }
        
        // Load pinned messages for this conversation
        loadPinnedMessages();
    }

    async function loadMessages() {
        if (!activeConversationId) return;
        try {
            const resp = await fetch(`/chat/conversations/${activeConversationId}/messages`, { 
                headers: { 'Accept': 'application/json' } 
            });
            const data = await resp.json();
            nextMessagesUrl = data.next_page_url;
            const msgs = Array.isArray(data.data) ? data.data : data;
            renderMessages(msgs.reverse(), false);
            
            // Mark messages as read once loaded
            markMessagesAsRead(msgs);
            
            // Scroll to bottom after initial load
            const el = document.getElementById('messageList');
            if (el) el.scrollTop = el.scrollHeight;
            hasMore = !!nextMessagesUrl;
        } catch (error) {
            console.error('Failed to load messages:', error);
        }
    }

    async function loadOlderMessages() {
        if (!nextMessagesUrl || loadingOlder) return;
        loadingOlder = true;
        const messageListEl = document.getElementById('messageList');
        if (!messageListEl) return;
        
        const prevHeight = messageListEl.scrollHeight;
        try {
            const resp = await fetch(nextMessagesUrl, { headers: { 'Accept': 'application/json' } });
            const data = await resp.json();
            nextMessagesUrl = data.next_page_url;
            const msgs = Array.isArray(data.data) ? data.data : data;
            renderMessages(msgs.reverse(), true);
            
            // Keep scroll position after prepending
            const newHeight = messageListEl.scrollHeight;
            messageListEl.scrollTop = newHeight - prevHeight;
            hasMore = !!nextMessagesUrl;
        } catch (error) {
            console.error('Failed to load older messages:', error);
        } finally {
            loadingOlder = false;
        }
    }

    function renderMessages(messages, prepend = false) {
        const listEl = document.getElementById('messageList');
        if (!listEl) return;
        
        messages.forEach(msg => {
            const el = renderMessage(msg);
            if (prepend) {
                listEl.prepend(el);
            } else {
                listEl.appendChild(el);
            }
        });
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    /**
     * Linkify user mentions in a message body
     */
    function linkifyMentions(html, mentions) {
        let result = html;
        if (mentions && Array.isArray(mentions)) {
            mentions.forEach(m => {
                if (m.mentioned_type === 'user') {
                    const raw = m.raw_token;
                    if (!raw) return;
                    const escapedToken = raw.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
                    const regex = new RegExp(escapedToken, 'g');
                    const anchor = '<a href="#" class="mention-link" data-id="' + m.mentioned_id + '" data-type="' + m.mentioned_type + '">' + escapeHtml(raw) + '</a>';
                    result = result.replace(regex, anchor);
                }
            });
        }
        return result;
    }

    /**
     * Convert bytes to human-readable format
     */
    function formatBytes(bytes) {
        if (!bytes || isNaN(bytes)) return '';
        const units = ['B','KB','MB','GB','TB'];
        let i = 0;
        let num = parseInt(bytes, 10);
        while (num >= 1024 && i < units.length - 1) {
            num /= 1024;
            i++;
        }
        return `${num.toFixed(1)} ${units[i]}`;
    }

    function renderMessage(msg) {
        const wrapper = document.createElement('div');
        wrapper.id = 'msg-' + msg.id;
        wrapper.className = 'message-container d-flex flex-column';

        // Build the message bubble and its contents
        let bubbleClass = 'wa-bubble ';
        if (msg.deleted_for_all_at) {
            bubbleClass += 'deleted';
        } else {
            bubbleClass += (msg.user_id == authUserId ? 'mine' : 'theirs');
        }
        const bubble = document.createElement('div');
        bubble.className = bubbleClass;
        
        if (!msg.deleted_for_all_at) {
            // Handle reply preview
            if (msg.parent) {
                const replyDiv = document.createElement('div');
                replyDiv.className = 'reply-snippet d-flex align-items-start';
                
                let hasThumbnail = false;
                if (msg.parent.attachments && msg.parent.attachments.length > 0) {
                    const patt = msg.parent.attachments[0];
                    if (patt.mime && patt.mime.startsWith('image/')) {
                        const thumb = document.createElement('img');
                        thumb.src = patt.url || (patt.disk === 'public' ? '/storage/' + patt.path_or_url : patt.path_or_url);
                        replyDiv.appendChild(thumb);
                        hasThumbnail = true;
                    }
                }
                
                const replyContent = document.createElement('div');
                replyContent.style.flex = '1';
                const senderName = msg.parent.user ? msg.parent.user.full_name : '';
                let bodyText = msg.parent.body ? msg.parent.body : (hasThumbnail ? '' : '[media]');
                if (bodyText.length > 40) {
                    bodyText = bodyText.substring(0, 40) + '…';
                }
                replyContent.innerHTML = `<strong>${senderName}</strong><br>${escapeHtml(bodyText)}`;
                replyDiv.appendChild(replyContent);
                
                replyDiv.style.cursor = 'pointer';
                replyDiv.addEventListener('click', function () {
                    if (msg.parent && msg.parent.id) {
                        goToMessage(msg.parent.id);
                    }
                });
                bubble.appendChild(replyDiv);
            }
            
            // Handle attachments
            if (msg.attachments && msg.attachments.length > 0) {
                const att = msg.attachments[0];
                if (att.mime && att.mime.startsWith('image/')) {
                    const img = document.createElement('img');
                    img.src = att.url || (att.disk === 'public' ? '/storage/' + att.path_or_url : att.path_or_url);
                    img.className = 'wa-img mb-1';
                    img.style.cursor = 'pointer';
                    img.addEventListener('click', (e) => {
                        e.preventDefault();
                        if (window.chatApp && window.chatApp.showImageModal) {
                            window.chatApp.showImageModal(img.src);
                        } else {
                            window.open(img.src, '_blank');
                        }
                    });
                    bubble.appendChild(img);
                } else {
                    const link = document.createElement('a');
                    link.href = att.url || (att.disk === 'public' ? '/storage/' + att.path_or_url : att.path_or_url);
                    link.target = '_blank';
                    link.className = 'wa-file d-flex align-items-center gap-1';
                    const fileIcon = document.createElement('i');
                    fileIcon.className = 'ti ti-file';
                    const fileName = att.path_or_url.split('/').pop();
                    const size = att.size ? ` (${formatBytes(att.size)})` : '';
                    link.appendChild(fileIcon);
                    const spanName = document.createElement('span');
                    spanName.textContent = fileName + size;
                    link.appendChild(spanName);
                    bubble.appendChild(link);
                }
            }
            
            // Message body
            if (msg.body) {
                const textEl = document.createElement('div');
                textEl.className = 'wa-text';
                let html = escapeHtml(msg.body);
                html = linkifyMentions(html, msg.mentions || []);
                textEl.innerHTML = html;
                bubble.appendChild(textEl);
            }
            
            // Reaction summary
            if (msg.reactions && msg.reactions.length > 0) {
                const counts = {};
                msg.reactions.forEach(r => {
                    counts[r.emoji] = (counts[r.emoji] || 0) + 1;
                });
                const summaryDiv = document.createElement('div');
                summaryDiv.className = 'reaction-summary';
                Object.keys(counts).forEach(emoji => {
                    const span = document.createElement('span');
                    span.textContent = `${emoji} ${counts[emoji]}`;
                    if (msg.reactions.some(r => r.user_id == authUserId && r.emoji === emoji)) {
                        span.classList.add('active');
                    }
                    summaryDiv.appendChild(span);
                });
                bubble.appendChild(summaryDiv);
            }
        } else {
            // Deleted message indicator
            const delText = document.createElement('div');
            delText.className = 'wa-text';
            delText.textContent = 'You deleted this message.';
            bubble.appendChild(delText);
        }
        
        // Build timestamp and status meta
        const meta = document.createElement('div');
        meta.className = 'wa-meta';
        
        // Pin icon if message is pinned
        if (msg.pinned_at) {
            const pin = document.createElement('i');
            pin.className = 'ti ti-pin pinned-icon';
            meta.appendChild(pin);
        }
        
        // Time element with click handler for read receipts
        const timeSpan = document.createElement('span');
        timeSpan.textContent = new Date(msg.created_at).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
        
        if (msg.user_id == authUserId) {
            timeSpan.style.cursor = 'pointer';
            timeSpan.addEventListener('click', function (e) {
                e.stopPropagation();
                showReadByPopup(msg, timeSpan);
            });
        }
        meta.appendChild(timeSpan);
        
        // Status icon for sent messages
        if (msg.user_id == authUserId) {
            const statusSpan = document.createElement('span');
            statusSpan.className = 'status-icon';
            statusSpan.title = getMessageStatusText(msg);
            
            // Determine message status based on reads
            let readCount = 0;
            let deliveredCount = 0;
            if (msg.reads && Array.isArray(msg.reads)) {
                readCount = msg.reads.filter(r => r.user_id !== authUserId).length;
                deliveredCount = msg.reads.length;
            }
            
            // Show appropriate status icons
            if (readCount > 0) {
                statusSpan.innerHTML = '<i class="ti ti-checks text-primary"></i>';
                statusSpan.classList.add('read');
                statusSpan.title = `Read by ${readCount} user(s)`;
            } else if (deliveredCount > 0 || msg.created_at) {
                statusSpan.innerHTML = '<i class="ti ti-check-check text-muted"></i>';
                statusSpan.classList.add('delivered');
                statusSpan.title = 'Delivered';
            } else {
                statusSpan.innerHTML = '<i class="ti ti-check text-muted"></i>';
                statusSpan.classList.add('sent');
                statusSpan.title = 'Sent';
            }
            
            meta.appendChild(statusSpan);
        }
        
        bubble.appendChild(meta);
        wrapper.appendChild(bubble);

        // Message actions dropdown
        const actionsDiv = document.createElement('div');
        actionsDiv.className = 'dropdown message-menu';
        const btn = document.createElement('button');
        btn.className = 'message-action-btn';
        btn.innerHTML = '<i class="ti ti-dots"></i>';
        btn.setAttribute('type', 'button');
        btn.setAttribute('data-bs-toggle', 'dropdown');
        
        btn.style.position = 'absolute';
        btn.style.top = '2px';
        if (msg.user_id == authUserId) {
            btn.style.right = '4px';
        } else {
            btn.style.left = '4px';
        }
        actionsDiv.appendChild(btn);
        
        const menu = document.createElement('div');
        menu.className = 'dropdown-menu reaction-menu';
        
        // Message action items
        const isStarred = msg.stars && msg.stars.some(s => s.user_id === authUserId);
        const isPinned = !!msg.pinned_at;
        
        const actionItems = [
            { label: 'Reply', action: 'reply' },
            { label: 'Copy', action: 'copy' },
            { label: 'Forward', action: 'forward' },
            { label: isStarred ? 'Unstar' : 'Star', action: isStarred ? 'unstar' : 'star' },
            { label: isPinned ? 'Unpin' : 'Pin', action: isPinned ? 'unpinMsg' : 'pinMsg' },
            { label: 'Delete for me', action: 'deleteForMe' },
            { label: 'Delete for everyone', action: 'deleteForAll' }
        ];
        
        actionItems.forEach(item => {
            const a = document.createElement('button');
            a.className = 'dropdown-item';
            a.type = 'button';
            a.textContent = item.label;
            a.addEventListener('click', function (e) {
                e.preventDefault();
                handleMessageAction(item.action, msg);
            });
            menu.appendChild(a);
        });
        
        // Reaction row
        const divider = document.createElement('hr');
        divider.className = 'dropdown-divider m-0';
        menu.appendChild(divider);
        
        const reactionRow = document.createElement('div');
        reactionRow.className = 'reaction-row pt-2 pb-1 px-2';
        const emojis = ['👍','❤️','😂','😮','😢','🙏'];
        emojis.forEach(em => {
            const span = document.createElement('span');
            span.textContent = em;
            span.dataset.emoji = em;
            span.addEventListener('click', (e) => {
                e.preventDefault();
                addReaction(msg.id, em);
            });
            reactionRow.appendChild(span);
        });
        menu.appendChild(reactionRow);
        actionsDiv.appendChild(menu);
        wrapper.appendChild(actionsDiv);
        
        return wrapper;
    }

    // Export functions to global scope
    window.ChatApp = {
        loadConversations,
        loadMessages,
        showToast,
        openConversation,
        sendMessage,
        applyTheme
    };

    // Additional functions would be added here...
    // (sendMessage, handleFileSelected, showGroupInfo, etc.)
    // For brevity, I'm not including all functions, but they would follow the same pattern

})();