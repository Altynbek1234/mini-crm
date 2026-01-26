<!DOCTYPE html>
<html>
<head>
    <script src="https://cdn.tailwindcss.com"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin - Tickets</title>
</head>
<body class="bg-gray-100 min-h-screen p-4">
<div class="max-w-7xl mx-auto">
    <div class="bg-white rounded-lg shadow p-6">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">Ticket Management</h1>

        <!-- Статистика -->
        <div class="grid grid-cols-3 gap-4 mb-6">
            <div class="bg-blue-50 p-4 rounded text-center">
                <div class="text-2xl font-bold" id="today">0</div>
                <div class="text-sm text-gray-600">Today</div>
            </div>
            <div class="bg-green-50 p-4 rounded text-center">
                <div class="text-2xl font-bold" id="week">0</div>
                <div class="text-sm text-gray-600">This Week</div>
            </div>
            <div class="bg-purple-50 p-4 rounded text-center">
                <div class="text-2xl font-bold" id="month">0</div>
                <div class="text-sm text-gray-600">This Month</div>
            </div>
        </div>

        <div class="bg-gray-50 p-4 rounded mb-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <select id="status" class="border rounded p-2">
                    <option value="">All Status</option>
                    <option value="new">New</option>
                    <option value="in_progress">In Progress</option>
                    <option value="resolved">Resolved</option>
                </select>
                <input type="text" id="email" placeholder="Search email" class="border rounded p-2">
                <input type="date" id="start_date" class="border rounded p-2">
                <button onclick="loadTickets()" class="bg-blue-600 text-white rounded p-2 hover:bg-blue-700 transition">Filter</button>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full border-collapse">
                <thead>
                <tr class="bg-gray-50">
                    <th class="border p-2">ID</th>
                    <th class="border p-2">Customer</th>
                    <th class="border p-2">Subject</th>
                    <th class="border p-2">Status</th>
                    <th class="border p-2">Created</th>
                    <th class="border p-2">Actions</th>
                </tr>
                </thead>
                <tbody id="ticketsBody"></tbody>
            </table>
        </div>
    </div>
</div>

<div id="ticketModal" class="fixed inset-0 z-50 hidden">
    <div class="modal-overlay absolute inset-0"></div>
    <div class="flex items-center justify-center min-h-screen p-4">
        <div id="modalContent" class="bg-white rounded-lg shadow-xl w-full max-w-4xl modal-content">
            <!-- Заголовок с кнопкой закрытия -->
            <div class="flex justify-between items-center p-6 border-b">
                <h3 class="text-xl font-bold text-gray-800">Ticket Details</h3>
                <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600 text-2xl">
                    &times;
                </button>
            </div>

            <!-- Контент модального окна -->
            <div class="p-6">
                <div id="modalLoading" class="text-center py-8">
                    <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
                    <p class="mt-2 text-gray-600">Loading ticket details...</p>
                </div>

                <div id="modalContentInner" class="hidden">
                    <!-- Контент будет загружен сюда -->
                </div>

                <div id="modalError" class="hidden">
                    <div class="bg-red-50 text-red-800 p-4 rounded">
                        <h3 class="font-bold">Error</h3>
                        <p>Failed to load ticket details.</p>
                        <pre id="errorMessage" class="text-xs mt-2 whitespace-pre-wrap"></pre>
                    </div>
                </div>
            </div>

            <!-- Футер модального окна -->
            <div class="flex justify-end p-6 border-t">
                <button onclick="closeModal()" class="px-4 py-2 text-gray-700 hover:text-gray-900">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    let currentTicketId = null;

    function openModal(ticketId) {
        currentTicketId = ticketId;
        const modal = document.getElementById('ticketModal');
        const loading = document.getElementById('modalLoading');
        const content = document.getElementById('modalContentInner');
        const error = document.getElementById('modalError');

        loading.classList.remove('hidden');
        content.classList.add('hidden');
        error.classList.add('hidden');

        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden'; // Блокируем скролл страницы

        loadTicketDetails(ticketId);
    }

    function closeModal() {
        const modal = document.getElementById('ticketModal');
        modal.classList.add('hidden');
        document.body.style.overflow = ''; // Разблокируем скролл страницы
        currentTicketId = null;
    }

    async function loadTicketDetails(ticketId) {
        const content = document.getElementById('modalContentInner');
        const loading = document.getElementById('modalLoading');
        const error = document.getElementById('modalError');
        const errorMessage = document.getElementById('errorMessage');

        try {
            const response = await fetch(`/api/tickets/${ticketId}`);

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const result = await response.json();
            const ticket = result.data || result;

            let filesHtml = '';
            if (ticket.files && ticket.files.length > 0) {
                filesHtml = `
                    <div class="mt-6">
                        <h4 class="font-bold mb-3 text-gray-700">Attached Files (${ticket.files.length})</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    `;

                ticket.files.forEach((file, index) => {
                    // Определяем иконку по типу файла
                    let icon = '📄';
                    let previewHtml = '';
                    const ext = file.name.split('.').pop().toLowerCase();
                    const isImage = ['jpg', 'jpeg', 'png', 'gif'].includes(ext);
                    const isPdf = ext === 'pdf';

                    if (isImage) icon = '🖼️';
                    if (isPdf) icon = '📕';
                    if (['doc', 'docx'].includes(ext)) icon = '📝';

                    // Добавляем превью для изображений
                    if (isImage) {
                        previewHtml = `
                            <div class="mt-2">
                                <img src="${file.url}" alt="${file.name}"
                                     class="rounded-lg border max-w-full h-48 object-cover cursor-pointer"
                                     onclick="openImagePreview('${file.url}', '${file.name}')">
                            </div>`;
                    }

                    filesHtml += `
                        <div class="file-item file-preview bg-white p-4 rounded-lg border hover:shadow-md transition-all duration-200">
                            <div class="flex items-start">
                                <span class="text-2xl mr-3">${icon}</span>
                                <div class="flex-1 min-w-0">
                                    <p class="font-medium text-gray-800 truncate">${file.name}</p>
                                    <p class="text-sm text-gray-500 mt-1">
                                        ${getFileTypeLabel(ext)} • ${formatFileSize(file.size || 0)}
                                    </p>
                                    ${previewHtml}
                                </div>
                            </div>
                            <div class="flex space-x-2 mt-3">
                                <a href="${file.url}" target="_blank"
                                   class="flex-1 bg-blue-50 text-blue-700 hover:bg-blue-100 px-3 py-2 rounded text-sm text-center transition">
                                    <span class="flex items-center justify-center">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                        View
                                    </span>
                                </a>
                                <a href="${file.url}" download="${file.name}"
                                   class="flex-1 bg-green-50 text-green-700 hover:bg-green-100 px-3 py-2 rounded text-sm text-center transition">
                                    <span class="flex items-center justify-center">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                        </svg>
                                        Download
                                    </span>
                                </a>
                            </div>
                        </div>`;
                });

                filesHtml += '</div></div>';
            } else {
                filesHtml = `
                    <div class="mt-6 text-center py-8 border-2 border-dashed border-gray-300 rounded-lg">
                        <svg class="w-12 h-12 text-gray-400 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m-9 1V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
                        </svg>
                        <p class="text-gray-500 mt-2">No files attached to this ticket</p>
                    </div>`;
            }

            const statusColors = {
                'new': { bg: 'bg-red-100', text: 'text-red-800' },
                'in_progress': { bg: 'bg-yellow-100', text: 'text-yellow-800' },
                'resolved': { bg: 'bg-green-100', text: 'text-green-800' }
            };
            const statusClass = statusColors[ticket.status] || statusColors.new;

            content.innerHTML = `
                    <div class="space-y-6">
                        <!-- Заголовок и статус -->
                        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                            <div>
                                <h2 class="text-2xl font-bold text-gray-900">Ticket #${ticket.id}</h2>
                                <p class="text-gray-600 mt-1">${ticket.subject}</p>
                            </div>
                            <div class="flex items-center space-x-4">
                                <span class="px-4 py-2 rounded-full text-sm font-medium ${statusClass.bg} ${statusClass.text}">
                                    ${ticket.status.replace('_', ' ').toUpperCase()}
                                </span>
                                <button onclick="updateTicketStatus(${ticket.id})"
                                        class="px-4 py-2 bg-blue-100 text-blue-700 hover:bg-blue-200 rounded text-sm transition">
                                    Change Status
                                </button>
                            </div>
                        </div>

                        <!-- Информация о клиенте -->
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <h4 class="font-bold text-gray-700 mb-3">Customer Information</h4>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <p class="text-sm text-gray-500">Name</p>
                                    <p class="font-medium">${ticket.customer.name}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">Email</p>
                                    <p class="font-medium">${ticket.customer.email}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">Phone</p>
                                    <p class="font-medium">${ticket.customer.phone}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Детали тикета -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <h4 class="font-bold text-gray-700 mb-3">Message</h4>
                                <div class="bg-gray-50 p-4 rounded-lg whitespace-pre-wrap">
                                    ${ticket.message}
                                </div>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-700 mb-3">Ticket Details</h4>
                                <div class="space-y-3">
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Created:</span>
                                        <span class="font-medium">${ticket.created_at}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Last Updated:</span>
                                        <span class="font-medium">${ticket.updated_at || ticket.created_at}</span>
                                    </div>
                                    ${ticket.response_at ? `
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Response Date:</span>
                                        <span class="font-medium">${ticket.response_at}</span>
                                    </div>` : ''}
                                </div>
                            </div>
                        </div>

                        <!-- Файлы -->
                        ${filesHtml}
                    </div>
                `;

            // Показываем контент и скрываем лоадер
            loading.classList.add('hidden');
            content.classList.remove('hidden');

        } catch (error) {
            console.error('Error loading ticket details:', error);
            loading.classList.add('hidden');
            errorMessage.textContent = error.message;
            error.classList.remove('hidden');
        }
    }

    function getFileTypeLabel(ext) {
        const types = {
            'jpg': 'Image', 'jpeg': 'Image', 'png': 'Image', 'gif': 'Image',
            'pdf': 'PDF Document',
            'doc': 'Word Document', 'docx': 'Word Document',
            'txt': 'Text File'
        };
        return types[ext] || 'File';
    }

    function formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }

    function openImagePreview(url, filename) {
        window.open(url, '_blank');
    }

    async function updateTicketStatus(ticketId) {
        const newStatus = prompt('Enter new status (new, in_progress, resolved):');
        if (newStatus && ['new', 'in_progress', 'resolved'].includes(newStatus)) {
            try {
                const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
                const response = await fetch(`/api/tickets/${ticketId}/status`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ status: newStatus })
                });

                if (response.ok) {
                    alert('Status updated successfully!');
                    loadTicketDetails(ticketId); // Обновляем данные в модальном окне
                    loadTickets(); // Обновляем таблицу
                } else {
                    alert('Error updating status');
                }
            } catch (error) {
                console.error('Error updating status:', error);
                alert('Error updating status');
            }
        }
    }

    // Закрытие модального окна при клике на затемнение
    document.getElementById('ticketModal').addEventListener('click', function(e) {
        if (e.target.classList.contains('modal-overlay')) {
            closeModal();
        }
    });

    // Закрытие модального окна по клавише ESC
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && !document.getElementById('ticketModal').classList.contains('hidden')) {
            closeModal();
        }
    });

    // Остальные функции остаются без изменений
    async function loadStatistics() {
        try {
            const response = await fetch('/api/tickets/statistics');
            const result = await response.json();
            const data = result.data || result;
            document.getElementById('today').textContent = data.today;
            document.getElementById('week').textContent = data.week;
            document.getElementById('month').textContent = data.month;
        } catch (error) {
            console.error('Error loading statistics:', error);
        }
    }

    async function loadTickets() {
        const params = new URLSearchParams();
        const status = document.getElementById('status').value;
        const email = document.getElementById('email').value;
        const startDate = document.getElementById('start_date').value;

        if (status) params.append('status', status);
        if (email) params.append('email', email);
        if (startDate) params.append('start_date', startDate);

        try {
            const response = await fetch(`/api/tickets?${params}`);
            const result = await response.json();
            const tickets = result.data || result;
            renderTickets(tickets);
        } catch (error) {
            console.error('Error loading tickets:', error);
        }
    }

    function renderTickets(tickets) {
        const tbody = document.getElementById('ticketsBody');
        tbody.innerHTML = '';

        tickets.forEach(ticket => {
            const row = document.createElement('tr');
            row.className = 'hover:bg-gray-50';
            row.innerHTML = `
                    <td class="border p-2">${ticket.id}</td>
                    <td class="border p-2">
                        <div>${ticket.customer.name}</div>
                        <div class="text-sm text-gray-600">${ticket.customer.email}</div>
                    </td>
                    <td class="border p-2">${ticket.subject}</td>
                    <td class="border p-2">
                        <span class="px-2 py-1 rounded text-xs ${
                ticket.status === 'new' ? 'bg-red-100 text-red-800' :
                    ticket.status === 'in_progress' ? 'bg-yellow-100 text-yellow-800' :
                        'bg-green-100 text-green-800'
            }">${ticket.status}</span>
                    </td>
                    <td class="border p-2">${ticket.created_at}</td>
                    <td class="border p-2">
                        <button onclick="openModal(${ticket.id})"
                                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded text-sm mr-2 transition">
                            View Details
                        </button>
                        <select onchange="updateStatus(${ticket.id}, this.value)"
                                class="border rounded p-1 text-sm">
                            <option value="new" ${ticket.status === 'new' ? 'selected' : ''}>New</option>
                            <option value="in_progress" ${ticket.status === 'in_progress' ? 'selected' : ''}>In Progress</option>
                            <option value="resolved" ${ticket.status === 'resolved' ? 'selected' : ''}>Resolved</option>
                        </select>
                    </td>
                `;
            tbody.appendChild(row);
        });
    }

    async function updateStatus(ticketId, status) {
        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
            const response = await fetch(`/api/tickets/${ticketId}/status`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ status })
            });

            if (response.ok) {
                loadTickets();
            }
        } catch (error) {
            console.error('Error updating status:', error);
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        loadStatistics();
        loadTickets();
    });
</script>
</body>
</html>
