<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<style>
/* VISTA Premium Messenger Layout */
.chat-container {
    height: calc(100vh - 120px);
    display: flex;
    background: #fff;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
    overflow: hidden;
    border: 1px solid #e8edf5;
}

/* Sidebar Contacts */
.chat-sidebar {
    width: 320px;
    border-right: 1px solid #e8edf5;
    display: flex;
    flex-direction: column;
    background: #f8fafc;
    flex-shrink: 0;
}
.chat-sidebar-header {
    padding: 20px;
    background: #fff;
    border-bottom: 1px solid #e8edf5;
}
.chat-search-wrap {
    position: relative;
}
.chat-search-input {
    width: 100%;
    padding: 10px 16px 10px 40px;
    border-radius: 12px;
    border: 2px solid #e8edf5;
    background: #f8fafc;
    font-size: 0.88rem;
    font-weight: 500;
    transition: all 0.2s;
}
.chat-search-input:focus {
    border-color: #1565c0;
    background: #fff;
    outline: none;
    box-shadow: 0 0 0 4px rgba(21, 101, 192, 0.08);
}
.chat-search-icon {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: #94a3b8;
    font-size: 0.95rem;
}
.contacts-list {
    flex: 1;
    overflow-y: auto;
    padding: 10px 0;
}
.contact-item {
    display: flex;
    align-items: center;
    padding: 14px 20px;
    cursor: pointer;
    transition: all 0.2s;
    border-left: 4px solid transparent;
    user-select: none;
}
.contact-item:hover {
    background: #f1f5f9;
}
.contact-item.active {
    background: #eaf1ff;
    border-left-color: #1565c0;
}
.contact-avatar {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #fff;
    box-shadow: 0 3px 8px rgba(0,0,0,0.06);
    flex-shrink: 0;
}
.contact-avatar-placeholder {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    background: linear-gradient(135deg, #1565c0 0%, #0288d1 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-weight: 700;
    font-size: 1.1rem;
    box-shadow: 0 3px 8px rgba(21,101,192,0.15);
    flex-shrink: 0;
}
.contact-info {
    margin-left: 14px;
    flex: 1;
    min-width: 0;
}
.contact-name-row {
    display: flex;
    justify-content: space-between;
    align-items: baseline;
    margin-bottom: 2px;
}
.contact-name {
    font-weight: 700;
    font-size: 0.92rem;
    color: #1e293b;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.contact-time {
    font-size: 0.72rem;
    color: #94a3b8;
    font-weight: 500;
}
.contact-last-msg {
    font-size: 0.8rem;
    color: #64748b;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.contact-badges {
    display: flex;
    align-items: center;
    gap: 6px;
    margin-top: 4px;
}
.contact-branch-badge {
    font-size: 0.65rem;
    font-weight: 700;
    padding: 2px 8px;
    border-radius: 6px;
    background: #e2e8f0;
    color: #475569;
}
.contact-unread-badge {
    background: #ef4444;
    color: #fff;
    font-size: 0.7rem;
    font-weight: 700;
    min-width: 18px;
    height: 18px;
    border-radius: 9px;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0 5px;
    margin-left: auto;
}

/* Chat Pane */
.chat-pane {
    flex: 1;
    display: flex;
    flex-direction: column;
    background: #f8fafc;
    background-image: radial-gradient(#e2e8f0 1.2px, transparent 1.2px);
    background-size: 24px 24px;
    position: relative;
}

/* Empty State */
.chat-empty-state {
    flex: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    background: #fff;
    padding: 40px;
    text-align: center;
}
.chat-empty-icon-wrap {
    width: 90px;
    height: 90px;
    border-radius: 50%;
    background: #f0f6ff;
    color: #1565c0;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.5rem;
    margin-bottom: 24px;
    box-shadow: 0 10px 25px rgba(21, 101, 192, 0.08);
}

/* Active Chat Header */
.chat-pane-header {
    height: 72px;
    padding: 0 24px;
    background: #fff;
    border-bottom: 1px solid #e8edf5;
    display: flex;
    align-items: center;
    justify-content: space-between;
    box-shadow: 0 2px 10px rgba(0,0,0,0.02);
    z-index: 10;
}
.chat-back-btn {
    display: none;
    background: none;
    border: none;
    font-size: 1.3rem;
    color: #475569;
    margin-right: 12px;
    padding: 0;
}

/* Messages Area */
.messages-area {
    flex: 1;
    overflow-y: auto;
    padding: 24px;
    display: flex;
    flex-direction: column;
    gap: 16px;
}
.message-bubble-wrap {
    display: flex;
    flex-direction: column;
    max-width: 70%;
}
.message-bubble-wrap.self {
    align-self: flex-end;
    align-items: flex-end;
}
.message-bubble-wrap.other {
    align-self: flex-start;
    align-items: flex-start;
}
.message-bubble {
    padding: 12px 18px;
    border-radius: 18px;
    font-size: 0.88rem;
    line-height: 1.45;
    position: relative;
    word-break: break-word;
    box-shadow: 0 2px 5px rgba(0,0,0,0.03);
}
.message-bubble-wrap.self .message-bubble {
    background: linear-gradient(135deg, #1565c0 0%, #0d47a1 100%);
    color: #fff;
    border-bottom-right-radius: 4px;
}
.message-bubble-wrap.other .message-bubble {
    background: #fff;
    color: #1e293b;
    border-bottom-left-radius: 4px;
    border: 1px solid #e8edf5;
}
.message-time-meta {
    font-size: 0.68rem;
    margin-top: 4px;
    font-weight: 500;
}
.message-bubble-wrap.self .message-time-meta {
    color: #64748b;
}
.message-bubble-wrap.other .message-time-meta {
    color: #64748b;
}

/* Chat Date Separator */
.chat-date-separator {
    align-self: center;
    background: #e2e8f0;
    color: #475569;
    font-size: 0.72rem;
    font-weight: 700;
    padding: 4px 14px;
    border-radius: 12px;
    margin: 8px 0;
    letter-spacing: 0.03em;
}

/* Chat Input Wrapper */
.chat-input-wrapper {
    padding: 18px 24px;
    background: #fff;
    border-top: 1px solid #e8edf5;
    z-index: 10;
}
.chat-form {
    display: flex;
    gap: 12px;
    align-items: center;
}
.chat-input-box {
    flex: 1;
    border-radius: 14px;
    border: 2px solid #e8edf5;
    padding: 12px 18px;
    font-size: 0.88rem;
    font-weight: 500;
    background: #f8fafc;
    transition: all 0.2s;
}
.chat-input-box:focus {
    border-color: #1565c0;
    background: #fff;
    outline: none;
    box-shadow: 0 0 0 4px rgba(21, 101, 192, 0.08);
}
.chat-send-btn {
    width: 46px;
    height: 46px;
    border-radius: 14px;
    background: linear-gradient(135deg, #1565c0 0%, #0d47a1 100%);
    color: #fff;
    border: none;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.15rem;
    transition: all 0.2s;
    box-shadow: 0 4px 12px rgba(21, 101, 192, 0.2);
}
.chat-send-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(21, 101, 192, 0.3);
}
.chat-send-btn:active {
    transform: translateY(0);
}

/* Branch color variations */
.branch-admin { background: #fee2e2; color: #991b1b; }
.branch-staff { background: #e0f2fe; color: #075985; }
.branch-manager { background: #f3e8ff; color: #6b21a8; }
.branch-teknisi { background: #ecfdf5; color: #065f46; }

/* Responsive adjustments */
@media (max-width: 768px) {
    .chat-sidebar {
        width: 100%;
        display: flex;
    }
    .chat-pane {
        width: 100%;
        display: none;
        position: absolute;
        top: 0;
        left: 0;
        height: 100%;
        z-index: 100;
    }
    .chat-container.active-conversation .chat-sidebar {
        display: none;
    }
    .chat-container.active-conversation .chat-pane {
        display: flex;
    }
    .chat-pane-header .chat-back-btn {
        display: block;
    }
}
</style>

<div class="container mt-4 mb-4">
    <div class="chat-container" id="chatContainer">
        
        <!-- Sidebar Contacts Panel -->
        <div class="chat-sidebar">
            <div class="chat-sidebar-header">
                <h5 class="fw-bold mb-3 text-dark"><i class="bi bi-chat-dots-fill me-2 text-primary"></i>Chats</h5>
                <div class="chat-search-wrap">
                    <i class="bi bi-search chat-search-icon"></i>
                    <input type="text" id="contactSearch" class="chat-search-input" placeholder="Search contacts...">
                </div>
            </div>
            
            <div class="contacts-list" id="contactsList">
                <?php if (!empty($users) && is_array($users)): ?>
                    <?php foreach ($users as $u): ?>
                        <?php
                        $roleClass = 'branch-staff';
                        if ($u['role'] === 'admin') $roleClass = 'branch-admin';
                        elseif ($u['role'] === 'manager') $roleClass = 'branch-manager';
                        elseif ($u['role'] === 'teknisi') $roleClass = 'branch-teknisi';
                        ?>
                        <div class="contact-item" data-id="<?= $u['id_user'] ?>" data-name="<?= esc($u['username']) ?>" data-role="<?= esc($u['role']) ?>" data-branch="<?= esc($u['branch_name']) ?>" data-photo="<?= esc($u['photo'] ?: '') ?>">
                            <?php if (!empty($u['photo'])): ?>
                                <img src="/uploads/<?= esc($u['photo']) ?>" alt="Avatar" class="contact-avatar">
                            <?php else: ?>
                                <div class="contact-avatar-placeholder"><?= strtoupper(substr($u['username'], 0, 1)) ?></div>
                            <?php endif; ?>
                            
                            <div class="contact-info">
                                <div class="contact-name-row">
                                    <span class="contact-name"><?= esc($u['username']) ?></span>
                                    <span class="contact-time" id="lastMsgTime-<?= $u['id_user'] ?>">
                                        <?= !empty($u['last_message_time']) ? date('H:i', strtotime($u['last_message_time'])) : '' ?>
                                    </span>
                                </div>
                                <div class="contact-last-msg text-truncate" id="lastMsg-<?= $u['id_user'] ?>">
                                    <?= esc($u['last_message'] ?: 'No messages yet') ?>
                                </div>
                                <div class="contact-badges">
                                    <span class="contact-branch-badge <?= $roleClass ?>"><?= ucfirst(esc($u['role'])) ?></span>
                                    <span class="contact-branch-badge bg-light"><?= esc($u['branch_name']) ?></span>
                                    <span class="contact-unread-badge" id="unreadBadge-<?= $u['id_user'] ?>" style="<?= $u['unread_count'] > 0 ? '' : 'display: none;' ?>">
                                        <?= $u['unread_count'] ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="p-4 text-center text-muted">No contacts available.</div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Conversation Chat Pane -->
        <div class="chat-pane" id="chatPane">
            
            <!-- Empty Chat Welcome State -->
            <div class="chat-empty-state" id="chatEmptyState">
                <div class="chat-empty-icon-wrap">
                    <i class="bi bi-chat-left-dots-fill"></i>
                </div>
                <h4 class="fw-bold text-dark">VISTA Premium Chat</h4>
                <p class="text-muted" style="max-width: 320px; font-size: 0.88rem;">Select a technician, staff member, or manager from the contacts list to start messaging in real-time.</p>
            </div>
            
            <!-- Active Conversation Wrapper (hidden by default) -->
            <div id="activeChatWrap" class="d-flex flex-column h-100" style="display: none !important;">
                
                <!-- Active Header -->
                <div class="chat-pane-header">
                    <div class="d-flex align-items-center">
                        <button class="chat-back-btn" id="chatBackBtn"><i class="bi bi-chevron-left"></i></button>
                        <div id="activeAvatarArea">
                            <!-- Populated dynamically -->
                        </div>
                        <div class="ms-3">
                            <h6 class="fw-bold mb-0 text-dark" id="activeChatName">-</h6>
                            <span class="badge bg-light text-dark border mt-1" id="activeChatBranch" style="font-size: 0.65rem;">-</span>
                            <span class="badge ms-1" id="activeChatRole" style="font-size: 0.65rem;">-</span>
                        </div>
                    </div>
                </div>
                
                <!-- Messages Chronological Stream -->
                <div class="messages-area" id="messagesArea">
                    <!-- Populated dynamically -->
                </div>
                
                <!-- Input Message Bar -->
                <div class="chat-input-wrapper">
                    <form id="chatForm" class="chat-form">
                        <input type="hidden" id="activeReceiverId" name="receiver_id">
                        <input type="text" id="chatMessage" class="chat-input-box" placeholder="Type a message..." autocomplete="off" required>
                        <button type="submit" class="chat-send-btn">
                            <i class="bi bi-send-fill"></i>
                        </button>
                    </form>
                </div>
                
            </div>
            
        </div>
        
    </div>
</div>

<script>
let activeReceiverId = null;
let pollInterval = null;

$(document).ready(function() {
    
    // Select Contact
    $('.contact-item').on('click', function() {
        const contactId = $(this).data('id');
        const contactName = $(this).data('name');
        const contactBranch = $(this).data('branch');
        const contactRole = $(this).data('role');
        const contactPhoto = $(this).data('photo');
        
        // Update active class
        $('.contact-item').removeClass('active');
        $(this).addClass('active');
        
        // Show active chat container
        $('#chatContainer').addClass('active-conversation');
        $('#chatEmptyState').hide();
        $('#activeChatWrap').attr('style', 'display: flex !important;');
        
        // Set values in inputs & headers
        activeReceiverId = contactId;
        $('#activeReceiverId').val(contactId);
        $('#activeChatName').text(contactName);
        $('#activeChatBranch').text(contactBranch);
        
        // Setup role badge classes
        let roleBadgeClass = 'bg-info bg-opacity-10 text-info';
        if (contactRole === 'admin') roleBadgeClass = 'bg-danger bg-opacity-10 text-danger';
        else if (contactRole === 'manager') roleBadgeClass = 'bg-warning bg-opacity-10 text-dark';
        else if (contactRole === 'teknisi') roleBadgeClass = 'bg-success bg-opacity-10 text-success';
        
        $('#activeChatRole').removeClass().addClass('badge ' + roleBadgeClass + ' ms-1').text(contactRole.toUpperCase());
        
        // Load dynamic avatar in header
        const avatarArea = $('#activeAvatarArea');
        avatarArea.empty();
        if (contactPhoto) {
            avatarArea.append(`<img src="/uploads/${contactPhoto}" alt="Avatar" class="contact-avatar">`);
        } else {
            avatarArea.append(`<div class="contact-avatar-placeholder">${contactName.charAt(0).toUpperCase()}</div>`);
        }
        
        // Hide unread badge for this contact locally
        $(`#unreadBadge-${contactId}`).hide();
        
        // Clear message area and load chat history
        $('#messagesArea').html('<div class="text-center py-4 text-muted"><div class="spinner-border spinner-border-sm text-primary me-2"></div>Loading conversation...</div>');
        
        loadConversation(contactId);
        
        // Clear and restart polling interval
        if (pollInterval) clearInterval(pollInterval);
        pollInterval = setInterval(function() {
            loadConversation(contactId, true);
        }, 3000);
    });
    
    // Back Button on Mobile
    $('#chatBackBtn').on('click', function() {
        $('#chatContainer').removeClass('active-conversation');
        activeReceiverId = null;
        if (pollInterval) clearInterval(pollInterval);
    });
    
    // Send Message
    $('#chatForm').on('submit', function(e) {
        e.preventDefault();
        
        const messageText = $('#chatMessage').val().trim();
        if (!messageText || !activeReceiverId) return;
        
        // Disable input while sending
        $('#chatMessage').prop('disabled', true);
        
        $.ajax({
            url: '/chat/sendMessage',
            type: 'POST',
            data: {
                receiver_id: activeReceiverId,
                message: messageText,
                <?= csrf_token() ?>: '<?= csrf_hash() ?>'
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    $('#chatMessage').val('');
                    appendMessage(response.chat);
                    scrollToBottom();
                    
                    // Update contact list sidebar preview
                    $(`#lastMsg-${activeReceiverId}`).text(messageText);
                    const now = new Date();
                    const hours = String(now.getHours()).padStart(2, '0');
                    const minutes = String(now.getMinutes()).padStart(2, '0');
                    $(`#lastMsgTime-${activeReceiverId}`).text(`${hours}:${minutes}`);
                }
            },
            complete: function() {
                $('#chatMessage').prop('disabled', false).focus();
            }
        });
    });
    
    // Contact Search
    $('#contactSearch').on('keyup', function() {
        const query = $(this).val().toLowerCase();
        $('.contact-item').each(function() {
            const name = $(this).data('name').toLowerCase();
            const branch = $(this).data('branch').toLowerCase();
            const role = $(this).data('role').toLowerCase();
            
            if (name.includes(query) || branch.includes(query) || role.includes(query)) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });
    });
});

// Load Conversation Messages
function loadConversation(contactId, isPolling = false) {
    $.ajax({
        url: `/chat/getMessages/${contactId}`,
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.success && activeReceiverId === contactId) {
                const messageArea = $('#messagesArea');
                
                // If not polling, replace entire view. If polling, check if message count matches to prevent redundant renders.
                if (!isPolling || messageArea.find('.message-bubble-wrap').length !== response.messages.length) {
                    let html = '';
                    let lastDate = '';
                    
                    response.messages.forEach(msg => {
                        // Insert date separators
                        if (msg.date !== lastDate) {
                            html += `<div class="chat-date-separator">${msg.date}</div>`;
                            lastDate = msg.date;
                        }
                        
                        const selfClass = msg.is_self ? 'self' : 'other';
                        html += `
                            <div class="message-bubble-wrap ${selfClass}">
                                <div class="message-bubble">
                                    ${escapeHtml(msg.message)}
                                </div>
                                <div class="message-time-meta">${msg.time}</div>
                            </div>
                        `;
                    });
                    
                    messageArea.html(html);
                    scrollToBottom();
                }
            }
        }
    });
}

// Append a single message bubble dynamically
function appendMessage(msg) {
    const messageArea = $('#messagesArea');
    const selfClass = msg.is_self ? 'self' : 'other';
    const html = `
        <div class="message-bubble-wrap ${selfClass}">
            <div class="message-bubble">
                ${escapeHtml(msg.message)}
            </div>
            <div class="message-time-meta">${msg.time}</div>
        </div>
    `;
    messageArea.append(html);
}

// Helper to scroll to bottom of chat
function scrollToBottom() {
    const chatStream = document.getElementById('messagesArea');
    if (chatStream) {
        chatStream.scrollTop = chatStream.scrollHeight;
    }
}

// HTML escape helper
function escapeHtml(text) {
    const map = {
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    };
    return text.replace(/[&<>"']/g, function(m) { return map[m]; });
}
</script>

<?= $this->endSection() ?>
