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
            <p class="mt-3 text-lg md:text-xl text-white drop-shadow-md">Todo lo que necesitas saber sobre su definición, clasificación y regulación en Argentina</p>
        </div>
    </header>

    <!-- Cuerpo -->
    <section id="pageBody" class="max-w-7xl mx-auto px-6 py-10 grid grid-cols-1 lg:grid-cols-4 gap-8">

        <!-- Contenido principal -->
        <div id="content" class="lg:col-span-3 space-y-10">

            <!-- Qué es -->
            <article id="que-es" class="bg-white rounded-xl shadow-lg p-6 hover:shadow-2xl transition">
                <h2 class="text-3xl font-bold text-center bg-blue-100 py-2 rounded mb-4">¿Qué es una Persona Jurídica?</h2>
                <p class="text-gray-700 mb-4">
                    Según el Código Civil y Comercial de la Nación (CCCN), una persona jurídica es un ente al que el ordenamiento le reconoce capacidad para ser sujeto de derechos y obligaciones.
                </p>
                <blockquote class="border-l-4 border-blue-400 pl-4 italic text-gray-800">
                    Artículo 141 - CCCN:<br>
                    "Son personas jurídicas todos los entes a los que el ordenamiento jurídico les confiere aptitud para adquirir derechos y contraer obligaciones para el cumplimiento de su objeto y que no sean personas humanas."
                </blockquote>
                <p class="text-gray-700 mt-3">
                    Las personas jurídicas pueden ser creadas con fines públicos o privados y son responsables de cumplir con obligaciones legales, fiscales y administrativas según su naturaleza.
                </p>
            </article>

            <!-- Clasificación -->
            <article id="clasificacion" class="bg-white rounded-xl shadow-lg p-6 hover:shadow-2xl transition">
                <h2 class="text-3xl font-bold text-center bg-blue-100 py-2 rounded mb-4">Clasificación de las Personas Jurídicas</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="border rounded-xl p-4 bg-blue-50">
                        <h3 class="text-xl font-semibold mb-2">Públicas (Art. 145 CCCN)</h3>
                        <p class="text-gray-700 mb-2">Se crean por disposición legal y están vinculadas al Estado.</p>
                        <p class="font-semibold text-gray-800">Ejemplos:</p>
                        <ul class="list-disc list-inside text-gray-700">
                            <li>Estado Nacional</li>
                            <li>Provincias</li>
                            <li>Municipios</li>
                            <li>Universidades Públicas</li>
                            <li>Inspección General de Justicia (IGJ)</li>
                            <li>INTA</li>
                            <li>CONICET</li>
                        </ul>
                    </div>
                    <div class="border rounded-xl p-4 bg-blue-50">
                        <h3 class="text-xl font-semibold mb-2">Privadas (Art. 146 CCCN)</h3>
                        <p class="text-gray-700 mb-2">Se constituyen por la voluntad de personas físicas o jurídicas.</p>
                        <p class="font-semibold text-gray-800">Ejemplos:</p>
                        <ul class="list-disc list-inside text-gray-700">
                            <li>Sociedades comerciales (S.A., S.R.L., S.A.S.)</li>
                            <li>Asociaciones civiles</li>
                            <li>Fundaciones</li>
                            <li>Cooperativas</li>
                            <li>Iglesias reconocidas</li>
                            <li>Mutuales</li>
                        </ul>
                    </div>
                </div>
            </article>

            <!-- Cuadro Comparativo -->
            <article id="comparativo" class="bg-white rounded-xl shadow-lg p-6 hover:shadow-2xl transition">
                <h2 class="text-3xl font-bold text-center bg-blue-100 py-2 rounded mb-4">Cuadro Comparativo: Públicas vs Privadas</h2>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-blue-200">
                                <th class="p-3 border">Aspecto</th>
                                <th class="p-3 border">Públicas</th>
                                <th class="p-3 border">Privadas</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-700">
                            <tr class="border-b">
                                <td class="p-3 border">Creación</td>
                                <td class="p-3 border">Por ley nacional, provincial o municipal.</td>
                                <td class="p-3 border">Por voluntad de particulares mediante acto constitutivo.</td>
                            </tr>
                            <tr class="border-b">
                                <td class="p-3 border">Ejemplos</td>
                                <td class="p-3 border">Estado, Provincias, Municipios, Universidades, IGJ.</td>
                                <td class="p-3 border">S.A., S.R.L., Fundaciones, Cooperativas, Asociaciones.</td>
                            </tr>
                            <tr class="border-b">
                                <td class="p-3 border">Control</td>
                                <td class="p-3 border">Dependen del Estado y normas de derecho público.</td>
                                <td class="p-3 border">Fiscalizadas por IGJ u organismos provinciales de contralor.</td>
                            </tr>
                            <tr>
                                <td class="p-3 border">Finalidad</td>
                                <td class="p-3 border">Satisfacción de intereses públicos y bien común.</td>
                                <td class="p-3 border">Desarrollo de actividades económicas, sociales o culturales.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </article>

            <!-- Nacimiento -->
            <article id="nacimiento" class="bg-white rounded-xl shadow-lg p-6 hover:shadow-2xl transition">
                <h2 class="text-3xl font-bold text-center bg-blue-100 py-2 rounded mb-4">¿Cómo nace una Persona Jurídica?</h2>
                <p class="text-gray-700 mb-2"><span class="font-semibold">Públicas:</span> surgen directamente de una ley nacional, provincial o municipal que dispone su creación.</p>
                <p class="text-gray-700 mb-2"><span class="font-semibold">Privadas:</span> se originan a partir de un acto constitutivo voluntario que debe cumplir ciertos requisitos legales.</p>

                <h3 class="text-xl font-semibold mt-4 mb-2">Pasos principales para la constitución de una persona jurídica privada:</h3>
                <ul class="list-decimal list-inside text-gray-700 space-y-1">
                    <li>Redacción del contrato social o estatuto.</li>
                    <li>Certificación de firmas ante escribano o autoridad competente.</li>
                    <li>Presentación en el organismo correspondiente (ej. IGJ).</li>
                    <li>Inscripción en el Registro Público.</li>
                    <li>Obtención de CUIT ante la AFIP.</li>
                    <li>Inscripción en ingresos brutos (ARBA, AGIP u organismo provincial).</li>
                    <li>Habilitaciones y registros específicos según el rubro de la actividad.</li>
                </ul>
            </article>

            <!-- Atributos -->
            <article id="atributos" class="bg-white rounded-xl shadow-lg p-6 hover:shadow-2xl transition">
                <h2 class="text-3xl font-bold text-center bg-blue-100 py-2 rounded mb-4">Atributos de las Personas Jurídicas</h2>
                <ul class="list-disc list-inside text-gray-700 space-y-1">
                    <li><span class="font-semibold">Nombre:</span> denominación social o legal, única y no repetida.</li>
                    <li><span class="font-semibold">Domicilio:</span> declarado en el estatuto o contrato social.</li>
                    <li><span class="font-semibold">Capacidad:</span> aptitud para ejercer derechos y contraer obligaciones dentro de su objeto.</li>
                    <li><span class="font-semibold">Patrimonio:</span> bienes propios, independientes del patrimonio personal de los integrantes.</li>
                    <li><span class="font-semibold">Duración:</span> tiempo de existencia establecido en el estatuto, limitado o indefinido.</li>
                    <li><span class="font-semibold">Nacionalidad:</span> son argentinas cuando se constituyen bajo las leyes del país y fijan domicilio en territorio nacional.</li>
                </ul>
            </article>

            <!-- Inscripción -->
            <article id="inscripcion" class="bg-white rounded-xl shadow-lg p-6 hover:shadow-2xl transition">
                <h2 class="text-3xl font-bold text-center bg-blue-100 py-2 rounded mb-4">Inscripción de las Personas Jurídicas</h2>
                <p class="text-gray-700 mb-2">El nacimiento efectivo de una persona jurídica requiere inscripción en los organismos de control correspondientes:</p>

                <!-- Nivel Nacional -->
                <h3 class="font-semibold mt-2">Nivel Nacional</h3>
                <ul class="list-disc list-inside text-gray-700 mb-2">
                    <li>Inspección General de Justicia (IGJ)</li>
                    <li>Competencia: Ciudad Autónoma de Buenos Aires</li>
                    <li>Modalidad: trámites presenciales y virtuales</li>
                    <li>Requisitos Generales: estatuto o contrato social, actas societarias, constancias de domicilio, documentación certificada, clave fiscal, formularios, estados contables, declaración jurada de beneficiario final y certificación de libros contables.</li>
                </ul>
                <p class="text-blue-700 font-semibold"><a href="https://personasjuridicas.misiones.gob.ar/requisitos/?utm_" target="_blank">Enlace Oficial IGJ</a></p>

                <!-- Nivel Provincial -->
                <h3 class="font-semibold mt-4">Nivel Provincial (Misiones)</h3>
                <ul class="list-disc list-inside text-gray-700 mb-2">
                    <li>Dirección General de Personas Jurídicas y Registro Público de Comercio</li>
                    <li>Competencia: Provincia de Misiones</li>
                    <li>Modalidad: trámites presenciales y a distancia</li>
                    <li>Requisitos: reserva de nombre, escritura pública certificada, acreditación de capital, planilla de datos de miembros, declaración jurada UIF, informe contable, constancias fiscales, certificación de libros, PSA si corresponde.</li>
                </ul>
                <p class="text-blue-700 font-semibold"><a href="https://personasjuridicas.misiones.gob.ar/?utm_source=chatgpt.com" target="_blank">Enlace Oficial Provincial</a></p>

                <!-- Nivel Municipal -->
                <h3 class="font-semibold mt-4">Nivel Municipal (Posadas)</h3>
                <ul class="list-disc list-inside text-gray-700">
                    <li>Municipalidad de Posadas</li>
                    <li>Competencia: Ciudad de Posadas</li>
                    <li>Modalidad: trámites presenciales</li>
                    <li>Requisitos: estatuto o contrato social inscripto, constancia de CUIT, documentación de local o sede, formulario de inscripción municipal y pago de tasas.</li>
                </ul>
                <p class="text-blue-700 font-semibold"><a href="https://www.posadas.gob.ar/guiatramite?utm_source=chatgpt.com" target="_blank">Enlace Oficial Municipal</a></p>

                <!-- Información adicional -->
                <p class="text-gray-700 mt-4">
                    Además, es recomendable consultar las normas específicas de cada tipo de persona jurídica, como sociedades por acciones, cooperativas, fundaciones y asociaciones civiles, para conocer requisitos especiales de funcionamiento, obligaciones contables y fiscales. Recursos adicionales:
                </p>
                <ul class="list-disc list-inside text-gray-700">
                    <li><a href="https://www.argentina.gob.ar/inspeccion-general-de-justicia" target="_blank" class="text-blue-700 hover:underline">IGJ - Información Oficial</a></li>
                    <li><a href="https://www.argentina.gob.ar/afip" target="_blank" class="text-blue-700 hover:underline">AFIP - Registro de CUIT</a></li>
                    <li><a href="https://www.argentina.gob.ar/ingresos-brutos" target="_blank" class="text-blue-700 hover:underline">Ingresos Brutos - Información Fiscal</a></li>
                </ul>
            </article>

        </div>

        <!-- Sidebar -->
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

            <!-- Índice -->
            <div class="bg-white rounded-xl shadow-lg p-4">
                <h3 class="text-lg font-semibold mb-2">Índice</h3>
                <ul class="space-y-1 text-blue-700">
                    <li><a href="#que-es" class="hover:underline">¿Qué es?</a></li>
                    <li><a href="#clasificacion" class="hover:underline">Clasificación</a></li>
                    <li><a href="#comparativo" class="hover:underline">Cuadro Comparativo</a></li>
                    <li><a href="#nacimiento" class="hover:underline">Nacimiento</a></li>
                    <li><a href="#atributos" class="hover:underline">Atributos</a></li>
                    <li><a href="#inscripcion" class="hover:underline">Inscripción</a></li>
                </ul>
            </div>

            <!-- Botón externo -->
            <a href="https://personasjuridicas.misiones.gob.ar/" target="_blank"
               class="block text-center bg-blue-300 hover:bg-blue-400 text-white font-semibold py-3 px-4 rounded-xl shadow transition">
                Ver Artículo Oficial
            </a>
            <br>
            <a href="{{ route('simple.login') }}" class="bg-green-600 text-white py-2 px-4 rounded">Cargar datos</a>

        </aside>

    </section>

    <!-- FAB y Chatbot (igual que antes) -->
    <button id="searchFab"
        class="hidden fixed top-24 right-6 z-40 bg-white border rounded-xl p-3 shadow-lg hover:scale-110 transition"
        title="Mostrar buscador">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-gray-700" viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M21 21l-3.8-3.8M10.5 18a7.5 7.5 0 1 1 0-15 7.5 7.5 0 0 1 0 15z"/>
        </svg>
    </button>

    <a href="{{ url('/chatbot') }}"
       class="fixed bottom-6 right-6 z-40 w-16 h-16 rounded-full bg-white shadow-lg border flex items-center justify-center hover:scale-110 transition"
       title="Chatbot">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" class="w-10 h-10 text-gray-800">
            <circle cx="32" cy="32" r="28" fill="none" stroke="currentColor" stroke-width="3"/>
            <circle cx="32" cy="32" r="23" fill="none" stroke="currentColor" stroke-width="2"/>
            <circle cx="23" cy="28" r="7" fill="none" stroke="currentColor" stroke-width="3"/>
            <circle cx="41" cy="28" r="7" fill="none" stroke="currentColor" stroke-width="3"/>
            <path d="M28 28h8" stroke="currentColor" stroke-width="3"/>
            <path d="M22 41c5 5 15 5 20 0" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
        </svg>
    </a>

    <!-- JS -->
    <script>
    const pageBody  = document.getElementById('pageBody');
    const sidebar   = document.getElementById('sidebar');
    const content   = document.getElementById('content');
    const cards     = content.querySelectorAll('article');
    const input     = document.getElementById('searchInput');
    const btnGo     = document.getElementById('searchGo');
    const fab       = document.getElementById('searchFab');

    function normalizeText(text) {
        return text
            .toLowerCase()
            .normalize("NFD")
            .replace(/[\u0300-\u036f]/g, "");
    }

    function filter(q) {
        const query = normalizeText(q || '');
        cards.forEach(card => {
            const hay = normalizeText(card.textContent).includes(query);
            card.style.display = hay ? '' : 'none';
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
    window.addEventListener('keydown', e => { if(e.key==='Escape') restore(); });
    input.addEventListener('input', e => { if(!e.target.value) filter(''); });
    </script>

    <!-- Footer -->
    <footer class="bg-blue-100 text-gray-700 py-6 mt-auto">
        <div class="max-w-7xl mx-auto px-6 text-center">
            © {{ date('Y') }} - Ludmila Ciancia Arias. Todos los derechos reservados.
        </div>
    </footer>
</div>
@endsection
