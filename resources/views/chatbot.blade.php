@extends('layouts.app')

@section('title', 'Chatbot Personas Jurídicas')

@section('content')
<div class="max-w-md mx-auto mt-10">

    <!-- Contenedor del chatbot -->
    <div class="bg-white rounded-2xl shadow-xl border border-blue-200 overflow-hidden">

        <!-- Header -->
        <div class="bg-blue-600 text-white p-4 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 bg-white rounded-full flex items-center justify-center">
                    <img src="/img/chatlogo.png" class="w-6 h-6">
                </div>
                <div>
                    <h2 class="text-lg font-bold">Chatbot Personas Jurídicas</h2>
                    <p class="text-blue-100 text-sm">Agente Virtual</p>
                </div>
            </div>

            <a href="/" class="text-white text-xl font-bold hover:text-blue-200">×</a>
        </div>

        <!-- Ventana del chat -->
        <div id="chatWindow" class="h-96 overflow-y-auto p-4 space-y-3 bg-blue-50">
            <!-- mensajes dinámicos -->
        </div>

        <!-- Preguntas sugeridas -->
        <div id="suggestedQuestions" class="p-3 flex flex-wrap gap-2"></div>

        <!-- Input -->
        <div class="border-t p-3 bg-white flex gap-2">
            <input id="userInput" type="text" placeholder="Escribí tu consulta..."
                class="flex-1 p-2 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-400 outline-none">
            <button id="sendBtn"
                class="bg-blue-600 hover:bg-blue-700 text-white px-4 rounded-xl font-medium">
                Enviar
            </button>
        </div>
    </div>
</div>

<!-- Botón volver atrás -->
<div class="mt-4 text-center">
    <a href="/"
        class="inline-block bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold py-2 px-4 rounded-xl">
        ← Volver atrás
    </a>
</div>


<script>
// SIN preguntas fijas en JavaScript
let qa = {};

// Cargar TODO desde la base de datos
fetch('/preguntas/json')
    .then(r => r.json())
    .then(data => {
        data.forEach(p => {
            qa[p.pregunta] = p.contenido;
        });
    });

// Normalizar texto
function normalizeText(text) {
    return text.toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "");
}

// Mensajes
function appendMessage(sender, text) {
    const chatWindow = document.getElementById('chatWindow');
    const msgDiv = document.createElement('div');
    msgDiv.className =
        sender === 'user'
            ? 'self-end bg-blue-600 text-white p-2 rounded-lg max-w-[80%]'
            : 'self-start bg-gray-200 text-gray-800 p-2 rounded-lg max-w-[80%]';

    msgDiv.innerHTML = text;
    chatWindow.appendChild(msgDiv);
    chatWindow.scrollTop = chatWindow.scrollHeight;
}

// Mensaje de bienvenida automático
window.addEventListener('DOMContentLoaded', () => {
    appendMessage('bot',
        "👋 <strong>¡Bienvenido al Chatbot de Personas Jurídicas!</strong><br><br>" +
        "Escribí tu consulta en el cuadro de abajo.<br>" +
        "Mientras escribís, vas a ver preguntas sugeridas.<br>" +
        "Tocá una sugerida y el chatbot responderá automáticamente."
    );
});


// Sugerencias
function filterSuggestions(query) {
    const suggestionsDiv = document.getElementById('suggestedQuestions');
    suggestionsDiv.innerHTML = '';

    if (!query) return;

    const qNorm = normalizeText(query);

    Object.keys(qa).forEach(question => {
        if (normalizeText(question).includes(qNorm)) {
            const btn = document.createElement('button');
            btn.className = "bg-blue-300 hover:bg-blue-400 text-white py-1 px-3 rounded-full";
            btn.textContent = question;
            btn.addEventListener('click', () => {
                appendMessage('user', question);
                setTimeout(() => appendMessage('bot', qa[question]), 300);
                document.getElementById('userInput').value = '';
                suggestionsDiv.innerHTML = '';
            });
            suggestionsDiv.appendChild(btn);
        }
    });
}

// Enviar mensaje
function sendMessage() {
    const input = document.getElementById('userInput');
    const msg = input.value.trim();
    if (!msg) return;

    appendMessage('user', msg);

    const answerKey = Object.keys(qa).find(q => normalizeText(q) === normalizeText(msg));

    setTimeout(() => {
        appendMessage('bot',
            answerKey
                ? qa[answerKey]
                : 'Lo siento, no puedo responder eso. Seleccione una de las opciones dadas por favor'
        );
    }, 300);

    input.value = '';
    document.getElementById('suggestedQuestions').innerHTML = '';
}

// Eventos
document.getElementById('sendBtn').addEventListener('click', sendMessage);
document.getElementById('userInput').addEventListener('input', e => filterSuggestions(e.target.value));
document.getElementById('userInput').addEventListener('keydown', e => {
    if (e.key === 'Enter') sendMessage();
});
</script>
@endsection
