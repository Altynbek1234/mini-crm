<!DOCTYPE html>
<html>
<head>
    <title>Admin Settings</title>
    <style>
        body { font-family: Arial; padding: 20px; background: #f5f5f5; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; }
        h1 { color: #333; border-bottom: 2px solid #007bff; padding-bottom: 10px; }
        .nav { margin-bottom: 30px; }
        .nav a { margin-right: 15px; color: #007bff; text-decoration: none; }
        .nav a:hover { text-decoration: underline; }
        .card { background: #f8f9fa; padding: 20px; border-radius: 5px; margin-bottom: 20px; }
        .card h3 { margin-top: 0; color: #555; }
        .btn { background: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; }
        .btn:hover { background: #0056b3; }
        .danger { background: #dc3545; }
        .danger:hover { background: #c82333; }
    </style>
</head>
<body>
    <div class="container">
        <div class="nav">
            <a href="/admin/tickets">← Back to Tickets</a>
            <a href="/" style="float: right;">Home</a>
        </div>
        
        <h1>⚙️ Admin Settings</h1>
        <p><strong>User:</strong> {{ auth()->user()->name }} ({{ auth()->user()->email }})</p>
        <p><strong>Role:</strong> <span style="color: #dc3545; font-weight: bold;">ADMIN</span></p>
        
        <div class="card">
            <h3>📊 System Statistics</h3>
            <p>Total Users: {{ \App\Models\User::count() }}</p>
            <p>Total Customers: {{ \App\Models\Customer::count() }}</p>
            <p>Total Tickets: {{ \App\Models\Ticket::count() }}</p>
        </div>
        
        <div class="card">
            <h3>👥 User Management</h3>
            <p>Admin functions for managing users and permissions.</p>
            <button class="btn">Manage Users</button>
            <button class="btn">Manage Roles</button>
        </div>
        
        <div class="card">
            <h3>⚡ System Configuration</h3>
            <p>Configure system settings, email templates, etc.</p>
            <button class="btn">System Settings</button>
            <button class="btn">Email Templates</button>
        </div>
        
        <div class="card">
            <h3>🗑️ Danger Zone</h3>
            <p>Advanced administrative functions.</p>
            <button class="btn danger">Clear Cache</button>
            <button class="btn danger">Backup Database</button>
        </div>
        
        <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #eee;">
            <p><em>Only users with <strong>admin</strong> role can access this page.</em></p>
            <p><em>Manager role users will receive 403 Forbidden error.</em></p>
        </div>
    </div>
</body>
</html>
