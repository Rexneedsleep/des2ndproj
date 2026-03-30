<?php
/**
 * Context Diagram - General Business Process
 * Shows the overall system and main actors/external entities
 */
?>

<div class="diagram-container">
    <h2 class="diagram-title">📍 Context Diagram</h2>
    <p class="diagram-description">
        High-level overview of the system showing how external actors interact with the main system.
        This diagram displays the primary flows of information between the system and its external entities.
    </p>

    <div class="info-box">
        <div class="info-title">Purpose</div>
        <div class="info-text">
            The context diagram is the starting point for understanding the system. It shows the system as a single process bubble with all external entities (actors) and the data flows between them.
        </div>
    </div>

    <div class="canvas-wrapper">
        <svg width="900" height="500" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <marker id="arrowhead" markerWidth="10" markerHeight="10" refX="9" refY="3" orient="auto">
                    <polygon points="0 0, 10 3, 0 6" fill="#2563eb" />
                </marker>
            </defs>

            <!-- External Actors -->
            <!-- User/Client Actor (left) -->
            <g>
                <rect x="50" y="180" width="100" height="80" class="actor-box" rx="8"/>
                <text x="100" y="215" class="actor-text">Users</text>
                <text x="100" y="235" class="actor-text" style="font-size: 12px; font-weight: normal;">(Clients)</text>
            </g>

            <!-- Admin Actor (top-left) -->
            <g>
                <rect x="50" y="40" width="100" height="80" class="actor-box" rx="8"/>
                <text x="100" y="75" class="actor-text">Administrators</text>
                <text x="100" y="95" class="actor-text" style="font-size: 12px; font-weight: normal;">(System Mgmt)</text>
            </g>

            <!-- External System (right) -->
            <g>
                <rect x="750" y="180" width="100" height="80" class="actor-box" rx="8"/>
                <text x="800" y="215" class="actor-text">External</text>
                <text x="800" y="235" class="actor-text" style="font-size: 12px; font-weight: normal;">Systems</text>
            </g>

            <!-- Main System Process -->
            <circle cx="450" cy="220" r="80" class="process-box" />
            <text x="450" y="210" class="process-text" style="font-size: 15px;">SYSTEM</text>
            <text x="450" y="230" class="process-text" style="font-size: 14px; font-weight: normal;">Core Process</text>

            <!-- Data Flows -->
            <!-- User to System -->
            <path d="M 150 200 L 370 200" class="flow-arrow" />
            <text x="250" y="190" class="flow-label">Requests</text>

            <!-- System to User -->
            <path d="M 370 240 L 150 240" class="flow-arrow" />
            <text x="250" y="260" class="flow-label">Responses</text>

            <!-- Admin to System -->
            <path d="M 150 100 L 390 160" class="flow-arrow" />
            <text x="250" y="120" class="flow-label">Configuration</text>

            <!-- System to Admin -->
            <path d="M 410 160 L 150 100" class="flow-arrow" stroke-dasharray="5,5"/>
            <text x="250" y="130" class="flow-label">Status/Reports</text>

            <!-- System to External -->
            <path d="M 530 200 L 750 200" class="flow-arrow" />
            <text x="630" y="190" class="flow-label">Data Exchange</text>

            <!-- External to System -->
            <path d="M 750 240 L 530 240" class="flow-arrow" />
            <text x="630" y="260" class="flow-label">Updates</text>

            <!-- Database representation -->
            <g>
                <rect x="420" y="340" width="60" height="40" class="datastore-box" rx="4"/>
                <text x="450" y="365" class="datastore-text" style="font-size: 12px;">Database</text>
            </g>

            <!-- Flow from System to DB -->
            <path d="M 430 300 L 450 340" class="flow-arrow" />
            <text x="435" y="320" class="flow-label" style="font-size: 11px;">Store/Read</text>
        </svg>
    </div>

    <!-- Legend -->
    <div class="legend">
        <div class="legend-item legend-actor">
            <div class="legend-box">👤</div>
            <div>
                <div class="legend-text">External Actor</div>
                <div class="legend-description">System users or external entities</div>
            </div>
        </div>
        <div class="legend-item legend-process">
            <div class="legend-box">◯</div>
            <div>
                <div class="legend-text">Main Process</div>
                <div class="legend-description">Core system functionality</div>
            </div>
        </div>
        <div class="legend-item legend-datastore">
            <div class="legend-box">▭</div>
            <div>
                <div class="legend-text">Data Store</div>
                <div class="legend-description">Database or file repository</div>
            </div>
        </div>
    </div>
</div>

<!-- Key Components -->
<div class="card">
    <h3 class="card-title">🎯 Key Components</h3>
    
    <div class="grid">
        <div class="grid-item">
            <h4>Users (Clients)</h4>
            <p>Primary actors who interact with the system to submit requests and receive responses.</p>
        </div>
        <div class="grid-item">
            <h4>Administrators</h4>
            <p>Manage system configuration, perform maintenance, and generate reports.</p>
        </div>
        <div class="grid-item">
            <h4>Core System</h4>
            <p>Central processing engine that handles all business logic and data management.</p>
        </div>
        <div class="grid-item">
            <h4>Database</h4>
            <p>Persistent data storage for user data, configurations, and system records.</p>
        </div>
        <div class="grid-item">
            <h4>External Systems</h4>
            <p>Third-party systems that exchange data with the main system for integration.</p>
        </div>
    </div>
</div>

<!-- Detailed Explanation -->
<div class="card">
    <h3 class="card-title">📖 Detailed Explanation</h3>
    
    <div class="doc-list">
        <h4>System Boundaries</h4>
        <p>The system is represented as a single circle in the center. Everything outside this circle represents external entities or systems that interact with your application.</p>
        
        <h4>Data Flows</h4>
        <ul>
            <li><strong>Requests from Users:</strong> Clients submit requests to perform various operations (create, read, update, delete).</li>
            <li><strong>Responses to Users:</strong> System returns processed data or confirmation of operations.</li>
            <li><strong>Configuration:</strong> Administrators configure system settings and parameters.</li>
            <li><strong>Status Updates:</strong> System sends status reports and system health information to administrators.</li>
            <li><strong>External Integration:</strong> Data exchange with third-party systems for enhanced functionality.</li>
        </ul>
        
        <h4>Data Storage</h4>
        <p>The database stores all persistent information including user data, transaction history, configurations, and system logs.</p>
    </div>
</div>
