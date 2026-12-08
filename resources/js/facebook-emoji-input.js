function escapeHtml(text) {
    return text
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

function escapeAttr(text) {
    return String(text ?? '')
        .replace(/&/g, '&amp;')
        .replace(/"/g, '&quot;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;');
}

function splitGraphemes(text) {
    if (typeof Intl !== 'undefined' && typeof Intl.Segmenter === 'function') {
        const segmenter = new Intl.Segmenter(undefined, { granularity: 'grapheme' });
        return Array.from(segmenter.segment(text), (part) => part.segment);
    }
    return Array.from(text);
}

function isEmojiLike(segment) {
    if (!segment) return false;
    try {
        if (/\p{Extended_Pictographic}/u.test(segment)) return true;
    } catch {
        // Fallback for environments without Unicode property escapes support.
    }
    if (segment.includes('\u200d') || segment.includes('\ufe0f')) return true;

    // Fallback by codepoint ranges (covers modern emoji blocks like U+1FAE4).
    return Array.from(segment).some((char) => {
        const cp = char.codePointAt(0) || 0;
        return (
            (cp >= 0x1f000 && cp <= 0x1ffff) || // main emoji/symbol planes
            (cp >= 0x2600 && cp <= 0x27bf) || // misc symbols + dingbats
            (cp >= 0x2300 && cp <= 0x23ff) || // technical symbols often used in emoji
            (cp >= 0xfe00 && cp <= 0xfe0f) || // variation selectors
            (cp >= 0x1f1e6 && cp <= 0x1f1ff) // regional indicators (flags)
        );
    });
}

function unifiedFromNative(nativeEmoji) {
    if (!nativeEmoji || !isEmojiLike(nativeEmoji)) return '';

    if (window.EmojiMart && typeof window.EmojiMart.getEmojiDataFromNative === 'function') {
        const data = window.EmojiMart.getEmojiDataFromNative(nativeEmoji);
        const skin = data?.skins?.[0];
        const unified = (skin?.unified || data?.unified || '').toLowerCase();
        if (unified) return unified;
    }

    return Array.from(nativeEmoji)
        .map((char) => char.codePointAt(0).toString(16))
        .join('-')
        .toLowerCase();
}

function toFacebookEmojiHtml(text) {
    const segments = splitGraphemes(text || '');
    return segments
        .map((segment) => {
            const unified = unifiedFromNative(segment);
            if (!unified) return escapeHtml(segment);

            // Use deterministic image rendering to keep input, note and comments consistent.
            const src = `https://cdn.jsdelivr.net/npm/emoji-datasource-facebook/img/facebook/64/${unified}.png`;
            return `<img src="${src}" alt="${escapeHtml(segment)}" draggable="false" class="facebook-emoji-glyph">`;
        })
        .join('');
}

function renderFacebookEmojiElement(el, text = null) {
    if (!el) return;
    const source = text !== null ? String(text) : (el.dataset.facebookEmojiText ?? el.textContent ?? '');
    // Avoid re-triggering attribute observers with the same value on every render.
    if (el.dataset.facebookEmojiText !== source) {
        el.dataset.facebookEmojiText = source;
    }
    el.innerHTML = toFacebookEmojiHtml(source).replace(/\n/g, '<br>');
    el.dataset.facebookEmojiLastRendered = source;
}

function hydrateFacebookEmoji(root = document) {
    const nodes = root.querySelectorAll?.('[data-facebook-emoji-render]') ?? [];
    nodes.forEach((el) => renderFacebookEmojiElement(el));
}

function copyFieldTextStyles(field, mirror) {
    const style = window.getComputedStyle(field);
    const props = [
        'fontFamily',
        'fontSize',
        'fontWeight',
        'fontStyle',
        'lineHeight',
        'letterSpacing',
        'textTransform',
        'textAlign',
        'paddingTop',
        'paddingRight',
        'paddingBottom',
        'paddingLeft',
        'borderRadius',
    ];
    props.forEach((prop) => {
        mirror.style[prop] = style[prop];
    });
}

function ensureMirror(field) {
    if (field.dataset.facebookEmojiEnhanced === '1') {
        const existingMirror = field.parentElement?.querySelector('.facebook-emoji-input-mirror');
        if (existingMirror) return;
    }

    const parent = field.parentElement;
    if (!parent) return;

    if (!parent.classList.contains('relative')) {
        parent.classList.add('relative');
    }

    // Remove stale mirrors left by Livewire DOM morphs before recreating.
    parent.querySelectorAll(':scope > .facebook-emoji-input-mirror').forEach((mirrorEl) => mirrorEl.remove());

    const mirror = document.createElement('div');
    mirror.className = 'facebook-emoji-input-mirror pointer-events-none absolute inset-0 overflow-hidden';
    mirror.setAttribute('aria-hidden', 'true');
    parent.appendChild(mirror);

    copyFieldTextStyles(field, mirror);

    field.dataset.facebookEmojiActive = '1';
    field.style.color = 'transparent';
    field.style.caretColor = 'currentColor';
    field.dataset.facebookEmojiEnhanced = '1';
    field.dataset.facebookEmojiMirror = '1';

    const syncMirrorScroll = () => {
        mirror.scrollTop = field.scrollTop;
        mirror.scrollLeft = field.scrollLeft;
    };

    const render = () => {
        const value = field.value || '';
        if (!value) {
            const placeholder = field.dataset.facebookEmojiPlaceholder || field.getAttribute('placeholder') || '';
            mirror.innerHTML = placeholder ? `<span class="facebook-emoji-placeholder">${escapeHtml(placeholder)}</span>` : '';
        } else {
            mirror.innerHTML = toFacebookEmojiHtml(value).replace(/\n/g, '<br>');
        }
        syncMirrorScroll();
    };

    field.addEventListener('input', render);
    field.addEventListener('change', render);
    field.addEventListener('scroll', syncMirrorScroll);
    window.addEventListener('resize', () => copyFieldTextStyles(field, mirror));

    render();
}

function initFacebookEmojiInputs(root = document) {
    const fields = root.querySelectorAll('[data-facebook-emoji-input]');
    fields.forEach((field) => ensureMirror(field));
}

function initFacebookEmoji(root = document) {
    initFacebookEmojiInputs(root);
    hydrateFacebookEmoji(root);
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => initFacebookEmoji(document), { once: true });
} else {
    initFacebookEmoji(document);
}

const observer = new MutationObserver((mutations) => {
    for (const mutation of mutations) {
        if (mutation.type === 'characterData') {
            const parentEl = mutation.target?.parentElement;
            if (parentEl?.matches?.('[data-facebook-emoji-render]')) {
                renderFacebookEmojiElement(parentEl);
            }
            continue;
        }

        if (mutation.type === 'attributes') {
            const target = mutation.target;
            if (
                target instanceof HTMLElement &&
                target.matches('[data-facebook-emoji-render]') &&
                mutation.attributeName === 'data-facebook-emoji-text'
            ) {
                const nextText = target.dataset.facebookEmojiText ?? '';
                if (target.dataset.facebookEmojiLastRendered === nextText) {
                    continue;
                }
                renderFacebookEmojiElement(target);
            }
            continue;
        }

        mutation.addedNodes.forEach((node) => {
            if (!(node instanceof HTMLElement)) return;
            initFacebookEmoji(node);
            if (node.matches?.('[data-facebook-emoji-render]')) {
                renderFacebookEmojiElement(node);
            }
        });
    }
});

if (document.body) {
    observer.observe(document.body, {
        childList: true,
        subtree: true,
        characterData: true,
        attributes: true,
        attributeFilter: ['data-facebook-emoji-text'],
    });
}

window.renderFacebookEmoji = renderFacebookEmojiElement;
window.hydrateFacebookEmoji = hydrateFacebookEmoji;
window.facebookEmoji = {
    toHtml: toFacebookEmojiHtml,
    renderElement: renderFacebookEmojiElement,
    hydrate: hydrateFacebookEmoji,
    init: initFacebookEmoji,
};

document.addEventListener('livewire:navigated', () => initFacebookEmoji(document));
document.addEventListener('livewire:updated', () => initFacebookEmoji(document));
