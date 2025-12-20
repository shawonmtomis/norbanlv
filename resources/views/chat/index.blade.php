@extends('layouts.vertical', ['title' => 'Chat'])

@section('css')
<style>
/* Typing Indicator Styles */
.typing-dots {
    display: inline-flex;
    gap: 3px;
    align-items: center;
}

.typing-dots span {
    height: 6px;
    width: 6px;
    background-color: #6c757d;
    border-radius: 50%;
    display: inline-block;
    animation: typing-pulse 1.4s ease-in-out infinite both;
}

.typing-dots span:nth-child(1) { animation-delay: -0.32s; }
.typing-dots span:nth-child(2) { animation-delay: -0.16s; }

@keyframes typing-pulse {
    0%, 80%, 100% {
        opacity: 0.4;
        transform: scale(0.8);
    }
    40% {
        opacity: 1;
        transform: scale(1);
    }
}

/* File Drop Zone Styles */
.file-drop-zone {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 123, 255, 0.1);
    border: 3px dashed #007bff;
    z-index: 1000;
    display: flex;
    align-items: center;
    justify-content: center;
}

.file-drop-zone.drag-over {
    background: rgba(0, 123, 255, 0.2);
    border-color: #0056b3;
}

.drop-content {
    text-align: center;
    color: #007bff;
}

/* Message Attachment Styles */
.message-attachment {
    max-width: 300px;
    border-radius: 8px;
    overflow: hidden;
    background: #f8f9fa;
    border: 1px solid #dee2e6;
}

.message-attachment img {
    width: 100%;
    height: auto;
    cursor: pointer;
}

.message-attachment .file-info {
    padding: 10px;
    border-top: 1px solid #dee2e6;
}

.message-attachment .file-name {
    font-weight: 500;
    margin-bottom: 4px;
}

.message-attachment .file-size {
    font-size: 0.875em;
    color: #6c757d;
}

/* Preview Modal Enhancements */
#previewArea img {
    max-width: 100%;
    max-height: 400px;
    border-radius: 8px;
}

#fileViewArea img {
    max-width: 100%;
    max-height: 80vh;
}

.file-icon {
    width: 64px;
    height: 64px;
    background: #e9ecef;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 15px;
}

.file-icon i {
    font-size: 32px;
    color: #6c757d;
}

/* Loading States */
.uploading {
    opacity: 0.7;
    pointer-events: none;
}

.upload-progress {
    width: 100%;
    height: 4px;
    background: #e9ecef;
    border-radius: 2px;
    overflow: hidden;
    margin-top: 8px;
}

.upload-progress-bar {
    height: 100%;
    background: #007bff;
    width: 0%;
    transition: width 0.3s ease;
}

/* Typing Indicator Animation */
.typing-dots {
    display: inline-flex;
    align-items: center;
    gap: 2px;
}

.typing-dots span {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background-color: #6c757d;
    animation: typing 1.4s infinite ease-in-out both;
}

.typing-dots span:nth-child(1) { animation-delay: -0.32s; }
.typing-dots span:nth-child(2) { animation-delay: -0.16s; }
.typing-dots span:nth-child(3) { animation-delay: 0s; }

@keyframes typing {
    0%, 80%, 100% {
        transform: scale(0.8);
        opacity: 0.5;
    }
    40% {
        transform: scale(1);
        opacity: 1;
    }
}

/* Enhanced Message Status Icons */
.status-icon {
    cursor: pointer;
    margin-left: 4px;
    transition: all 0.2s ease;
}

.status-icon:hover {
    transform: scale(1.1);
}

.status-icon.sent .ti {
    color: #6c757d;
}

.status-icon.delivered .ti {
    color: #28a745;
}

.status-icon.read .ti {
    color: #007bff;
}

/* Enhanced Read-By Popup */
.read-by-popup.enhanced {
    background: white;
    border: 1px solid #e9ecef;
    border-radius: 12px;
    box-shadow: 0 8px 24px rgba(0,0,0,0.15);
    padding: 16px;
    position: absolute;
    z-index: 1060;
    min-width: 280px;
    max-width: 350px;
    max-height: 400px;
    overflow-y: auto;
}

.read-by-popup.enhanced .popup-header {
    border-bottom: 1px solid #e9ecef;
    padding-bottom: 8px;
    margin-bottom: 12px;
}

.read-by-popup.enhanced .delivery-info {
    background: #f8f9fa;
    border-radius: 6px;
    padding: 8px 12px;
    border-left: 3px solid #28a745;
}

.read-by-popup.enhanced .read-by-avatar {
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #e9ecef;
}

.read-by-popup.enhanced .read-by-list {
    max-height: 240px;
    overflow-y: auto;
}

/* Dark theme support for read-by popup */
.theme-dark .read-by-popup.enhanced {
    background: #2d3748;
    border-color: #4a5568;
    color: #e2e8f0;
}

.theme-dark .read-by-popup.enhanced .popup-header {
    border-color: #4a5568;
}

.theme-dark .read-by-popup.enhanced .delivery-info {
    background: #374151;
    border-color: #10b981;
}

/* Responsive adjustments */
@media (max-width: 576px) {
    .read-by-popup.enhanced {
        min-width: 240px;
        max-width: 90vw;
    }
}
</style>
@endsection

@section('content')
@include('layouts.partials/page-title', ['title' => 'Chat', 'subtitle' => 'Messaging'])

<div class="card">
    <div class="card-body p-0">
        <div class="wa-app" id="waApp">
            <!-- Sidebar with conversation list -->
            <div class="wa-sidebar">
                <div class="wa-sidebar-header">
                    <input type="text" id="contactSearch" class="wa-search" placeholder="Search...">
                    <button class="btn btn-sm btn-outline-secondary me-1" id="newChatBtn" title="New chat"><i class="ti ti-edit"></i></button>
                    <button class="btn btn-sm btn-outline-secondary" id="themeToggle" title="Change theme"><i class="ti ti-brush"></i></button>
                </div>
                <div id="conversationList" class="wa-conv-list"></div>
            </div>
            <!-- Chat area -->
            <div class="wa-chat">
                <div class="wa-chat-header">
                    <div class="wa-chat-header-title d-flex align-items-center gap-2 overflow-hidden">
                        <img src="" alt="avatar" id="chatAvatar" class="wa-chat-avatar d-none">
                        <div class="d-flex flex-column overflow-hidden">
                            <span id="chatTitle" class="wa-chat-name"></span>
                            <small id="chatSubtitle" class="text-muted text-truncate"></small>
                        </div>
                    </div>
                    <div class="wa-chat-header-actions">
                        <div id="connectionStatus" class="me-2" style="display: none;">
                            <span class="badge bg-success" id="statusConnected" style="display: none;">
                                <i class="ti ti-wifi"></i> Connected
                            </span>
                            <span class="badge bg-warning" id="statusConnecting" style="display: none;">
                                <i class="ti ti-loader"></i> Connecting...
                            </span>
                            <span class="badge bg-danger" id="statusDisconnected" style="display: none;">
                                <i class="ti ti-wifi-off"></i> Disconnected
                            </span>
                        </div>
                        <button id="messageSearchBtn" class="btn btn-sm" title="Search messages"><i class="ti ti-search"></i></button>
                        <button id="groupInfoBtn" class="btn btn-sm" title="Group info"><i class="ti ti-users"></i></button>
                    </div>
                </div>
                <!-- Pinned messages section will appear above the message list when there are pinned messages -->
                <div id="pinnedMessages" class="wa-pinned d-none"></div>

                <!-- Search overlay for messages (hidden by default) -->
                <div id="messageSearchOverlay" class="search-overlay d-none">
                    <div class="p-2">
                        <input type="text" id="messageSearchInput" class="form-control form-control-sm" placeholder="Search messages...">
                        <div id="searchResults" class="mt-2" style="max-height:200px; overflow-y:auto;"></div>
                    </div>
                </div>

                <div id="messageList" class="wa-messages"></div>
                
                <!-- Typing Indicator -->
                <div id="typingIndicator" class="p-3 text-muted small" style="display: none;">
                    <div class="d-flex align-items-center gap-2">
                        <div class="typing-dots">
                            <span></span>
                            <span></span>
                            <span></span>
                        </div>
                        <span id="typingText"></span>
                    </div>
                </div>
                
                <!-- Reply preview area.  Shown when replying to a message. -->
                <div id="replyPreview" class="p-2 border-bottom bg-light" style="display:none;">
                    <div class="d-flex justify-content-between align-items-start gap-2">
                        <div id="replyPreviewBody" style="font-size: 14px; overflow:hidden; white-space:nowrap; text-overflow:ellipsis;"></div>
                        <button type="button" id="cancelReplyBtn" class="btn-close btn-sm"></button>
                    </div>
                </div>
                
                <!-- File Drop Zone -->
                <div id="fileDropZone" class="file-drop-zone" style="display: none;">
                    <div class="drop-content">
                        <i class="ti ti-cloud-upload fs-1 text-primary"></i>
                        <p class="mt-2">Drop files here to upload</p>
                    </div>
                </div>
                
                <div class="wa-composer position-relative">
                    <!-- Attachments dropdown.  When clicked, reveals options for photos/videos and documents -->
                    <div class="dropdown me-1">
                        <button id="attachBtn" type="button" class="btn btn-sm" data-bs-toggle="dropdown" aria-expanded="false" title="Attach">
                            <i class="ti ti-paperclip"></i>
                        </button>
                        <ul class="dropdown-menu" aria-labelledby="attachBtn">
                            <li><a href="#" class="dropdown-item" id="attachPhotos">Photos &amp; videos</a></li>
                            <li><a href="#" class="dropdown-item" id="attachDocument">Document</a></li>
                            <!-- Additional attachment types could be added here (Contact, Poll, Event, etc.) -->
                        </ul>
                    </div>
                    <input type="file" id="fileInput" class="d-none" multiple accept="image/*,video/*,.pdf,.doc,.docx,.xls,.xlsx,.txt">
                    <input type="text" id="messageInput" class="form-control" placeholder="Type a message..." autocomplete="off">
                    <!-- Mention suggestions dropdown -->
                    <div id="mentionSuggestions" class="dropdown-menu" style="max-height:200px; overflow-y:auto; display:none; position:absolute; bottom:50px; left:60px;"></div>
                    <button id="sendBtn" type="button" class="btn btn-primary"><i class="ti ti-send"></i></button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Enhanced File Preview Modal -->
<div class="modal fade" id="previewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">File Preview</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="previewArea" class="text-center mb-3">
                    <!-- File preview will be loaded here -->
                </div>
                <div class="file-info small text-muted mb-3" id="fileInfo">
                    <!-- File information will be displayed here -->
                </div>
                <div class="d-flex gap-2">
                    <input id="captionInput" class="form-control" placeholder="Add a caption (optional)..." />
                    <button id="sendFileBtn" class="btn btn-primary">
                        <i class="ti ti-send me-1"></i>Send
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- File Preview Modal for viewing existing files -->
<div class="modal fade" id="fileViewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="fileViewTitle">File Viewer</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center" id="fileViewArea">
                <!-- File content will be displayed here -->
            </div>
            <div class="modal-footer">
                <a href="#" id="downloadFileBtn" class="btn btn-outline-primary" download>
                    <i class="ti ti-download me-1"></i>Download
                </a>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Group info offcanvas -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="groupInfo" aria-labelledby="groupInfoLabel">
    <div class="offcanvas-header">
        <h5 id="groupInfoLabel">Group Information</h5>
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body">
        <div id="groupDetails" class="mb-3"></div>
        <h6>Members</h6>
        <ul id="membersList" class="list-group"></ul>
        <button id="addMemberButton" class="btn btn-sm btn-primary mt-3">Add Member</button>
    </div>
</div>

<!-- Add Member modal -->
<div class="modal fade" id="addMemberModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Member</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <select id="memberSelect" class="form-select" style="width:100%"></select>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" id="confirmAddMember" class="btn btn-primary">Add</button>
            </div>
        </div>
    </div>
</div>

<!-- New Chat modal -->
<div class="modal fade" id="newChatModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">New Chat</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="text" id="newChatSearch" class="form-control" placeholder="Search name or number">
                <div id="newChatList" class="mt-3" style="max-height: 50vh; overflow-y: auto;"></div>
                <div id="selectedInfo" class="mt-2 small text-muted"></div>
            </div>
            <div class="modal-footer">
                <input type="text" id="newGroupName" class="form-control mb-2" placeholder="Group name" style="display:none;">
                <!-- Group type: Private (group) or Public -->
                <select id="newGroupType" class="form-select mb-2" style="display:none;">
                    <option value="group">Private group</option>
                    <option value="public">Public group</option>
                </select>
                <button type="button" id="confirmNewChatBtn" class="btn btn-primary" disabled>Start</button>
            </div>
        </div>
    </div>
</div>

<!-- Toast container for alerts -->
<div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1080;">
    <!-- Toasts will be dynamically inserted here -->
</div>

@endsection

@section('script')
    <!-- Include Pusher client library for realtime updates -->
    <script src="https://js.pusher.com/7.2/pusher.min.js"></script>
    <!-- Include Enhanced Chat functionality via Vite -->
    @vite(['resources/js/pages/enhanced-chat.js'])
<script>
    (function () {
        // Pusher/Echo integration variables
        let pusher = null;
        let channel = null;
        let activeConversationType = null;
        const authUserId = @json(auth()->id());
        let activeConversationId = null;
        let nextMessagesUrl = null;
        let loadingOlder = false;
        let hasMore = true;
        let currentTheme = @json(optional(auth()->user())->chat_theme ?? 'light');
        // Variables for advanced messaging
        // When replying to a message, this holds the message ID.  If null, no reply is active.
        let replyToMessageId = null;
        // When forwarding a message, this holds the message ID.  If null, not forwarding.
        let forwardMessageId = null;
        // Selected user IDs for starting a new chat (direct or group)
        let selectedChatUsers = [];
        // Cache of available users returned from the server for new chat selection
        let availableUsers = [];
        
        // Make authUserId globally available for enhanced chat
        window.authUserId = authUserId;

        // Connection stability tracking
        let isProcessingMessage = false;
        let lastProcessedMessageId = null;
        
        // Real-time support: temporarily disabled to fix disconnection issue
        const ENABLE_REALTIME = false;
        const DEBUG_REALTIME = true;
        function debugLog(msg, data = null) {
            if (DEBUG_REALTIME) {
                console.log('[Chat Debug]', msg, data || '');
            }
        }

        // Connection status management
        function updateConnectionStatus(status) {
            const statusContainer = document.getElementById('connectionStatus');
            const connected = document.getElementById('statusConnected');
            const connecting = document.getElementById('statusConnecting');
            const disconnected = document.getElementById('statusDisconnected');
            
            if (statusContainer) {
                statusContainer.style.display = 'block';
                
                // Hide all status indicators
                connected.style.display = 'none';
                connecting.style.display = 'none';
                disconnected.style.display = 'none';
                
                // Show appropriate status
                switch (status) {
                    case 'connected':
                        connected.style.display = 'inline-block';
                        break;
                    case 'connecting':
                        connecting.style.display = 'inline-block';
                        break;
                    case 'disconnected':
                        disconnected.style.display = 'inline-block';
                        break;
                }
            }
        }

        // Initialise after DOM ready
        document.addEventListener('DOMContentLoaded', () => {
            applyTheme(currentTheme);
            loadConversations();
            bindEvents();
            
            // Initialize real-time functionality only if enabled
            if (ENABLE_REALTIME) {
                setupPusher();
                debugLog('Chat initialized with real-time support');
            } else {
                debugLog('Chat initialized without real-time support (polling mode)');
            }
            
            // Expose functions globally for enhanced chat
            window.loadMessages = loadMessages;
            window.loadConversations = loadConversations;
            window.showToast = showToast;
            
            // Set up periodic refresh fallback for better real-time experience
            setInterval(() => {
                if (activeConversationId && document.visibilityState === 'visible') {
                    // If real-time is disabled, refresh messages more frequently
                    if (!ENABLE_REALTIME) {
                        loadMessages(activeConversationId);
                    }
                    // Silently refresh conversations to sync latest data
                    loadConversations();
                    debugLog('Periodic refresh executed');
                }
            }, ENABLE_REALTIME ? 30000 : 3000); // 3 seconds when polling, 30 seconds with real-time
        });

        function applyTheme(theme) {
            const body = document.body;
            ['theme-light','theme-dark','theme-blue','theme-green'].forEach(cls => body.classList.remove(cls));
            body.classList.add('theme-' + theme);
        }

        function toggleTheme() {
            // cycle through available themes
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
            document.getElementById('themeToggle').addEventListener('click', toggleTheme);
            document.getElementById('sendBtn').addEventListener('click', sendMessage);
            // Handle Enter key for sending messages
            const msgInput = document.getElementById('messageInput');
            msgInput.addEventListener('keypress', (e) => {
                if (e.key === 'Enter' && !e.shiftKey) {
                    e.preventDefault();
                    sendMessage();
                }
            });
            // Listen for input to trigger mention suggestions
            msgInput.addEventListener('input', handleMentionInput);
            // Hide suggestions when input loses focus
            msgInput.addEventListener('blur', hideMentionSuggestions);
            // Attachment menu events.  Users select whether to attach photos/videos or documents.
            document.getElementById('attachPhotos').addEventListener('click', function (e) {
                e.preventDefault();
                const fileInput = document.getElementById('fileInput');
                fileInput.accept = 'image/*,video/*';
                fileInput.click();
            });
            document.getElementById('attachDocument').addEventListener('click', function (e) {
                e.preventDefault();
                const fileInput = document.getElementById('fileInput');
                // Accept common document formats and archives
                fileInput.accept = '.pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.zip,.rar,.txt';
                fileInput.click();
            });
            document.getElementById('fileInput').addEventListener('change', handleFileSelected);
            document.getElementById('sendFileBtn').addEventListener('click', sendAttachment);
            document.getElementById('groupInfoBtn').addEventListener('click', showGroupInfo);
            // Toggle message search overlay
            document.getElementById('messageSearchBtn').addEventListener('click', function () {
                toggleMessageSearch();
            });
            // Listen to search input changes
            document.getElementById('messageSearchInput').addEventListener('input', function () {
                performMessageSearch();
            });
            document.getElementById('addMemberButton').addEventListener('click', showAddMemberModal);
            document.getElementById('confirmAddMember').addEventListener('click', addMember);
            document.getElementById('contactSearch').addEventListener('input', filterConversations);
            // Infinite scroll: load older messages when scrolled to top
            document.getElementById('messageList').addEventListener('scroll', function () {
                const el = this;
                if (el.scrollTop <= 50 && nextMessagesUrl && !loadingOlder) {
                    loadOlderMessages();
                }
            });

            // New chat button opens the new chat modal
            document.getElementById('newChatBtn').addEventListener('click', openNewChat);
            // Search within the new chat modal
            document.getElementById('newChatSearch').addEventListener('input', searchNewChat);
            // Confirm creation or starting a new chat
            document.getElementById('confirmNewChatBtn').addEventListener('click', confirmNewChat);
            // Cancel reply action
            document.getElementById('cancelReplyBtn').addEventListener('click', cancelReply);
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
         * Display a toast message at the bottom right of the page.
         * Type can be 'warning', 'success', 'danger', etc.
         */
        function showToast(message, type = 'warning') {
            const container = document.querySelector('.toast-container');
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
            const resp = await fetch('/chat/conversations', { headers: { 'Accept': 'application/json' } });
            const conversations = await resp.json();
            renderConversations(conversations);
        }

        function renderConversations(items) {
            const listEl = document.getElementById('conversationList');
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
            // Track the type of conversation for mention suggestions (direct vs group)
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
            chatTitle.textContent = conversation.title || ('Conversation #' + conversation.id);
            // Set subtitle if available (for group participants list)
            const chatSubtitle = document.getElementById('chatSubtitle');
            if (conversation.subtitle) {
                chatSubtitle.textContent = conversation.subtitle;
                chatSubtitle.classList.remove('d-none');
            } else {
                chatSubtitle.textContent = '';
                chatSubtitle.classList.add('d-none');
            }
            // Update avatar source and online/offline indicator.  Remove any
            // previous online/offline classes then apply based on direct conv.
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
            // Subscribe to realtime events for this conversation if Pusher is enabled
            subscribeToConversation(activeConversationId);
            // Clear messages and load first page
            const listEl = document.getElementById('messageList');
            listEl.innerHTML = '';
            loadMessages();
            // Load pinned messages for this conversation
            loadPinnedMessages();
        }

        async function loadMessages() {
            if (!activeConversationId) return;
            const resp = await fetch(`/chat/conversations/${activeConversationId}/messages`, { headers: { 'Accept': 'application/json' } });
            const data = await resp.json();
            nextMessagesUrl = data.next_page_url || data.next_page_url; // fallback for Laravel pagination
            const msgs = Array.isArray(data.data) ? data.data : data;
            renderMessages(msgs.reverse(), false);
            // Mark messages as read once loaded
            markMessagesAsRead(msgs);
            // Scroll to bottom after initial load
            const el = document.getElementById('messageList');
            el.scrollTop = el.scrollHeight;
            hasMore = !!nextMessagesUrl;
        }

        async function loadOlderMessages() {
            if (!nextMessagesUrl || loadingOlder) return;
            loadingOlder = true;
            const messageListEl = document.getElementById('messageList');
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
            } finally {
                loadingOlder = false;
            }
        }

        function renderMessages(messages, prepend = false) {
            const listEl = document.getElementById('messageList');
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
         * Linkify user mentions in a message body.  Replaces raw @tokens with
         * anchor tags that include the mentioned user's ID and type so the
         * front‑end can handle clicking on them to open a private chat.  The
         * input HTML should already be escaped via escapeHtml() to prevent
         * XSS.  Only user mentions are linkified; other entity mentions are
         * left as plain text.
         * @param {string} html The escaped message body
         * @param {Array} mentions Array of mention objects (from msg.mentions)
         * @returns {string} The HTML with anchor tags inserted
         */
        function linkifyMentions(html, mentions) {
            let result = html;
            if (mentions && Array.isArray(mentions)) {
                mentions.forEach(m => {
                    if (m.mentioned_type === 'user') {
                        // Use raw_token (e.g. @username) as the search pattern.  Escape
                        // regex special characters so RegExp replacement is safe.
                        const raw = m.raw_token;
                        // Skip if raw token is empty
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
         * Convert bytes to human‑readable format (e.g. KB, MB).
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
                // If replying to another message, show a small snippet at the top
                if (msg.parent) {
                    const replyDiv = document.createElement('div');
                    replyDiv.className = 'reply-snippet d-flex align-items-start';
                    // Add a thumbnail if the parent has an image attachment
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
                    // clicking on reply snippet navigates to original message
                    replyDiv.style.cursor = 'pointer';
                    replyDiv.addEventListener('click', function () {
                        if (msg.parent && msg.parent.id) {
                            goToMessage(msg.parent.id);
                        }
                    });
                    bubble.appendChild(replyDiv);
                }
                // attachments (image/file)
                if (msg.attachments && msg.attachments.length > 0) {
                    const att = msg.attachments[0];
                    if (att.mime && att.mime.startsWith('image/')) {
                        const img = document.createElement('img');
                        img.src = att.url || (att.disk === 'public' ? '/storage/' + att.path_or_url : att.path_or_url);
                        img.className = 'wa-img mb-1';
                        // Click to view full image in modal instead of new tab
                        img.style.cursor = 'pointer';
                        img.addEventListener('click', (e) => {
                            e.preventDefault();
                            if (window.chatApp && window.chatApp.showImageModal) {
                                window.chatApp.showImageModal(img.src);
                            } else {
                                // Fallback to new tab if enhanced chat not available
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
                // message body
                if (msg.body) {
                    const textEl = document.createElement('div');
                    textEl.className = 'wa-text';
                    // Escape the body to prevent HTML injection
                    let html = escapeHtml(msg.body);
                    // Replace mentions with clickable links
                    html = linkifyMentions(html, msg.mentions || []);
                    textEl.innerHTML = html;
                    bubble.appendChild(textEl);
                }
                // Reaction summary row (if any reactions exist)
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
                        // Highlight if this user reacted with this emoji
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
            // If the message is pinned, show a pin icon before the time
            if (msg.pinned_at) {
                const pin = document.createElement('i');
                pin.className = 'ti ti-pin pinned-icon';
                meta.appendChild(pin);
            }
            // Time element with click handler for read receipts
            const timeSpan = document.createElement('span');
            timeSpan.textContent = new Date(msg.created_at).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
            // Only show read-by popup for messages sent by the authenticated user
            if (msg.user_id == authUserId) {
                timeSpan.style.cursor = 'pointer';
                timeSpan.addEventListener('click', function (e) {
                    e.stopPropagation();
                    showReadByPopup(msg, timeSpan);
                });
            }
            meta.appendChild(timeSpan);
            // Status icon: only show for messages sent by current user
            if (msg.user_id == authUserId) {
                const statusSpan = document.createElement('span');
                statusSpan.className = 'status-icon';
                statusSpan.title = getMessageStatusText(msg);
                
                // Determine message status based on reads
                let readCount = 0;
                let deliveredCount = 0;
                if (msg.reads && Array.isArray(msg.reads)) {
                    readCount = msg.reads.filter(r => r.user_id !== authUserId).length;
                    deliveredCount = msg.reads.length; // All reads indicate delivery
                }
                
                // Show appropriate status icons
                if (readCount > 0) {
                    // Message has been read by others
                    statusSpan.innerHTML = '<i class="ti ti-checks text-primary"></i>';
                    statusSpan.classList.add('read');
                    statusSpan.title = `Read by ${readCount} user(s)`;
                } else if (deliveredCount > 0 || msg.created_at) {
                    // Message delivered but not read
                    statusSpan.innerHTML = '<i class="ti ti-check-check text-muted"></i>';
                    statusSpan.classList.add('delivered');
                    statusSpan.title = 'Delivered';
                } else {
                    // Message sent
                    statusSpan.innerHTML = '<i class="ti ti-check text-muted"></i>';
                    statusSpan.classList.add('sent');
                    statusSpan.title = 'Sent';
                }
                
                meta.appendChild(statusSpan);
            }
            bubble.appendChild(meta);
            wrapper.appendChild(bubble);

            // Message actions dropdown (context menu)
            const actionsDiv = document.createElement('div');
            actionsDiv.className = 'dropdown message-menu';
            const btn = document.createElement('button');
            btn.className = 'message-action-btn';
            btn.innerHTML = '<i class="ti ti-dots"></i>';
            btn.setAttribute('type', 'button');
            btn.setAttribute('data-bs-toggle', 'dropdown');
            // Position the action button inside the bubble: for your own messages it appears at top right,
            // for others' messages at top left.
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
            // Determine if this message is starred and pinned
            const isStarred = msg.stars && msg.stars.some(s => s.user_id === authUserId);
            const isPinned = !!msg.pinned_at;
            // Build action items including pin/unpin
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
            // Divider before reactions
            const divider = document.createElement('hr');
            divider.className = 'dropdown-divider m-0';
            menu.appendChild(divider);
            // Reaction row at bottom of menu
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

        async function sendMessage() {
            const input = document.getElementById('messageInput');
            const body = input.value.trim();
            if (!activeConversationId) {
                showToast('Select a conversation first', 'warning');
                return;
            }
            if (!body) {
                return;
            }
            
            debugLog('Sending message:', { body, conversationId: activeConversationId });
            
            // Clear input immediately for better UX
            input.value = '';
            
            try {
                // Temporarily disable message processing to prevent conflicts
                isProcessingMessage = true;
                
                // Build payload, including reply or forward info
                const payload = { body: body };
                if (replyToMessageId) {
                    payload.parent_id = replyToMessageId;
                }
                if (forwardMessageId) {
                    payload.forwarded_from_id = forwardMessageId;
                }
                
                const resp = await fetch(`/chat/conversations/${activeConversationId}/messages`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify(payload)
                });

                if (!resp.ok) {
                    throw new Error('Failed to send message');
                }

                const msg = await resp.json();
                debugLog('Message sent successfully:', msg);
                
                // Set last processed message to prevent duplicate from real-time event
                lastProcessedMessageId = msg.id;
                
                // Append the new message immediately (real-time will handle others)
                renderMessages([msg], false);
                
                // Scroll to bottom
                const listEl = document.getElementById('messageList');
                if (listEl) {
                    listEl.scrollTop = listEl.scrollHeight;
                }
                
                // Use throttled conversation list refresh
                throttledLoadConversations();

                // If we were replying, clear the reply state and hide the preview
                if (replyToMessageId) {
                    replyToMessageId = null;
                    const replyBar = document.getElementById('replyBar');
                    if (replyBar) replyBar.style.display = 'none';
                }
                
                // If we were forwarding, clear the forward state
                if (forwardMessageId) {
                    forwardMessageId = null;
                }
            } catch (err) {
                console.error(err);
            } finally {
                // Reset processing flag after a short delay
                setTimeout(() => {
                    isProcessingMessage = false;
                }, 500);
            }
        }

        let selectedFile = null;
        // Hold ID of message pending deletion confirmation
        let deletingMessageId = null;

        function handleFileSelected(e) {
            const file = e.target.files[0];
            if (!file) return;
            selectedFile = file;
            const previewArea = document.getElementById('previewArea');
            previewArea.innerHTML = '';
            // Display preview
            if (file.type.startsWith('image/')) {
                const img = document.createElement('img');
                img.className = 'img-fluid rounded';
                img.src = URL.createObjectURL(file);
                previewArea.appendChild(img);
            } else if (file.type === 'application/pdf') {
                previewArea.innerHTML = `<p>PDF: ${file.name}</p>`;
            } else {
                previewArea.innerHTML = `<p>File: ${file.name}</p>`;
            }
            document.getElementById('captionInput').value = '';
            const modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('previewModal'));
            modal.show();
        }

        async function sendAttachment() {
            if (!selectedFile) return;
            if (!activeConversationId) {
                showToast('Select a conversation first', 'warning');
                return;
            }
            const formData = new FormData();
            formData.append('file', selectedFile);
            const caption = document.getElementById('captionInput').value;
            if (caption) formData.append('body', caption);
            try {
                const resp = await fetch(`/chat/conversations/${activeConversationId}/attachments`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: formData
                });
                const msg = await resp.json();
                renderMessages([msg], false);
                const listEl = document.getElementById('messageList');
                listEl.scrollTop = listEl.scrollHeight;
                loadConversations();
            } catch (err) {
                console.error(err);
            } finally {
                const modal = bootstrap.Modal.getInstance(document.getElementById('previewModal'));
                modal.hide();
                document.getElementById('fileInput').value = '';
                selectedFile = null;
            }
        }

        async function showGroupInfo() {
            if (!activeConversationId) return;
            const offcanvasEl = document.getElementById('groupInfo');
            const offcanvas = bootstrap.Offcanvas.getOrCreateInstance(offcanvasEl);
            offcanvas.show();
            // Fetch group details
            try {
                const resp = await fetch('/chat/groups', { headers: { 'Accept': 'application/json' } });
                const groups = await resp.json();
                const conv = groups.find(g => g.id === activeConversationId);
                if (!conv) {
                    document.getElementById('groupDetails').innerHTML = '<p>Not a group chat.</p>';
                    document.getElementById('membersList').innerHTML = '';
                    document.getElementById('addMemberButton').style.display = 'none';
                    return;
                }
                // Build group details with photo and description. Allow editing only for owner/admin.
                const detailsEl = document.getElementById('groupDetails');
                const authPart = conv.participants.find(p => p.user_id === authUserId);
                const isAdmin = authPart && ['owner','admin'].includes(authPart.role);
                let html = '';
                // Group photo and file input
                html += '<div class="text-center mb-3">';
                const photoUrl = conv.photo_path ? ('/storage/' + conv.photo_path) : '/images/groups/group-placeholder.png';
                html += `<img src="${photoUrl}" alt="Group Photo" id="groupPhoto" class="rounded-circle mb-2" style="width:80px;height:80px;object-fit:cover;">`;
                if (isAdmin) {
                    html += '<input type="file" id="groupPhotoInput" class="form-control form-control-sm mt-1">';
                }
                html += '</div>';
                // Group name
                html += '<div class="mb-2">';
                if (isAdmin) {
                    html += '<label class="form-label small">Group name</label>';
                    html += `<input type="text" id="groupNameInput" class="form-control" value="${conv.title || ''}">`;
                } else {
                    html += `<strong>Name:</strong> ${conv.title || ('Group #' + conv.id)}`;
                }
                html += '</div>';
                // Group description
                html += '<div class="mb-2">';
                if (isAdmin) {
                    html += '<label class="form-label small">Description</label>';
                    html += `<textarea id="groupDescInput" class="form-control" rows="2">${conv.description ? conv.description : ''}</textarea>`;
                } else {
                    html += `<strong>Description:</strong> ${conv.description ? conv.description : ''}`;
                }
                html += '</div>';
                if (isAdmin) {
                    html += '<button type="button" id="saveGroupDetails" class="btn btn-primary btn-sm">Save changes</button>';
                }
                detailsEl.innerHTML = html;
                if (isAdmin) {
                    // attach save handler
                    document.getElementById('saveGroupDetails').addEventListener('click', updateGroupDetails);
                }
                // Render members list
                const list = document.getElementById('membersList');
                list.innerHTML = '';
                conv.participants.forEach(part => {
                    const li = document.createElement('li');
                    li.className = 'list-group-item d-flex align-items-center justify-content-between';
                    const info = document.createElement('div');
                    info.className = 'd-flex align-items-center';
                    const img = document.createElement('img');
                    img.className = 'wa-member-avatar';
                    img.src = part.user.photo ? '/storage/' + part.user.photo : '/images/users/user-1.jpg';
                    const nameSpan = document.createElement('span');
                    nameSpan.textContent = part.user.full_name;
                    info.appendChild(img);
                    info.appendChild(nameSpan);
                    li.appendChild(info);
                    // remove button only if current user is owner/admin and not the same user
                    if (isAdmin && part.user_id !== authUserId) {
                        const removeBtn = document.createElement('button');
                        removeBtn.className = 'btn btn-sm btn-outline-danger';
                        removeBtn.textContent = 'Remove';
                        removeBtn.addEventListener('click', () => removeMember(conv.id, part.id));
                        li.appendChild(removeBtn);
                    }
                    list.appendChild(li);
                });
                // show add member button for owner/admin
                document.getElementById('addMemberButton').style.display = isAdmin ? 'block' : 'none';
            } catch (err) {
                console.error(err);
            }
        }

        async function removeMember(conversationId, participantId) {
            if (!confirm('Remove this member?')) return;
            try {
                await fetch(`/chat/conversations/${conversationId}/participants/${participantId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    }
                });
                showGroupInfo();
            } catch (err) {
                console.error(err);
            }
        }

        function showAddMemberModal() {
            // Fetch available users for selection
            fetch('/chat/users', { headers: { 'Accept': 'application/json' } })
                .then(res => res.json())
                .then(users => {
                    const select = document.getElementById('memberSelect');
                    select.innerHTML = '';
                    users.forEach(user => {
                        const option = document.createElement('option');
                        option.value = user.id;
                        option.textContent = user.full_name;
                        select.appendChild(option);
                    });
                    bootstrap.Modal.getOrCreateInstance(document.getElementById('addMemberModal')).show();
                });
        }

        async function addMember() {
            const select = document.getElementById('memberSelect');
            const userId = select.value;
            if (!userId) return;
            try {
                await fetch(`/chat/conversations/${activeConversationId}/participants`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ user_id: userId })
                });
                bootstrap.Modal.getInstance(document.getElementById('addMemberModal')).hide();
                showGroupInfo();
            } catch (err) {
                console.error(err);
            }
        }

        /**
         * Update group details (name, description, photo). Triggered from the group info offcanvas.
         */
        async function updateGroupDetails() {
            if (!activeConversationId) return;
            const nameInput = document.getElementById('groupNameInput');
            const descInput = document.getElementById('groupDescInput');
            const photoInput = document.getElementById('groupPhotoInput');
            const formData = new FormData();
            formData.append('title', nameInput ? nameInput.value.trim() : '');
            if (descInput) formData.append('description', descInput.value.trim());
            if (photoInput && photoInput.files && photoInput.files[0]) {
                formData.append('photo', photoInput.files[0]);
            }
            // Use POST with _method=PUT for file uploads
            formData.append('_method', 'PUT');
            try {
                const resp = await fetch(`/chat/conversations/${activeConversationId}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    body: formData
                });
                const json = await resp.json();
                if (json && json.success) {
                    showToast('Group updated successfully', 'success');
                    // Refresh conversation list and group info
                    await loadConversations();
                    showGroupInfo();
                } else {
                    showToast('Failed to update group', 'danger');
                }
            } catch (err) {
                console.error(err);
                showToast('Failed to update group', 'danger');
            }
        }

        /**
         * Handle conversation-level actions (mute, archive, etc.).
         * Accepts the conversation item (with its data) and an action string.
         */
        async function handleConversationAction(item, action) {
            const id = item.id;
            let url = '';
            let method = 'POST';
            switch (action) {
                case 'markUnread':
                    url = `/chat/conversations/${id}/mark-unread`;
                    break;
                case 'pin':
                    url = `/chat/conversations/${id}/pin`;
                    break;
                case 'unpin':
                    url = `/chat/conversations/${id}/unpin`;
                    break;
                case 'mute':
                    url = `/chat/conversations/${id}/mute`;
                    break;
                case 'unmute':
                    url = `/chat/conversations/${id}/unmute`;
                    break;
                case 'archive':
                    url = `/chat/conversations/${id}/archive`;
                    break;
                case 'unarchive':
                    url = `/chat/conversations/${id}/unarchive`;
                    break;
                case 'clear':
                    url = `/chat/conversations/${id}/clear`;
                    break;
                case 'delete':
                    url = `/chat/conversations/${id}`;
                    method = 'DELETE';
                    if (!confirm('Delete this conversation?')) {
                        return;
                    }
                    break;
                default:
                    return;
            }
            try {
                await fetch(url, {
                    method: method,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    }
                });
                // refresh conversation list after change
                loadConversations();
            } catch (err) {
                console.error(err);
            }
        }

        /**
         * Mark an array of messages as read.  Sends a POST request for each
         * message that is not authored by the current user and that the
         * current user has not already read.  This helps drive delivery
         * status updates and read receipts.
         * @param {Array} msgs Array of message objects
         */
        function markMessagesAsRead(msgs) {
            if (!Array.isArray(msgs)) return;
            msgs.forEach(msg => {
                if (!msg) return;
                // Only mark messages authored by others as read
                if (msg.user_id == authUserId) return;
                // If reads are loaded and include the current user, skip
                if (msg.reads && msg.reads.some(r => r.user_id == authUserId)) return;
                fetch(`/chat/messages/${msg.id}/read`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    }
                }).catch(() => {});
            });
        }

        /**
         * Display a popup listing users who have read a message.  The popup
         * appears near the clicked timestamp/status element.
         * @param {Object} msg The message object
         * @param {HTMLElement} anchorEl The element to position the popup near
         */
        async function showReadByPopup(msg, anchorEl) {
            // Remove existing popups
            document.querySelectorAll('.read-by-popup').forEach(p => p.remove());
            try {
                const resp = await fetch(`/chat/messages/${msg.id}/reads`, { headers: { 'Accept': 'application/json' } });
                const reads = await resp.json();
                
                // Build enhanced popup
                const popup = document.createElement('div');
                popup.className = 'read-by-popup enhanced';
                
                // Header with stats
                const header = document.createElement('div');
                header.className = 'popup-header d-flex justify-content-between align-items-center mb-2';
                
                const title = document.createElement('h6');
                title.className = 'mb-0';
                title.textContent = 'Message Status';
                
                const stats = document.createElement('span');
                stats.className = 'badge bg-secondary';
                stats.textContent = `${reads.length} read(s)`;
                
                header.appendChild(title);
                header.appendChild(stats);
                popup.appendChild(header);
                
                if (!reads || reads.length === 0) {
                    const noReads = document.createElement('div');
                    noReads.className = 'text-muted small';
                    noReads.textContent = 'Not read yet';
                    popup.appendChild(noReads);
                } else {
                    // Delivery info
                    const deliveryInfo = document.createElement('div');
                    deliveryInfo.className = 'delivery-info mb-3';
                    deliveryInfo.innerHTML = `<small class="text-muted"><i class="ti ti-truck me-1"></i>Delivered to ${reads.length} recipient(s)</small>`;
                    popup.appendChild(deliveryInfo);
                    
                    // Read by list
                    const readTitle = document.createElement('div');
                    readTitle.className = 'fw-semibold mb-2';
                    readTitle.innerHTML = '<i class="ti ti-eye me-1"></i>Read by:';
                    popup.appendChild(readTitle);
                    
                    const list = document.createElement('div');
                    list.className = 'read-by-list';
                    
                    reads.forEach(item => {
                        const readItem = document.createElement('div');
                        readItem.className = 'd-flex align-items-center mb-2';
                        
                        // Avatar
                        const img = document.createElement('img');
                        img.className = 'read-by-avatar me-2';
                        img.src = item.user && item.user.photo ? '/storage/' + item.user.photo : '/images/users/user-1.jpg';
                        img.width = 28;
                        img.height = 28;
                        
                        // User info
                        const userInfo = document.createElement('div');
                        userInfo.className = 'flex-grow-1';
                        
                        const name = document.createElement('div');
                        name.className = 'fw-medium';
                        name.textContent = item.user ? item.user.full_name : 'Unknown User';
                        
                        const timestamp = document.createElement('div');
                        timestamp.className = 'text-muted small';
                        const date = new Date(item.seen_at);
                        const isToday = date.toDateString() === new Date().toDateString();
                        const timeString = isToday 
                            ? date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })
                            : date.toLocaleDateString() + ' ' + date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
                        timestamp.textContent = timeString;
                        
                        userInfo.appendChild(name);
                        userInfo.appendChild(timestamp);
                        
                        // Read status icon
                        const statusIcon = document.createElement('div');
                        statusIcon.innerHTML = '<i class="ti ti-check-check text-primary"></i>';
                        
                        readItem.appendChild(img);
                        readItem.appendChild(userInfo);
                        readItem.appendChild(statusIcon);
                        list.appendChild(readItem);
                    });
                    
                    popup.appendChild(list);
                }
                
                document.body.appendChild(popup);
                
                // Position popup relative to anchor
                const rect = anchorEl.getBoundingClientRect();
                const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
                const scrollLeft = window.pageXOffset || document.documentElement.scrollLeft;
                
                // Smart positioning
                const popupRect = popup.getBoundingClientRect();
                const viewportWidth = window.innerWidth;
                const viewportHeight = window.innerHeight;
                
                let left = rect.left + scrollLeft - popupRect.width + anchorEl.offsetWidth;
                let top = rect.bottom + scrollTop + 6;
                
                // Adjust if popup goes off screen
                if (left < 10) left = 10;
                if (left + popupRect.width > viewportWidth - 10) left = viewportWidth - popupRect.width - 10;
                if (top + popupRect.height > viewportHeight + scrollTop - 10) {
                    top = rect.top + scrollTop - popupRect.height - 6;
                }
                
                popup.style.top = top + 'px';
                popup.style.left = left + 'px';
                
                // Dismiss on click outside
                const hide = (ev) => {
                    if (!popup.contains(ev.target) && ev.target !== anchorEl) {
                        popup.remove();
                        document.removeEventListener('click', hide);
                    }
                };
                setTimeout(() => {
                    document.addEventListener('click', hide);
                }, 0);
            } catch (err) {
                console.error(err);
            }
        }

        /**
         * Load pinned messages for the active conversation and render them.
         */
        async function loadPinnedMessages() {
            if (!activeConversationId) return;
            try {
                const resp = await fetch(`/chat/conversations/${activeConversationId}/pinned`, { headers: { 'Accept': 'application/json' } });
            const pinnedResp = await resp.json();
            // Some Laravel responses wrap data inside a "data" property.  Normalize to an array.
            const pinnedList = Array.isArray(pinnedResp) ? pinnedResp : (pinnedResp.data || []);
            renderPinnedMessages(pinnedList);
            } catch (err) {
                console.error(err);
            }
        }

        /**
         * Render pinned messages section.  Shows a list of pinned messages with
         * snippet and actions to unpin or go to the original message.
         * @param {Array} pinned Array of pinned message objects
         */
        function renderPinnedMessages(pinned) {
            const container = document.getElementById('pinnedMessages');
            container.innerHTML = '';
            if (!pinned || pinned.length === 0) {
                container.classList.add('d-none');
                return;
            }
            container.classList.remove('d-none');
            // Title
            const title = document.createElement('div');
            title.className = 'wa-pinned-title';
            title.textContent = 'Pinned messages';
            container.appendChild(title);
            pinned.forEach(msg => {
                const row = document.createElement('div');
                row.className = 'wa-pinned-item';
                // snippet: if image attach show [image], else body truncated
                let snippet = '';
                if (msg.attachments && msg.attachments.length > 0) {
                    const att = msg.attachments[0];
                    if (att.mime && att.mime.startsWith('image/')) {
                        snippet = '[Image]';
                    } else {
                        snippet = '[File]';
                    }
                }
                if (msg.body) {
                    snippet = snippet ? (snippet + ' ' + msg.body) : msg.body;
                }
                if (snippet.length > 30) snippet = snippet.substring(0, 30) + '…';
                const span = document.createElement('span');
                span.textContent = snippet;
                row.appendChild(span);
                // actions
                const actions = document.createElement('div');
                actions.className = 'pinned-actions d-flex align-items-center gap-1';
                // unpin button
                const btnUnpin = document.createElement('button');
                btnUnpin.innerHTML = '<i class="ti ti-pin"></i>';
                btnUnpin.title = 'Unpin';
                btnUnpin.addEventListener('click', (e) => {
                    e.stopPropagation();
                    unpinMessage(msg.id);
                });
                actions.appendChild(btnUnpin);
                // go to message button
                const btnGo = document.createElement('button');
                btnGo.innerHTML = '<i class="ti ti-arrow-right"></i>';
                btnGo.title = 'Go to message';
                btnGo.addEventListener('click', (e) => {
                    e.stopPropagation();
                    goToMessage(msg.id);
                });
                actions.appendChild(btnGo);
                row.appendChild(actions);
                container.appendChild(row);
            });
        }

        /**
         * Pin a message by ID.  On success reload pinned messages.
         */
        async function pinMessage(id) {
            try {
                await fetch(`/chat/messages/${id}/pin`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    }
                });
                await loadPinnedMessages();
                // Reload messages to update pinned icon on bubbles
                await loadMessages();
            } catch (err) {
                console.error(err);
            }
        }

        /**
         * Unpin a message by ID.  On success reload pinned messages.
         */
        async function unpinMessage(id) {
            try {
                await fetch(`/chat/messages/${id}/unpin`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    }
                });
                await loadPinnedMessages();
                // Reload messages to update pinned icon on bubbles
                await loadMessages();
            } catch (err) {
                console.error(err);
            }
        }

        /**
         * Scroll to a specific message in the message list and briefly highlight it.
         * @param {Number} msgId The ID of the message to scroll to
         */
        function goToMessage(msgId) {
            const el = document.getElementById('msg-' + msgId);
            if (!el) return;
            const list = document.getElementById('messageList');
            // Compute top position relative to the message list container
            const top = el.offsetTop - list.offsetTop - 20;
            list.scrollTo({ top: top, behavior: 'smooth' });
            // Highlight
            el.classList.add('highlight');
            setTimeout(() => {
                el.classList.remove('highlight');
            }, 1500);
        }

        /**
         * Initialize the Pusher client and subscribe to conversation channels.
         * This allows the chat UI to update in real‑time without needing
         * a page refresh.  Requires Pusher API credentials to be configured
         * in the Laravel broadcasting settings.
         */
        function setupPusher() {
            try {
                if (typeof Pusher === 'undefined') {
                    debugLog('Pusher library not loaded');
                    return false;
                }
                if (!pusher) {
                    const key = '{{ config('broadcasting.connections.pusher.key') }}';
                    const cluster = '{{ config('broadcasting.connections.pusher.options.cluster') }}';
                    
                    debugLog('Initializing Pusher', { key: key, cluster: cluster });
                    
                    // Fallback if config values are not available
                    if (!key || key.includes('pusher') || !key.length) {
                        debugLog('Invalid Pusher configuration');
                        return false;
                    }
                    
                    pusher = new Pusher(key, {
                        cluster: cluster || 'ap2',
                        encrypted: true,
                        authEndpoint: '/broadcasting/auth',
                        auth: {
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            }
                        },
                        // Add connection limits and timeouts
                        enabledTransports: ['ws', 'flash'],
                        disabledTransports: ['sockjs'],
                        activityTimeout: 60000,
                        pongTimeout: 30000
                    });
                    
                    // Add connection event listeners with error protection
                    pusher.connection.bind('connecting', function() {
                        debugLog('Pusher connecting...');
                        updateConnectionStatus('connecting');
                    });
                    
                    pusher.connection.bind('connected', function() {
                        debugLog('Pusher connected successfully');
                        updateConnectionStatus('connected');
                    });
                    
                    pusher.connection.bind('disconnected', function() {
                        debugLog('Pusher disconnected');
                        updateConnectionStatus('disconnected');
                    });
                    
                    pusher.connection.bind('failed', function(err) {
                        console.error('Pusher connection failed:', err);
                        updateConnectionStatus('disconnected');
                    });
                    
                    pusher.connection.bind('unavailable', function() {
                        debugLog('Pusher unavailable');
                        updateConnectionStatus('disconnected');
                    });
                    
                    pusher.connection.bind('error', function(err) {
                        console.error('Pusher connection error:', err);
                        updateConnectionStatus('disconnected');
                    });
                }
                return true;
            } catch (ex) {
                console.error('Pusher init failed', ex);
                return false;
            }
        }

        /**
         * Subscribe to the private channel for a conversation.  Whenever
         * events are broadcast on this channel (message sent, updated,
         * deleted or reactions), the UI is updated accordingly.  If a
         * previous channel subscription exists it is first unsubscribed.
         * @param {Number} convId
         */
        function subscribeToConversation(convId) {
            // Skip real-time subscription if disabled
            if (!ENABLE_REALTIME) {
                debugLog('Real-time disabled, skipping subscription');
                return;
            }
            
            // Initialize pusher if needed
            const pusherReady = setupPusher();
            if (!pusherReady || !pusher) {
                debugLog('Cannot subscribe - Pusher not ready');
                return;
            }
            
            // Unsubscribe from any existing channel
            if (channel) {
                try {
                    pusher.unsubscribe(channel.name);
                    debugLog('Unsubscribed from previous channel:', channel.name);
                } catch (e) { /* ignore */ }
            }
            
            const channelName = 'private-conversation.' + convId;
            debugLog('Subscribing to channel:', channelName);
            
            channel = pusher.subscribe(channelName);
            
            // Add subscription success/error handlers
            channel.bind('pusher:subscription_succeeded', function() {
                debugLog('Successfully subscribed to channel:', channelName);
            });
            
            channel.bind('pusher:subscription_error', function(err) {
                console.error('Subscription error:', err);
            });
            // Listen for new messages
            channel.bind('message.sent', function (data) {
                try {
                    debugLog('Received message.sent event:', data);
                    const msg = data.message;
                    
                    // Prevent processing same message multiple times
                    if (isProcessingMessage || (lastProcessedMessageId && lastProcessedMessageId === msg.id)) {
                        debugLog('Skipping duplicate message processing:', msg.id);
                        return;
                    }
                    
                    isProcessingMessage = true;
                    lastProcessedMessageId = msg.id;
                    
                    // If the message belongs to the active conversation
                    if (msg.conversation_id == activeConversationId) {
                        debugLog('Message for active conversation:', msg.id);
                        // Avoid rendering duplicates of your own messages (they are already appended)
                        if (msg.user_id !== authUserId) {
                            debugLog('Rendering new message from other user');
                            renderMessages([msg], false);
                            // Scroll to bottom when someone else sends a new message
                            const el = document.getElementById('messageList');
                            if (el) {
                                el.scrollTop = el.scrollHeight;
                            }
                            
                            // Show notification for new message
                            showToast('New message received', 'success');
                        } else {
                            debugLog('Skipping own message to avoid duplicate');
                        }
                    } else {
                        debugLog('Message for different conversation:', msg.conversation_id);
                    }
                    
                    // Use throttled conversation list refresh to prevent excessive calls
                    throttledLoadConversations();
                    
                } catch (error) {
                    console.error('Error processing message.sent event:', error);
                } finally {
                    // Reset processing flag after a short delay
                    setTimeout(() => {
                        isProcessingMessage = false;
                    }, 500);
                }
            });
            // Listen for message updates (edits)
            channel.bind('message.updated', function (data) {
                const msg = data.message;
                if (msg.conversation_id == activeConversationId) {
                    // Reload messages for simplicity
                    loadMessages();
                } else {
                    loadConversations();
                }
            });
            // Listen for message deletion
            channel.bind('message.deleted', function (data) {
                const id = data.message_id;
                const el = document.getElementById('msg-' + id);
                if (el) {
                    el.remove();
                }
                // Also reload pinned messages in case a pinned message was deleted
                loadPinnedMessages();
                loadConversations();
            });
            // Listen for reaction additions
            channel.bind('message.reaction.added', function (data) {
                // Reload messages to update reaction counts
                if (data.message_id) {
                    loadMessages();
                }
            });
            // Listen for reaction removals
            channel.bind('message.reaction.removed', function (data) {
                if (data.message_id) {
                    loadMessages();
                }
            });

            // Listen for read receipt events.  Whenever another participant
            // reads a message, reload messages to update status icons.
            channel.bind('message.read', function (data) {
                if (data && data.message_id) {
                    loadMessages();
                }
            });
        }
        /**
         * Open the new chat modal and load users for selection.
         */
        function openNewChat() {
            selectedChatUsers = [];
            document.getElementById('newGroupName').style.display = 'none';
            document.getElementById('newGroupName').value = '';
            const groupTypeSelectEl = document.getElementById('newGroupType');
            if (groupTypeSelectEl) {
                groupTypeSelectEl.style.display = 'none';
                groupTypeSelectEl.value = 'group';
            }
            document.getElementById('confirmNewChatBtn').disabled = true;
            document.getElementById('selectedInfo').textContent = '';
            fetch('/chat/users', { headers: { 'Accept': 'application/json' } })
                .then(res => res.json())
                .then(users => {
                    availableUsers = users;
                    renderNewChatList(users);
                    bootstrap.Modal.getOrCreateInstance(document.getElementById('newChatModal')).show();
                });
        }

        /**
         * Search within the new chat modal.
         */
        function searchNewChat() {
            const term = this.value.toLowerCase();
            const filtered = availableUsers.filter(u => u.full_name.toLowerCase().includes(term));
            renderNewChatList(filtered);
        }

        /**
         * Render the list of contacts in the new chat modal.
         */
        function renderNewChatList(users) {
            const container = document.getElementById('newChatList');
            container.innerHTML = '';
            users.forEach(user => {
                const row = document.createElement('div');
                row.className = 'd-flex align-items-center justify-content-between py-1 border-bottom';
                row.dataset.id = user.id;
                // Left part with avatar and name
                const info = document.createElement('div');
                info.className = 'd-flex align-items-center gap-2';
                const img = document.createElement('img');
                img.src = user.photo ? '/storage/' + user.photo : '/images/users/user-1.jpg';
                img.className = 'rounded-circle';
                img.width = 36;
                img.height = 36;
                const name = document.createElement('span');
                name.textContent = user.full_name;
                info.appendChild(img);
                info.appendChild(name);
                row.appendChild(info);
                // Mark selection by toggling selected class on click
                if (selectedChatUsers.includes(user.id)) {
                    row.classList.add('selected');
                }
                row.addEventListener('click', function () {
                    const uid = parseInt(this.dataset.id);
                    const idx = selectedChatUsers.indexOf(uid);
                    if (idx === -1) {
                        selectedChatUsers.push(uid);
                        this.classList.add('selected');
                    } else {
                        selectedChatUsers.splice(idx, 1);
                        this.classList.remove('selected');
                    }
                    updateNewChatUI();
                });
                container.appendChild(row);
            });
            // After rendering, update the UI to show group fields and selected info
            updateNewChatUI();
        }

        /**
         * Update the new chat modal UI depending on selected users count.
         */
        function updateNewChatUI() {
            const count = selectedChatUsers.length;
            const selectedInfo = document.getElementById('selectedInfo');
            const groupNameInput = document.getElementById('newGroupName');
            const groupTypeSelect = document.getElementById('newGroupType');
            const confirmBtn = document.getElementById('confirmNewChatBtn');
            if (count === 0) {
                selectedInfo.textContent = '';
                groupNameInput.style.display = 'none';
                groupTypeSelect.style.display = 'none';
                confirmBtn.disabled = true;
                confirmBtn.textContent = 'Start';
            } else if (count === 1) {
                const user = availableUsers.find(u => u.id === selectedChatUsers[0]);
                selectedInfo.textContent = 'Chat with ' + (user ? user.full_name : '...');
                groupNameInput.style.display = 'none';
                groupTypeSelect.style.display = 'none';
                confirmBtn.disabled = false;
                confirmBtn.textContent = 'Start';
            } else {
                selectedInfo.textContent = count + ' contacts selected';
                groupNameInput.style.display = 'block';
                groupNameInput.placeholder = 'Group name';
                groupTypeSelect.style.display = 'block';
                confirmBtn.disabled = false;
                confirmBtn.textContent = 'Create';
            }
        }

        /**
         * Confirm new chat or group creation.
         */
        async function confirmNewChat() {
            const count = selectedChatUsers.length;
            if (count === 0) return;
            const btn = document.getElementById('confirmNewChatBtn');
            btn.disabled = true;
            try {
                let response;
                if (count === 1) {
                    // direct conversation
                    const userId = selectedChatUsers[0];
                    response = await fetch('/chat/conversations/direct', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({ user_id: userId })
                    });
                } else {
                    // group conversation
                    const title = document.getElementById('newGroupName').value.trim() || 'New Group';
                    const type = document.getElementById('newGroupType').value || 'group';
                    response = await fetch('/chat/conversations', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({ title: title, user_ids: selectedChatUsers, type: type })
                    });
                }
                if (!response.ok) {
                    throw new Error('Request failed');
                }
                const data = await response.json();
                // If forwarding a message, send the forwarded message to the new conversation before opening
                if (forwardMessageId) {
                    try {
                        const convId = data.conversation_id || data.id || (data.conversation && data.conversation.id);
                        if (convId) {
                            await sendForwardedMessage(convId, forwardMessageId);
                        }
                    } catch (err) {
                        console.error(err);
                    } finally {
                        forwardMessageId = null;
                    }
                }
                // Hide modal and refresh list
                bootstrap.Modal.getInstance(document.getElementById('newChatModal')).hide();
                await loadConversations();
                if (data && (data.conversation_id || data.id)) {
                    const convId = data.conversation_id || data.id;
                    const conv = { id: convId };
                    openConversation(conv);
                }
            } catch (err) {
                console.error(err);
                showToast('Failed to start chat. Please try again.', 'danger');
            } finally {
                btn.disabled = false;
                selectedChatUsers = [];
            }
        }

        /**
         * Cancel the reply action and hide the preview.
         */
        function cancelReply() {
            replyToMessageId = null;
            document.getElementById('replyPreview').style.display = 'none';
        }

        /**
         * Show a delete confirmation bubble next to the specified message.
         */
        function showDeleteConfirm(messageId) {
            const msgEl = document.getElementById(`msg-${messageId}`);
            if (!msgEl) return;
            // Remove any existing confirmation bubbles
            document.querySelectorAll('.delete-confirm').forEach(el => el.remove());
            deletingMessageId = messageId;
            const div = document.createElement('div');
            div.className = 'delete-confirm';
            div.innerHTML = `<p>Delete this message for everyone?</p><div class="d-flex justify-content-end gap-2"><button class="btn btn-sm btn-danger">Delete</button><button class="btn btn-sm btn-light">Cancel</button></div>`;
            // Append to message container
            msgEl.appendChild(div);
            // Hook up handlers
            div.querySelector('.btn-danger').addEventListener('click', function () {
                deleteMessage(messageId);
                div.remove();
            });
            div.querySelector('.btn-light').addEventListener('click', function () {
                div.remove();
                deletingMessageId = null;
            });
        }

        /**
         * Delete a message by ID. Called after confirmation.
         */
        async function deleteMessage(messageId) {
            try {
                await fetch(`/chat/messages/${messageId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    }
                });
                // Remove from DOM
                document.getElementById(`msg-${messageId}`)?.remove();
                loadConversations();
            } catch (err) {
                console.error(err);
                showToast('Failed to delete message', 'danger');
            }
        }

        /**
         * Add a reaction to a message.
         */
        async function addReaction(messageId, emoji) {
            try {
                // When adding a reaction, first check if the current user has
                // already reacted with this emoji. If so, remove it instead.
                const msgEl = document.getElementById(`msg-${messageId}`);
                let already = false;
                if (msgEl) {
                    // Look for reaction summary counts; but to know if the user reacted,
                    // we can fetch from server. We will optimistically call remove
                    // and if server deletes nothing it will do nothing.
                    // call removeReaction directly: if remove returns success, UI will update.
                }
                // Try removing the reaction first.  The API returns a flag
                // indicating whether a reaction was actually deleted.  If
                // deleted === true, do not add it back; otherwise add it.
                const removeResp = await fetch(`/chat/messages/${messageId}/reactions/${encodeURIComponent(emoji)}`, {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });
                let removed = false;
                if (removeResp.ok) {
                    const resJson = await removeResp.json();
                    removed = resJson && resJson.deleted;
                }
                if (!removed) {
                    await fetch(`/chat/messages/${messageId}/reactions`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({ emoji: emoji })
                    });
                }
                updateReactionUI(messageId);
            } catch (err) {
                console.error(err);
            }
        }

        /**
         * Remove a reaction. Not used directly because addReaction handles toggle,
         * but kept for clarity and possible future use.
         */
        async function removeReaction(messageId, emoji) {
            try {
                await fetch(`/chat/messages/${messageId}/reactions/${encodeURIComponent(emoji)}`, {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });
                updateReactionUI(messageId);
            } catch (err) {
                console.error(err);
            }
        }

        /**
         * Refresh the reaction summary for a given message by fetching
         * aggregated counts from the server and updating the DOM.
         */
        async function updateReactionUI(messageId) {
            try {
                const resp = await fetch(`/chat/messages/${messageId}/reactions`, {
                    headers: { 'Accept': 'application/json' }
                });
                const data = await resp.json();
                const msgEl = document.getElementById(`msg-${messageId}`);
                if (!msgEl) return;
                const bubble = msgEl.querySelector('.wa-bubble');
                if (!bubble) return;
                // Remove any existing reaction summary
                const existing = bubble.querySelector('.reaction-summary');
                if (existing) existing.remove();
                if (!data || data.length === 0) return;
                // Build a summary from the counts returned by the endpoint
                const summary = document.createElement('div');
                summary.className = 'reaction-summary';
                data.forEach(item => {
                    const span = document.createElement('span');
                    span.textContent = `${item.emoji} ${item.count}`;
                    summary.appendChild(span);
                });
                // Insert summary above the timestamp (before last child)
                // Find meta element
                const metaEl = bubble.querySelector('.wa-meta');
                if (metaEl) {
                    bubble.insertBefore(summary, metaEl);
                } else {
                    bubble.appendChild(summary);
                }
            } catch (err) {
                console.error(err);
            }
        }

        /**
         * Send a forwarded message to a conversation.  This helper is
         * used when the user selects Forward from a message menu and then
         * chooses a conversation or creates a new one.  It posts the
         * forwarded_from_id payload to the server so that the back‑end can
         * duplicate the original message body and attachments.
         * @param {Number} convId The conversation ID to send to
         * @param {Number} originalId The original message ID being forwarded
         */
        async function sendForwardedMessage(convId, originalId) {
            if (!convId || !originalId) return;
            try {
                const resp = await fetch(`/chat/conversations/${convId}/messages`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ forwarded_from_id: originalId })
                });
                // If the request returns a message object, append it when forwarding within open conversation
                if (resp.ok) {
                    const msg = await resp.json();
                    if (msg && msg.conversation_id == activeConversationId) {
                        renderMessages([msg], false);
                        const listEl = document.getElementById('messageList');
                        listEl.scrollTop = listEl.scrollHeight;
                    }
                }
            } catch (err) {
                console.error(err);
            }
        }

        /**
         * Toggle the visibility of the message search overlay. When shown,
         * focuses the search input.
         */
        function toggleMessageSearch() {
            const overlay = document.getElementById('messageSearchOverlay');
            if (overlay.classList.contains('d-none')) {
                overlay.classList.remove('d-none');
                document.getElementById('messageSearchInput').value = '';
                document.getElementById('searchResults').innerHTML = '';
                document.getElementById('messageSearchInput').focus();
            } else {
                overlay.classList.add('d-none');
            }
        }

        /**
         * Perform a search for messages within the active conversation. Uses
         * the server-side search endpoint to retrieve up to 50 messages
         * matching the query in their body. Results are displayed in the
         * overlay, and clicking a result navigates to that message.
         */
        let searchTimeout;
        function performMessageSearch() {
            const query = document.getElementById('messageSearchInput').value.trim();
            const resultsContainer = document.getElementById('searchResults');
            // Clear any previous timer
            if (searchTimeout) clearTimeout(searchTimeout);
            // If query empty, clear results
            if (!query) {
                resultsContainer.innerHTML = '';
                return;
            }
            searchTimeout = setTimeout(async () => {
                if (!activeConversationId) return;
                try {
                    const resp = await fetch(`/chat/conversations/${activeConversationId}/messages/search?q=` + encodeURIComponent(query), {
                        headers: { 'Accept': 'application/json' }
                    });
                    const results = await resp.json();
                    renderSearchResults(results);
                } catch (err) {
                    console.error(err);
                }
            }, 300); // debounce 300ms
        }

        /**
         * Render search results in the overlay. Each result shows a snippet
         * of the message body and timestamp. Clicking a result scrolls to
         * the message and highlights it.
         * @param {Array} results Array of message objects
         */
        function renderSearchResults(results) {
            const container = document.getElementById('searchResults');
            container.innerHTML = '';
            if (!results || results.length === 0) {
                const noRes = document.createElement('div');
                noRes.textContent = 'No results';
                container.appendChild(noRes);
                return;
            }
            results.forEach(msg => {
                const row = document.createElement('div');
                let text = msg.body || '';
                if (text.length > 40) text = text.substring(0, 40) + '…';
                const time = new Date(msg.created_at).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
                row.innerHTML = `<div class="fw-semibold">${escapeHtml(text)}</div><div class="text-muted small">${time}</div>`;
                row.addEventListener('click', () => {
                    toggleMessageSearch();
                    // open conversation if not current? If different conv, ignore
                    goToMessage(msg.id);
                });
                container.appendChild(row);
            });
        }

        /**
         * Handle message-level actions like reply, copy, forward, star, delete.
         */
        function handleMessageAction(action, msg) {
            switch (action) {
                case 'reply':
                    replyToMessageId = msg.id;
                    // Show reply preview
                    const preview = document.getElementById('replyPreview');
                    const previewBody = document.getElementById('replyPreviewBody');
                    const sender = msg.user ? msg.user.full_name : '';
                    let bodyText = msg.body ? msg.body : '[media]';
                    if (bodyText.length > 40) bodyText = bodyText.substring(0, 40) + '…';
                    previewBody.innerHTML = `<strong>${sender}</strong><br>${escapeHtml(bodyText)}`;
                    preview.style.display = 'block';
                    break;
                case 'copy':
                    if (msg.body) {
                        navigator.clipboard.writeText(msg.body).catch(() => {});
                    }
                    break;
                case 'forward':
                    forwardMessageId = msg.id;
                    openNewChat();
                    break;
                case 'star':
                    fetch(`/chat/messages/${msg.id}/star`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json'
                        }
                    }).catch(() => {});
                    break;
                case 'unstar':
                    fetch(`/chat/messages/${msg.id}/star`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json'
                        }
                    }).catch(() => {});
                    break;
                case 'deleteForMe':
                    // Remove the message only for current user (front-end only)
                    const el = document.getElementById(`msg-${msg.id}`);
                    if (el) {
                        el.remove();
                    }
                    break;
                case 'deleteForAll':
                    // show a custom confirmation bubble instead of browser confirm
                    showDeleteConfirm(msg.id);
                    break;
                case 'pinMsg':
                    pinMessage(msg.id);
                    break;
                case 'unpinMsg':
                    unpinMessage(msg.id);
                    break;
                default:
                    break;
            }
        }

        /**
         * Handle mention input. Detects when the user types '@' and
         * shows a list of user suggestions filtered by the characters
         * typed after the '@'.  Selecting a user from the list inserts
         * the username into the message input.
         */
        function handleMentionInput(e) {
            const input = e.target;
            const val = input.value;
            const cursorPos = input.selectionStart;
            // Find the last '@' character before the cursor
            const atIndex = val.lastIndexOf('@', cursorPos - 1);
            if (atIndex === -1) {
                hideMentionSuggestions();
                return;
            }
            // Determine the substring after '@' up to the cursor
            const query = val.substring(atIndex + 1, cursorPos);
            // Do not show suggestions if user typed whitespace or punctuation immediately after '@'
            if (/\s|[.,!?]/.test(query)) {
                hideMentionSuggestions();
                return;
            }
            // Determine search string.  When query is empty (user just typed '@'), send an empty
            // search so the server returns a list of users.  Otherwise search for the query.
            const searchString = query.length === 0 ? '' : query;
            fetch('/chat/users?search=' + encodeURIComponent(searchString), { headers: { 'Accept': 'application/json' } })
                .then(res => res.json())
                .then(users => {
                    // Filter users whose username or name starts with the query (case‑insensitive).  If query is empty
                    // this returns all users up to the limit.
                    const lower = query.toLowerCase();
                    let matches = users.filter(u => {
                        if (lower.length === 0) return true;
                        return (u.username && u.username.toLowerCase().startsWith(lower)) ||
                               (u.full_name && u.full_name.toLowerCase().startsWith(lower));
                    });
                    matches = matches.slice(0, 8);
                    if (matches.length === 0) {
                        hideMentionSuggestions();
                        return;
                    }
                    showMentionSuggestions(matches, atIndex, cursorPos);
                })
                .catch(() => {
                    hideMentionSuggestions();
                });
        }

        /**
         * Display the mention suggestions dropdown.  Positions the dropdown
         * relative to the message input and populates it with users.  When
         * a suggestion is clicked, inserts the mention into the input field
         * replacing the query fragment.
         */
        function showMentionSuggestions(users, atIndex, cursorPos) {
            const dropdown = document.getElementById('mentionSuggestions');
            dropdown.innerHTML = '';
            // Clear existing items
            dropdown.innerHTML = '';
            const items = [];
            // If group chat, prepend an @everyone suggestion to mention all participants
            if (activeConversationType && activeConversationType !== 'direct') {
                items.push({ full_name: 'Everyone', username: 'everyone', photo: null, phone: null });
            }
            // Append user suggestions
            users.forEach(u => items.push(u));
            items.forEach(u => {
                const item = document.createElement('div');
                item.className = 'mention-item';
                // Avatar
                const img = document.createElement('img');
                img.src = u.photo ? ('/storage/' + u.photo) : '/images/users/user-1.jpg';
                item.appendChild(img);
                // Name and phone container
                const textWrap = document.createElement('div');
                textWrap.style.display = 'flex';
                textWrap.style.flexDirection = 'column';
                const nameSpan = document.createElement('span');
                nameSpan.textContent = u.full_name || u.username || 'Everyone';
                nameSpan.style.fontSize = '14px';
                nameSpan.style.fontWeight = '500';
                textWrap.appendChild(nameSpan);
                if (u.phone) {
                    const phoneSpan = document.createElement('span');
                    phoneSpan.textContent = u.phone;
                    phoneSpan.style.fontSize = '12px';
                    phoneSpan.style.color = 'var(--wa-muted)';
                    textWrap.appendChild(phoneSpan);
                }
                item.appendChild(textWrap);
                // Determine mention username. Use provided username if it's not an email; otherwise slugify full name.
                let mentionName = null;
                if (u.username && u.username.length > 0 && !u.username.includes('@')) {
                    mentionName = u.username;
                } else if (u.full_name) {
                    mentionName = u.full_name.toLowerCase().replace(/[^a-z0-9]+/g, '');
                } else {
                    mentionName = 'all';
                }
                item.dataset.username = mentionName;
                // Use mousedown to ensure insertion happens before input blur.
                // Also register click handler for safety on certain devices.
                const handler = function (e) {
                    e.preventDefault();
                    insertMention(this.dataset.username);
                };
                item.addEventListener('mousedown', handler);
                item.addEventListener('click', handler);
                dropdown.appendChild(item);
            });
            // Show the dropdown
            dropdown.style.display = 'block';
        }

        /**
         * Hide the mention suggestions dropdown.
         */
        function hideMentionSuggestions() {
            const dropdown = document.getElementById('mentionSuggestions');
            dropdown.style.display = 'none';
        }

        /**
         * Insert the selected username into the message input field at the
         * position of the last '@'.  Appends a trailing space for convenience.
         */
        function insertMention(username) {
            const input = document.getElementById('messageInput');
            const val = input.value;
            const cursorPos = input.selectionStart;
            const atIndex = val.lastIndexOf('@', cursorPos - 1);
            if (atIndex === -1) return;
            const before = val.substring(0, atIndex + 1);
            const after = val.substring(cursorPos);
            input.value = before + username + ' ' + after;
            const newPos = before.length + username.length + 1;
            input.focus();
            input.setSelectionRange(newPos, newPos);
            hideMentionSuggestions();
        }

        /**
         * Open or create a direct conversation with the specified user and load it
         * in the UI.  Uses the /chat/direct/{user} endpoint which returns
         * { conversation_id: id }.
         * @param {string|number} userId ID of the user to chat with
         */
        async function openDirectConversation(userId) {
            try {
                const resp = await fetch(`/chat/direct/${userId}`, {
                    headers: { 'Accept': 'application/json' }
                });
                const data = await resp.json();
                if (data && data.conversation_id) {
                    // Reload conversations to ensure the new direct chat appears
                    await loadConversations();
                    // Open the conversation
                    openConversation(data.conversation_id);
                }
            } catch (err) {
                console.error(err);
            }
        }

        // Delegate clicks on mention links to open direct chat
        document.getElementById('messageList').addEventListener('click', function (e) {
            const target = e.target;
            if (target && target.classList.contains('mention-link')) {
                e.preventDefault();
                const id = target.dataset.id;
                const type = target.dataset.type;
                if (type === 'user' && id) {
                    openDirectConversation(id);
                }
            }
        });
    })();
</script>

@vite(['resources/js/pages/enhanced-chat.js'])
@endsection