
        // Custom Cursor
        const cursor = document.querySelector('.cursor');
        const cursorFollower = document.querySelector('.cursor-follower');

        document.addEventListener('mousemove', (e) => {
            cursor.style.left = e.clientX + 'px';
            cursor.style.top = e.clientY + 'px';
            
            setTimeout(() => {
                cursorFollower.style.left = e.clientX + 'px';
                cursorFollower.style.top = e.clientY + 'px';
            }, 100);
        });

        document.addEventListener('mousedown', () => {
            cursor.style.transform = 'scale(0.8)';
            cursorFollower.style.transform = 'scale(1.2)';
        });

        document.addEventListener('mouseup', () => {
            cursor.style.transform = 'scale(1)';
            cursorFollower.style.transform = 'scale(1)';
        });

        // Smoke Effect on Click
        document.addEventListener('click', (e) => {
            createSmokeEffect(e.clientX, e.clientY);
        });

        function createSmokeEffect(x, y) {
            const smoke = document.querySelector('.smoke');
            const particles = 15;
            
            for (let i = 0; i < particles; i++) {
                const particle = document.createElement('div');
                particle.classList.add('smoke-particle');
                particle.style.left = x + 'px';
                particle.style.top = y + 'px';
                
                const angle = Math.random() * Math.PI * 2;
                const distance = 30 + Math.random() * 50;
                const size = 3 + Math.random() * 5;
                
                particle.style.width = size + 'px';
                particle.style.height = size + 'px';
                
                smoke.appendChild(particle);
                
                const animation = particle.animate([
                    { transform: `translate(0, 0)`, opacity: 1 },
                    { transform: `translate(${Math.cos(angle) * distance}px, ${Math.sin(angle) * distance}px)`, opacity: 0 }
                ], {
                    duration: 800 + Math.random() * 400,
                    easing: 'cubic-bezier(0.1, 0.8, 0.2, 1)'
                });
                
                animation.onfinish = () => {
                    particle.remove();
                };
            }
        }

        // Review Carousel Functionality
        document.addEventListener('DOMContentLoaded', function() {
            const carouselContainer = document.querySelector('.carousel-container');
            const reviewCards = document.querySelectorAll('.review-card');
            const prevBtn = document.querySelector('.prev-btn');
            const nextBtn = document.querySelector('.next-btn');
            
            let currentIndex = 0;
            let isPaused = false;
            const totalCards = reviewCards.length;
            
            // Set initial position
            updateCarousel();
            
            // Next slide function
            function nextSlide() {
                currentIndex = (currentIndex + 1) % totalCards;
                updateCarousel();
            }
            
            // Previous slide function
            function prevSlide() {
                currentIndex = (currentIndex - 1 + totalCards) % totalCards;
                updateCarousel();
            }
            
            // Update carousel position
            function updateCarousel() {
                carouselContainer.style.transform = `translateX(-${currentIndex * 100}%)`;
            }
            
            // Event listeners for buttons
            nextBtn.addEventListener('click', nextSlide);
            prevBtn.addEventListener('click', prevSlide);
            
            // Pause on hover
            carouselContainer.addEventListener('mouseenter', () => {
                isPaused = true;
            });
            
            carouselContainer.addEventListener('mouseleave', () => {
                isPaused = false;
            });
            
            // Auto-rotate carousel every 5 seconds
            setInterval(() => {
                if (!isPaused) {
                    nextSlide();
                }
            }, 5000);

            // Mobile Menu Toggle
            const mobileMenu = document.querySelector('.mobile-menu');
            const navMenu = document.querySelector('.nav-menu');

            mobileMenu.addEventListener('click', () => {
                navMenu.classList.toggle('active');
            });

            // Video Play Button
            const playButton = document.querySelector('.play-button');
            const videoPlaceholder = document.querySelector('.video-placeholder');
            
            playButton.addEventListener('click', () => {
                videoPlaceholder.innerHTML = `
                    <iframe width="100%" height="100%" src="https://www.youtube.com/embed/dQw4w9WgXcQ" 
                    title="HVAC Design Introduction" frameborder="0" 
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                    allowfullscreen></iframe>
                `;
            });

            // Scroll Animation
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = 1;
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, observerOptions);

            // Observe elements for animation
            document.querySelectorAll('.service-card, .review-card, .article-card').forEach(el => {
                el.style.opacity = 0;
                el.style.transform = 'translateY(20px)';
                el.style.transition = 'opacity 0.5s, transform 0.5s';
                observer.observe(el);
            });
        });
    