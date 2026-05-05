<!DOCTYPE html><html lang="en"><head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Radiant Association</title>
    <style>
        /* Color variables aligned with your logo */
        :root {
            --radiant-maroon: #5a111a; 
            --radiant-white: #ffffff; 
            --radiant-light-maroon: #8b1a29;
            --radiant-dark-bg: #1c0709; /* Even darker background for better particle contrast */
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--radiant-dark-bg); 
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
            overflow: hidden; 
            color: var(--radiant-white);
            position: relative;
        }

        /* --- Particle Background Styling --- */
        #particle-canvas {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 1; /* Keep particles behind content */
        }
        
        /* --- Main Content (Logo and Button) --- */
        .main-content-container {
            z-index: 10; 
            text-align: center;
            padding: 40px 60px; /* Increased padding */
            background: rgba(0, 0, 0, 0.4); /* Slightly transparent for visibility */
            border-radius: 15px;
            
            /* **INTERACTIVITY: Subtle glow effect** */
            box-shadow: 0 0 20px rgba(255, 255, 255, 0.05), /* Inner shadow */
                        0 0 10px rgba(0, 0, 0, 0.6); /* Outer shadow */
            border: 1px solid rgba(255, 255, 255, 0.1); /* Subtle white border */
            transition: box-shadow 0.4s ease-in-out, transform 0.4s ease-in-out;
            animation: fadeIn 1.5s ease-out forwards;
        }

        .main-content-container:hover {
            /* Hover effect: Glows with Radiant color and lifts slightly */
            box-shadow: 0 0 30px var(--radiant-light-maroon), /* Stronger maroon glow */
                        0 0 10px rgba(0, 0, 0, 0.8);
            transform: translateY(-5px);
        }

        .logo-container {
            margin-bottom: 30px;
        }

        .logo-container svg {
            width: 150px; 
            height: auto;
            fill: var(--radiant-white); 
        }
        
        /* Heading text above button - always visible */
        .header-text {
            font-size: 1.8rem;
            font-weight: 400;
            color: var(--radiant-white);
            margin-bottom: 40px;
        }

        .btn-login {
            background-color: var(--radiant-light-maroon);
            color: var(--radiant-white);
            padding: 15px 35px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1.25rem;
            font-weight: 600;
            transition: background-color 0.3s ease, transform 0.2s ease;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.5); 
            text-decoration: none; 
            display: inline-block; 
        }

        .btn-login:hover {
            background-color: var(--radiant-maroon); 
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.6);
        }

        /* Fade-in animation */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Placeholder SVG text styles (remove if using your real SVG) */
        .logo-container .logo-text-radiant,
        .logo-container .logo-text-association {
            font-weight: bold;
            font-size: 1.5rem;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            fill: var(--radiant-white);
        }
    </style></head><body>

    <canvas id="particle-canvas"></canvas>

    <div class="main-content-container">
        
        <div class="logo-container">
            <svg viewBox="0 0 500 200" xmlns="http://www.w3.org/2000/svg">
                <path d="M250 50 L150 150 L250 150 L250 50 Z M250 50 L350 150 L250 150 L250 50 Z" fill="url(#pattern-grid)" />
                <path d="M300 50 C330 50 350 70 350 100 C350 130 330 150 300 150 L250 150 L250 50 Z M275 75 L275 125 L300 125 C310 125 320 115 320 100 C320 85 310 75 300 75 Z" fill="url(#pattern-grid)" />
                <text x="250" y="185" font-family="Arial, sans-serif" font-size="20" fill="white" text-anchor="middle" letter-spacing="2">
                    <tspan x="250" dy="0" class="logo-text-radiant">RADIANT</tspan>
                    <tspan x="250" dy="25" class="logo-text-association">ASSOCIATION</tspan>
                </text>
                <defs>
                    <pattern id="pattern-grid" x="0" y="0" width="10" height="10" patternUnits="userSpaceOnUse">
                        <line x1="0" y1="10" x2="10" y2="0" stroke="white" stroke-width="1"/>
                        <line x1="0" y1="0" x2="10" y2="10" stroke="white" stroke-width="1"/>
                    </pattern>
                </defs>
            </svg>
        </div>
        
        <h1 class="header-text">Radiant Association's Digital Ledger</h1>

        <a href="{{ route('login') }}" class="btn-login">Log In to Your Account</a>
    </div>

    <script>
        // --- Interactive Particle Background Script ---
        const canvas = document.getElementById('particle-canvas');
        const ctx = canvas.getContext('2d');
        let particles = [];
        const particleCount = 70;
        const maxRadius = 1.5;

        function Particle(x, y) {
            this.x = x;
            this.y = y;
            this.radius = Math.random() * maxRadius;
            this.opacity = Math.random();
            this.velocity = {
                x: (Math.random() - 0.5) * 0.05,
                y: (Math.random() - 0.5) * 0.05
            };
        }

        Particle.prototype.draw = function() {
            ctx.beginPath();
            ctx.arc(this.x, this.y, this.radius, 0, Math.PI * 2, false);
            // Use the Radiant White with calculated opacity
            ctx.fillStyle = `rgba(255, 255, 255, ${this.opacity})`; 
            ctx.fill();
        };

        Particle.prototype.update = function() {
            // Move particle slowly
            this.x += this.velocity.x;
            this.y += this.velocity.y;

            // Simple boundary logic: loop particle if it goes off screen
            if (this.x < 0 || this.x > canvas.width || this.y < 0 || this.y > canvas.height) {
                // Reset position to a random edge
                if (Math.random() > 0.5) {
                    this.x = (this.velocity.x < 0) ? canvas.width : 0;
                    this.y = Math.random() * canvas.height;
                } else {
                    this.x = Math.random() * canvas.width;
                    this.y = (this.velocity.y < 0) ? canvas.height : 0;
                }
            }

            this.draw();
        };

        function init() {
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
            particles = [];
            for (let i = 0; i < particleCount; i++) {
                particles.push(new Particle(Math.random() * canvas.width, Math.random() * canvas.height));
            }
        }

        function animate() {
            requestAnimationFrame(animate);
            ctx.clearRect(0, 0, canvas.width, canvas.height); // Clear frame
            
            particles.forEach(particle => {
                particle.update();
            });
        }

        // Handle resizing
        window.addEventListener('resize', init);

        // Start the animation
        init();
        animate();
    </script></body></html>