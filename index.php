<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscripción CNA - IESTP AACD</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                    },
                    colors: {
                        navy: '#0B2239',
                        'navy-hover': '#133557',
                        inst: '#B71C1C',
                        'inst-hover': '#7F1416',
                    }
                }
            }
        }
    </script>
    <style>
        html { font-family: 'Plus Jakarta Sans', sans-serif; }
        .fade-enter { animation: fadeEnter .28s ease-out; }
        @keyframes fadeEnter {
            from { opacity: 0; transform: translateY(6px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .shake { animation: shakeX .4s ease-in-out; }
        @keyframes shakeX {
            0%,100% { transform: translateX(0); }
            25% { transform: translateX(-7px); }
            75% { transform: translateX(7px); }
        }
        .spinner {
            display: inline-block;
            width: 1.1rem;
            height: 1.1rem;
            border: 2px solid rgba(255,255,255,.35);
            border-top-color: #fff;
            border-radius: 9999px;
            animation: spin .7s linear infinite;
            vertical-align: -2px;
        }
        @keyframes spin { to { transform: rotate(360deg); } }
        .toast-in { animation: toastIn .3s ease-out; }
        @keyframes toastIn {
            from { opacity: 0; transform: translateX(60px); }
            to   { opacity: 1; transform: translateX(0); }
        }
        .step-panel { display: block; }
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
                        <p class="text-slate-300 text-xs md:text-sm mt-1">Admisión CNA — Ficha de Postulante</p>
                    </div>
                </div>
                <a href="inscritos.php"
                   class="shrink-0 bg-white/10 hover:bg-white/20 text-white rounded-lg px-4 py-2 text-sm font-medium
                          transition-colors duration-200 inline-flex items-center gap-2">
                    <i data-lucide="users" class="w-4 h-4"></i>
                    <span class="hidden sm:inline">Ver Inscritos</span>
                </a>
            </div>
        </div>
    </header>

    <!-- ================= MAIN ================= -->
    <main class="flex-1 w-full">
        <div class="max-w-6xl mx-auto px-6 pb-16">
        <!-- Contenedor flotante -->
        <div class="max-w-6xl mx-auto -mt-8 bg-white rounded-2xl shadow-xl border border-slate-200/80 p-6 md:p-10">

            <!-- ===== STEPPER 4 MÓDULOS (ancho completo) ===== -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-2 mb-8 border-b border-slate-200 pb-6" id="stepper">
                <button type="button" data-goto="1" class="step-tab group flex items-center gap-3 rounded-xl px-3 py-3 text-left transition-all duration-200">
                    <span data-circle="1" class="w-9 h-9 shrink-0 rounded-full flex items-center justify-center text-sm font-bold bg-[#0B2239] text-white shadow-lg shadow-[#0B2239]/30">1</span>
                    <span class="min-w-0">
                        <span class="block text-xs font-semibold uppercase tracking-wide text-slate-500 group-[.is-active]:text-[#0B2239]">Módulo 1</span>
                        <span data-title="1" class="block text-sm font-bold text-slate-700 group-[.is-active]:text-[#0B2239] truncate">Carrera</span>
                    </span>
                </button>
                <button type="button" data-goto="2" class="step-tab group flex items-center gap-3 rounded-xl px-3 py-3 text-left transition-all duration-200">
                    <span data-circle="2" class="w-9 h-9 shrink-0 rounded-full flex items-center justify-center text-sm font-bold bg-slate-200 text-slate-500">2</span>
                    <span class="min-w-0">
                        <span class="block text-xs font-semibold uppercase tracking-wide text-slate-500 group-[.is-active]:text-[#0B2239]">Módulo 2</span>
                        <span data-title="2" class="block text-sm font-bold text-slate-700 group-[.is-active]:text-[#0B2239] truncate">Datos Personales</span>
                    </span>
                </button>
                <button type="button" data-goto="3" class="step-tab group flex items-center gap-3 rounded-xl px-3 py-3 text-left transition-all duration-200">
                    <span data-circle="3" class="w-9 h-9 shrink-0 rounded-full flex items-center justify-center text-sm font-bold bg-slate-200 text-slate-500">3</span>
                    <span class="min-w-0">
                        <span class="block text-xs font-semibold uppercase tracking-wide text-slate-500 group-[.is-active]:text-[#0B2239]">Módulo 3</span>
                        <span data-title="3" class="block text-sm font-bold text-slate-700 group-[.is-active]:text-[#0B2239] truncate">Ubicación</span>
                    </span>
                </button>
                <button type="button" data-goto="4" class="step-tab group flex items-center gap-3 rounded-xl px-3 py-3 text-left transition-all duration-200">
                    <span data-circle="4" class="w-9 h-9 shrink-0 rounded-full flex items-center justify-center text-sm font-bold bg-slate-200 text-slate-500">4</span>
                    <span class="min-w-0">
                        <span class="block text-xs font-semibold uppercase tracking-wide text-slate-500 group-[.is-active]:text-[#0B2239]">Módulo 4</span>
                        <span data-title="4" class="block text-sm font-bold text-slate-700 group-[.is-active]:text-[#0B2239] truncate">Colegio y Foto</span>
                    </span>
                </button>
            </div>

            <!-- ===== FORM ===== -->
            <form id="formInscripcion" method="POST" enctype="multipart/form-data" novalidate>

                <!-- ============ PASO 1 ============ -->
                <div id="step-1" class="step-panel fade-enter">
                    <h2 class="text-lg font-bold text-[#0B2239] mb-6 flex items-center gap-2">
                        <i data-lucide="graduation-cap" class="w-5 h-5 text-[#B71C1C]"></i>
                        Carrera y Modalidad
                    </h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-6">
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5" for="proceso">Proceso de Admisión</label>
                            <input type="text" id="proceso" name="proceso" value="ADMISION 2026-I" readonly
                                   class="w-full rounded-xl border border-slate-300 bg-slate-100 px-4 py-2.5 text-sm text-slate-800 shadow-sm outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5" for="nacionalidad">Nacionalidad <span class="text-[#B71C1C]">*</span></label>
                            <input type="text" id="nacionalidad" name="nacionalidad" value="PERUANA" required
                                   class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-800 shadow-sm focus:border-[#0B2239] focus:ring-2 focus:ring-[#0B2239]/20 outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5" for="modalidad">Modalidad <span class="text-[#B71C1C]">*</span></label>
                            <select id="modalidad" name="modalidad" required
                                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-800 shadow-sm focus:border-[#0B2239] focus:ring-2 focus:ring-[#0B2239]/20 outline-none">
                                <option value="">Seleccione modalidad</option>
                                <option value="ORDINARIO">ORDINARIO</option>
                                <option value="EXONERADO (PRIMEROS PUESTOS)">EXONERADO (PRIMEROS PUESTOS)</option>
                                <option value="EXONERADO (DEPORTISTAS CALIFICADOS)">EXONERADO (DEPORTISTAS CALIFICADOS)</option>
                                <option value="EXONERADO (DISCAPACIDAD)">EXONERADO (DISCAPACIDAD)</option>
                                <option value="TRASLADO EXTERNO">TRASLADO EXTERNO</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5" for="turno">Turno <span class="text-[#B71C1C]">*</span></label>
                            <select id="turno" name="turno" required
                                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-800 shadow-sm focus:border-[#0B2239] focus:ring-2 focus:ring-[#0B2239]/20 outline-none">
                                <option value="">Seleccione turno</option>
                                <option value="DIURNO">DIURNO</option>
                                <option value="VESPERTINO">VESPERTINO</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5" for="primera_opcion">Primera Opción (Programa de Estudios) <span class="text-[#B71C1C]">*</span></label>
                            <select id="primera_opcion" name="primera_opcion" required
                                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-800 shadow-sm focus:border-[#0B2239] focus:ring-2 focus:ring-[#0B2239]/20 outline-none">
                                <option value="">-- Seleccione Carrera --</option>
                                <option value="Asistencia Administrativa">Asistencia Administrativa</option>
                                <option value="Diseño y Programación Web">Diseño y Programación Web</option>
                                <option value="Electricidad Industrial">Electricidad Industrial</option>
                                <option value="Electrónica Industrial">Electrónica Industrial</option>
                                <option value="Mantenimiento de Maquinaria Pesada">Mantenimiento de Maquinaria Pesada</option>
                                <option value="Mecatrónica Automotriz">Mecatrónica Automotriz</option>
                                <option value="Mecánica de Producción Industrial">Mecánica de Producción Industrial</option>
                                <option value="Metalurgia">Metalurgia</option>
                                <option value="Tecnología de Análisis Químico">Tecnología de Análisis Químico</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5" for="segunda_opcion">Segunda Opción (Opcional)</label>
                            <select id="segunda_opcion" name="segunda_opcion"
                                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-800 shadow-sm focus:border-[#0B2239] focus:ring-2 focus:ring-[#0B2239]/20 outline-none">
                                <option value="">-- Seleccione Segunda Opción --</option>
                                <option value="Asistencia Administrativa">Asistencia Administrativa</option>
                                <option value="Diseño y Programación Web">Diseño y Programación Web</option>
                                <option value="Electricidad Industrial">Electricidad Industrial</option>
                                <option value="Electrónica Industrial">Electrónica Industrial</option>
                                <option value="Mantenimiento de Maquinaria Pesada">Mantenimiento de Maquinaria Pesada</option>
                                <option value="Mecatrónica Automotriz">Mecatrónica Automotriz</option>
                                <option value="Mecánica de Producción Industrial">Mecánica de Producción Industrial</option>
                                <option value="Metalurgia">Metalurgia</option>
                                <option value="Tecnología de Análisis Químico">Tecnología de Análisis Químico</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex justify-end mt-8 pt-6 border-t border-slate-200">
                        <button type="button" data-next="2"
                                class="bg-[#0B2239] hover:bg-[#133557] text-white font-semibold rounded-xl px-6 py-3
                                       inline-flex items-center gap-2 transition-all duration-200 shadow-lg shadow-[#0B2239]/20">
                            Siguiente <i data-lucide="chevron-right" class="w-5 h-5"></i>
                        </button>
                    </div>
                </div>

                <!-- ============ PASO 2 ============ -->
                <div id="step-2" class="step-panel hidden">
                    <h2 class="text-lg font-bold text-[#0B2239] mb-6 flex items-center gap-2">
                        <i data-lucide="user" class="w-5 h-5 text-[#B71C1C]"></i>
                        Datos Personales del Postulante
                    </h2>

                    <div class="mb-6">
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5" for="dni">DNI <span class="text-[#B71C1C]">*</span></label>
                        <div class="flex flex-col sm:flex-row gap-3">
                            <input type="text" id="dni" name="dni" maxlength="8" placeholder="Ingrese 8 dígitos" required pattern="\d{8}"
                                   class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-800 shadow-sm focus:border-[#0B2239] focus:ring-2 focus:ring-[#0B2239]/20 outline-none">
                            <button type="button" id="btnBuscarDNI"
                                    class="shrink-0 bg-[#0B2239] hover:bg-[#133557] text-white rounded-xl px-4 py-2.5 font-medium
                                           inline-flex items-center justify-center gap-2 transition-all duration-200
                                           shadow-lg shadow-[#0B2239]/20 whitespace-nowrap">
                                <i data-lucide="search" class="w-4 h-4"></i>
                                Consultar RENIEC
                            </button>
                        </div>
                        <p class="text-xs text-slate-500 mt-1.5">Consulta directa a RENIEC</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5" for="apellido_paterno">Apellido Paterno <span class="text-[#B71C1C]">*</span></label>
                            <input type="text" id="apellido_paterno" name="apellido_paterno" required
                                   class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-800 shadow-sm focus:border-[#0B2239] focus:ring-2 focus:ring-[#0B2239]/20 outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5" for="apellido_materno">Apellido Materno <span class="text-[#B71C1C]">*</span></label>
                            <input type="text" id="apellido_materno" name="apellido_materno" required
                                   class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-800 shadow-sm focus:border-[#0B2239] focus:ring-2 focus:ring-[#0B2239]/20 outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5" for="nombres">Nombres <span class="text-[#B71C1C]">*</span></label>
                            <input type="text" id="nombres" name="nombres" required
                                   class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-800 shadow-sm focus:border-[#0B2239] focus:ring-2 focus:ring-[#0B2239]/20 outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5" for="sexo">Sexo <span class="text-[#B71C1C]">*</span></label>
                            <select id="sexo" name="sexo" required
                                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-800 shadow-sm focus:border-[#0B2239] focus:ring-2 focus:ring-[#0B2239]/20 outline-none">
                                <option value="">Seleccione</option>
                                <option value="MASCULINO">MASCULINO</option>
                                <option value="FEMENINO">FEMENINO</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5" for="estado_civil">Estado Civil</label>
                            <select id="estado_civil" name="estado_civil"
                                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-800 shadow-sm focus:border-[#0B2239] focus:ring-2 focus:ring-[#0B2239]/20 outline-none">
                                <option value="SOLTERO(A)">SOLTERO(A)</option>
                                <option value="CASADO(A)">CASADO(A)</option>
                                <option value="CONVIVIENTE">CONVIVIENTE</option>
                                <option value="DIVORCIADO(A)">DIVORCIADO(A)</option>
                                <option value="VIUDO(A)">VIUDO(A)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5" for="fecha_nacimiento">Fecha de Nacimiento <span class="text-[#B71C1C]">*</span></label>
                            <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" required
                                   class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-800 shadow-sm focus:border-[#0B2239] focus:ring-2 focus:ring-[#0B2239]/20 outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5" for="edad">Edad Calculada <span class="text-[#B71C1C]">*</span></label>
                            <input type="number" id="edad" name="edad" readonly required
                                   class="w-full rounded-xl border border-slate-300 bg-slate-100 px-4 py-2.5 text-sm text-slate-800 shadow-sm outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5" for="lengua_materna">Lengua Materna</label>
                            <input type="text" id="lengua_materna" name="lengua_materna" value="CASTELLANO"
                                   class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-800 shadow-sm focus:border-[#0B2239] focus:ring-2 focus:ring-[#0B2239]/20 outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5" for="discapacidad">Discapacidad</label>
                            <select id="discapacidad" name="discapacidad"
                                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-800 shadow-sm focus:border-[#0B2239] focus:ring-2 focus:ring-[#0B2239]/20 outline-none">
                                <option value="NO">NO</option>
                                <option value="SI">SI</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5" for="trabaja">¿Trabaja Actualmente?</label>
                            <select id="trabaja" name="trabaja"
                                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-800 shadow-sm focus:border-[#0B2239] focus:ring-2 focus:ring-[#0B2239]/20 outline-none">
                                <option value="NO">NO</option>
                                <option value="SI">SI</option>
                            </select>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5" for="ocupacion">Ocupación (si trabaja)</label>
                            <input type="text" id="ocupacion" name="ocupacion" placeholder="Detalle ocupación o empresa"
                                   class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-800 shadow-sm focus:border-[#0B2239] focus:ring-2 focus:ring-[#0B2239]/20 outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5" for="correo">Correo Electrónico <span class="text-[#B71C1C]">*</span></label>
                            <input type="email" id="correo" name="correo" placeholder="ejemplo@correo.com" required
                                   class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-800 shadow-sm focus:border-[#0B2239] focus:ring-2 focus:ring-[#0B2239]/20 outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5" for="telefono">Teléfono / Celular <span class="text-[#B71C1C]">*</span></label>
                            <input type="text" id="telefono" name="telefono" maxlength="15" placeholder="987654321" required
                                   class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-800 shadow-sm focus:border-[#0B2239] focus:ring-2 focus:ring-[#0B2239]/20 outline-none">
                        </div>
                    </div>

                    <div class="flex justify-between mt-8 pt-6 border-t border-slate-200">
                        <button type="button" data-prev="1"
                                class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-xl px-6 py-3
                                       inline-flex items-center gap-2 transition-all duration-200">
                            <i data-lucide="chevron-left" class="w-5 h-5"></i> Anterior
                        </button>
                        <button type="button" data-next="3"
                                class="bg-[#0B2239] hover:bg-[#133557] text-white font-semibold rounded-xl px-6 py-3
                                       inline-flex items-center gap-2 transition-all duration-200 shadow-lg shadow-[#0B2239]/20">
                            Siguiente <i data-lucide="chevron-right" class="w-5 h-5"></i>
                        </button>
                    </div>
                </div>

                <!-- ============ PASO 3 ============ -->
                <div id="step-3" class="step-panel hidden">
                    <h2 class="text-lg font-bold text-[#0B2239] mb-6 flex items-center gap-2">
                        <i data-lucide="map-pin" class="w-5 h-5 text-[#B71C1C]"></i>
                        Ubicación y Domicilio
                    </h2>

                    <!-- Lugar de Nacimiento -->
                    <div class="bg-slate-50 rounded-xl p-5 border border-slate-200/70 mb-6">
                        <h3 class="flex items-center gap-2 text-[#0B2239] font-semibold text-sm mb-4 pb-3 border-b border-slate-200">
                            <i data-lucide="baby" class="w-4 h-4 text-[#B71C1C]"></i> Lugar de Nacimiento
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5" for="depto_nacimiento">Departamento</label>
                                <select id="depto_nacimiento" name="depto_nacimiento"
                                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-800 shadow-sm focus:border-[#0B2239] focus:ring-2 focus:ring-[#0B2239]/20 outline-none dep-select" data-target="nacimiento">
                                    <option value="">Cargando...</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5" for="prov_nacimiento">Provincia</label>
                                <select id="prov_nacimiento" name="prov_nacimiento" disabled
                                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-800 shadow-sm focus:border-[#0B2239] focus:ring-2 focus:ring-[#0B2239]/20 outline-none prov-select" data-target="nacimiento">
                                    <option value="">Seleccione departamento</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5" for="ubigeo_nacimiento">Distrito (Ubigeo)</label>
                                <select id="ubigeo_nacimiento" name="ubigeo_nacimiento" disabled
                                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-800 shadow-sm focus:border-[#0B2239] focus:ring-2 focus:ring-[#0B2239]/20 outline-none dist-select" data-target="nacimiento">
                                    <option value="">Seleccione provincia</option>
                                </select>
                            </div>
                            <div class="md:col-span-3">
                                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5" for="lugar_nacimiento">Referencia de lugar / centro poblado</label>
                                <input type="text" id="lugar_nacimiento" name="lugar_nacimiento" placeholder="Ej: Centro Poblado San Juan"
                                       class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-800 shadow-sm focus:border-[#0B2239] focus:ring-2 focus:ring-[#0B2239]/20 outline-none">
                            </div>
                        </div>
                    </div>

                    <!-- Domicilio Actual -->
                    <div class="bg-slate-50 rounded-xl p-5 border border-slate-200/70 mb-6">
                        <h3 class="flex items-center gap-2 text-[#0B2239] font-semibold text-sm mb-4 pb-3 border-b border-slate-200">
                            <i data-lucide="home" class="w-4 h-4 text-[#B71C1C]"></i> Domicilio Actual
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5" for="depto_domicilio">Departamento <span class="text-[#B71C1C]">*</span></label>
                                <select id="depto_domicilio" name="depto_domicilio" required
                                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-800 shadow-sm focus:border-[#0B2239] focus:ring-2 focus:ring-[#0B2239]/20 outline-none dep-select" data-target="domicilio">
                                    <option value="">Cargando...</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5" for="prov_domicilio">Provincia <span class="text-[#B71C1C]">*</span></label>
                                <select id="prov_domicilio" name="prov_domicilio" required disabled
                                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-800 shadow-sm focus:border-[#0B2239] focus:ring-2 focus:ring-[#0B2239]/20 outline-none prov-select" data-target="domicilio">
                                    <option value="">Seleccione departamento</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5" for="ubigeo_domicilio">Distrito (Ubigeo) <span class="text-[#B71C1C]">*</span></label>
                                <select id="ubigeo_domicilio" name="ubigeo_domicilio" required disabled
                                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-800 shadow-sm focus:border-[#0B2239] focus:ring-2 focus:ring-[#0B2239]/20 outline-none dist-select" data-target="domicilio">
                                    <option value="">Seleccione provincia</option>
                                </select>
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5" for="direccion">Dirección Actual <span class="text-[#B71C1C]">*</span></label>
                                <input type="text" id="direccion" name="direccion" placeholder="Av. / Jr. / Calle y Nro." required
                                       class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-800 shadow-sm focus:border-[#0B2239] focus:ring-2 focus:ring-[#0B2239]/20 outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5" for="referencia">Referencia</label>
                                <input type="text" id="referencia" name="referencia" placeholder="Frente al parque, etc."
                                       class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-800 shadow-sm focus:border-[#0B2239] focus:ring-2 focus:ring-[#0B2239]/20 outline-none">
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-between mt-8 pt-6 border-t border-slate-200">
                        <button type="button" data-prev="2"
                                class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-xl px-6 py-3
                                       inline-flex items-center gap-2 transition-all duration-200">
                            <i data-lucide="chevron-left" class="w-5 h-5"></i> Anterior
                        </button>
                        <button type="button" data-next="4"
                                class="bg-[#0B2239] hover:bg-[#133557] text-white font-semibold rounded-xl px-6 py-3
                                       inline-flex items-center gap-2 transition-all duration-200 shadow-lg shadow-[#0B2239]/20">
                            Siguiente <i data-lucide="chevron-right" class="w-5 h-5"></i>
                        </button>
                    </div>
                </div>

                <!-- ============ PASO 4 ============ -->
                <div id="step-4" class="step-panel hidden">
                    <h2 class="text-lg font-bold text-[#0B2239] mb-6 flex items-center gap-2">
                        <i data-lucide="camera" class="w-5 h-5 text-[#B71C1C]"></i>
                        Colegio y Fotografía
                    </h2>

                    <!-- Colegio -->
                    <div class="bg-slate-50 rounded-xl p-5 border border-slate-200/70 mb-6">
                        <h3 class="flex items-center gap-2 text-[#0B2239] font-semibold text-sm mb-4 pb-3 border-b border-slate-200">
                            <i data-lucide="school" class="w-4 h-4 text-[#B71C1C]"></i> Colegio de Procedencia
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-4">
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5" for="depto_colegio">Departamento <span class="text-[#B71C1C]">*</span></label>
                                <select id="depto_colegio" name="depto_colegio" required
                                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-800 shadow-sm focus:border-[#0B2239] focus:ring-2 focus:ring-[#0B2239]/20 outline-none dep-select" data-target="colegio">
                                    <option value="">Cargando...</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5" for="prov_colegio">Provincia <span class="text-[#B71C1C]">*</span></label>
                                <select id="prov_colegio" name="prov_colegio" required disabled
                                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-800 shadow-sm focus:border-[#0B2239] focus:ring-2 focus:ring-[#0B2239]/20 outline-none prov-select" data-target="colegio">
                                    <option value="">Seleccione departamento</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5" for="ubigeo_colegio">Distrito (Ubigeo) <span class="text-[#B71C1C]">*</span></label>
                                <select id="ubigeo_colegio" name="ubigeo_colegio" required disabled
                                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-800 shadow-sm focus:border-[#0B2239] focus:ring-2 focus:ring-[#0B2239]/20 outline-none dist-select" data-target="colegio">
                                    <option value="">Seleccione provincia</option>
                                </select>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5" for="nombre_colegio">Nombre de la I.E. <span class="text-[#B71C1C]">*</span></label>
                                <input type="text" id="nombre_colegio" name="nombre_colegio" placeholder="Nombre completo de la Institución Educativa" required
                                       class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-800 shadow-sm focus:border-[#0B2239] focus:ring-2 focus:ring-[#0B2239]/20 outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5" for="anio_egreso">Año de Egreso <span class="text-[#B71C1C]">*</span></label>
                                <input type="number" id="anio_egreso" name="anio_egreso" min="1970" max="2026" value="2025" required
                                       class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-800 shadow-sm focus:border-[#0B2239] focus:ring-2 focus:ring-[#0B2239]/20 outline-none">
                            </div>
                        </div>
                    </div>

                    <!-- Fotografía + Observaciones -->
                    <div class="bg-slate-50 rounded-xl p-5 border border-slate-200/70 mb-6">
                        <h3 class="flex items-center gap-2 text-[#0B2239] font-semibold text-sm mb-4 pb-3 border-b border-slate-200">
                            <i data-lucide="image" class="w-4 h-4 text-[#B71C1C]"></i> Fotografía del Postulante
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">
                            <div>
                                <div id="photoDropzone"
                                     class="border-2 border-dashed border-slate-300 rounded-xl p-6 text-center cursor-pointer
                                            hover:border-[#0B2239] hover:bg-white transition-all duration-200"
                                     role="button" tabindex="0" aria-label="Subir fotografía">
                                    <div id="photoPreview" class="hidden">
                                        <img id="previewImg" src="" alt="Previsualización"
                                             class="mx-auto mb-3 rounded-full border-4 border-white shadow-xl w-28 h-28 object-cover">
                                    </div>
                                    <i data-lucide="camera" id="photoIcon" class="w-10 h-10 mx-auto text-slate-400 mb-2"></i>
                                    <p class="text-slate-600 font-medium text-sm">Haga clic o arrastre para subir</p>
                                    <p class="text-xs text-slate-400 mt-1">Entre 10 KB y 50 KB (JPG / PNG)</p>
                                </div>
                                <input type="file" id="foto" name="foto" class="hidden" accept="image/jpeg,image/png,image/jpg" required>
                                <div id="fotoMsg" class="mt-3 text-sm min-h-[20px]"></div>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5" for="observaciones">Observaciones Adicionales</label>
                                <textarea id="observaciones" name="observaciones" rows="6" placeholder="Algún dato o precisión que desee añadir..."
                                          class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-800 shadow-sm focus:border-[#0B2239] focus:ring-2 focus:ring-[#0B2239]/20 outline-none resize-none"></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row justify-between gap-3 mt-8 pt-6 border-t border-slate-200">
                        <button type="button" data-prev="3"
                                class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-xl px-6 py-3
                                       inline-flex items-center justify-center gap-2 transition-all duration-200">
                            <i data-lucide="chevron-left" class="w-5 h-5"></i> Anterior
                        </button>
                        <button type="submit" id="btnGuardar"
                                class="bg-[#B71C1C] hover:bg-[#7F1416] text-white font-semibold rounded-xl px-6 py-3
                                       inline-flex items-center justify-center gap-2 transition-all duration-200
                                       shadow-lg shadow-red-700/20">
                            <i data-lucide="check-circle" class="w-5 h-5"></i> Registrar Inscripción
                        </button>
                    </div>
                </div>

            </form>
        </div>
        </div>
    </main>

    <footer class="mt-auto py-4 text-center text-xs text-slate-500 border-t border-slate-200 bg-white">
        IESTP "Andrés Avelino Cáceres Dorregaray" — Sistema de Inscripción CNA
    </footer>

    <script>
    document.addEventListener('DOMContentLoaded', () => {
        if (window.lucide) lucide.createIcons();
        cargarDepartamentos();
        initPhoto();
        initStepper();
        initInputCleanup();
        initDni();
        initEdad();
    });

    /* ===================== STEPPER ===================== */
    let current = 1;
    const TOTAL = 4;

    function showStep(step) {
        current = step;
        for (let i = 1; i <= TOTAL; i++) {
            const panel = document.getElementById('step-' + i);
            if (i === step) {
                panel.classList.remove('hidden');
                panel.classList.add('fade-enter');
                setTimeout(() => panel.classList.remove('fade-enter'), 300);
            } else {
                panel.classList.add('hidden');
            }
        }
        updateTabs();
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function updateTabs() {
        for (let i = 1; i <= TOTAL; i++) {
            const circle = document.querySelector('[data-circle="' + i + '"]');
            const tab = circle.closest('.step-tab');
            const title = document.querySelector('[data-title="' + i + '"]');
            circle.className = 'w-9 h-9 shrink-0 rounded-full flex items-center justify-center text-sm font-bold transition-all duration-300';
            if (i < current) {
                circle.classList.add('bg-[#059669]', 'text-white');
                circle.innerHTML = '<i data-lucide="check" class="w-4 h-4"></i>';
                tab.classList.remove('is-active');
                tab.classList.add('bg-white');
                title.classList.remove('text-[#0B2239]');
                title.classList.add('text-slate-700');
            } else if (i === current) {
                circle.classList.add('bg-[#0B2239]', 'text-white', 'shadow-lg', 'shadow-[#0B2239]/30');
                circle.textContent = i;
                tab.classList.add('is-active', 'bg-[#0B2239]/5', 'ring-1', 'ring-[#0B2239]/15');
                tab.classList.remove('bg-white');
                title.classList.add('text-[#0B2239]');
            } else {
                circle.classList.add('bg-slate-200', 'text-slate-500');
                circle.textContent = i;
                tab.classList.remove('is-active', 'bg-[#0B2239]/5', 'ring-1', 'ring-[#0B2239]/15');
                tab.classList.add('bg-white');
                title.classList.remove('text-[#0B2239]');
                title.classList.add('text-slate-700');
            }
        }
        if (window.lucide) lucide.createIcons();
    }

    function validateStep(step) {
        const panel = document.getElementById('step-' + step);
        let ok = true;
        panel.querySelectorAll('[required]').forEach(el => {
            const empty = (el.value || '').trim() === '';
            if (empty) {
                ok = false;
                el.classList.add('border-red-500', 'ring-2', 'ring-red-500/20');
            } else {
                el.classList.remove('border-red-500', 'ring-2', 'ring-red-500/20');
            }
        });
        if (!ok) {
            panel.classList.add('shake');
            setTimeout(() => panel.classList.remove('shake'), 420);
            showToast('Complete los campos obligatorios del módulo', 'error');
        }
        return ok;
    }

    function initStepper() {
        document.querySelectorAll('[data-next]').forEach(btn => {
            btn.addEventListener('click', () => {
                if (!validateStep(current)) return;
                showStep(Math.min(parseInt(btn.dataset.next, 10), TOTAL));
            });
        });
        document.querySelectorAll('[data-prev]').forEach(btn => {
            btn.addEventListener('click', () => showStep(Math.max(parseInt(btn.dataset.prev, 10), 1)));
        });
        document.querySelectorAll('.step-tab').forEach(tab => {
            tab.addEventListener('click', () => {
                const target = parseInt(tab.dataset.goto, 10);
                if (target > current && !validateStep(current)) return;
                showStep(target);
            });
        });
        updateTabs();
    }

    /* ===================== LIMPIAR ERRORES ===================== */
    function initInputCleanup() {
        document.querySelectorAll('input, select, textarea').forEach(el => {
            const clear = () => el.classList.remove('border-red-500', 'ring-2', 'ring-red-500/20');
            el.addEventListener('input', clear);
            el.addEventListener('change', clear);
        });
    }

    /* ===================== DNI / RENIEC ===================== */
    function initDni() {
        const btn = document.getElementById('btnBuscarDNI');
        const input = document.getElementById('dni');
        if (!btn || !input) return;
        btn.addEventListener('click', consultarDNI);
        input.addEventListener('keypress', e => {
            if (e.key === 'Enter') { e.preventDefault(); consultarDNI(); }
        });
    }

    async function consultarDNI() {
        const btn = document.getElementById('btnBuscarDNI');
        const input = document.getElementById('dni');
        const dni = input.value.trim();
        if (!/^\d{8}$/.test(dni)) {
            showToast('El DNI debe tener 8 dígitos numéricos', 'error');
            return;
        }
        const original = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner"></span> Consultando...';
        try {
            const res = await fetch('api/consultar_dni.php?dni=' + encodeURIComponent(dni));
            const data = await res.json();
            if (data.success && data.data) {
                const p = data.data;
                document.getElementById('nombres').value = p.nombres || '';
                document.getElementById('apellido_paterno').value = p.apellido_paterno || '';
                document.getElementById('apellido_materno').value = p.apellido_materno || '';
                if (p.sexo) {
                    const s = String(p.sexo).toUpperCase();
                    if (s.startsWith('M')) document.getElementById('sexo').value = 'MASCULINO';
                    if (s.startsWith('F')) document.getElementById('sexo').value = 'FEMENINO';
                }
                if (p.fecha_nacimiento) {
                    document.getElementById('fecha_nacimiento').value = p.fecha_nacimiento;
                    calcularEdad();
                }
                showToast('Datos obtenidos de RENIEC', 'success');
            } else {
                showToast(data.message || 'No se obtuvieron datos para el DNI', 'error');
            }
        } catch (err) {
            console.error(err);
            showToast('Error al conectar con el servicio DNI', 'error');
        } finally {
            btn.disabled = false;
            btn.innerHTML = original;
            if (window.lucide) lucide.createIcons();
        }
    }

    /* ===================== EDAD ===================== */
    function initEdad() {
        const fecha = document.getElementById('fecha_nacimiento');
        if (fecha) fecha.addEventListener('change', calcularEdad);
    }
    function calcularEdad() {
        const fecha = new Date(document.getElementById('fecha_nacimiento').value);
        const edadInput = document.getElementById('edad');
        if (isNaN(fecha.getTime())) { edadInput.value = ''; return; }
        const hoy = new Date();
        let edad = hoy.getFullYear() - fecha.getFullYear();
        const m = hoy.getMonth() - fecha.getMonth();
        if (m < 0 || (m === 0 && hoy.getDate() < fecha.getDate())) edad--;
        edadInput.value = edad >= 0 ? edad : 0;
    }

    /* ===================== UBIGEO CASCADA ===================== */
    async function cargarDepartamentos() {
        try {
            const res = await fetch('api/ubigeo.php?action=departamentos');
            const json = await res.json();
            if (json.success && Array.isArray(json.data)) {
                document.querySelectorAll('.dep-select').forEach(sel => {
                    sel.innerHTML = '<option value="">-- Seleccione Departamento --</option>';
                    json.data.forEach(d => {
                        sel.innerHTML += '<option value="' + d.id_departamento + '">' + d.nombre + '</option>';
                    });
                });
            }
        } catch (e) {
            console.error('Error cargando departamentos:', e);
        }
    }

    document.querySelectorAll('.dep-select').forEach(sel => {
        sel.addEventListener('change', async function () {
            const target = this.dataset.target;
            const idDep = this.value;
            const prov = document.querySelector('.prov-select[data-target="' + target + '"]');
            const dist = document.querySelector('.dist-select[data-target="' + target + '"]');
            prov.innerHTML = '<option value="">Cargando...</option>';
            prov.disabled = true;
            dist.innerHTML = '<option value="">-- Seleccione Provincia Primero --</option>';
            dist.disabled = true;
            if (!idDep) { prov.innerHTML = '<option value="">-- Seleccione Departamento --</option>'; return; }
            try {
                const res = await fetch('api/ubigeo.php?action=provincias&id_departamento=' + encodeURIComponent(idDep));
                const json = await res.json();
                if (json.success) {
                    prov.innerHTML = '<option value="">-- Seleccione Provincia --</option>';
                    json.data.forEach(p => {
                        prov.innerHTML += '<option value="' + p.id_provincia + '">' + p.nombre + '</option>';
                    });
                    prov.disabled = false;
                }
            } catch (e) { console.error('Error provincias:', e); }
        });
    });

    document.querySelectorAll('.prov-select').forEach(sel => {
        sel.addEventListener('change', async function () {
            const target = this.dataset.target;
            const idProv = this.value;
            const dist = document.querySelector('.dist-select[data-target="' + target + '"]');
            dist.innerHTML = '<option value="">Cargando...</option>';
            dist.disabled = true;
            if (!idProv) { dist.innerHTML = '<option value="">-- Seleccione Provincia --</option>'; return; }
            try {
                const res = await fetch('api/ubigeo.php?action=distritos&id_provincia=' + encodeURIComponent(idProv));
                const json = await res.json();
                if (json.success) {
                    dist.innerHTML = '<option value="">-- Seleccione Distrito --</option>';
                    json.data.forEach(d => {
                        dist.innerHTML += '<option value="' + d.id_distrito + '">' + d.nombre + '</option>';
                    });
                    dist.disabled = false;
                }
            } catch (e) { console.error('Error distritos:', e); }
        });
    });

    /* ===================== FOTO ===================== */
    function initPhoto() {
        const drop = document.getElementById('photoDropzone');
        const input = document.getElementById('foto');
        if (!drop || !input) return;
        drop.addEventListener('click', () => input.click());
        drop.addEventListener('keydown', e => {
            if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); input.click(); }
        });
        ['dragenter','dragover','dragleave','drop'].forEach(ev =>
            drop.addEventListener(ev, e => { e.preventDefault(); e.stopPropagation(); }));
        ['dragenter','dragover'].forEach(ev =>
            drop.addEventListener(ev, () => drop.classList.add('border-[#0B2239]', 'bg-white')));
        ['dragleave','drop'].forEach(ev =>
            drop.addEventListener(ev, () => drop.classList.remove('border-[#0B2239]')));
        drop.addEventListener('drop', e => {
            if (e.dataTransfer.files.length) {
                input.files = e.dataTransfer.files;
                handleFile();
            }
        });
        input.addEventListener('change', handleFile);
    }

    function handleFile() {
        const input = document.getElementById('foto');
        const msg = document.getElementById('fotoMsg');
        const preview = document.getElementById('photoPreview');
        const icon = document.getElementById('photoIcon');
        const img = document.getElementById('previewImg');
        msg.innerHTML = '';
        preview.classList.add('hidden');
        icon.style.display = 'block';
        const file = input.files && input.files[0];
        if (!file) return;
        const kb = file.size / 1024;
        if (kb < 10 || kb > 50) {
            msg.innerHTML = '<span class="text-red-600 font-medium">La imagen pesa ' + kb.toFixed(2) + ' KB. Debe estar entre 10 KB y 50 KB.</span>';
            input.value = '';
            return;
        }
        if (!['image/jpeg','image/png','image/jpg'].includes(file.type)) {
            msg.innerHTML = '<span class="text-red-600 font-medium">Formato no válido. Use JPG o PNG.</span>';
            input.value = '';
            return;
        }
        msg.innerHTML = '<span class="text-emerald-600 font-medium">Imagen válida: ' + kb.toFixed(2) + ' KB</span>';
        const reader = new FileReader();
        reader.onload = e => {
            img.src = e.target.result;
            preview.classList.remove('hidden');
            icon.style.display = 'none';
        };
        reader.readAsDataURL(file);
    }

    /* ===================== SUBMIT ===================== */
    document.getElementById('formInscripcion').addEventListener('submit', async function (e) {
        e.preventDefault();
        if (!validateStep(4)) { showStep(4); return; }
        const input = document.getElementById('foto');
        if (!input.files || !input.files[0]) {
            showToast('Debe cargar una fotografía válida', 'error');
            return;
        }
        const btn = document.getElementById('btnGuardar');
        const original = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner"></span> Guardando...';
        try {
            const res = await fetch('api/guardar_postulante.php', { method: 'POST', body: new FormData(this) });
            const data = await res.json();
            if (data.success) {
                showToast('¡Inscripción exitosa!', 'success');
                setTimeout(() => window.location.href = 'inscritos.php', 1500);
            } else {
                showToast('Error: ' + (data.message || 'No se pudo guardar'), 'error');
                btn.disabled = false;
                btn.innerHTML = original;
                if (window.lucide) lucide.createIcons();
            }
        } catch (err) {
            console.error(err);
            showToast('Error en el servidor o problemas de red', 'error');
            btn.disabled = false;
            btn.innerHTML = original;
            if (window.lucide) lucide.createIcons();
        }
    });

    /* ===================== TOAST ===================== */
    function showToast(message, type) {
        document.querySelectorAll('.app-toast').forEach(t => t.remove());
        const toast = document.createElement('div');
        const color = type === 'success' ? 'bg-emerald-600' : type === 'error' ? 'bg-red-600' : 'bg-[#0B2239]';
        const icon = type === 'success' ? 'check-circle' : type === 'error' ? 'alert-circle' : 'info';
        toast.className = 'app-toast toast-in fixed bottom-6 right-6 z-50 px-5 py-3.5 rounded-xl shadow-xl flex items-center gap-3 text-white font-medium ' + color;
        toast.innerHTML = '<i data-lucide="' + icon + '" class="w-5 h-5"></i><span>' + message + '</span>';
        document.body.appendChild(toast);
        if (window.lucide) lucide.createIcons();
        setTimeout(() => { toast.style.transition = 'opacity .3s'; toast.style.opacity = '0'; setTimeout(() => toast.remove(), 300); }, 4000);
    }
    </script>
</body>
</html>