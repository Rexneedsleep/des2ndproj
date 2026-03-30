<?php
/**
 * Data Flow Diagram - Detailed diagram based on Context
 * Breaks down processes and shows more detailed data flows
 */
?>

<div class="diagram-container">
    <h2 class="diagram-title">🔄 Data Flow Diagram</h2>
    <p class="diagram-description">
        Detailed diagram that illustrates how data flows through the system. Shows processes, data stores, 
        and data flows derived from the context diagram with greater granularity.
    </p>

    <div class="info-box">
        <div class="info-title">Purpose</div>
        <div class="info-text">
            The DFD breaks down the single process from the context diagram into multiple processes, 
            showing how data moves between them, external entities, and data stores. This is Level 1 DFD.
        </div>
    </div>

    <div class="canvas-wrapper" style="overflow-x: auto; min-height: 600px;">
        <svg width="1100" height="550" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <marker id="arrowhead" markerWidth="10" markerHeight="10" refX="9" refY="3" orient="auto">
                    <polygon points="0 0, 10 3, 0 6" fill="#2563eb" />
                </marker>
            </defs>

            <!-- External Entities -->
            <!-- Users -->
            <g>
                <rect x="30" y="200" width="100" height="70" class="actor-box" rx="8"/>
                <text x="80" y="238" class="actor-text" style="font-size: 13px;">Users</text>
            </g>

            <!-- Administrators -->
            <g>
                <rect x="30" y="50" width="100" height="70" class="actor-box" rx="8"/>
                <text x="80" y="88" class="actor-text" style="font-size: 13px;">Admin</text>
            </g>

            <!-- External Systems -->
            <g>
                <rect x="970" y="200" width="100" height="70" class="actor-box" rx="8"/>
                <text x="1020" y="238" class="actor-text" style="font-size: 12px;">External</text>
                <text x="1020" y="253" class="actor-text" style="font-size: 12px;">Systems</text>
            </g>

            <!-- Processes -->
            <!-- Process 1: Handle User Requests -->
            <g>
                <rect x="200" y="180" width="90" height="70" class="process-box" rx="4"/>
                <text x="245" y="210" class="process-text" style="font-size: 14px; font-weight: 600;">1.0</text>
                <text x="245" y="228" class="process-text" style="font-size: 11px;">Handle User</text>
                <text x="245" y="240" class="process-text" style="font-size: 11px;">Requests</text>
            </g>

            <!-- Process 2: Process Data -->
            <g>
                <rect x="380" y="180" width="90" height="70" class="process-box" rx="4"/>
                <text x="425" y="210" class="process-text" style="font-size: 14px; font-weight: 600;">2.0</text>
                <text x="425" y="228" class="process-text" style="font-size: 11px;">Process &</text>
                <text x="425" y="240" class="process-text" style="font-size: 11px;">Validate Data</text>
            </g>

            <!-- Process 3: Authentication -->
            <g>
                <rect x="200" y="50" width="90" height="70" class="process-box" rx="4"/>
                <text x="245" y="80" class="process-text" style="font-size: 14px; font-weight: 600;">3.0</text>
                <text x="245" y="98" class="process-text" style="font-size: 11px;">Authenticate</text>
                <text x="245" y="110" class="process-text" style="font-size: 11px;">User</text>
            </g>

            <!-- Process 4: Store/Retrieve Data -->
            <g>
                <rect x="560" y="180" width="90" height="70" class="process-box" rx="4"/>
                <text x="605" y="210" class="process-text" style="font-size: 14px; font-weight: 600;">4.0</text>
                <text x="605" y="228" class="process-text" style="font-size: 11px;">Store/Retrieve</text>
                <text x="605" y="240" class="process-text" style="font-size: 11px;">Data</text>
            </g>

            <!-- Process 5: System Integration -->
            <g>
                <rect x="740" y="180" width="90" height="70" class="process-box" rx="4"/>
                <text x="785" y="210" class="process-text" style="font-size: 14px; font-weight: 600;">5.0</text>
                <text x="785" y="228" class="process-text" style="font-size: 11px;">External</text>
                <text x="785" y="240" class="process-text" style="font-size: 11px;">Integration</text>
            </g>

            <!-- Data Stores -->
            <!-- User Database -->
            <g>
                <line x1="200" y1="380" x2="280" y2="380" stroke="#10b981" stroke-width="2"/>
                <line x1="200" y1="400" x2="280" y2="400" stroke="#10b981" stroke-width="2"/>
                <text x="240" y="395" class="datastore-text" style="font-size: 12px; text-anchor: middle;">D1: Users DB</text>
            </g>

            <!-- Transaction Database -->
            <g>
                <line x1="360" y1="380" x2="440" y2="380" stroke="#10b981" stroke-width="2"/>
                <line x1="360" y1="400" x2="440" y2="400" stroke="#10b981" stroke-width="2"/>
                <text x="400" y="395" class="datastore-text" style="font-size: 12px; text-anchor: middle;">D2: Transactions</text>
            </g>

            <!-- Configuration Database -->
            <g>
                <line x1="520" y1="380" x2="600" y2="380" stroke="#10b981" stroke-width="2"/>
                <line x1="520" y1="400" x2="600" y2="400" stroke="#10b981" stroke-width="2"/>
                <text x="560" y="395" class="datastore-text" style="font-size: 12px; text-anchor: middle;">D3: Config</text>
            </g>

            <!-- Audit Log -->
            <g>
                <line x1="680" y1="380" x2="760" y2="380" stroke="#10b981" stroke-width="2"/>
                <line x1="680" y1="400" x2="760" y2="400" stroke="#10b981" stroke-width="2"/>
                <text x="720" y="395" class="datastore-text" style="font-size: 12px; text-anchor: middle;">D4: Audit Log</text>
            </g>

            <!-- Data Flows -->
            <!-- User input to P1 -->
            <path d="M 130 220 L 200 220" class="flow-arrow" />
            <text x="160" y="210" class="flow-label">Request</text>

            <!-- P1 to P3 (Authentication) -->
            <path d="M 245 180 L 245 120" class="flow-arrow" />
            <text x="255" y="150" class="flow-label" style="font-size: 11px;">Credentials</text>

            <!-- P3 to P1 (Auth response) -->
            <path d="M 200 85 L 150 85 L 150 210 L 200 210" class="flow-arrow" stroke-dasharray="5,5" />
            <text x="165" y="145" class="flow-label" style="font-size: 11px;">Token</text>

            <!-- P1 to P2 -->
            <path d="M 290 215 L 380 215" class="flow-arrow" />
            <text x="330" y="205" class="flow-label">Data</text>

            <!-- P2 to P4 -->
            <path d="M 470 215 L 560 215" class="flow-arrow" />
            <text x="510" y="205" class="flow-label">Validated</text>

            <!-- P4 to D1 -->
            <path d="M 590 250 L 240 380" class="flow-arrow" />
            <text x="400" y="310" class="flow-label" style="font-size: 11px;">Read/Write</text>

            <!-- P4 to D2 -->
            <path d="M 600 250 L 400 380" class="flow-arrow" />
            <text x="480" y="310" class="flow-label" style="font-size: 11px;">Log</text>

            <!-- Admin to P3 -->
            <path d="M 130 85 L 200 85" class="flow-arrow" />
            <text x="160" y="75" class="flow-label" style="font-size: 11px;">Config</text>

            <!-- P3 to D3 -->
            <path d="M 270 85 L 560 385" class="flow-arrow" />
            <text x="400" y="230" class="flow-label" style="font-size: 11px;">Get Config</text>

            <!-- P4 to P5 -->
            <path d="M 650 215 L 740 215" class="flow-arrow" />
            <text x="690" y="205" class="flow-label">Sync</text>

            <!-- P5 to External -->
            <path d="M 830 215 L 970 215" class="flow-arrow" />
            <text x="895" y="205" class="flow-label">Data</text>

            <!-- External to P5 -->
            <path d="M 970 235 L 830 235" class="flow-arrow" />
            <text x="895" y="255" class="flow-label">Response</text>

            <!-- P4 to D4 (Audit) -->
            <path d="M 640 250 L 720 380" class="flow-arrow" />
            <text x="675" y="310" class="flow-label" style="font-size: 11px;">Audit</text>

            <!-- Response to User -->
            <path d="M 290 240 L 130 240" class="flow-arrow" stroke-dasharray="5,5" />
            <text x="200" y="260" class="flow-label">Response</text>
        </svg>
    </div>

    <!-- Legend -->
    <div class="legend">
        <div class="legend-item legend-process">
            <div class="legend-box">◻</div>
            <div>
                <div class="legend-text">Process</div>
                <div class="legend-description">System operations and transformations</div>
            </div>
        </div>
        <div class="legend-item legend-datastore">
            <div class="legend-box">▬</div>
            <div>
                <div class="legend-text">Data Store</div>
                <div class="legend-description">Databases or file systems</div>
            </div>
        </div>
        <div class="legend-item legend-actor">
            <div class="legend-box">▭</div>
            <div>
                <div class="legend-text">External Entity</div>
                <div class="legend-description">Users or external systems</div>
            </div>
        </div>
    </div>
</div>

<!-- Process Descriptions -->
<div class="card">
    <h3 class="card-title">🔍 Process Details</h3>
    
    <div class="grid">
        <div class="grid-item">
            <h4>1.0 Handle User Requests</h4>
            <p>Receives and validates incoming requests from users. Routes requests to appropriate processes based on request type.</p>
        </div>
        <div class="grid-item">
            <h4>2.0 Process & Validate Data</h4>
            <p>Processes incoming data according to business rules. Validates data integrity and format.</p>
        </div>
        <div class="grid-item">
            <h4>3.0 Authenticate User</h4>
            <p>Verifies user credentials and generates authentication tokens. Checks user permissions and roles.</p>
        </div>
        <div class="grid-item">
            <h4>4.0 Store/Retrieve Data</h4>
            <p>Manages all database operations including creating, reading, updating, and deleting records.</p>
        </div>
        <div class="grid-item">
            <h4>5.0 External Integration</h4>
            <p>Handles data synchronization and integration with external systems and APIs.</p>
        </div>
    </div>
</div>

<!-- Data Store Descriptions -->
<div class="card">
    <h3 class="card-title">💾 Data Stores</h3>
    
    <div class="grid">
        <div class="grid-item">
            <h4>D1: Users Database</h4>
            <p>Stores user account information, credentials (hashed), profile data, and user settings.</p>
        </div>
        <div class="grid-item">
            <h4>D2: Transactions</h4>
            <p>Records all transactions, operations, and business logic executions for tracking and reporting.</p>
        </div>
        <div class="grid-item">
            <h4>D3: Configuration</h4>
            <p>Stores system configuration, parameters, and administrative settings.</p>
        </div>
        <div class="grid-item">
            <h4>D4: Audit Log</h4>
            <p>Maintains audit trail of all system operations for compliance and security purposes.</p>
        </div>
    </div>
</div>

<!-- Data Flow Documentation -->
<div class="card">
    <h3 class="card-title">📋 Key Data Flows</h3>
    
    <div class="doc-list">
        <h4>Request Processing Flow</h4>
        <ol>
            <li>User submits request → Received by Handle User Requests (1.0)</li>
            <li>Request routed to Authenticate User (3.0) for verification</li>
            <li>Validated request sent to Process & Validate Data (2.0)</li>
            <li>Processed data stored/retrieved via Store/Retrieve Data (4.0)</li>
            <li>Response returned to user with operation status</li>
        </ol>

        <h4>Data Storage Operations</h4>
        <ul>
            <li><strong>Read Operations:</strong> Retrieve data from respective data stores (Users DB, Transactions, etc.)</li>
            <li><strong>Write Operations:</strong> Insert or update records in data stores</li>
            <li><strong>Audit Logging:</strong> All operations recorded in Audit Log for security and compliance</li>
        </ul>

        <h4>External Integration</h4>
        <ul>
            <li>System synchronizes data with external systems through dedicated integration process</li>
            <li>Bi-directional data exchange with error handling and retry logic</li>
        </ul>
    </div>
</div>
