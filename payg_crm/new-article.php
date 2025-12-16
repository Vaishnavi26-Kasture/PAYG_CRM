<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create New Article - PayG CRM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg border-b-4 border-indigo-500">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="/knowledge-base.php" class="flex items-center space-x-3">
                        <i class="fas fa-arrow-left text-indigo-600"></i>
                        <span class="text-gray-700 font-semibold">Back to Knowledge Base</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-4xl mx-auto px-4 py-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-4xl font-bold text-gray-800 mb-3">
                <i class="fas fa-plus-circle text-indigo-600 mr-3"></i>
                Create New Article
            </h1>
            <p class="text-gray-600 text-lg">Add a new article to the knowledge base</p>
        </div>

        <!-- Article Form -->
        <div class="bg-white rounded-xl shadow-lg p-8">
            <form id="articleForm">
                <!-- Title -->
                <div class="mb-6">
                    <label class="block text-gray-700 font-semibold mb-2">
                        Article Title <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="title" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                        placeholder="Enter article title...">
                </div>

                <!-- Category -->
                <div class="mb-6">
                    <label class="block text-gray-700 font-semibold mb-2">
                        Category <span class="text-red-500">*</span>
                    </label>
                    <select id="category" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        <option value="">Select a category...</option>
                        <option value="Getting Started">Getting Started</option>
                        <option value="Account Management">Account Management</option>
                        <option value="Billing">Billing</option>
                        <option value="Technical">Technical</option>
                        <option value="API">API & Integration</option>
                        <option value="Support">Support</option>
                        <option value="Troubleshooting">Troubleshooting</option>
                    </select>
                </div>

                <!-- Content -->
                <div class="mb-6">
                    <label class="block text-gray-700 font-semibold mb-2">
                        Article Content <span class="text-red-500">*</span>
                    </label>
                    <textarea id="content" required rows="12"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                        placeholder="Write your article content here..."></textarea>
                    <p class="text-sm text-gray-500 mt-2">
                        <i class="fas fa-info-circle mr-1"></i>
                        You can use basic HTML formatting
                    </p>
                </div>

                <!-- Tags -->
                <div class="mb-6">
                    <label class="block text-gray-700 font-semibold mb-2">
                        Tags
                    </label>
                    <input type="text" id="tags"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                        placeholder="Enter tags separated by commas (e.g., password, login, security)">
                    <p class="text-sm text-gray-500 mt-2">
                        <i class="fas fa-tag mr-1"></i>
                        Separate multiple tags with commas
                    </p>
                </div>

                <!-- Action Buttons -->
                <div class="flex justify-end space-x-4 pt-6 border-t">
                    <button type="button" onclick="window.location.href='/knowledge-base.php'"
                        class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 font-semibold">
                        <i class="fas fa-times mr-2"></i>Cancel
                    </button>
                    <button type="submit"
                        class="px-6 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-lg hover:from-indigo-700 hover:to-purple-700 font-semibold">
                        <i class="fas fa-save mr-2"></i>Publish Article
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Success Modal -->
    <div id="successModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg shadow-xl p-8 max-w-md">
            <div class="text-center">
                <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-green-100 mb-4">
                    <i class="fas fa-check text-3xl text-green-600"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-2">Article Published!</h3>
                <p class="text-gray-600 mb-6">Your article has been successfully added to the knowledge base.</p>
                <div class="flex space-x-4">
                    <button onclick="window.location.href='/knowledge-base.php'"
                        class="flex-1 px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 font-semibold">
                        View Knowledge Base
                    </button>
                    <button onclick="resetForm()"
                        class="flex-1 px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 font-semibold">
                        Create Another
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('articleForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const title = document.getElementById('title').value.trim();
            const category = document.getElementById('category').value;
            const content = document.getElementById('content').value.trim();
            const tagsInput = document.getElementById('tags').value.trim();
            
            // Validate
            if (!title || !category || !content) {
                alert('Please fill in all required fields');
                return;
            }
            
            // Parse tags
            const tags = tagsInput ? tagsInput.split(',').map(t => t.trim()).filter(t => t) : [];
            
            try {
                const data = await apiFetch('kb/articles', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        title,
                        category,
                        content,
                        tags
                    })
                });
                
                if (data.success) {
                    document.getElementById('successModal').classList.remove('hidden');
                } else {
                    alert('Error creating article: ' + (data.error || 'Unknown error'));
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Failed to create article. Please try again.');
            }
        });
        
        function resetForm() {
            document.getElementById('articleForm').reset();
            document.getElementById('successModal').classList.add('hidden');
        }
    </script>
    <script src="js/config.js"></script>
</body>
</html>
