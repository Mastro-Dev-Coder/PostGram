import './bootstrap';
import './chat.js';
import './story.js';
import './story-create.js';
import './story-templates.js';
import './icons-solar.js';
import './components/EmojiPicker.js';
import './components/story-viewer-controller.js';
import './facebook-emoji-input.js';

// Close language dropdown when clicking outside
const languageDropdown = document.getElementById('languageDropdown');
const languageToggle = document.getElementById('languageToggle');
if (languageDropdown && languageToggle) {
    document.addEventListener('click', function (e) {
        if (!languageDropdown.classList.contains('hidden')) {
            if (!e.target.closest('#languageToggle') && !e.target.closest('#languageDropdown')) {
                languageDropdown.classList.add('hidden');
            }
        }
    });
}

// Language dropdown toggle
document.addEventListener('DOMContentLoaded', function () {
    const languageToggle = document.getElementById('languageToggle');
    const languageDropdown = document.getElementById('languageDropdown');

    if (languageToggle && languageDropdown) {
        languageToggle.addEventListener('click', function (e) {
            e.stopPropagation();
            languageDropdown.classList.toggle('hidden');
        });
    }
});

// Keep emoji rendering stable after Livewire DOM updates
document.addEventListener('livewire:init', () => {
    if (window.Livewire?.hook) {
        Livewire.hook('message.processed', () => {
            if (window.facebookEmoji?.init) {
                window.facebookEmoji.init(document);
            }
        });
    }
});
