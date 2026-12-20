const menuToggle = document.querySelector('[data-nav-toggle]');
const navigation = document.querySelector('[data-primary-navigation]');

if (menuToggle instanceof HTMLButtonElement && navigation instanceof HTMLElement) {
    const setNavigationOpen = (isOpen) => {
        menuToggle.setAttribute('aria-expanded', String(isOpen));
        menuToggle.setAttribute('aria-label', isOpen ? 'Close menu' : 'Open menu');
        navigation.classList.toggle('is-open', isOpen);
    };

    menuToggle.addEventListener('click', () => {
        const isExpanded = menuToggle.getAttribute('aria-expanded') === 'true';

        setNavigationOpen(!isExpanded);
    });

    navigation.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => {
            setNavigationOpen(false);
        });
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && menuToggle.getAttribute('aria-expanded') === 'true') {
            setNavigationOpen(false);
            menuToggle.focus();
        }
    });
}

const revealElements = document.querySelectorAll('[data-reveal]');
const counterElements = document.querySelectorAll('[data-counter]');
const headingElements = Array.from(document.querySelectorAll('main h1, main h2:not(.visually-hidden), main h3'));
const heroHeadings = headingElements.filter((heading) => heading.tagName === 'H1');
const sectionHeadings = headingElements.filter((heading) => heading.tagName === 'H2');
const minorHeadings = headingElements.filter((heading) => heading.tagName === 'H3');
const motionHeadingElements = [...sectionHeadings, ...minorHeadings];
const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

const gradientHeadingIds = new Set([
    'service-principles-title',
    'fleet-load-title',
    'clients-page-cta-title',
    'quotation-title',
]);

const heroAccentWords = {
    'services-page-title': ['movement'],
    'fleet-page-title': ['matters'],
    'clients-page-title': ['service'],
    'contact-hero-title': ['moving'],
};

const wrapHeroWords = (heading) => {
    const accentWords = new Set(heroAccentWords[heading.id] ?? []);

    const walker = document.createTreeWalker(heading, NodeFilter.SHOW_TEXT);
    const textNodes = [];
    let wordIndex = 0;

    while (walker.nextNode()) {
        textNodes.push(walker.currentNode);
    }

    textNodes.forEach((textNode) => {
        const parts = textNode.textContent.match(/\s+|[^\s]+/g);

        if (!parts) {
            return;
        }

        const fragment = document.createDocumentFragment();

        parts.forEach((part) => {
            if (/^\s+$/.test(part)) {
                fragment.append(document.createTextNode(part));

                return;
            }

            const word = document.createElement('span');
            const normalizedWord = part.replace(/[^\w]/g, '').toLowerCase();

            word.classList.add('hero-word');
            word.textContent = part;
            word.style.setProperty('--word-delay', `${wordIndex * 55}ms`);

            if (accentWords.has(normalizedWord)) {
                word.classList.add('hero-word--accent');
            }

            fragment.append(word);
            wordIndex += 1;
        });

        textNode.replaceWith(fragment);
    });
};

heroHeadings.forEach((heading) => {
    heading.classList.add('heading-motion', 'heading-motion--hero');
    wrapHeroWords(heading);
});

sectionHeadings.forEach((heading, index) => {
    heading.classList.add('heading-motion', 'heading-motion--section');
    heading.style.setProperty('--heading-delay', `${(index % 4) * 110}ms`);

    if (gradientHeadingIds.has(heading.id)) {
        heading.classList.add('heading-motion--gradient');
    }
});

minorHeadings.forEach((heading, index) => {
    heading.classList.add('heading-motion', 'heading-motion--minor');
    heading.style.setProperty('--heading-delay', `${(index % 3) * 75}ms`);
});

revealElements.forEach((element) => {
    const revealSiblings = Array.from(element.parentElement?.children ?? []).filter((sibling) => sibling.hasAttribute('data-reveal'));
    const siblingIndex = revealSiblings.indexOf(element);

    if (siblingIndex > 0) {
        element.style.setProperty('--reveal-delay', `${Math.min(siblingIndex, 5) * 90}ms`);
    }
});

/**
 * Slowly advances a horizontally scrollable row of duplicated items, looping
 * seamlessly and pausing while the visitor hovers, focuses or swipes it.
 */
function startAutoScroll(scroller, track) {
    const originalItemCount = track.children.length / 2;
    const pixelsPerSecond = prefersReducedMotion ? 22 : 38;
    let position = scroller.scrollLeft;
    let previousTime = null;
    let isPaused = false;
    let isOnScreen = true;
    let resumeTimer;

    const getLoopWidth = () => track.children[originalItemCount].offsetLeft - track.children[0].offsetLeft;

    const pause = () => {
        isPaused = true;
        window.clearTimeout(resumeTimer);
    };

    const resume = (delay = 0) => {
        window.clearTimeout(resumeTimer);
        resumeTimer = window.setTimeout(() => {
            position = scroller.scrollLeft;
            isPaused = false;
        }, delay);
    };

    const advance = (time) => {
        if (previousTime !== null && !isPaused && isOnScreen && !document.hidden) {
            const loopWidth = getLoopWidth();

            position += (pixelsPerSecond * Math.min(time - previousTime, 100)) / 1000;

            if (position >= loopWidth) {
                position -= loopWidth;
            }

            scroller.scrollLeft = position;
        }

        previousTime = time;
        window.requestAnimationFrame(advance);
    };

    scroller.addEventListener('scroll', () => {
        if (!isPaused) {
            return;
        }

        const loopWidth = getLoopWidth();

        if (scroller.scrollLeft >= loopWidth) {
            scroller.scrollLeft -= loopWidth;
        } else if (scroller.scrollLeft <= 0) {
            scroller.scrollLeft += loopWidth;
        }
    }, { passive: true });

    scroller.addEventListener('pointerenter', (event) => {
        if (event.pointerType === 'mouse') {
            pause();
        }
    });

    scroller.addEventListener('pointerleave', (event) => {
        if (event.pointerType === 'mouse') {
            resume();
        }
    });

    scroller.addEventListener('touchstart', pause, { passive: true });
    scroller.addEventListener('touchend', () => resume(2500), { passive: true });
    scroller.addEventListener('focusin', pause);
    scroller.addEventListener('focusout', () => resume());

    if ('IntersectionObserver' in window) {
        new IntersectionObserver((entries) => {
            isOnScreen = entries.some((entry) => entry.isIntersecting);
        }).observe(scroller);
    }

    window.requestAnimationFrame(advance);
}

document.querySelectorAll('[data-marquee-track]').forEach((track) => {
    Array.from(track.children).forEach((item) => {
        const clone = item.cloneNode(true);

        clone.setAttribute('aria-hidden', 'true');
        clone.removeAttribute('data-reveal');
        clone.querySelectorAll('a, button').forEach((control) => {
            control.setAttribute('tabindex', '-1');
        });
        track.append(clone);
    });

    if (track.parentElement instanceof HTMLElement) {
        startAutoScroll(track.parentElement, track);
    }
});

const setCounterValue = (element, value) => {
    const prefix = element.getAttribute('data-prefix') ?? '';
    const suffix = element.getAttribute('data-suffix') ?? '';

    element.textContent = `${prefix}${value}${suffix}`;
};

const revealImmediately = () => {
    revealElements.forEach((element) => {
        element.classList.add('is-visible');
    });

    headingElements.forEach((heading) => {
        heading.classList.add('is-visible');
    });

    counterElements.forEach((element) => {
        const target = Number(element.getAttribute('data-counter'));

        if (Number.isFinite(target)) {
            setCounterValue(element, target);
        }
    });
};

if (prefersReducedMotion || !('IntersectionObserver' in window)) {
    revealImmediately();
} else {
    document.documentElement.classList.add('has-scroll-reveal');

    const animateCounter = (element) => {
        const target = Number(element.getAttribute('data-counter'));

        if (!Number.isFinite(target)) {
            return;
        }

        const duration = 1100;
        let startTime = null;

        const updateCounter = (timestamp) => {
            startTime ??= timestamp;

            const progress = Math.min((timestamp - startTime) / duration, 1);
            const easedProgress = 1 - ((1 - progress) ** 3);

            setCounterValue(element, Math.round(target * easedProgress));

            if (progress < 1) {
                window.requestAnimationFrame(updateCounter);
            }
        };

        window.requestAnimationFrame(updateCounter);
    };

    const revealOnIntersect = (entries, currentObserver) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) {
                return;
            }

            entry.target.classList.add('is-visible');

            if (entry.target.hasAttribute('data-counter')) {
                animateCounter(entry.target);
            }

            currentObserver.unobserve(entry.target);
        });
    };

    const observer = new IntersectionObserver(revealOnIntersect, { threshold: 0.14, rootMargin: '0px 0px -32px 0px' });

    // Media frames start fully hidden by clip-path, which Chrome measures as 0% visible,
    // so they would never reach the 0.14 threshold and would stay blank.
    const mediaObserver = new IntersectionObserver(revealOnIntersect, { threshold: 0, rootMargin: '0px 0px -32px 0px' });

    revealElements.forEach((element) => {
        if (element.matches('[data-reveal^="media"]')) {
            mediaObserver.observe(element);

            return;
        }

        observer.observe(element);
    });

    motionHeadingElements.forEach((heading) => {
        observer.observe(heading);
    });

    counterElements.forEach((element) => {
        observer.observe(element);
    });
}

const fleetOrbit = document.querySelector('[data-fleet-orbit]');

if (fleetOrbit instanceof HTMLElement && !prefersReducedMotion && 'IntersectionObserver' in window) {
    const fleetOrbitObserver = new IntersectionObserver(([entry]) => {
        fleetOrbit.classList.toggle('is-paused', !entry.isIntersecting);
    }, { rootMargin: '80px 0px' });

    fleetOrbitObserver.observe(fleetOrbit);
}

const parallaxElements = Array.from(document.querySelectorAll('[data-parallax]'));
const scrollProgress = document.querySelector('[data-scroll-progress]');

if (!prefersReducedMotion && (parallaxElements.length > 0 || scrollProgress instanceof HTMLElement)) {
    let isScrollFrameQueued = false;

    const updateScrollEffects = () => {
        const viewportHeight = window.innerHeight;

        parallaxElements.forEach((element) => {
            const bounds = element.parentElement?.getBoundingClientRect();

            if (!bounds || bounds.bottom < 0 || bounds.top > viewportHeight) {
                return;
            }

            const speed = Number(element.getAttribute('data-parallax')) || 0;
            const distanceFromCentre = bounds.top + (bounds.height / 2) - (viewportHeight / 2);

            element.style.setProperty('--parallax-y', `${(distanceFromCentre * -speed).toFixed(1)}px`);
        });

        if (scrollProgress instanceof HTMLElement) {
            const scrollableHeight = document.documentElement.scrollHeight - viewportHeight;
            const progress = scrollableHeight > 0 ? window.scrollY / scrollableHeight : 0;

            scrollProgress.style.setProperty('--scroll-progress', progress.toFixed(4));
        }

        isScrollFrameQueued = false;
    };

    const queueScrollEffects = () => {
        if (!isScrollFrameQueued) {
            isScrollFrameQueued = true;
            window.requestAnimationFrame(updateScrollEffects);
        }
    };

    window.addEventListener('scroll', queueScrollEffects, { passive: true });
    window.addEventListener('resize', queueScrollEffects);
    updateScrollEffects();
}

if (!prefersReducedMotion && window.matchMedia('(hover: hover)').matches) {
    document.addEventListener('pointermove', (event) => {
        const card = event.target instanceof Element ? event.target.closest('.home-page .service-card, .home-page .growth-card') : null;

        if (!(card instanceof HTMLElement)) {
            return;
        }

        const bounds = card.getBoundingClientRect();

        card.style.setProperty('--spot-x', `${event.clientX - bounds.left}px`);
        card.style.setProperty('--spot-y', `${event.clientY - bounds.top}px`);
    }, { passive: true });
}

document.querySelectorAll('[data-submit-once]').forEach((form) => {
    if (!(form instanceof HTMLFormElement)) {
        return;
    }

    const showFieldFeedback = (control) => {
        const field = control.closest('.form-field, .newsletter-form');
        const feedback = field?.querySelector('[data-field-feedback]');
        const serverError = field?.querySelector('.form-field__error');

        if (!(feedback instanceof HTMLElement)) {
            return;
        }

        let message = '';

        if (control.validity.valueMissing) {
            message = 'This field is required.';
        } else if (control.name === 'phone' && control.validity.patternMismatch) {
            message = 'Enter a valid 10-digit Indian mobile number.';
        } else if (control.validity.typeMismatch && control.type === 'email') {
            message = 'Enter a valid email address.';
        } else if (control.validity.typeMismatch && control.type === 'url') {
            message = 'Enter a valid website URL.';
        }

        feedback.textContent = message;

        if (message) {
            control.setAttribute('aria-invalid', 'true');
        } else {
            control.removeAttribute('aria-invalid');
        }

        if (serverError instanceof HTMLElement && !message) {
            serverError.hidden = true;
        }
    };

    form.querySelectorAll('[data-live-validate]').forEach((control) => {
        if (!(control instanceof HTMLInputElement || control instanceof HTMLSelectElement || control instanceof HTMLTextAreaElement)) {
            return;
        }

        control.addEventListener('blur', () => {
            control.dataset.touched = 'true';
            showFieldFeedback(control);
        });

        control.addEventListener('input', () => {
            control.dataset.touched = 'true';
            showFieldFeedback(control);
        });

        control.addEventListener('change', () => {
            control.dataset.touched = 'true';
            showFieldFeedback(control);
        });

        control.addEventListener('invalid', () => {
            control.dataset.touched = 'true';
            showFieldFeedback(control);
        });
    });

    form.addEventListener('invalid', (event) => {
        if (event.target instanceof HTMLInputElement || event.target instanceof HTMLSelectElement || event.target instanceof HTMLTextAreaElement) {
            showFieldFeedback(event.target);
        }
    }, true);

    form.addEventListener('submit', () => {
        const submitButton = form.querySelector('button[type="submit"]');

        if (submitButton instanceof HTMLButtonElement) {
            submitButton.disabled = true;
            submitButton.setAttribute('aria-busy', 'true');
            submitButton.setAttribute('aria-label', submitButton.getAttribute('data-loading-label') ?? 'Submitting...');
            submitButton.classList.add('is-loading');
        }
    });
});

const siteHeader = document.querySelector('.site-header');

if (siteHeader instanceof HTMLElement) {
    let isHeaderFrameQueued = false;

    const updateHeaderState = () => {
        siteHeader.classList.toggle('is-scrolled', window.scrollY > 12);
        isHeaderFrameQueued = false;
    };

    window.addEventListener('scroll', () => {
        if (!isHeaderFrameQueued) {
            isHeaderFrameQueued = true;
            window.requestAnimationFrame(updateHeaderState);
        }
    }, { passive: true });

    updateHeaderState();
}

/**
 * Enhances a native scroll-snap row with previous/next buttons, a progress
 * bar, keyboard arrows and mouse drag. Touch devices keep native swiping.
 */
function initialiseSlider(slider) {
    const track = slider.querySelector('[data-slider-track]');

    if (!(track instanceof HTMLElement)) {
        return;
    }

    const findControl = (attribute) => slider.querySelector(`[${attribute}]`)
        ?? (track.id ? document.querySelector(`[${attribute}][aria-controls="${track.id}"]`) : null);
    const previousButton = findControl('data-slider-prev');
    const nextButton = findControl('data-slider-next');
    const controls = previousButton?.closest('.slider-controls') ?? null;
    const progress = slider.querySelector('[data-slider-progress]');

    const getStep = () => {
        const firstSlide = track.firstElementChild;
        const gap = parseFloat(getComputedStyle(track).columnGap) || 0;

        return firstSlide instanceof HTMLElement ? firstSlide.offsetWidth + gap : track.clientWidth * 0.8;
    };

    const getMaxScroll = () => Math.max(0, track.scrollWidth - track.clientWidth);

    const getSlideScrollLeft = (slide) => {
        const trackStyle = getComputedStyle(track);
        const startInset = parseFloat(trackStyle.scrollPaddingLeft) || parseFloat(trackStyle.paddingLeft) || 0;
        const offset = slide.getBoundingClientRect().left - track.getBoundingClientRect().left;

        return Math.min(getMaxScroll(), Math.max(0, track.scrollLeft + offset - startInset));
    };

    const getCurrentSlideIndex = () => {
        const slideElements = Array.from(track.children).filter((slide) => slide instanceof HTMLElement);
        let closestIndex = 0;
        let closestDistance = Infinity;

        slideElements.forEach((slide, index) => {
            const distance = Math.abs(getSlideScrollLeft(slide) - track.scrollLeft);

            if (distance < closestDistance) {
                closestDistance = distance;
                closestIndex = index;
            }
        });

        return closestIndex;
    };

    const scrollToSlide = (slide) => {
        track.scrollTo({ left: getSlideScrollLeft(slide), behavior: prefersReducedMotion ? 'auto' : 'smooth' });
    };

    const scrollByStep = (direction) => {
        const slideElements = Array.from(track.children).filter((slide) => slide instanceof HTMLElement);

        if (slideElements.length === 0) {
            track.scrollBy({ left: direction * getStep(), behavior: prefersReducedMotion ? 'auto' : 'smooth' });

            return;
        }

        const atEnd = track.scrollLeft >= getMaxScroll() - 4;
        const currentIndex = direction < 0 && atEnd ? slideElements.length : getCurrentSlideIndex();
        let targetIndex = Math.min(slideElements.length - 1, Math.max(0, currentIndex + direction));

        while (direction < 0 && targetIndex > 0 && getSlideScrollLeft(slideElements[targetIndex]) >= track.scrollLeft - 4) {
            targetIndex -= 1;
        }

        scrollToSlide(slideElements[targetIndex]);
    };

    const updateControls = () => {
        const maxScroll = getMaxScroll();
        const ratio = maxScroll > 0 ? track.scrollLeft / maxScroll : 1;
        const visibleRatio = track.scrollWidth > 0 ? track.clientWidth / track.scrollWidth : 1;

        if (previousButton instanceof HTMLButtonElement) {
            previousButton.disabled = track.scrollLeft <= 4;
        }

        if (nextButton instanceof HTMLButtonElement) {
            nextButton.disabled = track.scrollLeft >= maxScroll - 4;
        }

        if (progress instanceof HTMLElement) {
            progress.style.setProperty('--slider-thumb', Math.min(1, visibleRatio).toFixed(4));
            progress.style.setProperty('--slider-progress', ratio.toFixed(4));
        }

        slider.classList.toggle('is-scrollable', maxScroll > 4);

        if (controls instanceof HTMLElement) {
            controls.hidden = maxScroll <= 4;
        }
        updateActiveTab();
    };

    const tabs = Array.from(slider.querySelectorAll('[data-slider-tab]'));
    const slides = Array.from(track.children);

    tabs.forEach((tab, index) => {
        tab.addEventListener('click', (event) => {
            const slide = slides[index];

            if (!(slide instanceof HTMLElement)) {
                return;
            }

            event.preventDefault();
            scrollToSlide(slide);
        });
    });

    const updateActiveTab = () => {
        if (tabs.length === 0) {
            return;
        }

        const activeIndex = track.scrollLeft >= getMaxScroll() - 4 ? tabs.length - 1 : getCurrentSlideIndex();

        tabs.forEach((tab, index) => {
            if (index === Math.min(activeIndex, tabs.length - 1)) {
                tab.setAttribute('aria-current', 'true');
            } else {
                tab.removeAttribute('aria-current');
            }
        });
    };

    previousButton?.addEventListener('click', () => scrollByStep(-1));
    nextButton?.addEventListener('click', () => scrollByStep(1));

    track.addEventListener('keydown', (event) => {
        if (event.target !== track) {
            return;
        }

        if (event.key === 'ArrowRight' || event.key === 'ArrowLeft') {
            event.preventDefault();
            scrollByStep(event.key === 'ArrowRight' ? 1 : -1);
        }
    });

    let dragStartX = 0;
    let dragStartScroll = 0;
    let hasDragged = false;
    let isDragging = false;

    track.addEventListener('pointerdown', (event) => {
        if (event.pointerType !== 'mouse' || event.button !== 0) {
            return;
        }

        isDragging = true;
        hasDragged = false;
        dragStartX = event.clientX;
        dragStartScroll = track.scrollLeft;
    });

    track.addEventListener('pointermove', (event) => {
        if (!isDragging) {
            return;
        }

        const distance = event.clientX - dragStartX;

        if (!hasDragged && Math.abs(distance) > 6) {
            hasDragged = true;
            track.setPointerCapture(event.pointerId);
            track.classList.add('is-dragging');
        }

        if (hasDragged) {
            track.scrollLeft = dragStartScroll - distance;
        }
    });

    const endDrag = (event) => {
        if (!isDragging) {
            return;
        }

        isDragging = false;
        track.classList.remove('is-dragging');

        if (track.hasPointerCapture(event.pointerId)) {
            track.releasePointerCapture(event.pointerId);
        }
    };

    track.addEventListener('pointerup', endDrag);
    track.addEventListener('pointercancel', endDrag);

    track.addEventListener('click', (event) => {
        if (hasDragged) {
            event.preventDefault();
            event.stopPropagation();
            hasDragged = false;
        }
    }, true);

    track.addEventListener('dragstart', (event) => event.preventDefault());

    let isProgressFrameQueued = false;
    let scrollSettleTimer = 0;

    track.addEventListener('scroll', () => {
        window.clearTimeout(scrollSettleTimer);
        scrollSettleTimer = window.setTimeout(updateControls, 120);

        if (!isProgressFrameQueued) {
            isProgressFrameQueued = true;
            window.requestAnimationFrame(() => {
                updateControls();
                isProgressFrameQueued = false;
            });
        }
    }, { passive: true });

    track.addEventListener('scrollend', updateControls);
    window.addEventListener('resize', updateControls);
    updateControls();
}

document.querySelectorAll('[data-slider]').forEach((slider) => {
    if (slider instanceof HTMLElement) {
        initialiseSlider(slider);
    }
});

document.querySelectorAll('[data-scrollspy]').forEach((navigation) => {
    const currentValue = navigation.getAttribute('data-scrollspy') || 'true';
    const links = Array.from(navigation.querySelectorAll('a[href*="#"]'));
    const linkBySectionId = new Map();

    links.forEach((link) => {
        const url = new URL(link.href, window.location.href);

        if (url.pathname === window.location.pathname && url.hash.length > 1) {
            linkBySectionId.set(decodeURIComponent(url.hash.slice(1)), link);
        }
    });

    if (linkBySectionId.size === 0 || !('IntersectionObserver' in window)) {
        return;
    }

    const setCurrent = (id) => {
        links.forEach((link) => link.removeAttribute('aria-current'));
        linkBySectionId.get(id)?.setAttribute('aria-current', currentValue);
    };

    const sectionObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                setCurrent(entry.target.id);
            }
        });
    }, { rootMargin: '-40% 0px -55% 0px' });

    linkBySectionId.forEach((_link, id) => {
        const section = document.getElementById(id);

        if (section) {
            sectionObserver.observe(section);
        }
    });
});

const heroVideoSection = document.querySelector('[data-hero-video]');
const heroVideo = heroVideoSection?.querySelector('video');

if (heroVideoSection instanceof HTMLElement && heroVideo instanceof HTMLVideoElement) {
    heroVideo.defaultMuted = true;
    heroVideo.muted = true;
    heroVideo.volume = 0;

    const revealHeroVideoNext = () => {
        heroVideoSection.classList.add('is-ended');
    };

    heroVideo.addEventListener('ended', revealHeroVideoNext, { once: true });
    heroVideo.addEventListener('error', revealHeroVideoNext, { once: true });
    heroVideo.querySelectorAll('source').forEach((source) => {
        source.addEventListener('error', revealHeroVideoNext, { once: true });
    });

    if (heroVideo.ended) {
        revealHeroVideoNext();
    } else {
        heroVideo.play()?.catch(revealHeroVideoNext);
    }
}

const heroIntro = document.getElementById('hero-intro');

if (heroIntro && 'IntersectionObserver' in window) {
    const heroIntroObserver = new IntersectionObserver(([entry]) => {
        if (entry.isIntersecting) {
            heroIntro.classList.add('is-in-view');
            heroIntroObserver.disconnect();
        }
    }, { threshold: 0.2 });

    heroIntroObserver.observe(heroIntro);
} else {
    heroIntro?.classList.add('is-in-view');
}

const homeSectionIds = new Set(Array.from(document.querySelectorAll('.home-page > [id]'), (section) => section.id));

if (homeSectionIds.size > 0) {
    const currentSectionHash = () => decodeURIComponent(window.location.hash.slice(1));

    const clearSectionHash = () => {
        if (homeSectionIds.has(currentSectionHash())) {
            window.history.replaceState(window.history.state, '', window.location.pathname + window.location.search);
        }
    };

    if ('scrollRestoration' in window.history) {
        window.history.scrollRestoration = 'manual';
    }

    if (document.readyState === 'complete') {
        clearSectionHash();
    } else {
        window.addEventListener('load', clearSectionHash, { once: true });
    }

    document.addEventListener('click', (event) => {
        if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
            return;
        }

        const link = event.target instanceof Element ? event.target.closest('a[href*="#"]') : null;

        if (!(link instanceof HTMLAnchorElement)) {
            return;
        }

        const url = new URL(link.href, window.location.href);
        const sectionId = decodeURIComponent(url.hash.slice(1));
        const section = homeSectionIds.has(sectionId) ? document.getElementById(sectionId) : null;

        if (url.origin !== window.location.origin || url.pathname !== window.location.pathname || !section) {
            return;
        }

        event.preventDefault();
        section.scrollIntoView({ behavior: prefersReducedMotion ? 'auto' : 'smooth', block: 'start' });
        clearSectionHash();

        if (!section.hasAttribute('tabindex')) {
            section.setAttribute('tabindex', '-1');
        }

        section.focus({ preventScroll: true });
    });
}

document.querySelectorAll('[data-select-service]').forEach((link) => {
    link.addEventListener('click', () => {
        const serviceSelect = document.getElementById('contact-service');

        if (serviceSelect instanceof HTMLSelectElement) {
            serviceSelect.value = link.getAttribute('data-select-service') ?? '';
            serviceSelect.dispatchEvent(new Event('change'));
        }
    });
});

const contactSection = document.getElementById('contact');

if (contactSection && !window.location.hash && contactSection.querySelector('.form-alert, .form-field__error')) {
    contactSection.scrollIntoView({ block: 'start' });
}

const whatsappFloat = document.querySelector('.whatsapp-float');
const whatsappAvoidTargets = document.querySelectorAll('.quotation-form__submit');

if (whatsappFloat && whatsappAvoidTargets.length && 'IntersectionObserver' in window) {
    const visibleAvoidTargets = new Set();
    const avoidObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                visibleAvoidTargets.add(entry.target);
            } else {
                visibleAvoidTargets.delete(entry.target);
            }
        });

        whatsappFloat.classList.toggle('is-tucked', visibleAvoidTargets.size > 0);
    });

    whatsappAvoidTargets.forEach((target) => avoidObserver.observe(target));
}

function initialiseJourney(journey) {
    const track = journey.querySelector('.ops-journey__track');
    const steps = Array.from(journey.querySelectorAll('[data-journey-step]'));
    const nodes = steps.map((step) => step.querySelector('.journey-step__node'));
    const currentStepLabel = journey.querySelector('[data-journey-current]');

    if (!(track instanceof HTMLElement) || steps.length === 0 || nodes.some((node) => !(node instanceof HTMLElement))) {
        return;
    }

    const verticalLayout = window.matchMedia('(max-width: 991.98px)');
    const clamp = (value) => Math.min(1, Math.max(0, value));
    let isVertical = false;
    let nodeCentres = [];
    let activeIndex = -1;
    let isFrameQueued = false;
    let lastScrollY = window.scrollY;
    let movingTimer = 0;

    const measure = () => {
        isVertical = verticalLayout.matches;

        nodeCentres = nodes.map((node, index) => {
            const step = steps[index];

            return isVertical
                ? step.offsetTop + node.offsetTop + node.offsetHeight / 2
                : step.offsetLeft + node.offsetLeft + node.offsetWidth / 2;
        });

        const firstNode = nodes[0];
        const crossAxis = isVertical
            ? steps[0].offsetLeft + firstNode.offsetLeft + firstNode.offsetWidth / 2
            : steps[0].offsetTop + firstNode.offsetTop + firstNode.offsetHeight / 2;

        track.style.setProperty('--route-start', `${nodeCentres[0]}px`);
        track.style.setProperty('--route-length', `${nodeCentres[nodeCentres.length - 1] - nodeCentres[0]}px`);
        track.style.setProperty('--route-cross', `${crossAxis}px`);
    };

    const getScrollProgress = () => {
        const trackTop = track.getBoundingClientRect().top;
        const viewportHeight = window.innerHeight;

        if (isVertical) {
            const readingLine = viewportHeight * 0.55;
            const routeStart = trackTop + nodeCentres[0];
            const routeEnd = trackTop + nodeCentres[nodeCentres.length - 1];

            return clamp((readingLine - routeStart) / Math.max(routeEnd - routeStart, 1));
        }

        const startLine = viewportHeight * 0.85;
        const endLine = viewportHeight * 0.35;

        return clamp((startLine - trackTop) / (startLine - endLine));
    };

    const setActiveStep = (index) => {
        if (index === activeIndex) {
            return;
        }

        activeIndex = index;

        steps.forEach((step, stepIndex) => {
            step.classList.toggle('is-active', stepIndex === index);
            step.classList.toggle('is-reached', stepIndex <= index);
        });

        if (currentStepLabel) {
            currentStepLabel.textContent = String(index + 1).padStart(2, '0');
        }
    };

    const update = () => {
        isFrameQueued = false;

        const routeLength = nodeCentres[nodeCentres.length - 1] - nodeCentres[0];
        const truckPosition = nodeCentres[0] + getScrollProgress() * routeLength;
        let reachedIndex = 0;

        nodeCentres.forEach((centre, index) => {
            if (truckPosition >= centre - 2) {
                reachedIndex = index;
            }
        });

        const shownOffset = prefersReducedMotion ? nodeCentres[reachedIndex] - nodeCentres[0] : truckPosition - nodeCentres[0];
        const shownProgress = routeLength > 0 ? shownOffset / routeLength : 1;

        journey.style.setProperty('--journey-progress', shownProgress.toFixed(4));
        track.style.setProperty('--truck-offset', `${shownOffset.toFixed(1)}px`);
        setActiveStep(reachedIndex);
    };

    const requestUpdate = () => {
        if (!isFrameQueued) {
            isFrameQueued = true;
            window.requestAnimationFrame(update);
        }
    };

    const remeasure = () => {
        measure();
        requestUpdate();
    };

    const onScroll = () => {
        if (!prefersReducedMotion) {
            const scrollY = window.scrollY;

            if (scrollY !== lastScrollY) {
                journey.classList.toggle('is-reversing', scrollY < lastScrollY);
                lastScrollY = scrollY;
            }

            journey.classList.add('is-moving');
            window.clearTimeout(movingTimer);
            movingTimer = window.setTimeout(() => journey.classList.remove('is-moving'), 180);
        }

        requestUpdate();
    };

    journey.classList.add('is-enhanced');
    measure();
    update();

    if ('IntersectionObserver' in window && !prefersReducedMotion) {
        const stepObserver = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) {
                    return;
                }

                const step = entry.target;
                step.classList.add('is-visible');
                stepObserver.unobserve(step);
                window.setTimeout(() => step.classList.add('is-revealed'), 1500);
            });
        }, { threshold: 0.2, rootMargin: '0px 0px -8% 0px' });

        steps.forEach((step) => stepObserver.observe(step));
    } else {
        journey.classList.add('is-in-view');
        steps.forEach((step) => step.classList.add('is-visible', 'is-revealed'));
    }

    if ('IntersectionObserver' in window) {
        const journeyObserver = new IntersectionObserver(([entry]) => {
            if (entry.isIntersecting) {
                journey.classList.add('is-in-view');
                lastScrollY = window.scrollY;
                window.addEventListener('scroll', onScroll, { passive: true });
                requestUpdate();
            } else {
                window.removeEventListener('scroll', onScroll);
                journey.classList.remove('is-moving');
            }
        }, { rootMargin: '10% 0px' });

        journeyObserver.observe(journey);
    } else {
        window.addEventListener('scroll', onScroll, { passive: true });
    }

    if ('ResizeObserver' in window) {
        new ResizeObserver(remeasure).observe(track);
    } else {
        window.addEventListener('resize', remeasure);
    }

    verticalLayout.addEventListener('change', remeasure);
}

document.querySelectorAll('[data-journey]').forEach((journey) => {
    if (journey instanceof HTMLElement) {
        initialiseJourney(journey);
    }
});
