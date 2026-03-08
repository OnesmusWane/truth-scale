document.addEventListener("DOMContentLoaded", () => {

    const filterToggle = document.getElementById("filterToggle");
    const filters = document.getElementById("filters");

    // Mobile filter toggle
    if (filterToggle && filters) {
        filterToggle.addEventListener("click", () => {
            filters.classList.toggle("hidden");
        });
    }

    // Collapsible filter groups
    const toggles = document.querySelectorAll(".filter-group-toggle");

    toggles.forEach(toggle => {
        toggle.addEventListener("click", () => {
            const group = toggle.nextElementSibling as HTMLElement;
            group.classList.toggle("hidden");
        });
    });

});


document.addEventListener("DOMContentLoaded", () => {
    const tabs = document.querySelectorAll<HTMLButtonElement>(".equipment-tab");

    tabs.forEach(tab => {
        tab.addEventListener("click", async () => {
              // Remove active state from all tabs
            tabs.forEach(t => {
                t.classList.remove("border-b-2", "border-black", "text-black");
                t.classList.add("text-slate-500");
            });

            // Add active state to clicked tab
            tab.classList.add("border-b-2", "border-black", "text-black");
            tab.classList.remove("text-slate-500");
            // Toggle active class
            tabs.forEach(t => t.classList.remove("active"));
            tab.classList.add("active");

            // Get filter value
            const filter = tab.dataset.filter;

            console.log("Selected filter:", filter);

            // Send to backend
            try {
                const response = await fetch(`/equipment?category=${filter}`, {
                    method: "GET",
                    headers: {
                        "X-Requested-With": "XMLHttpRequest"
                    }
                });

                const data = await response.json();

                console.log(data);

                // TODO:
                // Update your product container dynamically here

            } catch (error) {
                console.error("Filter error:", error);
            }
        });
    });
});

document.addEventListener("DOMContentLoaded", () => {

    const tabs = document.querySelectorAll<HTMLButtonElement>(".equipment-tab");
    const checkboxes = document.querySelectorAll<HTMLInputElement>(".filter-input");
    const clearBtn = document.getElementById("clear-filters");

    // 🔥 Single Source of Truth
    const filters: any = {
        category: "all",
        price: [],
        use_case: [],
        experience: [],
        brand: []
    };

    /* --------------------------
       CATEGORY TABS
    --------------------------- */
    tabs.forEach(tab => {
        tab.addEventListener("click", () => {

            tabs.forEach(t => t.classList.remove("active"));
            tab.classList.add("active");

            filters.category = tab.dataset.filter;

            sendFilters();
        });
    });

    /* --------------------------
       CHECKBOX FILTERS
    --------------------------- */
    checkboxes.forEach(box => {
        box.addEventListener("change", () => {

            const type = box.dataset.filter as string;
            const value = box.value;

            if (box.checked) {
                filters[type].push(value);
            } else {
                filters[type] = filters[type].filter((v: string) => v !== value);
            }

            sendFilters();
        });
    });

    /* --------------------------
       CLEAR ALL
    --------------------------- */
    clearBtn?.addEventListener("click", () => {

        // Reset state
        filters.category = "all";
        filters.price = [];
        filters.use_case = [];
        filters.experience = [];
        filters.brand = [];

        // Reset UI
        tabs.forEach(t => t.classList.remove("active"));
        tabs[0].classList.add("active");

        checkboxes.forEach(box => box.checked = false);

        sendFilters();
    });

    /* --------------------------
       SEND TO BACKEND
    --------------------------- */
    async function sendFilters() {

        console.log("Sending filters:", filters);

        try {
            const response = await fetch("/equipment/filter", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": (document.querySelector('meta[name="csrf-token"]') as HTMLMetaElement).content
                },
                body: JSON.stringify(filters)
            });

            const html = await response.text();

            document.getElementById("equipment-container")!.innerHTML = html;

        } catch (error) {
            console.error("Filter error:", error);
        }
    }

});



