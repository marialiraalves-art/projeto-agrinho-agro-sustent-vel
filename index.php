
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agro Forte | Futuro Sustentável</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap');
        
        :root {
            --green: #166534;
        }
        
        body {
            font-family: 'Inter', sans-serif;
        }
        
        .logo-font {
            font-family: 'Playfair Display', sans-serif;
        }

        .hero-bg {
            background-image: linear-gradient(rgba(0,0,0,0.45), rgba(0,0,0,0.45)), url('https://images.unsplash.com/photo-1625246333195-78d9c38ad449?q=80&w=2070');
            background-size: cover;
            background-position: center;
        }

        .nav-link {
            transition: all 0.3s ease;
        }
        
        .nav-link:hover {
            color: #4ade80;
            transform: translateY(-2px);
        }

        .card-hover {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .card-hover:hover {
            transform: translateY(-12px);
            box-shadow: 0 25px 50px -12px rgb(0 0 0 / 0.25);
        }

        .section-title {
            position: relative;
        }
        
        .section-title:after {
            content: '';
            position: absolute;
            width: 80px;
            height: 4px;
            background: #4ade80;
            bottom: -8px;
            left: 50%;
            transform: translateX(-50%);
            border-radius: 9999px;
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-800">
    <!-- NAVBAR -->
    <nav class="bg-white shadow-lg fixed w-full z-50">
        <div class="max-w-7xl mx-auto px-6 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center gap-3">
                    <i class="fa-solid fa-seedling text-4xl text-green-700"></i>
                    <div>
                        <span class="logo-font text-3xl font-bold text-green-800">Agro Forte</span>
                        <p class="text-xs text-green-600 -mt-1">Futuro Sustentável</p>
                    </div>
                </div>

                <div class="hidden md:flex items-center gap-8 text-lg">
                    <a href="#home" class="nav-link text-green-800 font-medium">Início</a>
                    <a href="#sobre" class="nav-link text-green-800 font-medium">Sobre</a>
                    <a href="#praticas" class="nav-link text-green-800 font-medium">Práticas</a>
                    <a href="#galeria" class="nav-link text-green-800 font-medium">Galeria</a>
                    <a href="#impacto" class="nav-link text-green-800 font-medium">Impacto</a>
                    <a href="#contato" class="nav-link text-green-800 font-medium">Contato</a>
                </div>

                <button onclick="toggleMenu()" class="md:hidden text-3xl text-green-800">
                    <i class="fa-solid fa-bars"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobileMenu" class="hidden md:hidden bg-white border-t">
            <div class="flex flex-col px-6 py-6 gap-6 text-xl">
                <a href="#home" onclick="toggleMenu()" class="nav-link">Início</a>
                <a href="#sobre" onclick="toggleMenu()" class="nav-link">Sobre</a>
                <a href="#praticas" onclick="toggleMenu()" class="nav-link">Práticas</a>
                <a href="#galeria" onclick="toggleMenu()" class="nav-link">Galeria</a>
                <a href="#impacto" onclick="toggleMenu()" class="nav-link">Impacto</a>
                <a href="#contato" onclick="toggleMenu()" class="nav-link">Contato</a>
            </div>
        </div>
    </nav>

    <!-- HERO -->
    <section id="home" class="hero-bg h-screen flex items-center text-white pt-16">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <div class="max-w-3xl mx-auto">
                <h1 class="text-6xl md:text-7xl font-bold leading-tight mb-6">
                    Produção Forte.<br>
                    <span class="text-green-400">Futuro Sustentável.</span>
                </h1>
                <p class="text-xl md:text-2xl mb-10 text-gray-200">
                    Equilíbrio perfeito entre alta produtividade e preservação do meio ambiente
                </p>
                <div class="flex flex-col sm:flex-row gap-6 justify-center">
                    <a href="#contato" class="bg-green-700 hover:bg-green-600 px-10 py-4 rounded-2xl font-semibold text-lg inline-flex items-center justify-center gap-3 transition">
                        <i class="fa-solid fa-handshake"></i>
                        Seja nosso parceiro
                    </a>
                    <a href="#galeria" class="border-2 border-white hover:bg-white hover:text-green-800 px-10 py-4 rounded-2xl font-semibold text-lg inline-flex items-center justify-center gap-3 transition">
                        Conheça nossa fazenda
                    </a>
                </div>
            </div>
        </div>
        
        <div class="absolute bottom-10 left-1/2 transform -translate-x-1/2 animate-bounce">
            <i class="fa-solid fa-chevron-down text-4xl"></i>
        </div>
    </section>

    <!-- SOBRE -->
    <section id="sobre" class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid md:grid-cols-2 gap-16 items-center">
                <div>
                    <h2 class="section-title text-5xl font-bold text-green-800 mb-8">Quem Somos</h2>
                    <p class="text-xl leading-relaxed text-gray-700 mb-8">
                        A <strong>Agro Forte</strong> nasceu com o propósito de provar que é possível produzir alimentos de alta qualidade em grande escala sem degradar o planeta.
                    </p>
                    <div class="space-y-6">
                        <div class="flex gap-5">
                            <div class="w-12 h-12 bg-green-100 rounded-2xl flex items-center justify-center text-3xl">🌱</div>
                            <div>
                                <h3 class="font-semibold text-xl">Missão</h3>
                                <p class="text-gray-600">Produzir com responsabilidade, respeitando o solo, a água e a biodiversidade.</p>
                            </div>
                        </div>
                        <div class="flex gap-5">
                            <div class="w-12 h-12 bg-green-100 rounded-2xl flex items-center justify-center text-3xl">🌍</div>
                            <div>
                                <h3 class="font-semibold text-xl">Visão</h3>
                                <p class="text-gray-600">Ser referência mundial em agricultura regenerativa e sustentável.</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1592982537447-6f2a6a0c7c18?q=80&w=2070" 
                         class="rounded-3xl shadow-2xl" alt="Fazenda Agro Forte">
                    <div class="absolute -bottom-6 -left-6 bg-white p-8 rounded-3xl shadow-xl max-w-[280px]">
                        <p class="text-5xl font-bold text-green-700">12</p>
                        <p class="text-xl">Anos de experiência sustentável</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- PRÁTICAS -->
    <section id="praticas" class="py-24 bg-green-50">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="section-title text-5xl font-bold text-green-800 mx-auto">Nossas Práticas Sustentáveis</h2>
            </div>
            
            <div class="grid md:grid-cols-3 gap-10">
                <div class="bg-white rounded-3xl p-10 card-hover">
                    <div class="text-6xl mb-6">🌾</div>
                    <h3 class="text-2xl font-semibold mb-4">Agricultura Regenerativa</h3>
                    <p class="text-gray-600">Rotação de culturas, plantio direto e cobertura vegetal para restaurar o solo.</p>
                </div>
                <div class="bg-white rounded-3xl p-10 card-hover">
                    <div class="text-6xl mb-6">💧</div>
                    <h3 class="text-2xl font-semibold mb-4">Irrigação Inteligente</h3>
                    <p class="text-gray-600">Sensores de umidade e irrigação por gotejamento para economia de até 60% de água.</p>
                </div>
                <div class="bg-white rounded-3xl p-10 card-hover">
                    <div class="text-6xl mb-6">🐝</div>
                    <h3 class="text-2xl font-semibold mb-4">Biodiversidade</h3>
                    <p class="text-gray-600">Preservação de áreas nativas e plantio de flores para polinizadores.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- GALERIA -->
    <section id="galeria" class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="section-title text-5xl font-bold text-green-800 mx-auto">Nossa Fazenda em Fotos</h2>
                <p class="text-xl text-gray-600 mt-4">Equilíbrio entre produção e natureza</p>
            </div>
            
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6" id="galleryGrid">
                <!-- Imagens serão adicionadas via JS -->
            </div>
        </div>
    </section>

    <!-- IMPACTO -->
    <section id="impacto" class="py-24 bg-green-800 text-white">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid md:grid-cols-2 gap-20">
                <div>
                    <h2 class="text-5xl font-bold mb-10">Resultados que Importam</h2>
                    <div class="space-y-12">
                        <div class="flex gap-8">
                            <div class="text-6xl font-bold text-green-400">+45%</div>
                            <div>
                                <p class="text-2xl font-medium">Aumento na produtividade</p>
                                <p class="text-green-200">Comparado ao modelo convencional</p>
                            </div>
                        </div>
                        <div class="flex gap-8">
                            <div class="text-6xl font-bold text-green-400">-68%</div>
                            <div>
                                <p class="text-2xl font-medium">Redução no uso de agrotóxicos</p>
                                <p class="text-green-200">Uso de bioinsumos e controle biológico</p>
                            </div>
                        </div>
                        <div class="flex gap-8">
                            <div class="text-6xl font-bold text-green-400">+2.800</div>
                            <div>
                                <p class="text-2xl font-medium">Árvores preservadas</p>
                                <p class="text-green-200">Em nossas áreas de reserva</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white/10 backdrop-blur-lg rounded-3xl p-12">
                    <h3 class="text-3xl font-semibold mb-8">Certificações</h3>
                    <div class="flex flex-wrap gap-8">
                        <div class="text-center">
                            <div class="text-5xl mb-2">🌱</div>
                            <p class="font-medium">Orgânico Brasil</p>
                        </div>
                        <div class="text-center">
                            <div class="text-5xl mb-2">🌍</div>
                            <p class="font-medium">Carbono Neutro</p>
                        </div>
                        <div class="text-center">
                            <div class="text-5xl mb-2">🐄</div>
                            <p class="font-medium">Bem-Estar Animal</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CONTATO -->
    <section id="contato" class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid md:grid-cols-2 gap-16">
                <div>
                    <h2 class="text-5xl font-bold text-green-800 mb-10">Vamos Cultivar o Futuro Juntos?</h2>
                    <form id="contactForm" class="space-y-8">
                        <div>
                            <input type="text" placeholder="Seu nome" class="w-full px-6 py-5 rounded-2xl border border-gray-200 focus:outline-none focus:border-green-500">
                        </div>
                        <div>
                            <input type="email" placeholder="Seu email" class="w-full px-6 py-5 rounded-2xl border border-gray-200 focus:outline-none focus:border-green-500">
                        </div>
                        <div>
                            <textarea placeholder="Mensagem" rows="6" class="w-full px-6 py-5 rounded-2xl border border-gray-200 focus:outline-none focus:border-green-500"></textarea>
                        </div>
                        <button type="submit" class="w-full bg-green-700 hover:bg-green-600 text-white py-6 rounded-2xl text-xl font-semibold transition">
                            Enviar Mensagem
                        </button>
                    </form>
                </div>
                
                <div class="bg-green-50 rounded-3xl p-12 flex flex-col justify-between">
                    <div>
                        <h3 class="text-3xl font-semibold mb-10">Entre em contato</h3>
                        <div class="space-y-8">
                            <div class="flex items-center gap-6">
                                <i class="fa-solid fa-phone text-3xl text-green-700"></i>
                                <div>
                                    <p class="font-medium">(11) 98765-4321</p>
                                    <p class="text-sm text-gray-500">WhatsApp e telefone</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-6">
                                <i class="fa-solid fa-envelope text-3xl text-green-700"></i>
                                <div>
                                    <p class="font-medium">contato@agrof Forte.com.br</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-6">
                                <i class="fa-solid fa-location-dot text-3xl text-green-700"></i>
                                <div>
                                    <p class="font-medium">Itapetininga, São Paulo</p>
                                    <p class="text-sm text-gray-500">350 hectares de produção sustentável</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-16 text-sm text-gray-500">
                        <p>© 2026 Agro Forte - Todos os direitos reservados</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-green-900 text-white py-12">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <p class="text-green-300">Produzindo hoje. Preservando para sempre.</p>
        </div>
    </footer>

    <script>
        // Tailwind script already included via CDN

        // Mobile Menu
        function toggleMenu() {
            const menu = document.getElementById('mobileMenu');
            menu.classList.toggle('hidden');
        }

        // Gallery Images
        const galleryImages = [
            "https://images.unsplash.com/photo-1625246333195-78d9c38ad449?q=80&w=2070",
            "https://images.unsplash.com/photo-1592982537447-6f2a6a0c7c18?q=80&w=2070",
            "https://images.unsplash.com/photo-1500595046746-5d8c8c8f8c8c?q=80&w=2070",
            "https://images.unsplash.com/photo-1585325701162-2f3f3f3f3f3f?q=80&w=2070",
            "https://images.unsplash.com/photo-1622380000000-000000000000?q=80&w=2070",
            "https://images.unsplash.com/photo-1594736797933-4f0e5b8c8c8c?q=80&w=2070",
            "https://images.unsplash.com/photo-1574943320219-0c0c5e8c8c8c?q=80&w=2070",
            "https://images.unsplash.com/photo-1605000790000-000000000000?q=80&w=2070"
        ];

        function createGallery() {
            const grid = document.getElementById('galleryGrid');
            grid.innerHTML = '';
            
            galleryImages.forEach((src, index) => {
                const div = document.createElement('div');
                div.className = 'relative group overflow-hidden rounded-3xl aspect-square cursor-pointer';
                div.innerHTML = `
                    <img src="${src}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" alt="Foto ${index+1}">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent opacity-0 group-hover:opacity-100 transition-all flex items-end p-6">
                        <p class="text-white text-sm font-medium">Agricultura sustentável</p>
                    </div>
                `;
                grid.appendChild(div);
            });
        }

        // Form submission
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Mensagem enviada com sucesso! Em breve entraremos em contato. 🌱');
            this.reset();
        });

        // Smooth scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                if (this.getAttribute('href') !== '#') {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth'
                        });
                    }
                }
            });
        });

        // Initialize
        window.onload = function() {
            createGallery();
            
            // Fake counter animation
            console.log('%cAgro Forte - Site criado com sucesso! 🌱', 'color: #166534; font-size: 16px; font-weight: bold');
        };
    </script>
</body>
</html>