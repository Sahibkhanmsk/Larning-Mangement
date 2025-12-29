<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Session Expired - LMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@100..900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; }
    </style>
</head>
<body class="bg-gradient-to-br from-indigo-50 via-white to-purple-50 min-h-screen flex items-center justify-center p-4">
    <div class="max-w-md w-full">
        <div class="bg-white rounded-3xl shadow-2xl p-12 text-center border border-gray-100">
            <!-- Icon -->
            <div class="w-20 h-20 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg class="w-10 h-10 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>

            <!-- Title -->
            <h1 class="text-3xl font-black text-gray-900 mb-3 uppercase tracking-tight">Session Expired</h1>
            
            <!-- Message -->
            <p class="text-gray-500 mb-8 leading-relaxed">
                Your session has expired due to inactivity. Please refresh the page and try again.
            </p>

            <!-- Error Code -->
            <div class="inline-block px-4 py-2 bg-gray-100 rounded-xl mb-8">
                <span class="text-xs font-black text-gray-400 uppercase tracking-widest">Error 419</span>
            </div>

            <!-- Action Buttons -->
            <div class="space-y-3">
                <button onclick="window.location.reload()" class="w-full py-4 bg-indigo-600 text-white rounded-2xl font-black text-sm uppercase tracking-widest hover:bg-indigo-700 transition shadow-lg hover:-translate-y-0.5">
                    Refresh Page
                </button>
                <a href="{{ route('dashboard') }}" class="block w-full py-4 bg-gray-100 text-gray-700 rounded-2xl font-black text-sm uppercase tracking-widest hover:bg-gray-200 transition">
                    Go to Dashboard
                </a>
            </div>

            <!-- Help Text -->
            <p class="text-xs text-gray-400 mt-8 italic">
                Tip: Keep your session active by interacting with the page regularly.
            </p>
        </div>
    </div>
</body>
</html>
