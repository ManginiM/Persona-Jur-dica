@extends('layouts.app')

@section('title', 'Persona Jurídica')

@section('content')
<div class="relative min-h-screen bg-blue-50">

    <!-- Header -->
    <header class="relative h-96 md:h-[28rem] lg:h-[32rem] overflow-hidden">
        <img src="https://img.freepik.com/foto-gratis/gente-negocios-trabajando-oficina_1303-22863.jpg"
             alt="Persona Jurídica"
             class="w-full h-full object-cover brightness-90">
        <div class="absolute inset-0 bg-gradient-to-b from-blue-700/60 to-blue-300/20"></div>
        <div class="absolute inset-0 z-20 flex flex-col items-center justify-center text-center px-6">
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white drop-shadow-xl">Persona Jurídica</h1>
            <p class="mt-3 text-lg md:text-xl text-white drop-shadow-md">Todo lo que necesitas saber sobre su definición, clasificación y regulación en Argentina.<br>
Escribí tu consulta y el sistema te mostrará preguntas sugeridas para ayudarte a encontrar la respuesta.
</p>
        </div>
    </header>

    <div id="vozPregunta"
     style="position:fixed;bottom:20px;right:20px;background:white;
            padding:12px 16px;border-radius:10px;box-shadow:0 2px 8px rgba(0,0,0,.25);
            z-index:9999;font-size:15px;">
    ¿Querés la versión hablada? Presioná <b>S</b> para sí o <b>N</b> para no.
</div>

    <!-- Cuerpo -->
    <section id="pageBody" class="max-w-7xl mx-auto px-6 py-10 grid grid-cols-1 lg:grid-cols-4 gap-8">

        <!-- CONTENIDO DINÁMICO -->
        <div id="content" class="lg:col-span-3 space-y-10">

            @foreach($secciones as $sec)
                <article id="{{ $sec->slug }}" class="bg-white rounded-xl shadow-lg p-6 hover:shadow-2xl transition">
                    <h2 class="text-3xl font-bold text-center bg-blue-100 py-2 rounded mb-4">
                        {{ $sec->titulo }}
                    </h2>

                    {!! $sec->contenido !!}
                </article>
            @endforeach

        </div>

        <!-- SIDEBAR -->
        <aside id="sidebar" class="lg:col-span-1 space-y-6 transition-all">

            <!-- Buscador -->
            <div class="bg-white rounded-xl shadow-lg p-4 flex items-center gap-2">
                <input id="searchInput" type="text" placeholder="Buscar..."
                       class="flex-1 p-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-400">
                <button id="searchGo" class="p-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700" title="Buscar (Enter)">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M21 21l-3.8-3.8M10.5 18a7.5 7.5 0 1 1 0-15 7.5 7.5 0 0 1 0 15z"/>
                    </svg>
                </button>
            </div>

            <!-- Índice dinámico -->
            <div class="bg-white rounded-xl shadow-lg p-4">
                <h3 class="text-lg font-semibold mb-2">Índice</h3>
                <ul class="space-y-1 text-blue-700">
    @foreach($secciones as $sec)
        <li>
            <a href="#{{ $sec->slug }}" class="hover:underline indice-link">
                {{ $sec->titulo }}
            </a>
        </li>
    @endforeach
</ul>
            </div>
            

            <!-- Botones -->
            <a href="https://personasjuridicas.misiones.gob.ar/" target="_blank"
               class="block text-center bg-blue-300 hover:bg-blue-400 text-white font-semibold py-3 px-4 rounded-xl shadow transition">
                Ver Artículo Oficial
            </a>



            <div class="flex gap-4 mt-6">

                <!-- Botón Cargar Datos -->
                <a href="{{ url('/login-simple?next=/secciones') }}"
                    class="bg-blue-600 text-white px-4 py-2 rounded">
                    Cargar datos
                </a>

                <!-- Botón Editar Chatbot -->
                <a href="{{ url('/login-simple?next=/preguntas') }}"
                    class="bg-green-600 text-white px-4 py-2 rounded">
                    Editar chatbot
                </a>

            </div>

        </aside>

    </section>

    <!-- FAB -->
    <button id="searchFab"
        class="hidden fixed top-24 right-6 z-40 bg-white border rounded-xl p-3 shadow-lg hover:scale-110 transition"
        title="Mostrar buscador">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-gray-700" viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M21 21l-3.8-3.8M10.5 18a7.5 7.5 0 1 1 0-15 7.5 7.5 0 0 1 0 15z"/>
        </svg>
    </button>

    <!-- Chatbot -->
    <a href="{{ url('/chatbot') }}"
   class="fixed bottom-6 right-6 z-40 w-16 h-16 rounded-full bg-white shadow-lg border flex items-center justify-center hover:scale-110 transition">
    <img src="/img/chatlogo.png" alt="chatbot" class="w-12 h-12">
</a>


    <!-- JS búsquedas -->
    <script>
        const pageBody  = document.getElementById('pageBody');
        const sidebar   = document.getElementById('sidebar');
        const content   = document.getElementById('content');
        const cards     = content.querySelectorAll('article');
        const input     = document.getElementById('searchInput');
        const btnGo     = document.getElementById('searchGo');
        const fab       = document.getElementById('searchFab');

        function normalizeText(text) {
            return text.toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "");
        }

        function filter(q) {
            const query = normalizeText(q || '');
            cards.forEach(card => {
                const match = normalizeText(card.textContent).includes(query);
                card.style.display = match ? '' : 'none';
            });
        }

        function minimize() {
            sidebar.classList.add('hidden');
            pageBody.classList.replace('lg:grid-cols-4','lg:grid-cols-1');
            fab.classList.remove('hidden');
        }

        function restore() {
            sidebar.classList.remove('hidden');
            pageBody.classList.replace('lg:grid-cols-1','lg:grid-cols-4');
            fab.classList.add('hidden');
            input.focus();
        }

        function doSearch() {
            filter(input.value);
            minimize();
        }

        input.addEventListener('keydown', e => { if(e.key==='Enter') doSearch(); });
        btnGo.addEventListener('click', doSearch);
        fab.addEventListener('click', restore);
    </script>


<script>
/* ==========================
   CONFIG VOZ
========================== */
let selectedVoice = null;
let modoVoz = false;

/* cargar voces naturales */
function loadVoices() {
    const voces = speechSynthesis.getVoices();

    const v = voces.find(v =>
        v.name.toLowerCase().includes("mb-es2") ||
        v.name.toLowerCase().includes("spanish-mbrola-2")
    );

    selectedVoice =
        v ||
        voces.find(v => v.name.toLowerCase().includes("mb-es1")) ||
        voces.find(v => v.lang.toLowerCase().includes("es")) ||
        voces[0];
}

speechSynthesis.onvoiceschanged = loadVoices;
loadVoices();

/* hablar */
function hablar(texto){
    speechSynthesis.cancel();
    if(!selectedVoice) loadVoices();

    const u = new SpeechSynthesisUtterance(texto);
    u.voice = selectedVoice;
    u.rate = 0.95;
    u.pitch = 1;
    u.volume = 1;
    speechSynthesis.speak(u);
}

/* ==========================
   ELEMENTOS
========================== */
const linksIndice = [...document.querySelectorAll(".indice-link")];
const secciones = [...document.querySelectorAll("article")];

/* ==========================
   PREGUNTA INICIAL
========================== */
window.addEventListener('load', () => {
    hablar("¿Querés la versión hablada? Presioná S para sí o N para no. Para escuchar el índice tocá la tecla i en cualquier momento.");
});


/* ocultar cuadro */
function ocultarPregunta(){
    const box = document.getElementById("vozPregunta");
    if (box) box.style.display = "none";
}

/* ==========================
   LECTURA DE ÍNDICE
========================== */
function leerIndice(){
    const partes = linksIndice.map((l,i) => `${i+1}. ${l.textContent.trim()}`);
    hablar("Índice. " + partes.join(". "));
}

/* ==========================
   LEER SECCIÓN COMPLETA
========================== */
function leerSeccionCompleta(num){
    const idx = num - 1;
    if (!secciones[idx]) return;

    const sec = secciones[idx];
    sec.scrollIntoView({behavior:"smooth"});

    // texto completo limpio
    const texto = sec.innerText.replace(/\s+/g, " ").trim();
    hablar(texto);
}

/* ==========================
   TECLADO GLOBAL
========================== */
document.addEventListener("keydown", (e)=>{
    const k = e.key.toLowerCase();

    // Activar voz
    if (k === "s") {
        modoVoz = true;
        ocultarPregunta();
        hablar("Versión hablada activada. Tocá i para escuchar el índice.");
        setTimeout(()=> leerIndice(), 1500);
        return;
    }

    // Desactivar voz
    if (k === "n") {
        modoVoz = false;
        ocultarPregunta();
        speechSynthesis.cancel();
        return;
    }

    // Tecla I = leer índice en cualquier momento
    if (k === "i") {
        leerIndice();
        return;
    }

    // Números = leer sección o hacer scroll
    if (!isNaN(k) && k !== "0") {
        const numero = parseInt(k);
        if (modoVoz) {
            leerSeccionCompleta(numero);
        } else {
            const idx = numero - 1;
            if (secciones[idx]) secciones[idx].scrollIntoView({behavior:"smooth"});
        }
    }
});

</script>





    <!-- Footer -->
    <footer class="bg-blue-100 text-gray-700 py-6 mt-auto">
        <div class="max-w-7xl mx-auto px-6 text-center">
            © {{ date('Y') }} - Ludmila Ciancia Arias. Todos los derechos reservados.
        </div>
    </footer>

</div>
@endsection
