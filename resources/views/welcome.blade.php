<!DOCTYPE html>
<html>
<head>
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Mini-CRM</title>
</head>
<body class="bg-gray-100 min-h-screen p-4">
    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-lg shadow p-6">
            <h1 class="text-2xl font-bold text-gray-800 mb-4">Mini-CRM System</h1>

            <div class="space-y-6">
                <div class="border rounded p-4">
                    <h2 class="font-bold text-gray-700 mb-2">Feedback Widget</h2>
                    <div class="space-y-2">
                        <a href="/widget" target="_blank" class="block bg-blue-600 text-white text-center p-2 rounded hover:bg-blue-700">
                            Open Widget
                        </a>
                        <a href="/widget/embed" class="block bg-purple-600 text-white text-center p-2 rounded hover:bg-purple-700">
                            Embed Version
                        </a>
                    </div>
                </div>

                <!-- Admin Section -->
                <div class="border rounded p-4">
                    <h2 class="font-bold text-gray-700 mb-2">Admin Panel</h2>
                    <div class="space-y-2">
                        <a href="/login" class="block bg-green-600 text-white text-center p-2 rounded hover:bg-green-700">
                            Login
                        </a>
                        <div class="grid grid-cols-2 gap-2">
                            <a href="/admin/tickets" class="bg-gray-200 text-center p-2 rounded hover:bg-gray-300">
                                Tickets
                            </a>
                            <a href="/admin/settings" class="bg-gray-200 text-center p-2 rounded hover:bg-gray-300">
                                Settings
                            </a>
                        </div>
                    </div>
                </div>

                <!-- API Section -->
                <div class="border rounded p-4">
                    <h2 class="font-bold text-gray-700 mb-2">API Endpoints</h2>
                    <div class="space-y-3">
                        <div class="border-l-4 border-green-500 pl-3">
                            <div class="flex items-center gap-2">
                                <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded">GET</span>
                                <code class="text-sm">/api/tickets/statistics</code>
                            </div>
                            <p class="text-sm text-gray-600 mt-1">Get ticket statistics</p>
                        </div>

                        <div class="border-l-4 border-blue-500 pl-3">
                            <div class="flex items-center gap-2">
                                <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded">POST</span>
                                <code class="text-sm">/api/tickets</code>
                            </div>
                            <p class="text-sm text-gray-600 mt-1">Create ticket</p>
                        </div>

                        <div class="border-l-4 border-yellow-500 pl-3">
                            <div class="flex items-center gap-2">
                                <span class="bg-yellow-100 text-yellow-800 text-xs px-2 py-1 rounded">GET</span>
                                <code class="text-sm">/api/tickets</code>
                            </div>
                            <p class="text-sm text-gray-600 mt-1">List tickets</p>
                        </div>

                        <div class="border-l-4 border-purple-500 pl-3">
                            <div class="flex items-center gap-2">
                                <span class="bg-purple-100 text-purple-800 text-xs px-2 py-1 rounded">PUT</span>
                                <code class="text-sm">/api/tickets/{id}/status</code>
                            </div>
                            <p class="text-sm text-gray-600 mt-1">Update status</p>
                        </div>
                    </div>
                </div>

                <!-- Test Credentials -->
                <div class="border rounded p-4 bg-yellow-50">
                    <h2 class="font-bold text-gray-700 mb-2">Test Users</h2>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="bg-white border rounded p-3">
                            <p class="font-medium">Admin</p>
                            <p class="text-sm text-gray-600">admin@example.com</p>
                            <p class="text-sm font-mono">password</p>
                        </div>
                        <div class="bg-white border rounded p-3">
                            <p class="font-medium">Manager</p>
                            <p class="text-sm text-gray-600">manager@example.com</p>
                            <p class="text-sm font-mono">password</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
