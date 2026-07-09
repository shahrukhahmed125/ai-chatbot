import './bootstrap';
import Alpine from 'alpinejs';
import { marked } from 'marked';
import DOMPurify from 'dompurify';

window.Alpine = Alpine;

Alpine.data('chatbot', () => ({
    message: '',
    loading: false,

    messages: [
        {
            role: 'assistant',
            content: 'Hello! I am your AI assistant. Ask me anything and I will help with it.'
        }
    ],

    renderMarkdown(content) {
        return DOMPurify.sanitize(
            marked.parse(content, {
                breaks: true,
                gfm: true,
            })
        );
    },

    useSuggestion(prompt) {
        this.message = prompt;
        this.$nextTick(() => {
            this.$refs.messageInput?.focus();
        });
    },

    scrollToBottom() {
        this.$nextTick(() => {
            if (this.$refs.messages) {
                this.$refs.messages.scrollTop = this.$refs.messages.scrollHeight;
            }
        });
    },

    async sendMessage() {
        const userMessage = this.message.trim();

        if (!userMessage || this.loading) {
            return;
        }

        this.messages.push({
            role: 'user',
            content: userMessage
        });

        this.message = '';
        this.loading = true;
        this.scrollToBottom();

        try {
            const response = await fetch('/chat', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({
                    message: userMessage
                })
            });

            const data = await response.json();

            if (!response.ok) {
                throw new Error(data.message || `Request failed with status ${response.status}`);
            }

            this.messages.push({
                role: 'assistant',
                content: data.message
            });
        } catch (error) {
            console.error('Chatbot error:', error);

            this.messages.push({
                role: 'assistant',
                content: error.message || 'An unknown error occurred.'
            });
        } finally {
            this.loading = false;
            this.scrollToBottom();
        }
    }
}));

Alpine.start();
