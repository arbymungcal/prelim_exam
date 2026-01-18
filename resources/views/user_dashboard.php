<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Dashboard - Facilities</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

<!-- Header -->
<nav class="bg-blue-600 p-4 text-white flex justify-between items-center">
    <div>
        <h1 class="text-lg font-semibold">Campus Facility Reservation System</h1>
        <p class="text-xs text-blue-100">User Dashboard</p>
    </div>
    <div class="flex items-center space-x-4">
        <span class="text-sm">Welcome, <?= htmlspecialchars($_SESSION['user_name'] ?? 'User') ?></span>
        <a href="/logout"
           class="bg-red-600 text-white px-4 py-1 rounded hover:bg-red-700">
            Logout
        </a>
    </div>
</nav>

<!-- Main Content -->
<div class="p-6">
    <div class="max-w-7xl mx-auto">
        <!-- Page Title -->
        <h2 class="text-3xl font-bold mb-6 text-gray-900">Available Facilities</h2>

        <!-- Success Message -->
        <?php if (session('success')): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                <?= session('success') ?>
            </div>
        <?php endif; ?>

        <!-- Facilities Grid -->
        <div id="facilities-container" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- Facilities will be loaded here via AJAX -->
        </div>

        <!-- No Facilities Message -->
        <div id="no-facilities" class="bg-gray-50 rounded-lg p-8 text-center text-gray-600">
            <p class="text-lg">Loading facilities...</p>
        </div>
    </div>
</div>

<!-- Facility Detail Modal -->
<div id="facilityModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white w-full max-w-2xl rounded-lg shadow-lg p-6 relative max-h-[90vh] overflow-y-auto">
        <button onclick="closeFacilityModal()" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 text-2xl">✕</button>
        
        <div id="modal-content">
            <!-- Facility details will be loaded here -->
        </div>
    </div>
</div>

<script>
    // Load facilities when page loads
    document.addEventListener('DOMContentLoaded', function() {
        loadFacilities();
    });

    async function loadFacilities() {
        try {
            const response = await fetch('/api/facilities');
            const facilities = await response.json();

            const container = document.getElementById('facilities-container');
            const noFacilities = document.getElementById('no-facilities');

            if (facilities.length === 0) {
                noFacilities.innerHTML = '<p class="text-lg text-gray-600">No facilities available at the moment.</p>';
                return;
            }

            noFacilities.style.display = 'none';
            container.innerHTML = '';

            facilities.forEach(facility => {
                const card = document.createElement('div');
                card.className = 'bg-white rounded-lg shadow-lg hover:shadow-xl transition cursor-pointer';
                card.onclick = () => viewFacility(facility);
                
                card.innerHTML = `
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-900 mb-2">${escapeHtml(facility.name)}</h3>
                        <div class="space-y-2 text-sm text-gray-600 mb-4">
                            <p><strong>Location:</strong> ${escapeHtml(facility.location)}</p>
                            <p><strong>Type:</strong> ${escapeHtml(facility.type)}</p>
                            <p><strong>Capacity:</strong> ${facility.capacity} people</p>
                            <p><strong>Available Hours:</strong> ${facility.available_hours} hrs</p>
                        </div>
                        ${facility.description ? `<p class="text-sm text-gray-600 mb-4">${escapeHtml(facility.description)}</p>` : ''}
                        <div class="flex justify-between items-center">
                            <span class="text-xs font-semibold ${facility.is_available ? 'text-green-600' : 'text-red-600'}">
                                ${facility.is_available ? '✓ Available' : '✗ Not Available'}
                            </span>
                            <button class="px-3 py-1 bg-blue-600 text-white rounded text-sm hover:bg-blue-700">
                                View Details
                            </button>
                        </div>
                    </div>
                `;
                container.appendChild(card);
            });
        } catch (error) {
            console.error('Error loading facilities:', error);
            document.getElementById('no-facilities').innerHTML = '<p class="text-red-600">Error loading facilities. Please refresh the page.</p>';
        }
    }

    function viewFacility(facility) {
        const modal = document.getElementById('facilityModal');
        const content = document.getElementById('modal-content');

        content.innerHTML = `
            <h2 class="text-3xl font-bold text-gray-900 mb-4">${escapeHtml(facility.name)}</h2>
            
            <div class="grid grid-cols-2 gap-4 mb-6">
                <div class="bg-gray-50 p-4 rounded">
                    <p class="text-xs text-gray-600 font-semibold">LOCATION</p>
                    <p class="text-lg font-semibold text-gray-900">${escapeHtml(facility.location)}</p>
                </div>
                <div class="bg-gray-50 p-4 rounded">
                    <p class="text-xs text-gray-600 font-semibold">TYPE</p>
                    <p class="text-lg font-semibold text-gray-900">${escapeHtml(facility.type)}</p>
                </div>
                <div class="bg-gray-50 p-4 rounded">
                    <p class="text-xs text-gray-600 font-semibold">CAPACITY</p>
                    <p class="text-lg font-semibold text-gray-900">${facility.capacity} people</p>
                </div>
                <div class="bg-gray-50 p-4 rounded">
                    <p class="text-xs text-gray-600 font-semibold">AVAILABLE HOURS</p>
                    <p class="text-lg font-semibold text-gray-900">${facility.available_hours} hrs</p>
                </div>
            </div>

            ${facility.description ? `
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Description</h3>
                    <p class="text-gray-600">${escapeHtml(facility.description)}</p>
                </div>
            ` : ''}

            <div class="mb-6">
                <p class="text-sm">
                    <strong>Status:</strong>
                    <span class="${facility.is_available ? 'text-green-600' : 'text-red-600'}">
                        ${facility.is_available ? '✓ Available for Reservation' : '✗ Not Available'}
                    </span>
                </p>
            </div>

            <div class="flex gap-2">
                ${facility.is_available ? `
                    <button onclick="reserveFacility(${facility.id})" class="flex-1 bg-blue-600 text-white py-2 rounded-lg font-semibold hover:bg-blue-700">
                        Reserve Now
                    </button>
                ` : `
                    <button disabled class="flex-1 bg-gray-400 text-white py-2 rounded-lg font-semibold cursor-not-allowed">
                        Unavailable
                    </button>
                `}
                <button onclick="closeFacilityModal()" class="flex-1 bg-gray-400 text-white py-2 rounded-lg font-semibold hover:bg-gray-500">
                    Close
                </button>
            </div>
        `;

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeFacilityModal() {
        const modal = document.getElementById('facilityModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function reserveFacility(facilityId) {
        alert('Reservation feature coming soon! Facility ID: ' + facilityId);
    }

    function escapeHtml(text) {
        const map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };
        return text.replace(/[&<>"']/g, m => map[m]);
    }

    // Close modal when clicking outside
    document.getElementById('facilityModal')?.addEventListener('click', function (e) {
        if (e.target === this) {
            closeFacilityModal();
        }
    });
</script>

</body>
</html>
