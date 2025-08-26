<div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100">
    <!-- Header Component -->
    @livewire('header')

    <!-- Hero Section with Video - USANDO ESTRUCTURA QUE FUNCIONÓ -->
    <div style="width: 100%; height: 600px; background: black; position: relative;" x-data="{ showInfo: false }">
        <video autoplay muted loop playsinline style="width: 100%; height: 100%; object-fit: cover;">
            <source src="{{ asset('media/main4k.mp4') }}" type="video/mp4">
            ERROR: No se puede cargar el video
        </video>

        <!-- Overlay oscuro -->
        <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5);"></div>

        <!-- Contenido sobre el video -->
        <div
            style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; display: flex; align-items: center; justify-content: center;">
            <div class="text-center px-4">
                <h2 class="text-5xl font-extrabold text-white mb-4">
                    Programas de Postgrado 2024
                </h2>
                <p class="text-xl text-gray-200 mb-8">
                    Excelencia académica para tu desarrollo profesional
                </p>

                <!-- Alpine.js Toggle Button -->
                <button @click="showInfo = !showInfo"
                    class="bg-indigo-600 text-white px-8 py-3 rounded-lg hover:bg-indigo-700 transition duration-300 transform hover:scale-105">
                    <span x-text="showInfo ? 'Ocultar Información' : 'Más Información'"></span>
                </button>

                <!-- Collapsible Content -->
                <div x-show="showInfo" x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 transform scale-90"
                    x-transition:enter-end="opacity-100 transform scale-100"
                    class="mt-8 p-6 bg-white rounded-lg shadow-xl max-w-2xl mx-auto">
                    <p class="text-gray-700">
                        Nuestros programas están diseñados para profesionales que buscan expandir sus conocimientos
                        y avanzar en sus carreras. Con profesores de clase mundial y recursos de vanguardia.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Admission 2026 Section -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Main Content with Image and Text -->
            <div class="grid lg:grid-cols-2 gap-12 items-center mb-16">
                <!-- Left Side - Image -->
                <div class="order-2 lg:order-1">
                    <div class="relative rounded-2xl overflow-hidden shadow-2xl">
                        <img src="{{ asset('image/admision.jpg') }}" 
                             alt="Admisión UNAMAD - 25 años fortaleciendo el compromiso social" 
                             class="w-full h-auto object-cover">
                    </div>
                </div>
                
                <!-- Right Side - Text -->
                <div class="order-1 lg:order-2">
                    <div class="inline-flex items-center justify-center w-20 h-20 mb-6 rounded-full" style="background-color: #db0455;">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path>
                        </svg>
                    </div>
                    <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">
                        Admisión 2026-I
                    </h2>
                    <p class="text-xl text-gray-700 leading-relaxed mb-8">
                        Únete a nuestra comunidad académica de excelencia. Programas de Maestría y Doctorado diseñados para impulsar tu carrera profesional.
                    </p>
                    <div class="space-y-4 mb-8">
                        <div class="flex items-center">
                            <svg class="w-6 h-6 flex-shrink-0" style="color: #db0455;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span class="ml-3 text-gray-700">Más de 65 programas especializados</span>
                        </div>
                        <div class="flex items-center">
                            <svg class="w-6 h-6 flex-shrink-0" style="color: #db0455;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span class="ml-3 text-gray-700">Docentes con experiencia internacional</span>
                        </div>
                        <div class="flex items-center">
                            <svg class="w-6 h-6 flex-shrink-0" style="color: #db0455;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span class="ml-3 text-gray-700">Modalidades presencial, virtual e híbrida</span>
                        </div>
                    </div>
                    <!-- CTA Buttons -->
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="#" class="inline-flex items-center justify-center px-6 py-3 border border-gray-300 rounded-lg text-gray-700 bg-white hover:bg-gray-50 transition font-medium">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            Guía de Admisión
                        </a>
                        <a href="#" class="inline-flex items-center justify-center px-6 py-3 rounded-lg text-white font-medium transition hover:opacity-90" style="background-color: #db0455;">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            Inscripción en Línea
                        </a>
                    </div>
                </div>
            </div>

            <!-- Main Content Grid -->
            <div class="grid lg:grid-cols-3 gap-8 mb-12">
                <!-- Important Dates -->
                <div class="bg-white rounded-xl shadow-lg p-8 border-t-4" style="border-top-color: #db0455;">
                    <h3 class="text-2xl font-bold text-gray-900 mb-6">Fechas Importantes</h3>
                    <div class="space-y-4">
                        <div class="flex items-start">
                            <div class="flex-shrink-0 w-12 h-12 rounded-full flex items-center justify-center" style="background-color: rgba(219, 4, 85, 0.1);">
                                <svg class="w-6 h-6" style="color: #db0455;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="font-semibold text-gray-900">Inscripciones</p>
                                <p class="text-gray-600">15 Enero - 28 Febrero 2026</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <div class="flex-shrink-0 w-12 h-12 rounded-full flex items-center justify-center" style="background-color: rgba(219, 4, 85, 0.1);">
                                <svg class="w-6 h-6" style="color: #db0455;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="font-semibold text-gray-900">Examen de Admisión</p>
                                <p class="text-gray-600">15 de Marzo 2026</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <div class="flex-shrink-0 w-12 h-12 rounded-full flex items-center justify-center" style="background-color: rgba(219, 4, 85, 0.1);">
                                <svg class="w-6 h-6" style="color: #db0455;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="font-semibold text-gray-900">Inicio de Clases</p>
                                <p class="text-gray-600">Abril 2026</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Programs Available -->
                <div class="bg-white rounded-xl shadow-lg p-8">
                    <h3 class="text-2xl font-bold text-gray-900 mb-6">Programas Disponibles</h3>
                    <div class="space-y-6">
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <h4 class="font-semibold text-lg text-gray-900">Maestrías</h4>
                                <span class="px-3 py-1 text-sm font-semibold text-white rounded-full" style="background-color: #db0455;">45+ programas</span>
                            </div>
                            <ul class="text-gray-600 space-y-1 text-sm">
                                <li>• Duración: 2 años (4 semestres)</li>
                                <li>• Modalidades: Presencial, Virtual, Híbrida</li>
                                <li>• Horarios flexibles disponibles</li>
                            </ul>
                        </div>
                        <div class="border-t pt-6">
                            <div class="flex items-center justify-between mb-2">
                                <h4 class="font-semibold text-lg text-gray-900">Doctorados</h4>
                                <span class="px-3 py-1 text-sm font-semibold text-white rounded-full" style="background-color: #db0455;">20+ programas</span>
                            </div>
                            <ul class="text-gray-600 space-y-1 text-sm">
                                <li>• Duración: 3-4 años</li>
                                <li>• Enfoque en investigación</li>
                                <li>• Asesoría personalizada</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Requirements -->
                <div class="bg-white rounded-xl shadow-lg p-8">
                    <h3 class="text-2xl font-bold text-gray-900 mb-6">Requisitos</h3>
                    <div class="space-y-3">
                        <div class="flex items-start">
                            <svg class="w-5 h-5 mt-0.5 flex-shrink-0" style="color: #db0455;" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="ml-2 text-gray-700">Título profesional o grado de bachiller</span>
                        </div>
                        <div class="flex items-start">
                            <svg class="w-5 h-5 mt-0.5 flex-shrink-0" style="color: #db0455;" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="ml-2 text-gray-700">Documentación académica completa</span>
                        </div>
                        <div class="flex items-start">
                            <svg class="w-5 h-5 mt-0.5 flex-shrink-0" style="color: #db0455;" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="ml-2 text-gray-700">Carta de motivación</span>
                        </div>
                        <div class="flex items-start">
                            <svg class="w-5 h-5 mt-0.5 flex-shrink-0" style="color: #db0455;" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="ml-2 text-gray-700">Aprobar examen de admisión</span>
                        </div>
                        <div class="flex items-start">
                            <svg class="w-5 h-5 mt-0.5 flex-shrink-0" style="color: #db0455;" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="ml-2 text-gray-700">Entrevista personal (según programa)</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- CTA Buttons -->
            <div class="bg-white rounded-xl shadow-lg p-8">
                <div class="flex flex-col lg:flex-row items-center justify-between">
                    <div class="mb-6 lg:mb-0">
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">¿Listo para comenzar?</h3>
                        <p class="text-gray-600">Descarga la guía de admisión o inscríbete en línea ahora mismo.</p>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="#" class="inline-flex items-center justify-center px-6 py-3 border border-gray-300 rounded-lg text-gray-700 bg-white hover:bg-gray-50 transition font-medium">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            Guía de Admisión
                        </a>
                        <a href="#" class="inline-flex items-center justify-center px-6 py-3 rounded-lg text-white font-medium transition hover:opacity-90" style="background-color: #db0455;">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            Inscripción en Línea
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Academic Programs Section -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl font-bold text-center text-gray-900 mb-12">Conoce nuestra oferta académica</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-5 gap-8">
                <!-- Ciencias de la Salud -->
                <div class="text-center group hover:scale-105 transition-transform">
                    <div
                        class="w-24 h-24 mx-auto mb-4 bg-red-100 rounded-full flex items-center justify-center group-hover:bg-red-200 transition">
                        <!-- Heroicon: heart -->
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-12 h-12 text-red-600">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.5c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 4 3 6.015 3 8.5c0 .353.04.694.116 1.02C3.876 12.111 12 20.25 12 20.25s8.124-8.139 8.884-10.73c.076-.326.116-.667.116-1.02z" />
                        </svg>
                    </div>
                    <h3 class="font-semibold text-gray-800">Ciencias de la Salud</h3>
                </div>

                <!-- Ciencias Básicas -->
                <div class="text-center group hover:scale-105 transition-transform">
                    <div
                        class="w-24 h-24 mx-auto mb-4 bg-blue-100 rounded-full flex items-center justify-center group-hover:bg-blue-200 transition">
                        <!-- Heroicon: beaker -->
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-12 h-12 text-blue-600">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 3.104v5.714a2.25 2.25 0 0 1-.659 1.591L5 14.5M9.75 3.104c-.251.023-.501.05-.75.082m.75-.082a24.301 24.301 0 0 1 4.5 0m0 0v5.714c0 .597.237 1.17.659 1.591L19.8 15.3M14.25 3.104c.251.023.501.05.75.082M19.8 15.3l-1.57.393A9.065 9.065 0 0 1 12 15a9.065 9.065 0 0 0-6.23-.693L5 14.5m14.8.8 1.402 1.402c1.232 1.232.65 3.318-1.067 3.611A48.309 48.309 0 0 1 12 21c-2.773 0-5.491-.235-8.135-.687-1.718-.293-2.3-2.379-1.067-3.61L5 14.5" />
                        </svg>
                    </div>
                    <h3 class="font-semibold text-gray-800">Ciencias Básicas</h3>
                </div>

                <!-- Ingeniería -->
                <div class="text-center group hover:scale-105 transition-transform">
                    <div
                        class="w-24 h-24 mx-auto mb-4 bg-green-100 rounded-full flex items-center justify-center group-hover:bg-green-200 transition">
                        <!-- Heroicon: cog-6-tooth -->
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-12 h-12 text-green-600">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.325.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 0 1 1.37.49l1.296 2.247a1.125 1.125 0 0 1-.26 1.431l-1.003.827c-.293.241-.438.613-.43.992a7.723 7.723 0 0 1 0 .255c-.008.378.137.75.43.991l1.004.827c.424.35.534.955.26 1.43l-1.298 2.247a1.125 1.125 0 0 1-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.47 6.47 0 0 1-.22.128c-.331.183-.581.495-.644.869l-.213 1.281c-.09.543-.56.94-1.11.94h-2.594c-.55 0-1.019-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 0 1-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 0 1-1.369-.49l-1.297-2.247a1.125 1.125 0 0 1 .26-1.431l1.004-.827c.292-.24.437-.613.43-.991a6.932 6.932 0 0 1 0-.255c.007-.38-.138-.751-.43-.992l-1.004-.827a1.125 1.125 0 0 1-.26-1.43l1.297-2.247a1.125 1.125 0 0 1 1.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.086.22-.128.332-.183.582-.495.644-.869l.214-1.28Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                        </svg>
                    </div>
                    <h3 class="font-semibold text-gray-800">Ingeniería</h3>
                </div>

                <!-- Ciencias Económicas -->
                <div class="text-center group hover:scale-105 transition-transform">
                    <div
                        class="w-24 h-24 mx-auto mb-4 bg-yellow-100 rounded-full flex items-center justify-center group-hover:bg-yellow-200 transition">
                        <!-- Heroicon: chart-bar-square -->
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-12 h-12 text-yellow-600">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 14.25v2.25m3-4.5v4.5m3-6.75v6.75m3-9v9M6 20.25h12A2.25 2.25 0 0 0 20.25 18V6A2.25 2.25 0 0 0 18 3.75H6A2.25 2.25 0 0 0 3.75 6v12A2.25 2.25 0 0 0 6 20.25Z" />
                        </svg>
                    </div>
                    <h3 class="font-semibold text-gray-800">Ciencias Económicas y de la Gestión</h3>
                </div>

                <!-- Humanidades -->
                <div class="text-center group hover:scale-105 transition-transform">
                    <div
                        class="w-24 h-24 mx-auto mb-4 bg-purple-100 rounded-full flex items-center justify-center group-hover:bg-purple-200 transition">
                        <!-- Heroicon: academic-cap -->
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-12 h-12 text-purple-600">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5" />
                        </svg>
                    </div>
                    <h3 class="font-semibold text-gray-800">Humanidades, Cs. Jurídicas y Sociales</h3>
                </div>
            </div>
        </div>
    </section>

    <!-- Postgraduate Units Section -->
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl font-bold text-center text-gray-900 mb-12">Unidades de Posgrado</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white rounded-lg shadow-lg hover:shadow-xl transition overflow-hidden">
                    <div class="h-48 bg-gradient-to-br from-red-400 to-red-600 relative">
                        <svg class="absolute inset-0 w-full h-full p-12 text-white opacity-30" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M19 8h-2v3h-3v2h3v3h2v-3h3v-2h-3zM4 8h8v2H4zM4 13h8v2H4zM4 18h8v2H4z"/>
                            <path d="M20.5 3H3.5C2.67 3 2 3.67 2 4.5v15c0 .83.67 1.5 1.5 1.5h10.09c-.05-.33-.09-.66-.09-1v-1H4V5h16v6.68c.35.1.68.24 1 .4V4.5c0-.83-.67-1.5-1.5-1.5z"/>
                        </svg>
                        <div class="absolute bottom-4 left-4">
                            <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center">
                                <svg class="w-8 h-8" style="color: #db0455;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-semibold mb-3">Facultad de Medicina</h3>
                        <p class="text-gray-600">Programas especializados en salud y medicina</p>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow-lg hover:shadow-xl transition overflow-hidden">
                    <div class="h-48 bg-gradient-to-br from-blue-400 to-blue-600 relative">
                        <svg class="absolute inset-0 w-full h-full p-12 text-white opacity-30" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12,18.08C5.373,18.08 0,15.772 0,12.79C0,9.808 5.373,7.5 12,7.5C18.627,7.5 24,9.808 24,12.79C24,15.772 18.627,18.08 12,18.08M8.822,15.05C7.017,14.651 5.545,14.109 4.579,13.492C5.527,14.117 6.991,14.667 8.79,15.07L8.822,15.05M3.928,11.607C4.757,11.019 6.043,10.495 7.62,10.077C6.079,10.495 4.826,11.007 3.996,11.574L3.928,11.607M12,9.536C7.723,9.536 4.127,10.814 4.127,12.79C4.127,14.766 7.723,16.044 12,16.044C16.277,16.044 19.873,14.766 19.873,12.79C19.873,10.814 16.277,9.536 12,9.536M15.413,15.078C17.212,14.679 18.682,14.137 19.649,13.516C18.695,14.141 17.221,14.683 15.413,15.078M20.116,11.574C19.286,11.007 17.921,10.495 16.38,10.077C17.957,10.495 19.243,11.019 20.072,11.607L20.116,11.574Z"/>
                        </svg>
                        <div class="absolute bottom-4 left-4">
                            <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center">
                                <svg class="w-8 h-8" style="color: #db0455;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-semibold mb-3">Facultad de Ingeniería</h3>
                        <p class="text-gray-600">Maestrías y doctorados en ingeniería</p>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow-lg hover:shadow-xl transition overflow-hidden">
                    <div class="h-48 bg-gradient-to-br from-green-400 to-green-600 relative">
                        <svg class="absolute inset-0 w-full h-full p-12 text-white opacity-30" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M5,13.18V17.18L12,21L19,17.18V13.18L12,17L5,13.18M12,3L1,9L12,15L21,10.09V17H23V9L12,3Z"/>
                        </svg>
                        <div class="absolute bottom-4 left-4">
                            <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center">
                                <svg class="w-8 h-8" style="color: #db0455;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-semibold mb-3">Facultad de Educación</h3>
                        <p class="text-gray-600">Formación avanzada en pedagogía</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl font-bold text-center text-gray-900 mb-12">Nuestra Ubicación</h2>
            <div class="bg-gray-200 rounded-lg overflow-hidden shadow-xl" style="height: 400px;">
                <!-- Map - Universidad Nacional Amazónica de Madre de Dios -->
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1950.8477!2d-69.2090141!3d-12.5883528!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x917b49441850fe49%3A0x2881b0658744e313!2sUniversidad%20Nacional%20Amaz%C3%B3nica%20de%20Madre%20de%20Dios!5e0!3m2!1ses!2spe!4v1635959241845!5m2!1ses!2spe"
                    width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy">
                </iframe>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="py-16 bg-gradient-to-r from-gray-800 to-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl font-bold text-center text-white mb-12">Contáctenos</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-white">
                <div class="text-center">
                    <div class="w-16 h-16 mx-auto mb-4 rounded-full flex items-center justify-center" style="background-color: #db0455;">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-xl mb-2">Teléfono</h3>
                    <p>(01) 234-5678</p>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 mx-auto mb-4 rounded-full flex items-center justify-center" style="background-color: #db0455;">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-xl mb-2">Email</h3>
                    <p>postgrado@universidad.edu</p>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 mx-auto mb-4 rounded-full flex items-center justify-center" style="background-color: #db0455;">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-xl mb-2">Dirección</h3>
                    <p>Av. Universitaria, Lima</p>
                </div>
            </div>
        </div>
    </section>


    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-8">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <p>&copy; 2024 Universidad Nacional - Escuela de Postgrado</p>
            <p class="text-sm text-gray-400 mt-2">Desarrollado con Laravel, Livewire y Alpine.js</p>
        </div>
    </footer>

    <script>
        // Force video to play
        window.addEventListener('load', function() {
            var video = document.getElementById('bgVideo');
            if (video) {
                video.muted = true;
                var playPromise = video.play();

                if (playPromise !== undefined) {
                    playPromise.then(function() {
                        console.log('Video is playing');
                    }).catch(function(error) {
                        console.log('Autoplay prevented:', error);
                        // Try to play on user interaction
                        document.addEventListener('click', function() {
                            video.play();
                        }, {
                            once: true
                        });
                    });
                }
            }
        });
    </script>
</div>
