
    
    // Notification bell dropdown script

    const notifBell = document.getElementById('notificationBell');
    const notifDropdown = document.getElementById('notificationDropdown');
    const countBadge = document.getElementById('notifCount');
    const notifList = document.getElementById('notifList');
    const markAllRead = document.getElementById('markAllRead');

    if (markAllRead) {
        markAllRead.addEventListener('click', function(e) {
            e.stopPropagation();
    
            fetch('actions/mark-all-notifications-read.php', {
                method: 'POST'
            }).then(() => {
                loadNotifications();
            });
        });
    }
    
    function loadNotifications() {
        fetch('actions/fetch-admin-notifications.php')
            .then(r => r.json())
            .then(data => {
                const unread = data.filter(n => n.status === 'unread').length;
    
                countBadge.textContent = unread;
                countBadge.style.display = unread > 0 ? 'flex' : 'none';
    
                notifList.innerHTML = '';
    
                if (data.length === 0) {
                    notifList.innerHTML = '<p style="text-align:center; padding:20px;">No notifications</p>';
                    return;
                }
    
                data.forEach(notif => {
                    const item = document.createElement('div');
                    item.className = `notif-item ${notif.status}`;
    
                    item.innerHTML = `
                        <p>${notif.message}</p>
                        <small>${new Date(notif.created_at).toLocaleString()}</small>
                    `;
    
                    item.onclick = () => {
                        fetch('actions/mark-notification-read.php', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                            body: `id=${notif.id}`
                        }).then(() => {
                            if (notif.appointment_code) {
                                window.location.href =
                                    `request.php?search=${encodeURIComponent(notif.appointment_code)}&page=1`;
                            } else {
                                window.location.href = 'request.php?page=1';
                            }
                        });
                    };
    
                    notifList.appendChild(item);
                });
            })
            .catch(err => console.error('Failed to load notifications:', err));
    }
    
    notifBell.addEventListener('click', function(e) {
        e.stopPropagation();
    
        // Close account menu
        accountDropdown.classList.remove('active');
    
        notifDropdown.style.display =
            notifDropdown.style.display === 'block'
                ? 'none'
                : 'block';
    
        if (notifDropdown.style.display === 'block') {
            loadNotifications();
        }
    });
    
    document.addEventListener('click', function(e) {
        if (!notifBell.contains(e.target) && !notifDropdown.contains(e.target)) {
            notifDropdown.style.display = 'none';
        }
    });
    
    loadNotifications();
    setInterval(loadNotifications, 10000);