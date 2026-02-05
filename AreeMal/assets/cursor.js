/* cursor.js - Gold Cursor Trail Effect */

document.addEventListener('mousemove', (e) => {
    // Only show on desktop/larger screens to save performance on mobile
    if (window.innerWidth > 768) {
        const trail = document.createElement('div');
        
        // Style the particle
        trail.style.cssText = `
            position: fixed;
            width: 8px;
            height: 8px;
            background: radial-gradient(circle, #D4AF37 0%, transparent 70%); /* Gold Color */
            border-radius: 50%;
            pointer-events: none;
            left: ${e.clientX}px;
            top: ${e.clientY}px;
            transform: translate(-50%, -50%);
            z-index: 99999;
            box-shadow: 0 0 10px #D4AF37; /* Glow effect */
            animation: trailFade 0.8s ease-out forwards;
        `;
        
        document.body.appendChild(trail);

        // Remove particle after animation
        setTimeout(() => trail.remove(), 800);
    }
});

// Inject the animation keyframes into the CSS
const style = document.createElement('style');
style.textContent = `
    @keyframes trailFade {
        0% { opacity: 1; transform: translate(-50%, -50%) scale(1); }
        100% { opacity: 0; transform: translate(-50%, -50%) scale(2.5); }
    }
`;
document.head.appendChild(style);