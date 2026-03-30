# Requirements Analysis System - Technical Diagrams

## 📚 Overview

This is a comprehensive **Requirements Analysis** system that provides detailed documentation of your technical system through interactive diagrams. It includes:

1. **Context Diagram** - High-level system overview
2. **Data Flow Diagram (Level 1)** - Detailed process flows
3. **Child Diagrams (Level 2)** - Granular process decomposition
4. **Complete Documentation** - Technical specifications and guidelines

## 🎯 Features

### Interactive Diagrams
- **SVG-based diagrams** with smooth rendering
- **Color-coded elements** (Processes, Data Stores, External Entities)
- **Responsive design** that works on desktop and mobile
- **Hover effects** for better interactivity

### Documentation
- Complete system architecture overview
- Security architecture specifications
- Database schema details
- API specifications
- Performance considerations
- Testing and deployment strategies

### Technical Stack
- **Backend:** PHP (with responsive architecture)
- **Frontend:** HTML5 + CSS3 + JavaScript
- **Styling:** Custom CSS with responsive grid system
- **Diagrams:** SVG graphics with interactive elements

## 📁 Project Structure

```
des 2nd project/
├── index.php                 # Main entry point
├── config/                   # Configuration directory (for future use)
├── src/                      # Source code directory
│   ├── Database/
│   ├── Models/
│   └── Services/
├── includes/                 # PHP includes
│   ├── context_diagram.php   # Context diagram
│   ├── dfd.php              # Data flow diagram
│   ├── child_diagrams.php   # Child diagrams
│   └── documentation.php    # Technical documentation
├── assets/                   # Static assets
│   ├── styles.css           # Main stylesheet
│   └── script.js            # Interactive JavaScript
└── README.md                 # This file
```

## 🚀 Getting Started

### 1. Setup Local Server
```bash
# Option 1: Using PHP built-in server
cd c:\Users\rexes\OneDrive\Documents\des\ 2nd\ project
php -S localhost:8000

# Option 2: Using XAMPP/WAMP/MAMP
# Place project in htdocs directory and access via http://localhost/des\ 2nd\ project
```

### 2. Access the System
Open your browser and navigate to:
```
http://localhost:8000
```

### 3. Navigate Between Diagrams
Use the navigation menu to switch between:
- 📍 **Context Diagram** - Start here for overview
- 🔄 **Data Flow Diagram** - Detailed system flows
- 📈 **Child Diagrams** - Process breakdown
- 📄 **Documentation** - Technical details

## 📊 Diagram Explanations

### Context Diagram
Shows the **main system** as a single process bubble with:
- External actors (Users, Administrators, External Systems)
- Primary data flows
- System boundary definition

**Key Components:**
- Users (submit requests)
- Administrators (manage system)
- Core System (process hub)
- Database (data storage)
- External Systems (integration)

### Data Flow Diagram (Level 1)
Breaks down the context into **5 main processes**:

1. **P1.0 - Handle User Requests** - Receives and routes requests
2. **P2.0 - Process & Validate Data** - Applies business rules
3. **P3.0 - Authenticate User** - Verifies credentials
4. **P4.0 - Store/Retrieve Data** - Database operations
5. **P5.0 - External Integration** - System synchronization

**Data Stores:**
- D1: Users Database
- D2: Transactions Log
- D3: Configuration
- D4: Audit Log

### Child Diagrams (Level 2)
Detailed decomposition of specific processes:

1. **Authentication Process (3.0)**
   - Validate Credentials (3.1)
   - Check User Status (3.2)
   - Generate Auth Token (3.3)
   - Log Auth Event (3.4)

2. **Data Processing (2.0)**
   - Parse Input Data (2.1)
   - Validate Format (2.2)
   - Apply Business Rules (2.3)
   - Handle Errors (2.4)

3. **Store/Retrieve Data (4.0)**
   - Build Query (4.1)
   - Execute Query (4.2)
   - Transform Result (4.3)
   - Cache Result (4.4)

## 🛠️ Technical Details

### Database Design
| D1: Users DB | D2: Transactions | D3: Configuration |
|---|---|---|
| user_id | transaction_id | config_id |
| username | user_id | config_key |
| password_hash | operation_type | config_value |
| email | data_changed | updated_by |
| status | timestamp | updated_at |
| role | status | |

### API Structure (RESTful)
```
GET    /api/v1/users           - List users
POST   /api/v1/users           - Create user
GET    /api/v1/users/{id}      - Get user
PUT    /api/v1/users/{id}      - Update user
DELETE /api/v1/users/{id}      - Delete user

POST   /api/v1/auth/login      - Authenticate
POST   /api/v1/auth/logout     - End session
POST   /api/v1/auth/refresh    - Refresh token
```

### Security Measures
- ✅ Credential validation with secure hashing
- ✅ JWT token-based authentication
- ✅ Role-Based Access Control (RBAC)
- ✅ SQL Injection prevention (parameterized queries)
- ✅ Comprehensive audit logging
- ✅ Data encryption at rest and in transit

## 🎨 Color Legend

| Color | Element | Meaning |
|-------|---------|---------|
| 🔵 Light Blue | External Actor | Users or external systems |
| 🟨 Yellow | Process | System operations |
| 🟢 Light Green | Data Store | Database or repository |
| ➡️ Blue Arrow | Data Flow | Information movement |
| ⋯ Dashed | Optional/Return | Secondary flow |

## 🔧 Customization

### Modify Diagrams
Edit the relevant PHP files in `includes/`:
- Add new processes in `dfd.php`
- Create new child diagrams in `child_diagrams.php`
- Update documentation in `documentation.php`

### Customize Styling
Edit `assets/styles.css`:
```css
:root {
    --primary-color: #2563eb;
    --secondary-color: #1e40af;
    --accent-color: #f59e0b;
    /* ... more variables */
}
```

### Add Interactivity
Extend `assets/script.js` with new functions:
```javascript
// Add your custom functionality here
window.myCustomFunction = function() {
    // Your code
};
```

## 📖 Recommended Reading Order

1. Start with **Context Diagram** - Understand the big picture
2. Move to **Data Flow Diagram** - Learn the detailed processes
3. Review **Child Diagrams** - Understand sub-processes
4. Read **Documentation** - Get technical specifications
5. Reference **API Specifications** - For development

## 🔄 System Flow Summary

```
USER REQUEST
    ↓
[Handle User Request] (1.0)
    ↓
[Authenticate User] (3.0)
    ↓
[Process & Validate Data] (2.0)
    ↓
[Store/Retrieve Data] (4.0)
    ├→ Database Operations
    └→ Caching
    ↓
[Log Audit Events]
    ↓
RESPONSE TO USER
```

## 🐛 Troubleshooting

**Diagrams not displaying?**
- Ensure SVG support in browser
- Check browser console for errors (F12)
- Clear browser cache

**Navigation not working?**
- Verify PHP is running
- Check URL structure
- Clear browser history

**Styling issues?**
- Verify CSS file is loaded (check Network tab)
- Check for CSS caching
- Try Ctrl+Shift+R hard refresh

## 📝 Notes

- Diagrams are created using SVG for scalability
- All data flows are bidirectional unless noted with dashed lines
- Color coding helps identify component types
- Mobile responsive design included

## 🚀 Future Enhancements

- Export diagrams as PNG/PDF
- Diagram search functionality
- Interactive diagram builder
- Real-time collaboration
- Integration with project management tools
- Version history tracking

## 📞 Support

For issues or questions:
1. Check the Documentation section
2. Review diagram legends
3. Check browser console for errors
4. Verify all files are in correct directories

---

**Created:** March 30, 2026  
**System Type:** Requirements Analysis Documentation  
**Version:** 1.0  
**Status:** Active
