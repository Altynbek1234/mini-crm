<!DOCTYPE html>
<html>
<head>
    <script src="https://cdn.tailwindcss.com"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Form</title>
</head>
<body class="p-4">
    <div id="message" class="hidden mb-3 p-2 rounded text-sm"></div>
    
    <form id="feedbackForm" class="space-y-3">
        <input type="text" name="name" placeholder="Name" required class="w-full border rounded p-2">
        <input type="tel" name="phone" placeholder="Phone (+77071234567)" required class="w-full border rounded p-2">
        <input type="email" name="email" placeholder="Email" required class="w-full border rounded p-2">
        <input type="text" name="subject" placeholder="Subject" required class="w-full border rounded p-2">
        <textarea name="message" placeholder="Message" rows="3" required class="w-full border rounded p-2"></textarea>
        <button type="submit" id="submitBtn" class="w-full bg-blue-600 text-white p-2 rounded">Send</button>
    </form>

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
            
            try {
                const response = await fetch('/api/tickets', {
                    method: 'POST',
                    body: formData
                });
                
                const data = await response.json();
                
                if (response.ok) {
                    messageDiv.textContent = 'Message sent!';
                    messageDiv.className = 'bg-green-100 text-green-700 p-2 rounded text-sm';
                    form.reset();
                } else {
                    messageDiv.textContent = data.message || 'Error';
                    messageDiv.className = 'bg-red-100 text-red-700 p-2 rounded text-sm';
                }
                
                messageDiv.classList.remove('hidden');
                
            } catch (error) {
                messageDiv.textContent = 'Network error';
                messageDiv.className = 'bg-red-100 text-red-700 p-2 rounded text-sm';
                messageDiv.classList.remove('hidden');
            }
            
            submitBtn.disabled = false;
            submitBtn.textContent = 'Send';
        });
    </script>
</body>
</html>
