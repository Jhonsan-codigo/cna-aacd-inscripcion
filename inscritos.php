<?php
require_once __DIR__ . "/api/conexion.php";

$sql = "
    SELECT p.*,
           nd.nombre  AS nac_distrito,  np.nombre  AS nac_provincia,  nde.nombre AS nac_departamento,
           dd.nombre  AS dom_distrito,  dp.nombre  AS dom_provincia,  dde.nombre AS dom_departamento,
           cd.nombre  AS col_distrito,  cp.nombre  AS col_provincia,  cde.nombre AS col_departamento
    FROM postulantes_cna p
    LEFT JOIN distritos nd      ON nd.id_distrito = p.ubigeo_nacimiento
    LEFT JOIN provincias np     ON np.id_provincia = nd.id_provincia
    LEFT JOIN departamentos nde ON nde.id_departamento = np.id_departamento
    LEFT JOIN distritos dd      ON dd.id_distrito = p.ubigeo_domicilio
    LEFT JOIN provincias dp     ON dp.id_provincia = dd.id_provincia
    LEFT JOIN departamentos dde ON dde.id_departamento = dp.id_departamento
    LEFT JOIN distritos cd      ON cd.id_distrito = p.ubigeo_colegio
    LEFT JOIN provincias cp     ON cp.id_provincia = cd.id_provincia
    LEFT JOIN departamentos cde ON cde.id_departamento = cp.id_departamento
    ORDER BY p.id DESC
";
$postulantes = $pdo->query($sql)->fetchAll();
$total = count($postulantes);

/** Escape seguro para HTML */
function e($valor): string {
    return htmlspecialchars((string)($valor ?? ''), ENT_QUOTES, 'UTF-8');
}

/** Clases de badge por carrera */
function badgeCarrera(string $carrera): string {
    $map = [
        'Asistencia Administrativa'              => 'bg-blue-100 text-blue-700 ring-1 ring-blue-200',
        'Diseño y Programación Web'              => 'bg-violet-100 text-violet-700 ring-1 ring-violet-200',
        'Electricidad Industrial'                => 'bg-amber-100 text-amber-700 ring-1 ring-amber-200',
        'Electrónica Industrial'                 => 'bg-cyan-100 text-cyan-700 ring-1 ring-cyan-200',
        'Mantenimiento de Maquinaria Pesada'     => 'bg-orange-100 text-orange-700 ring-1 ring-orange-200',
        'Mecatrónica Automotriz'                 => 'bg-teal-100 text-teal-700 ring-1 ring-teal-200',
        'Mecánica de Producción Industrial'      => 'bg-indigo-100 text-indigo-700 ring-1 ring-indigo-200',
        'Metalurgia'                             => 'bg-stone-200 text-stone-700 ring-1 ring-stone-300',
        'Tecnología de Análisis Químico'         => 'bg-emerald-100 text-emerald-700 ring-1 ring-emerald-200',
    ];
    return $map[$carrera] ?? 'bg-slate-100 text-slate-700 ring-1 ring-slate-200';
}

/** Iniciales para avatar de respaldo */
function iniciales(array $p): string {
    $a = mb_substr($p['nombres'] ?? '', 0, 1, 'UTF-8');
    $b = mb_substr($p['apellido_paterno'] ?? '', 0, 1, 'UTF-8');
    return mb_strtoupper($a . $b, 'UTF-8') ?: '?';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Padrón de Inscritos - IESTP AACD</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Plus Jakarta Sans', 'sans-serif'] },
                    colors: {
                        navy: '#0B2239',
                        'navy-hover': '#133557',
                        inst: '#B71C1C',
                    }
                }
            }
        }
    </script>
    <style>
        html { font-family: 'Plus Jakarta Sans', sans-serif; }
        .modal-enter { animation: modalEnter .25s ease-out; }
        @keyframes modalEnter {
            from { opacity: 0; transform: translateY(12px) scale(.98); }
            to   { opacity: 1; transform: translateY(0) scale(1); }
        }
        .overlay-enter { animation: overlayEnter .2s ease-out; }
        @keyframes overlayEnter { from { opacity: 0; } to { opacity: 1; } }
    </style>
</head>
<body class="bg-slate-100 min-h-screen flex flex-col font-sans antialiased text-slate-800">

    <!-- ================= HEADER ================= -->
    <header class="bg-[#0B2239] border-b-4 border-red-700 pt-8 pb-16">
        <div class="max-w-6xl mx-auto px-6">
            <div class="flex items-center justify-between gap-4">
                <div class="flex items-center gap-4 min-w-0">
                    <img src="assets/logo_aacd.png" alt="Escudo IESTP AACD"
                         class="w-14 h-14 object-contain bg-white rounded-full p-1 shadow-lg shrink-0"
                         onerror="this.onerror=null;this.src='https://institutocajas.edu.pe/wp-content/uploads/2025/04/f05871c1-8d6c-4765-945d-ef636c6226e4-e1778785676806.png';">
                    <div class="min-w-0">
                        <h1 class="text-lg md:text-2xl font-extrabold tracking-tight text-white leading-tight">
                            IESTP Andrés Avelino Cáceres Dorregaray
                        </h1>
                        <p class="text-slate-300 text-xs md:text-sm mt-1">Padrón de Inscritos — Admisión CNA</p>
                    </div>
                </div>
                <a href="index.php"
                   class="shrink-0 bg-white/10 hover:bg-white/20 text-white rounded-lg px-4 py-2 text-sm font-medium
                          transition-colors duration-200 inline-flex items-center gap-2">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i>
                    <span class="hidden sm:inline">Nueva Inscripción</span>
                </a>
            </div>
        </div>
    </header>

    <!-- ================= MAIN ================= -->
    <main class="flex-1 w-full">
        <div class="max-w-6xl mx-auto px-6 pb-16">
        <div class="max-w-6xl mx-auto -mt-8 bg-white rounded-2xl shadow-xl p-6 md:p-8">

            <!-- Encabezado de tarjeta -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                <div class="flex items-center gap-3">
                    <h2 class="text-xl font-bold text-[#0B2239]">Postulantes Inscritos</h2>
                    <span class="inline-flex items-center gap-1.5 bg-[#0B2239] text-white text-xs font-semibold
                                 rounded-full px-3 py-1 whitespace-nowrap">
                        <i data-lucide="users" class="w-3.5 h-3.5"></i>
                        <?= (int)$total ?> en total
                    </span>
                </div>
                <div class="relative w-full sm:w-80">
                    <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400"></i>
                    <input type="text" id="buscador" autocomplete="off"
                           placeholder="Buscar por DNI, apellidos o nombres..."
                           class="w-full pl-9 pr-3 py-2.5 rounded-xl border border-slate-300 bg-white text-sm text-slate-800
                                  shadow-sm focus:border-[#0B2239] focus:ring-2 focus:ring-[#0B2239]/20 outline-none">
                </div>
            </div>

            <?php if ($total === 0): ?>
                <!-- Estado vacío -->
                <div class="text-center py-16">
                    <div class="w-16 h-16 mx-auto rounded-full bg-slate-100 flex items-center justify-center mb-4">
                        <i data-lucide="inbox" class="w-8 h-8 text-slate-400"></i>
                    </div>
                    <p class="text-slate-600 font-medium">Aún no hay postulantes inscritos.</p>
                    <a href="index.php" class="inline-flex items-center gap-2 mt-4 text-[#0B2239] font-semibold hover:underline">
                        <i data-lucide="plus-circle" class="w-4 h-4"></i> Registrar el primero
                    </a>
                </div>
            <?php else: ?>
                <!-- Tabla -->
                <div class="overflow-x-auto rounded-xl border border-slate-200">
                    <table class="w-full text-sm" id="tabla">
                        <thead class="bg-slate-50 text-slate-500 uppercase text-[11px] tracking-wider">
                            <tr>
                                <th class="px-4 py-3 text-left font-semibold">Foto</th>
                                <th class="px-4 py-3 text-left font-semibold">Código</th>
                                <th class="px-4 py-3 text-left font-semibold">DNI</th>
                                <th class="px-4 py-3 text-left font-semibold">Apellidos y Nombres</th>
                                <th class="px-4 py-3 text-left font-semibold">1ra Opción</th>
                                <th class="px-4 py-3 text-left font-semibold">Turno</th>
                                <th class="px-4 py-3 text-left font-semibold">Celular</th>
                                <th class="px-4 py-3 text-center font-semibold">Acción</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <?php foreach ($postulantes as $p): ?>
                                <?php
                                    $nombreCompleto = trim(($p['apellido_paterno'] ?? '') . ' ' . ($p['apellido_materno'] ?? '') . ', ' . ($p['nombres'] ?? ''));
                                    $searchKey = mb_strtolower(($p['dni'] ?? '') . ' ' . ($p['apellido_paterno'] ?? '') . ' ' . ($p['apellido_materno'] ?? '') . ' ' . ($p['nombres'] ?? ''), 'UTF-8');
                                ?>
                                <tr class="fila hover:bg-slate-50 transition-colors" data-search="<?= e($searchKey) ?>">
                                    <td class="px-4 py-3">
                                        <div class="w-11 h-11 rounded-full overflow-hidden bg-[#0B2239]/10 flex items-center justify-center">
                                            <?php if (!empty($p['foto_ruta'])): ?>
                                                <img src="<?= e($p['foto_ruta']) ?>" alt="Foto"
                                                     class="w-11 h-11 object-cover rounded-full"
                                                     onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                                                <span class="hidden w-11 h-11 items-center justify-center text-xs font-bold text-[#0B2239]"><?= e(iniciales($p)) ?></span>
                                            <?php else: ?>
                                                <span class="flex items-center justify-center w-11 h-11 text-xs font-bold text-[#0B2239]"><?= e(iniciales($p)) ?></span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 font-mono text-xs text-slate-600"><?= e($p['codigo']) ?></td>
                                    <td class="px-4 py-3 font-semibold text-slate-700"><?= e($p['dni']) ?></td>
                                    <td class="px-4 py-3">
                                        <div class="font-semibold text-slate-800"><?= e($p['apellido_paterno'] . ' ' . $p['apellido_materno']) ?></div>
                                        <div class="text-slate-500 text-xs"><?= e($p['nombres']) ?></div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="inline-block text-xs font-semibold rounded-full px-2.5 py-1 <?= e(badgeCarrera($p['primera_opcion'] ?? '')) ?>">
                                            <?= e($p['primera_opcion']) ?>
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="inline-block text-xs font-medium rounded-full px-2.5 py-1 bg-slate-100 text-slate-600">
                                            <?= e($p['turno']) ?>
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-slate-600"><?= e($p['telefono']) ?></td>
                                    <td class="px-4 py-3 text-center">
                                        <button type="button" onclick="abrirFicha(<?= (int)$p['id'] ?>)"
                                                class="inline-flex items-center gap-1.5 bg-[#0B2239] hover:bg-[#133557] text-white
                                                       rounded-lg px-3 py-1.5 text-xs font-medium transition-colors duration-200 whitespace-nowrap">
                                            <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                            Ver Ficha
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Sin resultados -->
                <div id="sinResultados" class="hidden text-center py-12">
                    <i data-lucide="search-x" class="w-10 h-10 mx-auto text-slate-300 mb-3"></i>
                    <p class="text-slate-500">No se encontraron postulantes con ese criterio.</p>
                </div>
            <?php endif; ?>
        </div>
        </div>
    </main>

    <!-- ================= MODAL FICHA ================= -->
    <div id="modalFicha" class="hidden fixed inset-0 z-50">
        <!-- Backdrop -->
        <div class="absolute inset-0 bg-slate-900/60 overlay-enter" onclick="cerrarFicha()"></div>
        <!-- Panel -->
        <div class="relative z-10 flex items-center justify-center min-h-full p-4">
            <div class="modal-enter bg-white rounded-2xl shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-hidden flex flex-col">
                <!-- Header modal -->
                <div class="flex items-center justify-between gap-3 bg-[#0B2239] px-6 py-4 shrink-0">
                    <div class="flex items-center gap-2 text-white">
                        <i data-lucide="id-card" class="w-5 h-5"></i>
                        <h3 class="font-bold text-lg">Ficha del Postulante</h3>
                    </div>
                    <button type="button" onclick="cerrarFicha()"
                            class="text-white/70 hover:text-white hover:bg-white/10 rounded-lg p-1.5 transition-colors">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>
                <!-- Body modal -->
                <div id="modalBody" class="p-6 overflow-y-auto"></div>
                <!-- Footer modal -->
                <div class="px-6 py-4 border-t border-slate-200 flex justify-end shrink-0">
                    <button type="button" onclick="cerrarFicha()"
                            class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-xl px-5 py-2.5 text-sm transition-colors">
                        Cerrar
                    </button>
                </div>
            </div>
        </div>
    </div>

    <footer class="mt-auto py-4 text-center text-xs text-slate-500 border-t border-slate-200 bg-white">
        IESTP "Andrés Avelino Cáceres Dorregaray" — Sistema de Inscripción CNA
    </footer>

    <script>
        const POSTULANTES = <?= json_encode($postulantes, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
        const POR_ID = {};
        (POSTULANTES || []).forEach(p => { POR_ID[p.id] = p; });

        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) lucide.createIcons();
            initBuscador();
        });

        /* ================= BUSCADOR EN TIEMPO REAL ================= */
        function initBuscador() {
            const input = document.getElementById('buscador');
            if (!input) return;
            const filas = Array.from(document.querySelectorAll('#tabla .fila'));
            const sinRes = document.getElementById('sinResultados');

            input.addEventListener('input', () => {
                const q = input.value.trim().toLowerCase();
                let visibles = 0;
                filas.forEach(fila => {
                    const key = fila.dataset.search || '';
                    const coincide = q === '' || key.includes(q);
                    fila.classList.toggle('hidden', !coincide);
                    if (coincide) visibles++;
                });
                if (sinRes) sinRes.classList.toggle('hidden', visibles !== 0);
            });
        }

        /* ================= UTILES ================= */
        function esc(v) {
            return String(v == null ? '' : v)
                .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;').replace(/'/g, '&#39;');
        }
        function dash(v) {
            const s = (v == null ? '' : String(v)).trim();
            return s === '' ? '—' : esc(s);
        }
        /* Texto legible de ubigeo: DEPARTAMENTO / PROVINCIA / DISTRITO (código) */
        function ubigeoTexto(dep, prov, dist, code) {
            const partes = [dep, prov, dist].filter(x => x && String(x).trim() !== '');
            if (partes.length) {
                const nombre = partes.join(' / ');
                return code ? (nombre + ' (' + code + ')') : nombre;
            }
            return code || '';
        }

        /* ================= MODAL FICHA ================= */
        function abrirFicha(id) {
            const p = POR_ID[id];
            if (!p) return;

            const nombreCompleto = [p.apellido_paterno, p.apellido_materno, p.nombres]
                .filter(Boolean).join(' ');
            const iniciales = ((p.nombres || '').charAt(0) + (p.apellido_paterno || '').charAt(0)).toUpperCase() || '?';

            const fotoHtml = p.foto_ruta
                ? `<img src="${esc(p.foto_ruta)}" alt="Foto" class="w-24 h-24 object-cover rounded-full border-4 border-white shadow-lg mx-auto">`
                : `<div class="w-24 h-24 rounded-full bg-[#0B2239]/10 flex items-center justify-center text-2xl font-bold text-[#0B2239] mx-auto">${esc(iniciales)}</div>`;

            const campo = (label, value, extra = '') => `
                <div class="min-w-0 ${extra}">
                    <dt class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">${label}</dt>
                    <dd class="text-sm font-medium text-slate-800 break-words">${dash(value)}</dd>
                </div>`;

            const html = `
                <div class="text-center mb-6">
                    ${fotoHtml}
                    <p class="mt-3 font-bold text-lg text-[#0B2239]">${esc(nombreCompleto)}</p>
                    <p class="text-xs text-slate-500 font-mono">${dash(p.codigo)} · DNI ${dash(p.dni)}</p>
                </div>

                <div class="bg-slate-50/80 border border-slate-200/70 rounded-xl p-4 mb-4">
                    <h4 class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-[#0B2239] mb-3 pb-2 border-b border-slate-200">
                        <i data-lucide="graduation-cap" class="w-4 h-4 text-[#B71C1C]"></i> Datos de Admisión
                    </h4>
                    <dl class="grid grid-cols-2 md:grid-cols-3 gap-3">
                        ${campo('Proceso', p.proceso)}
                        ${campo('Modalidad', p.modalidad)}
                        ${campo('Turno', p.turno)}
                        ${campo('1ra Opción', p.primera_opcion)}
                        ${campo('2da Opción', p.segunda_opcion)}
                        ${campo('Fecha Registro', p.fecha_registro)}
                    </dl>
                </div>

                <div class="bg-slate-50/80 border border-slate-200/70 rounded-xl p-4 mb-4">
                    <h4 class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-[#0B2239] mb-3 pb-2 border-b border-slate-200">
                        <i data-lucide="user" class="w-4 h-4 text-[#B71C1C]"></i> Datos Personales
                    </h4>
                    <dl class="grid grid-cols-2 md:grid-cols-3 gap-3">
                        ${campo('Apellido Paterno', p.apellido_paterno)}
                        ${campo('Apellido Materno', p.apellido_materno)}
                        ${campo('Nombres', p.nombres)}
                        ${campo('Sexo', p.sexo)}
                        ${campo('Estado Civil', p.estado_civil)}
                        ${campo('Fecha Nacimiento', p.fecha_nacimiento)}
                        ${campo('Edad', p.edad)}
                        ${campo('Nacionalidad', p.nacionalidad)}
                        ${campo('Lengua Materna', p.lengua_materna)}
                        ${campo('Discapacidad', p.discapacidad)}
                        ${campo('¿Trabaja?', p.trabaja)}
                        ${campo('Ocupación', p.ocupacion)}
                        ${campo('Correo', p.correo, 'col-span-2')}
                        ${campo('Teléfono', p.telefono)}
                    </dl>
                </div>

                <div class="bg-slate-50/80 border border-slate-200/70 rounded-xl p-4 mb-4">
                    <h4 class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-[#0B2239] mb-3 pb-2 border-b border-slate-200">
                        <i data-lucide="map-pin" class="w-4 h-4 text-[#B71C1C]"></i> Ubicación
                    </h4>
                    <dl class="grid grid-cols-2 gap-3">
                        ${campo('Nacimiento', ubigeoTexto(p.nac_departamento, p.nac_provincia, p.nac_distrito, p.ubigeo_nacimiento), 'col-span-2')}
                        ${campo('Lugar Nacimiento', p.lugar_nacimiento)}
                        ${campo('Domicilio', ubigeoTexto(p.dom_departamento, p.dom_provincia, p.dom_distrito, p.ubigeo_domicilio), 'col-span-2')}
                        ${campo('Dirección', p.direccion)}
                        ${campo('Referencia', p.referencia)}
                        ${campo('Colegio (Ubigeo)', ubigeoTexto(p.col_departamento, p.col_provincia, p.col_distrito, p.ubigeo_colegio), 'col-span-2')}
                    </dl>
                </div>

                <div class="bg-slate-50/80 border border-slate-200/70 rounded-xl p-4 mb-4">
                    <h4 class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-[#0B2239] mb-3 pb-2 border-b border-slate-200">
                        <i data-lucide="school" class="w-4 h-4 text-[#B71C1C]"></i> Colegio
                    </h4>
                    <dl class="grid grid-cols-2 md:grid-cols-3 gap-3">
                        ${campo('Nombre I.E.', p.nombre_colegio)}
                        ${campo('Año Egreso', p.anio_egreso)}
                    </dl>
                </div>

                ${p.observaciones ? `
                <div>
                    <h4 class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-[#0B2239] mb-2">
                        <i data-lucide="notebook-pen" class="w-4 h-4 text-[#B71C1C]"></i> Observaciones
                    </h4>
                    <p class="text-sm text-slate-700 bg-slate-50 rounded-xl p-3 border border-slate-200">${esc(p.observaciones)}</p>
                </div>` : ''}
            `;

            document.getElementById('modalBody').innerHTML = html;
            const modal = document.getElementById('modalFicha');
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
            if (window.lucide) lucide.createIcons();
        }

        function cerrarFicha() {
            document.getElementById('modalFicha').classList.add('hidden');
            document.body.style.overflow = '';
        }

        /* Cerrar con tecla Escape */
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') cerrarFicha();
        });
    </script>
</body>
</html>