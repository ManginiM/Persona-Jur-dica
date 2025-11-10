<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pregunta;

class PreguntasSeeder extends Seeder
{
    public function run()
    {
        $preguntas = [

            "¿Qué es una persona jurídica?" => "
            🏛️ <strong>Una persona jurídica</strong> es una organización reconocida por la ley argentina que tiene derechos y obligaciones propias, separadas de las personas que la integran.<br>
            ✅ <strong>Ejemplo:</strong> Una empresa, un club o una fundación pueden firmar contratos, comprar bienes o participar en juicios sin involucrar directamente a sus socios.<br>
            🔗 <a href='https://www.argentina.gob.ar/justicia/igj' target='_blank'>Más información oficial</a>
        ",
        
        "¿Qué tipos de personas jurídicas existen?" => "
            📚 En Argentina existen:<br>
            <strong>1. Sociedades comerciales:</strong> S.A., S.R.L., S.A.S. (fines de lucro).<br>
            <strong>2. Asociaciones civiles:</strong> Clubes, centros culturales, ONG (sin fines de lucro).<br>
            <strong>3. Fundaciones:</strong> Patrimonio afectado a un fin social.<br>
            <strong>4. Cooperativas:</strong> Gestión democrática entre miembros.<br>
            ✅ <strong>Nivel nacional:</strong> IGJ regula en CABA.<br>
            ✅ <strong>Nivel provincial:</strong> Direcciones de Personas Jurídicas.<br>
            🔗 <a href='https://www.argentina.gob.ar/justicia/igj' target='_blank'>IGJ - Personas Jurídicas</a>
        ",
        
        "¿Cuál es la diferencia entre persona física y persona jurídica?" => "
            ⚖️ Una persona física es un individuo. Una persona jurídica es una entidad creada por personas que tiene existencia legal propia.<br>
            ✅ <strong>Ejemplo:</strong> Una SRL puede ser demandada sin que los dueños sean afectados personalmente.
        ",
        
        "¿Cómo se crea una persona jurídica?" => "
            🛠️ Pasos generales:<br>
            1. Redacción del estatuto o contrato social.<br>
            2. Certificación ante escribano.<br>
            3. Inscripción en el Registro Público:<br>
               • IGJ (CABA) → nivel nacional en esa jurisdicción.<br>
               • Direcciones provinciales → nivel provincial.<br>
            4. Obtención de CUIT ante AFIP (nacional).<br>
            5. Habilitaciones municipales si abre un local (nivel municipal).<br>
            ✅ La inscripción da existencia legal.
        ",
        
        "¿Necesito un abogado para crear una sociedad?" => "
            No es obligatorio, pero es recomendable para evitar rechazos en el Registro Público.<br>
            🔗 <a href='https://www.argentina.gob.ar/justicia/afianzar/caj/listado' target='_blank'>Asesoramiento oficial</a>
        ",
        
        "¿Qué es un estatuto o contrato social?" => "
            Es el documento que define el funcionamiento interno de la entidad: objeto, administración, socios, capital y reglas internas.<br>
            ✅ <strong>Ejemplo:</strong> Un club debe indicar en su estatuto qué actividades deportivas realiza.
        ",
        
        "¿Dónde se inscribe una persona jurídica?" => "
            En el Registro Público correspondiente según la jurisdicción:<br>
            • IGJ en CABA (nivel nacional para esa jurisdicción).<br>
            • Direcciones de Personas Jurídicas provinciales (nivel provincial).<br>
            ✅ El municipio no inscribe, pero sí habilita locales.<br>
            🔗 <a href='https://www.argentina.gob.ar/justicia/igj' target='_blank'>Consultar IGJ</a>
        ",
        
        "¿Qué es el CUIT y cómo se obtiene?" => "
            CUIT = Clave Única de Identificación Tributaria. Identificación fiscal nacional.<br>
            Se obtiene ante AFIP con estatuto aprobado, domicilio fiscal y documentación requerida.<br>
            🔗 <a href='https://www.afip.gob.ar' target='_blank'>AFIP</a>
        ",
        
        "¿La persona jurídica debe pagar impuestos?" => "
            Sí. Depende de cada nivel:<br>
            ✅ <strong>Nacional:</strong> IVA y Ganancias (AFIP).<br>
            ✅ <strong>Provincial:</strong> Ingresos Brutos en la agencia provincial.<br>
            ✅ <strong>Municipal:</strong> Tasas comerciales y habilitaciones.<br>
            🔗 <a href='https://www.afip.gob.ar' target='_blank'>AFIP</a>
        ",
        
        "¿Puedo cambiar el nombre o el objeto social de la empresa?" => "
            Sí. Requiere asamblea, modificación del estatuto y reinscripción en el Registro Público correspondiente (IGJ o provincial).<br>
            ✅ Permite actualizar o ampliar actividades.
        ",
        
        "¿Cómo se disuelve una persona jurídica?" => "
            1. Asamblea de disolución.<br>
            2. Liquidación del patrimonio.<br>
            3. Baja en IGJ o registro provincial.<br>
            4. Baja en AFIP (nacional).<br>
            5. Baja de habilitación municipal si existía.<br>
            ✅ Evita obligaciones futuras.
        ",
        
        "No sé qué tipo de persona jurídica me conviene, ¿me pueden asesorar?" => "
            Sí. Depende de actividad, responsabilidad, cantidad de socios e impuestos.<br>
            🔗 <a href='https://www.argentina.gob.ar/justicia/afianzar/caj/listado' target='_blank'>Asesoramiento gratuito</a>
        ",
        
        "Tengo una consulta legal específica, ¿puedo hablar con un profesional?" => "
            Sí. Puede derivarse a un abogado societario o a servicios de orientación jurídica.<br>
            🔗 <a href='https://www.argentina.gob.ar/justicia/afianzar/caj/listado' target='_blank'>Consultar profesionales</a>
        ",
        
        "¿Qué significa que una persona jurídica tenga patrimonio propio?" => "
            Sus bienes y deudas son independientes de los socios.<br>
            ✅ <strong>Ejemplo:</strong> Una deuda comercial de una SRL no afecta la casa de los socios.
        ",
        
        "¿Qué pasa si no inscribe su domicilio correctamente?" => "
            Puede sufrir sanciones, fallas en notificaciones, rechazos de trámites y problemas contractuales.<br>
            ✅ Registrar domicilio evita conflictos legales.
        ",
        
        "¿Puede una persona jurídica cambiar su nombre?" => "
            Sí. Requiere reforma del estatuto y reinscripción ante el registro público correspondiente.<br>
            ✅ Útil para rebranding o actualización institucional.
        ",
        
        "¿Qué sucede cuando vence la duración de una persona jurídica?" => "
            Debe disolverse o prorrogarse mediante asamblea y reinscripción.<br>
            ✅ Evita operar fuera del marco legal.
        ",
        
        "¿Cómo se modifica el contrato social o estatuto?" => "
            Se realiza mediante asamblea, acta de reforma y presentación ante IGJ o el organismo provincial.<br>
            ✅ Asegura validez legal de los cambios.
        ",
        
        "¿Qué diferencia hay entre CUIT e inscripción en Ingresos Brutos?" => "
            CUIT = registro fiscal nacional (AFIP).<br>
            Ingresos Brutos = impuesto provincial.<br>
            ✅ Ejemplo: Una empresa que opera en Córdoba y Santa Fe debe inscribirse en ambas provincias.
        ",
        
        "¿Qué organismo controla a las asociaciones civiles en cada provincia?" => "
            Las Direcciones Provinciales de Personas Jurídicas.<br>
            En CABA controla la IGJ.<br>
            🔗 <a href='https://www.argentina.gob.ar/justicia/igj' target='_blank'>IGJ</a>
        ",
        
        "¿Cuáles son las consecuencias de no inscribirse en el Registro Público?" => "
            La entidad no existe legalmente. No puede contratar, litigar, recibir subsidios ni emitir comprobantes válidos.<br>
            ✅ Limita completamente su actividad formal.
        ",
        
        "¿Puede una persona jurídica privada convertirse en pública?" => "
            No. Las entidades públicas solo se crean mediante ley nacional o provincial.<br>
            Las privadas no pueden asumir funciones estatales.
        ",
        
        "¿Qué significa que tengan capacidad restringida a su objeto?" => "
            Solo pueden operar dentro del objeto previsto en su estatuto.<br>
            ✅ <strong>Ejemplo:</strong> Una fundación educativa no puede abrir un comercio sin reformar su estatuto.
        ",
        
        "¿Qué documentos se necesitan para habilitar un local?" => "
            Depende del municipio, pero suele requerir:<br>
            • Estatuto o contrato social.<br>
            • CUIT (nacional).<br>
            • Inscripción en Ingresos Brutos (provincial).<br>
            • Contrato o escritura del inmueble.<br>
            • Certificados de seguridad y planos.<br>
            • Pago de tasas municipales.<br>
            ✅ Nivel municipal.
        ",
        
        "¿Qué es el acto constitutivo y por qué lo certifica un escribano?" => "
            Es el documento que crea formalmente la entidad. El escribano certifica identidades y valida el contenido.<br>
            ✅ Asegura legalidad y autenticidad.
        ",
        
        "¿Qué diferencia hay entre fundación y asociación civil?" => "
            Fundación = patrimonio afectado a un fin específico.<br>
            Asociación civil = grupo de personas con objetivo común.<br>
            ✅ Ejemplo: Fundación de ayuda vs. club barrial.
        ",
        
        "¿Qué requisitos existen para que una iglesia sea persona jurídica?" => "
            • Reconocimiento por la Secretaría de Culto (nivel nacional).<br>
            • Inscripción en el Registro Provincial correspondiente.<br>
            🔗 <a href='https://www.argentina.gob.ar/culto' target='_blank'>Secretaría de Culto</a>
        ",
        
        "¿Qué trámites se pueden hacer de forma virtual en la IGJ?" => "
            Constitución, reformas, balances, trámites registrales y certificados digitales.<br>
            🔗 <a href='https://www.argentina.gob.ar/justicia/igj' target='_blank'>IGJ online</a>
        ",
        
        "¿Cómo se acredita la nacionalidad de una persona jurídica?" => "
            Con estatuto o contrato social donde conste:<br>
            • creada bajo leyes argentinas<br>
            • domicilio legal en Argentina<br>
            ✅ Reconocimiento nacional.
        ",
        
        "¿Qué controles hace la municipalidad sobre las personas jurídicas?" => "
            La municipalidad controla habilitación comercial, seguridad, higiene, salubridad y pago de tasas.<br>
            ✅ Nivel municipal.
        ",
        
        "¿Se puede trasladar el domicilio a otra provincia?" => "
            Sí. Requiere reforma del estatuto, reinscripción en la nueva provincia y baja en la anterior.<br>
            ✅ Afecta registros provinciales y municipales.
        ",
        
        "¿Qué significa que el patrimonio sea independiente del de los socios?" => "
            Las deudas de la entidad no afectan bienes personales.<br>
            ✅ Ejemplo: Un socio de una SRL no pierde su casa por una deuda comercial de la empresa.
        ",
        
        ];

        foreach ($preguntas as $preg => $resp) {
            Pregunta::updateOrCreate(
                ['pregunta' => $preg],
                ['contenido' => $resp]
            );
        }
    }
}
