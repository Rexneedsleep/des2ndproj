<?php
/**
 * Quick Reference Guide
 * API Examples and Implementation Guide
 */
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quick Reference - API Examples</title>
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
    <!-- Navigation Header -->
    <header class="header">
        <div class="container">
            <h1 class="header-title">🚀 Quick Reference Guide</h1>
            <p class="header-subtitle">API Examples & Implementation Guide</p>
        </div>
    </header>

    <!-- Navigation Menu -->
    <nav class="navbar">
        <div class="container">
            <ul class="nav-menu">
                <li class="nav-item">
                    <a href="index.php" class="nav-link">← Back to Diagrams</a>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <!-- Authentication Examples -->
            <div class="card">
                <h2 class="card-title">🔐 Authentication Examples</h2>
                
                <div class="doc-list">
                    <h4>Login Request</h4>
                    <pre style="background: #f3f4f6; padding: 1rem; border-radius: 8px; overflow-x: auto;">
POST /api/v1/auth/login
Content-Type: application/json

{
  "username": "user@example.com",
  "password": "securePassword123"
}

Response (200):
{
  "success": true,
  "data": {
    "token": "eyJhbGciOiJIUzI1NiIs...",
    "expires_in": 3600,
    "user": {
      "id": 1,
      "username": "user@example.com",
      "role": "user"
    }
  }
}
                    </pre>

                    <h4>Using Authentication Token</h4>
                    <pre style="background: #f3f4f6; padding: 1rem; border-radius: 8px; overflow-x: auto;">
GET /api/v1/users/1
Authorization: Bearer eyJhbGciOiJIUzI1NiIs...

Response (200):
{
  "success": true,
  "data": {
    "id": 1,
    "username": "user@example.com",
    "email": "user@example.com",
    "created_at": "2026-03-30T10:00:00Z"
  }
}
                    </pre>
                </div>
            </div>

            <!-- User Management Examples -->
            <div class="card">
                <h2 class="card-title">👥 User Management Examples</h2>
                
                <div class="doc-list">
                    <h4>Create New User</h4>
                    <pre style="background: #f3f4f6; padding: 1rem; border-radius: 8px; overflow-x: auto;">
POST /api/v1/users
Authorization: Bearer [token]
Content-Type: application/json

{
  "username": "newuser@example.com",
  "email": "newuser@example.com",
  "password": "securePassword123",
  "role": "user"
}

Response (201):
{
  "success": true,
  "data": {
    "id": 2,
    "username": "newuser@example.com",
    "created_at": "2026-03-30T11:00:00Z"
  },
  "message": "User created successfully"
}
                    </pre>

                    <h4>Get All Users (Admin Only)</h4>
                    <pre style="background: #f3f4f6; padding: 1rem; border-radius: 8px; overflow-x: auto;">
GET /api/v1/users?page=1&per_page=20
Authorization: Bearer [admin_token]

Response (200):
{
  "success": true,
  "data": [
    {
      "id": 1,
      "username": "user1@example.com",
      "status": "active"
    },
    {
      "id": 2,
      "username": "user2@example.com",
      "status": "active"
    }
  ],
  "pagination": {
    "total": 2,
    "page": 1,
    "per_page": 20,
    "last_page": 1
  }
}
                    </pre>

                    <h4>Update User</h4>
                    <pre style="background: #f3f4f6; padding: 1rem; border-radius: 8px; overflow-x: auto;">
PUT /api/v1/users/1
Authorization: Bearer [token]
Content-Type: application/json

{
  "email": "newemail@example.com",
  "status": "active"
}

Response (200):
{
  "success": true,
  "data": {
    "id": 1,
    "username": "user@example.com",
    "email": "newemail@example.com",
    "updated_at": "2026-03-30T12:00:00Z"
  }
}
                    </pre>

                    <h4>Delete User</h4>
                    <pre style="background: #f3f4f6; padding: 1rem; border-radius: 8px; overflow-x: auto;">
DELETE /api/v1/users/1
Authorization: Bearer [admin_token]

Response (200):
{
  "success": true,
  "message": "User deleted successfully"
}
                    </pre>
                </div>
            </div>

            <!-- Data Operations Examples -->
            <div class="card">
                <h2 class="card-title">💾 Data Operations Examples</h2>
                
                <div class="doc-list">
                    <h4>Create Record</h4>
                    <pre style="background: #f3f4f6; padding: 1rem; border-radius: 8px; overflow-x: auto;">
POST /api/v1/data
Authorization: Bearer [token]
Content-Type: application/json

{
  "entity_type": "products",
  "data": {
    "name": "Product Name",
    "price": 99.99,
    "description": "Product description"
  }
}

Response (201):
{
  "success": true,
  "data": {
    "id": 123,
    "entity_type": "products",
    "data": { ... },
    "created_at": "2026-03-30T10:00:00Z"
  }
}
                    </pre>

                    <h4>Read Record</h4>
                    <pre style="background: #f3f4f6; padding: 1rem; border-radius: 8px; overflow-x: auto;">
GET /api/v1/data/products/123
Authorization: Bearer [token]

Response (200):
{
  "success": true,
  "data": {
    "id": 123,
    "name": "Product Name",
    "price": 99.99,
    "description": "Product description",
    "created_by": 1,
    "created_at": "2026-03-30T10:00:00Z"
  }
}
                    </pre>

                    <h4>Update Record</h4>
                    <pre style="background: #f3f4f6; padding: 1rem; border-radius: 8px; overflow-x: auto;">
PUT /api/v1/data/products/123
Authorization: Bearer [token]
Content-Type: application/json

{
  "price": 89.99,
  "description": "Updated description"
}

Response (200):
{
  "success": true,
  "data": {
    "id": 123,
    "name": "Product Name",
    "price": 89.99,
    "updated_at": "2026-03-30T12:00:00Z"
  }
}
                    </pre>

                    <h4>Delete Record</h4>
                    <pre style="background: #f3f4f6; padding: 1rem; border-radius: 8px; overflow-x: auto;">
DELETE /api/v1/data/products/123
Authorization: Bearer [token]

Response (200):
{
  "success": true,
  "message": "Record deleted successfully"
}
                    </pre>
                </div>
            </div>

            <!-- Error Handling Examples -->
            <div class="card">
                <h2 class="card-title">⚠️ Error Handling Examples</h2>
                
                <div class="doc-list">
                    <h4>Validation Error (400)</h4>
                    <pre style="background: #f3f4f6; padding: 1rem; border-radius: 8px; overflow-x: auto;">
{
  "success": false,
  "error": "Validation failed",
  "code": 400,
  "details": {
    "email": ["Email is required", "Email must be valid"],
    "password": ["Password must be at least 8 characters"]
  }
}
                    </pre>

                    <h4>Authentication Error (401)</h4>
                    <pre style="background: #f3f4f6; padding: 1rem; border-radius: 8px; overflow-x: auto;">
{
  "success": false,
  "error": "Unauthorized",
  "code": 401,
  "message": "Invalid or expired token"
}
                    </pre>

                    <h4>Permission Error (403)</h4>
                    <pre style="background: #f3f4f6; padding: 1rem; border-radius: 8px; overflow-x: auto;">
{
  "success": false,
  "error": "Forbidden",
  "code": 403,
  "message": "You do not have permission to perform this action"
}
                    </pre>

                    <h4>Not Found Error (404)</h4>
                    <pre style="background: #f3f4f6; padding: 1rem; border-radius: 8px; overflow-x: auto;">
{
  "success": false,
  "error": "Not Found",
  "code": 404,
  "message": "Resource not found"
}
                    </pre>

                    <h4>Server Error (500)</h4>
                    <pre style="background: #f3f4f6; padding: 1rem; border-radius: 8px; overflow-x: auto;">
{
  "success": false,
  "error": "Internal Server Error",
  "code": 500,
  "message": "An unexpected error occurred"
}
                    </pre>
                </div>
            </div>

            <!-- Implementation Tips -->
            <div class="card">
                <h2 class="card-title">💡 Implementation Tips</h2>
                
                <div class="grid">
                    <div class="grid-item">
                        <h4>Authentication</h4>
                        <ul style="margin-left: 1rem; color: #6b7280;">
                            <li>Always hash passwords with bcrypt or Argon2</li>
                            <li>Use HTTPS for all API calls</li>
                            <li>Implement token refresh mechanism</li>
                            <li>Set appropriate token expiration</li>
                            <li>Store tokens securely (httpOnly cookies)</li>
                        </ul>
                    </div>
                    <div class="grid-item">
                        <h4>Validation</h4>
                        <ul style="margin-left: 1rem; color: #6b7280;">
                            <li>Validate on both client and server</li>
                            <li>Sanitize all user inputs</li>
                            <li>Use whitelisting for allowed values</li>
                            <li>Check file types and sizes</li>
                            <li>Implement rate limiting</li>
                        </ul>
                    </div>
                    <div class="grid-item">
                        <h4>Database</h4>
                        <ul style="margin-left: 1rem; color: #6b7280;">
                            <li>Use parameterized queries</li>
                            <li>Implement proper indexing</li>
                            <li>Use transactions for critical operations</li>
                            <li>Regular backups</li>
                            <li>Monitor query performance</li>
                        </ul>
                    </div>
                    <div class="grid-item">
                        <h4>Error Handling</h4>
                        <ul style="margin-left: 1rem; color: #6b7280;">
                            <li>Always return appropriate HTTP status codes</li>
                            <li>Provide meaningful error messages</li>
                            <li>Log errors for debugging</li>
                            <li>Don't expose sensitive information</li>
                            <li>Implement global error handlers</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- JavaScript Examples -->
            <div class="card">
                <h2 class="card-title">📱 JavaScript Client Examples</h2>
                
                <div class="doc-list">
                    <h4>Fetch API - Login</h4>
                    <pre style="background: #f3f4f6; padding: 1rem; border-radius: 8px; overflow-x: auto;">
async function login(username, password) {
  try {
    const response = await fetch('/api/v1/auth/login', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json'
      },
      body: JSON.stringify({ username, password })
    });
    
    if (!response.ok) throw new Error('Login failed');
    
    const data = await response.json();
    localStorage.setItem('token', data.data.token);
    return data.data;
  } catch (error) {
    console.error('Login error:', error);
    throw error;
  }
}
                    </pre>

                    <h4>Fetch API - Get Data with Auth</h4>
                    <pre style="background: #f3f4f6; padding: 1rem; border-radius: 8px; overflow-x: auto;">
async function fetchUserData(userId) {
  const token = localStorage.getItem('token');
  
  try {
    const response = await fetch(`/api/v1/users/${userId}`, {
      method: 'GET',
      headers: {
        'Authorization': `Bearer ${token}`,
        'Content-Type': 'application/json'
      }
    });
    
    if (response.status === 401) {
      // Token expired, need to refresh
      await refreshToken();
      return fetchUserData(userId);
    }
    
    const data = await response.json();
    return data.data;
  } catch (error) {
    console.error('Fetch error:', error);
    throw error;
  }
}
                    </pre>

                    <h4>Create Record</h4>
                    <pre style="background: #f3f4f6; padding: 1rem; border-radius: 8px; overflow-x: auto;">
async function createRecord(entity_type, data) {
  const token = localStorage.getItem('token');
  
  try {
    const response = await fetch('/api/v1/data', {
      method: 'POST',
      headers: {
        'Authorization': `Bearer ${token}`,
        'Content-Type': 'application/json'
      },
      body: JSON.stringify({ entity_type, data })
    });
    
    if (!response.ok) throw new Error('Create failed');
    
    return await response.json();
  } catch (error) {
    console.error('Create error:', error);
    throw error;
  }
}
                    </pre>
                </div>
            </div>

            <!-- Status Codes Reference -->
            <div class="card">
                <h2 class="card-title">📋 HTTP Status Codes Reference</h2>
                
                <div class="doc-list">
                    <table style="width: 100%; border-collapse: collapse;">
                        <tr style="background: #f3f4f6;">
                            <th style="border: 1px solid #e5e7eb; padding: 0.75rem; text-align: left;">Code</th>
                            <th style="border: 1px solid #e5e7eb; padding: 0.75rem; text-align: left;">Meaning</th>
                            <th style="border: 1px solid #e5e7eb; padding: 0.75rem; text-align: left;">Example</th>
                        </tr>
                        <tr>
                            <td style="border: 1px solid #e5e7eb; padding: 0.75rem;">200</td>
                            <td style="border: 1px solid #e5e7eb; padding: 0.75rem;">OK - Success</td>
                            <td style="border: 1px solid #e5e7eb; padding: 0.75rem;">GET successful</td>
                        </tr>
                        <tr style="background: #f9fafb;">
                            <td style="border: 1px solid #e5e7eb; padding: 0.75rem;">201</td>
                            <td style="border: 1px solid #e5e7eb; padding: 0.75rem;">Created</td>
                            <td style="border: 1px solid #e5e7eb; padding: 0.75rem;">Resource created successfully</td>
                        </tr>
                        <tr>
                            <td style="border: 1px solid #e5e7eb; padding: 0.75rem;">400</td>
                            <td style="border: 1px solid #e5e7eb; padding: 0.75rem;">Bad Request</td>
                            <td style="border: 1px solid #e5e7eb; padding: 0.75rem;">Invalid input data</td>
                        </tr>
                        <tr style="background: #f9fafb;">
                            <td style="border: 1px solid #e5e7eb; padding: 0.75rem;">401</td>
                            <td style="border: 1px solid #e5e7eb; padding: 0.75rem;">Unauthorized</td>
                            <td style="border: 1px solid #e5e7eb; padding: 0.75rem;">Invalid or missing token</td>
                        </tr>
                        <tr>
                            <td style="border: 1px solid #e5e7eb; padding: 0.75rem;">403</td>
                            <td style="border: 1px solid #e5e7eb; padding: 0.75rem;">Forbidden</td>
                            <td style="border: 1px solid #e5e7eb; padding: 0.75rem;">Insufficient permissions</td>
                        </tr>
                        <tr style="background: #f9fafb;">
                            <td style="border: 1px solid #e5e7eb; padding: 0.75rem;">404</td>
                            <td style="border: 1px solid #e5e7eb; padding: 0.75rem;">Not Found</td>
                            <td style="border: 1px solid #e5e7eb; padding: 0.75rem;">Resource doesn't exist</td>
                        </tr>
                        <tr>
                            <td style="border: 1px solid #e5e7eb; padding: 0.75rem;">500</td>
                            <td style="border: 1px solid #e5e7eb; padding: 0.75rem;">Server Error</td>
                            <td style="border: 1px solid #e5e7eb; padding: 0.75rem;">Internal server error</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <p>&copy; 2026 Requirements Analysis System | Quick Reference Guide</p>
        </div>
    </footer>
</body>
</html>
