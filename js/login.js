// Cursor personalizado con seguimiento
        const cursor = document.querySelector('.cursor');
        const trails = [];
        
        // Crear rastros del cursor
        for (let i = 0; i < 10; i++) {
            const trail = document.createElement('div');
            trail.className = 'cursor-trail';
            document.body.appendChild(trail);
            trails.push(trail);
        }
        
        let mouseX = 0, mouseY = 0;
        let cursorX = 0, cursorY = 0;
        
        document.addEventListener('mousemove', (e) => {
            mouseX = e.clientX;
            mouseY = e.clientY;
        });
        
        function animateCursor() {
            cursorX += (mouseX - cursorX) * 0.1;
            cursorY += (mouseY - cursorY) * 0.1;
            
            cursor.style.left = cursorX + 'px';
            cursor.style.top = cursorY + 'px';
            
            // Animar rastros
            trails.forEach((trail, index) => {
                const nextTrail = trails[index + 1] || trails[0];
                trail.style.left = nextTrail.style.left;
                trail.style.top = nextTrail.style.top;
                trail.style.opacity = (trails.length - index) / trails.length * 0.5;
            });
            
            requestAnimationFrame(animateCursor);
        }
        animateCursor();
        
        // Efecto de ondas al hacer clic
        document.addEventListener('click', (e) => {
            const wave = document.createElement('div');
            wave.className = 'wave';
            wave.style.left = (e.clientX - 50) + 'px';
            wave.style.top = (e.clientY - 50) + 'px';
            
            document.getElementById('waveEffect').appendChild(wave);
            
            setTimeout(() => {
                wave.remove();
            }, 1000);
        });
        
        // Crear partículas de fondo
        function createParticles() {
            const particlesContainer = document.getElementById('particles');
            
            for (let i = 0; i < 50; i++) {
                const particle = document.createElement('div');
                particle.className = 'particle';
                particle.style.left = Math.random() * 100 + '%';
                particle.style.top = Math.random() * 100 + '%';
                particle.style.width = Math.random() * 6 + 2 + 'px';
                particle.style.height = particle.style.width;
                particle.style.animationDelay = Math.random() * 6 + 's';
                particle.style.animationDuration = (Math.random() * 3 + 3) + 's';
                
                particlesContainer.appendChild(particle);
            }
        }
        createParticles();
        
        // Efecto de paralaje en las partículas
        document.addEventListener('mousemove', (e) => {
            const particles = document.querySelectorAll('.particle');
            const x = e.clientX / window.innerWidth;
            const y = e.clientY / window.innerHeight;
            
            particles.forEach((particle, index) => {
                const speed = (index % 5 + 1) * 0.5;
                const xMove = (x - 0.5) * speed * 20;
                const yMove = (y - 0.5) * speed * 20;
                
                particle.style.transform = `translate(${xMove}px, ${yMove}px)`;
            });
        });
        
        // Animación de los campos de entrada
        const inputs = document.querySelectorAll('.form-control');
        inputs.forEach(input => {
            input.addEventListener('focus', () => {
                input.parentElement.querySelector('.form-label').style.color = 'var(--primary-color)';
            });
            
            input.addEventListener('blur', () => {
                input.parentElement.querySelector('.form-label').style.color = 'var(--text-dark)';
            });
        });
        
        // Efecto de carga en el botón
        document.getElementById('loginForm').addEventListener('submit', (e) => {
            e.preventDefault();
            
            const button = document.querySelector('.btn-primary-custom');
            const btnText = button.querySelector('.btn-text');
            const spinner = button.querySelector('.loading-spinner');
            
            btnText.style.display = 'none';
            spinner.style.display = 'inline-block';
            
            // Simular proceso de login
            setTimeout(() => {
                btnText.style.display = 'inline';
                spinner.style.display = 'none';
                
                // Mostrar mensaje de éxito
                const alert = document.createElement('div');
                alert.className = 'alert-custom alert-success-custom';
                alert.innerHTML = '<i class="fas fa-check-circle"></i> ¡Bienvenido a ChillPass!';
                
                const form = document.getElementById('loginForm');
                form.insertBefore(alert, form.firstChild);
                
                setTimeout(() => {
                    alert.remove();
                }, 3000);
            }, 2000);
        });
        
        // Efecto de hover en elementos interactivos
        const interactiveElements = document.querySelectorAll('button, a, input');
        interactiveElements.forEach(element => {
            element.addEventListener('mouseenter', () => {
                cursor.style.transform = 'scale(1.5)';
                cursor.style.background = 'rgba(37, 99, 235, 0.8)';
            });
            
            element.addEventListener('mouseleave', () => {
                cursor.style.transform = 'scale(1)';
                cursor.style.background = 'rgba(255, 255, 255, 0.8)';
            });
        });
        
        // Animación de aparición secuencial
        const animatedElements = document.querySelectorAll('.form-control, .btn-primary-custom');
        animatedElements.forEach((element, index) => {
            element.style.opacity = '0';
            element.style.transform = 'translateY(20px)';
            
            setTimeout(() => {
                element.style.transition = 'all 0.5s ease';
                element.style.opacity = '1';
                element.style.transform = 'translateY(0)';
            }, 1500 + (index * 200));
        });