<?php
require_once '../layouts/head.php';
?>
<!doctype html>
<html lang="en">

<head>
    <title>BMI Intelligent</title>
    <style>
        .chat-container {
            height: 500px;
            overflow-y: auto;
            border: 1px solid #e0e6ed;
            border-radius: 0.5rem;
            padding: 1rem;
            background-color: #f8f9fa;
            scroll-behavior: smooth;
        }

        .message {
            margin-bottom: 1rem;
            display: flex;
            align-items: flex-start;
        }

        .message.user {
            justify-content: flex-end;
        }

        .message.ai {
            justify-content: flex-start;
        }

        .message-content {
            max-width: 70%;
            padding: 0.75rem 1rem;
            border-radius: 1rem;
            position: relative;
        }

        .message.user .message-content {
            background-color: #007bff;
            color: white;
            border-bottom-right-radius: 0.25rem;
        }

        .message.ai .message-content {
            background-color: white;
            color: #333;
            border: 1px solid #e0e6ed;
            border-bottom-left-radius: 0.25rem;
        }

        .message-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            margin: 0 0.5rem;
        }

        .message.user .message-avatar {
            background-color: #007bff;
            color: white;
            order: 2;
        }

        .message.ai .message-avatar {
            background-color: #28a745;
            color: white;
            order: 1;
        }

        .message-time {
            font-size: 0.75rem;
            color: #6c757d;
            margin-top: 0.25rem;
        }

        .typing-indicator {
            display: none;
            align-items: center;
            margin-bottom: 1rem;
        }

        .typing-indicator .dots {
            display: flex;
            align-items: center;
        }

        .typing-indicator .dots span {
            height: 8px;
            width: 8px;
            background-color: #007bff;
            border-radius: 50%;
            display: inline-block;
            margin: 0 2px;
            animation: typing 1.4s infinite ease-in-out;
        }

        .typing-indicator .dots span:nth-child(1) { animation-delay: -0.32s; }
        .typing-indicator .dots span:nth-child(2) { animation-delay: -0.16s; }

        @keyframes typing {
            0%, 80%, 100% { transform: scale(0); }
            40% { transform: scale(1); }
        }

        .chat-input-container {
            border: 1px solid #e0e6ed;
            border-radius: 0.5rem;
            padding: 0.5rem;
            background-color: white;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .chat-input {
            flex: 1;
            border: none;
            outline: none;
            padding: 0.5rem;
            font-size: 1rem;
            resize: none;
            min-height: 40px;
            max-height: 120px;
        }

        .send-button {
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background-color 0.2s;
        }

        .send-button:hover:not(:disabled) {
            background-color: #0056b3;
        }

        .send-button:disabled {
            background-color: #6c757d;
            cursor: not-allowed;
        }

        .bmi-command-info {
            background-color: #e7f3ff;
            border: 1px solid #b3d9ff;
            border-radius: 0.5rem;
            padding: 0.75rem;
            margin-bottom: 1rem;
            font-size: 0.875rem;
        }

        .bmi-command-info .command {
            font-family: monospace;
            background-color: #f8f9fa;
            padding: 0.2rem 0.4rem;
            border-radius: 0.25rem;
            font-weight: bold;
        }

        .stats-icon {
            align-items: center;
            background-color: #000;
            border-radius: 0.5rem;
            display: flex;
            float: right;
            height: 3rem;
            justify-content: center;
            width: 3rem;
        }

        .stats-icon i {
            color: #fff;
            font-size: 1.7rem;
        }

        .stats-icon.green {
            background-color: #5ddab4;
        }

        @media (max-width: 767px) {
            .stats-icon {
                float: left;
                margin-bottom: 0.4rem;
            }
            
            .message-content {
                max-width: 85%;
            }
        }
    </style>
</head>

<body>
    <?php
    $halaman = "BMI Intelligent";
    $penimbang = query("SELECT * FROM penimbang WHERE penimbang_id = '$penimbang_id'");
    $penimbang_ = $penimbang[0];
    
    // Ambil riwayat percakapan
    $conversations = query("SELECT * FROM conversation WHERE penimbang_id = '$penimbang_id' ORDER BY created_at ASC");
    ?>
    
    <?php include_once '../layouts/sidebar.php'; ?>

    <div class="main-content container-fluid">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>BMI Intelligent</h3>
                    <p class="text-subtitle text-muted">Asisten pintar untuk konsultasi BMI Anda</p>
                </div>
            </div>
        </div>

        <section class="section">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="row">
                                <div class="col-md-8 col-lg-10 col-xl-10 col-xxl-9 d-flex align-items-center">
                                    <div class="stats-icon green me-3">
                                        <i class="fa-solid fa-robot"></i>
                                    </div>
                                    <div>
                                        <h4 class="card-title mb-0">BMI Intelligent Assistant</h4>
                                        <small class="text-muted">Tanyakan apapun tentang BMI dan kesehatan Anda</small>
                                    </div>
                                </div>
                                <div class="col-md-4 col-lg-2 col-xl-2 col-xxl-3 text-end">
                                    <button class="btn btn-outline-danger btn-sm" onclick="clearChat()">
                                        <i class="fa-solid fa-trash"></i> Clear Chat
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <div class="card-body">
                            <!-- Info Command -->
                            <div class="bmi-command-info">
                                <i class="fa-solid fa-info-circle"></i>
                                <strong>Tips:</strong> Gunakan perintah <span class="command">/bmi</span> di awal pesan untuk menyertakan data BMI terbaru Anda dalam konsultasi.
                            </div>

                            <!-- Chat Container -->
                            <div class="chat-container" id="chatContainer">
                                <?php if (empty($conversations)): ?>
                                <div class="message ai">
                                    <div class="message-avatar">
                                        <i class="fa-solid fa-robot"></i>
                                    </div>
                                    <div class="message-content">
                                        <div>Halo <?= htmlspecialchars($penimbang_['penimbang_nama']) ?>! 👋</div>
                                        <div class="mt-2">Saya adalah BMI Intelligent, asisten pintar untuk membantu Anda memahami kondisi BMI dan memberikan saran kesehatan. Silakan tanyakan apapun!</div>
                                        <div class="message-time"><?= date('H:i') ?></div>
                                    </div>
                                </div>
                                <?php else: ?>
                                    <?php foreach ($conversations as $conv): ?>
                                        <div class="message user">
                                            <div class="message-avatar">
                                                <i class="fa-solid fa-user"></i>
                                            </div>
                                            <div class="message-content">
                                                <div><?= nl2br(htmlspecialchars($conv['penimbang_message'])) ?></div>
                                                <div class="message-time"><?= date('H:i', strtotime($conv['created_at'])) ?></div>
                                            </div>
                                        </div>
                                        
                                        <div class="message ai">
                                            <div class="message-avatar">
                                                <i class="fa-solid fa-robot"></i>
                                            </div>
                                            <div class="message-content">
                                                <div><?= nl2br(htmlspecialchars($conv['ai_response'])) ?></div>
                                                <div class="message-time"><?= date('H:i', strtotime($conv['created_at'])) ?></div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                                
                                <!-- Typing Indicator -->
                                <div class="typing-indicator" id="typingIndicator">
                                    <div class="message-avatar">
                                        <i class="fa-solid fa-robot"></i>
                                    </div>
                                    <div class="message-content">
                                        <div class="dots">
                                            <span></span>
                                            <span></span>
                                            <span></span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Chat Input -->
                            <div class="chat-input-container mt-3">
                                <textarea 
                                    class="chat-input" 
                                    id="messageInput" 
                                    placeholder="Ketik pesan Anda... (gunakan /bmi untuk menyertakan data BMI)"
                                    rows="1"></textarea>
                                <button class="send-button" id="sendButton" onclick="sendMessage()">
                                    <i class="fa-solid fa-paper-plane"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <script>
        const chatContainer = document.getElementById('chatContainer');
        const messageInput = document.getElementById('messageInput');
        const sendButton = document.getElementById('sendButton');
        const typingIndicator = document.getElementById('typingIndicator');

        // Auto resize textarea
        messageInput.addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = Math.min(this.scrollHeight, 120) + 'px';
        });

        // Send message on Enter (Shift+Enter for new line)
        messageInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                sendMessage();
            }
        });

        function scrollToBottom() {
            chatContainer.scrollTop = chatContainer.scrollHeight;
        }

        function showTyping() {
            typingIndicator.style.display = 'flex';
            scrollToBottom();
        }

        function hideTyping() {
            typingIndicator.style.display = 'none';
        }

        function addMessage(content, isUser = false, time = null) {
            const messageDiv = document.createElement('div');
            messageDiv.className = `message ${isUser ? 'user' : 'ai'}`;
            
            const currentTime = time || new Date().toLocaleTimeString('id-ID', {
                hour: '2-digit',
                minute: '2-digit'
            });

            messageDiv.innerHTML = `
                <div class="message-avatar">
                    <i class="fa-solid fa-${isUser ? 'user' : 'robot'}"></i>
                </div>
                <div class="message-content">
                    <div>${content.replace(/\n/g, '<br>')}</div>
                    <div class="message-time">${currentTime}</div>
                </div>
            `;

            chatContainer.insertBefore(messageDiv, typingIndicator);
            scrollToBottom();
        }

        async function sendMessage() {
            const message = messageInput.value.trim();
            if (!message) return;

            // Disable input dan button
            messageInput.disabled = true;
            sendButton.disabled = true;
            
            // Add user message
            addMessage(message, true);
            
            // Clear input
            messageInput.value = '';
            messageInput.style.height = 'auto';
            
            // Show typing indicator
            showTyping();

            try {
                // Prepare request data
                const requestData = {
                    message: message
                };

                // Send request to our chatbot handler
                const response = await fetch('chatbot_handler.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify(requestData)
                });

                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }

                const data = await response.json();
                
                // Hide typing indicator
                hideTyping();
                
                // Add AI response
                const aiResponse = data.response || 'Maaf, saya tidak dapat memproses pesan Anda saat ini.';
                addMessage(aiResponse);
                
                // Note: Conversation is already saved by chatbot_handler.php

            } catch (error) {
                console.error('Error:', error);
                hideTyping();
                addMessage('Maaf, terjadi kesalahan saat memproses pesan Anda. Silakan coba lagi.', false);
            } finally {
                // Re-enable input dan button
                messageInput.disabled = false;
                sendButton.disabled = false;
                messageInput.focus();
            }
        }

        // Note: saveConversation function is no longer needed as 
        // conversation saving is handled by chatbot_handler.php

        function clearChat() {
            if (confirm('Apakah Anda yakin ingin menghapus semua percakapan?')) {
                fetch('clear_conversation.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({
                        penimbang_id: '<?= $penimbang_id ?>'
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Clear chat container
                        chatContainer.innerHTML = `
                            <div class="message ai">
                                <div class="message-avatar">
                                    <i class="fa-solid fa-robot"></i>
                                </div>
                                <div class="message-content">
                                    <div>Riwayat percakapan telah dihapus. Silakan mulai percakapan baru!</div>
                                    <div class="message-time">${new Date().toLocaleTimeString('id-ID', {
                                        hour: '2-digit',
                                        minute: '2-digit'
                                    })}</div>
                                </div>
                            </div>
                            <div class="typing-indicator" id="typingIndicator">
                                <div class="message-avatar">
                                    <i class="fa-solid fa-robot"></i>
                                </div>
                                <div class="message-content">
                                    <div class="dots">
                                        <span></span>
                                        <span></span>
                                        <span></span>
                                    </div>
                                </div>
                            </div>
                        `;
                        
                        // Update typing indicator reference
                        typingIndicator = document.getElementById('typingIndicator');
                    } else {
                        alert('Gagal menghapus percakapan. Silakan coba lagi.');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan saat menghapus percakapan.');
                });
            }
        }

        // Focus on input when page loads
        window.addEventListener('load', function() {
            messageInput.focus();
            scrollToBottom();
        });
    </script>

    <?php include_once '../layouts/footer.php'; ?>

</body>

</html>