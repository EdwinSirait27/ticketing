/**
 * Kompres gambar di browser sebelum diupload (resize + re-encode JPEG).
 * GIF (bisa animasi) dan file non-gambar dikembalikan apa adanya.
 * Hasil hanya dipakai bila memang lebih kecil dari file asli.
 */
(function (global) {
    const COMPRESSIBLE = ['image/jpeg', 'image/png'];

    async function loadImage(file) {
        if ('createImageBitmap' in global) {
            try {
                return await createImageBitmap(file, { imageOrientation: 'from-image' });
            } catch (e) { /* fallback ke <img> */ }
        }
        const url = URL.createObjectURL(file);
        try {
            const img = new Image();
            img.src = url;
            await img.decode();
            return img;
        } finally {
            URL.revokeObjectURL(url);
        }
    }

    async function compressImage(file, options = {}) {
        const { maxDimension = 1920, quality = 0.75, minSize = 300 * 1024 } = options;

        if (!file || !COMPRESSIBLE.includes(file.type) || file.size < minSize) return file;

        let source;
        try {
            source = await loadImage(file);
        } catch (e) {
            return file;
        }

        const srcW = source.width;
        const srcH = source.height;
        const scale = Math.min(1, maxDimension / Math.max(srcW, srcH));
        const width = Math.max(1, Math.round(srcW * scale));
        const height = Math.max(1, Math.round(srcH * scale));

        const canvas = document.createElement('canvas');
        canvas.width = width;
        canvas.height = height;
        const ctx = canvas.getContext('2d');
        // PNG transparan → latar putih (JPEG tidak punya alpha)
        ctx.fillStyle = '#fff';
        ctx.fillRect(0, 0, width, height);
        ctx.drawImage(source, 0, 0, width, height);
        source.close?.();

        const blob = await new Promise((resolve) => canvas.toBlob(resolve, 'image/jpeg', quality));
        if (!blob || blob.size >= file.size) return file;

        const baseName = file.name.replace(/\.[^.]+$/, '') || 'image';
        return new File([blob], `${baseName}.jpg`, { type: 'image/jpeg', lastModified: Date.now() });
    }

    function formatBytes(bytes) {
        if (bytes >= 1048576) return (bytes / 1048576).toFixed(2) + ' MB';
        return (bytes / 1024).toFixed(1) + ' KB';
    }

    global.ImageCompressor = { compress: compressImage, formatBytes };
})(window);
