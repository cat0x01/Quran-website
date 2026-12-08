'use strict';

const grid = document.querySelector('#grid');
const search = document.querySelector('#search');
const modal = document.querySelector('#modal');
const title = document.querySelector('#modalTitle');
const ayahs = document.querySelector('#ayahs');
const closeButton = document.querySelector('#close');
const themeButton = document.querySelector('#themeBtn');

const audio = new Audio();
const audioBase = 'https://cdn.islamic.network/quran/audio/128/ar.alafasy/';
let surahs = [];
let quranDataRequest;
let audioRequest = 0;
let readingRequest = 0;
let readingTrigger;
let activeSurahNumber = null;
let playbackMessage = '';

function message(container, text, className = 'empty') {
    const element = document.createElement('div');
    element.className = className;
    element.setAttribute('role', 'status');
    element.textContent = text;
    container.replaceChildren(element);
}

function loadQuranData() {
    if (!quranDataRequest) {
        quranDataRequest = fetch('src/quran-data.json')
            .then(response => {
                if (!response.ok) {
                    throw new Error('Quran data: HTTP ' + response.status);
                }
                return response.json();
            })
            .then(data => {
                if (!Array.isArray(data) || data.length !== 114) {
                    throw new Error('Quran data: expected 114 surahs');
                }
                return data;
            })
            .catch(error => {
                quranDataRequest = undefined;
                throw error;
            });
    }

    return quranDataRequest;
}

async function getSurah(number) {
    const data = await loadQuranData();
    const surah = data[number - 1];
    if (surah?.number !== number || !Array.isArray(surah.ayahs)) {
        throw new Error('Quran data: invalid surah ' + number);
    }
    return surah;
}

function makeButton(text, className, onClick) {
    const button = document.createElement('button');
    button.type = 'button';
    button.className = className;
    button.textContent = text;
    button.addEventListener('click', onClick);
    return button;
}

function surahCard(surah, index) {
    const card = document.createElement('article');
    card.className = 'card';
    card.dataset.surahNumber = String(surah.number);
    card.style.animationDelay = Math.min(index, 12) * 0.025 + 's';

    const heading = document.createElement('h2');
    const english = document.createElement('span');
    english.textContent = '(' + surah.englishName + ')';
    heading.append(surah.name + ' ', english);

    const meta = document.createElement('div');
    meta.className = 'meta';
    const origin = surah.revelationType === 'Meccan' ? 'مكية' : 'مدنية';
    meta.textContent = 'عدد الآيات: ' + surah.numberOfAyahs + ' · ' + origin;

    const actions = document.createElement('div');
    actions.className = 'actions';
    const listenButton = makeButton('▶ استماع', 'play', () => playSurah(surah));
    const stopButton = makeButton('إيقاف التلاوة', 'stop-audio', () => {
        if (activeSurahNumber === surah.number) {
            listenButton.focus();
            stopPlayback();
        }
    });
    actions.append(
        makeButton('عرض السورة', '', event => openSurah(surah, event.currentTarget)),
        listenButton,
        stopButton
    );

    const status = document.createElement('p');
    status.className = 'card-audio-status';
    status.setAttribute('role', 'status');
    card.append(heading, meta, actions, status);
    updateCardPlayback(card);
    return card;
}

function filterSurahs() {
    const query = search.value.trim().toLowerCase();
    const normalizeArabic = text => text.normalize('NFD').replace(/\p{M}/gu, '');
    const matching = surahs.filter(surah =>
        normalizeArabic(surah.name).includes(normalizeArabic(query)) ||
        surah.englishName.toLowerCase().includes(query) ||
        String(surah.number).includes(query)
    );

    if (matching.length === 0) {
        message(grid, 'لم يُعثر على سورة تطابق البحث.');
        return;
    }
    grid.replaceChildren(...matching.map(surahCard));
}

async function loadSurahs() {
    search.disabled = true;
    try {
        surahs = await loadQuranData();
        filterSurahs();
        search.disabled = false;
    } catch {
        message(grid, 'تعذر تحميل السور. ');
        grid.firstElementChild.append(makeButton('إعادة المحاولة', '', loadSurahs));
    }
}

async function openSurah(surah, trigger) {
    const request = ++readingRequest;
    readingTrigger = trigger;
    title.textContent = surah.name;
    modal.classList.add('show');
    message(ayahs, 'جارٍ تحميل السورة كاملة…', 'loading');
    closeButton.focus();

    try {
        const data = await getSurah(surah.number);
        if (request !== readingRequest) return;

        const text = document.createElement('div');
        text.className = 'ayah';
        for (const ayah of data.ayahs) {
            const number = document.createElement('span');
            number.className = 'num';
            number.textContent = '﴿' + ayah.numberInSurah + '﴾';
            text.append(ayah.text + ' ', number, ' ');
        }
        ayahs.replaceChildren(text);
    } catch {
        if (request === readingRequest) message(ayahs, 'تعذر تحميل السورة');
    }
}

function closeSurah() {
    if (!modal.classList.contains('show')) return;

    ++readingRequest;
    modal.classList.remove('show');
    readingTrigger?.focus();
}

function updateCardPlayback(card) {
    const isActive = Number(card.dataset.surahNumber) === activeSurahNumber;
    card.querySelector('.stop-audio').disabled = !isActive;

    const status = card.querySelector('.card-audio-status');
    status.textContent = isActive ? playbackMessage : '';
    status.hidden = !status.textContent;
}

function showPlaybackMessage(text) {
    playbackMessage = text;
    grid.querySelectorAll('[data-surah-number]').forEach(updateCardPlayback);
}

function stopPlayback() {
    // Invalidate pending fetches and prevent an old ayah from starting the next one.
    ++audioRequest;
    audio.onended = null;
    audio.onerror = null;
    audio.pause();
    audio.removeAttribute('src');
    audio.load();
    activeSurahNumber = null;
    showPlaybackMessage('');
}

async function playSurah(surah) {
    stopPlayback();
    const request = audioRequest;
    activeSurahNumber = surah.number;
    showPlaybackMessage('جارٍ تحميل التلاوة: ' + surah.name);

    const showError = () => {
        if (request === audioRequest) {
            showPlaybackMessage('تعذّر تشغيل التلاوة. تحقّق من اتصالك بالإنترنت وحاول مجددًا.');
        }
    };

    try {
        const data = await getSurah(surah.number);
        if (request !== audioRequest) return;

        let index = 0;
        const nextAyah = async () => {
            if (request !== audioRequest) return;
            if (index === data.ayahs.length) {
                stopPlayback();
                return;
            }

            const verse = data.ayahs[index++];
            audio.src = audioBase + verse.number + '.mp3';
            try {
                await audio.play();
                if (request === audioRequest) showPlaybackMessage('الآن: ' + surah.name);
            } catch {
                showError();
            }
        };

        audio.onended = nextAyah;
        audio.onerror = showError;
        await nextAyah();
    } catch {
        showError();
    }
}

function applyTheme(dark) {
    document.body.classList.toggle('dark', dark);
    themeButton.textContent = dark ? '☀ الوضع النهاري' : '☾ الوضع الليلي';
    themeButton.setAttribute('aria-pressed', String(dark));
}

themeButton.addEventListener('click', () => {
    const dark = !document.body.classList.contains('dark');
    applyTheme(dark);
    try {
        localStorage.setItem('theme', dark ? 'dark' : 'light');
    } catch {
        // The current theme still works when storage is unavailable.
    }
});

search.addEventListener('input', filterSurahs);
closeButton.addEventListener('click', closeSurah);
modal.addEventListener('click', event => {
    if (event.target === modal) closeSurah();
});
document.addEventListener('keydown', event => {
    if (event.key === 'Escape') closeSurah();
});

try {
    applyTheme(localStorage.getItem('theme') === 'dark');
} catch {
    applyTheme(false);
}
loadSurahs();
