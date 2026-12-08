// Story viewer functionality
let viewersModalsOpen = new Set();

// Open viewers modal for a story
window.openViewersModal = function (storyId) {
    var modal = document.getElementById('viewersModal-' + storyId);
    if (!modal) return;

    modal.classList.remove('hidden');
    viewersModalsOpen.add(storyId);

    // Fetch viewers
    fetchViewers(storyId);
};

// Close viewers modal
window.closeViewersModal = function (storyId) {
    var modal = document.getElementById('viewersModal-' + storyId);
    if (!modal) return;

    modal.classList.add('hidden');
    viewersModalsOpen.delete(storyId);
};

// Fetch and display viewers
async function fetchViewers(storyId) {
    var container = document.getElementById('viewersContainer-' + storyId);
    if (!container) return;

    container.innerHTML = '<p class="text-center text-gray-500 py-4">Caricamento...</p>';

    try {
        var response = await fetch('/stories/' + storyId + '/viewers');
        if (!response.ok) throw new Error('Failed to fetch viewers');

        var data = await response.json();
        displayViewers(container, data);
    } catch (error) {
        console.error('Error fetching viewers:', error);
        container.innerHTML = '<p class="text-center text-gray-500 py-4">Errore nel caricamento</p>';
    }
}

// Display viewers list with likers first
function displayViewers(container, data) {
    var viewers = data.viewers || [];
    if (!Array.isArray(viewers)) viewers = [];

    // Separate likers and non-likers
    var likers = [];
    var nonLikers = [];

    viewers.forEach(function (viewer) {
        if (viewer.has_liked) {
            likers.push(viewer);
        } else {
            nonLikers.push(viewer);
        }
    });

    var totalViews = data.total_views || viewers.length;
    var totalLikes = data.total_likes || likers.length;

    if (viewers.length === 0) {
        container.innerHTML = '<p class="text-center text-gray-500 py-4">Nessuna visualizzazione</p>';
        return;
    }

    var html = '';

    // Add section for likers if there are any
    if (likers.length > 0) {
        html += '<div class="mb-4">';
        html += '<h4 class="text-sm font-semibold text-gray-600 dark:text-gray-400 mb-2">';
        html += '<svg class="w-3 h-3 text-red-400 mr-1 inline" viewBox="0 0 24 24" fill="none"><path d="M12 21C12 21 3 13.5 3 8.5C3 5.4 5.4 3 8.5 3C10.2 3 11.7 3.8 12 5C12.3 3.8 13.8 3 15.5 3C18.6 3 21 5.4 21 8.5C21 13.5 12 21 12 21Z" fill="currentColor"/></svg> Piace a ' + totalLikes + ' persone';
        html += '</h4>';
        likers.forEach(function (user) {
            html += renderViewerItem(user, true);
        });
        html += '</div>';
    }

    // Add section for viewers who haven't liked
    var nonLikersCount = nonLikers.length;
    if (nonLikersCount > 0) {
        html += '<div>';
        html += '<h4 class="text-sm font-semibold text-gray-600 dark:text-gray-400 mb-2">';
        html += '<svg class="w-3 h-3 mr-1 inline" viewBox="0 0 24 24" fill="none"><path opacity="0.5" d="M2 12C2 12 5.5 5 12 5C18.5 5 22 12 22 12C22 12 18.5 19 12 19C5.5 19 2 12 2 12Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.5"/></svg> Altre visualizzazioni (' + nonLikersCount + ')';
        html += '</h4>';
        nonLikers.forEach(function (user) {
            html += renderViewerItem(user, false);
        });
        html += '</div>';
    }

    container.innerHTML = html;
}

// Render a single viewer item with elegant heart overlay
function renderViewerItem(user, isLiker) {
    var avatar = getAvatarUrl(user.profile);
    var timeAgo = formatTimeAgo(user.viewed_at);

    var heartOverlay = isLiker
        ? '<div class="absolute -bottom-1 -right-1 w-5 h-5 bg-red-500 rounded-full flex items-center justify-center shadow-md border border-gray-100 dark:border-gray-700">' +
        '<svg class="w-3 h-3 text-white" viewBox="0 0 24 24" fill="none"><path d="M12 21C12 21 3 13.5 3 8.5C3 5.4 5.4 3 8.5 3C10.2 3 11.7 3.8 12 5C12.3 3.8 13.8 3 15.5 3C18.6 3 21 5.4 21 8.5C21 13.5 12 21 12 21Z" fill="currentColor"/></svg>' +
        '</div>'
        : '';

    return '<div class="flex items-center gap-3 p-2 hover:bg-gray-50 dark:hover:bg-gray-700/50 rounded-lg relative">' +
        '<div class="relative flex-shrink-0">' +
        '<img src="' + avatar + '" alt="' + (user.username || user.name) + '" ' +
        'class="w-10 h-10 rounded-full object-cover bg-gray-200">' +
        heartOverlay +
        '</div>' +
        '<div class="flex-1 min-w-0">' +
        '<a href="/profile/' + (user.username || '') + '" class="font-medium text-gray-900 dark:text-white truncate block">' +
        (user.username || user.name) + '</a>' +
        '<p class="text-sm text-gray-500">' + timeAgo + '</p>' +
        '</div>' +
        '</div>';
}

// Get avatar URL
function getAvatarUrl(profile) {
    if (!profile) return '/storage/images/def-avatar.png';
    if (profile.avatar && profile.avatar.trim() !== '') {
        return '/storage/' + profile.avatar;
    }
    return '/storage/images/def-avatar.png';
}

// Format time ago
function formatTimeAgo(dateString) {
    if (!dateString) return '';

    var date = new Date(dateString);
    if (isNaN(date.getTime())) return '';

    var now = new Date();
    var diff = Math.floor((now - date) / 1000);

    if (diff < 60) return 'Proprio ora';
    if (diff < 3600) return Math.floor(diff / 60) + 'm fa';
    if (diff < 86400) return Math.floor(diff / 3600) + 'h fa';
    if (diff < 604800) return Math.floor(diff / 86400) + 'g fa';
    return date.toLocaleDateString();
}

// Close all viewers modals
function closeAllViewersModals() {
    viewersModalsOpen.forEach(function (storyId) {
        closeViewersModal(storyId);
    });
    viewersModalsOpen.clear();
}

// Close story viewer
function closeStoryViewer(storyId) {
    closeAllViewersModals();
}

// Close modals on escape key
document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
        closeAllViewersModals();
    }
});

// Close modals when clicking outside - only close if clicking on the modal backdrop
document.addEventListener('click', function (e) {
    if (viewersModalsOpen.size === 0) return;

    viewersModalsOpen.forEach(function (storyId) {
        var modal = document.getElementById('viewersModal-' + storyId);
        if (!modal) return;

        var content = modal.querySelector('.absolute');
        if (!content) return;

        var isClickOnBackdrop = modal === e.target;
        var isClickOnContent = content.contains(e.target);

        if (isClickOnBackdrop && !isClickOnContent) {
            closeViewersModal(storyId);
        }
    });
});
