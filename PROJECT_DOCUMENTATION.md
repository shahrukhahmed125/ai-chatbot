# AI Chatbot Project Documentation

## Overview
This project is a Laravel-based web application that provides a modern chat interface for interacting with a local AI model through Ollama. The frontend is built with Blade templates, Alpine.js, Tailwind CSS, and Vite, while the backend uses Laravel routing and controller logic to forward chat requests to the AI service.

## Project Purpose
The application allows users to:
- Open a polished chat UI in the browser.
- Send text prompts to an AI assistant.
- Receive AI-generated responses directly in the interface.

It is currently a lightweight single-page chatbot experience rather than a full multi-user SaaS product.

## Tech Stack
- PHP 8.2
- Laravel 12
- Blade templating
- Alpine.js for client-side interactivity
- Tailwind CSS via Vite
- Composer for PHP dependencies
- npm for frontend assets
- Ollama as the local AI backend

## Main Architecture
### Frontend
- The main page is rendered by [resources/views/chat.blade.php](resources/views/chat.blade.php).
- The chat experience is powered by Alpine.js in [resources/js/app.js](resources/js/app.js).
- Styling is handled by Tailwind in [resources/css/app.css](resources/css/app.css).

### Backend
- The routing layer is defined in [routes/web.php](routes/web.php).
- Chat requests are handled by [app/Http/Controllers/ChatController.php](app/Http/Controllers/ChatController.php).
- The controller validates the incoming message and sends it to the Ollama API endpoint.

### Configuration
- Base Laravel configuration lives in the [config](config) directory.
- OpenAI-related config is present in [config/openai.php](config/openai.php), although the current implementation uses Ollama directly instead of OpenAI.

## Application Flow
1. The user visits the root route `/`.
2. The Blade view loads the chat UI and initializes Alpine.js state.
3. When the user submits a message, the browser sends a POST request to `/chat`.
4. The controller validates the input and sends it to the local Ollama API endpoint.
5. The AI response is returned to the frontend and displayed in the chat window.

## Key Files
- [routes/web.php](routes/web.php) — defines the main page and chat endpoint.
- [app/Http/Controllers/ChatController.php](app/Http/Controllers/ChatController.php) — handles AI request processing.
- [resources/views/chat.blade.php](resources/views/chat.blade.php) — UI layout and chat markup.
- [resources/js/app.js](resources/js/app.js) — Alpine.js state and message handling logic.
- [resources/css/app.css](resources/css/app.css) — Tailwind styles and custom animations.
- [package.json](package.json) — frontend dependencies and build scripts.
- [composer.json](composer.json) — PHP dependencies and Laravel scripts.

## Current Behavior
The application currently:
- Renders a modern chat interface.
- Supports basic message sending and response display.
- Uses a local Ollama model for generation.
- Displays markdown-formatted assistant replies.

## Setup Instructions
### Prerequisites
- PHP 8.2+
- Composer
- Node.js and npm
- A running Ollama instance with a model available locally

### Install dependencies
```bash
composer install
npm install
```

### Environment setup
Make sure your `.env` file exists and contains the required Laravel settings. If needed, generate an application key:

```bash
php artisan key:generate
```

### Run the app
```bash
php artisan serve
npm run dev
```

If the application is meant to use Ollama, ensure the service is available at:
```text
http://127.0.0.1:11434
```

## Notes and Observations
- The project is already structured well for a simple Laravel + Vite application.
- The UI is visually improved and uses a modern design.
- The backend currently depends on a local Ollama endpoint and model name configured directly in the controller.
- The project includes OpenAI-related configuration, but the current implementation does not use it.

## Suggested Improvements
Potential enhancements for future versions:
- Add streaming responses for a more interactive chat experience.
- Store chat history in the database.
- Add authentication and per-user conversations.
- Make the model endpoint configurable via `.env` instead of hardcoding it.
- Add automated tests for the chat controller and UI behavior.
- Improve error handling and user-friendly fallback messages.
