@extends('frontend.layouts.master')

@section('title')
{{$settings->site_name}} || Messages
@endsection

@section('content')
<style>
    * {
        box-sizing: border-box;
    }

    body {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
        font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    #wsus__dashboard {
        padding: 40px 0 80px;
        background: transparent;
    }

    .dashboard_content {
        background: white;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.08);
        overflow: hidden;
        position: relative;
    }

    .dashboard-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 30px 40px;
        color: white;
        position: relative;
        overflow: hidden;
    }

    .dashboard-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 200px;
        height: 200px;
        background: rgba(255,255,255,0.1);
        border-radius: 50%;
        animation: pulse 4s infinite;
    }

    @keyframes pulse {
        0%, 100% { transform: scale(1); opacity: 0.7; }
        50% { transform: scale(1.1); opacity: 0.3; }
    }

    .dashboard-header h3 {
        font-size: 32px;
        font-weight: 700;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 15px;
        position: relative;
        z-index: 2;
    }

    .wsus__dashboard_review {
        padding: 0;
        height: 80vh;
    }

    /* Chat List Sidebar */
    .wsus__chatlist {
        background: #f8f9fa;
        border-radius: 0 0 0 20px;
        height: 100%;
        border-right: 1px solid #e9ecef;
    }

    .nav-pills {
        width: 100%;
        height: 100%;
        border: none !important;
        background: transparent !important;
    }

    .nav-pills h2 {
        color: #2c3e50;
        font-size: 20px;
        font-weight: 700;
        padding: 25px 20px 15px;
        margin: 0;
        border-bottom: 2px solid #e9ecef;
        background: white;
        text-align: center;
    }

    .wsus__chatlist_body {
        padding: 15px 0;
        height: calc(100% - 80px);
        overflow-y: auto;
        scrollbar-width: thin;
        scrollbar-color: rgba(102, 126, 234, 0.3) transparent;
    }

    .wsus__chatlist_body::-webkit-scrollbar {
        width: 4px;
    }

    .wsus__chatlist_body::-webkit-scrollbar-track {
        background: transparent;
    }

    .wsus__chatlist_body::-webkit-scrollbar-thumb {
        background: rgba(102, 126, 234, 0.3);
        border-radius: 2px;
    }

    .chat-user-profile {
        width: 100%;
        background: transparent !important;
        border: none !important;
        border-radius: 0 !important;
        padding: 15px 20px !important;
        margin: 0 !important;
        display: flex !important;
        align-items: center !important;
        gap: 15px !important;
        transition: all 0.3s ease !important;
        text-align: left !important;
        position: relative;
    }

    .chat-user-profile:hover {
        background: linear-gradient(135deg, #f0f2ff 0%, #e8ebff 100%) !important;
        transform: translateX(5px);
    }

    .chat-user-profile.active {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
        color: white !important;
        border-left: 4px solid #ffd700 !important;
    }

    .chat-user-profile.active .wsus_chat_list_text h4 {
        color: white !important;
    }

    .wsus_chat_list_img {
        position: relative;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        overflow: hidden;
        border: 2px solid #e9ecef;
        transition: all 0.3s ease;
        flex-shrink: 0;
    }

    .wsus_chat_list_img.msg-notification {
        border-color: #ff4757;
        animation: notification-pulse 1.5s infinite;
    }

    @keyframes notification-pulse {
        0%, 100% { 
            border-color: #ff4757;
            box-shadow: 0 0 0 0 rgba(255, 71, 87, 0.7);
        }
        50% { 
            box-shadow: 0 0 0 8px rgba(255, 71, 87, 0);
        }
    }

    .wsus_chat_list_img::after {
        content: '';
        position: absolute;
        top: -2px;
        right: -2px;
        width: 12px;
        height: 12px;
        background: #ff4757;
        border-radius: 50%;
        border: 2px solid white;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .wsus_chat_list_img.msg-notification::after {
        opacity: 1;
    }

    .wsus_chat_list_img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .wsus_chat_list_text {
        flex: 1;
        min-width: 0;
    }

    .wsus_chat_list_text h4 {
        margin: 0 0 5px 0;
        font-size: 16px;
        font-weight: 600;
        color: #2c3e50;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        transition: color 0.3s ease;
    }

    .last-message {
        font-size: 12px;
        color: #6c757d;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .message-time {
        font-size: 11px;
        color: #adb5bd;
        margin-top: 2px;
    }

    /* Chat Main Area */
    .wsus__chat_main_area {
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .tab-content {
        flex: 1;
        height: 100%;
    }

    .tab-pane {
        height: 100%;
    }

    #chat_box {
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .wsus__chat_area {
        height: 100%;
        display: flex;
        flex-direction: column;
        background: white;
    }

    /* Chat Header */
    .wsus__chat_area_header {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        padding: 20px 25px;
        border-bottom: 1px solid #dee2e6;
        display: flex;
        align-items: center;
        gap: 15px;
        flex-shrink: 0;
    }

    .wsus__chat_area_header h2 {
        margin: 0;
        font-size: 18px;
        font-weight: 700;
        color: #2c3e50;
        flex: 1;
    }

    .chat-status {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 12px;
        color: #6c757d;
    }

    .status-indicator {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #28a745;
        animation: online-pulse 2s infinite;
    }

    @keyframes online-pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.5; }
    }

    .chat-actions {
        display: flex;
        gap: 10px;
    }

    .chat-action-btn {
        width: 35px;
        height: 35px;
        border-radius: 50%;
        background: rgba(102, 126, 234, 0.1);
        color: #667eea;
        border: none;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .chat-action-btn:hover {
        background: #667eea;
        color: white;
        transform: scale(1.1);
    }

    /* Chat Messages Area */
    .wsus__chat_area_body {
        flex: 1;
        padding: 20px;
        overflow-y: auto;
        background: #fafbfc;
        scrollbar-width: thin;
        scrollbar-color: rgba(102, 126, 234, 0.3) transparent;
        min-height: 0;
    }

    .wsus__chat_area_body::-webkit-scrollbar {
        width: 6px;
    }

    .wsus__chat_area_body::-webkit-scrollbar-track {
        background: transparent;
    }

    .wsus__chat_area_body::-webkit-scrollbar-thumb {
        background: rgba(102, 126, 234, 0.3);
        border-radius: 3px;
    }

    /* Message Bubbles */
    .wsus__chat_single {
        display: flex;
        gap: 12px;
        margin-bottom: 20px;
        animation: messageSlideIn 0.3s ease-out;
    }

    @keyframes messageSlideIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .single_chat_2 {
        flex-direction: row-reverse;
    }

    .wsus__chat_single_img {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        overflow: hidden;
        border: 2px solid #e9ecef;
        flex-shrink: 0;
    }

    .wsus__chat_single_img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .wsus__chat_single_text {
        max-width: 70%;
        position: relative;
    }

    .wsus__chat_single_text p {
        background: white;
        padding: 12px 16px;
        border-radius: 20px 20px 20px 5px;
        margin: 0;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        word-wrap: break-word;
        line-height: 1.5;
        color: #2c3e50;
        position: relative;
    }

    .single_chat_2 .wsus__chat_single_text p {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 20px 20px 5px 20px;
        border: none;
    }

    .wsus__chat_single_text span {
        font-size: 11px;
        color: #adb5bd;
        margin-top: 5px;
        display: block;
        text-align: right;
    }

    .single_chat_2 .wsus__chat_single_text span {
        text-align: left;
    }

    /* Message Input Area */
    .wsus__chat_area_footer {
        background: white;
        padding: 20px 25px;
        border-top: 1px solid #e9ecef;
        flex-shrink: 0;
    }

    #message-form {
        display: flex;
        gap: 15px;
        align-items: center;
    }

    .message-box {
        flex: 1;
        padding: 12px 20px;
        border: 2px solid #e9ecef;
        border-radius: 25px;
        font-size: 14px;
        background: #f8f9fa;
        transition: all 0.3s ease;
        outline: none;
        resize: none;
        min-height: 45px;
        max-height: 120px;
    }

    .message-box:focus {
        border-color: #667eea;
        background: white;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    .send-button-container {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .send-button-container:hover {
        transform: scale(1.05);
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
    }

    .send-button-container:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none;
    }

    .send-button {
        color: white;
        font-size: 16px;
        border: none;
        background: none;
        cursor: pointer;
    }

    .attachment-btn {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: rgba(102, 126, 234, 0.1);
        color: #667eea;
        border: none;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .attachment-btn:hover {
        background: #667eea;
        color: white;
    }

    /* Empty State */
    .empty-chat-state {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        height: 100%;
        color: #6c757d;
        text-align: center;
        padding: 40px;
    }

    .empty-chat-state i {
        font-size: 80px;
        margin-bottom: 20px;
        color: #e9ecef;
    }

    .empty-chat-state h3 {
        font-size: 24px;
        margin-bottom: 10px;
        color: #495057;
    }

    .empty-chat-state p {
        font-size: 16px;
        max-width: 300px;
    }

    /* Typing Indicator */
    .typing-indicator {
        display: flex;
        gap: 12px;
        margin-bottom: 20px;
        opacity: 0;
        transform: translateY(10px);
        transition: all 0.3s ease;
    }

    .typing-indicator.show {
        opacity: 1;
        transform: translateY(0);
    }

    .typing-indicator .wsus__chat_single_text p {
        background: #e9ecef;
        color: #6c757d;
        padding: 12px 16px;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .typing-dots {
        display: flex;
        gap: 3px;
    }

    .typing-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #adb5bd;
        animation: typing 1.4s infinite;
    }

    .typing-dot:nth-child(2) {
        animation-delay: 0.2s;
    }

    .typing-dot:nth-child(3) {
        animation-delay: 0.4s;
    }

    @keyframes typing {
        0%, 60%, 100% {
            transform: translateY(0);
            opacity: 0.4;
        }
        30% {
            transform: translateY(-10px);
            opacity: 1;
        }
    }

    /* Message Status Icons */
    .message-status {
        position: absolute;
        bottom: 5px;
        right: 8px;
        font-size: 12px;
        color: rgba(255,255,255,0.7);
    }

    .message-status.sent {
        color: rgba(255,255,255,0.5);
    }

    .message-status.delivered {
        color: rgba(255,255,255,0.7);
    }

    .message-status.read {
        color: #4CAF50;
    }

    /* Mobile Responsiveness */
    @media (max-width: 768px) {
        .wsus__dashboard_review {
            height: 85vh;
        }

        .wsus__chatlist {
            position: absolute;
            left: -100%;
            width: 100%;
            z-index: 1000;
            transition: left 0.3s ease;
            background: white;
        }

        .wsus__chatlist.active {
            left: 0;
        }

        .mobile-chat-toggle {
            position: absolute;
            top: 20px;
            left: 20px;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #667eea;
            color: white;
            border: none;
            z-index: 1001;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .wsus__chat_area_header {
            padding: 15px 20px;
        }

        .wsus__chat_area_body {
            padding: 15px;
        }

        .wsus__chat_area_footer {
            padding: 15px 20px;
        }

        .wsus__chat_single_text {
            max-width: 85%;
        }
    }

    /* Loading States */
    .loading-messages {
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100px;
        color: #6c757d;
    }

    .loading-spinner {
        width: 20px;
        height: 20px;
        border: 2px solid #f3f3f3;
        border-top: 2px solid #667eea;
        border-radius: 50%;
        animation: spin 1s linear infinite;
        margin-right: 10px;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    /* Online Status */
    .user-online-status {
        position: relative;
    }

    .user-online-status::after {
        content: '';
        position: absolute;
        bottom: 2px;
        right: 2px;
        width: 12px;
        height: 12px;
        background: #28a745;
        border-radius: 50%;
        border: 2px solid white;
    }

    /* Custom Scrollbar for Chat List */
    .wsus__chatlist_body {
        scrollbar-width: thin;
        scrollbar-color: rgba(102, 126, 234, 0.3) transparent;
    }

    .wsus__chatlist_body::-webkit-scrollbar {
        width: 4px;
    }

    .wsus__chatlist_body::-webkit-scrollbar-track {
        background: transparent;
    }

    .wsus__chatlist_body::-webkit-scrollbar-thumb {
        background: rgba(102, 126, 234, 0.3);
        border-radius: 2px;
    }
</style>

<section id="wsus__dashboard">
    <div class="container">
        <div class="row">
            <div class="col-xl-3 col-xxl-3 col-lg-3"> 
                @include('frontend.dashboard.layouts.sidebar')
            </div>
            <div class="col-xl-9 col-xxl-9 col-lg-9">
                <div class="dashboard_content">
                    <!-- Dashboard Header -->
                    <div class="dashboard-header">
                        <h3><i class="fas fa-comments"></i> Messages</h3>
                    </div>

                    <div class="wsus__dashboard_review">
                        <div class="row h-100">
                            <div class="col-xl-4 col-md-5 h-100">
                                <!-- Mobile Chat Toggle -->
                                <button class="mobile-chat-toggle d-md-none" onclick="toggleChatList()">
                                    <i class="fas fa-users"></i>
                                </button>

                                <div class="wsus__chatlist d-flex align-items-start h-100" id="chatList">
                                    <div class="nav flex-column nav-pills me-3 w-100 h-100" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                                        <h2><i class="fas fa-store me-2"></i>Sellers</h2>
                                        <div class="wsus__chatlist_body">
                                            @forelse ($chatUsers as $chatUser)
                                            @php
                                                $unseenMessages = \App\Models\Chat::where(['sender_id' => $chatUser->receiverProfile->id, 'receiver_id' => auth()->user()->id, 'seen' => 0])->exists();
                                            @endphp
                                            <button class="nav-link chat-user-profile"
                                                data-id="{{ $chatUser->receiverProfile->id }}"
                                                data-name="{{ $chatUser->receiverProfile->name }}"
                                                data-image="{{ asset($chatUser->receiverProfile->image) }}"
                                                data-bs-toggle="pill"
                                                data-bs-target="#v-pills-home" 
                                                type="button" 
                                                role="tab"
                                                aria-controls="v-pills-home" 
                                                aria-selected="false">
                                                <div class="wsus_chat_list_img user-online-status {{ $unseenMessages ? 'msg-notification' : ''}}">
                                                    <img src="{{ asset($chatUser->receiverProfile->image) }}"
                                                        alt="{{ $chatUser->receiverProfile->name }}" 
                                                        class="img-fluid"
                                                        onerror="this.src='{{asset('frontend/images/default-user.png')}}'">
                                                </div>
                                                <div class="wsus_chat_list_text">
                                                    <h4>{{ $chatUser->receiverProfile->name }}</h4>
                                                    <div class="last-message">Click to start conversation</div>
                                                    <div class="message-time">Online</div>
                                                </div>
                                            </button>
                                            @empty
                                            <div class="empty-chat-state">
                                                <i class="fas fa-comments"></i>
                                                <h3>No Conversations</h3>
                                                <p>You haven't started any conversations yet.</p>
                                            </div>
                                            @endforelse
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-8 col-md-7 h-100">
                                <div class="wsus__chat_main_area h-100">
                                    <div class="tab-content h-100" id="v-pills-tabContent">
                                        <div class="tab-pane fade show active h-100" id="v-pills-home" role="tabpanel" aria-labelledby="v-pills-home-tab">
                                            <div id="chat_box" class="h-100">
                                                <div class="wsus__chat_area h-100">
                                                    <!-- Chat Header -->
                                                    <div class="wsus__chat_area_header">
                                                        <div class="chat-user-info">
                                                            <h2 id="chat-inbox-title">Select a conversation</h2>
                                                            <div class="chat-status">
                                                                <div class="status-indicator"></div>
                                                                <span>Online</span>
                                                            </div>
                                                        </div>
                                                        <div class="chat-actions">
                                                            <button class="chat-action-btn" title="Video Call">
                                                                <i class="fas fa-video"></i>
                                                            </button>
                                                            <button class="chat-action-btn" title="Voice Call">
                                                                <i class="fas fa-phone"></i>
                                                            </button>
                                                            <button class="chat-action-btn" title="More Options">
                                                                <i class="fas fa-ellipsis-v"></i>
                                                            </button>
                                                        </div>
                                                    </div>

                                                    <!-- Chat Messages -->
                                                    <div class="wsus__chat_area_body" data-inbox="" id="chatBody">
                                                        <div class="empty-chat-state">
                                                            <i class="fas fa-comment-dots"></i>
                                                            <h3>Start Messaging</h3>
                                                            <p>Select a seller from the list to start your conversation.</p>
                                                        </div>
                                                    </div>

                                                    <!-- Typing Indicator -->
                                                    <div class="typing-indicator" id="typingIndicator">
                                                        <div class="wsus__chat_single_img">
                                                            <img src="" alt="user" class="img-fluid">
                                                        </div>
                                                        <div class="wsus__chat_single_text">
                                                            <p>
                                                                <span class="typing-text">Typing</span>
                                                                <span class="typing-dots">
                                                                    <span class="typing-dot"></span>
                                                                    <span class="typing-dot"></span>
                                                                    <span class="typing-dot"></span>
                                                                </span>
                                                            </p>
                                                        </div>
                                                    </div>

                                                    <!-- Message Input -->
                                                    <div class="wsus__chat_area_footer">
                                                        <form id="message-form">
                                                            @csrf
                                                            <button type="button" class="attachment-btn" title="Attach File">
                                                                <i class="fas fa-paperclip"></i>
                                                            </button>
                                                            <textarea class="message-box" 
                                                                    placeholder="Type your message..." 
                                                                    autocomplete="off" 
                                                                    name="message"
                                                                    rows="1"
                                                                    style="resize: none; overflow: hidden;"></textarea>
                                                            <input type="hidden" name="receiver_id" value="" id="receiver_id">
                                                            <button type="submit" class="send-button-container" id="sendButton">
                                                                <i class="fas fa-paper-plane send-button"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
// Global variables
const mainChatInbox = $('.wsus__chat_area_body');
let currentReceiverId = null;
let isTyping = false;
let typingTimeout = null;

// Utility functions
function formatDateTime(dateTimeString) {
    const options = {
        year: 'numeric',
        month: 'short',
        day: '2-digit',
        hour: '2-digit',
        minute: '2-digit'
    };
    return new Intl.DateTimeFormat('en-US', options).format(new Date(dateTimeString));
}

function scrollToBottom() {
    mainChatInbox.scrollTop(mainChatInbox.prop("scrollHeight"));
}

function showLoadingMessages() {
    mainChatInbox.html(`
        <div class="loading-messages">
            <div class="loading-spinner"></div>
            <span>Loading messages...</span>
        </div>
    `);
}

function showTypingIndicator(show = true) {
    const indicator = $('#typingIndicator');
    if (show) {
        indicator.addClass('show');
        scrollToBottom();
    } else {
        indicator.removeClass('show');
    }
}

function toggleChatList() {
    $('#chatList').toggleClass('active');
}

function autoResizeTextarea() {
    const textarea = $('.message-box')[0];
    textarea.style.height = 'auto';
    textarea.style.height = Math.min(textarea.scrollHeight, 120) + 'px';
}

// Enhanced message rendering
function renderMessage(message, isOwn = false, senderImage = '') {
    const messageTime = message.created_at ? formatDateTime(message.created_at) : 'Now';
    const statusIcon = isOwn ? '<i class="fas fa-check message-status sent"></i>' : '';
    
    return `
        <div class="wsus__chat_single ${isOwn ? 'single_chat_2' : ''}">
            <div class="wsus__chat_single_img">
                <img src="${isOwn ? USER.image : senderImage}" 
                     alt="user" 
                     class="img-fluid"
                     onerror="this.src='{{asset('frontend/images/default-user.png')}}'">
            </div>
            <div class="wsus__chat_single_text">
                <p>
                    ${message.message || message}
                    ${statusIcon}
                </p>
                <span>${messageTime}</span>
            </div>
        </div>
    `;
}

// Main document ready function
$(document).ready(function(){
    // Auto-resize textarea
    $('.message-box').on('input', autoResizeTextarea);

    // Handle chat user selection
    $('.chat-user-profile').on('click', function(){
        const receiverId = $(this).data('id');
        const senderImage = $(this).data('image');
        const chatUserName = $(this).data('name');
        
        // Update UI
        $(this).addClass('active').siblings().removeClass('active');
        $(this).find('.wsus_chat_list_img').removeClass('msg-notification');
        
        // Update chat header
        $('#chat-inbox-title').text(`Chat with ${chatUserName}`);
        
        // Set current receiver
        currentReceiverId = receiverId;
        mainChatInbox.attr('data-inbox', receiverId);
        $('#receiver_id').val(receiverId);
        
        // Load messages
        loadMessages(receiverId, senderImage, chatUserName);
        
        // Hide chat list on mobile
        if (window.innerWidth <= 768) {
            $('#chatList').removeClass('active');
        }
    });

    // Load messages function
    function loadMessages(receiverId, senderImage, chatUserName) {
        showLoadingMessages();
        
        $.ajax({
            method: 'GET',
            url: '{{ route("user.get-messages") }}',
            data: { receiver_id: receiverId },
            success: function(response) {
                mainChatInbox.html('');
                
                if (response.length === 0) {
                    mainChatInbox.html(`
                        <div class="empty-chat-state">
                            <i class="fas fa-comment-dots"></i>
                            <h3>No messages yet</h3>
                            <p>Start the conversation with ${chatUserName}</p>
                        </div>
                    `);
                    return;
                }
                
                // Render messages
                response.forEach(function(message) {
                    const isOwn = message.sender_id == USER.id;
                    const messageHtml = renderMessage(message, isOwn, senderImage);
                    mainChatInbox.append(messageHtml);
                });
                
                // Scroll to bottom
                setTimeout(scrollToBottom, 100);
            },
            error: function(xhr, status, error) {
                mainChatInbox.html(`
                    <div class="empty-chat-state">
                        <i class="fas fa-exclamation-triangle" style="color: #dc3545;"></i>
                        <h3>Error loading messages</h3>
                        <p>Please try again later</p>
                    </div>
                `);
                console.error('Error loading messages:', error);
            }
        });
    }

    // Handle message form submission
    $('#message-form').on('submit', function(e) {
        e.preventDefault();
        
        const messageText = $('.message-box').val().trim();
        const formData = $(this).serialize();
        
        if (!messageText || !currentReceiverId) {
            return;
        }
        
        // Disable send button
        const sendButton = $('#sendButton');
        sendButton.prop('disabled', true).addClass('sending');
        sendButton.find('i').removeClass('fa-paper-plane').addClass('fa-spinner fa-spin');
        
        // Add message to UI immediately
        const messageHtml = renderMessage(messageText, true, USER.image);
        mainChatInbox.append(messageHtml);
        $('.message-box').val('').trigger('input');
        scrollToBottom();
        
        // Send message via AJAX
        $.ajax({
            method: 'POST',
            url: '{{ route("user.send-message") }}',
            data: formData,
            success: function(response) {
                // Message sent successfully
                console.log('Message sent successfully');
            },
            error: function(xhr, status, error) {
                // Show error and remove the failed message
                const lastMessage = mainChatInbox.find('.wsus__chat_single').last();
                lastMessage.find('.wsus__chat_single_text p').css({
                    'background': '#dc3545',
                    'color': 'white'
                }).append('<i class="fas fa-exclamation-triangle ms-2"></i>');
                
                // Show error notification
                showNotification('error', 'Failed to send message. Please try again.');
            },
            complete: function() {
                // Re-enable send button
                sendButton.prop('disabled', false).removeClass('sending');
                sendButton.find('i').removeClass('fa-spinner fa-spin').addClass('fa-paper-plane');
            }
        });
    });

    // Handle typing indicator
    let typingTimer;
    $('.message-box').on('input', function() {
        const message = $(this).val();
        
        if (message.trim() && currentReceiverId) {
            // Show typing indicator to other user (you can implement this with WebSockets)
            if (!isTyping) {
                isTyping = true;
                // Send typing status to server
            }
            
            clearTimeout(typingTimer);
            typingTimer = setTimeout(() => {
                isTyping = false;
                // Send stop typing status to server
            }, 1000);
        }
    });

    // Handle Enter key for sending messages
    $('.message-box').on('keydown', function(e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            $('#message-form').submit();
        }
    });

    // Notification system
    function showNotification(type, message) {
        const notification = $(`
            <div class="notification ${type}" style="
                position: fixed;
                top: 20px;
                right: 20px;
                background: ${type === 'success' ? '#d4edda' : '#f8d7da'};
                color: ${type === 'success' ? '#155724' : '#721c24'};
                padding: 15px 20px;
                border-radius: 10px;
                border-left: 4px solid ${type === 'success' ? '#28a745' : '#dc3545'};
                box-shadow: 0 4px 15px rgba(0,0,0,0.1);
                z-index: 9999;
                max-width: 350px;
                transform: translateX(100%);
                transition: transform 0.3s ease;
            ">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i>
                    <span>${message}</span>
                    <button onclick="$(this).parent().parent().remove()" style="
                        background: none;
                        border: none;
                        color: inherit;
                        font-size: 18px;
                        cursor: pointer;
                        margin-left: auto;
                        opacity: 0.7;
                    ">&times;</button>
                </div>
            </div>
        `);
        
        $('body').append(notification);
        
        // Trigger animation
        setTimeout(() => {
            notification.css('transform', 'translateX(0)');
        }, 100);
        
        // Auto remove after 5 seconds
        setTimeout(() => {
            notification.css('transform', 'translateX(100%)');
            setTimeout(() => notification.remove(), 300);
        }, 5000);
    }

    // Initialize message refresh (optional - for real-time updates)
    function startMessageRefresh() {
        setInterval(() => {
            if (currentReceiverId) {
                // You can implement periodic message refresh here
                // For better real-time experience, consider using WebSockets
            }
        }, 30000); // Check every 30 seconds
    }

    // Auto-scroll when new messages arrive
    const observer = new MutationObserver(function(mutations) {
        mutations.forEach(function(mutation) {
            if (mutation.type === 'childList' && mutation.addedNodes.length > 0) {
                // Check if the added node is a message
                const addedNode = mutation.addedNodes[0];
                if (addedNode.classList && addedNode.classList.contains('wsus__chat_single')) {
                    setTimeout(scrollToBottom, 100);
                }
            }
        });
    });

    // Start observing the chat body for new messages
    observer.observe(mainChatInbox[0], {
        childList: true,
        subtree: true
    });

    // Handle window resize for mobile
    $(window).on('resize', function() {
        if (window.innerWidth > 768) {
            $('#chatList').removeClass('active');
        }
    });

    // Initialize the chat interface
    startMessageRefresh();
});

// Global functions for external use
window.toggleChatList = toggleChatList;
window.showNotification = function(type, message) {
    // Notification function available globally
};

// Add custom styles for better UX
const style = document.createElement('style');
style.textContent = `
    .notification {
        animation: slideInRight 0.3s ease-out;
    }
    
    @keyframes slideInRight {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    .sending {
        opacity: 0.7;
        pointer-events: none;
    }
    
    .message-error {
        animation: shake 0.5s ease-in-out;
    }
    
    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-5px); }
        75% { transform: translateX(5px); }
    }
`;
document.head.appendChild(style);
</script>
@endsection

@push('scripts')
<script>
    // Additional initialization and real-time features can be added here
    console.log('Chat messaging system initialized');
    
    // Example: WebSocket connection for real-time messaging
    // const socket = new WebSocket('ws://localhost:8080');
    // socket.onmessage = function(event) {
    //     const data = JSON.parse(event.data);
    //     if (data.type === 'new_message') {
    //         // Handle new message from WebSocket
    //     }
    // };
</script>
@endpush