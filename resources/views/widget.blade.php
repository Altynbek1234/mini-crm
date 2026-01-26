<!DOCTYPE html>
<html>
<head>
    <script src="https://cdn.tailwindcss.com"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Form</title>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen p-4">
<div class="max-w-md w-full">
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-bold text-gray-800 mb-4">Send Message</h2>

        <div id="message" class="hidden p-3 mb-4 rounded text-sm"></div>

        <form id="feedbackForm">
            <div class="space-y-3">
                <div>
                    <label class="block text-gray-700 mb-1">Name *</label>
                    <input type="text" name="name" required
                           class="w-full border rounded p-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                </div>

                <div>
                    <label class="block text-gray-700 mb-1">Phone *</label>
                    <input type="tel" name="phone" placeholder="+77071234567" required
                           class="w-full border rounded p-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                </div>

                <div>
                    <label class="block text-gray-700 mb-1">Email *</label>
                    <input type="email" name="email" required
                           class="w-full border rounded p-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                </div>

                <div>
                    <label class="block text-gray-700 mb-1">Subject *</label>
                    <input type="text" name="subject" required
                           class="w-full border rounded p-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                </div>

                <div>
                    <label class="block text-gray-700 mb-1">Message *</label>
                    <textarea name="message" rows="3" required
                              class="w-full border rounded p-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"></textarea>
                </div>

                <!-- Добавленное поле для файлов -->
                <div>
                    <label class="block text-gray-700 mb-1">Attachments (optional)</label>
                    <input type="file" name="files[]" multiple
                           accept="image/*,.pdf,.doc,.docx,.txt"
                           class="w-full border rounded p-2 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                    <p class="text-xs text-gray-500 mt-1">You can upload multiple files. Accepted: images, PDF, Word, text files.</p>
                </div>

                <button type="submit" id="submitBtn"
                        class="w-full bg-blue-600 text-white p-2 rounded hover:bg-blue-700 transition disabled:opacity-50 disabled:cursor-not-allowed mt-2">
                    Send
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    const form = document.getElementById('feedbackForm');
    const messageDiv = document.getElementById('message');
    const submitBtn = document.getElementById('submitBtn');

    form.addEventListener('submit', async function(e) {
        e.preventDefault();

        submitBtn.disabled = true;
        submitBtn.textContent = 'Sending...';
        messageDiv.classList.add('hidden');

        const formData = new FormData(form);

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

        try {
            const response = await fetch('/api/tickets', {
                method: 'POST',
                body: formData,
                headers: csrfToken ? {
                    'X-CSRF-TOKEN': csrfToken
                } : {}
            });

            const data = await response.json();

            if (response.ok) {
                messageDiv.textContent = 'Message sent successfully!';
                messageDiv.className = 'bg-green-100 text-green-700 p-3 mb-4 rounded text-sm';
                form.reset();

                if (data.ticket) {
                    setTimeout(() => {
                        alert(`Ticket #${data.ticket.id} created successfully!\nWe will contact you soon.`);
                    }, 100);
                }
            } else {
                let errorMessage = data.message || 'Error sending message';
                if (data.errors) {
                    errorMessage = Object.values(data.errors).flat().join(', ');
                }
                messageDiv.textContent = errorMessage;
                messageDiv.className = 'bg-red-100 text-red-700 p-3 mb-4 rounded text-sm';
            }

            messageDiv.classList.remove('hidden');

        } catch (error) {
            console.error('Error:', error);
            messageDiv.textContent = 'Network error. Please check your connection.';
            messageDiv.className = 'bg-red-100 text-red-700 p-3 mb-4 rounded text-sm';
            messageDiv.classList.remove('hidden');
        }

        submitBtn.disabled = false;
        submitBtn.textContent = 'Send';
    });
</script>
</body>
</html>
