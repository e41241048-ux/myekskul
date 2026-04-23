import './bootstrap';
import Alpine from 'alpinejs';
import ApexCharts from 'apexcharts';
import QRCode from 'qrcode';
import { BrowserMultiFormatReader } from '@zxing/browser';

// flatpickr
import flatpickr from 'flatpickr';
import 'flatpickr/dist/flatpickr.min.css';
// FullCalendar
import { Calendar } from '@fullcalendar/core';



window.Alpine = Alpine;
window.ApexCharts = ApexCharts;
window.flatpickr = flatpickr;
window.FullCalendar = Calendar;

Alpine.start();

// Initialize components on DOM ready
document.addEventListener('DOMContentLoaded', () => {
    // Datepicker init (Flatpickr)
    const dateInputs = document.querySelectorAll('input[type="date"]');
    dateInputs.forEach((el) => {
        // Avoid double init
        if (el._flatpickr) return;

        // Force text input so Flatpickr works consistently across browsers
        try {
            el.type = 'text';
        } catch (e) {
            // Ignore if the browser disallows changing input type
        }

        flatpickr(el, {
            dateFormat: 'Y-m-d',
            disableMobile: true,
            allowInput: true,
        });
    });

    // Map imports
    if (document.querySelector('#mapOne')) {
        import('./components/map').then(module => module.initMap());
    }

    // Chart imports
    if (document.querySelector('#chartOne')) {
        import('./components/chart/chart-1').then(module => module.initChartOne());
    }
    if (document.querySelector('#chartTwo')) {
        import('./components/chart/chart-2').then(module => module.initChartTwo());
    }
    if (document.querySelector('#chartDonut')) {
        import('./components/chart/chart-donut').then(module => module.initChartDonut());
    }
    if (document.querySelector('#chartThree')) {
        import('./components/chart/chart-3').then(module => module.initChartThree());
    }
    if (document.querySelector('#chartSix')) {
        import('./components/chart/chart-6').then(module => module.initChartSix());
    }
    if (document.querySelector('#chartEight')) {
        import('./components/chart/chart-8').then(module => module.initChartEight());
    }
    if (document.querySelector('#chartThirteen')) {
        import('./components/chart/chart-13').then(module => module.initChartThirteen());
    }

    // Calendar init
    if (document.querySelector('#calendar')) {
        import('./components/calendar-init').then(module => module.calendarInit());
    }

    const qrBlocks = document.querySelectorAll('[data-qr-text]');
    qrBlocks.forEach((block) => {
        const qrText = (block.getAttribute('data-qr-text') || '').trim();
        if (!qrText) return;

        const imageSize = Number.parseInt(block.getAttribute('data-qr-image-size') || '200', 10);
        const downloadSize = Number.parseInt(block.getAttribute('data-qr-download-size') || '600', 10);
        const fileName = block.getAttribute('data-qr-file') || 'qr-code.png';
        const imageEl = block.querySelector('[data-qr-image]');
        const downloadEl = block.querySelector('[data-qr-download]');

        if (imageEl) {
            QRCode.toDataURL(qrText, { width: imageSize, margin: 1 })
                .then((url) => {
                    imageEl.src = url;
                })
                .catch(() => {});
        }

        if (downloadEl) {
            QRCode.toDataURL(qrText, { width: downloadSize, margin: 1 })
                .then((url) => {
                    downloadEl.href = url;
                    downloadEl.setAttribute('download', fileName);
                })
                .catch(() => {});
        }
    });

    const scanBlocks = document.querySelectorAll('[data-qr-scan]');
    scanBlocks.forEach((block) => {
        const videoEl = block.querySelector('[data-qr-scan-video]');
        const startBtn = block.querySelector('[data-qr-scan-start]');
        const stopBtn = block.querySelector('[data-qr-scan-stop]');
        const statusEl = block.querySelector('[data-qr-scan-status]');
        const resultEl = block.querySelector('[data-qr-scan-result]');

        if (!videoEl || !startBtn || !stopBtn) return;

        let controls = null;
        let lastText = '';
        let lastAt = 0;

        const setStatus = (value) => {
            if (statusEl) {
                statusEl.textContent = value;
            }
        };

        const stopScan = () => {
            if (controls && typeof controls.stop === 'function') {
                controls.stop();
            }
            controls = null;

            if (videoEl.srcObject) {
                const tracks = videoEl.srcObject.getTracks();
                tracks.forEach((track) => track.stop());
                videoEl.srcObject = null;
            }

            setStatus('Scanner berhenti.');
            startBtn.disabled = false;
            stopBtn.disabled = true;
        };

        const startScan = async () => {
            if (controls) return;

            setStatus('Mengaktifkan kamera...');
            startBtn.disabled = true;
            stopBtn.disabled = false;

            try {
                const reader = new BrowserMultiFormatReader();
                controls = await reader.decodeFromVideoDevice(null, videoEl, (result) => {
                    if (!result) return;

                    const text = result.getText ? result.getText() : result.text;
                    if (!text) return;

                    const now = Date.now();
                    if (text === lastText && now - lastAt < 2000) {
                        return;
                    }

                    lastText = text;
                    lastAt = now;

                    if (resultEl) {
                        resultEl.textContent = text;
                    }

                    setStatus('Terdeteksi.');
                    window.dispatchEvent(new CustomEvent('qr-scan-result', { detail: { text } }));
                });
            } catch (error) {
                setStatus('Kamera tidak bisa diakses.');
                startBtn.disabled = false;
                stopBtn.disabled = true;
            }
        };

        startBtn.addEventListener('click', startScan);
        stopBtn.addEventListener('click', stopScan);
        stopBtn.disabled = true;
        setStatus('Scanner siap.');

        block.addEventListener('qr-scan-stop', stopScan);
    });
});
