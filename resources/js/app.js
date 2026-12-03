import './bootstrap';
import { BrowserMultiFormatReader } from '@zxing/browser';
import QRCode from 'qrcode';

document.querySelectorAll('[data-qr-value]').forEach((canvas) => {
    const status = document.querySelector(`[data-qr-status="${canvas.id}"]`);

    QRCode.toCanvas(canvas, canvas.dataset.qrValue, {
        width: 220,
        margin: 2,
        errorCorrectionLevel: 'H',
        color: { dark: '#17201c', light: '#ffffff' },
    }).then(() => {
        if (status) status.textContent = 'Pass ready to scan';
    }).catch(() => {
        if (status) status.textContent = 'QR code could not be generated. Refresh to try again.';
    });
});

const scanner = document.querySelector('[data-qr-scanner]');

if (scanner) {
    const reader = new BrowserMultiFormatReader();
    const video = scanner.querySelector('[data-scanner-video]');
    const codeInput = scanner.querySelector('[name="code"]');
    const startButton = scanner.querySelector('[data-scanner-start]');
    const stopButton = scanner.querySelector('[data-scanner-stop]');
    const status = scanner.querySelector('[data-scanner-status]');
    let controls;

    startButton.addEventListener('click', async () => {
        startButton.disabled = true;
        status.textContent = 'Waiting for camera permission…';

        try {
            controls = await reader.decodeFromVideoDevice(undefined, video, (result, error, activeControls) => {
                if (result) {
                    codeInput.value = result.getText().trim();
                    activeControls.stop();
                    controls = undefined;
                    stopButton.hidden = true;
                    startButton.disabled = false;
                    status.textContent = 'QR captured. Confirm the action below to update this reservation.';
                    codeInput.focus();
                } else if (error && error.name !== 'NotFoundException') {
                    status.textContent = error.message || 'The camera could not read this QR code.';
                }
            });

            stopButton.hidden = false;
            status.textContent = 'Camera on. Hold the reservation QR inside the frame.';
        } catch (error) {
            startButton.disabled = false;
            status.textContent = error instanceof Error ? error.message : 'Camera access is unavailable. Enter the pass code manually.';
        }
    });

    stopButton.addEventListener('click', () => {
        controls?.stop();
        controls = undefined;
        stopButton.hidden = true;
        startButton.disabled = false;
        status.textContent = 'Camera paused. You can scan again or enter a pass code manually.';
    });
}

document.querySelectorAll('[data-copy-value]').forEach((button) => {
    button.addEventListener('click', async () => {
        const status = document.querySelector(button.dataset.copyStatus);

        try {
            await navigator.clipboard.writeText(button.dataset.copyValue);
            if (status) status.textContent = 'Pass code copied.';
        } catch {
            if (status) status.textContent = 'Copy is unavailable. Select and copy the pass code above.';
        }
    });
});
