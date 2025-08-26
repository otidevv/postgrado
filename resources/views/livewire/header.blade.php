<header x-data="{ 
    mobileMenuOpen: false, 
    activeDropdown: null,
    hoverDropdown: null,
    openDropdown(menu) {
        if (this.activeDropdown === menu) {
            this.activeDropdown = null;
        } else {
            this.activeDropdown = menu;
        }
    },
    closeDropdowns() {
        this.activeDropdown = null;
        this.hoverDropdown = null;
    }
}" 
@click.away="closeDropdowns()"
class="bg-white shadow-lg sticky top-0 z-50">
    
    <!-- Top Bar -->
    <div class="bg-gradient-to-r from-blue-900 to-blue-800 text-white py-1">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center text-xs">
                <div class="flex items-center space-x-3 text-gray-200">
                    <span class="flex items-center space-x-1">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        <span>postgrado@universidad.edu</span>
                    </span>
                    <span class="flex items-center space-x-1">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                        <span>(01) 234-5678</span>
                    </span>
                </div>
                <div class="hidden md:flex items-center space-x-3 text-xs">
                    <a href="#" class="hover:text-yellow-300 transition-colors">Campus Virtual</a>
                    <span class="text-gray-400">|</span>
                    <a href="#" class="hover:text-yellow-300 transition-colors">Biblioteca</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Header -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center py-3">
            
            <!-- Logo -->
            <div class="flex items-center">
                <a href="/" class="flex items-center space-x-3">
                    <!-- Logo Oficial -->
                    <img src="{{ asset('image/logopostgrado.png') }}" 
                         alt="Logo Postgrado Universidad Nacional" 
                         class="h-12 w-auto object-contain">
                    <div>
                        <h1 class="text-base font-semibold text-gray-900 leading-tight">Universidad Nacional</h1>
                        <p class="text-[10px] text-gray-600 leading-tight">Escuela de Postgrado</p>
                    </div>
                </a>
            </div>

            <!-- Desktop Navigation -->
            <nav class="hidden lg:flex items-center space-x-0">
                
                <!-- Doctorados y Maestrías Dropdown -->
                <div class="relative"
                     @mouseenter="hoverDropdown = 'programas'"
                     @mouseleave="hoverDropdown = null">
                    <button @click="openDropdown('programas')" 
                            :class="hoverDropdown === 'programas' || activeDropdown === 'programas' ? 'bg-blue-50 text-blue-700' : 'text-gray-700 hover:bg-gray-50'"
                            class="px-3 py-2 rounded-md text-sm font-medium transition-colors flex items-center space-x-1">
                        <span>Doctorados y Maestrías</span>
                        <svg class="w-3.5 h-3.5 transition-transform" 
                             :class="hoverDropdown === 'programas' || activeDropdown === 'programas' ? 'rotate-180' : ''"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    
                    <div x-show="hoverDropdown === 'programas' || activeDropdown === 'programas'"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 transform scale-95"
                         x-transition:enter-end="opacity-100 transform scale-100"
                         class="absolute left-0 pt-1 w-80">
                        <div class="bg-white rounded-lg shadow-xl border border-gray-200 overflow-hidden">
                        
                        <div class="p-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white">
                            <h3 class="font-semibold text-sm">Programas de Postgrado</h3>
                            <p class="text-[10px] opacity-90">Excelencia académica y desarrollo profesional</p>
                        </div>
                        
                        <div class="p-1">
                            <a href="#" class="block px-3 py-2 hover:bg-blue-50 rounded-md transition-colors group">
                                <div class="text-sm font-medium text-gray-900 group-hover:text-blue-600">Doctorados</div>
                                <div class="text-xs text-gray-500">8 programas disponibles</div>
                            </a>
                            <a href="#" class="block px-3 py-2 hover:bg-blue-50 rounded-md transition-colors group">
                                <div class="text-sm font-medium text-gray-900 group-hover:text-blue-600">Maestrías</div>
                                <div class="text-xs text-gray-500">15 programas disponibles</div>
                            </a>
                            <a href="#" class="block px-3 py-2 hover:bg-blue-50 rounded-md transition-colors group">
                                <div class="text-sm font-medium text-gray-900 group-hover:text-blue-600">Diplomados</div>
                                <div class="text-xs text-gray-500">12 programas disponibles</div>
                            </a>
                        </div>
                        </div>
                    </div>
                </div>

                <!-- Segunda Especialidad Dropdown -->
                <div class="relative"
                     @mouseenter="hoverDropdown = 'especialidad'"
                     @mouseleave="hoverDropdown = null">
                    <button @click="openDropdown('especialidad')"
                            :class="hoverDropdown === 'especialidad' || activeDropdown === 'especialidad' ? 'bg-blue-50 text-blue-700' : 'text-gray-700 hover:bg-gray-50'"
                            class="px-3 py-2 rounded-md text-sm font-medium transition-colors flex items-center space-x-1">
                        <span>Seg. Especialidad</span>
                        <svg class="w-3.5 h-3.5 transition-transform"
                             :class="hoverDropdown === 'especialidad' || activeDropdown === 'especialidad' ? 'rotate-180' : ''"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    
                    <div x-show="hoverDropdown === 'especialidad' || activeDropdown === 'especialidad'"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 transform scale-95"
                         x-transition:enter-end="opacity-100 transform scale-100"
                         class="absolute left-0 pt-1 w-72">
                        <div class="bg-white rounded-lg shadow-xl border border-gray-200">
                        <div class="p-1">
                            <a href="#" class="block px-3 py-2 hover:bg-purple-50 rounded-md transition-colors">
                                <div class="text-sm font-medium text-gray-900">Educación</div>
                            </a>
                            <a href="#" class="block px-3 py-2 hover:bg-purple-50 rounded-md transition-colors">
                                <div class="text-sm font-medium text-gray-900">Salud</div>
                            </a>
                            <a href="#" class="block px-3 py-2 hover:bg-purple-50 rounded-md transition-colors">
                                <div class="text-sm font-medium text-gray-900">Ingeniería</div>
                            </a>
                            <a href="#" class="block px-3 py-2 hover:bg-purple-50 rounded-md transition-colors">
                                <div class="text-sm font-medium text-gray-900">Derecho</div>
                            </a>
                        </div>
                        </div>
                    </div>
                </div>

                <!-- Admisión Dropdown -->
                <div class="relative"
                     @mouseenter="hoverDropdown = 'admision'"
                     @mouseleave="hoverDropdown = null">
                    <button @click="openDropdown('admision')"
                            :class="hoverDropdown === 'admision' || activeDropdown === 'admision' ? 'bg-blue-50 text-blue-700' : 'text-gray-700 hover:bg-gray-50'"
                            class="px-3 py-2 rounded-md text-sm font-medium transition-colors flex items-center space-x-1">
                        <span>Admisión</span>
                        <svg class="w-3.5 h-3.5 transition-transform"
                             :class="hoverDropdown === 'admision' || activeDropdown === 'admision' ? 'rotate-180' : ''"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    
                    <div x-show="hoverDropdown === 'admision' || activeDropdown === 'admision'"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 transform scale-95"
                         x-transition:enter-end="opacity-100 transform scale-100"
                         class="absolute left-0 pt-1 w-72">
                        <div class="bg-white rounded-lg shadow-xl border border-gray-200">
                        <div class="p-1">
                            <a href="#" class="block px-3 py-2 hover:bg-green-50 rounded-md transition-colors">
                                <div class="text-sm font-medium text-gray-900">Proceso de Admisión 2024</div>
                            </a>
                            <a href="#" class="block px-3 py-2 hover:bg-green-50 rounded-md transition-colors">
                                <div class="text-sm font-medium text-gray-900">Requisitos</div>
                            </a>
                            <a href="#" class="block px-3 py-2 hover:bg-green-50 rounded-md transition-colors">
                                <div class="text-sm font-medium text-gray-900">Cronograma</div>
                            </a>
                            <a href="#" class="block px-3 py-2 hover:bg-green-50 rounded-md transition-colors">
                                <div class="text-sm font-medium text-gray-900">Guía del Postulante</div>
                            </a>
                        </div>
                        </div>
                    </div>
                </div>

                <!-- Estudiante Dropdown -->
                <div class="relative"
                     @mouseenter="hoverDropdown = 'estudiante'"
                     @mouseleave="hoverDropdown = null">
                    <button @click="openDropdown('estudiante')"
                            :class="hoverDropdown === 'estudiante' || activeDropdown === 'estudiante' ? 'bg-blue-50 text-blue-700' : 'text-gray-700 hover:bg-gray-50'"
                            class="px-3 py-2 rounded-md text-sm font-medium transition-colors flex items-center space-x-1">
                        <span>Estudiante</span>
                        <svg class="w-3.5 h-3.5 transition-transform"
                             :class="hoverDropdown === 'estudiante' || activeDropdown === 'estudiante' ? 'rotate-180' : ''"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    
                    <div x-show="hoverDropdown === 'estudiante' || activeDropdown === 'estudiante'"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 transform scale-95"
                         x-transition:enter-end="opacity-100 transform scale-100"
                         class="absolute left-0 pt-1 w-72">
                        <div class="bg-white rounded-lg shadow-xl border border-gray-200">
                        <div class="p-1">
                            <a href="#" class="block px-3 py-2 hover:bg-orange-50 rounded-md transition-colors">
                                <div class="text-sm font-medium text-gray-900">Matrícula</div>
                            </a>
                            <a href="#" class="block px-3 py-2 hover:bg-orange-50 rounded-md transition-colors">
                                <div class="text-sm font-medium text-gray-900">Horarios</div>
                            </a>
                            <a href="#" class="block px-3 py-2 hover:bg-orange-50 rounded-md transition-colors">
                                <div class="text-sm font-medium text-gray-900">Pagos</div>
                            </a>
                            <a href="#" class="block px-3 py-2 hover:bg-orange-50 rounded-md transition-colors">
                                <div class="text-sm font-medium text-gray-900">Trámites</div>
                            </a>
                            <a href="#" class="block px-3 py-2 hover:bg-orange-50 rounded-md transition-colors">
                                <div class="text-sm font-medium text-gray-900">Reglamentos</div>
                            </a>
                        </div>
                        </div>
                    </div>
                </div>

                <!-- Unidad de Idiomas -->
                <a href="#" class="px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                    Unidad de Idiomas
                </a>

                <!-- Transparencia -->
                <a href="#" class="px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                    Transparencia
                </a>
            </nav>

            <!-- Mobile menu button -->
            <button @click="mobileMenuOpen = !mobileMenuOpen" 
                    class="lg:hidden p-2 rounded-lg hover:bg-gray-100 transition">
                <svg x-show="!mobileMenuOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
                <svg x-show="mobileMenuOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>

    <!-- Mobile Navigation -->
    <div x-show="mobileMenuOpen" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         class="lg:hidden bg-white border-t">
        <div class="px-4 py-2 space-y-1">
            
            <!-- Mobile Doctorados y Maestrías -->
            <div>
                <button @click="activeDropdown = activeDropdown === 'mobile-programas' ? null : 'mobile-programas'"
                        class="w-full flex justify-between items-center px-3 py-2 rounded-lg text-gray-700 hover:bg-gray-50">
                    <span class="font-medium">Doctorados y Maestrías</span>
                    <svg class="w-4 h-4 transition-transform"
                         :class="activeDropdown === 'mobile-programas' ? 'rotate-180' : ''"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <div x-show="activeDropdown === 'mobile-programas'" 
                     x-transition
                     class="pl-4 space-y-1 mt-1">
                    <a href="#" class="block px-3 py-2 text-gray-600 hover:bg-blue-50 rounded-lg">Doctorados</a>
                    <a href="#" class="block px-3 py-2 text-gray-600 hover:bg-blue-50 rounded-lg">Maestrías</a>
                    <a href="#" class="block px-3 py-2 text-gray-600 hover:bg-blue-50 rounded-lg">Diplomados</a>
                </div>
            </div>

            <!-- Mobile Segunda Especialidad -->
            <div>
                <button @click="activeDropdown = activeDropdown === 'mobile-especialidad' ? null : 'mobile-especialidad'"
                        class="w-full flex justify-between items-center px-3 py-2 rounded-lg text-gray-700 hover:bg-gray-50">
                    <span class="font-medium">Seg. Especialidad</span>
                    <svg class="w-4 h-4 transition-transform"
                         :class="activeDropdown === 'mobile-especialidad' ? 'rotate-180' : ''"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <div x-show="activeDropdown === 'mobile-especialidad'"
                     x-transition
                     class="pl-4 space-y-1 mt-1">
                    <a href="#" class="block px-3 py-2 text-gray-600 hover:bg-purple-50 rounded-lg">Educación</a>
                    <a href="#" class="block px-3 py-2 text-gray-600 hover:bg-purple-50 rounded-lg">Salud</a>
                    <a href="#" class="block px-3 py-2 text-gray-600 hover:bg-purple-50 rounded-lg">Ingeniería</a>
                    <a href="#" class="block px-3 py-2 text-gray-600 hover:bg-purple-50 rounded-lg">Derecho</a>
                </div>
            </div>

            <!-- Mobile Admisión -->
            <div>
                <button @click="activeDropdown = activeDropdown === 'mobile-admision' ? null : 'mobile-admision'"
                        class="w-full flex justify-between items-center px-3 py-2 rounded-lg text-gray-700 hover:bg-gray-50">
                    <span class="font-medium">Admisión</span>
                    <svg class="w-4 h-4 transition-transform"
                         :class="activeDropdown === 'mobile-admision' ? 'rotate-180' : ''"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <div x-show="activeDropdown === 'mobile-admision'"
                     x-transition
                     class="pl-4 space-y-1 mt-1">
                    <a href="#" class="block px-3 py-2 text-gray-600 hover:bg-green-50 rounded-lg">Proceso 2024</a>
                    <a href="#" class="block px-3 py-2 text-gray-600 hover:bg-green-50 rounded-lg">Requisitos</a>
                    <a href="#" class="block px-3 py-2 text-gray-600 hover:bg-green-50 rounded-lg">Cronograma</a>
                    <a href="#" class="block px-3 py-2 text-gray-600 hover:bg-green-50 rounded-lg">Guía del Postulante</a>
                </div>
            </div>

            <!-- Mobile Estudiante -->
            <div>
                <button @click="activeDropdown = activeDropdown === 'mobile-estudiante' ? null : 'mobile-estudiante'"
                        class="w-full flex justify-between items-center px-3 py-2 rounded-lg text-gray-700 hover:bg-gray-50">
                    <span class="font-medium">Estudiante</span>
                    <svg class="w-4 h-4 transition-transform"
                         :class="activeDropdown === 'mobile-estudiante' ? 'rotate-180' : ''"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <div x-show="activeDropdown === 'mobile-estudiante'"
                     x-transition
                     class="pl-4 space-y-1 mt-1">
                    <a href="#" class="block px-3 py-2 text-gray-600 hover:bg-orange-50 rounded-lg">Matrícula</a>
                    <a href="#" class="block px-3 py-2 text-gray-600 hover:bg-orange-50 rounded-lg">Horarios</a>
                    <a href="#" class="block px-3 py-2 text-gray-600 hover:bg-orange-50 rounded-lg">Pagos</a>
                    <a href="#" class="block px-3 py-2 text-gray-600 hover:bg-orange-50 rounded-lg">Trámites</a>
                    <a href="#" class="block px-3 py-2 text-gray-600 hover:bg-orange-50 rounded-lg">Reglamentos</a>
                </div>
            </div>

            <!-- Mobile Unidad de Idiomas -->
            <a href="#" class="block px-3 py-2 rounded-lg text-gray-700 hover:bg-gray-50 font-medium">
                Unidad de Idiomas
            </a>

            <!-- Mobile Transparencia -->
            <a href="#" class="block px-3 py-2 rounded-lg text-gray-700 hover:bg-gray-50 font-medium">
                Transparencia
            </a>

            <!-- Mobile Campus Virtual & Biblioteca -->
            <div class="border-t mt-2 pt-2">
                <a href="#" class="block px-3 py-2 rounded-lg text-gray-700 hover:bg-gray-50">
                    Campus Virtual
                </a>
                <a href="#" class="block px-3 py-2 rounded-lg text-gray-700 hover:bg-gray-50">
                    Biblioteca
                </a>
            </div>
        </div>
    </div>
</header>