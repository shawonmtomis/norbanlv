/**
 * Enhanced Chat Module - NorbanLV
 * Features: Typing Indicator, Drag & Drop File Upload, File Preview Modal
 */

class EnhancedChatApp {
    constructor() {
        this.currentConversation = null;
        this.currentUser = null;
        this.typingTimeout = null;
        this.isTyping = false;
        this.typingUsers = new Set();
        this.selectedFile = null;
        
        this.init();
    }
    
    init() {
        this.setupEventListeners();
        this.setupFileUpload();
        this.setupDragAndDrop();
        this.setupTypingIndicator();
        this.loadUserData();
    }
    
    setCurrentConversation(conversationId) {
        this.currentConversation = conversationId;
        console.log('Enhanced chat: Active conversation set to', conversationId);
    }
    
    async loadUserData() {
        try {
            // Get current user from Laravel auth
            this.currentUser = window.authUserId || null;
        } catch (error) {
            console.error('Failed to load user data:', error);
        }
    }
    
    setupEventListeners() {
        // Send file button in preview modal
        document.getElementById('sendFileBtn')?.addEventListener('click', (e) => {
            e.preventDefault();
            this.sendSelectedFile();
        });
        
        // Message input for typing indicator
        const messageInput = document.getElementById('messageInput');
        if (messageInput) {
            messageInput.addEventListener('input', () => this.handleTyping());
            messageInput.addEventListener('keydown', (e) => {
                if (e.key === 'Enter') {
                    this.stopTyping();
                }
            });
        }
        
        // Image click handlers for modal preview
        document.addEventListener('click', (e) => {
            if (e.target.classList.contains('wa-img')) {
                e.preventDefault();
                e.stopPropagation();
                this.showImageModal(e.target.src);
            }
        });
    }
    
    setupFileUpload() {
        // Get modal instances
        const previewModalEl = document.getElementById('previewModal');
        const fileViewModalEl = document.getElementById('fileViewModal');
        
        if (previewModalEl) {
            this.previewModal = new bootstrap.Modal(previewModalEl);
        }
        
        if (fileViewModalEl) {
            this.fileViewModal = new bootstrap.Modal(fileViewModalEl);
        }
    }
    
    setupDragAndDrop() {
        const chatArea = document.querySelector('.wa-chat');
        const dropZone = document.getElementById('fileDropZone');
        
        if (!chatArea || !dropZone) return;
        
        this.dragCounter = 0; // Store as instance property
        this.dropZone = dropZone; // Store reference
        this.chatArea = chatArea;
        
        // Prevent default drag behaviors
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            chatArea.addEventListener(eventName, this.preventDefaults, false);
            document.body.addEventListener(eventName, this.preventDefaults, false);
        });
        
        // Highlight drop zone when item is dragged over it
        ['dragenter', 'dragover'].forEach(eventName => {
            chatArea.addEventListener(eventName, (e) => {
                this.dragCounter++;
                dropZone.style.display = 'flex';
                dropZone.classList.add('drag-over');
            }, false);
        });
        
        ['dragleave', 'drop'].forEach(eventName => {
            chatArea.addEventListener(eventName, (e) => {
                this.dragCounter--;
                if (this.dragCounter <= 0) {
                    this.hideDragZone();
                }
            }, false);
        });
        
        // Handle dropped files
        chatArea.addEventListener('drop', (e) => {
            const files = Array.from(e.dataTransfer.files);
            if (files.length > 0) {
                this.handleFileSelection(files);
                // Ensure drop zone is hidden after file selection
                setTimeout(() => this.hideDragZone(), 100);
            }
        }, false);
    }
    
    setupTypingIndicator() {
        // Typing indicator will be handled by the main chat functionality
        // This is just a placeholder for future Echo integration
    }
    
    handleTyping() {
        if (!this.currentConversation) return;
        
        // Send typing event to server
        fetch(`/chat/conversations/${this.currentConversation}/typing`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
            }
        }).catch(console.error);
        
        // Clear previous timeout
        if (this.typingTimeout) {
            clearTimeout(this.typingTimeout);
        }
        
        // Set typing status
        this.isTyping = true;
        
        // Stop typing after 3 seconds of inactivity
        this.typingTimeout = setTimeout(() => {
            this.stopTyping();
        }, 3000);
    }
    
    stopTyping() {
        this.isTyping = false;
        if (this.typingTimeout) {
            clearTimeout(this.typingTimeout);
            this.typingTimeout = null;
        }
    }
    
    preventDefaults(e) {
        e.preventDefault();
        e.stopPropagation();
    }
    
    hideDragZone() {
        this.dragCounter = 0;
        if (this.dropZone) {
            this.dropZone.style.display = 'none';
            this.dropZone.classList.remove('drag-over');
        }
    }
    
    handleFileSelection(files) {
        if (files.length === 1) {
            this.previewSingleFile(files[0]);
        } else {
            // For multiple files, preview the first one
            this.previewSingleFile(files[0]);
        }
        
        // Hide drop zone immediately after selection
        this.hideDragZone();
    }
    
    previewSingleFile(file) {
        const previewArea = document.getElementById('previewArea');
        const fileInfo = document.getElementById('fileInfo');
        const captionInput = document.getElementById('captionInput');
        
        if (!previewArea || !this.previewModal) return;
        
        // Store selected file - No size limit check
        this.selectedFile = file;
        
        // Clear previous content
        previewArea.innerHTML = '';
        if (captionInput) captionInput.value = '';
        
        // Show file information
        if (fileInfo) {
            fileInfo.innerHTML = `<strong>File:</strong> ${file.name}<br><strong>Size:</strong> ${this.formatFileSize(file.size)}<br><strong>Type:</strong> ${file.type || 'Unknown'}`;
        }
        
        // Preview based on file type
        if (file.type.startsWith('image/')) {
            const img = document.createElement('img');
            img.src = URL.createObjectURL(file);
            img.className = 'img-fluid rounded';
            img.style.maxHeight = '400px';
            previewArea.appendChild(img);
        } else if (file.type.startsWith('video/')) {
            const video = document.createElement('video');
            video.src = URL.createObjectURL(file);
            video.controls = true;
            video.className = 'img-fluid rounded';
            video.style.maxHeight = '400px';
            previewArea.appendChild(video);
        } else {
            // Show file icon for other file types
            const icon = this.getFileIcon(file);
            previewArea.innerHTML = `<div class="text-center"><div class="file-icon"><i class="${icon}"></i></div><p class="mb-0 mt-2">${file.name}</p><p class="text-muted small">${this.formatFileSize(file.size)}</p></div>`;
        }
        
        // Show the preview modal
        this.previewModal.show();
    }
    
    showImageModal(imageUrl) {
        const fileViewArea = document.getElementById('fileViewArea');
        const fileViewTitle = document.getElementById('fileViewTitle');
        const downloadBtn = document.getElementById('downloadFileBtn');
        
        if (!fileViewArea || !this.fileViewModal) return;
        
        // Set modal title
        if (fileViewTitle) {
            fileViewTitle.textContent = 'Image Preview';
        }
        
        // Show image in modal
        fileViewArea.innerHTML = `<img src="${imageUrl}" class="img-fluid" style="max-height: 70vh;">`;
        
        // Set download link
        if (downloadBtn) {
            downloadBtn.href = imageUrl;
        }
        
        // Show the modal
        this.fileViewModal.show();
    }
    
    async sendSelectedFile() {
        if (!this.selectedFile || !this.currentConversation) {
            console.error('No file selected or no active conversation');
            this.showNotification('Please select a conversation and file first', 'error');
            return;
        }
        
        const formData = new FormData();
        formData.append('file', this.selectedFile);
        
        const caption = document.getElementById('captionInput')?.value.trim();
        if (caption) {
            formData.append('body', caption); // Use 'body' as per backend expectation
        }
        
        const sendBtn = document.getElementById('sendFileBtn');
        const originalText = sendBtn?.innerHTML;
        
        if (sendBtn) {
            sendBtn.disabled = true;
            sendBtn.innerHTML = '<i class="ti ti-loader ti-spin me-1"></i>Sending...';
        }
        
        try {
            // Use the correct endpoint from MessageController
            const response = await fetch(`/chat/conversations/${this.currentConversation}/attachments`, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
                }
            });
            
            if (response.ok) {
                const result = await response.json();
                
                console.log('File uploaded successfully:', result);
                
                // Hide drag zone immediately
                this.hideDragZone();
                
                // Hide modal
                this.previewModal.hide();
                
                // Reset file input and selection
                const fileInput = document.getElementById('fileInput');
                if (fileInput) fileInput.value = '';
                this.selectedFile = null;
                
                // Clear caption
                const captionInput = document.getElementById('captionInput');
                if (captionInput) captionInput.value = '';
                
                // Force reload messages to show new file immediately
                if (window.loadMessages && typeof window.loadMessages === 'function') {
                    await window.loadMessages();
                } else {
                    // Fallback: reload conversation list
                    if (window.loadConversations && typeof window.loadConversations === 'function') {
                        window.loadConversations();
                    }
                }
                
                // Scroll to bottom with slight delay
                setTimeout(() => {
                    const messageList = document.getElementById('messageList');
                    if (messageList) {
                        messageList.scrollTop = messageList.scrollHeight;
                    }
                }, 200);
                
                this.showNotification('File sent successfully!', 'success');
            } else {
                const errorData = await response.json().catch(() => ({ error: 'Unknown error' }));
                throw new Error(errorData.message || 'Upload failed');
            }
        } catch (error) {
            console.error('File upload error:', error);
            this.showNotification(error.message || 'Failed to send file. Please try again.', 'error');
        } finally {
            if (sendBtn && originalText) {
                sendBtn.disabled = false;
                sendBtn.innerHTML = originalText;
            }
        }
    }
    
    // Utility Methods
    getFileIcon(file) {
        const mime = file.type || '';
        
        if (mime.includes('pdf')) return 'ti ti-file-type-pdf text-danger';
        if (mime.includes('word') || mime.includes('document')) return 'ti ti-file-type-doc text-primary';
        if (mime.includes('excel') || mime.includes('spreadsheet')) return 'ti ti-file-type-xls text-success';
        if (mime.includes('powerpoint') || mime.includes('presentation')) return 'ti ti-file-type-ppt text-warning';
        if (mime.includes('text')) return 'ti ti-file-text';
        if (mime.includes('zip') || mime.includes('rar')) return 'ti ti-file-zip';
        if (mime.includes('image')) return 'ti ti-photo text-info';
        if (mime.includes('video')) return 'ti ti-video text-purple';
        if (mime.includes('audio')) return 'ti ti-music text-warning';
        
        return 'ti ti-file';
    }
    
    formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }
    
    showNotification(message, type = 'info') {
        console.log(`[${type.toUpperCase()}] ${message}`);
        
        // Try to show toast notification if available
        if (window.showToast && typeof window.showToast === 'function') {
            const toastType = type === 'error' ? 'danger' : (type === 'success' ? 'success' : 'info');
            window.showToast(message, toastType);
        } else {
            // Fallback to console if toast not available
            console.log(`Notification: ${message}`);
        }
    }
}

// Initialize the enhanced chat app
let chatApp;

document.addEventListener('DOMContentLoaded', function() {
    // Wait a bit for main chat functions to be available
    setTimeout(() => {
        chatApp = new EnhancedChatApp();
        window.chatApp = chatApp;
        
        // Verify global functions availability
        if (typeof window.loadMessages === 'function') {
            console.log('Enhanced chat: loadMessages available');
        }
        if (typeof window.showToast === 'function') {
            console.log('Enhanced chat: showToast available');
        }
    }, 100);
});

// Export for module usage
if (typeof module !== 'undefined' && module.exports) {
    module.exports = EnhancedChatApp;
}