// Search Page JavaScript
document.addEventListener('DOMContentLoaded', function() {
    // Sample search data
    const searchData = [
        {
            id: 1,
            title: 'Cyber Security Basics',
            description: 'Learn the fundamentals of cyber security and protection techniques.',
            type: 'course',
            category: 'cyber',
            difficulty: 'beginner',
            price: 'free',
            rating: 4.8,
            students: 1250,
            duration: '2 hours'
        },
        {
            id: 2,
            title: 'Advanced Network Security',
            description: 'Deep dive into network security protocols and threat prevention.',
            type: 'course',
            category: 'cyber',
            difficulty: 'advanced',
            price: 'paid',
            rating: 4.9,
            students: 890,
            duration: '8 hours'
        },
        {
            id: 3,
            title: 'AWS Cloud Tutorial',
            description: 'Step-by-step guide to Amazon Web Services cloud platform.',
            type: 'tutorial',
            category: 'cloud',
            difficulty: 'intermediate',
            price: 'free',
            rating: 4.7,
            students: 2100,
            duration: '3 hours'
        },
        {
            id: 4,
            title: 'Database Design Patterns',
            description: 'Learn essential database design patterns and best practices.',
            type: 'book',
            category: 'database',
            difficulty: 'intermediate',
            price: 'paid',
            rating: 4.6,
            students: 750,
            duration: '5 hours'
        },
        {
            id: 5,
            title: 'Network Infrastructure Setup',
            description: 'Video tutorial on setting up network infrastructure from scratch.',
            type: 'video',
            category: 'network',
            difficulty: 'beginner',
            price: 'free',
            rating: 4.5,
            students: 1800,
            duration: '1.5 hours'
        },
        {
            id: 6,
            title: 'IT Support Fundamentals',
            description: 'Comprehensive guide to IT support and troubleshooting.',
            type: 'article',
            category: 'it',
            difficulty: 'beginner',
            price: 'free',
            rating: 4.4,
            students: 3200,
            duration: '1 hour'
        },
        {
            id: 7,
            title: 'Computer Hardware Repair',
            description: 'Learn how to diagnose and repair common computer hardware issues.',
            type: 'tutorial',
            category: 'maintenance',
            difficulty: 'intermediate',
            price: 'paid',
            rating: 4.7,
            students: 950,
            duration: '4 hours'
        },
        {
            id: 8,
            title: 'Cloud Security Best Practices',
            description: 'Essential security practices for cloud computing environments.',
            type: 'article',
            category: 'cloud',
            difficulty: 'advanced',
            price: 'free',
            rating: 4.8,
            students: 1100,
            duration: '45 mins'
        }
    ];

    // DOM Elements
    const searchInput = document.getElementById('searchInput');
    const searchButton = document.getElementById('searchButton');
    const filterCategory = document.getElementById('filterCategory');
    const categoryCheckboxes = document.querySelectorAll('.filter-options input[type="checkbox"]');
    const contentTypeCheckboxes = document.querySelectorAll('.filter-options input[type="checkbox"][value="course"], input[type="checkbox"][value="tutorial"], input[type="checkbox"][value="video"], input[type="checkbox"][value="book"], input[type="checkbox"][value="article"]');
    const difficultyCheckboxes = document.querySelectorAll('.filter-options input[type="checkbox"][value="beginner"], input[type="checkbox"][value="intermediate"], input[type="checkbox"][value="advanced"]');
    const priceRadios = document.querySelectorAll('input[name="price"]');
    const applyFiltersButton = document.getElementById('applyFilters');
    const clearFiltersButton = document.getElementById('clearFilters');
    const searchResultsGrid = document.getElementById('searchResults');
    const resultsCount = document.getElementById('resultsCount');
    const resultsTitle = document.getElementById('resultsTitle');
    const loadingSpinner = document.getElementById('loadingSpinner');
    const noResults = document.getElementById('noResults');
    const pagination = document.getElementById('pagination');
    const tags = document.querySelectorAll('.tag');

    // State variables
    let currentSearchTerm = '';
    let currentPage = 1;
    const resultsPerPage = 6;
    let filteredResults = [];

    // Initialize
    showLoading();
    setTimeout(() => {
        performSearch('');
    }, 1000);

    // Search functionality
    searchButton.addEventListener('click', performSearchAction);
    searchInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            performSearchAction();
        }
    });

    function performSearchAction() {
        currentSearchTerm = searchInput.value.trim();
        showLoading();
        setTimeout(() => {
            performSearch(currentSearchTerm);
        }, 500);
    }

    // Tag search
    tags.forEach(tag => {
        tag.addEventListener('click', function() {
            const searchTerm = this.dataset.search;
            searchInput.value = searchTerm;
            performSearchAction();
        });
    });

    // Filter functionality
    applyFiltersButton.addEventListener('click', applyFilters);
    clearFiltersButton.addEventListener('click', clearFilters);

    // Perform search
    function performSearch(searchTerm) {
        filteredResults = searchData.filter(item => {
            // Text search
            const matchesSearch = !searchTerm || 
                item.title.toLowerCase().includes(searchTerm.toLowerCase()) ||
                item.description.toLowerCase().includes(searchTerm.toLowerCase());
            
            // Category filter
            const selectedCategories = Array.from(categoryCheckboxes)
                .filter(cb => cb.checked)
                .map(cb => cb.value);
            const matchesCategory = selectedCategories.includes(item.category);
            
            // Content type filter
            const selectedContentTypes = Array.from(contentTypeCheckboxes)
                .filter(cb => cb.checked)
                .map(cb => cb.value);
            const matchesContentType = selectedContentTypes.includes(item.type);
            
            // Difficulty filter
            const selectedDifficulties = Array.from(difficultyCheckboxes)
                .filter(cb => cb.checked)
                .map(cb => cb.value);
            const matchesDifficulty = selectedDifficulties.includes(item.difficulty);
            
            // Price filter
            const selectedPrice = document.querySelector('input[name="price"]:checked').value;
            const matchesPrice = selectedPrice === 'all' || 
                (selectedPrice === 'free' && item.price === 'free') ||
                (selectedPrice === 'paid' && item.price === 'paid');
            
            return matchesSearch && matchesCategory && matchesContentType && 
                   matchesDifficulty && matchesPrice;
        });
        
        updateResults();
    }

    // Apply filters
    function applyFilters() {
        performSearch(currentSearchTerm);
    }

    // Clear filters
    function clearFilters() {
        categoryCheckboxes.forEach(cb => cb.checked = true);
        contentTypeCheckboxes.forEach(cb => cb.checked = true);
        difficultyCheckboxes.forEach(cb => cb.checked = true);
        document.querySelector('input[name="price"][value="all"]').checked = true;
        performSearch(currentSearchTerm);
    }

    // Update results display
    function updateResults() {
        const startIndex = (currentPage - 1) * resultsPerPage;
        const endIndex = startIndex + resultsPerPage;
        const pageResults = filteredResults.slice(startIndex, endIndex);
        
        // Update counts
        resultsCount.textContent = filteredResults.length;
        resultsTitle.textContent = currentSearchTerm ? 
            `Search Results for "${currentSearchTerm}"` : 
            'All Learning Resources';
        
        // Hide loading
        hideLoading();
        
        // Show/hide no results message
        if (filteredResults.length === 0) {
            noResults.style.display = 'block';
            searchResultsGrid.style.display = 'none';
            pagination.style.display = 'none';
            return;
        }
        
        noResults.style.display = 'none';
        searchResultsGrid.style.display = 'grid';
        pagination.style.display = 'flex';
        
        // Render results
        searchResultsGrid.innerHTML = '';
        pageResults.forEach(result => {
            const resultCard = createResultCard(result);
            searchResultsGrid.appendChild(resultCard);
        });
        
        // Render pagination
        renderPagination();
    }

    // Create result card
    function createResultCard(result) {
        const card = document.createElement('div');
        card.className = 'result-card';
        
        const typeClass = result.type === 'course' ? 'course' :
                         result.type === 'tutorial' ? 'tutorial' :
                         result.type === 'video' ? 'video' :
                         result.type === 'book' ? 'book' : 'article';
        
        const priceBadge = result.price === 'free' ? 
            '<span class="price-badge free">Free</span>' : 
            '<span class="price-badge paid">Paid</span>';
        
        card.innerHTML = `
            <div class="result-type ${typeClass}">${result.type.charAt(0).toUpperCase() + result.type.slice(1)}</div>
            <div class="result-content">
                <h3>${result.title}</h3>
                <p>${result.description}</p>
                <div class="result-meta">
                    <span><i class="fas fa-clock"></i> ${result.duration}</span>
                    <span><i class="fas fa-users"></i> ${result.students.toLocaleString()} students</span>
                    <span><i class="fas fa-star"></i> ${result.rating}</span>
                </div>
                <div class="result-actions">
                    ${priceBadge}
                    <button class="btn btn-outline view-btn" data-id="${result.id}">View Details</button>
                </div>
            </div>
        `;
        
        // Add event listener to view button
        card.querySelector('.view-btn').addEventListener('click', function() {
            const id = this.dataset.id;
            viewResource(id);
        });
        
        return card;
    }

    // View resource details
    function viewResource(id) {
        const resource = searchData.find(item => item.id == id);
        if (resource) {
            alert(`Viewing: ${resource.title}\n\n${resource.description}\n\nType: ${resource.type}\nDifficulty: ${resource.difficulty}\nPrice: ${resource.price}`);
        }
    }

    // Render pagination
    function renderPagination() {
        const totalPages = Math.ceil(filteredResults.length / resultsPerPage);
        
        if (totalPages <= 1) {
            pagination.style.display = 'none';
            return;
        }
        
        pagination.innerHTML = '';
        
        // Previous button
        if (currentPage > 1) {
            const prevButton = document.createElement('button');
            prevButton.innerHTML = '<i class="fas fa-chevron-left"></i>';
            prevButton.addEventListener('click', () => {
                currentPage--;
                updateResults();
            });
            pagination.appendChild(prevButton);
        }
        
        // Page numbers
        for (let i = 1; i <= totalPages; i++) {
            const pageButton = document.createElement('button');
            pageButton.textContent = i;
            if (i === currentPage) {
                pageButton.classList.add('active');
            }
            pageButton.addEventListener('click', () => {
                currentPage = i;
                updateResults();
            });
            pagination.appendChild(pageButton);
        }
        
        // Next button
        if (currentPage < totalPages) {
            const nextButton = document.createElement('button');
            nextButton.innerHTML = '<i class="fas fa-chevron-right"></i>';
            nextButton.addEventListener('click', () => {
                currentPage++;
                updateResults();
            });
            pagination.appendChild(nextButton);
        }
    }

    // Loading functions
    function showLoading() {
        loadingSpinner.style.display = 'block';
        searchResultsGrid.style.display = 'none';
        noResults.style.display = 'none';
        pagination.style.display = 'none';
    }

    function hideLoading() {
        loadingSpinner.style.display = 'none';
    }
});