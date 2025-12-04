// Chatbot Toggle Functionality
document.addEventListener('DOMContentLoaded', function() {
    const chatbotWidget = document.getElementById('chatbotWidget');
    const chatbotToggle = document.getElementById('chatbotToggle');
    const chatbotWindow = document.getElementById('chatbotWindow');
    const chatbotClose = document.getElementById('chatbotClose');
    const chatbotForm = document.getElementById('chatbotForm');
    const chatbotInput = document.getElementById('chatbotInput');
    const chatbotMessages = document.getElementById('chatbotMessages');
    const quickReplies = document.getElementById('quickReplies');
    
    // Get user role from widget data attribute
    const role = chatbotWidget ? (chatbotWidget.getAttribute('data-role') || 'guest') : 'guest';
    
    if (chatbotToggle && chatbotWindow) {
        // Toggle chat window
        chatbotToggle.addEventListener('click', function() {
            const isOpening = !chatbotWindow.classList.contains('active');
            chatbotWindow.classList.toggle('active');
            
            
            // Show quick replies when opening (without automatic greeting)
            if (isOpening && chatbotMessages && chatbotMessages.children.length === 0) {
                setTimeout(() => {
                    showQuickReplies(role);
                }, 300);
            }
        });
        
        // Close chat window
        if (chatbotClose) {
            chatbotClose.addEventListener('click', function() {
                chatbotWindow.classList.remove('active');
                // Hide quick replies when closing
                if (quickReplies) {
                    quickReplies.style.display = 'none';
                }
            });
        }
        
        // Handle form submission
        if (chatbotForm && chatbotInput) {
            chatbotForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const message = chatbotInput.value.trim();
                
                if (message) {
                    // Add user message to chat
                    addMessage(message, 'user');
                    chatbotInput.value = '';
                    
                    // Disable input while processing
                    chatbotInput.disabled = true;
                    const sendButton = document.getElementById('chatbotSend');
                    if (sendButton) sendButton.disabled = true;
                    
                    // Show typing indicator
                    const typingIndicator = addTypingIndicator();
                    
                    // Send message to backend
                    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                    
                    fetch('/chatbot/message', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken || '',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            message: message
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        // Remove typing indicator
                        if (typingIndicator && typingIndicator.parentNode) {
                            typingIndicator.parentNode.removeChild(typingIndicator);
                        }
                        
                        // Add bot response (pure Gemini API response)
                        addMessage(data.answer || 'Sorry, I could not process your request.', 'bot');
                        

                        // Show general quick replies after bot response (no context filtering)
                        setTimeout(() => {
                            showQuickReplies(role);
                        }, 500);
                    })
                    .catch(error => {
                        // Remove typing indicator
                        if (typingIndicator && typingIndicator.parentNode) {
                            typingIndicator.parentNode.removeChild(typingIndicator);
                        }
                        
                        // Add error message
                        addMessage('Sorry, there was an error processing your message. Please try again later.', 'bot');
                        console.error('Chatbot error:', error);
                    })
                    .finally(() => {
                        // Re-enable input
                        chatbotInput.disabled = false;
                        if (sendButton) sendButton.disabled = false;
                        chatbotInput.focus();
                    });
                }
            });
        }
    }
    
    // Function to add messages to chat
    function addMessage(text, type) {
        if (!chatbotMessages) return;
        
        const messageDiv = document.createElement('div');
        messageDiv.className = `chatbot-message chatbot-message-${type}`;
        messageDiv.textContent = text;
        messageDiv.style.opacity = '0';
        messageDiv.style.transform = 'translateY(10px)';
        chatbotMessages.appendChild(messageDiv);
        
        // Animate message appearance
        setTimeout(() => {
            messageDiv.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
            messageDiv.style.opacity = '1';
            messageDiv.style.transform = 'translateY(0)';
        }, 10);
        
        // Auto-scroll to bottom
        setTimeout(() => {
            chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
        }, 50);
    }
    
    // Function to add typing indicator
    function addTypingIndicator() {
        if (!chatbotMessages) return null;
        
        const typingDiv = document.createElement('div');
        typingDiv.className = 'chatbot-message chatbot-message-bot chatbot-typing';
        typingDiv.innerHTML = '<span class="typing-dot"></span><span class="typing-dot"></span><span class="typing-dot"></span>';
        chatbotMessages.appendChild(typingDiv);
        chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
        
        return typingDiv;
    }
    
    // Function to show quick reply buttons
    function showQuickReplies(userRole = 'guest', lastMessage = '') {
        if (!quickReplies) return;
        
        // Clear existing replies
        quickReplies.innerHTML = '';
        
        let replies = [];
        
        // ====================================================================
        // QUICK REPLY BUTTONS - THESE ARE VISUAL SUGGESTIONS ONLY
        // ====================================================================
        // When clicked, they insert text into input and trigger form submission
        // The text is sent to Gemini API, not used as hardcoded responses
        // ====================================================================
        
        // GENERAL QUICK REPLIES (always shown)
        replies.push("How do I complete my profile?");
        replies.push("How do I send money?");
        replies.push("Help");
        
        // ROLE-BASED QUICK REPLIES
        if (userRole === 'agent') {
            replies.push("How do I see my commissions?");
            replies.push("Explain currency exchange");
            replies.push("Store settings help");
            replies.push("How do I process transactions?");
        }
        
        if (userRole === 'user') {
            replies.push("How do I add a beneficiary?");
            replies.push("How do I check my balance?");
            replies.push("Transfer status help");
        }
        
        if (userRole === 'admin') {
            replies.push("How do I approve users?");
            replies.push("Admin dashboard help");
            replies.push("How do I view revenue?");
        }
        

        
        // Render buttons
        replies.forEach(text => {
            const btn = document.createElement('div');
            btn.className = 'quick-reply-btn';
            btn.textContent = text;
            btn.addEventListener('click', function() {
                // Insert text into input
                if (chatbotInput) {
                    chatbotInput.value = text;
                    
                    // Hide quick replies
                    if (quickReplies) {
                        quickReplies.style.display = 'none';
                    }
                    
                    // Trigger form submission programmatically
                    if (chatbotForm) {
                        const submitEvent = new Event('submit', { cancelable: true, bubbles: true });
                        chatbotForm.dispatchEvent(submitEvent);
                    }
                }
            });
            quickReplies.appendChild(btn);
        });
        
        // Show quick replies container
        quickReplies.style.display = 'flex';
    }
    
    // Hide quick replies when user starts typing
    if (chatbotInput) {
        chatbotInput.addEventListener('input', function() {
            if (this.value.trim().length > 0 && quickReplies) {
                quickReplies.style.display = 'none';
            }
        });
        
        chatbotInput.addEventListener('focus', function() {
            if (this.value.trim().length === 0 && quickReplies && quickReplies.children.length > 0) {
                quickReplies.style.display = 'flex';
            }
        });
    }
    
    // Make functions available globally if needed
    window.addChatbotMessage = addMessage;
    window.showQuickReplies = showQuickReplies;
});

