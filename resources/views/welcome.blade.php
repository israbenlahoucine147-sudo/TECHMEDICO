<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechMedico | L'excellence médicale au Maroc</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        :root {
            --akdital-blue: #1a3a5a;
            --akdital-gold: #c5a059;
            --soft-white: #f8f9fa;
        }

        body { font-family: 'Montserrat', sans-serif; color: #333; overflow-x: hidden; line-height: 1.6; }
        h1, h2, .playfair { font-family: 'Playfair Display', serif; }

        .navbar { 
            background: rgba(255, 255, 255, 0.95); 
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(197, 160, 89, 0.3); 
            padding: 1rem 0;
        }
        .navbar-brand { font-weight: 700; color: var(--akdital-blue) !important; letter-spacing: 2px; }

        .hero-section {
            height: 80vh;
            background: linear-gradient(to right, rgba(26, 58, 90, 0.8), rgba(26, 58, 90, 0.2)), 
                        url('https://images.pexels.com/photos/305565/pexels-photo-305565.jpeg?auto=compress&cs=tinysrgb&w=1920');
            background-size: cover; background-position: center;
            display: flex; align-items: center; color: white;
        }

        .hero-title { font-size: 3.5rem; font-weight: 700; line-height: 1.1; margin-bottom: 1.5rem; }

        .search-box {
            background: white; padding: 20px; border-radius: 0px 50px 50px 0px;
            box-shadow: 0 15px 50px rgba(0,0,0,0.1); border-left: 5px solid var(--akdital-gold);
            margin-top: -50px; position: relative; z-index: 100;
        }

        .pole-card {
            padding: 40px 20px; text-align: center; background: white;
            border: 1px solid #eee; transition: 0.4s; height: 100%;
            cursor: pointer; text-decoration: none; color: inherit; display: block;
        }
        .pole-card:hover { border-color: var(--akdital-gold); transform: translateY(-10px); box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .pole-icon { font-size: 2.8rem; color: var(--akdital-gold); margin-bottom: 20px; display: block; }

        .stats-section { background: var(--akdital-blue); color: white; padding: 80px 0; }
        .stat-number { font-size: 3rem; font-weight: 700; color: var(--akdital-gold); }

        .btn-gold { 
            background: var(--akdital-gold); color: white !important; border: none; 
            padding: 15px 40px; font-weight: 600; transition: 0.4s; border-radius: 0;
            text-decoration: none; display: inline-block;
        }
        .btn-gold:hover { background: #b08d48; color: white; transform: translateY(-2px); }

        .chat-btn {
            position: fixed; bottom: 30px; right: 30px;
            width: 65px; height: 65px; background: var(--akdital-blue);
            color: white; border-radius: 50%; display: flex;
            align-items: center; justify-content: center; font-size: 1.8rem;
            box-shadow: 0 10px 20px rgba(0,0,0,0.2); z-index: 2000;
            border: 2px solid var(--akdital-gold); animation: pulse 2s infinite;
            text-decoration: none; border: none; cursor: pointer;
        }
        @keyframes pulse { 0% { transform: scale(1); } 70% { transform: scale(1.05); } 100% { transform: scale(1); } }

        .section-padding { padding: 100px 0; }
        .text-gold { color: var(--akdital-gold); }

        /* --- STYLES DU CHATBOT --- */
        #ai-chat-window {
            position: fixed; bottom: 110px; right: 30px;
            width: 350px; height: 500px; background: white;
            border-radius: 15px; box-shadow: 0 15px 40px rgba(0,0,0,0.2);
            display: flex; flex-direction: column; z-index: 3000;
            transition: all 0.3s ease-in-out; border: 1px solid var(--akdital-gold);
        }
        .chat-window-hidden { opacity: 0; transform: translateY(20px); pointer-events: none; }
        .chat-header { background: var(--akdital-blue); color: white; padding: 15px; border-radius: 15px 15px 0 0; display: flex; justify-content: space-between; align-items: center; }
        .status-dot { width: 10px; height: 10px; background: #2ecc71; border-radius: 50%; margin-right: 10px; box-shadow: 0 0 5px #2ecc71; }
        .chat-body { flex: 1; padding: 15px; overflow-y: auto; background: #f8f9fa; display: flex; flex-direction: column; }
        .chat-footer { padding: 15px; background: white; border-bottom-left-radius: 15px; border-bottom-right-radius: 15px; border-top: 1px solid #eee; }
        .message { margin-bottom: 15px; padding: 10px 15px; border-radius: 15px; max-width: 85%; font-size: 0.85rem; position: relative; }
        .ai-message { background: #e9ecef; color: var(--akdital-blue); align-self: flex-start; border-bottom-left-radius: 2px; }
        .user-message { background: var(--akdital-gold); color: white; align-self: flex-end; border-bottom-right-radius: 2px; }
        .typing-indicator { font-style: italic; font-size: 0.75rem; color: #888; margin-bottom: 10px; }
        .btn-gold-chat { background: var(--akdital-gold); color: white; border: none; }
    </style>
</head>
<body>

    <button class="chat-btn" onclick="toggleChat()">
        <i class="bi bi-chat-dots-fill"></i>
    </button>

    <div id="ai-chat-window" class="chat-window-hidden">
        <div class="chat-header">
            <div class="d-flex align-items-center">
                <div class="status-dot"></div>
                <h6 class="mb-0">Assistant TechMedico</h6>
            </div>
            <button onclick="toggleChat()" class="btn-close btn-close-white"></button>
        </div>
        <div id="chat-messages" class="chat-body">
            <div class="message ai-message">
                Bonjour ! Je suis l'intelligence artificielle de TechMedico. Comment puis-je vous aider ?
            </div>
        </div>
        <div class="chat-footer">
            <div class="input-group">
                <input type="text" id="chat-input" class="form-control shadow-none" placeholder="Votre message...">
                <button class="btn btn-gold-chat" onclick="sendAiMessage()">
                    <i class="bi bi-send-fill"></i>
                </button>
            </div>
        </div>
    </div>

    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand" href="#">TECH<span class="text-gold">MEDICO</span></a>
            <div class="ms-auto d-flex align-items-center">
                <a href="{{ route('login') }}" class="btn btn-outline-dark me-3 fw-bold px-4 rounded-0">ESPACE MÉDECIN</a>
                <a href="{{ route('login') }}" class="btn btn-gold fw-bold px-4">ESPACE PATIENT</a>
            </div>
        </div>
    </nav>

    <header class="hero-section">
        <div class="container">
            <div class="col-lg-8" data-aos="fade-right" data-aos-duration="1200">
                <h6 class="text-uppercase fw-bold mb-3" style="color: var(--akdital-gold); letter-spacing: 3px;">Innovation & Excellence</h6>
                <h1 class="hero-title playfair">Le plus grand réseau de<br>santé digitale au Maroc.</h1>
                <p class="fs-5 opacity-75 mb-5 w-75">Prenez rendez-vous en ligne, consultez vos rapports et accédez aux plateaux techniques les plus performants du Royaume.</p>
                <a href="{{ route('login') }}" class="btn btn-gold btn-lg px-5">TROUVER UN SPÉCIALISTE</a>
            </div>
        </div>
    </header>

    <div class="container" id="search" data-aos="zoom-in-up">
        <div class="search-box">
          <form action="{{ route('search.results') }}" method="GET" class="row g-0 align-items-center">
            <div class="col-md-4 px-3 border-end">
                <label class="small fw-bold text-muted">VOTRE VILLE</label>
                <input type="text" name="city" class="form-control border-0 p-0 shadow-none" placeholder="Où cherchez-vous ?">
            </div>
            <div class="col-md-5 px-3">
                <label class="small fw-bold text-muted">MÉDECIN OU ÉQUIPEMENT</label>
                <input type="text" name="query" class="form-control border-0 p-0 shadow-none" placeholder="Ex: Dr. Alami, Cardiologue...">
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-gold w-100 h-100 py-4" style="border-radius: 0px 40px 40px 0px;">LANCER LA RECHERCHE</button>
            </div>
        </form>
        </div>
    </div>

    <section class="section-padding container">
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="display-5 fw-bold text-dark text-uppercase">Nos Domaines d'Expertise</h2>
            <div style="width: 60px; height: 3px; background: var(--akdital-gold); margin: 15px auto;"></div>
        </div>
        
        <div class="row g-4 text-center">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <a href="{{ route('login') }}" class="pole-card">
                    <i class="bi bi-heart-pulse pole-icon"></i>
                    <h5 class="fw-bold">Cardiologie</h5>
                    <p class="small text-muted">Cardiologie interventionnelle et chirurgie cardiaque de pointe.</p>
                </a>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <a href="{{ route('login') }}" class="pole-card">
                    <i class="bi bi-camera pole-icon"></i>
                    <h5 class="fw-bold">Radiologie & Imagerie</h5>
                    <p class="small text-muted">IRM 3T, Scanner multi-barrettes et monitoring IoT en temps réel.</p>
                </a>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                <a href="{{ route('login') }}" class="pole-card">
                    <i class="bi bi-shield-plus pole-icon"></i>
                    <h5 class="fw-bold">Oncologie</h5>
                    <p class="small text-muted">Centres spécialisés pour le traitement complet du cancer.</p>
                </a>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="400">
                <a href="{{ route('login') }}" class="pole-card">
                    <i class="bi bi-activity pole-icon"></i>
                    <h5 class="fw-bold">Urgences 24/7</h5>
                    <p class="small text-muted">Prise en charge immédiate avec des unités de soins intensifs.</p>
                </a>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="500">
                <a href="{{ route('login') }}" class="pole-card">
                    <i class="bi bi-person-wheelchair pole-icon"></i>
                    <h5 class="fw-bold">Orthopédie</h5>
                    <p class="small text-muted">Chirurgie prothétique et traumatologie du sport de haut niveau.</p>
                </a>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="600">
                <a href="{{ route('login') }}" class="pole-card">
                    <i class="bi bi-motherboard pole-icon"></i>
                    <h5 class="fw-bold">Télémédecine</h5>
                    <p class="small text-muted">Consultations à distance et suivi numérique personnalisé.</p>
                </a>
            </div>
        </div>
    </section>

    <section class="bg-light section-padding">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6" data-aos="fade-right">
                    <h2 class="display-4 fw-bold mb-4 playfair">Redéfinir le parcours de soins.</h2>
                    <p class="lead fw-bold text-gold">Une approche centrée sur l'humain et la donnée.</p>
                    <p>TechMedico n'est pas simplement une plateforme numérique ; c'est un engagement institutionnel pour moderniser le secteur de la santé au Maroc. Nous croyons que l'accès aux soins de haute qualité ne doit souffrir d'aucun retard. C'est pourquoi nous avons développé des outils de synchronisation en temps réel entre les patients et les infrastructures hospitalières les plus avancées.</p>
                    
                    <p>En intégrant des technologies comme l'Internet des Objets (IoT), nous sommes capables de vous informer instantanément de l'état opérationnel d'un scanner ou d'une IRM. Cette transparence totale permet d'optimiser le temps de prise en charge et de garantir une expérience patient fluide, sans mauvaises surprises.</p>
                    
                    <div class="mt-5 d-flex align-items-center">
                        <div class="me-4 px-4 py-3 bg-white shadow-sm border-start border-4 border-warning">
                            <span class="h2 fw-bold d-block mb-0 text-gold">100%</span>
                            <span class="small text-muted text-uppercase fw-bold">Sécurisé</span>
                        </div>
                        <div class="px-4 py-3 bg-white shadow-sm border-start border-4 border-warning">
                            <span class="h2 fw-bold d-block mb-0 text-gold">24/7</span>
                            <span class="small text-muted text-uppercase fw-bold">Support</span>
                        </div>
                    </div>
                    <a href="{{ route('login') }}" class="btn btn-gold mt-5">EN SAVOIR PLUS SUR NOTRE VISION</a>
                </div>
                <div class="col-lg-6" data-aos="zoom-in" data-aos-delay="200">
                    <div class="position-relative ps-lg-5 mt-5 mt-lg-0">
                        <img src="https://images.pexels.com/photos/3825586/pexels-photo-3825586.jpeg?auto=compress&cs=tinysrgb&w=800" class="img-fluid shadow-lg rounded-0" alt="Excellence Médicale">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="stats-section text-center">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-3" data-aos="fade-up">
                    <div class="stat-number">450+</div>
                    <div class="text-uppercase small fw-bold">Spécialistes</div>
                </div>
                <div class="col-md-3" data-aos="fade-up" data-aos-delay="100">
                    <div class="stat-number">25</div>
                    <div class="text-uppercase small fw-bold">Cliniques</div>
                </div>
                <div class="col-md-3" data-aos="fade-up" data-aos-delay="200">
                    <div class="stat-number">2.5k</div>
                    <div class="text-uppercase small fw-bold">Patients</div>
                </div>
                <div class="col-md-3" data-aos="fade-up" data-aos-delay="300">
                    <div class="stat-number">15</div>
                    <div class="text-uppercase small fw-bold">Villes</div>
                </div>
            </div>
        </div>
    </section>

    <footer class="py-5 bg-white border-top border-warning border-5">
        <div class="container text-center">
            <h3 class="fw-bold mb-2">TECH<span class="text-gold">MEDICO</span></h3>
            <p class="text-muted small">Innovation au service de la vie | PFE EST Nador 2026</p>
            <div class="d-flex justify-content-center gap-4 fs-3 my-4 text-dark">
                <a href="{{ route('login') }}" class="text-dark"><i class="bi bi-linkedin"></i></a>
                <a href="{{ route('login') }}" class="text-dark"><i class="bi bi-facebook"></i></a>
                <a href="{{ route('login') }}" class="text-dark"><i class="bi bi-envelope-at-fill"></i></a>
            </div>
            <p class="small opacity-50">&copy; Tous droits réservés TechMedico 2026.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 1000, once: true });

        // LOGIQUE DU CHATBOT
        function toggleChat() {
            const chatWindow = document.getElementById('ai-chat-window');
            chatWindow.classList.toggle('chat-window-hidden');
        }

        async function sendAiMessage() {
            const input = document.getElementById('chat-input');
            const container = document.getElementById('chat-messages');
            const message = input.value.trim();

            if (!message) return;

            // Message Utilisateur
            container.innerHTML += `<div class="message user-message">${message}</div>`;
            input.value = '';
            container.scrollTop = container.scrollHeight;

            // Indicateur de chargement
            const loadingId = 'loading-' + Date.now();
            container.innerHTML += `<div class="typing-indicator" id="${loadingId}">TechMedico réfléchit...</div>`;
            container.scrollTop = container.scrollHeight;

            try {
                const response = await fetch('/ai/chat', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ message: message })
                });

                const data = await response.json();
                document.getElementById(loadingId).remove();

                // Message IA
                container.innerHTML += `<div class="message ai-message">${data.reply}</div>`;
                container.scrollTop = container.scrollHeight;
            } catch (error) {
                document.getElementById(loadingId).innerHTML = "Service indisponible.";
            }
        }

        document.getElementById('chat-input').addEventListener('keypress', function (e) {
            if (e.key === 'Enter') sendAiMessage();
        });
    </script>
</body>
</html>