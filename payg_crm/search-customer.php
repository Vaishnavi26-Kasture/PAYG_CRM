<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Customer - PayG CRM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .customer-card {
            transition: all 0.3s ease;
            cursor: pointer;
        }
        .customer-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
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
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800 mb-2">
                <i class="fas fa-search text-indigo-600 mr-3"></i>
                Search Customer
            </h1>
            <p class="text-gray-600">Find customer details, tickets, and interaction history</p>
        </div>

        <!-- Search Section -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <div class="flex flex-col md:flex-row gap-4">
                <div class="flex-1">
                    <input type="text" id="searchQuery" placeholder="Search by name, email, mobile, or ticket number..."
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent text-lg">
                </div>
                <button onclick="searchCustomer()" class="px-8 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-lg hover:from-indigo-700 hover:to-purple-700 font-semibold">
                    <i class="fas fa-search mr-2"></i>Search
                </button>
            </div>

            <!-- Advanced Filters -->
            <div class="mt-4 pt-4 border-t border-gray-200">
                <button onclick="toggleFilters()" class="text-indigo-600 hover:text-indigo-800 font-semibold">
                    <i class="fas fa-filter mr-2"></i>Advanced Filters
                    <i id="filterIcon" class="fas fa-chevron-down ml-2"></i>
                </button>
                <div id="advancedFilters" class="hidden mt-4 grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                        <select id="filterStatus" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                            <option value="">All Status</option>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                            <option value="blocked">Blocked</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Verified</label>
                        <select id="filterVerified" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                            <option value="">All</option>
                            <option value="true">Verified</option>
                            <option value="false">Not Verified</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Registration Date</label>
                        <input type="date" id="filterDate" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Has Open Tickets</label>
                        <select id="filterTickets" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                            <option value="">Any</option>
                            <option value="true">Yes</option>
                            <option value="false">No</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- Search Results -->
        <div id="searchResults" class="hidden">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-bold text-gray-800">
                    Search Results <span id="resultCount" class="text-indigo-600"></span>
                </h2>
                <div class="flex space-x-2">
                    <button onclick="exportResults('csv')" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">
                        <i class="fas fa-file-csv mr-2"></i>Export CSV
                    </button>
                    <button onclick="exportResults('excel')" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">
                        <i class="fas fa-file-excel mr-2"></i>Export Excel
                    </button>
                </div>
            </div>

            <div id="resultsContainer" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Results will be populated here -->
            </div>
        </div>

        <!-- Customer Details Modal -->
        <div id="customerModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-white rounded-lg shadow-xl max-w-5xl w-full max-h-[90vh] overflow-y-auto m-4">
                <div class="sticky top-0 bg-gradient-to-r from-indigo-600 to-purple-600 text-white p-6 flex justify-between items-center">
                    <h2 class="text-2xl font-bold">
                        <i class="fas fa-user-circle mr-2"></i>
                        <span id="modalCustomerName">Customer Details</span>
                    </h2>
                    <button onclick="closeModal()" class="text-white hover:text-gray-200">
                        <i class="fas fa-times text-2xl"></i>
                    </button>
                </div>
                <div id="modalContent" class="p-6">
                    <!-- Customer details will be populated here -->
                </div>
            </div>
        </div>
    </div>

    <!-- Chat Widget -->
    <script src="/chat-widget.js"></script>

    <script>
        // Load agent info
        const agentData = JSON.parse(localStorage.getItem('agent') || '{"name":"Agent"}');
        document.getElementById('agentName').textContent = agentData.name;

        function toggleFilters() {
            const filters = document.getElementById('advancedFilters');
            const icon = document.getElementById('filterIcon');
            
            if (filters.classList.contains('hidden')) {
                filters.classList.remove('hidden');
                icon.classList.remove('fa-chevron-down');
                icon.classList.add('fa-chevron-up');
            } else {
                filters.classList.add('hidden');
                icon.classList.remove('fa-chevron-up');
                icon.classList.add('fa-chevron-down');
            }
        }

        async function searchCustomer() {
            const query = document.getElementById('searchQuery').value.trim();
            
            if (!query && !hasActiveFilters()) {
                alert('Please enter a search term or apply filters');
                return;
            }

            try {
                const data = await apiFetch('customers/search', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        query: query,
                        status: document.getElementById('filterStatus').value,
                        verified: document.getElementById('filterVerified').value,
                        date: document.getElementById('filterDate').value,
                        has_open_tickets: document.getElementById('filterTickets').value
                    })
                });


                if (data.success) {
                    displayResults(data.customers);
                } else {
                    alert('Search failed: ' + data.message);
                }
            } catch (error) {
                console.error('Error searching:', error);
                alert('Error performing search. Please try again.');
            }
        }

        function hasActiveFilters() {
            return document.getElementById('filterStatus').value ||
                   document.getElementById('filterVerified').value ||
                   document.getElementById('filterDate').value ||
                   document.getElementById('filterTickets').value;
        }

        function displayResults(customers) {
            const resultsSection = document.getElementById('searchResults');
            const resultsContainer = document.getElementById('resultsContainer');
            const resultCount = document.getElementById('resultCount');

            resultsSection.classList.remove('hidden');
            resultCount.textContent = `(${customers.length} found)`;

            if (customers.length === 0) {
                resultsContainer.innerHTML = `
                    <div class="col-span-2 text-center py-12">
                        <i class="fas fa-inbox text-6xl text-gray-300 mb-4"></i>
                        <p class="text-gray-500 text-lg">No customers found matching your search criteria</p>
                    </div>
                `;
                return;
            }

            resultsContainer.innerHTML = customers.map(customer => `
                <div class="customer-card bg-white rounded-lg shadow-md p-6" onclick="viewCustomer(${customer.id})">
                    <div class="flex items-start justify-between mb-4">
                        <div class="flex items-center space-x-4">
                            <div class="w-16 h-16 bg-gradient-to-br from-indigo-500 to-purple-500 rounded-full flex items-center justify-center text-white text-2xl font-bold">
                                ${customer.name.charAt(0).toUpperCase()}
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-gray-800">${customer.name}</h3>
                                <p class="text-sm text-gray-600">${customer.business_name || 'Individual Customer'}</p>
                            </div>
                        </div>
                        ${customer.is_verified ? '<span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-xs font-semibold"><i class="fas fa-check-circle mr-1"></i>Verified</span>' : '<span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs font-semibold"><i class="fas fa-clock mr-1"></i>Unverified</span>'}
                    </div>

                    <div class="space-y-2 mb-4">
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-envelope w-6 text-indigo-600"></i>
                            <span>${customer.email}</span>
                        </div>
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-phone w-6 text-indigo-600"></i>
                            <span>${customer.mobile}</span>
                        </div>
                        ${customer.website ? `
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-globe w-6 text-indigo-600"></i>
                            <a href="${customer.website}" target="_blank" class="text-indigo-600 hover:underline">${customer.website}</a>
                        </div>
                        ` : ''}
                    </div>

                    <div class="grid grid-cols-3 gap-4 pt-4 border-t border-gray-200">
                        <div class="text-center">
                            <div class="text-2xl font-bold text-indigo-600">${customer.total_tickets}</div>
                            <div class="text-xs text-gray-600">Total Tickets</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-orange-600">${customer.open_tickets}</div>
                            <div class="text-xs text-gray-600">Open</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-green-600">${customer.resolved_tickets}</div>
                            <div class="text-xs text-gray-600">Resolved</div>
                        </div>
                    </div>

                    <div class="mt-4 pt-4 border-t border-gray-200 flex justify-between items-center">
                        <span class="text-xs text-gray-500">
                            <i class="far fa-calendar mr-1"></i>
                            Joined ${formatDate(customer.created_at)}
                        </span>
                        <button onclick="event.stopPropagation(); createTicketForCustomer(${customer.id})" class="px-3 py-1 bg-indigo-600 text-white rounded hover:bg-indigo-700 text-sm">
                            <i class="fas fa-plus mr-1"></i>New Ticket
                        </button>
                    </div>
                </div>
            `).join('');
        }

        async function viewCustomer(customerId) {
            try {
                const response = await fetch(`/api/customers/${customerId}`);

                if (data.success) {
                    displayCustomerDetails(data.customer, data.tickets, data.interactions);
                }
            } catch (error) {
                console.error('Error loading customer:', error);
                alert('Error loading customer details');
            }
        }

        function displayCustomerDetails(customer, tickets, interactions) {
            document.getElementById('modalCustomerName').textContent = customer.name;
            document.getElementById('modalContent').innerHTML = `
                <!-- Customer Info -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div class="space-y-4">
                        <h3 class="text-lg font-semibold text-gray-800 border-b pb-2">Contact Information</h3>
                        <div class="space-y-3">
                            <div class="flex items-center">
                                <i class="fas fa-envelope w-8 text-indigo-600"></i>
                                <span class="text-gray-700">${customer.email}</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-phone w-8 text-indigo-600"></i>
                                <span class="text-gray-700">${customer.mobile}</span>
                            </div>
                            ${customer.business_name ? `
                            <div class="flex items-center">
                                <i class="fas fa-building w-8 text-indigo-600"></i>
                                <span class="text-gray-700">${customer.business_name}</span>
                            </div>
                            ` : ''}
                            ${customer.website ? `
                            <div class="flex items-center">
                                <i class="fas fa-globe w-8 text-indigo-600"></i>
                                <a href="${customer.website}" target="_blank" class="text-indigo-600 hover:underline">${customer.website}</a>
                            </div>
                            ` : ''}
                        </div>
                    </div>
                    <div class="space-y-4">
                        <h3 class="text-lg font-semibold text-gray-800 border-b pb-2">Account Status</h3>
                        <div class="space-y-3">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Verification Status:</span>
                                ${customer.is_verified ? '<span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-xs font-semibold"><i class="fas fa-check-circle mr-1"></i>Verified</span>' : '<span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs font-semibold">Unverified</span>'}
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Customer Since:</span>
                                <span class="font-semibold">${formatDate(customer.created_at)}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Last Activity:</span>
                                <span class="font-semibold">${formatDate(customer.last_interaction_at)}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Statistics -->
                <div class="grid grid-cols-4 gap-4 mb-6">
                    <div class="bg-gradient-to-br from-blue-50 to-indigo-50 p-4 rounded-lg text-center">
                        <div class="text-3xl font-bold text-indigo-600">${customer.total_tickets}</div>
                        <div class="text-sm text-gray-600">Total Tickets</div>
                    </div>
                    <div class="bg-gradient-to-br from-orange-50 to-red-50 p-4 rounded-lg text-center">
                        <div class="text-3xl font-bold text-orange-600">${customer.open_tickets}</div>
                        <div class="text-sm text-gray-600">Open</div>
                    </div>
                    <div class="bg-gradient-to-br from-green-50 to-emerald-50 p-4 rounded-lg text-center">
                        <div class="text-3xl font-bold text-green-600">${customer.resolved_tickets}</div>
                        <div class="text-sm text-gray-600">Resolved</div>
                    </div>
                    <div class="bg-gradient-to-br from-purple-50 to-pink-50 p-4 rounded-lg text-center">
                        <div class="text-3xl font-bold text-purple-600">${interactions.length}</div>
                        <div class="text-sm text-gray-600">Interactions</div>
                    </div>
                </div>

                <!-- Recent Tickets -->
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-800 border-b pb-2 mb-4">Recent Tickets</h3>
                    <div class="space-y-3">
                        ${tickets.slice(0, 5).map(ticket => `
                            <div class="bg-gray-50 p-4 rounded-lg hover:bg-gray-100 cursor-pointer">
                                <div class="flex justify-between items-start mb-2">
                                    <div>
                                        <span class="font-semibold text-indigo-600">${ticket.ticket_number}</span>
                                        <span class="text-gray-600 mx-2">|</span>
                                        <span class="text-gray-800">${ticket.subject}</span>
                                    </div>
                                    <span class="px-2 py-1 rounded text-xs font-semibold ${getStatusColor(ticket.status)}">${ticket.status.toUpperCase()}</span>
                                </div>
                                <div class="flex justify-between text-sm text-gray-600">
                                    <span><i class="fas fa-${getChannelIcon(ticket.channel)} mr-1"></i>${ticket.channel}</span>
                                    <span><i class="far fa-clock mr-1"></i>${formatDate(ticket.created_at)}</span>
                                </div>
                            </div>
                        `).join('')}
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex justify-end space-x-4 pt-4 border-t">
                    <button onclick="createTicketForCustomer(${customer.id}); closeModal();" class="px-6 py-2 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-lg hover:from-indigo-700 hover:to-purple-700 font-semibold">
                        <i class="fas fa-plus mr-2"></i>Create Ticket
                    </button>
                    <button onclick="window.location.href='/whatsapp-chat.php?customer=${customer.id}'" class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 font-semibold">
                        <i class="fab fa-whatsapp mr-2"></i>WhatsApp Chat
                    </button>
                    <button onclick="closeModal()" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 font-semibold">
                        Close
                    </button>
                </div>
            `;

            document.getElementById('customerModal').classList.remove('hidden');
        }

        function closeModal() {
            document.getElementById('customerModal').classList.add('hidden');
        }

        function createTicketForCustomer(customerId) {
            window.location.href = `/new-ticket.php?customer=${customerId}`;
        }

        function exportResults(format) {
            alert(`Exporting results to ${format.toUpperCase()} format...`);
            // Implementation would generate and download the file
        }

        function formatDate(dateString) {
            const date = new Date(dateString);
            return date.toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' });
        }

        function getStatusColor(status) {
            const colors = {
                open: 'bg-blue-100 text-blue-800',
                in_progress: 'bg-yellow-100 text-yellow-800',
                pending: 'bg-orange-100 text-orange-800',
                resolved: 'bg-green-100 text-green-800',
                closed: 'bg-gray-100 text-gray-800'
            };
            return colors[status] || 'bg-gray-100 text-gray-800';
        }

        function getChannelIcon(channel) {
            const icons = {
                chat: 'comments',
                email: 'envelope',
                phone: 'phone',
                whatsapp: 'whatsapp'
            };
            return icons[channel] || 'ticket-alt';
        }

        // Allow search on Enter key
        document.getElementById('searchQuery').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                searchCustomer();
            }
        });
    </script>
    <script src="js/config.js"></script>
</body>
</html>
