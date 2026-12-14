const ready = (callback) => {
    if (document.readyState !== 'loading') {
        callback();
    } else {
        document.addEventListener('DOMContentLoaded', callback);
    }
};

let pageEventController;
let pageObservers = [];

const initializePage = () => {
    pageEventController?.abort();
    pageEventController = new AbortController();
    pageObservers.forEach((observer) => observer.disconnect());
    pageObservers = [];

    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (!document.body.classList.contains('admin-body') && !reduceMotion && 'IntersectionObserver' in window) {
        const revealSections = document.querySelectorAll('main > section:not(:first-child)');

        if (revealSections.length) {
            revealSections.forEach((section) => section.classList.add('scroll-reveal'));
            document.documentElement.classList.add('has-scroll-reveal');

            const revealObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-revealed');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.12, rootMargin: '0px 0px -48px 0px' });

            pageObservers.push(revealObserver);
            revealSections.forEach((section) => revealObserver.observe(section));
        }

        const countTargets = document.querySelectorAll('main [data-count-up]');

        if (countTargets.length) {
            const numberFormat = new Intl.NumberFormat('id-ID');
            const countObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;

                    const element = entry.target;
                    const target = Number(element.dataset.countUp);
                    observer.unobserve(element);

                    if (!Number.isFinite(target) || target < 0) return;

                    const duration = 1200;
                    const startedAt = performance.now();
                    element.textContent = '0';

                    const updateCount = (now) => {
                        const progress = Math.min((now - startedAt) / duration, 1);
                        const easedProgress = 1 - Math.pow(1 - progress, 3);
                        element.textContent = numberFormat.format(Math.round(target * easedProgress));

                        if (progress < 1) requestAnimationFrame(updateCount);
                    };

                    requestAnimationFrame(updateCount);
                });
            }, { threshold: 0.5 });

            pageObservers.push(countObserver);
            countTargets.forEach((element) => countObserver.observe(element));
        }
    }

    const sidebar = document.querySelector('[data-sidebar]');
    const overlay = document.querySelector('[data-sidebar-overlay]');

    const closeSidebar = () => {
        sidebar?.classList.add('-translate-x-full');
        overlay?.classList.add('hidden');
    };

    document.querySelectorAll('[data-sidebar-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            sidebar?.classList.toggle('-translate-x-full');
            overlay?.classList.toggle('hidden');
        }, { signal: pageEventController.signal });
    });

    overlay?.addEventListener('click', closeSidebar, { signal: pageEventController.signal });

    document.querySelectorAll('[data-toast]').forEach((toast) => {
        const dismiss = () => {
            toast.classList.add('opacity-0', 'translate-y-2');
            window.setTimeout(() => toast.remove(), 250);
        };

        toast.querySelector('[data-toast-close]')?.addEventListener('click', dismiss, { signal: pageEventController.signal });
        window.setTimeout(dismiss, 5000);
    });

    const confirmModal = document.querySelector('[data-confirm-modal]');
    let pendingForm = null;

    const closeConfirm = () => {
        confirmModal?.classList.add('hidden');
        confirmModal?.classList.remove('flex');
        pendingForm = null;
    };

    document.querySelectorAll('[data-confirm]').forEach((trigger) => {
        trigger.addEventListener('click', (event) => {
            const message = trigger.getAttribute('data-confirm');
            const form = trigger.closest('form');

            if (!confirmModal || !form) {
                if (!window.confirm(message || 'Apakah Anda yakin?')) {
                    event.preventDefault();
                }
                return;
            }

            event.preventDefault();
            pendingForm = form;

            const messageEl = confirmModal.querySelector('[data-confirm-message]');
            if (messageEl) {
                messageEl.textContent = message || 'Apakah Anda yakin ingin melanjutkan?';
            }

            confirmModal.classList.remove('hidden');
            confirmModal.classList.add('flex');
        }, { signal: pageEventController.signal });
    });

    confirmModal?.querySelector('[data-confirm-accept]')?.addEventListener('click', () => {
        if (pendingForm) {
            pendingForm.dataset.confirmed = 'true';
            pendingForm.requestSubmit ? pendingForm.requestSubmit() : pendingForm.submit();
        }
        closeConfirm();
    }, { signal: pageEventController.signal });

    confirmModal?.querySelectorAll('[data-confirm-close]').forEach((button) => {
        button.addEventListener('click', closeConfirm, { signal: pageEventController.signal });
    });

    document.querySelectorAll('form[data-loading]').forEach((form) => {
        form.addEventListener('submit', () => {
            if (form.dataset.confirmed !== 'true' && form.querySelector('[data-confirm]')) {
                return;
            }

            const submit = form.querySelector('[data-submit]');
            if (submit) {
                submit.disabled = true;
                submit.dataset.original = submit.innerHTML;
                submit.innerHTML = '<span class="inline-block h-4 w-4 animate-spin rounded-full border-2 border-white/40 border-t-white"></span> Memproses...';
            }
        }, { signal: pageEventController.signal });
    });

    document.querySelectorAll('[data-print]').forEach((button) => {
        button.addEventListener('click', () => window.print(), { signal: pageEventController.signal });
    });

    document.querySelectorAll('input[type="file"][data-file-name]').forEach((input) => {
        input.addEventListener('change', () => {
            const target = document.querySelector(input.getAttribute('data-file-name'));
            if (target) {
                target.textContent = input.files?.[0]?.name ?? 'Belum ada file dipilih';
            }
        });
    });

    document.querySelectorAll('[data-password-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const input = document.querySelector(button.getAttribute('data-password-toggle'));
            if (!input) return;
            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            button.textContent = isPassword ? 'Sembunyikan' : 'Tampilkan';
        }, { signal: pageEventController.signal });
    });

    const siteHeader = document.getElementById('site-header');

    if (siteHeader?.classList.contains('site-header-transparent')) {
        const onScroll = () => {
            siteHeader.classList.toggle('site-header-solid', window.scrollY > 24);
        };

        onScroll();
        window.addEventListener('scroll', onScroll, { passive: true, signal: pageEventController.signal });
    }

    const publicMenuToggle = document.querySelector('[data-public-menu-toggle]');
    const publicMenu = document.querySelector('[data-public-mobile-menu]');

    if (publicMenuToggle && publicMenu) {
        const iconOpen = publicMenuToggle.querySelector('[data-menu-icon-open]');
        const iconClose = publicMenuToggle.querySelector('[data-menu-icon-close]');

        const setPublicMenu = (open) => {
            publicMenu.classList.toggle('hidden', !open);
            publicMenuToggle.setAttribute('aria-expanded', String(open));
            publicMenuToggle.setAttribute('aria-label', open ? 'Tutup menu navigasi' : 'Buka menu navigasi');
            iconOpen?.classList.toggle('hidden', open);
            iconClose?.classList.toggle('hidden', !open);
        };

        publicMenuToggle.addEventListener('click', () => {
            setPublicMenu(publicMenu.classList.contains('hidden'));
        }, { signal: pageEventController.signal });

        publicMenu.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => setPublicMenu(false), { signal: pageEventController.signal });
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !publicMenu.classList.contains('hidden')) {
                setPublicMenu(false);
                publicMenuToggle.focus();
            }
        }, { signal: pageEventController.signal });
    }

    document.querySelectorAll('[data-accordion-toggle]').forEach((button) => {
        const panel = document.getElementById(button.getAttribute('aria-controls'));
        if (!panel) return;

        button.addEventListener('click', () => {
            const isOpen = button.getAttribute('aria-expanded') === 'true';

            document.querySelectorAll('[data-accordion-toggle][aria-expanded="true"]').forEach((other) => {
                const otherPanel = document.getElementById(other.getAttribute('aria-controls'));
                other.setAttribute('aria-expanded', 'false');
                otherPanel?.classList.add('hidden');
                other.querySelector('[data-accordion-chevron]')?.classList.remove('rotate-180');
            });

            button.setAttribute('aria-expanded', String(!isOpen));
            panel.classList.toggle('hidden', isOpen);
            button.querySelector('[data-accordion-chevron]')?.classList.toggle('rotate-180', !isOpen);
        }, { signal: pageEventController.signal });
    });

    const adminSidebar = document.getElementById('admin-sidebar');
    const sidebarCollapseToggle = document.querySelector('[data-sidebar-collapse]');

    if (adminSidebar && sidebarCollapseToggle) {
        const applyCollapsed = (collapsed) => {
            adminSidebar.classList.toggle('sidebar-collapsed', collapsed);
            sidebarCollapseToggle.setAttribute('aria-expanded', String(!collapsed));
            sidebarCollapseToggle.setAttribute('aria-label', collapsed ? 'Perluas sidebar' : 'Perkecil sidebar');
        };

        applyCollapsed(window.localStorage.getItem('bpkad-sidebar-collapsed') === '1');

        sidebarCollapseToggle.addEventListener('click', () => {
            const collapsed = !adminSidebar.classList.contains('sidebar-collapsed');
            applyCollapsed(collapsed);
            window.localStorage.setItem('bpkad-sidebar-collapsed', collapsed ? '1' : '0');
        }, { signal: pageEventController.signal });
    }

    const profileDropdown = document.querySelector('[data-profile-dropdown]');
    const profileToggle = profileDropdown?.querySelector('[data-profile-toggle]');
    const profileMenu = profileDropdown?.querySelector('[data-profile-menu]');

    if (profileDropdown && profileToggle && profileMenu) {
        const chevron = profileToggle.querySelector('[data-profile-chevron]');

        const setProfileOpen = (open) => {
            profileMenu.classList.toggle('hidden', !open);
            profileToggle.setAttribute('aria-expanded', String(open));
            chevron?.classList.toggle('rotate-180', open);
        };

        profileToggle.addEventListener('click', () => {
            setProfileOpen(profileMenu.classList.contains('hidden'));
        }, { signal: pageEventController.signal });

        document.addEventListener('click', (event) => {
            if (!profileDropdown.contains(event.target)) {
                setProfileOpen(false);
            }
        }, { signal: pageEventController.signal });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !profileMenu.classList.contains('hidden')) {
                setProfileOpen(false);
                profileToggle.focus();
            }
        }, { signal: pageEventController.signal });
    }

    const notificationDropdown = document.querySelector('[data-notification-dropdown]');
    const notificationToggle = notificationDropdown?.querySelector('[data-notification-toggle]');
    const notificationMenu = notificationDropdown?.querySelector('[data-notification-menu]');

    if (notificationDropdown && notificationToggle && notificationMenu) {
        const setNotificationOpen = (open) => {
            notificationMenu.classList.toggle('hidden', !open);
            notificationToggle.setAttribute('aria-expanded', String(open));
        };

        notificationToggle.addEventListener('click', () => {
            setNotificationOpen(notificationMenu.classList.contains('hidden'));
        }, { signal: pageEventController.signal });

        document.addEventListener('click', (event) => {
            if (!notificationDropdown.contains(event.target)) {
                setNotificationOpen(false);
            }
        }, { signal: pageEventController.signal });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !notificationMenu.classList.contains('hidden')) {
                setNotificationOpen(false);
                notificationToggle.focus();
            }
        }, { signal: pageEventController.signal });
    }

    const topbarSearchToggle = document.querySelector('[data-topbar-search-toggle]');
    const topbarMobileSearch = document.getElementById('topbar-mobile-search');

    if (topbarSearchToggle && topbarMobileSearch) {
        topbarSearchToggle.addEventListener('click', () => {
            const isHidden = topbarMobileSearch.classList.toggle('hidden');
            topbarSearchToggle.setAttribute('aria-expanded', String(!isHidden));
            topbarSearchToggle.setAttribute('aria-label', isHidden ? 'Buka pencarian' : 'Tutup pencarian');
            if (!isHidden) {
                topbarMobileSearch.querySelector('input[type="search"]')?.focus();
            }
        }, { signal: pageEventController.signal });
    }

    const monthlyChartCanvas = document.querySelector('[data-chart-monthly]');
    const statusChartCanvas = document.querySelector('[data-chart-status]');

    if (monthlyChartCanvas || statusChartCanvas) {
        import('chart.js/auto').then(({ default: Chart }) => {
            Chart.defaults.font.family = "'Instrument Sans', ui-sans-serif, system-ui, sans-serif";
            Chart.defaults.color = '#64748B';

            if (monthlyChartCanvas) {
                new Chart(monthlyChartCanvas, {
                    type: 'bar',
                    data: {
                        labels: JSON.parse(monthlyChartCanvas.dataset.labels || '[]'),
                        datasets: [{
                            label: 'Pendaftar',
                            data: JSON.parse(monthlyChartCanvas.dataset.values || '[]'),
                            backgroundColor: '#1769AA',
                            hoverBackgroundColor: '#155A91',
                            borderRadius: 6,
                            maxBarThickness: 56,
                        }],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                callbacks: {
                                    label: (context) => ` ${context.parsed.y} pendaftar`,
                                },
                            },
                        },
                        scales: {
                            x: { grid: { display: false } },
                            y: {
                                beginAtZero: true,
                                ticks: { precision: 0 },
                                grid: { color: '#E2E8F0' },
                            },
                        },
                    },
                });
            }

            if (statusChartCanvas) {
                new Chart(statusChartCanvas, {
                    type: 'doughnut',
                    data: {
                        labels: JSON.parse(statusChartCanvas.dataset.labels || '[]'),
                        datasets: [{
                            data: JSON.parse(statusChartCanvas.dataset.values || '[]'),
                            backgroundColor: JSON.parse(statusChartCanvas.dataset.colors || '[]'),
                            borderWidth: 2,
                            borderColor: '#FFFFFF',
                            hoverOffset: 6,
                        }],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '68%',
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                callbacks: {
                                    label: (context) => {
                                        const total = context.dataset.data.reduce((sum, value) => sum + value, 0);
                                        const percent = total > 0 ? Math.round((context.parsed / total) * 100) : 0;
                                        return ` ${context.label}: ${context.parsed} (${percent}%)`;
                                    },
                                },
                            },
                        },
                    },
                });
            }
        });
    }
};

ready(initializePage);
document.addEventListener('livewire:navigated', initializePage);
