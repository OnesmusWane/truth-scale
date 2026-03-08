document.addEventListener("DOMContentLoaded", () => {

    /* ---------------------------------
       Animate Review Score Bars
    ---------------------------------- */

    const bars = document.querySelectorAll<HTMLElement>(".review-bar");

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {

                const bar = entry.target as HTMLElement;
                const score = bar.dataset.score;

                bar.style.width = score + "%";
                bar.style.transition = "width 1s ease-in-out";

                observer.unobserve(bar);
            }
        });
    }, { threshold: 0.4 });

    bars.forEach(bar => {
        bar.style.width = "0%";
        observer.observe(bar);
    });


    /* ---------------------------------
       Card Hover Subtle Lift
    ---------------------------------- */

    const cards = document.querySelectorAll(".comparison-card");

    cards.forEach(card => {
        card.addEventListener("mouseenter", () => {
            card.classList.add("scale-[1.02]");
        });

        card.addEventListener("mouseleave", () => {
            card.classList.remove("scale-[1.02]");
        });
    });

});