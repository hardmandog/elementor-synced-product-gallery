(() => {
    const WIDGET_NAME = 'espg-synced-product-gallery';

    class LightboxManager {
        static ensure() {
            if (this.instance) {
                return this.instance;
            }

            const overlay = document.createElement('div');
            overlay.className = 'espg-lightbox';
            overlay.hidden = true;
            overlay.innerHTML = `
                <div class="espg-lightbox__backdrop" data-espg-close="true"></div>
                <div class="espg-lightbox__dialog" role="dialog" aria-modal="true" aria-label="Vista ampliada de imagen">
                    <button type="button" class="espg-lightbox__close" aria-label="Cerrar imagen ampliada">×</button>
                    <img class="espg-lightbox__image" alt="" decoding="async" />
                    <div class="espg-lightbox__caption" hidden></div>
                </div>
            `;

            document.body.appendChild(overlay);

            const close = () => {
                overlay.hidden = true;
                document.documentElement.classList.remove('espg-lightbox-open');
                if (this.lastTrigger instanceof HTMLElement) {
                    this.lastTrigger.focus();
                }
            };

            overlay.addEventListener('click', (event) => {
                if (event.target instanceof HTMLElement && (event.target.dataset.espgClose === 'true' || event.target.classList.contains('espg-lightbox__close'))) {
                    close();
                }
            });

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && !overlay.hidden) {
                    close();
                }
            });

            this.instance = {
                overlay,
                image: overlay.querySelector('.espg-lightbox__image'),
                caption: overlay.querySelector('.espg-lightbox__caption'),
                close,
            };

            return this.instance;
        }

        static open(slide, trigger) {
            const lb = this.ensure();
            this.lastTrigger = trigger;

            lb.image.src = slide.full?.src || slide.main?.src || '';
            lb.image.alt = slide.main?.alt || '';
            lb.image.width = Number(slide.full?.width || slide.main?.width || 0);
            lb.image.height = Number(slide.full?.height || slide.main?.height || 0);

            const captionText = [slide.title, slide.description].filter(Boolean).join(' — ');
            lb.caption.textContent = captionText;
            lb.caption.hidden = !captionText;

            lb.overlay.hidden = false;
            document.documentElement.classList.add('espg-lightbox-open');
            lb.overlay.querySelector('.espg-lightbox__close')?.focus();
        }
    }

    class SyncedProductGallery {
        constructor(root) {
            if (!(root instanceof HTMLElement) || root.dataset.espgReady === 'true') {
                return;
            }

            this.root = root;
            this.root.dataset.espgReady = 'true';
            this.slides = this.parseSlides();

            if (!this.slides.length) {
                return;
            }

            this.elements = {
                mainFrame: this.root.querySelector('.espg-main-frame'),
                mainTrigger: this.root.querySelector('.espg-main-trigger'),
                mainImage: this.root.querySelector('.espg-main-image'),
                caption: this.root.querySelector('.espg-caption'),
                captionTitle: this.root.querySelector('.espg-caption-title'),
                captionDescription: this.root.querySelector('.espg-caption-description'),
                captionLink: this.root.querySelector('.espg-caption-link'),
                status: this.root.querySelector('.espg-status'),
                thumbs: Array.from(this.root.querySelectorAll('.espg-thumb')),
                prev: this.root.querySelector('.espg-arrow--prev'),
                next: this.root.querySelector('.espg-arrow--next'),
            };

            this.state = {
                index: 0,
                timer: null,
                touchStartX: 0,
                touchStartY: 0,
                pointerId: null,
                isTransitioning: false,
            };

            this.config = {
                transitionSpeed: Number(this.root.dataset.transitionSpeed || 280),
                autoplay: this.root.dataset.autoplay === 'true',
                autoplayDelay: Number(this.root.dataset.autoplayDelay || 4500),
                lightbox: this.root.dataset.lightbox === 'true',
            };

            this.bindEvents();
            this.update(0, { skipAnimation: true, userInitiated: false });
            this.startAutoplay();
        }

        parseSlides() {
            const script = this.root.querySelector('.espg-data');
            if (!script) {
                return [];
            }

            try {
                const parsed = JSON.parse(script.textContent || '[]');
                return Array.isArray(parsed) ? parsed : [];
            } catch (error) {
                return [];
            }
        }

        bindEvents() {
            this.elements.prev?.addEventListener('click', () => this.goToRelative(-1));
            this.elements.next?.addEventListener('click', () => this.goToRelative(1));

            this.elements.mainTrigger?.addEventListener('click', () => {
                if (!this.config.lightbox) {
                    return;
                }
                LightboxManager.open(this.slides[this.state.index], this.elements.mainTrigger);
            });

            this.elements.mainFrame?.addEventListener('keydown', (event) => {
                if (event.key === 'ArrowLeft') {
                    event.preventDefault();
                    this.goToRelative(-1);
                }
                if (event.key === 'ArrowRight') {
                    event.preventDefault();
                    this.goToRelative(1);
                }
            });

            this.elements.thumbs.forEach((thumb, index) => {
                thumb.addEventListener('click', () => this.update(index, { userInitiated: true }));
                thumb.addEventListener('keydown', (event) => this.onThumbKeydown(event, index));
            });

            this.root.addEventListener('mouseenter', () => this.stopAutoplay());
            this.root.addEventListener('mouseleave', () => this.startAutoplay());
            this.root.addEventListener('focusin', () => this.stopAutoplay());
            this.root.addEventListener('focusout', (event) => {
                if (!this.root.contains(event.relatedTarget)) {
                    this.startAutoplay();
                }
            });

            document.addEventListener('visibilitychange', () => {
                if (document.hidden) {
                    this.stopAutoplay();
                    return;
                }
                this.startAutoplay();
            });

            this.bindSwipe();
        }

        bindSwipe() {
            const frame = this.elements.mainFrame;
            if (!frame) {
                return;
            }

            frame.addEventListener('pointerdown', (event) => {
                this.state.pointerId = event.pointerId;
                this.state.touchStartX = event.clientX;
                this.state.touchStartY = event.clientY;
            }, { passive: true });

            frame.addEventListener('pointerup', (event) => {
                if (this.state.pointerId !== event.pointerId) {
                    return;
                }

                const diffX = event.clientX - this.state.touchStartX;
                const diffY = event.clientY - this.state.touchStartY;
                const absX = Math.abs(diffX);
                const absY = Math.abs(diffY);

                if (absX > 36 && absX > absY) {
                    if (diffX < 0) {
                        this.goToRelative(1);
                    } else {
                        this.goToRelative(-1);
                    }
                }

                this.state.pointerId = null;
            }, { passive: true });
        }

        onThumbKeydown(event, index) {
            const lastIndex = this.elements.thumbs.length - 1;
            let nextIndex = index;

            switch (event.key) {
                case 'ArrowRight':
                case 'ArrowDown':
                    event.preventDefault();
                    nextIndex = index >= lastIndex ? 0 : index + 1;
                    break;
                case 'ArrowLeft':
                case 'ArrowUp':
                    event.preventDefault();
                    nextIndex = index <= 0 ? lastIndex : index - 1;
                    break;
                case 'Home':
                    event.preventDefault();
                    nextIndex = 0;
                    break;
                case 'End':
                    event.preventDefault();
                    nextIndex = lastIndex;
                    break;
                case 'Enter':
                case ' ':
                    event.preventDefault();
                    this.update(index, { userInitiated: true });
                    return;
                default:
                    return;
            }

            this.elements.thumbs[nextIndex]?.focus();
            this.update(nextIndex, { userInitiated: true });
        }

        goToRelative(step) {
            const nextIndex = (this.state.index + step + this.slides.length) % this.slides.length;
            this.update(nextIndex, { userInitiated: true });
        }

        async update(nextIndex, options = {}) {
            if (!this.slides[nextIndex] || this.state.isTransitioning && !options.skipAnimation) {
                return;
            }

            const slide = this.slides[nextIndex];
            const mainImage = this.elements.mainImage;
            if (!mainImage) {
                return;
            }

            this.state.isTransitioning = true;
            this.stopAutoplay();

            if (!options.skipAnimation) {
                this.root.classList.add('is-loading');
                await this.preloadImage(slide.main);
            }

            mainImage.src = slide.main?.src || '';
            mainImage.alt = slide.main?.alt || '';
            mainImage.width = Number(slide.main?.width || 0);
            mainImage.height = Number(slide.main?.height || 0);

            if (slide.main?.srcset) {
                mainImage.srcset = slide.main.srcset;
            } else {
                mainImage.removeAttribute('srcset');
            }

            if (slide.main?.sizes) {
                mainImage.sizes = slide.main.sizes;
            } else {
                mainImage.removeAttribute('sizes');
            }

            mainImage.setAttribute('loading', 'eager');
            if (nextIndex === 0) {
                mainImage.setAttribute('fetchpriority', 'high');
            } else {
                mainImage.removeAttribute('fetchpriority');
            }

            this.updateCaption(slide);
            this.updateThumbs(nextIndex);
            this.updateStatus(nextIndex);

            this.state.index = nextIndex;
            this.root.classList.remove('is-loading');
            this.state.isTransitioning = false;

            if (this.config.autoplay && !this.root.matches(':hover') && !this.root.contains(document.activeElement)) {
                this.startAutoplay();
            }
        }

        updateCaption(slide) {
            const hasTitle = Boolean(slide.title);
            const hasDescription = Boolean(slide.description);
            const hasLink = Boolean(slide.link?.url);
            const hasCaption = hasTitle || hasDescription || hasLink;

            if (this.elements.caption) {
                this.elements.caption.hidden = !hasCaption;
            }

            if (this.elements.captionTitle) {
                this.elements.captionTitle.textContent = slide.title || '';
                this.elements.captionTitle.hidden = !hasTitle;
            }

            if (this.elements.captionDescription) {
                this.elements.captionDescription.textContent = slide.description || '';
                this.elements.captionDescription.hidden = !hasDescription;
            }

            if (this.elements.captionLink) {
                this.elements.captionLink.hidden = !hasLink;
                if (hasLink) {
                    this.elements.captionLink.href = slide.link.url;
                    if (slide.link.target) {
                        this.elements.captionLink.target = slide.link.target;
                    } else {
                        this.elements.captionLink.removeAttribute('target');
                    }

                    if (slide.link.rel) {
                        this.elements.captionLink.rel = slide.link.rel;
                    } else {
                        this.elements.captionLink.removeAttribute('rel');
                    }
                } else {
                    this.elements.captionLink.removeAttribute('href');
                    this.elements.captionLink.removeAttribute('target');
                    this.elements.captionLink.removeAttribute('rel');
                }
            }
        }

        updateThumbs(activeIndex) {
            this.elements.thumbs.forEach((thumb, index) => {
                const active = index === activeIndex;
                thumb.classList.toggle('is-active', active);
                thumb.setAttribute('aria-selected', active ? 'true' : 'false');
                thumb.setAttribute('tabindex', active ? '0' : '-1');
                if (active) {
                    thumb.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
                }
            });
        }

        updateStatus(activeIndex) {
            if (!this.elements.status) {
                return;
            }

            const position = activeIndex + 1;
            const total = this.slides.length;
            const title = this.slides[activeIndex]?.title || '';
            this.elements.status.textContent = title ? `Imagen ${position} de ${total}: ${title}` : `Imagen ${position} de ${total}`;
        }

        preloadImage(imageData) {
            return new Promise((resolve) => {
                if (!imageData?.src) {
                    resolve();
                    return;
                }

                const image = new Image();
                image.decoding = 'async';
                image.src = imageData.src;
                if (imageData.srcset) {
                    image.srcset = imageData.srcset;
                }
                if (imageData.sizes) {
                    image.sizes = imageData.sizes;
                }

                if (typeof image.decode === 'function') {
                    image.decode().then(resolve).catch(resolve);
                    return;
                }

                image.onload = () => resolve();
                image.onerror = () => resolve();
            });
        }

        startAutoplay() {
            if (!this.config.autoplay || this.slides.length < 2 || this.state.timer) {
                return;
            }

            this.state.timer = window.setInterval(() => {
                this.update((this.state.index + 1) % this.slides.length, { userInitiated: false });
            }, this.config.autoplayDelay);
        }

        stopAutoplay() {
            if (!this.state.timer) {
                return;
            }

            window.clearInterval(this.state.timer);
            this.state.timer = null;
        }
    }

    const initScope = (scope) => {
        const root = scope instanceof HTMLElement
            ? scope.querySelector(`.elementor-widget-${WIDGET_NAME} .espg-gallery`) || scope.querySelector('.espg-gallery')
            : null;

        if (root) {
            new SyncedProductGallery(root);
        }
    };

    const initAll = () => {
        document.querySelectorAll('.espg-gallery').forEach((gallery) => {
            new SyncedProductGallery(gallery);
        });
    };

    const registerWithElementor = () => {
        if (!window.elementorFrontend?.hooks) {
            return false;
        }

        window.elementorFrontend.hooks.addAction(
            `frontend/element_ready/${WIDGET_NAME}.default`,
            ($scope) => {
                const scope = $scope?.[0] || $scope;
                initScope(scope);
            }
        );

        return true;
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initAll, { once: true });
    } else {
        initAll();
    }

    const bootstrapElementor = () => {
        if (registerWithElementor()) {
            return;
        }

        let attempts = 0;
        const interval = window.setInterval(() => {
            attempts += 1;
            if (registerWithElementor() || attempts > 20) {
                window.clearInterval(interval);
            }
        }, 250);
    };

    bootstrapElementor();
})();
