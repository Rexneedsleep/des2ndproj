<?php
/**
 * Child Diagrams - Detailed breakdown of specific processes
 * Shows Level 2 DFD - decomposition of main processes
 */
?>

<div class="diagram-container">
    <h2 class="diagram-title">📈 Child Diagrams - Detailed Process Decomposition</h2>
    <p class="diagram-description">
        Detailed breakdown of specific processes from the Data Flow Diagram. Each child diagram shows 
        the sub-processes that make up larger processes, providing greater clarity on system operations.
    </p>

    <div class="info-box success">
        <div class="info-title">Level 2 Analysis</div>
        <div class="info-text">
            Child diagrams decompose Level 1 DFD processes into more granular Level 2 sub-processes, 
            showing implementation details and internal system operations.
        </div>
    </div>
</div>

<!-- Child Diagram 1: Authentication Process -->
<div class="diagram-container">
    <h3 class="card-title">🔐 Child Diagram 1: Authentication Process (3.0)</h3>
    
    <div class="canvas-wrapper">
        <svg width="1000" height="450" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <marker id="arrowhead" markerWidth="10" markerHeight="10" refX="9" refY="3" orient="auto">
                    <polygon points="0 0, 10 3, 0 6" fill="#2563eb" />
                </marker>
            </defs>

            <!-- External Entity: User -->
            <g>
                <rect x="30" y="170" width="100" height="70" class="actor-box" rx="8"/>
                <text x="80" y="208" class="actor-text">User</text>
            </g>

            <!-- Sub-Process 3.1: Validate Credentials -->
            <g>
                <rect x="200" y="160" width="100" height="80" class="process-box" rx="4"/>
                <text x="250" y="190" class="process-text" style="font-size: 14px; font-weight: 600;">3.1</text>
                <text x="250" y="208" class="process-text" style="font-size: 11px;">Validate</text>
                <text x="250" y="220" class="process-text" style="font-size: 11px;">Credentials</text>
            </g>

            <!-- Sub-Process 3.2: Check User Status -->
            <g>
                <rect x="380" y="160" width="100" height="80" class="process-box" rx="4"/>
                <text x="430" y="190" class="process-text" style="font-size: 14px; font-weight: 600;">3.2</text>
                <text x="430" y="208" class="process-text" style="font-size: 11px;">Check User</text>
                <text x="430" y="220" class="process-text" style="font-size: 11px;">Status</text>
            </g>

            <!-- Sub-Process 3.3: Generate Token -->
            <g>
                <rect x="560" y="160" width="100" height="80" class="process-box" rx="4"/>
                <text x="610" y="190" class="process-text" style="font-size: 14px; font-weight: 600;">3.3</text>
                <text x="610" y="208" class="process-text" style="font-size: 11px;">Generate</text>
                <text x="610" y="220" class="process-text" style="font-size: 11px;">Auth Token</text>
            </g>

            <!-- Sub-Process 3.4: Log Authentication -->
            <g>
                <rect x="740" y="160" width="100" height="80" class="process-box" rx="4"/>
                <text x="790" y="190" class="process-text" style="font-size: 14px; font-weight: 600;">3.4</text>
                <text x="790" y="208" class="process-text" style="font-size: 11px;">Log</text>
                <text x="790" y="220" class="process-text" style="font-size: 11px;">Auth Event</text>
            </g>

            <!-- Data Store: Users DB -->
            <g>
                <line x1="200" y1="350" x2="300" y2="350" stroke="#10b981" stroke-width="2"/>
                <line x1="200" y1="370" x2="300" y2="370" stroke="#10b981" stroke-width="2"/>
                <text x="250" y="365" class="datastore-text" style="font-size: 12px; text-anchor: middle;">D1: Users DB</text>
            </g>

            <!-- Data Store: Auth Tokens -->
            <g>
                <line x1="560" y1="350" x2="660" y2="350" stroke="#10b981" stroke-width="2"/>
                <line x1="560" y1="370" x2="660" y2="370" stroke="#10b981" stroke-width="2"/>
                <text x="610" y="365" class="datastore-text" style="font-size: 12px; text-anchor: middle;">D5: Auth Tokens</text>
            </g>

            <!-- Data Store: Audit Log -->
            <g>
                <line x1="740" y1="350" x2="840" y2="350" stroke="#10b981" stroke-width="2"/>
                <line x1="740" y1="370" x2="840" y2="370" stroke="#10b981" stroke-width="2"/>
                <text x="790" y="365" class="datastore-text" style="font-size: 12px; text-anchor: middle;">D4: Audit Log</text>
            </g>

            <!-- Flows -->
            <path d="M 130 205 L 200 205" class="flow-arrow" />
            <text x="160" y="195" class="flow-label">Username/Pass</text>

            <path d="M 300 195 L 380 195" class="flow-arrow" />
            <text x="330" y="185" class="flow-label">Credentials</text>

            <path d="M 250 240 L 250 350" class="flow-arrow" />
            <text x="260" y="295" class="flow-label" style="font-size: 11px;">Query</text>

            <path d="M 480 195 L 560 195" class="flow-arrow" />
            <text x="510" y="185" class="flow-label">Status</text>

            <path d="M 660 195 L 740 195" class="flow-arrow" />
            <text x="695" y="185" class="flow-label">Token Data</text>

            <path d="M 610 240 L 610 350" class="flow-arrow" />
            <text x="620" y="295" class="flow-label" style="font-size: 11px;">Store</text>

            <path d="M 790 240 L 790 350" class="flow-arrow" />
            <text x="800" y="295" class="flow-label" style="font-size: 11px;">Log</text>

            <path d="M 840 200 L 920 200" class="flow-arrow" stroke-dasharray="5,5" />
            <text x="870" y="190" class="flow-label">Auth Token</text>

            <!-- Return to User -->
            <g>
                <rect x="920" y="170" width="50" height="70" fill="none" stroke="#f59e0b" stroke-width="2" stroke-dasharray="5,5" rx="4"/>
                <text x="945" y="208" class="process-text" style="font-size: 10px; text-anchor: middle;">Out</text>
            </g>
        </svg>
    </div>

    <div class="grid mt-3">
        <div class="grid-item">
            <h4>3.1 - Validate Credentials</h4>
            <p>Verifies username/password combination against stored credentials. Uses secure password hashing comparison.</p>
        </div>
        <div class="grid-item">
            <h4>3.2 - Check User Status</h4>
            <p>Confirms user account is active and not blocked/suspended. Checks role and permission levels.</p>
        </div>
        <div class="grid-item">
            <h4>3.3 - Generate Auth Token</h4>
            <p>Creates JWT or session token containing user info and permissions. Sets expiration time.</p>
        </div>
        <div class="grid-item">
            <h4>3.4 - Log Auth Event</h4>
            <p>Records authentication attempt (success/failure) in audit log for security and compliance.</p>
        </div>
    </div>
</div>

<!-- Child Diagram 2: Data Processing -->
<div class="diagram-container mt-4">
    <h3 class="card-title">⚙️ Child Diagram 2: Data Processing & Validation (2.0)</h3>
    
    <div class="canvas-wrapper">
        <svg width="1000" height="420" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <marker id="arrowhead" markerWidth="10" markerHeight="10" refX="9" refY="3" orient="auto">
                    <polygon points="0 0, 10 3, 0 6" fill="#2563eb" />
                </marker>
            </defs>

            <!-- Input Process -->
            <g>
                <rect x="30" y="160" width="100" height="80" class="actor-box" rx="8"/>
                <text x="80" y="198" class="actor-text">Request</text>
                <text x="80" y="213" class="actor-text" style="font-size: 11px;">Data</text>
            </g>

            <!-- Sub-Process 2.1: Parse Input -->
            <g>
                <rect x="200" y="160" width="100" height="80" class="process-box" rx="4"/>
                <text x="250" y="190" class="process-text" style="font-size: 14px; font-weight: 600;">2.1</text>
                <text x="250" y="208" class="process-text" style="font-size: 11px;">Parse Input</text>
                <text x="250" y="220" class="process-text" style="font-size: 11px;">Data</text>
            </g>

            <!-- Sub-Process 2.2: Validate Format -->
            <g>
                <rect x="380" y="160" width="100" height="80" class="process-box" rx="4"/>
                <text x="430" y="190" class="process-text" style="font-size: 14px; font-weight: 600;">2.2</text>
                <text x="430" y="208" class="process-text" style="font-size: 11px;">Validate</text>
                <text x="430" y="220" class="process-text" style="font-size: 11px;">Format</text>
            </g>

            <!-- Sub-Process 2.3: Business Rules -->
            <g>
                <rect x="560" y="160" width="100" height="80" class="process-box" rx="4"/>
                <text x="610" y="190" class="process-text" style="font-size: 14px; font-weight: 600;">2.3</text>
                <text x="610" y="208" class="process-text" style="font-size: 11px;">Apply Business</text>
                <text x="610" y="220" class="process-text" style="font-size: 11px;">Rules</text>
            </g>

            <!-- Sub-Process 2.4: Error Handling -->
            <g>
                <rect x="740" y="160" width="100" height="80" class="process-box" rx="4"/>
                <text x="790" y="190" class="process-text" style="font-size: 14px; font-weight: 600;">2.4</text>
                <text x="790" y="208" class="process-text" style="font-size: 11px;">Handle</text>
                <text x="790" y="220" class="process-text" style="font-size: 11px;">Errors</text>
            </g>

            <!-- Data Store: Config -->
            <g>
                <line x1="380" y1="340" x2="480" y2="340" stroke="#10b981" stroke-width="2"/>
                <line x1="380" y1="360" x2="480" y2="360" stroke="#10b981" stroke-width="2"/>
                <text x="430" y="355" class="datastore-text" style="font-size: 12px; text-anchor: middle;">D3: Config</text>
            </g>

            <!-- Flows -->
            <path d="M 130 200 L 200 200" class="flow-arrow" />
            <text x="160" y="190" class="flow-label">Raw Data</text>

            <path d="M 300 200 L 380 200" class="flow-arrow" />
            <text x="330" y="190" class="flow-label">Parsed</text>

            <path d="M 430 240 L 430 340" class="flow-arrow" />
            <text x="440" y="290" class="flow-label" style="font-size: 11px;">Get Rules</text>

            <path d="M 480 200 L 560 200" class="flow-arrow" />
            <text x="510" y="190" class="flow-label">Valid</text>

            <path d="M 660 200 L 740 200" class="flow-arrow" />
            <text x="695" y="190" class="flow-label">Processed</text>

            <path d="M 840 200 L 920 200" class="flow-arrow" stroke-dasharray="5,5" />
            <text x="870" y="190" class="flow-label">Result</text>

            <!-- Output -->
            <g>
                <rect x="920" y="160" width="50" height="80" fill="none" stroke="#f59e0b" stroke-width="2" stroke-dasharray="5,5" rx="4"/>
                <text x="945" y="198" class="process-text" style="font-size: 10px; text-anchor: middle;">Out</text>
            </g>
        </svg>
    </div>

    <div class="grid mt-3">
        <div class="grid-item">
            <h4>2.1 - Parse Input Data</h4>
            <p>Converts raw input (JSON, XML, form data) into structured format for processing.</p>
        </div>
        <div class="grid-item">
            <h4>2.2 - Validate Format</h4>
            <p>Checks data types, required fields, field lengths, and format compliance.</p>
        </div>
        <div class="grid-item">
            <h4>2.3 - Apply Business Rules</h4>
            <p>Applies domain-specific business logic and rule validation specific to operations.</p>
        </div>
        <div class="grid-item">
            <h4>2.4 - Handle Errors</h4>
            <p>Manages validation errors, logs issues, and returns appropriate error messages to user.</p>
        </div>
    </div>
</div>

<!-- Child Diagram 3: Data Storage Operations -->
<div class="diagram-container mt-4">
    <h3 class="card-title">💾 Child Diagram 3: Store/Retrieve Data Operations (4.0)</h3>
    
    <div class="canvas-wrapper">
        <svg width="1000" height="420" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <marker id="arrowhead" markerWidth="10" markerHeight="10" refX="9" refY="3" orient="auto">
                    <polygon points="0 0, 10 3, 0 6" fill="#2563eb" />
                </marker>
            </defs>

            <!-- Input -->
            <g>
                <rect x="30" y="160" width="100" height="80" class="actor-box" rx="8"/>
                <text x="80" y="198" class="actor-text">Data</text>
                <text x="80" y="213" class="actor-text" style="font-size: 11px;">Input</text>
            </g>

            <!-- Sub-Process 4.1: Query Builder -->
            <g>
                <rect x="200" y="160" width="100" height="80" class="process-box" rx="4"/>
                <text x="250" y="190" class="process-text" style="font-size: 14px; font-weight: 600;">4.1</text>
                <text x="250" y="208" class="process-text" style="font-size: 11px;">Build Query</text>
                <text x="250" y="220" class="process-text" style="font-size: 11px;">Statement</text>
            </g>

            <!-- Sub-Process 4.2: Execute Query -->
            <g>
                <rect x="380" y="160" width="100" height="80" class="process-box" rx="4"/>
                <text x="430" y="190" class="process-text" style="font-size: 14px; font-weight: 600;">4.2</text>
                <text x="430" y="208" class="process-text" style="font-size: 11px;">Execute DB</text>
                <text x="430" y="220" class="process-text" style="font-size: 11px;">Query</text>
            </g>

            <!-- Sub-Process 4.3: Transform Result -->
            <g>
                <rect x="560" y="160" width="100" height="80" class="process-box" rx="4"/>
                <text x="610" y="190" class="process-text" style="font-size: 14px; font-weight: 600;">4.3</text>
                <text x="610" y="208" class="process-text" style="font-size: 11px;">Transform</text>
                <text x="610" y="220" class="process-text" style="font-size: 11px;">Result</text>
            </g>

            <!-- Sub-Process 4.4: Cache Result -->
            <g>
                <rect x="740" y="160" width="100" height="80" class="process-box" rx="4"/>
                <text x="790" y="190" class="process-text" style="font-size: 14px; font-weight: 600;">4.4</text>
                <text x="790" y="208" class="process-text" style="font-size: 11px;">Cache</text>
                <text x="790" y="220" class="process-text" style="font-size: 11px;">Result</text>
            </g>

            <!-- Data Stores -->
            <g>
                <line x1="200" y1="340" x2="300" y2="340" stroke="#10b981" stroke-width="2"/>
                <line x1="200" y1="360" x2="300" y2="360" stroke="#10b981" stroke-width="2"/>
                <text x="250" y="355" class="datastore-text" style="font-size: 12px; text-anchor: middle;">Main DB</text>
            </g>

            <g>
                <line x1="380" y1="340" x2="480" y2="340" stroke="#10b981" stroke-width="2"/>
                <line x1="380" y1="360" x2="480" y2="360" stroke="#10b981" stroke-width="2"/>
                <text x="430" y="355" class="datastore-text" style="font-size: 12px; text-anchor: middle;">Cache DB</text>
            </g>

            <g>
                <line x1="560" y1="340" x2="660" y2="340" stroke="#10b981" stroke-width="2"/>
                <line x1="560" y1="360" x2="660" y2="360" stroke="#10b981" stroke-width="2"/>
                <text x="610" y="355" class="datastore-text" style="font-size: 12px; text-anchor: middle;">D2: Trans</text>
            </g>

            <!-- Flows -->
            <path d="M 130 200 L 200 200" class="flow-arrow" />
            <text x="160" y="190" class="flow-label">Request</text>

            <path d="M 300 200 L 380 200" class="flow-arrow" />
            <text x="330" y="190" class="flow-label">SQL Query</text>

            <path d="M 250 240 L 250 340" class="flow-arrow" />
            <text x="260" y="290" class="flow-label" style="font-size: 11px;">Execute</text>

            <path d="M 480 200 L 560 200" class="flow-arrow" />
            <text x="510" y="190" class="flow-label">Raw Data</text>

            <path d="M 430 240 L 430 340" class="flow-arrow" />
            <text x="440" y="290" class="flow-label" style="font-size: 11px;">Check</text>

            <path d="M 660 200 L 740 200" class="flow-arrow" />
            <text x="695" y="190" class="flow-label">Formatted</text>

            <path d="M 790 240 L 790 340" class="flow-arrow" />
            <text x="800" y="290" class="flow-label" style="font-size: 11px;">Store</text>

            <path d="M 840 200 L 920 200" class="flow-arrow" stroke-dasharray="5,5" />
            <text x="870" y="190" class="flow-label">Result</text>

            <g>
                <rect x="920" y="160" width="50" height="80" fill="none" stroke="#f59e0b" stroke-width="2" stroke-dasharray="5,5" rx="4"/>
                <text x="945" y="198" class="process-text" style="font-size: 10px; text-anchor: middle;">Out</text>
            </g>
        </svg>
    </div>

    <div class="grid mt-3">
        <div class="grid-item">
            <h4>4.1 - Build Query</h4>
            <p>Constructs SQL or ORM queries based on parameters. Handles security (SQL injection prevention).</p>
        </div>
        <div class="grid-item">
            <h4>4.2 - Execute Query</h4>
            <p>Executes query against database. Handles connection management and transaction control.</p>
        </div>
        <div class="grid-item">
            <h4>4.3 - Transform Result</h4>
            <p>Converts database result set into application object format. Handles data type conversions.</p>
        </div>
        <div class="grid-item">
            <h4>4.4 - Cache Result</h4>
            <p>Stores frequently accessed data in cache for improved performance and reduced DB load.</p>
        </div>
    </div>
</div>
