import './bootstrap';
import 'bootstrap';
import Alpine from 'alpinejs';
import AOS from 'aos';
import ApexCharts from 'apexcharts';

window.Alpine = Alpine;
window.ApexCharts = ApexCharts;

// Initialize AOS
document.addEventListener('DOMContentLoaded', function() {
    AOS.init({
        duration: 1000,
        once: true,
        offset: 100
    });
});

Alpine.start();
