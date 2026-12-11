import './bootstrap';
import Alpine from 'alpinejs';

window.Alpine = Alpine;

const favoritesKey = 'duno:favorites';

const readFavorites = () => {
    const stored = localStorage.getItem(favoritesKey);

    if (!stored) {
        return [];
    }

    try {
        const favorites = JSON.parse(stored);

        return Array.isArray(favorites)
            ? [...new Set(favorites.filter((id) => Number.isSafeInteger(id) && id > 0))]
            : [];
    } catch (error) {
        if (error instanceof SyntaxError) {
            localStorage.removeItem(favoritesKey);

            return [];
        }

        throw error;
    }
};

Alpine.store('favorites', {
    ids: readFavorites(),
    has(id) {
        return this.ids.includes(id);
    },
    toggle(id) {
        this.ids = this.has(id)
            ? this.ids.filter((favoriteId) => favoriteId !== id)
            : [...this.ids, id];
        localStorage.setItem(favoritesKey, JSON.stringify(this.ids));
    },
});

Alpine.start();

document.documentElement.classList.add('has-js');

const syncQuantityButtons = (input) => {
    const quantity = Number(input.value);
    const form = input.closest('.cart-quantity');

    form?.querySelectorAll('[data-quantity-step]').forEach((button) => {
        const step = Number(button.dataset.quantityStep);
        button.disabled = step > 0
            ? quantity >= Number(input.max)
            : quantity <= Number(input.min);
    });
};

document.querySelectorAll('.cart-quantity input[type="number"]').forEach((input) => {
    syncQuantityButtons(input);

    input.addEventListener('input', () => syncQuantityButtons(input));
    input.addEventListener('change', () => input.form.requestSubmit());
});

document.addEventListener('click', (event) => {
    if (!(event.target instanceof Element)) {
        return;
    }

    const button = event.target.closest('[data-quantity-step]');

    if (!button || button.disabled) {
        return;
    }

    const form = button.closest('.cart-quantity');
    const input = form.querySelector('input[type="number"]');
    const currentQuantity = Number(input.value);
    const step = Number(button.dataset.quantityStep);
    const nextQuantity = Number.isFinite(currentQuantity)
        ? currentQuantity + step
        : Number(input.min);
    const quantity = Math.min(Number(input.max), Math.max(Number(input.min), nextQuantity));

    if (quantity === Number(input.value)) {
        return;
    }

    input.value = quantity;
    syncQuantityButtons(input);
    form.requestSubmit();
});

if ('IntersectionObserver' in window) {
    document.documentElement.classList.add('has-motion');

    const revealObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    }, { rootMargin: '0px 0px -40px 0px', threshold: 0.08 });

    document.querySelectorAll('[data-reveal]').forEach((element) => revealObserver.observe(element));
}
