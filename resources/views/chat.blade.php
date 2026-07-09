<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>AI Chatbot</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[radial-gradient(circle_at_top_left,_rgba(99,102,241,0.18),_transparent_30%),linear-gradient(135deg,_#f8fafc_0%,_#eef2ff_45%,_#f8fafc_100%)] text-slate-800">
    <div x-data="chatbot" class="mx-auto flex min-h-screen max-w-6xl flex-col px-4 py-6 sm:px-6 lg:px-8">
        <header class="mb-6 rounded-[1.75rem] border border-white/70 bg-white/70 p-5 shadow-[0_20px_60px_-25px_rgba(15,23,42,0.35)] backdrop-blur sm:p-7">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <div class="mb-3 flex items-center gap-3">
                        <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-br from-indigo-600 to-sky-500 text-lg font-semibold text-white shadow-lg shadow-indigo-500/25">
                            AI
                        </div>
                        <div>
                            <h1 class="text-2xl font-semibold tracking-tight text-slate-900">AI Chatbot</h1>
                            <p class="text-sm text-slate-500">A polished conversational experience for everyday questions.</p>
                        </div>
                    </div>
                </div>
                <div class="rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1.5 text-sm font-medium text-emerald-700">
                    Online • Ready
                </div>
            </div>
        </header>

        <main class="flex flex-1 flex-col overflow-hidden rounded-[2rem] border border-slate-200/80 bg-white/80 shadow-[0_30px_80px_-30px_rgba(15,23,42,0.35)] backdrop-blur">
            <div class="flex items-center justify-between border-b border-slate-200/80 px-5 py-4 sm:px-6">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-indigo-100 text-sm font-semibold text-indigo-700">
                        AI
                    </div>
                    <div>
                        <p class="font-semibold text-slate-900">Smart Assistant</p>
                        <p class="text-xs text-slate-500">Fast, helpful, and conversational</p>
                    </div>
                </div>
                <div class="rounded-full border border-slate-200 bg-slate-50 px-3 py-1 text-xs font-medium text-slate-600">
                    New chat
                </div>
            </div>

            <div
                x-ref="messages"
                class="flex-1 space-y-4 overflow-y-auto bg-[radial-gradient(circle_at_top_left,_rgba(99,102,241,0.1),_transparent_40%),linear-gradient(180deg,_rgba(255,255,255,0.9),_rgba(248,250,252,0.95))] p-4 sm:p-6"
            >
                <template x-for="(chat, index) in messages" :key="index">
                    <div class="flex" :class="chat.role === 'user' ? 'justify-end' : 'justify-start'">
                        <div class="flex max-w-[88%] items-end gap-3" :class="chat.role === 'user' ? 'flex-row-reverse' : 'flex-row'">
                            <div
                                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-sm font-semibold"
                                :class="chat.role === 'user' ? 'bg-slate-900 text-white' : 'bg-indigo-100 text-indigo-700'"
                            >
                                <span x-text="chat.role === 'user' ? 'You' : 'AI'"></span>
                            </div>

                            <div
                                class="rounded-2xl px-4 py-3 text-sm leading-7 shadow-sm"
                                :class="chat.role === 'user'
                                    ? 'rounded-br-md bg-slate-900 text-white'
                                    : 'rounded-bl-md border border-slate-200 bg-white/90 text-slate-700'"
                            >
                                <div
                                    x-show="chat.role === 'assistant'"
                                    class="prose prose-sm max-w-none prose-slate"
                                    x-html="renderMarkdown(chat.content)"
                                ></div>
                                <div x-show="chat.role === 'user'" x-text="chat.content"></div>
                            </div>
                        </div>
                    </div>
                </template>

                <div x-show="loading" class="flex justify-start">
                    <div class="flex items-center gap-3">
                        <div class="flex h-9 w-9 items-center justify-center rounded-full bg-indigo-100 text-sm font-semibold text-indigo-700">
                            AI
                        </div>
                        <div class="rounded-2xl rounded-bl-md border border-slate-200 bg-white/90 px-4 py-3 shadow-sm">
                            <div class="flex gap-1.5">
                                <span class="typing-dot h-2.5 w-2.5 rounded-full bg-slate-400"></span>
                                <span class="typing-dot h-2.5 w-2.5 rounded-full bg-slate-400"></span>
                                <span class="typing-dot h-2.5 w-2.5 rounded-full bg-slate-400"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="border-t border-slate-200/80 bg-slate-50/80 p-4 sm:p-5">
                <div class="mb-3 flex flex-wrap gap-2">
                    <button type="button" class="rounded-full border border-slate-200 bg-white px-3 py-1.5 text-sm text-slate-600 transition hover:border-indigo-300 hover:text-indigo-600" @click="useSuggestion('Summarize this in 3 bullet points')">
                        Summarize
                    </button>
                    <button type="button" class="rounded-full border border-slate-200 bg-white px-3 py-1.5 text-sm text-slate-600 transition hover:border-indigo-300 hover:text-indigo-600" @click="useSuggestion('Explain this like I am 12')">
                        Explain simply
                    </button>
                    <button type="button" class="rounded-full border border-slate-200 bg-white px-3 py-1.5 text-sm text-slate-600 transition hover:border-indigo-300 hover:text-indigo-600" @click="useSuggestion('Give me a short plan for my day')">
                        Plan my day
                    </button>
                </div>

                <form @submit.prevent="sendMessage" class="rounded-[1.25rem] border border-slate-200 bg-white p-2 shadow-inner">
                    <div class="flex flex-col gap-2 sm:flex-row sm:items-end">
                        <textarea
                            x-model="message"
                            x-ref="messageInput"
                            type="text"
                            placeholder="Type your message..."
                            class="flex-1 rounded-xl border border-transparent bg-transparent px-3 py-3 text-sm text-slate-700 outline-none placeholder:text-slate-400 focus:border-indigo-200 focus:bg-indigo-50/50"
                            :disabled="loading"
                        ></textarea>

                        <button
                            type="submit"
                            class="rounded-xl bg-gradient-to-r from-indigo-600 to-sky-500 px-4 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-500/20 transition hover:opacity-95 disabled:cursor-not-allowed disabled:opacity-50"
                            :disabled="loading || !message.trim()"
                        >
                            Send
                        </button>
                    </div>
                </form>

                <p class="mt-2 text-xs text-slate-500">Responses are generated locally with Ollama when available.</p>
            </div>
        </main>
    </div>
</body>
</html>