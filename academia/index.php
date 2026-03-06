<?php
include 'config.php'; 

$planos_venda = $conn->query("SELECT * FROM planos ORDER BY valor ASC");

?>
<!DOCTYPE html>
<html lang="pt-br" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="theme-color" content="#09090b">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    
    <link rel="manifest" href="manifest.json">
    <link rel="apple-touch-icon" href="https://cdn-icons-png.flaticon.com/512/2964/2964514.png">

    <script src="https://cdn.tailwindcss.com"></script>
    <title>IRON FIT | Performance & Infraestrutura de Elite</title>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Archivo+Black&family=Inter:wght@300;400;700;900&display=swap');

        :root {
            --iron-orange: #f97316;
            --iron-zinc-950: #09090b;
            --iron-zinc-900: #18181b;
            --iron-zinc-800: #27272a;
            --iron-zinc-700: #3f3f46;
            --iron-white: #f4f4f5;
            --transition-standard: all 0.7s cubic-bezier(0.4, 0, 0.2, 1);
        }

        html, body { 
            font-family: 'Inter', sans-serif; 
            background-color: var(--iron-zinc-950); 
            color: var(--iron-white); 
            overflow-x: hidden;
            width: 100%;
            margin: 0;
            padding: 0;
            -webkit-font-smoothing: antialiased;
            text-rendering: optimizeLegibility;
        }

        .font-brutal { font-family: 'Archivo Black', sans-serif; }


        h1, h2, h3, h4, h5 { 
            line-height: 1.05 !important; 
            letter-spacing: -0.03em;
            text-transform: uppercase;
            font-style: italic;
        }


        body::before {
            content: "";
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background-image: url('https://grainy-gradients.vercel.app/noise.svg');
            opacity: 0.03;
            pointer-events: none;
            z-index: 9999;
        }

        .hero-bg {
            background-image: linear-gradient(to bottom, rgba(9,9,11,0.5), rgba(9,9,11,1)), url('https://images.unsplash.com/photo-1534438327276-14e5300c3a48?q=80&w=2070');
            background-attachment: fixed;
            background-size: cover;
            background-position: center;
        }

        .reveal { 
            opacity: 0; 
            transform: translateY(50px); 
            transition: var(--transition-standard); 
        }
        .reveal.active { 
            opacity: 1; 
            transform: translateY(0); 
        }


        .iron-card {
            background: linear-gradient(145deg, #18181b 0%, #09090b 100%);
            border: 1px solid rgba(255,255,255,0.05);
            transition: var(--transition-standard);
            display: flex;
            flex-direction: column;
            position: relative;
            overflow: hidden;
        }
        .iron-card:hover {
            border-color: var(--iron-orange);
            transform: translateY(-12px);
            box-shadow: 0 30px 60px -12px rgba(249, 115, 22, 0.15);
        }

        .text-outline {
            -webkit-text-stroke: 1px rgba(255,255,255,0.15);
            color: transparent;
        }

        .nav-blur {
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            background: rgba(9, 9, 11, 0.9);
        }


        .iron-table th { 
            font-family: 'Archivo Black', sans-serif; 
            letter-spacing: 0.15em; 
            font-size: 10px; 
            color: var(--iron-zinc-700);
            padding: 2rem;
            border-bottom: 2px solid rgba(249, 115, 22, 0.1);
        }
        .iron-table td { 
            font-size: 11px; 
            font-weight: 900; 
            padding: 2rem; 
            border-bottom: 1px solid rgba(39, 39, 42, 0.3); 
        }
        .price-text-fix {
            font-family: 'Archivo Black', sans-serif;
            color: var(--iron-orange);
            font-size: clamp(2rem, 4.5vw, 3.8rem); 
            line-height: 1;
            word-break: break-all;
        }


        @media (max-width: 768px) {
            h2 { font-size: clamp(2.5rem, 11vw, 5rem) !important; }
            .hero-bg { background-attachment: scroll; }
            .iron-card { padding: 2rem !important; border-radius: 2rem !important; }
            .section-padding { padding-top: 5rem; padding-bottom: 5rem; }
            .iron-table th, .iron-table td { padding: 1rem !important; font-size: 9px !important; }
        }

    </style>
</head>
<body class="antialiased">

    <nav id="navbar" class="fixed w-full z-[100] nav-blur border-b border-white/5">
        <div class="max-w-7xl mx-auto px-6 md:px-10 py-6 md:py-8 flex justify-between items-center">
            <a href="#home" id="brand-trigger" class="flex items-center gap-4 group cursor-pointer transition-transform active:scale-95">
                <div class="w-12 h-12 md:w-14 md:h-14 bg-orange-500 rounded-2xl rotate-45 flex items-center justify-center shadow-2xl shadow-orange-500/30 group-hover:rotate-90 transition-all duration-1000">
                    <div class="-rotate-45 font-brutal text-black text-sm md:text-lg">IF</div>
                </div>
                <h1 class="text-2xl md:text-3xl font-brutal tracking-tighter">IRON<span class="text-orange-500">FIT</span></h1>
            </a>
            
            <div class="hidden lg:flex gap-16">
                <a href="#vantagens" class="text-[10px] font-black uppercase tracking-[0.6em] text-zinc-500 hover:text-orange-500 transition-all">Diferenciais</a>
                <a href="#modalidades" class="text-[10px] font-black uppercase tracking-[0.6em] text-zinc-500 hover:text-orange-500 transition-all">Ecossistema</a>
                <a href="#grade" class="text-[10px] font-black uppercase tracking-[0.6em] text-zinc-500 hover:text-orange-500 transition-all">Agenda</a>
                <a href="#planos" class="text-[10px] font-black uppercase tracking-[0.6em] text-zinc-500 hover:text-orange-500 transition-all">Planos</a>
            </div>

            <div class="flex items-center gap-10">
                <a href="matricula.php" class="bg-orange-500 text-black font-brutal px-8 md:px-12 py-3 md:py-5 rounded-sm text-[10px] md:text-[11px] uppercase hover:bg-white transition-all shadow-2xl">Matrícula-se</a>
            </div>
        </div>
    </nav>

    <section id="home" class="hero-bg min-h-screen flex items-center relative overflow-hidden">
        <div class="absolute right-[-10%] top-1/2 -translate-y-1/2 opacity-[0.02] pointer-events-none select-none">
            <h2 class="text-[45vw] font-brutal leading-none">IRON</h2>
        </div>
        
        <div class="max-w-7xl mx-auto px-6 md:px-10 w-full relative z-10">
            <div class="max-w-5xl py-32">
                <div class="inline-flex items-center gap-5 px-6 py-3 rounded-sm border border-orange-500/30 bg-orange-500/5 text-orange-500 text-[11px] font-black uppercase tracking-[0.7em] mb-16">
                    <span class="relative flex h-3 w-3">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-orange-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-3 w-3 bg-orange-500"></span>
                    </span>
                    Ubiratã Elite Performance Hub
                </div>
                <h2 class="text-7xl md:text-9xl lg:text-[11rem] font-brutal leading-[0.85] tracking-tighter mb-12">
                    SEM <span class="text-orange-500">LIMITES</span> <br> 
                    APENAS <span class="text-outline">RESULTADOS.</span>
                </h2>
                <p class="text-zinc-400 text-lg md:text-3xl font-light max-w-4xl mb-24 leading-relaxed">
                    A infraestrutura de treinamento mais avançada da região. Engenharia moderna aplicada à sua evolução física definitiva.
                </p>
                <div class="flex flex-col sm:flex-row gap-8 md:gap-12">
                    <a href="#planos" class="bg-white text-black text-center font-brutal px-12 md:px-20 py-6 md:py-10 rounded-sm text-sm uppercase hover:bg-orange-500 transition-all duration-1000 tracking-[0.2em] shadow-2xl">Explorar Planos</a>
                    <a href="login.php" class="border border-white/20 text-center font-brutal px-12 md:px-20 py-6 md:py-10 rounded-sm text-sm uppercase hover:bg-white/10 transition-all tracking-[0.2em]">Área do Atleta</a>
                </div>
            </div>
        </div>
    </section>
    <section id="vantagens" class="py-32 md:py-72 relative overflow-hidden bg-zinc-900/20 section-padding">
        <div class="max-w-7xl mx-auto px-6 md:px-10">
            <div class="grid lg:grid-cols-2 gap-20 md:gap-32 items-start mb-24 md:mb-48 border-b border-white/5 pb-24">
                <div class="reveal">
                    <h3 class="text-6xl md:text-9xl font-brutal leading-[0.9] mb-12 italic">Infra <br><span class="text-orange-500">de Elite</span></h3>
                    <div class="h-3 w-48 bg-orange-500 mt-6 shadow-2xl shadow-orange-500/50"></div>
                </div>
                <div class="reveal lg:pt-24" style="transition-delay: 0.3s;">
                    <p class="text-zinc-500 text-xl md:text-3xl uppercase font-bold tracking-widest italic leading-relaxed">
                        Projetamos um ecossistema focado em performance pura. Sem distrações, apenas engenharia de ponta aplicada ao seu corpo em ambiente industrial.
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-16">
                <div class="iron-card p-5 rounded-[2.5rem] md:rounded-[4rem] reveal">
                    <div class="relative overflow-hidden rounded-[2rem] md:rounded-[3.5rem] mb-10 h-[350px] md:h-[450px]">
                        <img src="https://images.unsplash.com/photo-1593079831268-3381b0db4a77?q=80&w=1000" class="w-full h-full object-cover grayscale hover:grayscale-0 transition-all duration-1000 scale-110 hover:scale-100">
                    </div>
                    <div class="px-8 md:px-12 pb-12">
                        <h4 class="text-3xl md:text-4xl font-brutal mb-8 italic">Aço Pesado</h4>
                        <p class="text-zinc-500 text-lg leading-relaxed font-medium italic">Biomecânica avançada para isolamento muscular total e segurança absoluta em cargas extremas de treinamento industrial.</p>
                    </div>
                </div>
                <div class="iron-card p-5 rounded-[2.5rem] md:rounded-[4rem] reveal" style="transition-delay: 0.2s;">
                    <div class="relative overflow-hidden rounded-[2rem] md:rounded-[3.5rem] mb-10 h-[350px] md:h-[450px]">
                        <img src="https://images.unsplash.com/photo-1623874514711-0f321325f318?q=80&w=1000" class="w-full h-full object-cover grayscale hover:grayscale-0 transition-all duration-1000 scale-110 hover:scale-100">
                    </div>
                    <div class="px-8 md:px-12 pb-12">
                        <h4 class="text-3xl md:text-4xl font-brutal mb-8 italic">Ar Técnico</h4>
                        <p class="text-zinc-500 text-lg leading-relaxed font-medium italic">Ambiente industrial totalmente climatizado com renovação de oxigênio controlada por sensores Launchcode em tempo real.</p>
                    </div>
                </div>
                <div class="iron-card p-5 rounded-[2.5rem] md:rounded-[4rem] reveal" style="transition-delay: 0.4s;">
                    <div class="relative overflow-hidden rounded-[2rem] md:rounded-[3.5rem] mb-10 h-[350px] md:h-[450px]">
                        <img src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?q=80&w=1000" class="w-full h-full object-cover grayscale hover:grayscale-0 transition-all duration-1000 scale-110 hover:scale-100">
                    </div>
                    <div class="px-8 md:px-12 pb-12">
                        <h4 class="text-3xl md:text-4xl font-brutal mb-8 italic">Dados Reais</h4>
                        <p class="text-zinc-500 text-lg leading-relaxed font-medium italic">Consultoria técnica baseada em métricas de performance processadas pelo nosso núcleo de inteligência Launchcode.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="modalidades" class="py-32 md:py-72 bg-zinc-950 section-padding">
        <div class="max-w-7xl mx-auto px-6 md:px-10 text-center">
            <div class="mb-24 md:mb-48 reveal">
                <h3 class="text-6xl md:text-[10rem] font-brutal italic leading-none">Iron <span class="text-orange-500">Ecosystem</span></h3>
                <p class="text-zinc-800 text-sm font-black uppercase tracking-[1em] md:tracking-[2.5em] mt-16 italic">Versatilidade • Performance • Técnica</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 md:gap-10 h-auto md:h-[900px]">
                <?php 
                $mods = [
                    ['Musculação', 'Strength Hub', 'https://images.unsplash.com/photo-1534438327276-14e5300c3a48?q=80&w=1000', 'text-orange-500'],
                    ['CrossFit', 'High Power', 'https://images.unsplash.com/photo-1517836357463-d25dfeac3438?q=80&w=1000', 'text-white'],
                    ['Lutas', 'Combat Arts', 'https://images.unsplash.com/photo-1552072092-7f9b8d63efcb?q=80&w=1000', 'text-orange-500'],
                    ['Funcional', 'Pure Motion', 'https://images.unsplash.com/photo-1546483875-ad9014c88eba?q=80&w=1000', 'text-white']
                ];
                foreach($mods as $i => $m): ?>
                <div class="relative overflow-hidden rounded-[2.5rem] group reveal h-[500px] md:h-full border border-white/5 shadow-2xl flex flex-col justify-end" style="transition-delay: <?php echo $i * 0.15; ?>s;">
                    <img src="<?php echo $m[2]; ?>" class="ecosystem-img absolute inset-0 w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black via-black/20 to-transparent opacity-90 z-10"></div>
                    <div class="relative z-20 p-10 text-left">
                        <h5 class="font-brutal text-4xl md:text-5xl italic leading-none break-words">
                            <?php echo $m[0]; ?> <br>
                            <span class="<?php echo $m[3]; ?> text-xs md:text-sm tracking-[0.5em] block mt-4"><?php echo $m[1]; ?></span>
                        </h5>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section id="grade" class="py-32 md:py-72 bg-zinc-900 relative section-padding">
        <div class="max-w-7xl mx-auto px-6 md:px-10">
            <h3 class="text-6xl md:text-7xl font-brutal uppercase text-center mb-24 md:mb-48 reveal italic italic">Agenda <span class="text-orange-500">Tática</span></h3>
            <div class="overflow-x-auto rounded-[2.5rem] md:rounded-[4rem] border border-white/10 shadow-2xl reveal iron-card">
                <table class="w-full text-left border-collapse iron-table">
                    <thead><tr class="bg-white/5 italic italic"><th>Sessão</th><th>Segunda</th><th>Terça</th><th>Quarta</th><th>Quinta</th><th>Sexta</th></tr></thead>
                    <tbody class="text-zinc-400 italic italic">
                        <tr class="hover:bg-white/5 transition-all"><td class="text-white font-brutal italic">07:00</td><td>Cross Fit</td><td>—</td><td>Cross Fit</td><td>—</td><td>Cross Fit</td></tr>
                        <tr class="hover:bg-white/5 transition-all"><td class="text-white font-brutal italic">18:00</td><td>Funcional</td><td>Muay Thai</td><td>Funcional</td><td>Muay Thai</td><td>Funcional</td></tr>
                        <tr class="hover:bg-white/5 transition-all"><td class="text-white font-brutal italic">19:30</td><td class="text-orange-500/50 italic">Jiu-Jitsu</td><td>Cross Fit</td><td class="text-orange-500/50 italic">Jiu-Jitsu</td><td>Cross Fit</td><td class="text-orange-500/50 italic">Sexta Iron</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <section id="planos" class="py-32 md:py-72 bg-zinc-950 section-padding">
        <div class="max-w-7xl mx-auto px-6 md:px-10 text-center mb-24 md:mb-48 reveal">
            <h3 class="text-6xl md:text-[11rem] font-brutal italic leading-none">Select <br><span class="text-orange-500">Tier</span></h3>
        </div>
        
        <div class="max-w-7xl mx-auto px-6 md:px-10 grid grid-cols-1 md:grid-cols-3 gap-12 md:gap-20">
            <?php if($planos_venda->num_rows > 0): while($plano = $planos_venda->fetch_assoc()): 
                $n_clean = strtoupper($plano['nome']);
            ?>
            <div class="relative group reveal h-full">
                <div class="absolute -inset-[4px] bg-gradient-to-b from-orange-500 via-orange-500/10 to-transparent rounded-[2.5rem] md:rounded-[4rem] opacity-0 group-hover:opacity-100 transition duration-1000 blur-md"></div>
                <div class="relative iron-card p-10 md:p-14 rounded-[2.5rem] md:rounded-[4rem] flex flex-col h-full min-h-[950px] md:min-h-[1100px] items-center text-center">
                    
                    <div class="min-h-[100px] md:min-h-[120px] flex items-center justify-center w-full mb-8">
                        <h4 class="text-4xl md:text-5xl font-brutal italic leading-tight break-words w-full italic italic"><?php echo $plano['nome']; ?></h4>
                    </div>

                    <div class="price-zone border-y border-white/5 w-full mb-12">
                        <span class="price-text-fix italic italic">R$ <?php echo number_format($plano['valor'] / ($plano['parcelas'] > 0 ? $plano['parcelas'] : 1), 2, ',', '.'); ?></span>
                        <span class="text-zinc-700 text-[10px] font-black uppercase tracking-[0.4em] mt-6 italic block">/mês parcelado</span>
                    </div>
                    
                    <ul class="space-y-6 mb-20 flex-grow italic text-left w-full border-b border-white/5 pb-16">
                        <?php if(stripos($n_clean, 'MENSAL') !== false): ?>
                            <li class="flex items-start gap-4 text-[11px] uppercase text-zinc-400 font-bold italic italic"><span class="text-orange-500">✓</span> Acesso livre à musculação</li>
                            <li class="flex items-start gap-4 text-[11px] uppercase text-zinc-400 font-bold italic italic"><span class="text-orange-500">✓</span> Acesso aeróbicos e ergometria</li>
                            <li class="flex items-start gap-4 text-[11px] uppercase text-zinc-400 font-bold italic italic"><span class="text-orange-500">✓</span> Avaliação física profissional</li>
                            <li class="flex items-start gap-4 text-[11px] uppercase text-zinc-400 font-bold italic italic"><span class="text-orange-500">✓</span> Treinos mensais personalizados</li>
                            <li class="flex items-start gap-4 text-[11px] uppercase text-zinc-400 font-bold italic italic"><span class="text-orange-500">✓</span> Sem contrato de fidelidade</li>
                        <?php elseif(stripos($n_clean, 'FAMÍLIA') !== false || stripos($n_clean, 'FAMILIA') !== false): ?>
                            <li class="flex items-start gap-4 text-[11px] uppercase text-zinc-400 font-bold italic italic"><span class="text-orange-500">✓</span> Acesso para até 4 familiares</li>
                            <li class="flex items-start gap-4 text-[11px] uppercase text-zinc-400 font-bold italic italic"><span class="text-orange-500">✓</span> Musculação full para o grupo</li>
                            <li class="flex items-start gap-4 text-[11px] uppercase text-zinc-400 font-bold italic italic"><span class="text-orange-500">✓</span> Avaliação individual de biotipo</li>
                            <li class="flex items-start gap-4 text-[11px] uppercase text-zinc-400 font-bold italic italic"><span class="text-orange-500">✓</span> Ambiente seguro e exclusivo</li>
                            <li class="flex items-start gap-4 text-[11px] uppercase text-zinc-400 font-bold italic italic"><span class="text-orange-500">✓</span> Ajustes técnicos trimestrais</li>
                        <?php else: // PLANO ANUAL PROTOCOL ?>
                            <li class="flex items-start gap-4 text-[11px] uppercase text-white font-black animate-pulse italic italic"><span class="text-orange-500">★</span> Economia anual garantida</li>
                            <li class="flex items-start gap-4 text-[11px] uppercase text-zinc-400 font-bold italic italic"><span class="text-orange-500">✓</span> Acesso ilimitado total 24/7</li>
                            <li class="flex items-start gap-4 text-[11px] uppercase text-zinc-400 font-bold italic italic"><span class="text-orange-500">✓</span> Reavaliações periódicas inclusas</li>
                            <li class="flex items-start gap-4 text-[11px] uppercase text-zinc-400 font-bold italic italic"><span class="text-orange-500">✓</span> Prioridade na montagem técnica</li>
                            <li class="flex items-start gap-4 text-[11px] uppercase text-zinc-400 font-bold italic italic"><span class="text-orange-500">✓</span> Fidelidade com bônus de treino</li>
                        <?php endif; ?>
                    </ul>

                    <a href="matricula.php" class="w-full bg-white text-black py-8 md:py-10 rounded-sm font-brutal uppercase text-xs tracking-[0.6em] hover:bg-orange-500 transition-all duration-1000 text-center italic italic shadow-2xl mt-auto">Start Training</a>
                </div>
            </div>
            <?php endwhile; endif; ?>
        </div>
    </section>

    <section id="localizacao" class="py-32 md:py-72 bg-zinc-900 relative overflow-hidden section-padding">
        <div class="max-w-7xl mx-auto px-6 md:px-10 grid lg:grid-cols-2 gap-20 md:gap-40 items-center">
            <div class="reveal">
                <h3 class="text-6xl md:text-8xl font-brutal italic leading-none mb-20 italic">HQ <br><span class="text-orange-500">Location</span></h3>
                <div class="flex gap-10 md:gap-12 items-center group mb-20">
                    <div class="w-24 h-24 md:w-32 md:h-32 bg-zinc-950 rounded-[1.5rem] md:rounded-[2rem] flex items-center justify-center border border-white/10 group-hover:border-orange-500 transition-all duration-1000 shadow-2xl relative">
                        <span class="text-orange-500 text-4xl md:text-6xl font-brutal italic">01</span>
                    </div>
                    <div>
                        <h5 class="font-brutal text-2xl md:text-4xl italic mb-4">Ubiratã HQ</h5>
                        <p class="text-zinc-500 text-xs md:text-lg tracking-[0.4em] font-black uppercase italic italic">AV. BRASIL - HUB CENTRAL</p>
                    </div>
                </div>
                <a href="#" target="_blank" class="inline-block mt-12 text-orange-500 font-brutal text-xs uppercase tracking-[0.8em] border-b-4 border-orange-500 pb-5 hover:text-white transition-all italic italic">Launch Directions</a>
            </div>
            <div class="relative h-[450px] md:h-[800px] rounded-[3rem] md:rounded-[5rem] overflow-hidden reveal shadow-2xl border border-white/5 group">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3644.2057313070624!2d-52.99122892372545!3d-24.548153094895026!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x94f1573030d99611%3A0x6b9e735d4f3e6962!2sUbirat%C3%A3%2C%20PR!5e0!3m2!1spt-BR!2sbr!4v1700000000000!5m2!1spt-BR!2sbr0" class="w-full h-full grayscale invert opacity-30 group-hover:opacity-60 transition-all duration-1000" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                <div class="absolute inset-0 pointer-events-none border-[25px] md:border-[45px] border-zinc-900 rounded-[3rem] md:rounded-[5rem]"></div>
            </div>
        </div>
    </section>

    <footer class="py-32 md:py-52 border-t border-white/5 bg-zinc-950 text-center">
        <div class="max-w-7xl mx-auto px-10">
            <div class="mb-24 md:mb-32">
                <a href="#navbar" class="inline-block transition-transform hover:scale-105 active:scale-95 duration-700">
                    <h2 class="text-6xl md:text-[11rem] font-brutal tracking-tighter italic leading-none">IRON<span class="text-orange-500">FIT</span></h2>
                </a>
            </div>
            <div class="mb-24 md:mb-32">
                <a href="login_master.php" class="text-[8px] md:text-[10px] font-black uppercase tracking-[2.5em] text-zinc-900 hover:text-orange-500/40 transition-all duration-1000 cursor-default hover:cursor-pointer select-none italic">MSTR-CONTROL-PROTO-ENGINE-LCH-V42</a>
            </div>
            <p class="text-[10px] md:text-[12px] font-black uppercase tracking-[1.5em] text-zinc-800 mb-32 md:mb-48 italic italic italic">Elite Performance Infrastructure • Ubiratã PR</p>
            <div class="flex flex-col md:flex-row justify-center items-center gap-16 md:gap-24 opacity-30 group italic">
                 <div class="font-brutal text-[10px] md:text-sm italic tracking-[0.6em] group-hover:text-white transition-all italic">LAUNCHCODE AGENCY</div>
                 <div class="w-32 h-[1px] bg-zinc-800 hidden md:block"></div>
                 <div class="font-brutal text-[10px] md:text-sm italic tracking-[0.6em] group-hover:text-white transition-all uppercase italic">DV: LAYON BEGUI V42</div>
            </div>
        </div>
    </footer>

    <script>
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('active');
                }
            });
        }, { 
            threshold: 0.1,
            rootMargin: "0px 0px -50px 0px"
        });

        document.querySelectorAll('.reveal').forEach((el) => observer.observe(el));

        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const targetID = this.getAttribute('href');
                const targetElement = document.querySelector(targetID);
                
                if(targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop,
                        behavior: 'smooth'
                    });
                } else {
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                }
            });
        });
    </script>
</body>
</html>