<!DOCTYPE html>
<html>
<head>
    <title>Manager Dashboard</title>
    <style>
        body { font-family: Arial; padding: 20px; background: #f5f5f5; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; }
        h1 { color: #333; border-bottom: 2px solid #28a745; padding-bottom: 10px; }
        .nav { margin-bottom: 30px; }
        .nav a { margin-right: 15px; color: #007bff; text-decoration: none; }
        .nav a:hover { text-decoration: underline; }
        .stats-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: #f8f9fa; padding: 20px; border-radius: 5px; text-align: center; }
        .stat-value { font-size: 32px; font-weight: bold; color: #007bff; }
        .stat-label { color: #666; margin-top: 5px; }
        .quick-actions { display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px; }
        .action-btn { background: #28a745; color: white; padding: 15px; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; }
        .action-btn:hover { background: #218838; }
        .action-btn.secondary { background: #6c757d; }
        .action-btn.secondary:hover { background: #5a6268; }
    </style>
</head>
<body>
    <div class="container">
        <div class="nav">
            <a href="/admin/tickets">← Back to Tickets</a>
            <a href="/" style="float: right;">Home</a>
        </div>
        
        <h1>📈 Manager Dashboard</h1>
        <p><strong>Manager:</strong> {{ auth()->user()->name }} ({{ auth()->user()->email }})</p>
        <p><strong>Role:</strong> <span style="color: #28a745; font-weight: bold;">MANAGER</span></p>
        
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-value" id="newTickets">0</div>
                <div class="stat-label">New Tickets</div>
            </div>
            <div class="stat-card">
                <div class="stat-value" id="inProgress">0</div>
                <div class="stat-label">In Progress</div>
            </div>
            <div class="stat-card">
                <div class="stat-value" id="resolvedToday">0</div>
                <div class="stat-label">Resolved Today</div>
            </div>
        </div>
        
        <div class="quick-actions">
            <button class="action-btn" onclick="location.href='/admin/tickets?status=new'">
                📋 View New Tickets
            </button>
            <button class="action-btn secondary" onclick="location.href='/admin/tickets?status=in_progress'">
                🔄 In Progress Tickets
            </button>
            <button class="action-btn" onclick="alert('Feature: Export reports to Excel')">
                📊 Export Reports
            </button>
            <button class="action-btn secondary" onclick="alert('Feature: View team performance')">
                👥 Team Performance
            </button>
        </div>
        
        <div style="margin-top: 30px; padding: 20px; background: #e9ecef; border-radius: 5px;">
            <h3>Manager Responsibilities:</h3>
            <ul>
                <li>Process new customer tickets</li>
                <li>Update ticket statuses</li>
                <li>Communicate with customers</li>
                <li>Monitor ticket resolution times</li>
                <li>Generate weekly reports</li>
            </ul>
        </div>
        
        <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #eee;">
            <p><em>This dashboard is accessible only to users with <strong>manager</strong> role.</em></p>
            <p><em>Admin users can access both admin settings and this dashboard.</em></p>
        </div>
    </div>

    <script>
        async function loadManagerStats() {
            try {
                const response = await fetch('/api/tickets');
                const tickets = await response.json();
                
                const newTickets = tickets.filter(t => t.status === 'new').length;
                const inProgress = tickets.filter(t => t.status === 'in_progress').length;
                
                // Today's date
                const today = new Date().toISOString().split('T')[0];
                const resolvedToday = tickets.filter(t => 
                    t.status === 'resolved' && 
                    t.response_at && 
                    t.response_at.startsWith(today)
                ).length;
                
                document.getElementById('newTickets').textContent = newTickets;
                document.getElementById('inProgress').textContent = inProgress;
                document.getElementById('resolvedToday').textContent = resolvedToday;
            } catch (error) {
                console.error('Error loading stats:', error);
            }
        }
        
        document.addEventListener('DOMContentLoaded', loadManagerStats);
    </script>
</body>
</html>
