<!DOCTYPE html>
<html>
<head>
    <title>Iframe Test</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="p-6 bg-gray-50">
    <div class="max-w-6xl mx-auto">
        <h1 class="text-3xl font-bold mb-2">Iframe Embed Test</h1>
        <p class="text-gray-600 mb-6">Test page showing the feedback widget embedded in an iframe.</p>
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Left: Iframe -->
            <div class="bg-white rounded-lg shadow p-4">
                <h2 class="font-bold text-lg mb-3">Embedded Widget</h2>
                <iframe 
                    src="http://localhost:8190/widget/embed"
                    width="100%"
                    height="480"
                    class="border rounded-lg"
                    frameborder="0">
                </iframe>
            </div>
            
            <!-- Right: Instructions -->
            <div class="space-y-6">
                <div class="bg-white rounded-lg shadow p-4">
                    <h2 class="font-bold text-lg mb-3">Embed Code</h2>
                    <div class="bg-gray-100 p-4 rounded">
                        <pre class="text-sm overflow-x-auto"><code>&lt;iframe 
    src="http://localhost:8190/widget/embed"
    width="400"
    height="480"
    frameborder="0"
    style="border: 1px solid #ddd; border-radius: 8px;"&gt;
&lt;/iframe&gt;</code></pre>
                    </div>
                    <button onclick="copyCode()" class="mt-3 bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                        Copy Code
                    </button>
                </div>
                
                <div class="bg-white rounded-lg shadow p-4">
                    <h2 class="font-bold text-lg mb-3">Features</h2>
                    <ul class="space-y-2">
                        <li class="flex items-center">
                            <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                            Real-time form validation
                        </li>
                        <li class="flex items-center">
                            <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                            E.164 phone format checking
                        </li>
                        <li class="flex items-center">
                            <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                            AJAX submission without page reload
                        </li>
                        <li class="flex items-center">
                            <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                            Success/error messages
                        </li>
                        <li class="flex items-center">
                            <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                            Form reset on successful submission
                        </li>
                    </ul>
                </div>
                
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                    <h2 class="font-bold text-lg mb-2 text-yellow-800">Testing Instructions</h2>
                    <ol class="list-decimal pl-5 space-y-1 text-sm">
                        <li>Fill out the form in the iframe</li>
                        <li>Use phone format: <code class="bg-yellow-100 px-1 rounded">+77071234567</code></li>
                        <li>Click "Send" button</li>
                        <li>Check admin panel for new ticket</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <script>
        function copyCode() {
            const code = `<iframe 
    src="http://localhost:8190/widget/embed"
    width="400"
    height="480"
    frameborder="0"
    style="border: 1px solid #ddd; border-radius: 8px;">
</iframe>`;
            
            navigator.clipboard.writeText(code).then(() => {
                const btn = document.querySelector('button[onclick="copyCode()"]');
                const original = btn.textContent;
                btn.textContent = 'Copied!';
                btn.classList.add('bg-green-600');
                setTimeout(() => {
                    btn.textContent = original;
                    btn.classList.remove('bg-green-600');
                }, 2000);
            });
        }
    </script>
</body>
</html>
