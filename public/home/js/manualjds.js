// Custom Cursor
const cursor = document.querySelector(".cursor");
const cursorFollower = document.querySelector(".cursor-follower");

document.addEventListener("mousemove", (e) => {
    cursor.style.left = e.clientX + "px";
    cursor.style.top = e.clientY + "px";

    setTimeout(() => {
        cursorFollower.style.left = e.clientX + "px";
        cursorFollower.style.top = e.clientY + "px";
    }, 100);
});

document.addEventListener("mousedown", () => {
    cursor.style.transform = "scale(0.8)";
    cursorFollower.style.transform = "scale(1.2)";
});

document.addEventListener("mouseup", () => {
    cursor.style.transform = "scale(1)";
    cursorFollower.style.transform = "scale(1)";
});

// Smoke Effect on Click
document.addEventListener("click", (e) => {
    createSmokeEffect(e.clientX, e.clientY);
});

function createSmokeEffect(x, y) {
    const smoke = document.querySelector(".smoke");
    const particles = 15;

    for (let i = 0; i < particles; i++) {
        const particle = document.createElement("div");
        particle.classList.add("smoke-particle");
        particle.style.left = x + "px";
        particle.style.top = y + "px";

        const angle = Math.random() * Math.PI * 2;
        const distance = 30 + Math.random() * 50;
        const size = 3 + Math.random() * 5;

        particle.style.width = size + "px";
        particle.style.height = size + "px";

        smoke.appendChild(particle);

        const animation = particle.animate(
            [
                { transform: `translate(0, 0)`, opacity: 1 },
                {
                    transform: `translate(${Math.cos(angle) * distance}px, ${
                        Math.sin(angle) * distance
                    }px)`,
                    opacity: 0,
                },
            ],
            {
                duration: 800 + Math.random() * 400,
                easing: "cubic-bezier(0.1, 0.8, 0.2, 1)",
            }
        );

        animation.onfinish = () => {
            particle.remove();
        };
    }
}

// FAQ Accordion
document.addEventListener("DOMContentLoaded", function () {
    const faqItems = document.querySelectorAll(".faq-item");

    faqItems.forEach((item) => {
        const question = item.querySelector(".faq-question");

        question.addEventListener("click", () => {
            // Close all other items
            faqItems.forEach((otherItem) => {
                if (otherItem !== item) {
                    otherItem.classList.remove("active");
                }
            });

            // Toggle current item
            item.classList.toggle("active");
        });
    });

    // Mobile Menu Toggle
    const mobileMenu = document.querySelector(".mobile-menu");
    const navMenu = document.querySelector(".nav-menu");

    mobileMenu.addEventListener("click", () => {
        navMenu.classList.toggle("active");
    });

    // Scroll Animation
    const observerOptions = {
        threshold: 0.1,
        rootMargin: "0px 0px -50px 0px",
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = 1;
                entry.target.style.transform = "translateY(0)";
            }
        });
    }, observerOptions);

    // Observe elements for animation
    document
        .querySelectorAll(".report-details, .requirements-text, .faq-item")
        .forEach((el) => {
            el.style.opacity = 0;
            el.style.transform = "translateY(20px)";
            el.style.transition = "opacity 0.5s, transform 0.5s";
            observer.observe(el);
        });
});
