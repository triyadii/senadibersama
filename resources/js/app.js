/**
 * Undangan Senadi — 2.5D Storybook Camera Invitation Engine
 * Translates a cinematic illustrated motion invitation into an interactive web experience.
 */

const STORY_BEATS = [
    { id: 'cover', sceneIndex: 0, label: 'Sampul', durationMs: 4600 },
    { id: 'doves', sceneIndex: 1, label: 'Tied the Knot', durationMs: 5200 },
    { id: 'door', sceneIndex: 2, label: 'Pintu Undangan', durationMs: 5000 },
    { id: 'room-full', sceneIndex: 3, roomFocus: 'full', label: 'Ruang Tamu', durationMs: 4600 },
    { id: 'room-bride', sceneIndex: 3, roomFocus: 'bride', label: 'Mempelai Wanita', durationMs: 4600 },
    { id: 'room-groom', sceneIndex: 3, roomFocus: 'groom', label: 'Mempelai Pria', durationMs: 4600 },
    { id: 'love-story', sceneIndex: 4, label: 'Love Story', durationMs: 7000 },
    { id: 'save-the-date', sceneIndex: 5, label: 'Save the Date', durationMs: 6500 },
    { id: 'gift', sceneIndex: 6, label: 'Wedding Gift', durationMs: 6200 },
    { id: 'gallery', sceneIndex: 7, label: 'Galeri Foto', durationMs: 7000 },
];

/**
 * Gentle romantic music-box / harp arpeggio synthesized via Web Audio API.
 * Works 100% offline with zero external audio dependencies.
 */
class RomanticMusicBox {
    constructor() {
        this.ctx = null;
        this.isPlaying = false;
        this.timer = null;
        this.step = 0;
        // Warm romantic F major / D minor / Bb major / C9 arpeggio (Hz)
        this.notes = [
            349.23, 440.0, 523.25, 659.25, 523.25, 440.0,
            293.66, 349.23, 440.0, 587.33, 440.0, 349.23,
            233.08, 349.23, 440.0, 523.25, 440.0, 349.23,
            261.63, 392.0, 440.0, 523.25, 440.0, 392.0,
        ];
    }

    start() {
        if (this.isPlaying && this.ctx && this.ctx.state === 'running') {
            return Promise.resolve(true);
        }
        const AudioCtx = window.AudioContext || window.webkitAudioContext;
        if (!AudioCtx) {
            return Promise.resolve(false);
        }
        if (!this.ctx) {
            this.ctx = new AudioCtx();
        }
        const beginLoop = () => {
            if (!this.ctx || this.ctx.state !== 'running') {
                return false;
            }
            if (!this.isPlaying) {
                this.isPlaying = true;
                this.playNextNote();
                this.timer = window.setInterval(() => this.playNextNote(), 520);
            }
            return true;
        };
        if (this.ctx.state === 'suspended') {
            return this.ctx.resume().then(() => beginLoop()).catch(() => false);
        }
        return Promise.resolve(beginLoop());
    }

    stop() {
        this.isPlaying = false;
        if (this.timer) {
            window.clearInterval(this.timer);
            this.timer = null;
        }
    }

    toggle() {
        if (this.isPlaying) {
            this.stop();
        } else {
            this.start();
        }
        return this.isPlaying;
    }

    playNextNote() {
        if (!this.ctx || !this.isPlaying) {
            return;
        }
        const now = this.ctx.currentTime;
        const freq = this.notes[this.step % this.notes.length];
        this.step += 1;

        const osc = this.ctx.createOscillator();
        const overtone = this.ctx.createOscillator();
        const gain = this.ctx.createGain();
        const overtoneGain = this.ctx.createGain();

        osc.type = 'sine';
        osc.frequency.setValueAtTime(freq, now);

        overtone.type = 'triangle';
        overtone.frequency.setValueAtTime(freq * 2, now);

        gain.gain.setValueAtTime(0.0001, now);
        gain.gain.exponentialRampToValueAtTime(0.055, now + 0.04);
        gain.gain.exponentialRampToValueAtTime(0.0001, now + 1.55);

        overtoneGain.gain.setValueAtTime(0.0001, now);
        overtoneGain.gain.exponentialRampToValueAtTime(0.012, now + 0.03);
        overtoneGain.gain.exponentialRampToValueAtTime(0.0001, now + 0.75);

        osc.connect(gain);
        overtone.connect(overtoneGain);
        gain.connect(this.ctx.destination);
        overtoneGain.connect(this.ctx.destination);

        osc.start(now);
        overtone.start(now);
        osc.stop(now + 1.6);
        overtone.stop(now + 0.8);
    }
}

document.addEventListener('DOMContentLoaded', () => {
    const stageEl = document.getElementById('storybook-stage');
    if (!stageEl) {
        return;
    }

    const scenes = Array.from(stageEl.querySelectorAll('.scene-layer'));
    const livingRoomCamera = document.getElementById('living-room-camera');
    const brideOverlay = document.getElementById('bride-focus-overlay');
    const groomOverlay = document.getElementById('groom-focus-overlay');
    const roomHint = document.getElementById('room-tap-hint');
    const pinkDoorWrap = document.getElementById('pink-door-portal');

    const dotsContainer = document.getElementById('story-dots');
    const beatLabelEl = document.getElementById('story-beat-label');
    const prevBtn = document.getElementById('btn-prev-beat');
    const nextBtn = document.getElementById('btn-next-beat');
    const autoPlayBtn = document.getElementById('btn-autoplay');
    const autoPlayLabel = document.getElementById('autoplay-label');
    const audioBtn = document.getElementById('btn-audio-toggle');
    const modeToggleBtn = document.getElementById('btn-mode-toggle');
    const modeToggleLabel = document.getElementById('mode-toggle-label');
    const progressBar = document.getElementById('autoplay-progress');

    const audioEl = document.getElementById('wedding-bg-audio');
    const audioNowPlayingEl = document.getElementById('audio-now-playing');
    const musicBox = new RomanticMusicBox();
    const isEmbeddedPreview = window.self !== window.top;
    let customAudioPlaying = false;
    let userMutedManually = false;
    let fadeInterval = null;

    const backgroundAudio = {
        isPlaying() {
            if (audioEl) {
                return customAudioPlaying && !audioEl.paused;
            }
            return musicBox.isPlaying;
        },
        start() {
            if (audioEl) {
                if (customAudioPlaying && !audioEl.paused) {
                    updateAudioUI(true);
                    return Promise.resolve(true);
                }
                if (fadeInterval) {
                    window.clearInterval(fadeInterval);
                }
                audioEl.muted = false;
                audioEl.volume = 0.05;
                const playPromise = audioEl.play();
                if (playPromise && typeof playPromise.then === 'function') {
                    return playPromise
                        .then(() => {
                            customAudioPlaying = true;
                            updateAudioUI(true);
                            fadeInterval = window.setInterval(() => {
                                if (audioEl.volume < 0.75) {
                                    audioEl.volume = Math.min(0.75, audioEl.volume + 0.08);
                                } else {
                                    window.clearInterval(fadeInterval);
                                    fadeInterval = null;
                                }
                            }, 120);
                            return true;
                        })
                        .catch(() => {
                            customAudioPlaying = false;
                            updateAudioUI(false);
                            return false;
                        });
                }
                customAudioPlaying = !audioEl.paused;
                updateAudioUI(customAudioPlaying);
                return Promise.resolve(customAudioPlaying);
            }
            return musicBox.start().then((started) => {
                updateAudioUI(started);
                return started;
            });
        },
        stop() {
            if (fadeInterval) {
                window.clearInterval(fadeInterval);
                fadeInterval = null;
            }
            if (audioEl) {
                audioEl.pause();
                customAudioPlaying = false;
                updateAudioUI(false);
                return false;
            }
            musicBox.stop();
            updateAudioUI(false);
            return false;
        },
        toggle() {
            if (this.isPlaying()) {
                userMutedManually = true;
                this.stop();
                return false;
            }
            userMutedManually = false;
            this.start();
            return true;
        },
    };

    let currentBeat = 0;
    let isAutoPlaying = false;
    let isScrollMode = false;
    let autoPlayTimer = null;
    let wheelLockedUntil = 0;
    let touchStartY = 0;
    let touchStartX = 0;
    let doorTransitionTimer = null;

    function updateAudioUI(playing) {
        if (!audioBtn) {
            return;
        }
        const iconOn = audioBtn.querySelector('[data-audio="on"]');
        const iconOff = audioBtn.querySelector('[data-audio="off"]');
        if (iconOn && iconOff) {
            iconOn.classList.toggle('hidden', !playing);
            iconOff.classList.toggle('hidden', playing);
        }
        audioBtn.setAttribute('aria-pressed', playing ? 'true' : 'false');
        if (audioNowPlayingEl) {
            audioNowPlayingEl.classList.toggle('hidden', !playing);
        }
    }

    function stopAutoPlay() {
        isAutoPlaying = false;
        if (autoPlayTimer) {
            window.clearTimeout(autoPlayTimer);
            autoPlayTimer = null;
        }
        if (autoPlayLabel) {
            autoPlayLabel.textContent = 'Putar Cinema';
        }
        if (autoPlayBtn) {
            autoPlayBtn.classList.remove('bg-crimson', 'text-paper');
            autoPlayBtn.classList.add('bg-paper/90', 'text-crimson');
        }
        if (progressBar) {
            progressBar.style.transition = 'none';
            progressBar.style.width = '0%';
        }
    }

    function scheduleAutoAdvance() {
        if (!isAutoPlaying || isScrollMode) {
            return;
        }
        const beat = STORY_BEATS[currentBeat];
        const duration = beat.durationMs;

        if (progressBar) {
            progressBar.style.transition = 'none';
            progressBar.style.width = '0%';
            void progressBar.offsetWidth;
            progressBar.style.transition = `width ${duration}ms linear`;
            progressBar.style.width = '100%';
        }

        autoPlayTimer = window.setTimeout(() => {
            if (!isAutoPlaying) {
                return;
            }
            if (currentBeat < STORY_BEATS.length - 1) {
                if (STORY_BEATS[currentBeat].id === 'door') {
                    triggerDoorPortalToLivingRoom(true);
                } else {
                    goToBeat(currentBeat + 1, { keepAutoPlay: true });
                }
            } else {
                stopAutoPlay();
            }
        }, duration);
    }

    function startAutoPlay() {
        if (isScrollMode) {
            toggleScrollMode(false);
        }
        isAutoPlaying = true;
        if (autoPlayLabel) {
            autoPlayLabel.textContent = 'Jeda Cinema';
        }
        if (autoPlayBtn) {
            autoPlayBtn.classList.add('bg-crimson', 'text-paper');
            autoPlayBtn.classList.remove('bg-paper/90', 'text-crimson');
        }
        scheduleAutoAdvance();
    }

    function renderDots() {
        if (!dotsContainer) {
            return;
        }
        dotsContainer.innerHTML = '';
        STORY_BEATS.forEach((beat, idx) => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.setAttribute('aria-label', `Bab ${idx + 1}: ${beat.label}`);
            btn.className = idx === currentBeat
                ? 'h-2 w-6 rounded-full bg-crimson transition-all duration-300'
                : 'h-2 w-2 rounded-full bg-crimson/25 hover:bg-crimson/55 transition-all duration-300';
            btn.addEventListener('click', () => {
                goToBeat(idx);
            });
            dotsContainer.appendChild(btn);
        });
    }

    function updateLivingRoomFocus(focus) {
        if (!livingRoomCamera) {
            return;
        }
        livingRoomCamera.setAttribute('data-focus', focus || 'full');

        if (brideOverlay) {
            const active = focus === 'bride';
            brideOverlay.classList.toggle('opacity-100', active);
            brideOverlay.classList.toggle('translate-y-0', active);
            brideOverlay.classList.toggle('opacity-0', !active);
            brideOverlay.classList.toggle('translate-y-3', !active);
            brideOverlay.classList.toggle('pointer-events-none', !active);
        }
        if (groomOverlay) {
            const active = focus === 'groom';
            groomOverlay.classList.toggle('opacity-100', active);
            groomOverlay.classList.toggle('translate-y-0', active);
            groomOverlay.classList.toggle('opacity-0', !active);
            groomOverlay.classList.toggle('translate-y-3', !active);
            groomOverlay.classList.toggle('pointer-events-none', !active);
        }
        if (roomHint) {
            roomHint.classList.toggle('opacity-0', focus !== 'full');
        }
    }

    function goToBeat(targetIndex, options = {}) {
        const clamped = Math.max(0, Math.min(STORY_BEATS.length - 1, targetIndex));
        if (!options.keepAutoPlay && isAutoPlaying) {
            stopAutoPlay();
        }

        currentBeat = clamped;
        const beat = STORY_BEATS[currentBeat];

        if (pinkDoorWrap && beat.id !== 'door') {
            pinkDoorWrap.classList.remove('is-door-open');
        }

        scenes.forEach((sceneEl, sIdx) => {
            sceneEl.classList.toggle('is-active', sIdx === beat.sceneIndex);
            sceneEl.classList.toggle('is-past', sIdx < beat.sceneIndex);
            sceneEl.classList.toggle('is-future', sIdx > beat.sceneIndex);
        });

        if (beat.sceneIndex === 3) {
            updateLivingRoomFocus(beat.roomFocus || 'full');
        } else {
            updateLivingRoomFocus('full');
        }

        if (beatLabelEl) {
            beatLabelEl.textContent = `${currentBeat + 1}/${STORY_BEATS.length} · ${beat.label}`;
        }

        if (prevBtn) {
            prevBtn.disabled = currentBeat === 0;
            prevBtn.classList.toggle('opacity-30', currentBeat === 0);
        }
        if (nextBtn) {
            nextBtn.disabled = currentBeat === STORY_BEATS.length - 1;
            nextBtn.classList.toggle('opacity-30', currentBeat === STORY_BEATS.length - 1);
        }

        renderDots();

        if (isAutoPlaying) {
            scheduleAutoAdvance();
        }
    }

    function triggerDoorPortalToLivingRoom(keepAutoPlay = false) {
        if (doorTransitionTimer) {
            window.clearTimeout(doorTransitionTimer);
        }
        if (pinkDoorWrap) {
            pinkDoorWrap.classList.add('is-door-open');
        }
        doorTransitionTimer = window.setTimeout(() => {
            goToBeat(3, { keepAutoPlay });
        }, 720);
    }

    function nextBeat() {
        if (currentBeat >= STORY_BEATS.length - 1) {
            return;
        }
        if (STORY_BEATS[currentBeat].id === 'door') {
            triggerDoorPortalToLivingRoom(false);
        } else {
            goToBeat(currentBeat + 1);
        }
    }

    function prevBeat() {
        if (currentBeat <= 0) {
            return;
        }
        goToBeat(currentBeat - 1);
    }

    function toggleScrollMode(forceState) {
        const nextState = typeof forceState === 'boolean' ? forceState : !isScrollMode;
        isScrollMode = nextState;
        if (isScrollMode) {
            stopAutoPlay();
        }
        document.body.classList.toggle('mode-scroll', isScrollMode);
        if (modeToggleLabel) {
            modeToggleLabel.textContent = isScrollMode ? 'Mode Cinema' : 'Mode Gulir';
        }
        if (!isScrollMode) {
            window.scrollTo({ top: 0, behavior: 'smooth' });
            goToBeat(currentBeat);
        }
    }

    // Open invitation CTA from Cover
    const openBtn = document.getElementById('btn-open-invitation');
    if (openBtn) {
        openBtn.addEventListener('click', () => {
            if (!userMutedManually) {
                backgroundAudio.start();
            }
            goToBeat(1);
            startAutoPlay();
        });
    }

    // Interactive Pink Door click
    const doorBtn = document.getElementById('btn-enter-pink-door');
    if (doorBtn) {
        doorBtn.addEventListener('click', () => {
            if (isScrollMode) {
                const roomScene = document.querySelector('[data-scene="3"]');
                if (roomScene) {
                    roomScene.scrollIntoView({ behavior: 'smooth' });
                }
                return;
            }
            triggerDoorPortalToLivingRoom(false);
        });
    }

    // Portrait frame direct clicks in Living Room
    document.querySelectorAll('[data-room-target]').forEach((el) => {
        el.addEventListener('click', (e) => {
            e.stopPropagation();
            if (isScrollMode) {
                return;
            }
            const target = el.getAttribute('data-room-target');
            if (target === 'bride') {
                goToBeat(4);
            } else if (target === 'groom') {
                goToBeat(5);
            } else {
                goToBeat(3);
            }
        });
    });

    // Replay story button
    const replayBtn = document.getElementById('btn-replay-story');
    if (replayBtn) {
        replayBtn.addEventListener('click', () => {
            if (isScrollMode) {
                window.scrollTo({ top: 0, behavior: 'smooth' });
                return;
            }
            goToBeat(0);
            startAutoPlay();
        });
    }

    // Navigation controls
    if (prevBtn) {
        prevBtn.addEventListener('click', prevBeat);
    }
    if (nextBtn) {
        nextBtn.addEventListener('click', nextBeat);
    }
    if (autoPlayBtn) {
        autoPlayBtn.addEventListener('click', () => {
            if (isAutoPlaying) {
                stopAutoPlay();
            } else {
                if (currentBeat === STORY_BEATS.length - 1) {
                    goToBeat(0);
                }
                startAutoPlay();
            }
        });
    }
    if (audioBtn) {
        audioBtn.addEventListener('click', () => {
            const playing = backgroundAudio.toggle();
            updateAudioUI(playing);
        });
    }
    if (modeToggleBtn) {
        modeToggleBtn.addEventListener('click', () => toggleScrollMode());
    }

    // Wheel navigation in Cinema mode (ignored when modal/drawer is open)
    const isOverlayOpen = () => {
        const wishesModal = document.getElementById('wishes-modal');
        const giftModal = document.getElementById('gift-modal');
        const lightbox = document.getElementById('gallery-lightbox');
        return Boolean(
            (wishesModal && !wishesModal.classList.contains('hidden')) ||
            (giftModal && !giftModal.classList.contains('hidden')) ||
            (lightbox && !lightbox.classList.contains('hidden'))
        );
    };

    stageEl.addEventListener('wheel', (event) => {
        if (isScrollMode || isOverlayOpen()) {
            return;
        }
        const innerScroll = event.target.closest?.('[data-inner-scroll]');
        if (innerScroll && innerScroll.scrollHeight > innerScroll.clientHeight + 2) {
            const atTop = innerScroll.scrollTop <= 1;
            const atBottom = innerScroll.scrollTop + innerScroll.clientHeight >= innerScroll.scrollHeight - 1;
            if ((event.deltaY > 0 && !atBottom) || (event.deltaY < 0 && !atTop)) {
                return;
            }
        }
        const now = Date.now();
        if (now < wheelLockedUntil || Math.abs(event.deltaY) < 18) {
            return;
        }
        event.preventDefault();
        wheelLockedUntil = now + 750;
        if (event.deltaY > 0) {
            nextBeat();
        } else {
            prevBeat();
        }
    }, { passive: false });

    // Touch swipe navigation in Cinema mode
    stageEl.addEventListener('touchstart', (event) => {
        if (isScrollMode || isOverlayOpen()) {
            return;
        }
        touchStartY = event.touches[0].clientY;
        touchStartX = event.touches[0].clientX;
    }, { passive: true });

    stageEl.addEventListener('touchend', (event) => {
        if (isScrollMode || isOverlayOpen()) {
            return;
        }
        const dy = touchStartY - event.changedTouches[0].clientY;
        const dx = touchStartX - event.changedTouches[0].clientX;
        if (Math.abs(dy) > 45 && Math.abs(dy) >= Math.abs(dx)) {
            if (dy > 0) {
                nextBeat();
            } else {
                prevBeat();
            }
        } else if (Math.abs(dx) > 55 && Math.abs(dx) > Math.abs(dy)) {
            if (dx > 0) {
                nextBeat();
            } else {
                prevBeat();
            }
        }
    }, { passive: true });

    // Keyboard navigation
    window.addEventListener('keydown', (event) => {
        if (isScrollMode || isOverlayOpen()) {
            if (event.key === 'Escape') {
                closeAllModals();
            }
            return;
        }
        if (event.key === 'ArrowRight' || event.key === 'ArrowDown' || event.key === ' ') {
            if (document.activeElement?.tagName !== 'INPUT' && document.activeElement?.tagName !== 'TEXTAREA') {
                event.preventDefault();
                nextBeat();
            }
        } else if (event.key === 'ArrowLeft' || event.key === 'ArrowUp') {
            if (document.activeElement?.tagName !== 'INPUT' && document.activeElement?.tagName !== 'TEXTAREA') {
                event.preventDefault();
                prevBeat();
            }
        }
    });

    // Live Wedding Countdown
    const countdownEl = document.getElementById('wedding-countdown');
    if (countdownEl) {
        const targetDate = new Date(countdownEl.dataset.target || '2026-06-21T16:00:00+07:00').getTime();
        const renderCountdown = () => {
            const diff = targetDate - Date.now();
            if (diff <= 0) {
                countdownEl.textContent = 'Hari Bahagia Telah Tiba ♡';
                return;
            }
            const days = Math.floor(diff / (1000 * 60 * 60 * 24));
            const hours = Math.floor((diff / (1000 * 60 * 60)) % 24);
            const minutes = Math.floor((diff / (1000 * 60)) % 60);
            countdownEl.textContent = `${days} Hari · ${hours} Jam · ${minutes} Menit lagi`;
        };
        renderCountdown();
        window.setInterval(renderCountdown, 30000);
    }

    // Modals & Drawers (Gift Details, Wishes/RSVP, Gallery Lightbox)
    const giftModal = document.getElementById('gift-modal');
    const wishesModal = document.getElementById('wishes-modal');
    const lightbox = document.getElementById('gallery-lightbox');
    const lightboxImg = document.getElementById('lightbox-image');
    const lightboxCaption = document.getElementById('lightbox-caption');

    function closeAllModals() {
        [giftModal, wishesModal, lightbox].forEach((m) => {
            if (m) {
                m.classList.add('hidden');
            }
        });
    }

    document.querySelectorAll('[data-open-modal]').forEach((btn) => {
        btn.addEventListener('click', () => {
            stopAutoPlay();
            const modalId = btn.getAttribute('data-open-modal');
            const target = document.getElementById(modalId);
            if (target) {
                target.classList.remove('hidden');
            }
        });
    });

    document.querySelectorAll('[data-close-modal]').forEach((btn) => {
        btn.addEventListener('click', closeAllModals);
    });

    [giftModal, wishesModal, lightbox].forEach((overlay) => {
        if (!overlay) {
            return;
        }
        overlay.addEventListener('click', (event) => {
            if (event.target === overlay) {
                closeAllModals();
            }
        });
    });

    // Gallery Lightbox trigger
    document.querySelectorAll('[data-lightbox-src]').forEach((btn) => {
        btn.addEventListener('click', () => {
            stopAutoPlay();
            if (lightbox && lightboxImg && lightboxCaption) {
                lightboxImg.src = btn.getAttribute('data-lightbox-src') || '';
                lightboxCaption.textContent = btn.getAttribute('data-lightbox-caption') || '';
                lightbox.classList.remove('hidden');
            }
        });
    });

    // 1-Click Copy Account Number
    document.querySelectorAll('[data-copy-text]').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const text = btn.getAttribute('data-copy-text') || '';
            try {
                await navigator.clipboard.writeText(text.replace(/\s+/g, ''));
                const original = btn.textContent;
                btn.textContent = 'Tersalin ✓';
                window.setTimeout(() => {
                    btn.textContent = original;
                }, 1800);
            } catch {
                btn.textContent = 'Salin manual';
            }
        });
    });

    // AJAX RSVP & Wedding Wishes Submission
    const wishForm = document.getElementById('wish-form');
    const wishList = document.getElementById('wishes-list');
    const wishFeedback = document.getElementById('wish-feedback');
    const wishCountBadge = document.getElementById('wish-count-badge');

    if (wishForm) {
        wishForm.addEventListener('submit', async (event) => {
            event.preventDefault();
            const submitBtn = wishForm.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.textContent = 'Mengirim...';
            }
            if (wishFeedback) {
                wishFeedback.classList.add('hidden');
            }

            const formData = new FormData(wishForm);
            const payload = Object.fromEntries(formData.entries());

            try {
                const response = await fetch(wishForm.action, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
                    },
                    body: JSON.stringify(payload),
                });

                const data = await response.json();

                if (!response.ok) {
                    const firstError = data.errors
                        ? Object.values(data.errors).flat()[0]
                        : (data.message || 'Gagal mengirim ucapan.');
                    if (wishFeedback) {
                        wishFeedback.textContent = firstError;
                        wishFeedback.className = 'rounded-xl bg-crimson/10 px-3 py-2 text-sm text-crimson';
                    }
                    return;
                }

                if (wishFeedback) {
                    wishFeedback.textContent = data.message || 'Terima kasih atas doanya!';
                    wishFeedback.className = 'rounded-xl bg-sage/20 px-3 py-2 text-sm text-[#4D6438]';
                }

                if (wishList && data.wish) {
                    const attendanceBadges = {
                        hadir: { text: 'Hadir', cls: 'bg-sage/20 text-[#4D6438]' },
                        ragu: { text: 'Masih Ragu', cls: 'bg-gold/20 text-[#8B6820]' },
                        berhalangan: { text: 'Berhalangan', cls: 'bg-crimson/10 text-crimson' },
                    };
                    const badge = attendanceBadges[data.wish.attendance] || attendanceBadges.hadir;
                    const card = document.createElement('article');
                    card.className = 'rounded-2xl border border-crimson/12 bg-white/65 p-3.5 shadow-xs';
                    card.innerHTML = `
                        <div class="flex items-center justify-between gap-2">
                            <h4 class="font-hand text-xl font-bold text-crimson"></h4>
                            <span class="rounded-full px-2.5 py-0.5 text-xs ${badge.cls}">${badge.text} · ${data.wish.guest_count} org</span>
                        </div>
                        <p class="mt-1.5 text-sm leading-relaxed text-rose-ink"></p>
                        <p class="mt-1.5 text-[11px] text-gold-ink">baru saja</p>
                    `;
                    card.querySelector('h4').textContent = data.wish.guest_name;
                    card.querySelector('p').textContent = data.wish.message;
                    wishList.prepend(card);

                    if (wishCountBadge) {
                        const currentCount = parseInt(wishCountBadge.textContent || '0', 10);
                        wishCountBadge.textContent = String(currentCount + 1);
                    }
                }

                wishForm.reset();
            } catch {
                if (wishFeedback) {
                    wishFeedback.textContent = 'Terjadi kendala koneksi. Silakan coba lagi.';
                    wishFeedback.className = 'rounded-xl bg-crimson/10 px-3 py-2 text-sm text-crimson';
                }
            } finally {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.textContent = 'Kirim Ucapan & RSVP ♡';
                }
            }
        });
    }

    // Boot at Cover Beat 0
    goToBeat(0);

    // Automatically start background music immediately when the invitation opens
    if (!isEmbeddedPreview) {
        const unlockEvents = ['pointerdown', 'touchstart', 'click', 'keydown', 'wheel', 'scroll'];
        let unlockAttached = false;

        const detachAudioUnlock = () => {
            if (!unlockAttached) {
                return;
            }
            unlockAttached = false;
            unlockEvents.forEach((evt) => {
                window.removeEventListener(evt, handleFirstInteraction, { capture: true });
            });
        };

        const handleFirstInteraction = (event) => {
            if (userMutedManually || backgroundAudio.isPlaying()) {
                detachAudioUnlock();
                return;
            }
            if (audioBtn && event.target && audioBtn.contains(event.target)) {
                detachAudioUnlock();
                return;
            }
            backgroundAudio.start().then((started) => {
                if (started) {
                    detachAudioUnlock();
                }
            });
        };

        const attachAudioUnlock = () => {
            if (unlockAttached || userMutedManually || backgroundAudio.isPlaying()) {
                return;
            }
            unlockAttached = true;
            unlockEvents.forEach((evt) => {
                window.addEventListener(evt, handleFirstInteraction, { capture: true, passive: true });
            });
        };

        const attemptAutoStart = () => {
            if (userMutedManually || backgroundAudio.isPlaying()) {
                return;
            }
            backgroundAudio.start().then((started) => {
                if (started) {
                    detachAudioUnlock();
                } else {
                    attachAudioUnlock();
                }
            });
        };

        attemptAutoStart();

        if (audioEl) {
            audioEl.addEventListener('canplay', () => {
                if (!userMutedManually && !backgroundAudio.isPlaying()) {
                    attemptAutoStart();
                }
            }, { once: true });
        }

        document.addEventListener('visibilitychange', () => {
            if (document.visibilityState === 'visible' && !userMutedManually && !backgroundAudio.isPlaying()) {
                attemptAutoStart();
            }
        });
    }
});
