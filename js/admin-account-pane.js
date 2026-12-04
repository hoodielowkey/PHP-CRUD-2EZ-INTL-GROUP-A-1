// Account Pane Dropdown
    const accountDropdown = document.querySelector('.account-dropdown');
    const accountButton = document.querySelector('.account-btn');
    
    accountButton.addEventListener('click', function (e) {
        e.stopPropagation();
    
        // Close notification dropdown
        notifDropdown.style.display = 'none';
    
        accountDropdown.classList.toggle('active');
    });
    
    document.addEventListener('click', function () {
        accountDropdown.classList.remove('active');
    });