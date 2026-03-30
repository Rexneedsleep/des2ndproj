/**
 * Requirements Analysis - Interactive Script
 * Provides interactivity and dynamic functionality
 */

document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips and interactive elements
    initializeTooltips();
    initializeSmoothScroll();
    addResponsiveMenu();
    
    // Make diagrams interactive
    makeElementsClickable();
});

/**
 * Initialize smooth scrolling
 */
function initializeSmoothScroll() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const href = this.getAttribute('href');
            if (href !== '#') {
                e.preventDefault();
                const target = document.querySelector(href);
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            }
        });
    });
}

/**
 * Initialize tooltips for diagram elements
 */
function initializeTooltips() {
    const tooltips = {
        'process-box': 'Process: System operation or transformation',
        'datastore-box': 'Data Store: Database or file repository',
        'actor-box': 'External Actor: User or external system',
        'flow-arrow': 'Data Flow: Movement of information'
    };

    Object.entries(tooltips).forEach(([className, title]) => {
        document.querySelectorAll('.' + className).forEach(element => {
            element.style.cursor = 'help';
            element.title = title;
        });
    });
}

/**
 * Make diagram elements clickable and highlight related flows
 */
function makeElementsClickable() {
    const svgElements = document.querySelectorAll('svg [class*="box"], svg [class*="arrow"]');
    
    svgElements.forEach(element => {
        element.addEventListener('mouseenter', function() {
            this.style.opacity = '0.7';
            this.style.transition = 'opacity 0.3s ease';
        });
        
        element.addEventListener('mouseleave', function() {
            this.style.opacity = '1';
        });
    });
}

/**
 * Add responsive mobile menu
 */
function addResponsiveMenu() {
    const navbar = document.querySelector('.navbar');
    const navMenu = document.querySelector('.nav-menu');
    
    // Check if mobile view needs menu toggle
    if (window.innerWidth < 768) {
        // Mobile adjustments
        navMenu.style.flexWrap = 'wrap';
    }
    
    // Handle window resize
    window.addEventListener('resize', function() {
        if (window.innerWidth < 768) {
            navMenu.style.flexWrap = 'wrap';
        } else {
            navMenu.style.flexWrap = 'nowrap';
        }
    });
}

/**
 * Export function for diagram as image
 */
function exportDiagramAsImage(diagramId) {
    const svg = document.querySelector(diagramId);
    if (!svg) return;
    
    // Note: In production, use a proper SVG to PNG conversion library
    console.log('Exporting diagram:', diagramId);
    alert('Diagram export feature would be implemented with a library like html2canvas or svg2pdf');
}

/**
 * Generate dynamic legend for current diagram
 */
function generateLegend(diagramType) {
    const legends = {
        'context': [
            { symbol: 'Circle', label: 'Main System', description: 'Core processing engine' },
            { symbol: 'Rectangle', label: 'External Actor', description: 'Users or external systems' },
            { symbol: 'Parallel Lines', label: 'Data Store', description: 'Database or repository' }
        ],
        'dfd': [
            { symbol: 'Square', label: 'Process', description: 'Transformation activity' },
            { symbol: 'Parallel Lines', label: 'Data Store', description: 'Data repository' },
            { symbol: 'Rectangle', label: 'External Entity', description: 'System boundary' }
        ]
    };
    
    return legends[diagramType] || [];
}

/**
 * Print function for documentation
 */
function printDocumentation() {
    window.print();
}

/**
 * Search within documentation
 */
function searchDocumentation(query) {
    if (!query) return;
    
    const mainContent = document.querySelector('.main-content');
    const items = mainContent.querySelectorAll('h2, h3, h4, p, li');
    
    let matches = 0;
    items.forEach(item => {
        if (item.textContent.toLowerCase().includes(query.toLowerCase())) {
            item.style.backgroundColor = '#fef3c7';
            matches++;
        }
    });
    
    console.log(`Found ${matches} matches for "${query}"`);
}

/**
 * Utility: Get SVG dimensions for responsive design
 */
function responsiveSVG() {
    const svgs = document.querySelectorAll('.canvas-wrapper svg');
    svgs.forEach(svg => {
        const parent = svg.parentElement;
        const width = parent.offsetWidth - 40;
        
        if (width < 600) {
            svg.setAttribute('width', width);
            svg.setAttribute('height', Math.round(width * 0.5));
        }
    });
}

/**
 * Initialize on page load
 */
window.addEventListener('load', function() {
    responsiveSVG();
});

/**
 * Handle window resize
 */
window.addEventListener('resize', function() {
    responsiveSVG();
});

/**
 * Add keyboard shortcuts
 */
document.addEventListener('keydown', function(event) {
    // Ctrl/Cmd + P to print
    if ((event.ctrlKey || event.metaKey) && event.key === 'p') {
        event.preventDefault();
        printDocumentation();
    }
    
    // Ctrl/Cmd + F would trigger browser find (default behavior)
});

/**
 * Export data for analysis
 */
function exportDiagramData(format = 'json') {
    const data = {
        title: 'Requirements Analysis',
        timestamp: new Date().toISOString(),
        diagrams: {
            context: 'Context Diagram - High-level system overview',
            dfd: 'Data Flow Diagram - Detailed process flows',
            child: 'Child Diagrams - Detailed process decomposition'
        },
        description: 'System requirements analysis with detailed diagrams'
    };
    
    if (format === 'json') {
        console.log(JSON.stringify(data, null, 2));
        downloadJSON(JSON.stringify(data, null, 2));
    }
}

/**
 * Download JSON file
 */
function downloadJSON(data) {
    const element = document.createElement('a');
    element.setAttribute('href', 'data:text/json;charset=utf-8,' + encodeURIComponent(data));
    element.setAttribute('download', 'diagram_analysis.json');
    element.style.display = 'none';
    document.body.appendChild(element);
    element.click();
    document.body.removeChild(element);
}

// Expose functions globally for console access
window.analyzeDiagrams = {
    exportDiagramAsImage,
    generateLegend,
    printDocumentation,
    searchDocumentation,
    exportDiagramData,
    responsiveSVG
};
