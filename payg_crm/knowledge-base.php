<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Knowledge Base - PayG CRM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .article-card {
            transition: all 0.3s ease;
            cursor: pointer;
        }
        .article-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }
        .category-badge {
            transition: all 0.3s ease;
        }
        .category-badge:hover {
            transform: scale(1.05);
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg border-b-4 border-indigo-500">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="/dashboard.php" class="flex items-center space-x-3">
                        <i class="fas fa-arrow-left text-indigo-600"></i>
                        <span class="text-gray-700 font-semibold">Back to Dashboard</span>
                    </a>
                </div>
                <div class="flex items-center space-x-6">
                    <button onclick="window.location.href='/new-article.php'" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                        <i class="fas fa-plus mr-2"></i>New Article
                    </button>
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-user-circle text-2xl text-gray-600"></i>
                        <span id="agentName" class="text-gray-700 font-medium">Agent</span>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 py-8">
        <!-- Header -->
        <div class="mb-8 text-center">
            <h1 class="text-4xl font-bold text-gray-800 mb-3">
                <i class="fas fa-book text-indigo-600 mr-3"></i>
                Knowledge Base
            </h1>
            <p class="text-gray-600 text-lg">Find answers to common questions and support articles</p>
        </div>

        <!-- Search Bar -->
        <div class="max-w-3xl mx-auto mb-8">
            <div class="flex space-x-4">
                <div class="flex-1 relative">
                    <i class="fas fa-search absolute left-4 top-4 text-gray-400"></i>
                    <input type="text" id="searchQuery" placeholder="Search articles, topics, or keywords..."
                        class="w-full pl-12 pr-4 py-4 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent text-lg">
                </div>
                <button onclick="searchArticles()" class="px-8 py-4 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-lg hover:from-indigo-700 hover:to-purple-700 font-semibold">
                    Search
                </button>
            </div>
        </div>

        <!-- Categories -->
        <div class="mb-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-4">Browse by Category</h2>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
                <div onclick="filterByCategory('all')" class="category-badge bg-white p-4 rounded-lg shadow-md text-center cursor-pointer hover:shadow-lg" id="cat-all">
                    <i class="fas fa-th-large text-3xl text-gray-600 mb-2"></i>
                    <div class="font-semibold text-gray-800">All Articles</div>
                    <div class="text-sm text-gray-500" id="count-all">Loading...</div>
                </div>
                <div onclick="filterByCategory('getting_started')" class="category-badge bg-white p-4 rounded-lg shadow-md text-center cursor-pointer hover:shadow-lg" id="cat-getting_started">
                    <i class="fas fa-rocket text-3xl text-blue-600 mb-2"></i>
                    <div class="font-semibold text-gray-800">Getting Started</div>
                    <div class="text-sm text-gray-500" id="count-getting_started">0</div>
                </div>
                <div onclick="filterByCategory('api')" class="category-badge bg-white p-4 rounded-lg shadow-md text-center cursor-pointer hover:shadow-lg" id="cat-api">
                    <i class="fas fa-code text-3xl text-purple-600 mb-2"></i>
                    <div class="font-semibold text-gray-800">API & Integration</div>
                    <div class="text-sm text-gray-500" id="count-api">0</div>
                </div>
                <div onclick="filterByCategory('billing')" class="category-badge bg-white p-4 rounded-lg shadow-md text-center cursor-pointer hover:shadow-lg" id="cat-billing">
                    <i class="fas fa-credit-card text-3xl text-green-600 mb-2"></i>
                    <div class="font-semibold text-gray-800">Billing & Plans</div>
                    <div class="text-sm text-gray-500" id="count-billing">0</div>
                </div>
                <div onclick="filterByCategory('support')" class="category-badge bg-white p-4 rounded-lg shadow-md text-center cursor-pointer hover:shadow-lg" id="cat-support">
                    <i class="fas fa-life-ring text-3xl text-orange-600 mb-2"></i>
                    <div class="font-semibold text-gray-800">Support</div>
                    <div class="text-sm text-gray-500" id="count-support">0</div>
                </div>
                <div onclick="filterByCategory('troubleshooting')" class="category-badge bg-white p-4 rounded-lg shadow-md text-center cursor-pointer hover:shadow-lg" id="cat-troubleshooting">
                    <i class="fas fa-tools text-3xl text-red-600 mb-2"></i>
                    <div class="font-semibold text-gray-800">Troubleshooting</div>
                    <div class="text-sm text-gray-500" id="count-troubleshooting">0</div>
                </div>
            </div>
        </div>

        <!-- Popular Articles -->
        <div class="mb-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-4">
                <i class="fas fa-fire text-orange-500 mr-2"></i>
                Popular Articles
            </h2>
            <div id="popularArticles" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Popular articles will be loaded here -->
            </div>
        </div>

        <!-- All Articles -->
        <div>
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-2xl font-bold text-gray-800">
                    <span id="categoryTitle">All Articles</span>
                    <span id="articleCount" class="text-indigo-600"></span>
                </h2>
                <select id="sortBy" onchange="sortArticles()" class="px-4 py-2 border border-gray-300 rounded-lg">
                    <option value="date">Most Recent</option>
                    <option value="views">Most Viewed</option>
                    <option value="title">Alphabetical</option>
                    <option value="helpful">Most Helpful</option>
                </select>
            </div>
            <div id="articlesContainer" class="space-y-4">
                <!-- Articles will be loaded here -->
            </div>
        </div>
    </div>

    <!-- Article Modal -->
    <div id="articleModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-lg shadow-xl max-w-4xl w-full max-h-[90vh] overflow-y-auto">
            <div class="sticky top-0 bg-white border-b p-6 flex justify-between items-start">
                <div class="flex-1">
                    <h2 id="modalTitle" class="text-2xl font-bold text-gray-800 mb-2"></h2>
                    <div class="flex items-center space-x-4 text-sm text-gray-600">
                        <span id="modalCategory"></span>
                        <span id="modalDate"></span>
                        <span id="modalViews"></span>
                    </div>
                </div>
                <button onclick="closeArticleModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-2xl"></i>
                </button>
            </div>
            <div id="modalContent" class="p-6 prose max-w-none">
                <!-- Article content will be loaded here -->
            </div>
            <div class="border-t p-6">
                <div class="mb-4">
                    <p class="text-gray-700 font-semibold mb-2">Was this article helpful?</p>
                    <div class="flex space-x-4">
                        <button onclick="rateArticle(true)" class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                            <i class="fas fa-thumbs-up mr-2"></i>Yes
                        </button>
                        <button onclick="rateArticle(false)" class="px-6 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                            <i class="fas fa-thumbs-down mr-2"></i>No
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Chat Widget -->
    <script src="/chat-widget.js"></script>

    <script>
        let allArticles = [];
        let currentCategory = 'all';

        // Load agent info
        const agentData = JSON.parse(localStorage.getItem('agent') || '{"name":"Agent"}');
        document.getElementById('agentName').textContent = agentData.name;

        // Load articles on page load
        window.addEventListener('DOMContentLoaded', function() {
            loadArticles();
        });

        async function loadArticles() {
            try {
                const data = await apiFetch('kb/articles');

                if (data.success) {
                    allArticles = data.articles;
                    updateCategoryCounts(allArticles);
                    displayPopularArticles(allArticles);
                    displayArticles(allArticles);
                }
            } catch (error) {
                console.error('Error loading articles:', error);
            }
        }

        function updateCategoryCounts(articles) {
            const counts = {
                all: articles.length,
                getting_started: 0,
                api: 0,
                billing: 0,
                support: 0,
                troubleshooting: 0
            };

            articles.forEach(article => {
                const category = article.category.slug;
                if (counts.hasOwnProperty(category)) {
                    counts[category]++;
                }
            });

            Object.keys(counts).forEach(category => {
                const element = document.getElementById(`count-${category}`);
                if (element) {
                    element.textContent = `${counts[category]} articles`;
                }
            });
        }

        function displayPopularArticles(articles) {
            const popular = articles
                .sort((a, b) => b.view_count - a.view_count)
                .slice(0, 4);

            document.getElementById('popularArticles').innerHTML = popular.map(article => `
                <div class="article-card bg-white p-4 rounded-lg shadow-md" onclick="viewArticle(${article.id})">
                    <div class="flex items-start space-x-3">
                        <i class="fas fa-fire text-orange-500 text-2xl"></i>
                        <div class="flex-1">
                            <h3 class="font-semibold text-gray-800 mb-1">${article.title}</h3>
                            <p class="text-sm text-gray-600 mb-2">${article.excerpt}</p>
                            <div class="flex items-center space-x-4 text-xs text-gray-500">
                                <span><i class="fas fa-eye mr-1"></i>${article.view_count} views</span>
                                <span><i class="fas fa-thumbs-up mr-1"></i>${article.helpful_count} helpful</span>
                            </div>
                        </div>
                    </div>
                </div>
            `).join('');
        }

        function displayArticles(articles) {
            const container = document.getElementById('articlesContainer');
            document.getElementById('articleCount').textContent = `(${articles.length})`;

            if (articles.length === 0) {
                container.innerHTML = `
                    <div class="text-center py-12">
                        <i class="fas fa-inbox text-6xl text-gray-300 mb-4"></i>
                        <p class="text-gray-500 text-lg">No articles found</p>
                    </div>
                `;
                return;
            }

            container.innerHTML = articles.map(article => `
                <div class="article-card bg-white p-6 rounded-lg shadow-md flex items-start space-x-4" onclick="viewArticle(${article.id})">
                    <div class="w-16 h-16 bg-gradient-to-br from-indigo-500 to-purple-500 rounded-lg flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-${getCategoryIcon(article.category.slug)} text-2xl text-white"></i>
                    </div>
                    <div class="flex-1">
                        <div class="flex items-start justify-between mb-2">
                            <h3 class="text-lg font-bold text-gray-800 hover:text-indigo-600">${article.title}</h3>
                            <span class="px-3 py-1 bg-indigo-100 text-indigo-800 rounded-full text-xs font-semibold ml-4">${article.category.name}</span>
                        </div>
                        <p class="text-gray-600 mb-3">${article.excerpt}</p>
                        <div class="flex items-center space-x-6 text-sm text-gray-500">
                            <span><i class="far fa-calendar mr-1"></i>${formatDate(article.updated_at)}</span>
                            <span><i class="fas fa-eye mr-1"></i>${article.view_count} views</span>
                            <span><i class="fas fa-thumbs-up mr-1"></i>${article.helpful_count} helpful</span>
                            <span><i class="far fa-clock mr-1"></i>${article.read_time} min read</span>
                        </div>
                    </div>
                </div>
            `).join('');
        }

        function filterByCategory(category) {
            currentCategory = category;
            
            // Update active category
            document.querySelectorAll('.category-badge').forEach(badge => {
                badge.classList.remove('ring-4', 'ring-indigo-500');
            });
            document.getElementById(`cat-${category}`).classList.add('ring-4', 'ring-indigo-500');

            // Filter articles
            let filtered = allArticles;
            if (category !== 'all') {
                filtered = allArticles.filter(article => article.category.slug === category);
                document.getElementById('categoryTitle').textContent = 
                    allArticles.find(a => a.category.slug === category)?.category.name || 'Articles';
            } else {
                document.getElementById('categoryTitle').textContent = 'All Articles';
            }

            displayArticles(filtered);
        }

        async function searchArticles() {
            const query = document.getElementById('searchQuery').value.trim();
            
            if (!query) {
                displayArticles(allArticles);
                return;
            }

            try {
                const data = await apiFetch('kb/search', {
                    method: 'POST',
                    body: JSON.stringify({ query })
                });

                if (data.success) {
                    document.getElementById('categoryTitle').textContent = `Search Results for "${query}"`;
                    displayArticles(data.articles);
                }
            } catch (error) {
                console.error('Error searching:', error);
            }
        }

        function sortArticles() {
            const sortBy = document.getElementById('sortBy').value;
            let sorted = [...allArticles];

            switch(sortBy) {
                case 'date':
                    sorted.sort((a, b) => new Date(b.updated_at) - new Date(a.updated_at));
                    break;
                case 'views':
                    sorted.sort((a, b) => b.view_count - a.view_count);
                    break;
                case 'title':
                    sorted.sort((a, b) => a.title.localeCompare(b.title));
                    break;
                case 'helpful':
                    sorted.sort((a, b) => b.helpful_count - a.helpful_count);
                    break;
            }

            if (currentCategory !== 'all') {
                sorted = sorted.filter(article => article.category.slug === currentCategory);
            }

            displayArticles(sorted);
        }

        async function viewArticle(articleId) {
            try {
                const data = await apiFetch(`kb/articles/${articleId}`);

                if (data.success) {
                    const article = data.article;
                    document.getElementById('modalTitle').textContent = article.title;
                    document.getElementById('modalCategory').innerHTML = 
                        `<span class="px-3 py-1 bg-indigo-100 text-indigo-800 rounded-full text-xs font-semibold">${article.category.name}</span>`;
                    document.getElementById('modalDate').innerHTML = 
                        `<i class="far fa-calendar mr-1"></i>Updated ${formatDate(article.updated_at)}`;
                    document.getElementById('modalViews').innerHTML = 
                        `<i class="fas fa-eye mr-1"></i>${article.view_count + 1} views`;
                    document.getElementById('modalContent').innerHTML = article.content;

                    document.getElementById('articleModal').classList.remove('hidden');
                }
            } catch (error) {
                console.error('Error loading article:', error);
            }
        }

        function closeArticleModal() {
            document.getElementById('articleModal').classList.add('hidden');
        }

        async function rateArticle(helpful) {
            alert(helpful ? 'Thank you for your feedback!' : 'We\'re sorry this wasn\'t helpful. We\'ll work on improving it.');
            // Would send rating to backend
            closeArticleModal();
        }

        function getCategoryIcon(slug) {
            const icons = {
                getting_started: 'rocket',
                api: 'code',
                billing: 'credit-card',
                support: 'life-ring',
                troubleshooting: 'tools'
            };
            return icons[slug] || 'file-alt';
        }

        function formatDate(dateString) {
            const date = new Date(dateString);
            return date.toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' });
        }

        // Allow search on Enter key
        document.getElementById('searchQuery').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                searchArticles();
            }
        });
    </script>
    <script src="js/config.js"></script>
</body>
</html>
