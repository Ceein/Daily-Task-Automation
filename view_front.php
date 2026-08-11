<style>
    /* Make body background black to blend during load */
    body { background: #000; overflow-x: hidden; }

    /* Full screen wrapper */
    .hero-section {
        position: fixed;
        top: 0; left: 0;
        width: 100vw; height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        overflow: hidden;
        z-index: 1;
    }

    /* Moving AI/Tech Background Image */
    .hero-bg {
        position: absolute;
        top: -10%; left: -10%;
        width: 120%; height: 120%; /* Slightly larger to allow panning without black edges */
        background-image: url('https://images.unsplash.com/photo-1639322537228-f710d846310a?q=80&w=2940&auto=format&fit=crop');
        background-size: cover;
        background-position: center;
        animation: bgPanZoom 20s ease-in-out infinite alternate;
        z-index: -2;
    }

    /* Colorful overlay to make text readable without making it too dark */
    .hero-overlay {
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background: linear-gradient(135deg, rgba(88, 28, 135, 0.6) 0%, rgba(15, 17, 21, 0.4) 50%, rgba(236, 72, 153, 0.4) 100%);
        z-index: -1;
    }

    /* Panning and Zooming Animation for Background */
    @keyframes bgPanZoom {
        0% { transform: scale(1) translate(0, 0); }
        50% { transform: scale(1.1) translate(-2%, -2%); }
        100% { transform: scale(1.05) translate(2%, 2%); }
    }

    /* Centered content */
    .hero-content {
        position: relative;
        z-index: 10;
        animation: floatGlow 3s ease-in-out infinite;
    }

    /* The animated TaskFlow Text */
    .hero-title {
        font-size: 100px;
        font-weight: 800;
        color: #ffffff;
        text-decoration: none;
        letter-spacing: -4px;
        line-height: 1;
        margin-bottom: 20px;
        text-shadow: 0 0 30px rgba(139, 92, 246, 0.8);
        cursor: pointer;
        transition: transform 0.3s ease;
        display: block;
    }
    .hero-title span {
        background: linear-gradient(90deg, #8b5cf6, #ec4899);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    .hero-title:hover { transform: scale(1.05); }

    /* The floating animation */
    @keyframes floatGlow {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-20px); }
    }

    /* The blinking "Click to Enter" text */
    .hero-subtitle {
        color: rgba(255, 255, 255, 0.9);
        font-size: 16px;
        text-transform: uppercase;
        letter-spacing: 3px;
        animation: blink 1.5s ease-in-out infinite;
    }
    @keyframes blink {
        0%, 100% { opacity: 0.4; }
        50% { opacity: 1; }
    }
</style>

<div class="hero-section">
    <!-- The moving background -->
    <div class="hero-bg"></div>
    <div class="hero-overlay"></div>
    
    <!-- The floating text -->
    <div class="hero-content">
        <a href="index.php?page=dashboard" class="hero-title">
            Task<span>Flow</span>
        </a>
        <div class="hero-subtitle">Manage Your Task Ideally</div>
    </div>
</div>