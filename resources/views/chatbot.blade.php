@extends('layouts.app')

@section('title', 'Chatbot Personas Jurídicas')

@section('content')
<div class="max-w-3xl mx-auto p-6 space-y-6">

    <h1 class="text-3xl font-bold text-center mb-6">Chatbot de Personas Jurídicas</h1>

    <!-- Área de conversación -->
    <div id="chatWindow" class="bg-gray-100 p-4 rounded-xl h-96 overflow-y-auto flex flex-col space-y-2 border">
        <!-- Mensajes se agregarán dinámicamente aquí -->
    </div>

    <!-- Preguntas sugeridas -->
    <div id="suggestedQuestions" class="flex flex-wrap gap-2 mt-2">
        <!-- Se llenarán dinámicamente -->
    </div>

    <!-- Input de usuario -->
    <div class="flex gap-2 mt-4">
        <input id="userInput" type="text" placeholder="Escribí tu consulta..."
               class="flex-1 p-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-400">
        <button id="sendBtn" class="bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-lg">Enviar</button>
    </div>
</div>

<script>
const qa = {
    "¿Qué es una persona jurídica?": `
        🏛️ <strong>Una persona jurídica</strong> es una entidad legal reconocida por la ley, que tiene capacidad para adquirir derechos y contraer obligaciones, distinta de las personas físicas que la componen. Esto significa que puede actuar en la vida jurídica de manera independiente.<br>
        ✅ <strong>Ejemplo:</strong> Una empresa, asociación civil o fundación puede comprar bienes, contratar empleados o demandar y ser demandada.<br>
        🔗 <a href="https://www.argentina.gob.ar/justicia/igj" target="_blank">Más información oficial</a>
    `,
    "¿Qué tipos de personas jurídicas existen?": `
        📚 Existen varios tipos:<br>
        <strong>1. Sociedades comerciales:</strong> Buscan lucro y pueden ser S.A., S.R.L. o S.A.S. Sus socios aportan capital y su responsabilidad depende del tipo de sociedad.<br>
        <strong>2. Asociaciones civiles:</strong> Entidades sin fines de lucro para fines culturales, educativos o deportivos. Sus miembros no buscan lucro personal.<br>
        <strong>3. Fundaciones:</strong> Patrimonio destinado a un fin común sin socios, enfocadas en bien público.<br>
        <strong>4. Cooperativas:</strong> Agrupan personas para satisfacer necesidades económicas o sociales, con gestión democrática.<br>
        🔗 <a href="https://www.argentina.gob.ar/inspeccion-general-de-justicia" target="_blank">IGJ - Personas Jurídicas</a>
    `,
    "¿Cuál es la diferencia entre persona física y persona jurídica?": `
        ⚖️ Una persona física es un individuo con derechos y obligaciones desde su nacimiento, mientras que una persona jurídica es una entidad creada por uno o más individuos y que tiene personalidad legal propia.<br>
        ✅ <strong>Ejemplo:</strong> Una persona física puede firmar contratos, mientras que una empresa (persona jurídica) también puede hacerlo, pero sus propietarios no responden con su patrimonio personal salvo excepciones legales.
    `,
    "¿Cómo se crea una persona jurídica?": `
        🛠️ Para crearla se siguen pasos generales:<br>
        1. Redacción del estatuto o contrato social que defina objeto, socios y administración.<br>
        2. Inscripción ante el Registro Público correspondiente: IGJ a nivel nacional o direcciones provinciales.<br>
        3. Obtención de CUIT ante AFIP para fines fiscales.<br>
        4. Habilitaciones y permisos según actividad económica.<br>
        ✅ Esto garantiza que la entidad tenga personalidad jurídica y pueda operar legalmente.
    `,
    "¿Necesito un abogado para crear una sociedad?": `
        No es obligatorio, pero es muy recomendable. Un abogado asegura que la sociedad cumpla con las normas legales, redacte correctamente el estatuto y el contrato social, y evite problemas futuros.<br>
        🔗 <a href="https://www.argentina.gob.ar/justicia/afianzar/caj/listado?utm_source=chatgpt.com" target="_blank">Asesoramiento legal oficial</a>
    `,
    "¿Qué es un estatuto o contrato social?": `
        Es el documento que regula la organización interna de la persona jurídica. Define el objeto, la composición de socios, capital, administración, derechos y obligaciones.<br>
        ✅ <strong>Ejemplo:</strong> Si una asociación civil quiere cambiar su objetivo de actividades, debe modificar su estatuto.
    `,
    "¿Dónde se inscribe una persona jurídica?": `
        La inscripción se realiza en el Registro Público correspondiente:<br>
        - IGJ a nivel nacional (CABA)<br>
        - Direcciones Provinciales de Personas Jurídicas según jurisdicción<br>
        🔗 <a href="https://www.argentina.gob.ar/justicia/igj" target="_blank">IGJ</a>
    `,
    "¿Qué es el CUIT y cómo se obtiene?": `
        CUIT significa Clave Única de Identificación Tributaria y sirve para identificar fiscalmente a personas físicas y jurídicas ante AFIP.<br>
        Se obtiene presentando documentación de constitución de la entidad y el domicilio legal.<br>
        🔗 <a href="https://www.afip.gob.ar/clavefiscal/ayuda/obtener-clave-fiscal.asp?utm_source=chatgpt.com" target="_blank">Más info AFIP</a>
    `,
    "¿La persona jurídica debe pagar impuestos?": `
        Sí, según su actividad debe cumplir obligaciones fiscales: Impuesto a las Ganancias, IVA, Ingresos Brutos (provincial) y, en casos especiales, Bienes Personales.<br>
        🔗 <a href="https://www.afip.gob.ar" target="_blank">AFIP</a>
    `,
    "¿Puedo cambiar el nombre o el objeto social de la empresa?": `
        Sí, requiere modificar el estatuto en una asamblea de socios y reinscribirlo en el Registro Público.<br>
        ✅ Esto permite que la sociedad adapte su actividad a nuevos objetivos o mercados.
    `,
    "¿Cómo se disuelve una persona jurídica?": `
        Se realiza mediante una asamblea que acuerda la disolución, se liquida el patrimonio de la entidad y se presenta la baja en el Registro Público. Luego se da de baja el CUIT en AFIP.<br>
        ✅ Esto asegura que no queden deudas pendientes y que la entidad deje de existir legalmente.
    `,
    "No sé qué tipo de persona jurídica me conviene, ¿me pueden asesorar?": `
        Sí, se puede orientar según el proyecto, cantidad de socios, responsabilidad frente a terceros, impuestos y costos.<br>
        🔗 <a href="https://www.argentina.gob.ar/justicia/derechofacil/leysimple/justicia-derechos-humanos/red-federal-de-patrocinio-juridico?utm_source=chatgpt.com" target="_blank">Asesoramiento legal oficial</a>
    `,
    "Tengo una consulta legal específica, ¿puedo hablar con un profesional?": `
        Sí, podemos derivarte a un abogado especializado en derecho societario o institucional para consultas específicas.<br>
        🔗 <a href="https://www.argentina.gob.ar/justicia/derechofacil/leysimple/justicia-derechos-humanos/red-federal-de-patrocinio-juridico?utm_source=chatgpt.com" target="_blank">Agendar consulta</a>
    `,
    "¿Qué significa que una persona jurídica tenga patrimonio propio?": `
        Sus bienes y deudas son independientes de los de los socios. La entidad responde con su propio patrimonio frente a terceros.<br>
        ✅ <strong>Ejemplo:</strong> Si una empresa incurre en deudas comerciales, los socios no deben responder con su dinero personal.
    `,
    "¿Qué pasa si no inscribe su domicilio correctamente?": `
        Puede recibir sanciones legales, perder notificaciones oficiales y tener problemas al contratar o hacer trámites.<br>
        ✅ Es fundamental inscribir correctamente el domicilio para evitar inconvenientes jurídicos.
    `,
    "¿Puede una persona jurídica cambiar su nombre?": `
        Sí, mediante reforma del estatuto en asamblea y reinscripción en el Registro Público.<br>
        Esto es útil si la entidad desea renovar su imagen o reflejar cambios en su objeto social.
    `,
    "¿Qué sucede cuando vence la duración de una persona jurídica?": `
        La entidad debe disolverse y liquidar bienes, a menos que los socios acuerden una prórroga y la inscriban.<br>
        ✅ Esto garantiza que la persona jurídica no continúe operando sin respaldo legal.
    `,
    "¿Cómo se modifica el contrato social o estatuto?": `
        Se realiza mediante una asamblea de socios, acta de modificación y presentación ante el Registro Público.<br>
        ✅ Esto asegura transparencia y validez legal en los cambios de la entidad.
    `,
    "¿Qué diferencia hay entre CUIT e inscripción en Ingresos Brutos?": `
        CUIT: identificación fiscal nacional (AFIP) obligatoria para cualquier actividad económica.<br>
        Ingresos Brutos: impuesto provincial sobre la actividad económica, requiere inscripción en cada jurisdicción donde opere.<br>
        ✅ Ejemplo: Una empresa vende en varias provincias y debe registrarse en cada una para Ingresos Brutos, aunque tenga un único CUIT nacional.
    `,
    "¿Qué organismo controla a las asociaciones civiles en cada provincia?": `
        Cada provincia tiene su Dirección de Personas Jurídicas o equivalente, que controla cumplimiento legal, estatutos y balances.<br>
        🔗 <a href="https://www.argentina.gob.ar/justicia/igj" target="_blank">IGJ</a>
    `,
    "¿Cuáles son las consecuencias de no inscribirse en el Registro Público?": `
        No adquiere personalidad jurídica y no puede contratar, demandar o ser demandada legalmente.<br>
        ✅ Esto limita todas sus operaciones y derechos frente a terceros.
    `,
    "¿Puede una persona jurídica privada convertirse en pública?": `
        No, solo las creadas por ley son consideradas públicas.<br>
        Las privadas no pueden asumir funciones del Estado ni recibir personería pública.
    `,
    "¿Qué significa que tengan capacidad restringida a su objeto?": `
        Solo pueden actuar dentro de las actividades previstas en su estatuto. Actuar fuera del objeto es ilegal y puede invalidar contratos.<br>
        ✅ Ejemplo: Una fundación dedicada a educación no puede abrir un negocio comercial lucrativo salvo autorización estatutaria.
    `,
    "¿Qué documentos se necesitan para habilitar un local?": `
        Estatuto inscripto, CUIT, inscripción provincial, papeles del inmueble y permisos municipales.<br>
        Esto asegura que el local cumple con normas legales y fiscales.
    `,
    "¿Qué es el acto constitutivo y por qué lo certifica un escribano?": `
        Es el documento que crea formalmente la persona jurídica y establece estatutos y socios.<br>
        El escribano valida firmas y contenido, dando fe legal de su autenticidad.
    `,
    "¿Qué diferencia hay entre fundación y asociación civil?": `
        Fundación: patrimonio destinado a un fin común, sin socios.<br>
        Asociación civil: grupo de personas con objetivo común y socios.<br>
        ✅ Ejemplo: Una fundación de ayuda social vs. un club deportivo con socios.
    `,
    "¿Qué requisitos existen para que una iglesia sea persona jurídica?": `
        Debe inscribirse y ser reconocida por la Secretaría de Culto, cumpliendo requisitos legales como estatutos, domicilio y autoridades.<br>
        Esto le permite operar legalmente y recibir beneficios fiscales.
    `,
    "¿Qué trámites se pueden hacer de forma virtual en la IGJ?": `
        Constitución de sociedades, reformas de estatuto, presentación de balances y obtención de certificados digitales.<br>
        🔗 <a href="https://www.argentina.gob.ar/justicia/igj/tramites" target="_blank">Trámites online IGJ</a>
    `,
    "¿Cómo se acredita la nacionalidad de una persona jurídica?": `
        Con estatuto que indique constitución bajo leyes argentinas y domicilio legal en el país.<br>
        ✅ Esto permite que la entidad opere legalmente y cumpla obligaciones fiscales.
    `,
    "¿Qué controles hace la municipalidad sobre las personas jurídicas?": `
        Verifica habilitación, cumplimiento de normas de seguridad y salubridad, y pago de tasas municipales.<br>
        Esto protege a la comunidad y asegura que la entidad opere legalmente.
    `,
    "¿Se puede trasladar el domicilio a otra provincia?": `
        Sí, mediante reforma del estatuto y reinscripción en el nuevo registro provincial.<br>
        Esto permite a la entidad adaptarse a cambios de operación.
    `,
    "¿Qué significa que el patrimonio sea independiente del de los socios?": `
        Las deudas y obligaciones de la entidad no afectan los bienes personales de los integrantes.<br>
        ✅ Ejemplo: Si la empresa contrae una deuda, los socios no pierden su casa ni ahorros personales.
    `
};

// Cargar preguntas desde el backend
fetch('/preguntas/json')
    .then(r => r.json())
    .then(data => {
        data.forEach(p => {
            qa[p.pregunta] = p.contenido;
        });
        console.log("Preguntas cargadas:", Object.keys(qa).length);
    })
    .catch(err => console.error("Error al cargar preguntas:", err));



// Normalizar texto para búsqueda
function normalizeText(text) {
    return text.toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "");
}

// Mostrar mensaje en chat
function appendMessage(sender, text) {
    const chatWindow = document.getElementById('chatWindow');
    const msgDiv = document.createElement('div');
    msgDiv.className = sender === 'user' ? 'self-end bg-blue-600 text-white p-2 rounded-lg max-w-[80%]' : 'self-start bg-gray-200 text-gray-800 p-2 rounded-lg max-w-[80%]';
    msgDiv.innerHTML = text;
    chatWindow.appendChild(msgDiv);
    chatWindow.scrollTop = chatWindow.scrollHeight;
}

// Filtrar preguntas sugeridas
function filterSuggestions(query) {
    const suggestionsDiv = document.getElementById('suggestedQuestions');
    suggestionsDiv.innerHTML = '';
    if (!query) return;

    const normalizedQuery = normalizeText(query);
    Object.keys(qa).forEach(question => {
        if (normalizeText(question).includes(normalizedQuery)) {
            const btn = document.createElement('button');
            btn.className = "suggestion bg-blue-300 hover:bg-blue-400 text-white py-1 px-3 rounded-full";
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

// Enviar mensaje del input
function sendMessage() {
    const input = document.getElementById('userInput');
    const msg = input.value.trim();
    if (!msg) return;
    appendMessage('user', msg);

    const answer = Object.keys(qa).find(q => normalizeText(q) === normalizeText(msg));
    setTimeout(() => appendMessage('bot', answer ? qa[answer] : 'Lo siento, no entendí tu consulta. Podés tocar alguna pregunta sugerida o reformularla.'), 300);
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
