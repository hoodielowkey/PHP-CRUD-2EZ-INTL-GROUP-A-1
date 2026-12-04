<!-- Right Sidebar Toggle - Small Screen-->
    <button class="right-sidebar-toggle" id="rightSidebarToggle" aria-label="Toggle right sidebar">
        <<
    </button>
    
    <!-- Right Sidebar Overlay - Mobile Only -->
    <div class="right-sidebar-overlay" id="rightSidebarOverlay"></div>
    
    <!-- Fixed Right Sidebar -->
    <aside class="right-side-bar" id="rightSideBar">
    
        <!-- Close button - Mobile Only -->
        <button class="right-sidebar-close" id="rightSidebarClose" aria-label="Close sidebar">
            &times;
        </button>
    
        <!-- Mini Calendar -->
        <div class="right-sidebar-section mini-calendar-section">
            <a href="https://bradedentalclinic.com/block-dates.php">
                <div class="mini-calendar">
            
                    <div class="mini-calendar-month">
                        <?php echo date('F Y'); ?>
                    </div>
            
                    <div class="mini-calendar-date">
                        <span class="mini-calendar-day">
                            <?php echo date('l'); ?>
                        </span>
            
                        <span class="mini-calendar-number">
                            <?php echo date('d'); ?>
                        </span>
            
                    </div>
            
                </div>
            </a>
        </div>
            
        
        <!-- Queue -->
        <div class="right-sidebar-section">
            <div class="right-sidebar-title">
                <h3>Queue</h3>
            </div>
        
            <div class="right-sidebar-content queue-content">
        
                <div class="queue-input">
                    <input
                        type="text"
                        id="queueNameInput"
                        placeholder="Enter name..."
                        autocomplete="off"
                    >
        
                    <button type="button" id="addQueueBtn" class="btn-view">
                        Add
                    </button>
                </div>
        
                <div id="queueList" class="queue-list">
                    <p class="queue-empty">No patients in queue.</p>
                </div>
        
            </div>
        </div>
    
        <!-- Announcements -->
        <div class="right-sidebar-section">
            <div class="right-sidebar-title">
                <h3>Announcements</h3>
            </div>
    
            <div class="right-sidebar-content">
                <p>No announcements.</p>
            </div>
        </div>
    
    </aside>