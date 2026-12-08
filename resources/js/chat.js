import axios from 'axios';
window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

// ========== CHAT FUNCTIONALITY ==========
let chatLightbox = null;
let currentMediaIndex = 0;
let chatMediaItems = [];

document.addEventListener('DOMContentLoaded', () => {
    initChatLightbox();
    initEmojiPicker();
    initGifPicker();
    initKeyboardNavigation();
});

// ========== LIGHTBOX WITH CAROUSEL ==========
function initChatLightbox() {
    const lightboxHTML = `
        <div id="chatLightbox" class="fixed inset-0 z-50 hidden">
            <!-- Backdrop -->
            <div class="absolute inset-0 bg-black/90 backdrop-blur-sm" onclick="closeChatLightbox()"></div>
            
            <!-- Close button -->
            <button onclick="closeChatLightbox()" 
                class="absolute top-4 right-4 z-50 w-12 h-12 bg-gray-800/50 hover:bg-gray-700/70 rounded-full flex items-center justify-center text-white transition-all">
                <i class="fas fa-times text-xl"></i>
            </button>
            
            <!-- Navigation arrows -->
            <button onclick="navigateChatMedia(-1)" 
                class="absolute left-4 top-1/2 -translate-y-1/2 z-50 w-14 h-14 bg-gray-800/50 hover:bg-gray-700/70 rounded-full flex items-center justify-center text-white transition-all">
                <i class="fas fa-chevron-left text-xl"></i>
            </button>
            <button onclick="navigateChatMedia(1)" 
                class="absolute right-4 top-1/2 -translate-y-1/2 z-50 w-14 h-14 bg-gray-800/50 hover:bg-gray-700/70 rounded-full flex items-center justify-center text-white transition-all">
                <i class="fas fa-chevron-right text-xl"></i>
            </button>
            
            <!-- Media counter -->
            <div id="chatMediaCounter" class="absolute bottom-4 left-1/2 -translate-x-1/2 z-50 px-4 py-2 bg-gray-800/70 rounded-full text-white text-sm font-medium">
                1 / 1
            </div>
            
            <!-- Media container -->
            <div class="absolute inset-0 flex items-center justify-center p-4">
                <div id="chatLightboxContent" class="max-w-full max-h-full"></div>
            </div>
        </div>
    `;

    document.body.insertAdjacentHTML('beforeend', lightboxHTML);
    chatLightbox = document.getElementById('chatLightbox');
}

function openChatLightbox(clickedElement) {
    chatMediaItems = [];

    const messagesContainer = document.getElementById('messagesContainer');
    if (messagesContainer) {
        const mediaElements = messagesContainer.querySelectorAll('[data-chat-media]');
        console.log('Found media elements:', mediaElements.length);

        mediaElements.forEach((el) => {
            const type = el.dataset.mediaType;
            const src = el.dataset.mediaSrc;
            if (src) {
                console.log('Adding media:', type, src);
                chatMediaItems.push({ type, src, element: el });
            }
        });
    }

    console.log('Total media items:', chatMediaItems.length);

    if (chatMediaItems.length === 0) return;

    let startIndex = 0;

    if (typeof clickedElement === 'number') {
        startIndex = clickedElement;
    } else if (clickedElement && typeof clickedElement === 'object' && clickedElement.dataset) {
        const clickedType = clickedElement.dataset.mediaType;
        const clickedSrc = clickedElement.dataset.mediaSrc;

        const matchIndex = chatMediaItems.findIndex(
            item => item.type === clickedType && item.src === clickedSrc
        );
        startIndex = matchIndex >= 0 ? matchIndex : 0;
    }

    currentMediaIndex = Math.max(0, Math.min(startIndex, chatMediaItems.length - 1));
    updateChatLightboxContent();

    chatLightbox.classList.remove('hidden');
    document.body.style.overflow = 'hidden';

    updateChatMediaCounter();
    updateNavigationVisibility();
}

function updateChatLightboxContent() {
    const content = document.getElementById('chatLightboxContent');
    const item = chatMediaItems[currentMediaIndex];

    if (!item) return;

    if (item.type === 'image' || item.type === 'gif') {
        content.innerHTML = `
            <img src="${item.src}" 
                alt="Media" 
                class="max-w-full max-h-[85vh] object-contain rounded-lg shadow-2xl"
                style="animation: fadeIn 0.3s ease-out">
        `;
    } else if (item.type === 'video') {
        content.innerHTML = `
            <video src="${item.src}" 
                controls 
                autoplay 
                class="max-w-full max-h-[85vh] rounded-lg shadow-2xl"
                style="animation: fadeIn 0.3s ease-out">
            </video>
        `;
    }
}

// Navigate through media items
function navigateChatMedia(direction) {
    if (chatMediaItems.length <= 1) return;

    currentMediaIndex += direction;

    // Wrap around
    if (currentMediaIndex < 0) {
        currentMediaIndex = chatMediaItems.length - 1;
    } else if (currentMediaIndex >= chatMediaItems.length) {
        currentMediaIndex = 0;
    }

    updateChatLightboxContent();
    updateChatMediaCounter();

    // Add animation
    const content = document.getElementById('chatLightboxContent');
    content.style.animation = 'none';
    setTimeout(() => {
        content.style.animation = 'fadeIn 0.3s ease-out';
    }, 10);
}

// Update media counter
function updateChatMediaCounter() {
    const counter = document.getElementById('chatMediaCounter');
    if (counter) {
        counter.textContent = `${currentMediaIndex + 1} / ${chatMediaItems.length}`;
    }
}

// Update navigation arrow visibility
function updateNavigationVisibility() {
    const buttons = chatLightbox.querySelectorAll('button');
    if (buttons.length >= 3) {
        const prevBtn = buttons[1]; // Left arrow
        const nextBtn = buttons[2]; // Right arrow

        if (chatMediaItems.length <= 1) {
            if (prevBtn) prevBtn.style.display = 'none';
            if (nextBtn) nextBtn.style.display = 'none';
        } else {
            if (prevBtn) prevBtn.style.display = 'flex';
            if (nextBtn) nextBtn.style.display = 'flex';
        }
    }
}

// Close lightbox
function closeChatLightbox() {
    chatLightbox.classList.add('hidden');
    document.body.style.overflow = '';
    chatMediaItems = [];
    currentMediaIndex = 0;
}

// Make functions globally available
window.openChatLightbox = openChatLightbox;
window.closeChatLightbox = closeChatLightbox;
window.navigateChatMedia = navigateChatMedia;

// ========== MODERN EMOJI PICKER (Facebook Style) ==========
const emojiCategories = {
    'smileys': {
        icon: '😀',
        label: 'Smileys e persone',
        emojis: [
            // Smileys
            '😀', '😃', '😄', '😁', '😅', '😂', '🤣', '😊', '😇', '🙂', '😉', '😌', '😍', '🥰', '😘', '😗', '😙', '😚', '😋', '😛', '😜', '🤪', '😝', '🤗', '🤭', '🤫', '🤔', '🤐', '🤨', '😐', '😑', '😶', '😏', '😒', '🙄', '😬', '😮', '🤯',
            // Gestures
            '👋', '🤚', '🖐️', '✋', '🖖', '👌', '🤏', '✌️', '🤞', '🤟', '🤘', '🤙', '👈', '👉', '👆', '👇', '☝️', '👍', '👎', '✊', '👊', '🤛', '🤜', '👏', '🙌', '👐', '🤲', '🤝', '🙏', '💅', '🤳', '💪',
            // Body parts
            '🦴', '👀', '👁️', '👅', '👄', '🫦',
            // Person
            '👶', '👧', '🧒', '👦', '👩', '🧑', '👨', '👩‍🦱', '👨‍🦱', '👩‍🦰', '👨‍🦰', '👱‍♀️', '👱‍♂️', '👩‍🦳', '👨‍🦳', '👩‍🦲', '👨‍🦲', '🧔', '👵', '🧓', '👴', '👲', '👳‍♀️', '👳‍♂️', '🧕', '👮‍♀️', '👮‍♂️', '👷‍♀️', '👷‍♂️', '💂‍♀️', '💂‍♂️', '🕵️‍♀️', '🕵️‍♂️', '👩‍⚕️', '👨‍⚕️', '👩‍🌾', '👨‍🌾', '👩‍🍳', '👨‍🍳', '👩‍🎓', '👨‍🎓', '👩‍🎤', '👨‍🎤', '👩‍🏫', '👨‍🏫', '👩‍🏭', '👨‍🏭', '👩‍💻', '👨‍💻', '👩‍💼', '👨‍💼', '👩‍🔧', '👨‍🔧', '👩‍🔬', '👨‍🔬', '👩‍🎨', '👨‍🎨', '👩‍🚒', '👨‍🚒', '👩‍✈️', '👨‍✈️', '👩‍🚀', '👨‍🚀', '👩‍⚖️', '👨‍⚖️', '👰', '🤵', '👸', '🤴', '🦸‍♀️', '🦸‍♂️', '🦹‍♀️', '🦹‍♂️', '🧙‍♀️', '🧙‍♂️', '🧚‍♀️', '🧚‍♂️', '🧛‍♀️', '🧛‍♂️', '🧜‍♀️', '🧜‍♂️', '🧝‍♀️', '🧝‍♂️', '🧞‍♀️', '🧞‍♂️', '🧟‍♀️', '🧟‍♂️', '💆‍♀️', '💆‍♂️', '💇‍♀️', '💇‍♂️', '🚶‍♀️', '🚶‍♂️', '🧍‍♀️', '🧍‍♂️', '🧎‍♀️', '🧎‍♂️', '👩‍🦯', '👨‍🦯', '👩‍🦼', '👨‍🦼', '👩‍🦽', '👨‍🦽', '🏃‍♀️', '🏃‍♂️', '💃', '🕺', '🕴️', '👯‍♀️', '👯‍♂️', '🧖‍♀️', '🧖‍♂️', '🧗‍♀️', '🧗‍♂️', '🤺', '🏇', '⛷️', '🏂', '🏌️‍♀️', '🏌️‍♂️', '🏄‍♀️', '🏄‍♂️', '🚣‍♀️', '🚣‍♂️', '🏊‍♀️', '🏊‍♂️', '⛹️‍♀️', '⛹️‍♂️', '🏋️‍♀️', '🏋️‍♂️', '🚴‍♀️', '🚴‍♂️', '🚵‍♀️', '🚵‍♂️', '🤸‍♀️', '🤸‍♂️', '🤼‍♀️', '🤼‍♂️', '🤽‍♀️', '🤽‍♂️', '🤾‍♀️', '🤾‍♂️', '🤹‍♀️', '🤹‍♂️', '🧘‍♀️', '🧘‍♂️', '🛀', '🛌',
            // Skin tones
            '👋🏻', '👋🏼', '👋🏽', '👋🏾', '👋🏿', '🤚🏻', '🤚🏼', '🤚🏽', '🤚🏾', '🤚🏿', '🖐️🏻', '🖐️🏼', '🖐️🏽', '🖐️🏾', '🖐️🏿', '✋🏻', '✋🏼', '✋🏽', '✋🏾', '✋🏿', '🖖🏻', '🖖🏼', '🖖🏽', '🖖🏾', '🖖🏿', '👌🏻', '👌🏼', '👌🏽', '👌🏾', '👌🏿', '🤏🏻', '🤏🏼', '🤏🏽', '🤏🏾', '🤏🏿', '✌️🏻', '✌️🏼', '✌️🏽', '✌️🏾', '✌️🏿', '🤞🏻', '🤞🏼', '🤞🏽', '🤞🏾', '🤞🏿', '🤟🏻', '🤟🏼', '🤟🏽', '🤟🏾', '🤟🏿', '🤘🏻', '🤘🏼', '🤘🏽', '🤘🏾', '🤘🏿', '🤙🏻', '🤙🏼', '🤙🏽', '🤙🏾', '🤙🏿', '👈🏻', '👈🏼', '👈🏽', '👈🏾', '👈🏿', '👉🏻', '👉🏼', '👉🏽', '👉🏾', '👉🏿', '👆🏻', '👆🏼', '👆🏽', '👆🏾', '👆🏿', '👇🏻', '👇🏼', '👇🏽', '👇🏾', '👇🏿', '☝️🏻', '☝️🏼', '☝️🏽', '☝️🏾', '☝️🏿', '👍🏻', '👍🏼', '👍🏽', '👍🏾', '👍🏿', '👎🏻', '👎🏼', '👎🏽', '👎🏾', '👎🏿', '✊🏻', '✊🏼', '✊🏽', '✊🏾', '✊🏿', '👊🏻', '👊🏼', '👊🏽', '👊🏾', '👊🏿', '🤛🏻', '🤛🏼', '🤛🏽', '🤛🏾', '🤛🏿', '🤜🏻', '🤜🏼', '🤜🏽', '🤜🏾', '🤜🏿', '👏🏻', '👏🏼', '👏🏽', '👏🏾', '👏🏿', '🙌🏻', '🙌🏼', '🙌🏽', '🙌🏾', '🙌🏿', '👐🏻', '👐🏼', '👐🏽', '👐🏾', '👐🏿', '🤲🏻', '🤲🏼', '🤲🏽', '🤲🏾', '🤲🏿', '🤝🏻', '🤝🏼', '🤝🏽', '🤝🏾', '🤝🏿', '🙏🏻', '🙏🏼', '🙏🏽', '🙏🏾', '🙏🏿', '💅🏻', '💅🏼', '💅🏽', '💅🏾', '💅🏿', '🤳🏻', '🤳🏼', '🤳🏽', '🤳🏾', '🤳🏿', '💪🏻', '💪🏼', '💪🏽', '💪🏾', '💪🏿'
        ]
    },
    'animals': {
        icon: '🐱',
        label: 'Animali e natura',
        emojis: [
            // Animals
            '🐱', '🐶', '🐭', '🐹', '🐰', '🦊', '🐻', '🐼', '🐨', '🐯', '🦁', '🐮', '🐷', '🐸', '🐵', '🐔', '🐧', '🐦', '🐤', '🦆', '🦅', '🦉', '🦇', '🐺', '🐗', '🐴', '🦄', '🐝', '🐛', '🦋', '🐌', '🐞', '🐜', '🦟', '🦗', '🕷️', '🦂', '🐢', '🐍', '🦎', '🦖', '🦕', '🐙', '🦑', '🦐', '🦞', '🦀', '🐡', '🐠', '🐟', '🐬', '🐳', '🐋', '🦈', '🐊', '🐅', '🐆', '🦓', '🦍', '🦧', '🐘', '🦛', '🦏', '🐪', '🐫', '🦒', '🦘', '🐃', '🐂', '🐄', '🐎', '🐖', '🐏', '🐑', '🦙', '🐐', '🦌', '🐕', '🐩', '🦮', '🐕‍🦺', '🐈', '🐈‍⬛', '🐓', '🦃', '🦤', '🦚', '🦜', '🦢', '🦩', '🕊️', '🐇', '🦝', '🦨', '🦡', '🦦', '🦥', '🐁', '🐀', '🐿️', '🦔'
        ]
    },
    'food': {
        icon: '🍕',
        label: 'Cibo e bevande',
        emojis: [
            '🍎', '🍐', '🍊', '🍋', '🍌', '🍉', '🍇', '🍓', '🫐', '🍈', '🍒', '🍑', '🥭', '🍍', '🥥', '🥝', '🍅', '🍆', '🥑', '🥦', '🥬', '🥒', '🌶️', '🫑', '🌽', '🥕', '🫒', '🧄', '🧅', '🥔', '🍠', '🥐', '🥯', '🍞', '🥖', '🥨', '🧀', '🥚', '🍳', '🧈', '🥞', '🧇', '🥓', '🥩', '🍗', '🍖', '🦴', '🌭', '🍔', '🍟', '🍕', '🫓', '🥪', '🥙', '🧆', '🌮', '🌯', '🫔', '🥗', '🥘', '🫕', '🥫', '🍝', '🍜', '🍲', '🍛', '🍣', '🍱', '🥟', '🦪', '🍤', '🍙', '🍚', '🍘', '🍥', '🥠', '🥮', '🍢', '🍡', '🍧', '🍨', '🍦', '🥧', '🧁', '🍰', '🎂', '🍮', '🍭', '🍬', '🍫', '🍩', '🍪', '🌰', '🥜', '🍯', '🥛', '🍼', '☕', '🫖', '🍵', '🧃', '🥤', '🫐', '🍶', '🍺', '🍻', '🥂', '🍷', '🥃', '🍸', '🍹', '🧉', '🍾', '🧊'
        ]
    },
    'activities': {
        icon: '⚽',
        label: 'Attività',
        emojis: [
            '⚽', '🏀', '🏈', '⚾', '🥎', '🎾', '🏐', '🏉', '🥏', '🎱', '🪀', '🏓', '🏸', '🏒', '🏑', '🥍', '🏏', '🪃', '🥅', '⛳', '🪁', '🏹', '🎣', '🤿', '🥊', '🥋', '🎽', '🛹', '🛼', '🛷', '⛸️', '🥌', '🎿', '⛷️', '🏂', '🪂', '🏋️', '🤼', '🤸', '⛹️', '🤺', '🤾', '🏌️', '🏇', '⛷️', '🏂', '🏆', '🥇', '🥈', '🥉', '🏅', '🎖️', '🏵️', '🎗️', '🎫', '🎟️', '🎪', '🎭', '🎨', '🎬', '🎤', '🎧', '🎼', '🎹', '🥁', '🪘', '🎷', '🎺', '🪗', '🎸', '🪕', '🎻', '🎲', '♟️', '🎯', '🎳', '🎮', '🎰', '🧩'
        ]
    },
    'travel': {
        icon: '✈️',
        label: 'Viaggi e luoghi',
        emojis: [
            '✈️', '🚀', '🛸', '🚁', '🛶', '⛵', '🚤', '🛥️', '🛳️', '⛴️', '🚢', '🚗', '🚕', '🚙', '🚌', '🚎', '🏎️', '🚓', '🚑', '🚒', '🚐', '🛻', '🚚', '🚛', '🚜', '🏍️', '🛵', '🚲', '🛴', '🛺', '🚂', '🚃', '🚄', '🚅', '🚆', '🚇', '🚈', '🚉', '🚊', '🚝', '🚞', '🚋', '🛤️', '🛣️', '🗺️', '🧭', '🏔️', '⛰️', '🌋', '🗻', '🏕️', '🏖️', '🏜️', '🏝️', '🏞️', '🏟️', '🎡', '🎢', '🎠', '� Ferris', '💒', '🗼', '🗽', '⛪', '🕌', '🛕', '🕍', '⛩️', '🕋', '⛲', '⛼', '🏛️', '🏗️', '🧱', '🪤', '🪑', '🛋️', '🛏️', '🛌', '🧸', '🪆', '🖼️', '🪞', '🪟', '🛍️', '🛒', '🎁', '🎈', '🎏', '🎀', '🪄', '🎊', '🎉', '🎎', '🏮', '🎐', '🧧', '✉️', '📩', '📨', '📧', '💌', '📥', '📤', '📦', '🏷️', '📪', '📫', '📬', '📭', '📮', '📯', '📜', '📃', '📄', '📑', '🧾', '📊', '📈', '📉', '🗒️', '🗓️', '📆🗑️', '📅', '', '📇', '🗃️', '🗳️', '🗄️', '📋', '📁', '📂', '🗂️', '🗞️', '📰', '📓', '📔', '📒', '📕', '📗', '📘', '📙', '📚', '📖', '🔖', '🧷', '🔗', '📎', '🖇️', '📐', '📏', '🧮', '📌', '📍', '✂️', '🖊️', '🖋️', '✒️', '🖌️', '🖍️', '📝', '✏️', '🔍', '🔎', '🔏', '🔐', '🔒', '🔓'
        ]
    },
    'objects': {
        icon: '💡',
        label: 'Oggetti',
        emojis: [
            '💡', '🔦', '🏮', '🪔', '📱', '📲', '💻', '🖥️', '🖨️', '⌨️', '🖱️', '🖲️', '💽', '💿', '📀', '📼', '📷', '📸', '📹', '🎥', '📽️', '🎞️', '📞', '☎️', '📟', '📠', '📺', '📻', '🎙️', '🎚️', '🎛️', '🧭', '⏱️', '⏲️', '⏰', '🕰️', '⌚', '📡', '🔋', '🔌', '💸', '💵', '💴', '💶', '💷', '💰', '💳', '💎', '⚖️', '🧰', '🔧', '🔨', '⚒️', '🛠️', '⛏️', '🪚', '🔩', '⚙️', '🧱', '⛓️', '🧲', '🔫', '💣', '🧨', '🪓', '🔪', '🗡️', '⚔️', '🛡️', '🚬', '⚰️', '🪦', '⚱️', '🏺', '🔮', '📿', '🧿', '💈', '⚗️', '🔭', '🔬', '🕳️', '🩹', '🩺', '💊', '💉', '🩸', '🧬', '🦠', '🧫', '🧪', '🌡️', '🧹', '🪠', '🧺', '🧻', '🚽', '🚰', '🚿', '🛁', '🛀', '🧼', '🪥', '🪒', '🧽', '🪣', '🧴', '🛎️', '🔑', '🗝️', '🚪', '🪑', '🛋️', '🛏️', '🛌', '🧸', '🪆', '🖼️', '🪞', '🪟', '🛍️', '🛒', '🎁', '🎈', '🎏', '🎀', '🪄', '🎊', '🎉', '🎎', '🏮', '🎐', '🧧', '✉️', '📩', '📨', '📧', '💌', '📥', '📤', '📦', '🏷️', '📪', '📫', '📬', '📭', '📮', '📯', '📜', '📃', '📄', '📑', '🧾', '📊', '📈', '📉', '🗒️', '🗓️', '📆', '📅', '🗑️', '📇', '🗃️', '🗳️', '🗄️', '📋', '📁', '📂', '🗂️', '🗞️', '📰', '📓', '📔', '📒', '📕', '📗', '📘', '📙', '📚', '📖', '🔖', '🧷', '🔗', '📎', '🖇️', '📐', '📏', '🧮', '📌', '📍', '✂️', '🖊️', '🖋️', '✒️', '🖌️', '🖍️', '📝', '✏️', '🔍', '🔎', '🔏', '🔐', '🔒', '🔓'
        ]
    },
    'symbols': {
        icon: '❤️',
        label: 'Simboli',
        emojis: [
            '❤️', '🧡', '💛', '💚', '💙', '💜', '🖤', '🤍', '🤎', '💔', '❣️', '💕', '💞', '💓', '💗', '💖', '💘', '💝', '💟', '☮️', '✝️', '☪️', '🕉️', '☸️', '✡️', '🔯', '🕎', '☯️', '☦️', '🛐', '⛎', '♈', '♉', '♊', '♋', '♌', '♍', '♎', '♏', '♐', '♑', '♒', '♓', '🆔', '⚛️', '🉑', '☢️', '☣️', '📴', '📳', '🈶', '🈚', '🈸', '🈺', '🈷️', '✴️', '🆚', '💮', '🉐', '㊙️', '㊗️', '🈴', '🈵', '🈹', '🈲', '🅰️', '🅱️', '🆎', '🆑', '🅾️', '🆘', '❌', '⭕', '🛑', '⛔', '📛', '🚫', '💯', '💢', '♨️', '🚷', '🚯', '🚳', '🚱', '🔞', '📵', '🚭', '❗', '❕', '🔃', '🔄', '🔙', '🔚', '🔛', '🔜', '🔝', '🔞', '✔️', '☑️', '🔘', '🔴', '🟠', '🟡', '🟢', '🔵', '🟣', '⚫', '⚪', '🟤', '🔺', '🔻', '🔸', '🔹', '🔶', '🔷', '🔳', '🔲', '▪️', '▫️', '◾', '◽', '◼️', '◻️', '🟥', '🟧', '🟨', '🟩', '🟦', '🟪', '⬛', '⬜', '🟫', '🔶', '🔷', '🔸', '🔹'
        ]
    },
    'flags': {
        icon: '🚩',
        label: 'Bandiere',
        emojis: [
            '🏁', '🚩', '🎌', '🏴', '🏳️', '🏳‍🌈', '🇦🇨', '🇦🇩', '🇦🇪', '🇦🇫', '🇦🇬', '🇦🇮', '🇦🇱', '🇦🇲', '🇦🇳', '🇦🇵', '🇦🇶', '🇦🇷', '🇦🇸', '🇦🇹', '🇦🇺', '🇦🇼', '🇦🇽', '🇦🇿', '🇧🇦', '🇧🇩', '🇧🇪', '🇧🇫', '🇧🇬', '🇧🇭', '🇧🇮', '🇧🇯', '🇧🇰', '🇧🇱', '🇧🇲', '🇧🇳', '🇧🇴', '🇧🇵', '🇧🇶', '🇧🇷', '🇧🇸', '🇧🇹', '🇧🇻', '🇧🇼', '🇧🇽', '🇧🇾', '🇧🇿', '🇨🇦', '🇨🇨', '🇨🇩', '🇨🇫', '🇨🇬', '🇨🇭', '🇨🇮', '🇨🇰', '🇨🇱', '🇨🇲', '🇨🇳', '🇨🇴', '🇨🇵', '🇨🇷', '🇨🇺', '🇨🇻', '🇨🇼', '🇨🇽', '🇨🇾', '🇨🇿', '🇩🇪', '🇩🇯', '🇩🇰', '🇩🇲', '🇩🇴', '🇩🇿', '🇪🇨', '🇪🇪', '🇪🇬', '🇪🇭', '🇪🇷', '🇪🇸', '🇪🇹', '🇪🇺', '🇪🇻', '🇫🇮', '🇫🇯', '🇫🇰', '🇫🇲', '🇫🇭', '🇫🇷', '🇬🇪', '🇬🇭', '🇬🇮', '🇬🇱', '🇬🇲', '🇬🇳', '🇬🇵', '🇬🇶', '🇬🇷', '🇬🇸', '🇬🇹', '🇬🇺', '🇬🇼', '🇬🇾', '🇭🇰', '🇭🇳', '🇭🇷', '🇭🇹', '🇭🇺', '🇮🇨', '🇮🇩', '🇮🇪', '🇮🇫', '🇮🇬', '🇮🇭', '🇮🇮', '🇮🇱', '🇮🇲', '🇮🇳', '🇮🇵', '🇮🇶', '🇮🇷', '🇮🇸', '🇮🇹', '🇯🇪', '🇯🇲', '🇯🇴', '🇯🇵', '🇰🇪', '🇰🇬', '🇰🇭', '🇰🇮', '🇰🇲', '🇰🇳', '🇰🇵', '🇰🇷', '🇰🇼', '🇰🇾', '🇰🇿', '🇱🇦', '🇱🇧', '🇱🇨', '🇱🇮', '🇱🇰', '🇱🇷', '🇱🇸', '🇱🇹', '🇱🇺', '🇱🇻', '🇱🇾', '🇲🇦', '🇲🇨', '🇲🇩', '🇲🇪', '🇲🇫', '🇲🇬', '🇲🇭', '🇲🇰', '🇲🇱', '🇲🇲', '🇲🇳', '🇲🇵', '🇲🇶', '🇲🇷', '🇲🇸', '🇲🇹', '🇲🇺', '🇲🇻', '🇲🇼', '🇲🇽', '🇲🇾', '🇲🇿', '🇳🇦', '🇳🇨', '🇳🇪', '🇳🇫', '🇳🇬', '🇳🇮', '🇳🇱', '🇳🇵', '🇳🇷', '🇳🇺', '🇳🇻', '🇳🇼', '🇳🇿', '🇴🇲', '🇵🇦', '🇵🇪', '🇵🇫', '🇵🇬', '🇵🇭', '🇵🇰', '🇵🇱', '🇵🇲', '🇵🇳', '🇵🇴', '🇵🇵', '🇶🇦', '🇷🇪', '🇷🇸', '🇷🇺', '🇷🇼', '🇸🇦', '🇸🇧', '🇸🇨', '🇸🇩', '🇸🇪', '🇸🇫', '🇸🇬', '🇸🇭', '🇸🇮', '🇸🇯', '🇸🇰', '🇸🇱', '🇸🇲', '🇸🇳', '🇸🇵', '🇸🇶', '🇸🇷', '🇸🇸', '🇸🇹', '🇸🇻', '🇸🇾', '🇸🇿', '🇹🇦', '🇹🇨', '🇹🇩', '🇹🇫', '🇹🇬', '🇹🇭', '🇹🇯', '🇹🇰', '🇹🇱', '🇹🇲', '🇹🇳', '🇹🇵', '🇹🇷', '🇹🇹', '🇹🇻', '🇹🇼', '🇹🇿', '🇺🇦', '🇺🇬', '🇺🇳', '🇺🇸', '🇺🇾', '🇺🇿', '🇻🇦', '🇻🇨', '🇻🇪', '🇻🇬', '🇻🇮', '🇻🇳', '🇻🇺', '🇼🇫', '🇼🇸', '🇼🇺', '🇼🇽', '🇿🇦', '🇿🇲', '🇿🇼', '🏴󠁧󠁢󠁥󠁮󠁧󠁿', '🏴󠁧󠁢󠁳󠁣󠁴󠁿', '🏴󠁧󠁢󠁷󠁬󠁳󠁿'
        ]
    }
};

// Initialize emoji picker
function initEmojiPicker() {
    const pickers = document.querySelectorAll('[id^="emojiPicker-"]');

    pickers.forEach((picker, pickerIndex) => {
        if (picker.dataset.initialized) return;
        picker.dataset.initialized = 'true';

        createEmojiPickerHTML(picker, pickerIndex);
    });
}

// Create emoji picker HTML
function createEmojiPickerHTML(picker, pickerIndex) {
    const categoriesHTML = Object.entries(emojiCategories).map(([key, cat]) => `
        <button onclick="switchEmojiCategory('${key}', ${pickerIndex})"
            class="emoji-tab-btn w-10 h-10 flex items-center justify-center rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors ${key === 'smileys' ? 'bg-orange-100 dark:bg-orange-900/30' : ''}"
            title="${cat.label}">
            <span class="text-xl">${cat.icon}</span>
        </button>
    `).join('');

    const pickerHTML = `
        <div class="emoji-picker-modern bg-white dark:bg-gray-800 rounded-2xl shadow-2xl border border-gray-200 dark:border-gray-700 overflow-hidden" 
             style="width: 360px; max-width: 90vw;">
            <!-- Category tabs -->
            <div class="flex items-center gap-1 p-2 border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900/50">
                ${categoriesHTML}
            </div>
            
            <!-- Search bar -->
            <div class="p-3 border-b border-gray-200 dark:border-gray-700">
                <div class="relative">
                    <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input type="text" 
                        id="emojiSearch-${pickerIndex}" 
                        placeholder="Cerca emoji..."
                        oninput="searchEmojis(this.value, ${pickerIndex})"
                        class="w-full pl-10 pr-4 py-2.5 bg-gray-100 dark:bg-gray-700 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-orange-500 transition-all">
                </div>
            </div>
            
            <!-- Skin tone selector -->
            <div class="flex items-center justify-center gap-1 p-2 border-b border-gray-200 dark:border-gray-700">
                <span class="text-xs text-gray-500 mr-2">Tonalità:</span>
                <button onclick="setSkinTone('light')" class="w-6 h-6 rounded-full bg-[#ffdbac] hover:ring-2 ring-orange-500 transition-all" title="Chiaro"></button>
                <button onclick="setSkinTone('medium-light')" class="w-6 h-6 rounded-full bg-[#f1c27d] hover:ring-2 ring-orange-500 transition-all" title="Medio chiaro"></button>
                <button onclick="setSkinTone('medium')" class="w-6 h-6 rounded-full bg-[#e0ac69] hover:ring-2 ring-orange-500 transition-all" title="Medio"></button>
                <button onclick="setSkinTone('medium-dark')" class="w-6 h-6 rounded-full bg-[#8d5524] hover:ring-2 ring-orange-500 transition-all" title="Medio scuro"></button>
                <button onclick="setSkinTone('dark')" class="w-6 h-6 rounded-full bg-[#3d2b1f] hover:ring-2 ring-orange-500 transition-all" title="Scuro"></button>
            </div>
            
            <!-- Category title -->
            <div id="emojiCategoryTitle-${pickerIndex}" class="px-4 py-2 text-xs font-semibold text-gray-500 uppercase tracking-wide bg-gray-50 dark:bg-gray-900/30">
                ${emojiCategories['smileys'].label}
            </div>
            
            <!-- Emoji grid -->
            <div id="emojiGrid-${pickerIndex}" class="p-3 max-h-64 overflow-y-auto scrollbar-thin"
                 style="display: grid; grid-template-columns: repeat(8, 1fr); gap: 4px;">
                ${renderEmojiGrid('smileys', pickerIndex)}
            </div>
        </div>
    `;

    picker.innerHTML = pickerHTML;
}

// Render emoji grid
function renderEmojiGrid(category, pickerIndex) {
    const emojis = emojiCategories[category]?.emojis || [];
    const titleEl = document.getElementById(`emojiCategoryTitle-${pickerIndex}`);
    if (titleEl) {
        titleEl.textContent = emojiCategories[category]?.label || '';
    }

    return emojis.map(emoji => `
        <button type="button"
            onclick="insertEmoji('${emoji}', ${pickerIndex})"
            class="emoji-btn w-9 h-9 flex items-center justify-center rounded-lg hover:bg-orange-100 dark:hover:bg-orange-900/30 transition-all transform hover:scale-125 text-2xl leading-none"
            title="${emoji}">
            ${emoji}
        </button>
    `).join('');
}

// Switch emoji category
function switchEmojiCategory(category, pickerIndex) {
    const grid = document.getElementById(`emojiGrid-${pickerIndex}`);
    const searchInput = document.getElementById(`emojiSearch-${pickerIndex}`);

    // Update active tab
    const tabs = document.querySelectorAll(`#emojiPicker-${pickerIndex} .emoji-tab-btn`);
    tabs.forEach((btn, idx) => {
        const cats = Object.keys(emojiCategories);
        btn.classList.toggle('bg-orange-100 dark:bg-orange-900/30', cats[idx] === category);
    });

    // Clear search
    if (searchInput) searchInput.value = '';

    // Render new grid
    grid.innerHTML = renderEmojiGrid(category, pickerIndex);
}

// Search emojis
function searchEmojis(value, pickerIndex) {
    const grid = document.getElementById(`emojiGrid-${pickerIndex}`);
    const titleEl = document.getElementById(`emojiCategoryTitle-${pickerIndex}`);

    // Search across all categories
    let allEmojis = [];
    Object.entries(emojiCategories).forEach(([key, cat]) => {
        cat.emojis.forEach(emoji => {
            allEmojis.push({ emoji, category: key });
        });
    });

    // Simple search (in production, use emoji names)
    let filtered = allEmojis;
    if (value) {
        filtered = allEmojis.slice(0, 64); // Limit results
    }

    if (titleEl) {
        titleEl.textContent = value ? `Risultati (${filtered.length})` : 'Tutti gli emoji';
    }

    grid.innerHTML = filtered.map(({ emoji }) => `
        <button type="button"
            onclick="insertEmoji('${emoji}', ${pickerIndex})"
            class="emoji-btn w-9 h-9 flex items-center justify-center rounded-lg hover:bg-orange-100 dark:hover:bg-orange-900/30 transition-all transform hover:scale-125 text-2xl leading-none"
            title="${emoji}">
            ${emoji}
        </button>
    `).join('');
}

// Insert emoji
function insertEmoji(emoji, pickerIndex) {
    const picker = document.querySelector(`#emojiPicker-${pickerIndex}`);
    if (!picker) return;

    const inputContainer = picker.closest('.relative');
    const input = inputContainer?.querySelector('input[type="text"]');

    if (input) {
        const start = input.selectionStart;
        const end = input.selectionEnd;
        const text = input.value;
        input.value = text.substring(0, start) + emoji + text.substring(end);
        input.focus();
        input.setSelectionRange(start + emoji.length, start + emoji.length);

        // Update Livewire
        if (input.dataset.model) {
            Livewire.dispatch('updateContent', { content: input.value });
        }
    }

    picker.classList.add('hidden');

    // Add to recent
    addToRecentEmojis(emoji);
}

// Add emoji to recent
function addToRecentEmojis(emoji) {
    let recent = JSON.parse(localStorage.getItem('chatRecentEmojis') || '[]');
    recent = recent.filter(e => e !== emoji);
    recent.unshift(emoji);
    recent = recent.slice(0, 32);
    localStorage.setItem('chatRecentEmojis', JSON.stringify(recent));
}

// Set skin tone (placeholder)
function setSkinTone(tone) {
    console.log('Skin tone set to:', tone);
}

// Global functions
window.switchEmojiCategory = switchEmojiCategory;
window.searchEmojis = searchEmojis;
window.insertEmoji = insertEmoji;
window.setSkinTone = setSkinTone;

// ========== GIF PICKER MODAL ==========
let gifSearchTimeout = null;

function debounceSearchGif(query) {
    clearTimeout(gifSearchTimeout);
    gifSearchTimeout = setTimeout(() => {
        searchGifsModal(query);
    }, 300);
}

function openGifModal() {
    const modal = document.getElementById('gifModal');
    if (!modal) return;

    // Close attachment menu if open
    document.querySelectorAll('[id^="attachmentMenu-"]').forEach(menu => {
        if (!menu.classList.contains('hidden')) {
            menu.classList.add('hidden');
        }
    });

    modal.classList.remove('hidden');
    document.body.style.overflow = 'hidden';

    // Save state to sessionStorage
    sessionStorage.setItem('gifModalOpen', 'true');

    // Load trending GIFs if not loaded
    const grid = document.getElementById('gifModalGrid');
    if (grid && grid.children.length === 0) {
        searchGifsModal('');
    }
}

function closeGifModal() {
    const modal = document.getElementById('gifModal');
    if (!modal) return;

    modal.classList.add('hidden');
    document.body.style.overflow = '';

    // Clear state from sessionStorage
    sessionStorage.removeItem('gifModalOpen');

    // Clear search
    const searchInput = document.getElementById('gifSearchInput');
    if (searchInput) searchInput.value = '';
}

async function searchGifsModal(query) {
    const grid = document.getElementById('gifModalGrid');
    const loading = document.getElementById('gifModalLoading');

    if (loading) loading.classList.remove('hidden');
    if (grid) grid.innerHTML = '';

    try {
        // Build URL for GIF search
        let url = '/api/gif/search';
        if (query) {
            url += `?q=${encodeURIComponent(query)}&limit=30`;
        } else {
            url += '?limit=30';
        }

        const response = await fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        });

        const result = await response.json();

        if (result.success && result.data && result.data.length > 0) {
            // Transform Giphy API response to our format
            const gifs = result.data.map(gif => ({
                id: gif.id,
                url: gif.images?.original?.url || gif.images?.fixed_height?.url,
                preview: gif.images?.fixed_height_small?.url || gif.images?.preview_gif?.url || gif.images?.fixed_height?.url
            }));
            renderGifModalGrid(gifs);
        } else {
            // Show error or demo GIFs
            if (result.error) {
                if (grid) grid.innerHTML = `<div class="col-span-3 text-center text-gray-500 py-8">${result.error}</div>`;
            } else {
                renderGifModalGrid(generateDemoGifs(query));
            }
        }
    } catch (error) {
        console.error('Error fetching GIFs:', error);
        // Fallback to demo GIFs on error
        renderGifModalGrid(generateDemoGifs(query));
    } finally {
        if (loading) loading.classList.add('hidden');
    }
}

function renderGifModalGrid(gifs) {
    const grid = document.getElementById('gifModalGrid');
    if (!grid) return;

    grid.innerHTML = gifs.map(gif => `
        <div class="gif-item group cursor-pointer relative overflow-hidden rounded-xl aspect-square bg-gray-100 dark:bg-gray-800 shadow-md hover:shadow-xl hover:shadow-orange-500/30 transition-all duration-300 border-2 border-transparent hover:border-orange-400 h-28 w-full"
             onclick="selectGifModal('${gif.url}')">
            <img src="${gif.preview}" 
                 alt="GIF" 
                 class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
            <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
            <div class="absolute bottom-0 left-0 right-0 p-2 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex justify-center">
                <span class="bg-orange-500 text-white text-xs px-3 py-1.5 rounded-full font-semibold shadow-lg">
                    <i class="fas fa-paper-plane mr-1"></i> Invia
                </span>
            </div>
        </div>
    `).join('');
}

function selectGifModal(gifUrl) {
    // Set the GIF value - dispatch to Livewire
    if (typeof Livewire !== 'undefined') {
        Livewire.dispatch('setGif', { url: gifUrl });

        // Small delay then trigger form submission to send the GIF
        setTimeout(() => {
            Livewire.dispatch('sendGifMessage');
        }, 100);
    }

    closeGifModal();
}

// Keep for backwards compatibility
function showGifPreviewInput(gifUrl) {
    // Preview is now handled automatically - GIF is sent directly
    console.log('GIF selected:', gifUrl);
}

function removeGifPreviewInput() {
    // Clear the GIF in Livewire
    if (typeof Livewire !== 'undefined') {
        Livewire.dispatch('setGif', { url: null });
    }
}

// Make functions global
window.openGifModal = openGifModal;
window.closeGifModal = closeGifModal;
window.searchGifsModal = searchGifsModal;
window.selectGifModal = selectGifModal;
window.removeGifPreviewInput = removeGifPreviewInput;
window.debounceSearchGif = debounceSearchGif;

// ========== MESSAGE ACTIONS ==========
function editMessage(messageId, content) {
    // Find input using simpler selector
    const input = document.querySelector('input[placeholder="Scrivi un messaggio..."]');
    if (input) {
        input.value = content;
        input.focus();
        input.dataset.editingMessageId = messageId;

        // Add visual indicator
        input.classList.add('ring-2', 'ring-orange-500', 'border-orange-500');

        // Move cursor to end
        const length = input.value.length;
        input.setSelectionRange(length, length);

        if (typeof Livewire !== 'undefined') {
            Livewire.dispatch('setEditingMessage', { messageId: messageId, content: content });
        }
    }
}

function deleteMessage(messageId) {
    if (confirm('Sei sicuro di voler eliminare questo messaggio?')) {
        if (typeof Livewire !== 'undefined') {
            Livewire.dispatch('deleteMessage', { messageId: messageId });
        }
    }
}

function reactToMessage(messageId) {
    if (typeof Livewire !== 'undefined') {
        Livewire.dispatch('reactToMessage', { messageId: messageId });
    }
}

window.editMessage = editMessage;
window.deleteMessage = deleteMessage;
window.reactToMessage = reactToMessage;

// ========== GIF PICKER (Legacy - kept for compatibility) ==========
function initGifPicker() {
    const gifButtons = document.querySelectorAll('[data-gif-picker]');

    gifButtons.forEach((btn, idx) => {
        if (btn.dataset.initialized) return;
        btn.dataset.initialized = 'true';

        btn.addEventListener('click', () => openGifModal());
    });
}

function toggleGifPicker(pickerIndex) {
    const picker = document.getElementById(`gifPicker-${pickerIndex}`);
    if (!picker) return;

    // Close attachment menu if open (find any attachment menu)
    document.querySelectorAll('[id^="attachmentMenu-"]').forEach(menu => {
        if (!menu.classList.contains('hidden')) {
            menu.classList.add('hidden');
        }
    });

    picker.classList.toggle('hidden');

    if (!picker.classList.contains('hidden')) {
        const searchInput = picker.querySelector('input[type="text"]');
        if (searchInput && !picker.dataset.loaded) {
            searchGifs('', pickerIndex);
            picker.dataset.loaded = 'true';
        }
    }
}

async function searchGifs(query, pickerIndex) {
    const grid = document.getElementById(`gifGrid-${pickerIndex}`);
    const loading = document.getElementById(`gifLoading-${pickerIndex}`);

    if (loading) loading.classList.remove('hidden');

    try {
        // Build URL for GIF search
        let url = '/api/gif/search';
        if (query) {
            url += `?q=${encodeURIComponent(query)}&limit=25`;
        } else {
            url += '?limit=25';
        }

        const response = await fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        });

        const result = await response.json();

        if (result.success && result.data && result.data.length > 0) {
            // Transform Giphy API response to our format
            const gifs = result.data.map(gif => ({
                id: gif.id,
                url: gif.images?.original?.url || gif.images?.fixed_height?.url,
                preview: gif.images?.fixed_height_small?.url || gif.images?.preview_gif?.url || gif.images?.fixed_height?.url
            }));
            renderGifGrid(gifs, pickerIndex);
        } else {
            // Show error or fallback to demo GIFs
            if (result.error) {
                console.warn('Giphy API returned error:', result.error);
                grid.innerHTML = `<div class="col-span-3 text-center text-gray-500 py-4 text-sm">${result.error}</div>`;
            } else {
                const demoGifs = generateDemoGifs(query);
                renderGifGrid(demoGifs, pickerIndex);
            }
        }
    } catch (error) {
        console.error('Error fetching GIFs:', error);
        // Fallback to demo GIFs on error
        const demoGifs = generateDemoGifs(query);
        renderGifGrid(demoGifs, pickerIndex);
    } finally {
        if (loading) loading.classList.add('hidden');
    }
}

function generateDemoGifs(query) {
    const demoGifs = [
        'https://media.giphy.com/media/3o7TKTDn9ozRYGXaQU/giphy.gif',
        'https://media.giphy.com/media/l0MYt5jPR6QX5pnqM/giphy.gif',
        'https://media.giphy.com/media/xUPGcguWZHRC2HyBRS/giphy.gif',
        'https://media.giphy.com/media/26u4cqiYI30juCOGY/giphy.gif',
        'https://media.giphy.com/media/3oEjHAUOqG3lSS0f1C/giphy.gif',
        'https://media.giphy.com/media/l3q2K5jinAlChoCLS/giphy.gif',
    ];

    return demoGifs.map((url, idx) => ({
        id: `demo-${idx}`,
        url: url,
        preview: url
    }));
}

function renderGifGrid(gifs, pickerIndex) {
    const grid = document.getElementById(`gifGrid-${pickerIndex}`);
    if (!grid) return;

    grid.innerHTML = gifs.map(gif => `
        <div class="gif-item cursor-pointer overflow-hidden rounded-lg hover:opacity-80 transition-opacity"
             onclick="selectGif('${gif.url}', ${pickerIndex})">
            <img src="${gif.preview}" 
                 alt="GIF" 
                 class="w-full h-24 object-cover"
                 loading="lazy">
        </div>
    `).join('');
}

function selectGif(gifUrl, pickerIndex) {
    const gifInput = document.getElementById(`gifInput-${pickerIndex}`);

    if (gifInput) {
        gifInput.value = gifUrl;
        gifInput.dataset.gifUrl = gifUrl;
        showGifPreview(gifUrl, pickerIndex);
    }

    document.getElementById(`gifPicker-${pickerIndex}`)?.classList.add('hidden');
}

function showGifPreview(gifUrl, pickerIndex) {
    let preview = document.getElementById(`gifPreview-${pickerIndex}`);

    if (!preview) {
        const inputContainer = document.getElementById(`gifPicker-${pickerIndex}`)?.closest('.flex');
        if (!inputContainer) return;

        preview = document.createElement('div');
        preview.id = `gifPreview-${pickerIndex}`;
        preview.className = 'absolute bottom-16 left-4 bg-white dark:bg-gray-800 rounded-xl shadow-lg p-2 z-20';
        inputContainer.appendChild(preview);
    }

    preview.innerHTML = `
        <button type="button" onclick="removeGifPreview(${pickerIndex})"
            class="absolute -top-2 -right-2 w-6 h-6 bg-red-500 text-white rounded-full flex items-center justify-center text-xs hover:bg-red-600 transition-colors z-10">
            <i class="fas fa-times"></i>
        </button>
        <img src="${gifUrl}" alt="GIF Preview" class="w-32 h-24 object-cover rounded-lg">
    `;
    preview.classList.remove('hidden');
}

function removeGifPreview(pickerIndex) {
    const preview = document.getElementById(`gifPreview-${pickerIndex}`);
    const input = document.getElementById(`gifInput-${pickerIndex}`);

    if (preview) preview.classList.add('hidden');
    if (input) {
        input.value = '';
        delete input.dataset.gifUrl;
    }
}

window.toggleGifPicker = toggleGifPicker;
window.searchGifs = searchGifs;
window.selectGif = selectGif;
window.showGifPreview = showGifPreview;
window.removeGifPreview = removeGifPreview;

// ========== KEYBOARD NAVIGATION ==========
function initKeyboardNavigation() {
    document.addEventListener('keydown', (e) => {
        if (!chatLightbox || chatLightbox.classList.contains('hidden')) return;

        switch (e.key) {
            case 'Escape':
                closeChatLightbox();
                break;
            case 'ArrowLeft':
                navigateChatMedia(-1);
                break;
            case 'ArrowRight':
                navigateChatMedia(1);
                break;
        }
    });
}

// ========== CSS STYLES ==========
const chatStyles = `
    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.95); }
            to { opacity: 1; transform: scale(1); }
        }
        
        .scrollbar-thin::-webkit-scrollbar {
            width: 6px;
        }
        
        .scrollbar-thin::-webkit-scrollbar-track {
            background: transparent;
        }
        
        .scrollbar-thin::-webkit-scrollbar-thumb {
            background: rgba(249, 115, 22, 0.3);
            border-radius: 3px;
        }
        
        .scrollbar-thin::-webkit-scrollbar-thumb:hover {
            background: rgba(249, 115, 22, 0.5);
        }
        
        #chatLightbox .fas, #chatLightbox .far {
            font-weight: 900;
        }
        
        .emoji-btn {
            transition: all 0.15s ease;
        }
        
        .emoji-btn:hover {
            transform: scale(1.2) !important;
        }
        
        .gif-item {
            transition: transform 0.2s ease;
        }
        
        .gif-item:hover {
            transform: scale(1.05);
        }
        
        .emoji-tab-btn.active {
            background-color: rgba(249, 115, 22, 0.1);
        }
        
        .emoji-picker-modern {
            animation: fadeIn 0.2s ease-out;
        }
    </style>
`;

document.head.insertAdjacentHTML('beforeend', chatStyles);

// ========== LIVEWIRE ==========
window.Livewire.on('chatRefreshed', () => {
    setTimeout(() => {
        initChatLightbox();
        initEmojiPicker();
    }, 100);
});

// Restore GIF modal state after Livewire refresh
function restoreGifModalState() {
    const isOpen = sessionStorage.getItem('gifModalOpen') === 'true';
    const modal = document.getElementById('gifModal');
    if (modal && isOpen) {
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }
}

// Listen for Livewire updates to restore modal state
document.addEventListener('livewire:updated', restoreGifModalState);
document.addEventListener('livewire:load', restoreGifModalState);
