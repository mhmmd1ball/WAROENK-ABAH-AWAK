<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak QR Menu - Waroenk Abah Awak</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body class="bg-stone-100 flex items-center justify-center min-h-screen">
    <div class="bg-white p-10 rounded-[2.5rem] shadow-2xl border-2 border-amber-600 text-center max-w-sm w-full m-4">
        <h1 class="text-3xl font-black text-amber-800 mb-1">Waroenk Abah Awak</h1>
        <p class="text-stone-500 italic text-sm mb-8">Authentic Coffee Experience</p>

        <div class="bg-amber-50 p-6 rounded-3xl mb-8 flex justify-center border border-amber-100">
            <img src="<?php echo e($qrCodeUrl); ?>" alt="QR Menu" class="w-64 h-64">
        </div>

        <p class="font-bold text-stone-800 mb-8">Scan untuk Lihat Menu Digital</p>

        <button onclick="window.print()" class="no-print w-full bg-amber-700 text-white font-bold py-4 rounded-2xl shadow-lg hover:bg-amber-800 transition-all">
            Cetak QR Meja
        </button>
    </div>
</body>
</html>
<?php /**PATH C:\WEB4\WAROENK-ABAH-AWAK\resources\views/qr-print.blade.php ENDPATH**/ ?>