<!-- Floating Chatbot Widget -->
<div id="chatbotWidget" class="chatbot-widget" data-role="{{ Auth::check() ? Auth::user()->role : 'guest' }}">
    <!-- Chat Icon Button -->
    <button id="chatbotToggle" class="chatbot-toggle" aria-label="Open chat">
        <svg class="chatbot-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
        </svg>
        <span class="chatbot-pulse"></span>
    </button>

    <!-- Chat Window -->
    <div id="chatbotWindow" class="chatbot-window">
        <!-- Chat Header -->
        <div class="chatbot-header">
            <div class="chatbot-header-content">
                <div class="chatbot-header-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                    </svg>
                </div>
                <div class="chatbot-header-text">
                    <h3 class="chatbot-title">Chat Support</h3>
                    <p class="chatbot-subtitle">We're here to help</p>
                </div>
            </div>
            <button id="chatbotClose" class="chatbot-close" aria-label="Close chat">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <!-- Chat Messages Container -->
        <div class="chatbot-messages" id="chatbotMessages">
            <!-- Messages will be dynamically added here -->
        </div>

        <!-- Quick Replies Container -->
        <div id="quickReplies" class="quick-replies"></div>

        <!-- Chat Input Form -->
        <form id="chatbotForm" class="chatbot-form">
            @csrf
            <div class="chatbot-input-wrapper">
                <input 
                    type="text" 
                    id="chatbotInput" 
                    name="message" 
                    class="chatbot-input" 
                    placeholder="Type your message..." 
                    autocomplete="off"
                    required
                >
                <button type="submit" id="chatbotSend" class="chatbot-send" aria-label="Send message">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                    </svg>
                </button>
            </div>
        </form>
    </div>
</div>

