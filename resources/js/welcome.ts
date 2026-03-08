const btn = document.getElementById('exploreBtn');
const section = document.getElementById('categories');

btn?.addEventListener('click', () => {
  section?.scrollIntoView({ behavior: 'smooth' });
});
type Category = 'gym' | 'dogs' | 'kitchen';

interface Product {
  badge?: { label: string; color: string };
  brand: string;
  title: string;
  price: string;
  oldPrice?: string;
}

const data: Record<Category, Product[]> = {
  gym: [
    {
      badge: { label: 'Expert Pick', color: 'bg-slate-900 text-white' },
      brand: 'REP FITNESS',
      title: 'Adjustable Dumbbell Set',
      price: '$399.00'
    },
    {
      badge: { label: 'Price Drop', color: 'bg-red-100 text-red-600' },
      brand: 'BOWFLEX',
      title: 'SelectTech 552',
      price: '$329.99',
      oldPrice: '$379.99'
    },
    {
      badge: { label: 'Expert Pick', color: 'bg-slate-900 text-white' },
      brand: 'ROGUE',
      title: 'Flat Utility Bench',
      price: '$195.00'
    }
  ],

  dogs: [
    {
      badge: { label: 'Expert Pick', color: 'bg-slate-900 text-white' },
      brand: 'BARKCOMFORT',
      title: 'Orthopedic Memory Foam Bed',
      price: '$129.99'
    },
    {
      badge: { label: 'Price Drop', color: 'bg-red-100 text-red-600' },
      brand: 'INDESTRUCTO',
      title: 'ToughChew Rubber Ring',
      price: '$19.99',
      oldPrice: '$24.99'
    },
    {
      badge: { label: 'Expert Pick', color: 'bg-slate-900 text-white' },
      brand: 'WILDEARTH',
      title: 'Grain-Free Salmon Kibble',
      price: '$64.99'
    }
  ],

  kitchen: [
    {
      badge: { label: 'Expert Pick', color: 'bg-slate-900 text-white' },
      brand: 'NINJA',
      title: 'Air Fryer Max XL',
      price: '$179.99'
    },
    {
      badge: { label: 'Best Value', color: 'bg-green-100 text-green-700' },
      brand: 'CUISINART',
      title: '12-Piece Cookware Set',
      price: '$199.99'
    },
    {
      badge: { label: 'Expert Pick', color: 'bg-slate-900 text-white' },
      brand: 'BREVILLE',
      title: 'Smart Toaster',
      price: '$229.00'
    }
  ]
};

const grid = document.getElementById('productsGrid')!;
const tabs = document.querySelectorAll<HTMLButtonElement>('.tab-btn');
const viewAllBtn = document.getElementById('viewAllBtn')!;

function render(category: Category) {
  grid.innerHTML = '';

  data[category].forEach(product => {
    grid.innerHTML += `
      <div class="rounded-2xl border border-slate-100 shadow-sm overflow-hidden bg-white">
        <div class="relative h-48 bg-slate-100">
          ${
            product.badge
              ? `<span class="absolute top-3 left-3 text-xs font-semibold px-3 py-1 rounded-full ${product.badge.color}">
                  ${product.badge.label}
                </span>`
              : ''
          }
        </div>

        <div class="p-6">
          <p class="text-xs font-semibold tracking-wide text-slate-500 uppercase">
            ${product.brand}
          </p>
          <h3 class="mt-1 font-semibold text-slate-900">
            ${product.title}
          </h3>

          <div class="mt-2 flex items-center gap-2">
            <span class="text-lg font-bold">${product.price}</span>
            ${
              product.oldPrice
                ? `<span class="text-sm line-through text-slate-400">${product.oldPrice}</span>`
                : ''
            }
          </div>

          <a
            href="#"
            class="mt-6 flex items-center justify-between rounded-xl bg-slate-900 text-white px-5 py-3 text-sm font-medium hover:bg-slate-800 transition"
          >
            Get it Direct
            ↗
          </a>

          <a
            href="#"
            class="mt-4 block text-center text-sm font-medium text-slate-700 hover:underline"
          >
            Read Expert Analysis →
          </a>
        </div>
      </div>
    `;
  });

  // Update CTA
  viewAllBtn.textContent = `View All ${category.charAt(0).toUpperCase() + category.slice(1)} Products`;
  viewAllBtn.setAttribute('href', `/${category}`);
}

tabs.forEach(tab => {
  tab.addEventListener('click', () => {
    tabs.forEach(t => t.classList.remove('bg-white', 'shadow', 'text-slate-900'));
    tab.classList.add('bg-white', 'shadow', 'text-slate-900');

    render(tab.dataset.category as Category);
  });
});

// Default state → Gym
tabs[0].classList.add('bg-white', 'shadow', 'text-slate-900');
render('gym');

document.addEventListener("DOMContentLoaded", () => {
  const viewAllBtn = document.getElementById("viewAllArticlesBtn");

  if (!viewAllBtn) return;

  viewAllBtn.addEventListener("click", () => {
    // Replace with router navigation or page redirect
    window.location.href = "/research";
  });
});

