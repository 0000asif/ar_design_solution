// === Optional Fancy Cursor / Smoke Effects ===
const cursor = document.querySelector(".cursor");
const follower = document.querySelector(".cursor-follower");
document.addEventListener("mousemove", (e) => {
    cursor.style.left = e.clientX + "px";
    cursor.style.top = e.clientY + "px";
    setTimeout(() => {
        follower.style.left = e.clientX + "px";
        follower.style.top = e.clientY + "px";
    }, 100);
});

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
