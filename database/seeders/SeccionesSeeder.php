<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Seccion;

class SeccionesSeeder extends Seeder
{
    public function run()
    {
        $sections = [
            [
                'slug' => 'que-es',
                'titulo' => '¿Qué es una Persona Jurídica?',
                'contenido' => <<<HTML
<p>Según el Código Civil y Comercial de la Nación (CCCN), una persona jurídica es un ente al que el ordenamiento le reconoce capacidad para ser sujeto de derechos y obligaciones.</p>
<blockquote class="border-l-4 border-blue-400 pl-4 italic text-gray-800">
Artículo 141 - CCCN:<br>
"Son personas jurídicas todos los entes a los que el ordenamiento jurídico les confiere aptitud para adquirir derechos y contraer obligaciones para el cumplimiento de su objeto y que no sean personas humanas."
</blockquote>
<p>Las personas jurídicas pueden ser creadas con fines públicos o privados y son responsables de cumplir con obligaciones legales, fiscales y administrativas según su naturaleza.</p>
HTML
            ],
            [
                'slug' => 'clasificacion',
                'titulo' => 'Clasificación de las Personas Jurídicas',
                'contenido' => <<<HTML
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
HTML
            ],
            [
                'slug' => 'comparativo',
                'titulo' => 'Cuadro Comparativo: Públicas vs Privadas',
                'contenido' => <<<HTML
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
HTML
            ],
            [
                'slug' => 'nacimiento',
                'titulo' => '¿Cómo nace una Persona Jurídica?',
                'contenido' => <<<HTML
<p><strong>Públicas:</strong> surgen directamente de una ley nacional, provincial o municipal que dispone su creación.</p>
<p><strong>Privadas:</strong> se originan a partir de un acto constitutivo voluntario que debe cumplir ciertos requisitos legales.</p>
<h3 class="text-xl font-semibold mt-4 mb-2">Pasos principales para la constitución de una persona jurídica privada:</h3>
<ul class="list-decimal list-inside text-gray-700 space-y-1">
  <li>Redacción del contrato social o estatuto.</li>
  <li>Certificación de firmas ante escribano o autoridad competente.</li>
  <li>Presentación en el organismo correspondiente (ej. IGJ).</li>
  <li>Inscripción en el Registro Público.</li>
  <li>Obtención de CUIT ante la AFIP.</li>
  <li>Inscripción en ingresos brutos según jurisdicción.</li>
  <li>Habilitaciones y registros específicos según el rubro.</li>
</ul>
HTML
            ],
            [
                'slug' => 'atributos',
                'titulo' => 'Atributos de las Personas Jurídicas',
                'contenido' => <<<HTML
<ul class="list-disc list-inside text-gray-700 space-y-1">
  <li><strong>Nombre:</strong> denominación social o legal, única y no repetida.</li>
  <li><strong>Domicilio:</strong> declarado en el estatuto o contrato social.</li>
  <li><strong>Capacidad:</strong> aptitud para ejercer derechos y contraer obligaciones dentro de su objeto.</li>
  <li><strong>Patrimonio:</strong> bienes propios, independientes del patrimonio personal de los integrantes.</li>
  <li><strong>Duración:</strong> tiempo de existencia establecido en el estatuto, limitado o indefinido.</li>
  <li><strong>Nacionalidad:</strong> son argentinas cuando se constituyen bajo las leyes del país y fijan domicilio en territorio nacional.</li>
</ul>
HTML
            ],
            [
                'slug' => 'inscripcion',
                'titulo' => 'Inscripción de las Personas Jurídicas',
                'contenido' => <<<HTML
<p>El nacimiento efectivo de una persona jurídica requiere inscripción en los organismos de control correspondientes:</p>
<h3 class="font-semibold mt-2">Nivel Nacional</h3>
<ul class="list-disc list-inside text-gray-700 mb-2">
  <li>Inspección General de Justicia (IGJ)</li>
  <li>Competencia: Ciudad Autónoma de Buenos Aires</li>
  <li>Modalidad: trámites presenciales y virtuales</li>
</ul>
<p class="text-blue-700 font-semibold"><a href="https://personasjuridicas.misiones.gob.ar/requisitos/?utm_" target="_blank">Enlace Oficial IGJ</a></p>
<h3 class="font-semibold mt-4">Nivel Provincial</h3>
<p>Ejemplo: requisitos provinciales y modalides.</p>
<p class="text-blue-700 font-semibold"><a href="https://personasjuridicas.misiones.gob.ar/?utm_source=chatgpt.com" target="_blank">Enlace Oficial Provincial</a></p>
HTML
            ]
        ];

        foreach ($sections as $i => $s) {
            Seccion::updateOrCreate(
                ['slug' => $s['slug']],
                [
                    'titulo' => $s['titulo'],
                    'contenido' => $s['contenido'],
                    'orden' => $i
                ]
            );
        }
    }
}
