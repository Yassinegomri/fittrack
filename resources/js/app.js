import './bootstrap';
import Chart from 'chart.js/auto';
import {
    createIcons, Activity, Dumbbell, Flame, CalendarDays, LayoutDashboard, Users, Trophy, Star, Clock, Menu, X,
    Target, UserRound, LogOut, ClipboardList, ShieldCheck, Wallet, Search, Trash2, Pencil, TrendingUp, CreditCard,
} from 'lucide';

// Alpine.js est fourni par Livewire (@livewireScripts) : ne pas l'importer ici.
const icons = { Activity, Dumbbell, Flame, CalendarDays, LayoutDashboard, Users, Trophy, Star, Clock, Menu, X, Target, UserRound, LogOut, ClipboardList, ShieldCheck, Wallet, Search, Trash2, Pencil, TrendingUp, CreditCard };

function renderCharts() {
    document.querySelectorAll('canvas[data-chart]:not([data-ready])').forEach((el) => {
        el.dataset.ready = '1';
        const cfg = JSON.parse(el.dataset.chart);
        const bar = cfg.type === 'bar';
        new Chart(el, {
            type: bar ? 'bar' : 'line',
            data: {
                labels: cfg.labels,
                datasets: [{
                    data: cfg.data, borderColor: '#13a64a', backgroundColor: bar ? '#2fe36b' : 'rgba(47,227,107,.16)',
                    fill: !bar, tension: 0.35, borderWidth: bar ? 0 : 2.5, borderRadius: bar ? 6 : 0, pointRadius: 0, pointHoverRadius: 5,
                }],
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { x: { grid: { display: false } }, y: { beginAtZero: true, grid: { color: '#e1e5e0' }, border: { display: false } } },
            },
        });
    });
}

let frame;
const refresh = () => { createIcons({ icons }); renderCharts(); };

document.addEventListener('DOMContentLoaded', () => {
    refresh();
    // Livewire remplace du HTML après chaque action : on réapplique icônes et graphiques.
    new MutationObserver(() => { cancelAnimationFrame(frame); frame = requestAnimationFrame(refresh); })
        .observe(document.body, { childList: true, subtree: true });
});
